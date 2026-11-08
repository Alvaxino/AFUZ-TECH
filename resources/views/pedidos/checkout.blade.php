<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finalizar Compra - AFUZ TECH</title>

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
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col">

    <!-- NAVBAR SIMPLE -->
    <header class="border-b border-slate-800 bg-slate-900/80 sticky top-0 z-40 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="AFUZ TECH" class="w-10 h-10 rounded-xl object-cover border border-cyan-500/40 shadow-md shadow-cyan-500/20" />
                <div>
                    <span class="text-xl font-black bg-gradient-to-r from-white via-slate-100 to-cyan-300 bg-clip-text text-transparent">AFUZ <span class="text-cyan-400">TECH</span></span>
                    <span class="block text-[10px] uppercase font-bold text-cyan-400 tracking-wider">Pasarela de Pago Segura</span>
                </div>
            </a>
            <a href="/" class="text-xs font-semibold text-slate-400 hover:text-cyan-400 flex items-center gap-1.5 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Seguir comprando
            </a>
        </div>
    </header>

    <!-- CONTENIDO CHECKOUT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex-1 w-full">
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Completar y Verificar Pedido</h1>
            <p class="text-sm text-slate-400 mt-1">Ingresa tus datos de envío, realiza tu pago por Yape o BCP y sube tu comprobante.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-950/80 border border-rose-600/50 text-rose-200 text-xs space-y-1">
                <strong class="font-bold text-sm block">Por favor corrige los siguientes errores:</strong>
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pedidos.store') }}" method="POST" enctype="multipart/form-data" id="form-checkout" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            <input type="hidden" name="carrito_data" id="input-carrito-data" value="">

            <!-- COLUMNA IZQUIERDA: FORMULARIO CLIENTE + PAGO -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. DATOS DEL CLIENTE -->
                <div class="glass-card rounded-2xl p-6 border border-slate-800 space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-800">
                        <span class="w-6 h-6 rounded-full bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-xs font-black">1</span>
                        <h2 class="text-base font-bold text-white">Datos de Contacto y Envío</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Nombre Completo *</label>
                            <input 
                                type="text" 
                                name="cliente_nombre" 
                                value="{{ old('cliente_nombre') }}" 
                                required 
                                placeholder="Ej. Juan Pérez Quispe"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Celular / WhatsApp *</label>
                            <input 
                                type="tel" 
                                name="cliente_celular" 
                                value="{{ old('cliente_celular') }}" 
                                required 
                                placeholder="Ej. 987654321"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">DNI (Opcional)</label>
                            <input 
                                type="text" 
                                name="cliente_dni" 
                                value="{{ old('cliente_dni') }}" 
                                placeholder="Ej. 72345678"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Departamento del Perú *</label>
                            <select 
                                name="departamento" 
                                required 
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            >
                                <option value="">Selecciona departamento</option>
                                @foreach(['Amazonas','Áncash','Apurímac','Arequipa','Ayacucho','Cajamarca','Callao','Cusco','Huancavelica','Huánuco','Ica','Junín','La Libertad','Lambayeque','Lima','Loreto','Madre de Dios','Moquegua','Pasco','Piura','Puno','San Martín','Tacna','Tumbes','Ucayali'] as $dep)
                                    <option value="{{ $dep }}" {{ old('departamento', 'Ayacucho') == $dep ? 'selected' : '' }}>{{ $dep }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Modalidad de Entrega *</label>
                            <select 
                                name="tipo_entrega" 
                                id="select-tipo-entrega"
                                required 
                                onchange="actualizarModoEntrega()"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            >
                                <option value="envio_encomienda" {{ old('tipo_entrega') == 'envio_encomienda' ? 'selected' : '' }}>Envío por Encomienda / Domicilio</option>
                                <option value="recojo" {{ old('tipo_entrega') == 'recojo' ? 'selected' : '' }}>Recojo Personal en Tienda / Agencia</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2" id="box-encomienda">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Empresa de Encomienda Preferida (Opcional)</label>
                            <input 
                                type="text" 
                                name="empresa_encomienda" 
                                value="{{ old('empresa_encomienda', 'Shalom / Olva Courier') }}" 
                                placeholder="Ej. Shalom, Olva Courier, Marvisur, Móvil Bus"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Dirección de Entrega o Agencia de Destino *</label>
                            <textarea 
                                name="direccion_entrega" 
                                rows="2" 
                                required 
                                placeholder="Indica tu dirección exacta o la agencia donde deseas recoger el paquete"
                                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-400"
                            >{{ old('direccion_entrega') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. MÉTODO DE PAGO Y SUBIDA DE COMPROBANTE -->
                <div class="glass-card rounded-2xl p-6 border border-slate-800 space-y-5">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-800">
                        <span class="w-6 h-6 rounded-full bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-xs font-black">2</span>
                        <h2 class="text-base font-bold text-white">Elige tu Método de Pago</h2>
                    </div>

                    <!-- Selector Yape / BCP -->
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="metodo_pago" value="yape" class="peer sr-only" checked onchange="cambiarMetodoPago('yape')">
                            <div class="p-4 rounded-xl bg-slate-900 border-2 border-slate-700 peer-checked:border-purple-500 peer-checked:bg-purple-950/30 transition-all flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-purple-600 text-white font-black flex items-center justify-center text-sm shadow">Y</div>
                                <div>
                                    <div class="text-sm font-bold text-white">Yape</div>
                                    <div class="text-[11px] text-slate-400">Pago móvil rápido</div>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="metodo_pago" value="bcp" class="peer sr-only" onchange="cambiarMetodoPago('bcp')">
                            <div class="p-4 rounded-xl bg-slate-900 border-2 border-slate-700 peer-checked:border-blue-500 peer-checked:bg-blue-950/30 transition-all flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-blue-600 text-white font-black flex items-center justify-center text-xs shadow">BCP</div>
                                <div>
                                    <div class="text-sm font-bold text-white">Transferencia BCP</div>
                                    <div class="text-[11px] text-slate-400">Cta corriente / móvil</div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- CAJA DATOS YAPE -->
                    <div id="info-pago-yape" class="p-4 rounded-xl bg-purple-950/40 border border-purple-500/40 space-y-4">
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <div class="w-36 h-36 rounded-xl bg-white p-1 shrink-0 shadow-lg border border-purple-400/50">
                                <img src="{{ asset('images/yape-qr.png') }}" alt="QR Yape" class="w-full h-full object-contain rounded-lg">
                            </div>
                            <div class="space-y-2 text-center sm:text-left">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-300">Escanea el QR o Yapea al:</span>
                                <div class="text-2xl font-black text-white tracking-wider">938 561 206</div>
                                <p class="text-xs text-slate-300 leading-relaxed">
                                    Titular: <strong>AFUZ TECH</strong>.<br>
                                    Asegúrate de pagar el monto exacto indicado en el resumen.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- CAJA DATOS BCP -->
                    <div id="info-pago-bcp" class="hidden p-4 rounded-xl bg-blue-950/40 border border-blue-500/40 space-y-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-300">Datos de la Cuenta BCP:</span>
                        <div class="p-3 bg-slate-900/90 rounded-lg border border-slate-700 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase text-slate-400 font-semibold block">N° de Cuenta Corriente BCP</span>
                                <span class="text-lg font-black text-white tracking-wider">220-1384092-8036</span>
                            </div>
                            <button type="button" onclick="navigator.clipboard.writeText('22013840928036'); alert('Cuenta BCP copiada');" class="text-xs bg-slate-800 hover:bg-slate-700 text-cyan-400 px-3 py-1.5 rounded-lg border border-slate-600 transition">
                                Copiar
                            </button>
                        </div>
                        <p class="text-xs text-slate-300">Titular: <strong>AFUZ TECH</strong>. Puedes transferir por Banca Móvil, Yape (plinear a BCP) o Agente BCP.</p>
                    </div>

                    <!-- 3. SUBIR CAPTURA DEL COMPROBANTE -->
                    <div class="space-y-2 pt-2">
                        <label class="block text-xs font-semibold text-slate-300">
                            Adjunta la captura del comprobante de pago * (JPG o PNG, máx 4MB)
                        </label>
                        <div class="border-2 border-dashed border-slate-700 hover:border-cyan-500 rounded-2xl p-5 text-center bg-slate-900/60 transition cursor-pointer relative" onclick="document.getElementById('input-comprobante').click()">
                            <input 
                                type="file" 
                                name="comprobante_pago" 
                                id="input-comprobante" 
                                required 
                                accept="image/jpeg,image/png,image/jpg" 
                                class="hidden" 
                                onchange="previsualizarComprobante(event)"
                            >
                            <div id="preview-placeholder" class="space-y-1">
                                <svg class="w-8 h-8 text-cyan-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-xs font-semibold text-white">Haz clic aquí para seleccionar o tomar foto de tu comprobante</p>
                                <p class="text-[11px] text-slate-400">Formatos permitidos: JPG, PNG hasta 4 MB</p>
                            </div>
                            <div id="preview-container" class="hidden">
                                <img id="preview-img" src="" alt="Vista previa" class="max-h-48 mx-auto rounded-lg shadow-md border border-slate-700 object-contain">
                                <p class="text-xs text-cyan-400 font-semibold mt-2" id="preview-nombre-archivo"></p>
                                <p class="text-[10px] text-slate-400">Haz clic para cambiar la imagen</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- COLUMNA DERECHA: RESUMEN DEL PEDIDO -->
            <div class="lg:col-span-5 space-y-6">
                <div class="glass-card rounded-2xl p-6 border border-slate-800 sticky top-28 space-y-5">
                    <h2 class="text-base font-bold text-white pb-3 border-b border-slate-800 flex items-center justify-between">
                        <span>Resumen del Carrito</span>
                        <span id="cant-items-resumen" class="text-xs font-semibold text-cyan-400 bg-cyan-950/80 px-2.5 py-0.5 rounded-full border border-cyan-800/40">0 items</span>
                    </h2>

                    <!-- Lista de productos -->
                    <div id="lista-resumen-productos" class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        <!-- Populated by JS -->
                    </div>

                    <!-- Totales -->
                    <div class="pt-4 border-t border-slate-800 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-400">
                            <span>Subtotal:</span>
                            <span id="resumen-subtotal" class="font-bold text-white">S/ 0.00</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Costo de Envío:</span>
                            <span id="resumen-envio" class="font-semibold text-emerald-400">GRATIS</span>
                        </div>
                        <div class="flex justify-between text-base font-black text-white pt-2 border-t border-slate-800/80">
                            <span>Total a Pagar:</span>
                            <span id="resumen-total" class="text-2xl text-cyan-400 font-black">S/ 0.00</span>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        id="btn-confirmar-pedido"
                        class="w-full py-4 bg-gradient-to-r from-emerald-500 to-cyan-600 hover:from-emerald-400 hover:to-cyan-500 text-slate-950 font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-cyan-900/30 transition-all flex items-center justify-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Confirmar y Enviar Pedido
                    </button>

                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                        Al confirmar, se guardará tu pedido, recibirás tu <strong>Boleta en PDF</strong> y se abrirá WhatsApp para validar tu comprobante.
                    </p>
                </div>
            </div>
        </form>
    </main>

    <script>
        // Cargar productos desde localStorage del carrito de welcome
        let carrito = [];
        try {
            const raw = localStorage.getItem('afuz_carrito');
            if (raw) {
                carrito = JSON.parse(raw);
            }
        } catch (e) {
            carrito = [];
        }

        // Si no hay productos, redirigir
        if (!carrito || carrito.length === 0) {
            alert('Tu carrito está vacío. Serás redirigido al catálogo.');
            window.location.href = '/#catalogo';
        }

        // Asignar al input hidden para enviar por POST
        document.getElementById('input-carrito-data').value = JSON.stringify(carrito);

        function formatoMoneda(monto) {
            return 'S/ ' + Number(monto).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function renderResumen() {
            const cont = document.getElementById('lista-resumen-productos');
            cont.innerHTML = '';
            let subtotal = 0;
            let totalItems = 0;

            carrito.forEach(p => {
                const totalItem = p.precio * p.cantidad;
                subtotal += totalItem;
                totalItems += p.cantidad;

                const item = document.createElement('div');
                item.className = 'flex items-center gap-3 p-2.5 rounded-xl bg-slate-900/70 border border-slate-800 text-xs';
                item.innerHTML = `
                    <img src="${p.imagen}" alt="${p.nombre}" class="w-12 h-12 object-cover rounded-lg bg-slate-950 shrink-0">
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-white truncate">${p.nombre}</p>
                        <p class="text-slate-400 mt-0.5">${p.cantidad} x ${formatoMoneda(p.precio)}</p>
                    </div>
                    <div class="font-bold text-cyan-400 shrink-0">
                        ${formatoMoneda(totalItem)}
                    </div>
                `;
                cont.appendChild(item);
            });

            document.getElementById('cant-items-resumen').innerText = `${totalItems} items`;
            document.getElementById('resumen-subtotal').innerText = formatoMoneda(subtotal);

            const tipoEntrega = document.getElementById('select-tipo-entrega').value;
            let costoEnvio = (subtotal >= 199 || tipoEntrega === 'recojo') ? 0 : 15;

            const envioEl = document.getElementById('resumen-envio');
            if (costoEnvio === 0) {
                envioEl.innerText = 'GRATIS';
                envioEl.className = 'font-semibold text-emerald-400';
            } else {
                envioEl.innerText = formatoMoneda(costoEnvio);
                envioEl.className = 'font-semibold text-white';
            }

            const total = subtotal + costoEnvio;
            document.getElementById('resumen-total').innerText = formatoMoneda(total);
        }

        function actualizarModoEntrega() {
            const val = document.getElementById('select-tipo-entrega').value;
            const box = document.getElementById('box-encomienda');
            if (val === 'recojo') {
                box.classList.add('hidden');
            } else {
                box.classList.remove('hidden');
            }
            renderResumen();
        }

        function cambiarMetodoPago(metodo) {
            const boxYape = document.getElementById('info-pago-yape');
            const boxBcp = document.getElementById('info-pago-bcp');
            if (metodo === 'yape') {
                boxYape.classList.remove('hidden');
                boxBcp.classList.add('hidden');
            } else {
                boxYape.classList.add('hidden');
                boxBcp.classList.remove('hidden');
            }
        }

        function previsualizarComprobante(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 4 * 1024 * 1024) {
                    alert('La imagen seleccionada supera los 4 MB. Elige una imagen más liviana.');
                    event.target.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                    document.getElementById('preview-nombre-archivo').innerText = file.name;
                    document.getElementById('preview-placeholder').classList.add('hidden');
                    document.getElementById('preview-container').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        renderResumen();
    </script>
</body>
</html>

