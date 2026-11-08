<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>¡Pedido Registrado con Éxito! - AFUZ TECH</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .glass-card {
            background: rgba(30, 41, 59, 0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col justify-between">

    <!-- HEADER -->
    <header class="border-b border-slate-800 bg-slate-900/80 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="AFUZ TECH" class="w-10 h-10 rounded-xl object-cover border border-cyan-500/40" />
                <span class="text-xl font-black text-white">AFUZ <span class="text-cyan-400">TECH</span></span>
            </a>
            <a href="/" class="text-xs font-semibold text-slate-400 hover:text-cyan-400">
                Ir a Inicio
            </a>
        </div>
    </header>

    <!-- CUERPO -->
    <main class="max-w-3xl mx-auto px-4 py-12 flex-1 w-full">

        <div class="glass-card rounded-3xl p-8 sm:p-10 border border-slate-800 text-center space-y-6 shadow-2xl relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-80 h-80 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Ícono éxito -->
            <div class="w-20 h-20 rounded-full bg-emerald-500/20 text-emerald-400 border-2 border-emerald-500/40 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 bg-emerald-950/60 border border-emerald-800/40 px-3.5 py-1 rounded-full">
                    ¡Pedido Recibido con Éxito!
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-white pt-2">
                    Gracias por tu compra, {{ $pedido->cliente_nombre }}
                </h1>
                <p class="text-sm text-slate-300 max-w-lg mx-auto">
                    Hemos registrado tu pedido en nuestro sistema. El comprobante de pago está en <strong class="text-amber-400">pendiente de verificación</strong>.
                </p>
            </div>

            <!-- CAJA NÚMERO DE PEDIDO -->
            <div class="bg-slate-900/90 rounded-2xl p-5 border border-slate-700/80 max-w-md mx-auto text-left space-y-3">
                <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                    <span class="text-xs text-slate-400 font-semibold">Número de Pedido:</span>
                    <span class="text-base font-black text-cyan-400 tracking-wider">#{{ $pedido->numero_pedido }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                    <span class="text-xs text-slate-400 font-semibold">Total Pagado:</span>
                    <span class="text-lg font-black text-white">S/ {{ number_format($pedido->total, 2) }}</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                    <span class="text-xs text-slate-400 font-semibold">Método de Pago:</span>
                    <span class="text-xs font-bold uppercase text-slate-200">{{ $pedido->metodo_pago }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-semibold">Estado Actual:</span>
                    @if($pedido->estado === 'pago confirmado')
                        <span class="text-xs font-bold text-emerald-400 bg-emerald-950/60 border border-emerald-800 px-2.5 py-0.5 rounded-full">✓ PAGO CONFIRMADO</span>
                    @elseif($pedido->estado === 'rechazado')
                        <span class="text-xs font-bold text-rose-400 bg-rose-950/60 border border-rose-800 px-2.5 py-0.5 rounded-full">✕ RECHAZADO</span>
                    @else
                        <span class="text-xs font-bold text-amber-400 bg-amber-950/60 border border-amber-800 px-2.5 py-0.5 rounded-full">⏳ PENDIENTE DE VERIFICACIÓN</span>
                    @endif
                </div>
            </div>

            <!-- BOTONES DE ACCIÓN: PDF Y WHATSAPP -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3 max-w-lg mx-auto">
                
                <!-- BOTÓN DESCARGAR PDF -->
                <a 
                    href="{{ route('pedidos.boleta.pdf', $pedido->numero_pedido) }}" 
                    class="w-full sm:w-1/3 py-3 px-3 bg-slate-800 hover:bg-slate-700 border border-slate-600 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 shadow-lg transition"
                >
                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Descargar PDF
                </a>

                <!-- BOTÓN VER PDF EN LÍNEA -->
                <a 
                    href="{{ route('pedidos.boleta.pdf', $pedido->numero_pedido) }}?ver=1" 
                    target="_blank"
                    class="w-full sm:w-1/3 py-3 px-3 bg-slate-800 hover:bg-slate-700 border border-slate-600 text-cyan-300 font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 shadow-lg transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Ver en Pantalla ↗
                </a>

                <!-- BOTÓN NOTIFICAR POR WHATSAPP AL VENDEDOR -->
                <a 
                    href="{{ $enlaceWhatsApp }}" 
                    target="_blank" 
                    class="w-full sm:w-1/3 py-3 px-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 shadow-lg shadow-emerald-950/50 transition transform hover:-translate-y-0.5"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Avisar WhatsApp
                </a>
            </div>

            <!-- COMPROBANTE SUBIDO -->
            <div class="pt-6 border-t border-slate-800 text-left">
                <h3 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Comprobante de Pago Adjuntado:</h3>
                <div class="p-3 bg-slate-900 rounded-xl border border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" target="_blank">
                            <img src="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" alt="Comprobante" class="w-14 h-14 object-cover rounded-lg border border-slate-700 hover:opacity-80 transition cursor-pointer">
                        </a>
                        <div>
                            <p class="text-xs font-bold text-white">Captura de Pago</p>
                            <p class="text-[11px] text-slate-400">Subida el {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('pedidos.comprobante', $pedido->numero_pedido) }}" target="_blank" class="text-xs bg-slate-800 hover:bg-slate-700 text-cyan-400 px-3 py-2 rounded-lg border border-slate-700 font-semibold transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Ver Imagen Completa ↗
                    </a>
                </div>
            </div>

            <div class="pt-2 text-center">
                <a href="/" class="text-xs text-slate-400 hover:text-white underline">
                    ← Volver a la Tienda Principal
                </a>
            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-800 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} AFUZ TECH. Atención al cliente: WhatsApp +51 938 561 206
    </footer>

    @if(session('limpiar_carrito'))
    <script>
        // Limpiar carrito local storage tras éxito
        localStorage.removeItem('afuz_carrito');
    </script>
    @endif

</body>
</html>

