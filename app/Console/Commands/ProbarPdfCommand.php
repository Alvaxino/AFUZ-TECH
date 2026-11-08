<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pedido;
use App\Models\DetallePedido;
use Barryvdh\DomPDF\Facade\Pdf;

class ProbarPdfCommand extends Command
{
    protected $signature = 'probar:pdf';
    protected $description = 'Prueba la creación y generación de PDF de un pedido';

    public function handle()
    {
        $this->info('Creando pedido de prueba...');
        
        $pedido = Pedido::updateOrCreate(
            ['numero_pedido' => 'AFUZ-20261107-TEST'],
            [
                'cliente_nombre' => 'Juan Pérez',
                'cliente_celular' => '928328813',
                'cliente_dni' => '75428627',
                'departamento' => 'Arequipa',
                'tipo_entrega' => 'recojo',
                'empresa_encomienda' => 'Shalom / Olva Courier',
                'direccion_entrega' => 'quiero recogen en la Agencia shalom que queda por Carmen alto',
                'metodo_pago' => 'yape',
                'comprobante_pago' => 'comprobantes/test.png',
                'subtotal' => 1548.00,
                'costo_envio' => 0.00,
                'total' => 1548.00,
                'estado' => 'pendiente de verificación',
            ]
        );

        $pedido->detalles()->delete();
        DetallePedido::create([
            'pedido_id' => $pedido->id,
            'producto_nombre' => 'iPhone 15 Pro Max 256GB',
            'producto_imagen' => null,
            'cantidad' => 1,
            'precio_unitario' => 1199.00,
            'subtotal' => 1199.00,
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido->id,
            'producto_nombre' => 'Sony WH-1000XM5',
            'producto_imagen' => null,
            'cantidad' => 1,
            'precio_unitario' => 349.00,
            'subtotal' => 349.00,
        ]);

        $this->info('Generando PDF...');
        $pedido->load('detalles');
        $pdf = Pdf::loadView('pedidos.boleta-pdf', ['pedido' => $pedido]);
        $output = $pdf->output();

        $rutaGuardada = storage_path('app/public/test_boleta.pdf');
        file_put_contents($rutaGuardada, $output);

        $this->info("¡PDF generado con éxito! Tamaño: " . strlen($output) . " bytes en: " . $rutaGuardada);
    }
}
