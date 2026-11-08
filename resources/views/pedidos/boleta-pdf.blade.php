<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Boleta de Venta - {{ $pedido->numero_pedido }}</title>
    <style>
        @page {
            margin: 25px 30px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: -0.5px;
        }
        .logo-highlight {
            color: #0284c7;
        }
        .empresa-info {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }
        .box-boleta {
            border: 2px solid #0284c7;
            border-radius: 8px;
            text-align: center;
            padding: 10px;
            background-color: #f8fafc;
        }
        .box-boleta h3 {
            margin: 0;
            font-size: 13px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .box-boleta .numero {
            font-size: 14px;
            font-weight: bold;
            color: #0284c7;
            margin-top: 6px;
        }
        .estado-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .estado-pendiente {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .estado-pagado {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            font-size: 12px;
            padding: 5px 15px;
        }
        .estado-rechazado {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .cliente-table {
            width: 100%;
            margin-bottom: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
        }
        .cliente-table td {
            padding: 3px 6px;
            font-size: 10.5px;
        }
        .label {
            font-weight: bold;
            color: #475569;
            width: 120px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .items-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            padding: 7px 8px;
            text-align: left;
        }
        .items-table td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10.5px;
        }
        .items-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .totales-table {
            width: 40%;
            margin-left: auto;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .totales-table td {
            padding: 5px 8px;
            font-size: 11px;
        }
        .totales-table .total-row {
            font-size: 13px;
            font-weight: bold;
            color: #0284c7;
            border-top: 2px solid #0f172a;
            background-color: #f0f9ff;
        }
        .pago-info {
            background-color: #f1f5f9;
            border-left: 4px solid #0284c7;
            padding: 8px 12px;
            margin-top: 10px;
            font-size: 10px;
        }
        .footer {
            margin-top: 25px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <!-- CABECERA -->
    <table class="header-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                <div class="logo-text">AFUZ <span class="logo-highlight">TECH</span></div>
                <div class="empresa-info">
                    <strong>Venta de Artículos Tecnológicos & Gadgets</strong><br>
                    WhatsApp de Atención: +51 938 561 206<br>
                    Correo: alvaro.fuentes.27@unsch.edu.pe<br>
                    Ayacucho / Envíos a todo el Perú
                </div>
            </td>
            <td style="width: 40%; vertical-align: top;">
                <div class="box-boleta">
                    <h3>BOLETA DE VENTA</h3>
                    <div style="font-size: 9px; color: #64748b; margin-top: 2px;">COMPROBANTE ELECTRÓNICO</div>
                    <div class="numero">{{ $pedido->numero_pedido }}</div>
                    <div style="margin-top: 5px; font-size: 9.5px;">Fecha: {{ $pedido->created_at->format('d/m/Y H:i') }}</div>
                    
                    @if($pedido->estado === 'pago confirmado')
                        <div class="estado-badge estado-pagado">✓ PAGADO</div>
                    @elseif($pedido->estado === 'rechazado')
                        <div class="estado-badge estado-rechazado">✕ RECHAZADO</div>
                    @else
                        <div class="estado-badge estado-pendiente">⏳ PENDIENTE DE VERIFICACIÓN</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- DATOS DEL CLIENTE Y ENVÍO -->
    <table class="cliente-table">
        <tr>
            <td class="label">Cliente:</td>
            <td><strong>{{ $pedido->cliente_nombre }}</strong></td>
            <td class="label">Celular / WhatsApp:</td>
            <td>{{ $pedido->cliente_celular }}</td>
        </tr>
        <tr>
            <td class="label">DNI:</td>
            <td>{{ $pedido->cliente_dni ?: 'No especificado' }}</td>
            <td class="label">Departamento:</td>
            <td>{{ $pedido->departamento }}</td>
        </tr>
        <tr>
            <td class="label">Tipo de Entrega:</td>
            <td>
                @if($pedido->tipo_entrega === 'recojo')
                    Recojo en Agencia / Tienda
                @else
                    Envío a Domicilio / Agencia
                @endif
                @if($pedido->empresa_encomienda)
                    ({{ $pedido->empresa_encomienda }})
                @endif
            </td>
            <td class="label">Dirección:</td>
            <td>{{ $pedido->direccion_entrega }}</td>
        </tr>
        <tr>
            <td class="label">Método de Pago:</td>
            <td colspan="3">
                <strong>{{ strtoupper($pedido->metodo_pago) }}</strong>
                @if($pedido->metodo_pago === 'yape')
                    (Número Yape: 938 561 206)
                @else
                    (Cuenta BCP: 220-1384092-8036)
                @endif
            </td>
        </tr>
    </table>

    <!-- DETALLE DE PRODUCTOS -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 8%; text-align: center;">Item</th>
                <th style="width: 52%;">Descripción del Producto</th>
                <th style="width: 12%; text-align: center;">Cant.</th>
                <th style="width: 14%; text-align: right;">P. Unitario</th>
                <th style="width: 14%; text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->detalles as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td><strong>{{ $item->producto_nombre }}</strong></td>
                <td style="text-align: center;">{{ $item->cantidad }}</td>
                <td style="text-align: right;">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                <td style="text-align: right; font-weight: bold;">S/ {{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTALES -->
    <table class="totales-table">
        <tr>
            <td style="text-align: right;">Subtotal:</td>
            <td style="text-align: right; font-weight: bold;">S/ {{ number_format($pedido->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td style="text-align: right;">Costo de Envío:</td>
            <td style="text-align: right; font-weight: bold;">
                @if($pedido->costo_envio > 0)
                    S/ {{ number_format($pedido->costo_envio, 2) }}
                @else
                    <span style="color: #16a34a;">GRATIS</span>
                @endif
            </td>
        </tr>
        <tr class="total-row">
            <td style="text-align: right;">TOTAL:</td>
            <td style="text-align: right;">S/ {{ number_format($pedido->total, 2) }}</td>
        </tr>
    </table>

    <!-- INFORMACIÓN DE PAGO / ESTADO -->
    <div class="pago-info">
        <strong>Información del Pago:</strong>
        @if($pedido->estado === 'pago confirmado')
            Su pago ha sido verificado satisfactoriamente por el equipo de AFUZ TECH. El pedido se encuentra en proceso de embalaje y despacho.
        @elseif($pedido->estado === 'rechazado')
            El comprobante no pudo ser validado. Por favor contáctenos inmediatamente al WhatsApp +51 938 561 206 para revisar su caso.
        @else
            Comprobante adjunto en verificación manual. Puede comunicarse con nosotros al WhatsApp <strong>+51 938 561 206</strong> para agilizar la validación y coordinar la entrega.
        @endif
        @if($pedido->observaciones_admin)
            <br><strong>Nota de administración:</strong> {{ $pedido->observaciones_admin }}
        @endif
    </div>

    <!-- PIE DE PÁGINA -->
    <div class="footer">
        Gracias por su compra en <strong>AFUZ TECH</strong>. Este documento es un comprobante de pedido interno emitido digitalmente.<br>
        Para consultas, cambios o seguimiento de encomiendas comuníquese a <strong>soporte@afuztech.com</strong> o WhatsApp <strong>+51 938 561 206</strong>.
    </div>

</body>
</html>

