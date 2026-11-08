<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de Administración - Pedidos | AFUZ TECH</title>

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
                <img src="{{ asset('images/logo.jpg') }}" alt="AFUZ TECH" class="w-10 h-10 rounded-xl object-cover border border-cyan-500/40" />
                <div>
                    <span class="text-xl font-black text-white">AFUZ <span class="text-cyan-400">TECH</span></span>
                    <span class="block text-[10px] uppercase font-bold text-cyan-400 tracking-wider">Panel de Administración de Pedidos</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden sm:inline-block text-xs text-slate-400">
                    Conectado como: <strong class="text-white">{{ auth()->user()->email ?? 'Admin' }}</strong>
                </span>
                <a href="/" target="_blank" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 px-3 py-1.5 rounded-lg border border-slate-700 transition">
                    Ver Tienda ↗
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs bg-rose-600/80 hover:bg-rose-600 text-white font-semibold px-3 py-1.5 rounded-lg transition">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- CONTENIDO -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">

        @if(session('mensaje'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-950/80 border border-emerald-600/50 text-emerald-200 text-xs">
                {{ session('mensaje') }}
            </div>
        @endif

        <!-- ESTADÍSTICAS / FILTROS RÁPIDOS -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('admin.pedidos.index') }}" class="p-4 rounded-xl border {{ empty($estado) ? 'border-cyan-500 bg-slate-900' : 'border-slate-800 bg-slate-900/50' }} hover:border-slate-700 transition">
                <span class="text-xs text-slate-400 block font-semibold">Total de Pedidos</span>
                <span class="text-2xl font-black text-white mt-1 block">{{ $totalPendientes + $totalConfirmados + $totalRechazados }}</span>
            </a>

            <a href="{{ route('admin.pedidos.index', ['estado' => 'pendiente de verificación']) }}" class="p-4 rounded-xl border {{ $estado === 'pendiente de verificación' ? 'border-amber-500 bg-amber-950/30' : 'border-slate-800 bg-slate-900/50' }} hover:border-slate-700 transition">
                <span class="text-xs text-amber-400 block font-semibold">⏳ Pendientes de Verificación</span>
                <span class="text-2xl font-black text-amber-400 mt-1 block">{{ $totalPendientes }}</span>
            </a>

            <a href="{{ route('admin.pedidos.index', ['estado' => 'pago confirmado']) }}" class="p-4 rounded-xl border {{ $estado === 'pago confirmado' ? 'border-emerald-500 bg-emerald-950/30' : 'border-slate-800 bg-slate-900/50' }} hover:border-slate-700 transition">
                <span class="text-xs text-emerald-400 block font-semibold">✓ Pagos Confirmados</span>
                <span class="text-2xl font-black text-emerald-400 mt-1 block">{{ $totalConfirmados }}</span>
            </a>

            <a href="{{ route('admin.pedidos.index', ['estado' => 'rechazado']) }}" class="p-4 rounded-xl border {{ $estado === 'rechazado' ? 'border-rose-500 bg-rose-950/30' : 'border-slate-800 bg-slate-900/50' }} hover:border-slate-700 transition">
                <span class="text-xs text-rose-400 block font-semibold">✕ Rechazados</span>
                <span class="text-2xl font-black text-rose-400 mt-1 block">{{ $totalRechazados }}</span>
            </a>
        </div>

        <!-- TABLA DE PEDIDOS -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Listado de Pedidos</h2>
                <span class="text-xs text-slate-400">Mostrando {{ $pedidos->count() }} pedidos</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/80 text-slate-400 font-bold uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="p-4">N° Pedido</th>
                            <th class="p-4">Fecha</th>
                            <th class="p-4">Cliente</th>
                            <th class="p-4">Destino</th>
                            <th class="p-4">Método</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Comprobante</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @forelse($pedidos as $pedido)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 font-bold text-cyan-400">
                                #{{ $pedido->numero_pedido }}
                            </td>
                            <td class="p-4 text-slate-400">
                                {{ $pedido->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-white">{{ $pedido->cliente_nombre }}</div>
                                <div class="text-[11px] text-slate-400">📱 {{ $pedido->cliente_celular }}</div>
                            </td>
                            <td class="p-4">
                                <div>{{ $pedido->departamento }}</div>
                                <div class="text-[10px] text-slate-400">{{ $pedido->tipo_entrega === 'recojo' ? 'Recojo en tienda' : 'Encomienda' }}</div>
                            </td>
                            <td class="p-4 uppercase font-semibold text-slate-200">
                                {{ $pedido->metodo_pago }}
                            </td>
                            <td class="p-4 font-black text-white text-sm">
                                S/ {{ number_format($pedido->total, 2) }}
                            </td>
                            <td class="p-4">
                                <a href="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-cyan-400 hover:underline">
                                    <img src="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" class="w-8 h-8 rounded object-cover border border-slate-700" alt="Comprobante">
                                    Ver Foto
                                </a>
                            </td>
                            <td class="p-4">
                                @if($pedido->estado === 'pago confirmado')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950/80 text-emerald-400 border border-emerald-800">
                                        ✓ Confirmado
                                    </span>
                                @elseif($pedido->estado === 'rechazado')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950/80 text-rose-400 border border-rose-800">
                                        ✕ Rechazado
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950/80 text-amber-400 border border-amber-800 animate-pulse">
                                        ⏳ Pendiente
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.pedidos.show', $pedido->id) }}" class="inline-block px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-semibold text-[11px] border border-slate-700 transition">
                                    Gestionar
                                </a>
                                <a href="{{ route('admin.pedidos.pdf', $pedido->id) }}" class="inline-block px-2.5 py-1.5 bg-cyan-950 hover:bg-cyan-900 text-cyan-400 rounded-lg text-[11px] border border-cyan-800 transition" title="Descargar Boleta PDF">
                                    PDF
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-slate-500">
                                No se encontraron pedidos registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $pedidos->links() }}
            </div>
        </div>

    </main>

</body>
</html>

