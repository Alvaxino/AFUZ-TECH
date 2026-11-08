<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminPedidoController extends Controller
{
    /**
     * Listado de todos los pedidos en el panel de administración
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $query = Pedido::with('detalles')->latest();

        if ($estado && in_array($estado, ['pendiente de verificación', 'pago confirmado', 'rechazado'])) {
            $query->where('estado', $estado);
        }

        $pedidos = $query->paginate(15);
        $totalPendientes = Pedido::where('estado', 'pendiente de verificación')->count();
        $totalConfirmados = Pedido::where('estado', 'pago confirmado')->count();
        $totalRechazados = Pedido::where('estado', 'rechazado')->count();

        return view('admin.pedidos.index', compact(
            'pedidos',
            'estado',
            'totalPendientes',
            'totalConfirmados',
            'totalRechazados'
        ));
    }

    /**
     * Ver el detalle del pedido y su comprobante
     */
    public function show(Pedido $pedido)
    {
        $pedido->load('detalles');
        return view('admin.pedidos.show', compact('pedido'));
    }

    /**
     * Actualizar estado del pedido (pago confirmado, rechazado, etc.)
     */
    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => ['required', 'in:pendiente de verificación,pago confirmado,rechazado'],
            'observaciones_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pedido->update([
            'estado' => $request->estado,
            'observaciones_admin' => $request->observaciones_admin,
        ]);

        return back()->with('mensaje', "El estado del pedido #{$pedido->numero_pedido} se actualizó a '{$pedido->estado}'.");
    }

    /**
     * Descarga de boleta desde el panel admin
     */
    public function descargarPdf(Pedido $pedido)
    {
        $pedido->load('detalles');
        $pdf = Pdf::loadView('pedidos.boleta-pdf', ['pedido' => $pedido]);
        return $pdf->download("Boleta-Admin-{$pedido->numero_pedido}.pdf");
    }
}

