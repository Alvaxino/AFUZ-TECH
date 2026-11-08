<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Pedido Registrado</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f6f9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #0f172a; padding: 20px; text-align: center; color: #38bdf8;">
            <h1 style="margin: 0; font-size: 24px;">AFUZ TECH</h1>
            <p style="margin: 5px 0 0; font-size: 14px; color: #94a3b8;">Notificación de Nuevo Pedido de Tienda Online</p>
        </div>

        <div style="padding: 24px;">
            <h2 style="color: #0f172a; font-size: 18px; margin-top: 0;">¡Tienes un nuevo pedido para verificar!</h2>
            <p>Se ha registrado el pedido <strong>#{{ $pedido->numero_pedido }}</strong> en tu tienda.</p>

            <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px;">
                <tr style="background: #f8fafc;">
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Cliente:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0;">{{ $pedido->cliente_nombre }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Celular:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0;">{{ $pedido->cliente_celular }}</td>
                </tr>
                @if($pedido->cliente_dni)
                <tr style="background: #f8fafc;">
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">DNI:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0;">{{ $pedido->cliente_dni }}</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Destino:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0;">{{ $pedido->departamento }} - {{ $pedido->direccion_entrega }} ({{ $pedido->tipo_entrega }})</td>
                </tr>
                <tr style="background: #f8fafc;">
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Método de Pago:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0;"><strong>{{ strtoupper($pedido->metodo_pago) }}</strong></td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Total a Pagar:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0; color: #0284c7; font-weight: bold; font-size: 16px;">S/ {{ number_format($pedido->total, 2) }}</td>
                </tr>
                <tr style="background: #f8fafc;">
                    <td style="padding: 8px; border: 1px solid #e2e8f0; font-weight: bold;">Estado:</td>
                    <td style="padding: 8px; border: 1px solid #e2e8f0; color: #d97706; font-weight: bold;">{{ ucfirst($pedido->estado) }}</td>
                </tr>
            </table>

            <h3 style="font-size: 15px; color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 5px;">Detalle de Productos</h3>
            <ul style="padding-left: 20px; font-size: 14px;">
                @foreach($pedido->detalles as $item)
                    <li>{{ $item->cantidad }}x {{ $item->producto_nombre }} - S/ {{ number_format($item->subtotal, 2) }}</li>
                @endforeach
            </ul>

            <div style="margin-top: 25px; text-align: center;">
                <a href="{{ route('admin.pedidos.show', $pedido->id) }}" style="display: inline-block; background: #0284c7; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: bold; font-size: 14px;">
                    Ver Pedido en Panel Admin
                </a>
            </div>

            <p style="margin-top: 20px; font-size: 12px; color: #64748b; text-align: center;">
                La boleta en formato PDF se encuentra adjunta a este correo electrónico.
            </p>
        </div>
    </div>
</body>
</html>

