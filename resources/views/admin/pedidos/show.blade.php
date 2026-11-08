<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle del Pedido #{{ $pedido->numero_pedido }} - AFUZ TECH Admin</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col">

    <!-- NAVBAR ADMIN -->
    <header class="border-b border-slate-800 bg-slate-900/90 sticky top-0 z-40 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.pedidos.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white transition">
                    ← Volver a Pedidos
                </a>
                <span class="text-lg font-bold text-white">Pedido #{{ $pedido->numero_pedido }}</span>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.pedidos.pdf', $pedido->id) }}" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Descargar Boleta PDF
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">

        @if(session('mensaje'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-950/80 border border-emerald-600/50 text-emerald-200 text-xs">
                {{ session('mensaje') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- COLUMNA IZQUIERDA: DETALLES Y PRODUCTOS -->
            <div class="lg:col-span-8 space-y-6">

                <!-- DATOS DEL CLIENTE -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider pb-3 border-b border-slate-800 mb-4">
                        Información del Cliente y Despacho
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block">Nombre del Cliente:</span>
                            <span class="text-sm font-bold text-white">{{ $pedido->cliente_nombre }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Celular / WhatsApp:</span>
                            <a href="https://wa.me/51{{ preg_replace('/[^0-9]/', '', $pedido->cliente_celular) }}" target="_blank" class="text-sm font-bold text-emerald-400 hover:underline">
                                📱 {{ $pedido->cliente_celular }} (Escribir por WhatsApp)
                            </a>
                        </div>
                        <div>
                            <span class="text-slate-400 block">DNI:</span>
                            <span class="text-sm font-semibold text-slate-200">{{ $pedido->cliente_dni ?: 'No indicado' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Departamento:</span>
                            <span class="text-sm font-semibold text-slate-200">{{ $pedido->departamento }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Modalidad de Entrega:</span>
                            <span class="text-sm font-semibold text-slate-200 uppercase">{{ str_replace('_', ' ', $pedido->tipo_entrega) }}</span>
                            @if($pedido->empresa_encomienda)
                                <span class="text-cyan-400">({{ $pedido->empresa_encomienda }})</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-slate-400 block">Dirección o Agencia:</span>
                            <span class="text-sm font-semibold text-slate-200">{{ $pedido->direccion_entrega }}</span>
                        </div>
                    </div>
                </div>

                <!-- PRODUCTOS DEL PEDIDO -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider pb-3 border-b border-slate-800 mb-4">
                        Productos Solicitados ({{ $pedido->detalles->count() }})
                    </h2>

                    <div class="divide-y divide-slate-800">
                        @foreach($pedido->detalles as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-3">
                                @if($item->producto_imagen)
                                    <img src="{{ $item->producto_imagen }}" class="w-12 h-12 object-cover rounded-lg bg-slate-950 border border-slate-800" alt="{{ $item->producto_nombre }}">
                                @endif
                                <div>
                                    <h3 class="font-bold text-white text-sm">{{ $item->producto_nombre }}</h3>
                                    <p class="text-slate-400 mt-0.5">{{ $item->cantidad }} unidades x S/ {{ number_format($item->precio_unitario, 2) }}</p>
                                </div>
                            </div>
                            <div class="font-black text-cyan-400 text-sm">
                                S/ {{ number_format($item->subtotal, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- TOTALES -->
                    <div class="pt-4 mt-4 border-t border-slate-800 space-y-2 text-xs text-right">
                        <div>
                            <span class="text-slate-400">Subtotal:</span>
                            <span class="font-bold text-white ml-2">S/ {{ number_format($pedido->subtotal, 2) }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400">Costo de Envío:</span>
                            <span class="font-bold text-white ml-2">
                                @if($pedido->costo_envio > 0)
                                    S/ {{ number_format($pedido->costo_envio, 2) }}
                                @else
                                    <span class="text-emerald-400">GRATIS</span>
                                @endif
                            </span>
                        </div>
                        <div class="text-base font-black pt-2 border-t border-slate-800">
                            <span class="text-white">TOTAL DEL PEDIDO:</span>
                            <span class="text-cyan-400 ml-2">S/ {{ number_format($pedido->total, 2) }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- COLUMNA DERECHA: COMPROBANTE Y ACCIÓN DE ESTADO -->
            <div class="lg:col-span-4 space-y-6">

                <!-- GESTIÓN DE ESTADO -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider pb-2 border-b border-slate-800">
                        Estado del Pedido
                    </h2>

                    <form action="{{ route('admin.pedidos.estado', $pedido->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Cambiar Estado:</label>
                            <select name="estado" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-400 font-semibold">
                                <option value="pendiente de verificación" {{ $pedido->estado === 'pendiente de verificación' ? 'selected' : '' }}>
                                    ⏳ Pendiente de verificación
                                </option>
                                <option value="pago confirmado" {{ $pedido->estado === 'pago confirmado' ? 'selected' : '' }}>
                                    ✓ Pago Confirmado (PAGADO)
                                </option>
                                <option value="rechazado" {{ $pedido->estado === 'rechazado' ? 'selected' : '' }}>
                                    ✕ Rechazado
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">Observaciones / Motivo:</label>
                            <textarea name="observaciones_admin" rows="2" placeholder="Ej. Pago verificado en cuenta BCP, despacho programado para hoy." class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-400">{{ old('observaciones_admin', $pedido->observaciones_admin) }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-bold text-xs rounded-xl shadow transition">
                            Actualizar Estado
                        </button>
                    </form>
                </div>

                <!-- COMPROBANTE DE PAGO -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                        <h2 class="text-sm font-bold text-white uppercase tracking-wider">
                            Captura del Pago
                        </h2>
                        <span class="text-[10px] uppercase font-bold text-cyan-400">{{ $pedido->metodo_pago }}</span>
                    </div>

                    <div class="rounded-xl overflow-hidden border border-slate-700 bg-slate-950">
                        <a href="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" target="_blank" title="Haz clic para ampliar">
                            <img src="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" alt="Comprobante de Pago" class="w-full h-auto object-contain max-h-96 hover:opacity-90 transition">
                        </a>
                    </div>

                    <a href="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" target="_blank" class="block text-center text-xs text-cyan-400 hover:underline pt-1">
                        Abrir Imagen en Pantalla Completa ↗
                    </a>
                </div>

            </div>

        </div>

    </main>

</body>
</html>

