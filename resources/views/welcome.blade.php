<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AFUZ TECH - Tu Tienda de Tecnología e Innovación</title>

    <!-- Favicon / Logo de Pestaña -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        },
                        cyber: {
                            cyan: '#06b6d4',
                            blue: '#3b82f6',
                            purple: '#8b5cf6',
                            accent: '#10b981',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-nav {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }
        .glow-text {
            text-shadow: 0 0 25px rgba(99, 102, 241, 0.5);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased font-sans min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">

    <!-- TOP PROMO BAR -->
    <div class="bg-gradient-to-r from-indigo-700 via-purple-700 to-cyan-600 text-white text-xs md:text-sm py-2 px-4 text-center font-medium flex items-center justify-center gap-2 shadow-inner">
        <span class="inline-block px-2 py-0.5 rounded-full bg-white/20 text-white font-bold text-xs uppercase tracking-wide">Especial Cyber</span>
        <span>🚀 Envíos gratis a todo el país en compras superiores a S/ 199.00 | <strong>Hasta 40% OFF</strong> en Gaming y Laptops</span>
    </div>

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- LOGO -->
                <div class="flex items-center gap-3">
                    <a href="/" class="flex items-center gap-3 group">
                        <img 
                            src="{{ asset('images/logo.jpg') }}" 
                            alt="Logo AFUZ TECH" 
                            class="w-11 h-11 rounded-xl object-cover shadow-lg shadow-cyan-500/20 border border-cyan-500/40 group-hover:scale-105 transition-transform" 
                        />
                        <div>
                            <span class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-cyan-300 bg-clip-text text-transparent">AFUZ <span class="text-cyan-400">TECH</span></span>
                            <span class="block text-[10px] uppercase font-semibold text-cyan-400 tracking-widest -mt-1">Tecnología & Innovación</span>
                        </div>
                    </a>
                </div>

                <!-- SEARCH BAR (Real-time Filter) -->
                <div class="hidden md:flex flex-1 max-w-md mx-6">
                    <div class="relative w-full">
                        <input 
                            type="text" 
                            id="buscador" 
                            placeholder="Buscar laptops, smartphones, periféricos..." 
                            class="w-full bg-slate-900/90 text-sm text-slate-200 placeholder-slate-400 pl-11 pr-4 py-2.5 rounded-xl border border-slate-700/80 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition-all shadow-inner"
                        />
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- ACTIONS & USER MENU -->
                <div class="flex items-center gap-3 sm:gap-4">
                    
                    @if (Route::has('login'))
                        <div class="hidden lg:flex items-center gap-2">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-300 hover:text-white px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                                    Panel de Control
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-cyan-400 px-3 py-2 transition">
                                    Iniciar Sesión
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="text-sm font-semibold bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white px-4 py-2 rounded-xl transition">
                                        Crear Cuenta
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif

                    <!-- CARRITO BUTTON -->
                    <button 
                        id="boton-carrito" 
                        class="relative p-2.5 rounded-xl bg-slate-900 border border-slate-800 hover:border-slate-700 text-slate-200 hover:text-cyan-400 transition-all group flex items-center gap-2"
                        onclick="abrirCarrito()"
                    >
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span id="contador-carrito" class="absolute -top-1.5 -right-1.5 bg-gradient-to-r from-pink-500 to-rose-500 text-white font-bold text-xs w-5 h-5 rounded-full flex items-center justify-center shadow-md shadow-pink-500/40">
                            0
                        </span>
                    </button>

                    <!-- MOBILE MENU TOGGLE -->
                    <button class="md:hidden p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300" onclick="document.getElementById('mobile-search').classList.toggle('hidden')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- MOBILE SEARCH (TOGGLE) -->
            <div id="mobile-search" class="hidden md:hidden pb-4">
                <input 
                    type="text" 
                    id="buscador-movil" 
                    placeholder="Buscar productos..." 
                    class="w-full bg-slate-900 text-sm text-slate-200 placeholder-slate-400 px-4 py-2.5 rounded-xl border border-slate-700 focus:outline-none focus:border-cyan-400"
                />
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative overflow-hidden py-14 sm:py-20 lg:py-28 border-b border-slate-800/60">
        <!-- Background Glowing Orbs -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[350px] bg-gradient-to-tr from-indigo-600/25 via-cyan-500/20 to-purple-600/25 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Hero Content -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-indigo-950/80 border border-indigo-500/30 text-indigo-300 text-xs font-semibold tracking-wide shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        Nuevos Lanzamientos 2026 en Stock
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                        La mejor tecnología <br class="hidden sm:block" />
                        al alcance de tus <span class="bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent glow-text">manos.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-light">
                        Descubre laptops de alto rendimiento, smartphones de última generación, periféricos pro-gaming y audio de alta fidelidad con garantía oficial y despacho ultra rápido.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="#catalogo" class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-bold text-sm shadow-xl shadow-indigo-600/30 hover:shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                            <span>Explorar Catálogo</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                        <a href="#ofertas" class="px-7 py-3.5 rounded-xl bg-slate-900/90 hover:bg-slate-800 text-slate-200 border border-slate-700/80 font-semibold text-sm transition-all flex items-center gap-2">
                            <span>Ver Promociones</span>
                            <span class="text-xs bg-rose-500/20 text-rose-400 px-2 py-0.5 rounded-md font-bold">-40%</span>
                        </a>
                    </div>

                    <!-- Trust Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-800/80 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-white">+15.000</div>
                            <div class="text-xs text-slate-400 font-medium mt-0.5">Clientes Felices</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-cyan-400">100%</div>
                            <div class="text-xs text-slate-400 font-medium mt-0.5">Garantía Oficial</div>
                        </div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-purple-400">24/48h</div>
                            <div class="text-xs text-slate-400 font-medium mt-0.5">Envíos Exprés</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Graphic / Featured Showcase Card -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-sm sm:max-w-md glass-card rounded-2xl p-6 shadow-2xl shadow-indigo-950/80 border border-slate-700/60 overflow-hidden group">
                        
                        <!-- Glow highlight -->
                        <div class="absolute -right-20 -top-20 w-48 h-48 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>

                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-cyan-400 bg-cyan-950/70 border border-cyan-800/40 px-3 py-1 rounded-full">
                                ⭐ Producto Destacado
                            </span>
                            <span class="text-xs text-rose-400 font-semibold bg-rose-950/60 px-2.5 py-1 rounded-full">
                                Solo 4 en stock
                            </span>
                        </div>

                        <div class="relative h-60 w-full overflow-hidden rounded-xl bg-slate-900/60 flex items-center justify-center p-4">
                            <img 
                                src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=700&q=80" 
                                alt="MacBook Pro Retina" 
                                class="object-cover h-full w-full rounded-lg transform group-hover:scale-105 transition-transform duration-500"
                            />
                        </div>

                        <div class="mt-5 space-y-2">
                            <div class="flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 ml-1 font-semibold">(4.9/5 • 128 opiniones)</span>
                            </div>
                            <h3 class="text-xl font-bold text-white group-hover:text-cyan-400 transition-colors">
                                MacBook Pro 14" M3 Pro 18GB / 512GB
                            </h3>
                            <p class="text-xs text-slate-400 line-clamp-2">
                                Potencia extrema con el chip M3 Pro de Apple, pantalla Liquid Retina XDR de 120Hz y autonomía de hasta 22 horas.
                            </p>
                            
                            <div class="flex items-center justify-between pt-3 border-t border-slate-800">
                                <div>
                                    <span class="text-xs text-slate-500 line-through">S/ 2,199.00</span>
                                    <div class="text-2xl font-black text-cyan-400">S/ 1,899.00</div>
                                </div>
                                <button 
                                    onclick="agregarAlCarrito('MacBook Pro 14 M3 Pro', 1899.00, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=200&q=80')" 
                                    class="px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-xs font-bold shadow-lg transition-all flex items-center gap-1.5"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Añadir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TRUST PILLARS -->
    <section class="py-8 bg-slate-900/40 border-b border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                    <div class="w-12 h-12 rounded-lg bg-indigo-950 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-800/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Envíos a Todo el País</h4>
                        <p class="text-xs text-slate-400">Seguimiento en línea 24/7</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                    <div class="w-12 h-12 rounded-lg bg-cyan-950 text-cyan-400 flex items-center justify-center shrink-0 border border-cyan-800/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Garantía Directa</h4>
                        <p class="text-xs text-slate-400">12 meses por defecto de fábrica</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                    <div class="w-12 h-12 rounded-lg bg-emerald-950 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-800/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Pago por Yape o BCP</h4>
                        <p class="text-xs text-slate-400">Yape al instante o transferencia BCP</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-900/60 border border-slate-800">
                    <div class="w-12 h-12 rounded-lg bg-purple-950 text-purple-400 flex items-center justify-center shrink-0 border border-purple-800/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Soporte Especializado</h4>
                        <p class="text-xs text-slate-400">Atención técnica personalizada</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CATEGORIES SELECTOR -->
    <section class="py-12" id="categorias">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Categorías Populares</h2>
                    <p class="text-sm text-slate-400 mt-1">Explora nuestros departamentos de tecnología de punta</p>
                </div>

                <!-- CATEGORY FILTER BUTTONS -->
                <div class="flex flex-wrap gap-2" id="filtros-categorias">
                    <button onclick="filtrarCategoria('todas')" class="categoria-filtro active px-4 py-2 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-md transition-all">
                        Todas
                    </button>
                    <button onclick="filtrarCategoria('laptops')" class="categoria-filtro px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 border border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white transition-all">
                        💻 Laptops & PC
                    </button>
                    <button onclick="filtrarCategoria('smartphones')" class="categoria-filtro px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 border border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white transition-all">
                        📱 Smartphones
                    </button>
                    <button onclick="filtrarCategoria('audio')" class="categoria-filtro px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 border border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white transition-all">
                        🎧 Audio & Hi-Fi
                    </button>
                    <button onclick="filtrarCategoria('gaming')" class="categoria-filtro px-4 py-2 rounded-xl text-xs font-semibold bg-slate-900 border border-slate-800 text-slate-300 hover:border-slate-700 hover:text-white transition-all">
                        🎮 Gaming & Accesorios
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN PRODUCT CATALOG GRID -->
    <main class="pb-24 flex-1" id="catalogo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div id="grid-productos" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                
                <!-- PRODUCTO NUEVO: Tarjeta de Video GeForce GT 420 2GB -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="laptops" data-nombre="tarjeta de video 2 gb geforce gt 420 grafica gigabyte">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group flex items-center justify-center p-3">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-emerald-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Económico
                        </span>
                        <img 
                            src="{{ asset('images/gt420.jpg') }}" 
                            alt="Tarjeta de Video 2 GB GeForce GT 420" 
                            class="w-full h-full object-contain group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Componentes & PC</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Tarjeta de Video 2 GB GeForce GT 420</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Es una tarjeta gráfica básica con memoria DDR3 de 128 bits, núcleo a 700 MHz, salidas HDMI/DVI/VGA y soporte para DirectX 11, adecuada para tareas de oficina y multimedia.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.7 • 34 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 150.00</span>
                                <div class="text-lg font-black text-white">S/ 120.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Tarjeta de Video 2 GB GeForce GT 420', 120.00, '{{ asset('images/gt420.jpg') }}')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 1: Laptop Gamer -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="laptops" data-nombre="laptop asus rog strix g16 rtx 4070">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-indigo-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Top Gamer
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=600&q=80" 
                            alt="ASUS ROG Strix" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Laptops & PC</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">ASUS ROG Strix G16 (2026)</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Intel Core i9-14900HX, RTX 4070 8GB, 32GB DDR5, 1TB SSD NVMe, Pantalla 240Hz.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.9 • 87 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 1,850.00</span>
                                <div class="text-lg font-black text-white">S/ 1,649.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('ASUS ROG Strix G16', 1649.00, 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 2: Smartphone iPhone -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="smartphones" data-nombre="iphone 15 pro max 256gb titanio">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-rose-600 text-white px-2.5 py-1 rounded-lg shadow">
                            -15% OFF
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1695048133142-1a20484d2569?auto=format&fit=crop&w=600&q=80" 
                            alt="iPhone 15 Pro Max" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Smartphones</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">iPhone 15 Pro Max 256GB</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Cuerpo de titanio aeroespacial, Chip A17 Pro de alto rendimiento, cámara principal de 48 MP y USB-C.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.8 • 142 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 1,399.00</span>
                                <div class="text-lg font-black text-white">S/ 1,199.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('iPhone 15 Pro Max 256GB', 1199.00, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 3: Auriculares Sony -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="audio" data-nombre="auriculares sony wh-1000xm5 cancelacion de ruido">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-emerald-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Audio Hi-Res
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80" 
                            alt="Sony WH-1000XM5" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Audio & Hi-Fi</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Sony WH-1000XM5 Noise Cancelling</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Líderes en cancelación activa de ruido con procesador V1, sonido Hi-Res LDAC y hasta 30h de batería.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(5.0 • 210 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 399.00</span>
                                <div class="text-lg font-black text-white">S/ 349.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Sony WH-1000XM5', 349.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 4: Consola PlayStation 5 -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="gaming" data-nombre="consola playstation 5 slim 1tb dualsense">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-cyan-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Stock Limitado
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=600&q=80" 
                            alt="PlayStation 5" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Gaming & Consolas</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">PlayStation 5 Slim 1TB + Juego</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Edición Slim con disco SSD ultrarrápido de 1TB, audio 3D Tempest y gatillos adaptativos DualSense.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.9 • 312 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 549.00</span>
                                <div class="text-lg font-black text-white">S/ 499.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('PlayStation 5 Slim 1TB', 499.00, 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 5: Smartphone Samsung Galaxy S24 Ultra -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="smartphones" data-nombre="samsung galaxy s24 ultra 512gb galaxy ai">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-purple-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Galaxy AI
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&q=80" 
                            alt="Samsung Galaxy S24 Ultra" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Smartphones</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Samsung Galaxy S24 Ultra 512GB</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Pantalla Dynamic AMOLED 2X 120Hz, cámara de 200 MP, S-Pen integrado e inteligencia artificial.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.8 • 95 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 1,419.00</span>
                                <div class="text-lg font-black text-white">S/ 1,299.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Samsung Galaxy S24 Ultra', 1299.00, 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 6: Teclado Mecánico Custom -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="gaming" data-nombre="teclado mecanico keychron q1 pro inalambrico rgb">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-slate-700 text-white px-2.5 py-1 rounded-lg shadow">
                            Personalizable
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80" 
                            alt="Keychron Q1 Pro" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Gaming & Periféricos</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Teclado Mecánico Keychron Q1 Pro</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Chasis de aluminio CNC, switches lubricados hotswap, Bluetooth 5.1 y soporte QMK/VIA.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.9 • 64 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 230.00</span>
                                <div class="text-lg font-black text-white">S/ 199.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Keychron Q1 Pro', 199.00, 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 7: Apple Watch Series 9 -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="smartphones" data-nombre="smartwatch apple watch series 9 gps 45mm">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-blue-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Nuevo
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1579586337278-3befd40fd17a?auto=format&fit=crop&w=600&q=80" 
                            alt="Apple Watch Series 9" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Wearables & Relojes</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Apple Watch Series 9 GPS 45mm</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Chip S9 SiP, pantalla el doble de brillante con 2.000 nits, gesto de doble toque y sensor de oxígeno.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.8 • 175 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 449.00</span>
                                <div class="text-lg font-black text-white">S/ 399.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Apple Watch Series 9', 399.00, 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PRODUCT 8: Monitor Gamer Curvo -->
                <div class="tarjeta-producto glass-card rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-500/50 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-cyan-950/40 flex flex-col" data-categoria="gaming" data-nombre="monitor gamer samsung odyssey g7 27 240hz 1ms">
                    <div class="relative h-52 bg-slate-900 overflow-hidden group">
                        <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-rose-600 text-white px-2.5 py-1 rounded-lg shadow">
                            Oferta Flash
                        </span>
                        <img 
                            src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=600&q=80" 
                            alt="Samsung Odyssey G7" 
                            class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500"
                        />
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-cyan-400">Gaming & Pantallas</span>
                            <h3 class="text-base font-bold text-white mt-1 line-clamp-1">Samsung Odyssey G7 27" 240Hz</h3>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">Panel QLED Curvo 1000R WQHD, tiempo de respuesta de 1ms, compatibilidad G-Sync y FreeSync Premium Pro.</p>
                            <div class="mt-2 flex items-center gap-1 text-amber-400 text-xs">
                                ★★★★★ <span class="text-slate-400 text-[10px] ml-1 font-medium">(4.9 • 89 ventas)</span>
                            </div>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-800/80 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-500 line-through">S/ 699.00</span>
                                <div class="text-lg font-black text-white">S/ 579.00</div>
                            </div>
                            <button 
                                onclick="agregarAlCarrito('Samsung Odyssey G7 27', 579.00, 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=200&q=80')" 
                                class="p-2.5 rounded-xl bg-slate-800 hover:bg-cyan-500 hover:text-slate-950 text-cyan-400 transition-colors shadow"
                                title="Añadir al carrito"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- EMPTY SEARCH STATE -->
            <div id="sin-resultados" class="hidden text-center py-16">
                <div class="w-16 h-16 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-slate-500 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white">No encontramos productos para tu búsqueda</h3>
                <p class="text-sm text-slate-400 mt-1">Intenta con otros términos como "laptop", "iphone", "sony" o "gaming".</p>
                <button onclick="limpiarFiltros()" class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold">
                    Restablecer Filtros
                </button>
            </div>

        </div>
    </main>

    <!-- PROMOTIONAL BANNER SECTION -->
    <section class="py-16 bg-gradient-to-b from-transparent via-indigo-950/30 to-transparent border-t border-slate-800/70" id="ofertas">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative rounded-3xl overflow-hidden glass-card border border-indigo-500/30 p-8 sm:p-12 lg:p-16">
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <div class="max-w-2xl relative z-10 space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-cyan-950 text-cyan-400 text-xs font-extrabold uppercase tracking-widest border border-cyan-800/40">
                        ⚡ Tiempo Limitado
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white leading-tight">
                        Arma tu Setup Pro con hasta <span class="text-cyan-400">40% de Descuento</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300">
                        Equipa tu espacio de trabajo o estación de videojuegos con los componentes y periféricos más codiciados del mercado. Envío express incluido.
                    </p>
                    <div class="pt-4 flex flex-wrap gap-4">
                        <a href="#catalogo" class="px-6 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-slate-950 font-black text-sm shadow-lg shadow-cyan-500/30 transition-all">
                            Aprovechar Ofertas Ahora
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SHOPPING CART SLIDE-OVER DRAWER -->
    <div id="drawer-carrito" class="fixed inset-0 z-50 overflow-hidden hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="cerrarCarrito()"></div>

        <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
            <div class="pointer-events-auto w-screen max-w-md bg-slate-900 border-l border-slate-800 shadow-2xl flex flex-col">
                
                <!-- Drawer Header -->
                <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <h2 class="text-lg font-bold text-white">Tu Carrito de Compras</h2>
                    </div>
                    <button onclick="cerrarCarrito()" class="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Drawer Items List -->
                <div class="p-6 flex-1 overflow-y-auto space-y-4" id="items-carrito">
                    <!-- Populated dynamically via JS -->
                </div>

                <!-- Empty Cart State -->
                <div id="carrito-vacio" class="p-8 text-center flex-1 flex flex-col items-center justify-center">
                    <div class="w-16 h-16 rounded-full bg-slate-800/80 text-slate-500 flex items-center justify-center mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-300">Tu carrito está vacío</p>
                    <p class="text-xs text-slate-500 mt-1">Explora nuestro catálogo y agrega los mejores productos de tecnología.</p>
                </div>

                <!-- Drawer Footer -->
                <div class="p-6 border-t border-slate-800 bg-slate-950/60 space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">Subtotal estimado:</span>
                        <span id="subtotal-carrito" class="text-xl font-black text-cyan-400">S/ 0.00</span>
                    </div>
                    <p class="text-[11px] text-slate-500 text-center">Paga con Yape o Transferencia BCP y obtén tu boleta oficial en PDF.</p>
                    <button onclick="irAlCheckout()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 to-cyan-600 hover:from-emerald-400 hover:to-cyan-500 text-slate-950 font-black text-sm uppercase tracking-wide shadow-xl shadow-cyan-900/30 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Pagar y Generar Boleta
                    </button>
                    <button onclick="mostrarMetodosPago()" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold text-xs border border-slate-700 transition">
                        Ver Datos de Pago (Yape / BCP)
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL MÉTODOS DE PAGO -->
    <div id="modal-pago" class="fixed inset-0 z-[60] overflow-y-auto hidden" aria-labelledby="modal-pago-titulo" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-950/85 backdrop-blur-sm" onclick="cerrarModalPago()"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl shadow-indigo-950/80 overflow-hidden">

                <!-- Modal Header -->
                <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-white" id="modal-pago-titulo">Métodos de Pago</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Selecciona tu método preferido para completar la compra</p>
                    </div>
                    <button onclick="cerrarModalPago()" class="p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-6">

                    <!-- YAPE -->
                    <div class="rounded-xl border border-purple-500/40 bg-gradient-to-br from-purple-950/60 to-slate-900 p-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-600 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-purple-600/30">
                                Y
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Pagar con Yape</h4>
                                <p class="text-[11px] text-slate-400">Escanea el QR o yapea al número</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-5">
                            <!-- QR Code -->
                            <div class="w-44 h-44 rounded-xl overflow-hidden border-2 border-purple-500/50 shadow-lg shadow-purple-950/60 shrink-0 bg-white p-1">
                                <img 
                                    src="{{ asset('images/yape-qr.png') }}" 
                                    alt="QR Yape - AFUZ TECH" 
                                    class="w-full h-full object-contain rounded-lg"
                                />
                            </div>

                            <div class="space-y-3 text-center sm:text-left">
                                <div>
                                    <span class="text-[10px] uppercase tracking-widest text-purple-400 font-semibold">Número Yape</span>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-xl font-black text-white tracking-wider">938 561 206</span>
                                        <button onclick="copiarTexto('938561206', 'Número Yape')" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-cyan-400 transition" title="Copiar número">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-[11px] text-slate-400 leading-relaxed">
                                    Escanea el código QR con tu app de Yape o ingresa el número directamente. El pago se acredita al instante.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- TRANSFERENCIA BCP -->
                    <div class="rounded-xl border border-blue-500/40 bg-gradient-to-br from-blue-950/60 to-slate-900 p-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center text-white font-black text-xs shadow-lg shadow-blue-600/30">
                                BCP
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Transferencia BCP</h4>
                                <p class="text-[11px] text-slate-400">Transfiere directamente a nuestra cuenta</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 rounded-lg bg-slate-800/70 border border-slate-700/60">
                                <div>
                                    <span class="text-[10px] uppercase tracking-widest text-blue-400 font-semibold">N° de Cuenta BCP</span>
                                    <div class="text-lg font-black text-white tracking-wider mt-0.5">220-1384092-8036</div>
                                </div>
                                <button onclick="copiarTexto('22013840928036', 'Cuenta BCP')" class="p-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-400 hover:text-cyan-400 transition" title="Copiar cuenta">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-400 leading-relaxed">
                                Realiza la transferencia desde la app o banca en línea del BCP. Envía tu comprobante de pago para procesar tu pedido.
                            </p>
                        </div>
                    </div>

                    <!-- Nota importante -->
                    <div class="rounded-xl bg-amber-950/40 border border-amber-600/30 p-4 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-900/60 text-amber-400 flex items-center justify-center shrink-0 border border-amber-700/40 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-amber-300">Importante</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 leading-relaxed">
                                Después de realizar tu pago, envía la captura del comprobante junto con tu pedido por <strong class="text-white">WhatsApp al 938 561 206</strong> para confirmar y despachar tu orden.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="p-5 border-t border-slate-800 bg-slate-950/60">
                    <button onclick="cerrarModalPago()" class="w-full py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm transition border border-slate-700">
                        Cerrar
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="toast-alerta" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="bg-slate-900 border border-cyan-500/50 text-white px-5 py-3.5 rounded-2xl shadow-2xl shadow-cyan-950 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-cyan-950 text-cyan-400 flex items-center justify-center shrink-0 border border-cyan-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-white" id="toast-titulo">¡Producto Añadido!</p>
                <p class="text-[11px] text-slate-400" id="toast-mensaje">Se agregó al carrito de compras.</p>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-slate-950 border-t border-slate-800 text-slate-400 text-xs py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                
                <!-- Col 1 -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img 
                            src="{{ asset('images/logo.jpg') }}" 
                            alt="AFUZ TECH" 
                            class="w-9 h-9 rounded-lg object-cover border border-cyan-500/30" 
                        />
                        <span class="text-lg font-bold text-white">AFUZ <span class="text-cyan-400">TECH</span></span>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        Líderes en venta y distribución de artículos tecnológicos, componentes de PC, smartphones y gaming. Calidad y garantía garantizadas.
                    </p>
                </div>

                <!-- Col 2 -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-3">Departamentos</h4>
                    <ul class="space-y-2">
                        <li><a href="#catalogo" onclick="filtrarCategoria('laptops')" class="hover:text-cyan-400 transition">Laptops & Portátiles</a></li>
                        <li><a href="#catalogo" onclick="filtrarCategoria('smartphones')" class="hover:text-cyan-400 transition">Smartphones & Accesorios</a></li>
                        <li><a href="#catalogo" onclick="filtrarCategoria('audio')" class="hover:text-cyan-400 transition">Audio & Sonido</a></li>
                        <li><a href="#catalogo" onclick="filtrarCategoria('gaming')" class="hover:text-cyan-400 transition">Gaming & Consolas</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-3">Atención al Cliente</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-cyan-400 transition">Centro de Ayuda y Preguntas Frecuentes</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition">Políticas de Envíos y Entregas</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition">Garantías y Devoluciones</a></li>
                        <li><a href="#" class="hover:text-cyan-400 transition">Términos de Servicio y Privacidad</a></li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-3">Suscríbete a Novedades</h4>
                    <p class="text-slate-400 text-xs mb-3">Recibe cupones exclusivos de hasta 20% OFF en tu primera compra.</p>
                    <form onsubmit="event.preventDefault(); mostrarToast('¡Gracias por suscribirte!', 'Te enviaremos las mejores promociones.');" class="flex gap-2">
                        <input type="email" required placeholder="tu@correo.com" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-400" />
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl text-xs transition">
                            Unirse
                        </button>
                    </form>
                </div>

            </div>

            <div class="pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-500">
                <p>&copy; {{ date('Y') }} AFUZ TECH Inc. Todos los derechos reservados. Desarrollado con Laravel, Inertia & React.</p>
                <div class="flex items-center gap-4">
                    <span>Aceptamos: Yape • Transferencia BCP</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- INTERACTIVE JAVASCRIPT LOGIC -->
    <script>
        // State
        let carrito = [];
        try {
            const guardado = localStorage.getItem('afuz_carrito');
            if (guardado) {
                carrito = JSON.parse(guardado);
            }
        } catch(e) {
            carrito = [];
        }

        // Real-time Search and Category Filter
        const inputBuscador = document.getElementById('buscador');
        const inputBuscadorMovil = document.getElementById('buscador-movil');
        const tarjetas = document.querySelectorAll('.tarjeta-producto');
        const emptyState = document.getElementById('sin-resultados');
        let categoriaActiva = 'todas';

        function filtrarProductos() {
            const query = (inputBuscador.value || inputBuscadorMovil.value || '').toLowerCase().trim();
            let visibles = 0;

            tarjetas.forEach(tarjeta => {
                const nombre = tarjeta.getAttribute('data-nombre') || '';
                const categoria = tarjeta.getAttribute('data-categoria') || '';

                const coincideQuery = query === '' || nombre.includes(query);
                const coincideCategoria = categoriaActiva === 'todas' || categoria === categoriaActiva;

                if (coincideQuery && coincideCategoria) {
                    tarjeta.style.display = 'flex';
                    visibles++;
                } else {
                    tarjeta.style.display = 'none';
                }
            });

            if (visibles === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        inputBuscador.addEventListener('input', () => {
            if (inputBuscadorMovil) inputBuscadorMovil.value = inputBuscador.value;
            filtrarProductos();
        });

        if (inputBuscadorMovil) {
            inputBuscadorMovil.addEventListener('input', () => {
                inputBuscador.value = inputBuscadorMovil.value;
                filtrarProductos();
            });
        }

        function filtrarCategoria(cat) {
            categoriaActiva = cat;

            // Update UI buttons
            const botones = document.querySelectorAll('.categoria-filtro');
            botones.forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('bg-slate-900', 'text-slate-300');
            });

            // Target matching button
            event.target.classList.remove('bg-slate-900', 'text-slate-300');
            event.target.classList.add('bg-indigo-600', 'text-white');

            filtrarProductos();
        }

        function limpiarFiltros() {
            inputBuscador.value = '';
            if (inputBuscadorMovil) inputBuscadorMovil.value = '';
            categoriaActiva = 'todas';
            filtrarProductos();
        }

        // Cart Operations
        // Inicializar carrito desde localStorage si existe
        try {
            const guardado = localStorage.getItem('afuz_carrito');
            if (guardado) {
                carrito = JSON.parse(guardado);
            }
        } catch(e) {
            carrito = [];
        }

        function sincronizarStorage() {
            localStorage.setItem('afuz_carrito', JSON.stringify(carrito));
        }

        function agregarAlCarrito(nombre, precio, imagen) {
            const index = carrito.findIndex(item => item.nombre === nombre);
            if (index > -1) {
                carrito[index].cantidad++;
            } else {
                carrito.push({ nombre, precio, imagen, cantidad: 1 });
            }
            sincronizarStorage();
            actualizarCarritoUI();
            mostrarToast('¡Producto Añadido!', `${nombre} se agregó al carrito.`);
        }

        function cambiarCantidad(nombre, cambio) {
            const index = carrito.findIndex(item => item.nombre === nombre);
            if (index > -1) {
                carrito[index].cantidad += cambio;
                if (carrito[index].cantidad <= 0) {
                    carrito.splice(index, 1);
                }
            }
            sincronizarStorage();
            actualizarCarritoUI();
        }

        function formatearPrecio(monto) {
            return 'S/ ' + Number(monto).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function actualizarCarritoUI() {
            const contador = document.getElementById('contador-carrito');
            const listaItems = document.getElementById('items-carrito');
            const carritoVacio = document.getElementById('carrito-vacio');
            const subtotalEl = document.getElementById('subtotal-carrito');

            const totalCantidad = carrito.reduce((sum, item) => sum + item.cantidad, 0);
            contador.innerText = totalCantidad;

            if (carrito.length === 0) {
                carritoVacio.classList.remove('hidden');
                listaItems.innerHTML = '';
                subtotalEl.innerText = 'S/ 0.00';
                return;
            }

            carritoVacio.classList.add('hidden');
            let subtotal = 0;
            listaItems.innerHTML = '';

            carrito.forEach(item => {
                const totalItem = item.precio * item.cantidad;
                subtotal += totalItem;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'flex items-center gap-3 p-3 rounded-xl bg-slate-800/60 border border-slate-700/60';
                itemDiv.innerHTML = `
                    <img src="${item.imagen}" alt="${item.nombre}" class="w-14 h-14 object-cover rounded-lg bg-slate-900 shrink-0">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-bold text-white truncate">${item.nombre}</h4>
                        <div class="text-xs text-cyan-400 font-bold mt-0.5">${formatearPrecio(item.precio)}</div>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="cambiarCantidad('${item.nombre}', -1)" class="w-5 h-5 rounded bg-slate-700 hover:bg-slate-600 text-white flex items-center justify-center text-xs font-bold">-</button>
                            <span class="text-xs text-white font-semibold">${item.cantidad}</span>
                            <button onclick="cambiarCantidad('${item.nombre}', 1)" class="w-5 h-5 rounded bg-slate-700 hover:bg-slate-600 text-white flex items-center justify-center text-xs font-bold">+</button>
                        </div>
                    </div>
                    <button onclick="eliminarDelCarrito('${item.nombre}')" class="text-slate-500 hover:text-rose-400 p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                `;
                listaItems.appendChild(itemDiv);
            });

            subtotalEl.innerText = formatearPrecio(subtotal);
        }

        function eliminarDelCarrito(nombre) {
            carrito = carrito.filter(item => item.nombre !== nombre);
            sincronizarStorage();
            actualizarCarritoUI();
        }

        function irAlCheckout() {
            if (carrito.length === 0) {
                mostrarToast('Carrito Vacío', 'Agrega algún producto antes de continuar.');
                return;
            }
            sincronizarStorage();
            window.location.href = "{{ route('pedidos.checkout') }}";
        }

        function abrirCarrito() {
            document.getElementById('drawer-carrito').classList.remove('hidden');
        }

        function cerrarCarrito() {
            document.getElementById('drawer-carrito').classList.add('hidden');
        }

        function finalizarCompra() {
            irAlCheckout();
        }

        function mostrarMetodosPago() {
            if (carrito.length === 0) {
                mostrarToast('Carrito Vacío', 'Agrega algún producto antes de continuar.');
                return;
            }
            document.getElementById('modal-pago').classList.remove('hidden');
        }

        function cerrarModalPago() {
            document.getElementById('modal-pago').classList.add('hidden');
        }

        function copiarTexto(texto, nombre) {
            navigator.clipboard.writeText(texto).then(() => {
                mostrarToast('¡Copiado!', `${nombre} copiado al portapapeles.`);
            }).catch(() => {
                // Fallback para navegadores sin clipboard API
                const input = document.createElement('input');
                input.value = texto;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                mostrarToast('¡Copiado!', `${nombre} copiado al portapapeles.`);
            });
        }

        // Toast feedback
        let toastTimeout;
        function mostrarToast(titulo, mensaje) {
            const toast = document.getElementById('toast-alerta');
            document.getElementById('toast-titulo').innerText = titulo;
            document.getElementById('toast-mensaje').innerText = mensaje;

            toast.classList.remove('translate-y-24', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-24', 'opacity-0');
            }, 3000);
        }

        // Cargar estado inicial del carrito
        actualizarCarritoUI();
    </script>
</body>
</html>
