<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - AFUZ TECH Admin</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl relative overflow-hidden">
        <!-- Glow highlight -->
        <div class="absolute -right-20 -top-20 w-48 h-48 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center gap-3 group">
                <img src="{{ asset('images/logo.jpg') }}" alt="AFUZ TECH" class="w-12 h-12 rounded-xl object-cover border border-cyan-500/40 shadow-lg shadow-cyan-500/20" />
                <div class="text-left">
                    <span class="text-2xl font-black bg-gradient-to-r from-white via-slate-100 to-cyan-300 bg-clip-text text-transparent">AFUZ <span class="text-cyan-400">TECH</span></span>
                    <span class="block text-[10px] uppercase font-bold text-cyan-400 tracking-widest">Panel de Administración</span>
                </div>
            </a>
            <h1 class="text-lg font-bold text-white mt-6">Acceso Administrativo</h1>
            <p class="text-xs text-slate-400 mt-1">Inicia sesión para gestionar pedidos y verificar pagos</p>
        </div>

        @if(session('mensaje'))
            <div class="mb-4 p-3 bg-emerald-950/60 border border-emerald-700/50 rounded-xl text-emerald-300 text-xs">
                {{ session('mensaje') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-rose-950/60 border border-rose-700/50 rounded-xl text-rose-300 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">Correo Electrónico</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email', 'alvaro.fuentes.27@unsch.edu.pe') }}"
                    required 
                    autofocus
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400 transition"
                    placeholder="alvaro.fuentes.27@unsch.edu.pe"
                />
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400 transition"
                    placeholder="••••••••"
                />
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-950 border-slate-700 text-cyan-500 focus:ring-0">
                    <span>Recordar sesión</span>
                </label>
                <a href="/" class="text-cyan-400 hover:underline">Volver a la tienda</a>
            </div>

            <button 
                type="submit" 
                class="w-full mt-4 py-3 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-bold text-sm rounded-xl shadow-lg shadow-indigo-600/30 transition-all"
            >
                Entrar al Panel
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-800 text-center text-[11px] text-slate-500">
            Usuario admin por defecto: <strong>alvaro.fuentes.27@unsch.edu.pe</strong>
        </div>
    </div>

</body>
</html>

