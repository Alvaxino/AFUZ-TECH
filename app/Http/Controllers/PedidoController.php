<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Services\WhatsAppService;
use App\Mail\NuevoPedidoAdminMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class PedidoController extends Controller
{
    /**
     * Muestra la pantalla de checkout / pago
     */
    public function checkout()
    {
        return view('pedidos.checkout');
    }

    /**
     * Procesa y guarda el pedido con la captura de pago
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_nombre'     => ['required', 'string', 'max:150'],
            'cliente_celular'    => ['required', 'string', 'max:25'],
            'cliente_dni'        => ['nullable', 'string', 'max:20'],
            'departamento'       => ['required', 'string', 'max:100'],
            'tipo_entrega'       => ['required', 'in:envio_encomienda,recojo'],
            'empresa_encomienda' => ['nullable', 'string', 'max:100'],
            'direccion_entrega'  => ['required', 'string', 'max:255'],
            'metodo_pago'        => ['required', 'in:yape,bcp'],
            'comprobante_pago'   => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:4096'], // Máx 4MB
            'carrito_data'       => ['required', 'string'], // JSON con los productos
        ], [
            'cliente_nombre.required'     => 'Por favor ingresa tu nombre completo.',
            'cliente_celular.required'    => 'Tu número de celular es obligatorio para coordinar el envío.',
            'departamento.required'       => 'Selecciona el departamento de entrega.',
            'direccion_entrega.required'  => 'Indica la dirección o agencia de entrega.',
            'comprobante_pago.required'   => 'Debes adjuntar la captura del comprobante de pago.',
            'comprobante_pago.image'      => 'El comprobante debe ser una imagen válida (JPG o PNG).',
            'comprobante_pago.max'        => 'La imagen del comprobante no puede superar los 4 MB.',
            'carrito_data.required'       => 'El carrito de compras no contiene productos.',
        ]);

        // Decodificar productos del carrito
        $productos = json_decode($request->carrito_data, true);
        if (!is_array($productos) || empty($productos)) {
            return back()->withErrors(['carrito_data' => 'El carrito está vacío. Agrega productos antes de continuar.'])->withInput();
        }

        // Subir comprobante a storage/app/public/comprobantes
        $pathComprobante = $request->file('comprobante_pago')->store('comprobantes', 'public');

        // Generar número de pedido único: AFUZ-AAAAMMDD-XXXX
        $prefijoFecha = date('Ymd');
        $random = strtoupper(Str::random(4));
        $numeroPedido = "AFUZ-{$prefijoFecha}-{$random}";

        // Calcular subtotales
        $subtotal = 0;
        foreach ($productos as $item) {
            $precio = (float)($item['precio'] ?? 0);
            $cantidad = (int)($item['cantidad'] ?? 1);
            $subtotal += ($precio * $cantidad);
        }

        // Envíos gratis si supera S/ 199.00
        $costoEnvio = ($subtotal >= 199) ? 0.00 : 15.00;
        if ($request->tipo_entrega === 'recojo') {
            $costoEnvio = 0.00;
        }
        $total = $subtotal + $costoEnvio;

        try {
            DB::beginTransaction();

            $pedido = Pedido::create([
                'numero_pedido'      => $numeroPedido,
                'cliente_nombre'     => $validated['cliente_nombre'],
                'cliente_celular'    => $validated['cliente_celular'],
                'cliente_dni'        => $validated['cliente_dni'] ?? null,
                'departamento'       => $validated['departamento'],
                'tipo_entrega'       => $validated['tipo_entrega'],
                'empresa_encomienda' => $validated['empresa_encomienda'] ?? null,
                'direccion_entrega'  => $validated['direccion_entrega'],
                'metodo_pago'        => $validated['metodo_pago'],
                'comprobante_pago'   => $pathComprobante,
                'subtotal'           => $subtotal,
                'costo_envio'        => $costoEnvio,
                'total'              => $total,
                'estado'             => 'pendiente de verificación',
            ]);

            foreach ($productos as $item) {
                DetallePedido::create([
                    'pedido_id'        => $pedido->id,
                    'producto_nombre'  => $item['nombre'] ?? 'Producto Tecnológico',
                    'producto_imagen'  => $item['imagen'] ?? null,
                    'cantidad'         => (int)($item['cantidad'] ?? 1),
                    'precio_unitario'  => (float)($item['precio'] ?? 0),
                    'subtotal'         => (float)($item['precio'] ?? 0) * (int)($item['cantidad'] ?? 1),
                ]);
            }

            DB::commit();

            // Generar PDF para adjuntar al correo
            $pdfBytes = null;
            try {
                $pedido->load('detalles');
                $pdf = Pdf::loadView('pedidos.boleta-pdf', ['pedido' => $pedido]);
                $pdfBytes = $pdf->output();

                // Enviar correo al vendedor (alvaro.fuentes.27@unsch.edu.pe)
                $correoAdmin = config('mail.admin_address', 'alvaro.fuentes.27@unsch.edu.pe');
                Mail::to($correoAdmin)->send(new NuevoPedidoAdminMail($pedido, $pdfBytes));
            } catch (\Exception $eMail) {
                Log::error("Error generando/enviando correo admin: " . $eMail->getMessage());
                // No rompemos la transacción para que el cliente no pierda su confirmación
            }

            // Redirigir a la pantalla de confirmación con el número de pedido
            return redirect()->route('pedidos.confirmacion', $pedido->numero_pedido)
                ->with('limpiar_carrito', true)
                ->with('mensaje_exito', '¡Tu pedido fue registrado con éxito! Estamos verificando tu pago.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al registrar pedido: " . $e->getMessage());

            // Eliminar imagen si falló la base de datos
            if (Storage::disk('public')->exists($pathComprobante)) {
                Storage::disk('public')->delete($pathComprobante);
            }

            return back()->withErrors(['general' => 'Ocurrió un error al procesar tu pedido. Intenta nuevamente o contáctanos por WhatsApp.'])->withInput();
        }
    }

    /**
     * Pantalla de confirmación con descarga de boleta y botón de WhatsApp
     */
    public function confirmacion($numeroPedido)
    {
        $pedido = Pedido::with('detalles')->where('numero_pedido', $numeroPedido)->firstOrFail();
        $enlaceWhatsApp = WhatsAppService::generarEnlacePedido($pedido);

        return view('pedidos.confirmacion', compact('pedido', 'enlaceWhatsApp'));
    }

    /**
     * Sirve la imagen del comprobante de forma directa y segura
     */
    public function verComprobante($numeroPedido)
    {
        $pedido = Pedido::where('numero_pedido', $numeroPedido)->firstOrFail();

        if (!$pedido->comprobante_pago || !Storage::disk('public')->exists($pedido->comprobante_pago)) {
            abort(404, 'Comprobante no encontrado');
        }

        $path = Storage::disk('public')->path($pedido->comprobante_pago);
        return response()->file($path);
    }

    /**
     * Descarga o visualización de Boleta PDF por parte del cliente o vendedor
     */
    public function descargarBoleta(Request $request, $numeroPedido)
    {
        $pedido = Pedido::with('detalles')->where('numero_pedido', $numeroPedido)->firstOrFail();

        $pdf = Pdf::loadView('pedidos.boleta-pdf', ['pedido' => $pedido]);
        $nombreArchivo = "Boleta-{$pedido->numero_pedido}.pdf";

        // Si se solicita visualización inline en el navegador
        if ($request->query('ver') == '1') {
            return $pdf->stream($nombreArchivo);
        }

        return $pdf->download($nombreArchivo);
    }
}

