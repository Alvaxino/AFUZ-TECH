# Reglas de Negocio, Convenciones y Arquitectura del Sistema

Este documento establece los estándares de desarrollo, convenciones de nomenclatura en español, arquitectura y directrices técnicas para el proyecto basado en **Laravel** con **Inertia.js** y **React**.

---

## 1. Stack Tecnológico Oficial

- **Backend:** PHP 8.1+ | Laravel 10.x
- **Capa de Conexión:** [Inertia.js](https://inertiajs.com/) (Adaptador Laravel + React)
- **Frontend:** React 18+ | Vite (Empaquetador y HMR)
- **Base de Datos:** MySQL / PostgreSQL / MariaDB
- **Estilos:** Tailwind CSS o CSS Modules (según requerimiento de diseño)

---

## 2. Convenciones de Nomenclatura (Estándar en Español)

Para mantener la consistencia en todo el ciclo de desarrollo, **todas las entidades del dominio de negocio, tablas, modelos y controladores deben nombrarse en español**.

### 2.1. Base de Datos

| Elemento | Formato / Notación | Idioma | Ejemplo | Regla / Justificación |
| :--- | :--- | :--- | :--- | :--- |
| **Tablas** | `snake_case` (Plural) | Español | `usuarios`, `roles`, `categorias`, `productos`, `detalle_pedidos` | Nombres en plural descriptivos de la entidad. |
| **Campos / Columnas** | `snake_case` (Singular) | Español | `id`, `nombre`, `correo_electronico`, `telefono`, `estado`, `precio_unitario` | Nombres claros que describan el dato sin abreviaciones crípticas. |
| **Claves Primarias** | `snake_case` | Español/Estándar | `id` (autoincremental o UUID) | Clave primaria simple estándar. |
| **Claves Foráneas** | `snake_case` (Singular) | Español | `usuario_id`, `rol_id`, `categoria_id` | Estructura: `{nombre_entidad_singular}_id`. Facilita la resolución automática en relaciones. |
| **Tablas Pivote (N:M)** | `snake_case` (Singular) | Español | `permiso_rol`, `categoria_producto` | Entidades involucradas en singular, ordenadas alfabéticamente. |
| **Marcas de Tiempo** | `snake_case` | Estándar Laravel | `created_at`, `updated_at`, `deleted_at` | Se mantienen los timestamps nativos de Laravel para máxima compatibilidad con Eloquent. |

> [!IMPORTANT]
> **Definición explícita de nombres de tabla en Eloquent:**
> Dado que el motor de pluralización interno de Laravel asume gramática inglesa (por ejemplo, pluraliza `Pais` como `paises` o falla con palabras irregulares), **es obligatorio especificar siempre la propiedad `$table`** en los modelos Eloquent.

---

### 2.2. Modelos Eloquent

- **Ubicación:** `app/Models/`
- **Nomenclatura:** `PascalCase` en **singular** y en **español**.
- **Reglas obligatorias en cada modelo:**
  1. Definir `$table` explícitamente con el nombre de la tabla en plural.
  2. Definir `$fillable` con los campos permitidos para asignación masiva en español.
  3. Definir las relaciones con métodos en `camelCase` en español.

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    // 1. Nombre explícito de la tabla en español
    protected $table = 'productos';

    // 2. Atributos asignables en masa
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio_unitario',
        'stock_disponible',
        'activo',
    ];

    // 3. Casts de atributos
    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'stock_disponible' => 'integer',
        'activo' => 'boolean',
    ];

    // 4. Relaciones en camelCase y en español
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function detallesPedido(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'producto_id');
    }
}
```

---

### 2.3. Controladores (Controllers)

- **Ubicación:** `app/Http/Controllers/`
- **Nomenclatura:** `PascalCase` en **singular** y en **español**, con el sufijo `Controller` (ej. `UsuarioController`, `ProductoController`, `CategoriaController`, `PedidoController`).
- **Retorno:** Los controladores deben retornar respuestas a través de la facade `Inertia::render()` hacia componentes React ubicados en `resources/js/Pages/`.
- **Métodos RESTful Estándar:**
  - `index()`: Listar registros y renderizar la vista principal.
  - `create()`: Renderizar formulario de creación.
  - `store(Request $request)`: Validar y persistir nuevo registro; redirigir con mensaje flash.
  - `show($id)`: Visualizar un registro en detalle.
  - `edit($id)`: Renderizar formulario de edición con datos cargados.
  - `update(Request $request, $id)`: Validar y actualizar registro existente.
  - `destroy($id)`: Eliminar registro (física o lógicamente mediante SoftDeletes).

```php
<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Http\Requests\GuardarProductoRequest;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ProductoController extends Controller
{
    public function index(): Response
    {
        $productos = Producto::with('categoria')
            ->orderBy('nombre')
            ->paginate(10);

        return Inertia::render('Productos/Index', [
            'productos' => $productos,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Productos/Crear', [
            'categorias' => Categoria::where('activo', true)->get(['id', 'nombre']),
        ]);
    }

    public function store(GuardarProductoRequest $request): RedirectResponse
    {
        Producto::create($request->validated());

        return redirect()->route('productos.index')
            ->with('mensaje', 'Producto registrado exitosamente.');
    }
}
```

---

### 2.4. Form Requests y Validación

- **Ubicación:** `app/Http/Requests/`
- **Nomenclatura:** Verbo de acción + Entidad + `Request` en español (ej. `GuardarProductoRequest`, `ActualizarUsuarioRequest`, `CambiarContrasenaRequest`).
- **Mensajes de validación:** Los mensajes y nombres de atributos deben estar configurados en español (vía `lang/es/validation.php` o en el método `attributes()` y `messages()` del request).

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id'     => ['required', 'exists:categorias,id'],
            'nombre'           => ['required', 'string', 'max:150'],
            'descripcion'      => ['nullable', 'string', 'max:500'],
            'precio_unitario'  => ['required', 'numeric', 'min:0'],
            'stock_disponible' => ['required', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id'     => 'categoría',
            'nombre'           => 'nombre del producto',
            'descripcion'      => 'descripción',
            'precio_unitario'  => 'precio unitario',
            'stock_disponible' => 'stock disponible',
        ];
    }
}
```

---

### 2.5. Rutas (Endpoints)

- **Ubicación:** `routes/web.php`
- **URIs:** En español, minúsculas y `kebab-case` (ej. `/usuarios`, `/productos`, `/ordenes-compra`).
- **Nombres de ruta:** En español usando notación de puntos (ej. `productos.index`, `productos.crear`, `productos.guardar`).

```php
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::resource('productos', ProductoController::class)->names([
        'index'   => 'productos.index',
        'create'  => 'productos.crear',
        'store'   => 'productos.guardar',
        'show'    => 'productos.mostrar',
        'edit'    => 'productos.editar',
        'update'  => 'productos.actualizar',
        'destroy' => 'productos.eliminar',
    ]);
});
```

---

## 3. Arquitectura Frontend: React con Inertia.js

### 3.1. Estructura de Directorios (`resources/js`)

```
resources/js/
├── Components/              # Componentes UI reutilizables
│   ├── Boton.jsx
│   ├── CampoTexto.jsx
│   ├── Modal.jsx
│   ├── Tabla.jsx
│   └── Alerta.jsx
├── Layouts/                 # Plantillas / Diseños envolventes
│   ├── LayoutAutenticado.jsx
│   └── LayoutInvitado.jsx
├── Pages/                   # Páginas / Vistas renderizadas por Inertia
│   ├── Auth/
│   │   ├── Login.jsx
│   │   └── Registro.jsx
│   ├── Dashboard.jsx
│   ├── Productos/
│   │   ├── Index.jsx
│   │   ├── Crear.jsx
│   │   └── Editar.jsx
│   └── Usuarios/
│       ├── Index.jsx
│       └── Crear.jsx
├── app.jsx                  # Entrada principal de Inertia + React
└── bootstrap.js             # Configuración de Axios y utilidades
```

### 3.2. Reglas de Desarrollo en React

1. **Componentes Funcionales:** Utilizar exclusivamente componentes basados en funciones y React Hooks (`useState`, `useEffect`, `useMemo`, etc.).
2. **Navegación SPA:** Usar el componente `<Link href="...">` de `@inertiajs/react` en lugar de etiquetas `<a href="...">` para preservar el estado SPA sin recargar la página.
3. **Manejo de Formularios:** Usar el hook `useForm` de `@inertiajs/react` para gestionar datos de entrada, errores de validación, envío y estados de carga (`processing`, `errors`, `data`, `setData`, `post`, `put`).
4. **Layouts Persistentes:** Definir el layout de cada página asignando `Pagina.layout = page => <LayoutAutenticado children={page} />`.

#### Ejemplo de Página React con Inertia: `resources/js/Pages/Productos/Crear.jsx`

```jsx
import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import LayoutAutenticado from '@/Layouts/LayoutAutenticado';

export default function CrearProducto({ categorias }) {
    const { data, setData, post, processing, errors } = useForm({
        categoria_id: '',
        nombre: '',
        descripcion: '',
        precio_unitario: '',
        stock_disponible: '',
    });

    const manejarEnvio = (e) => {
        e.preventDefault();
        post('/productos');
    };

    return (
        <LayoutAutenticado>
            <Head title="Crear Producto" />

            <div className="max-w-4xl mx-auto py-8 px-4">
                <div className="flex items-center justify-between mb-6">
                    <h1 className="text-2xl font-bold text-gray-800">Nuevo Producto</h1>
                    <Link
                        href="/productos"
                        className="text-gray-600 hover:text-gray-900 underline text-sm"
                    >
                        Volver al listado
                    </Link>
                </div>

                <form onSubmit={manejarEnvio} className="bg-white shadow rounded-lg p-6 space-y-4">
                    <div>
                        <label className="block text-sm font-medium text-gray-700">Categoría</label>
                        <select
                            value={data.categoria_id}
                            onChange={(e) => setData('categoria_id', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm"
                        >
                            <option value="">Seleccione una categoría</option>
                            {categorias.map((cat) => (
                                <option key={cat.id} value={cat.id}>
                                    {cat.nombre}
                                </option>
                            ))}
                        </select>
                        {errors.categoria_id && (
                            <p className="text-red-500 text-xs mt-1">{errors.categoria_id}</p>
                        )}
                    </div>

                    <div>
                        <label className="block text-sm font-medium text-gray-700">Nombre del Producto</label>
                        <input
                            type="text"
                            value={data.nombre}
                            onChange={(e) => setData('nombre', e.target.value)}
                            className="mt-1 block w-full rounded border-gray-300 shadow-sm"
                            placeholder="Ej. Teclado Mecánico"
                        />
                        {errors.nombre && (
                            <p className="text-red-500 text-xs mt-1">{errors.nombre}</p>
                        )}
                    </div>

                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-gray-700">Precio Unitario ($)</label>
                            <input
                                type="number"
                                step="0.01"
                                value={data.precio_unitario}
                                onChange={(e) => setData('precio_unitario', e.target.value)}
                                className="mt-1 block w-full rounded border-gray-300 shadow-sm"
                            />
                            {errors.precio_unitario && (
                                <p className="text-red-500 text-xs mt-1">{errors.precio_unitario}</p>
                            )}
                        </div>

                        <div>
                            <label className="block text-sm font-medium text-gray-700">Stock Disponible</label>
                            <input
                                type="number"
                                value={data.stock_disponible}
                                onChange={(e) => setData('stock_disponible', e.target.value)}
                                className="mt-1 block w-full rounded border-gray-300 shadow-sm"
                            />
                            {errors.stock_disponible && (
                                <p className="text-red-500 text-xs mt-1">{errors.stock_disponible}</p>
                            )}
                        </div>
                    </div>

                    <div className="flex justify-end pt-4">
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded disabled:opacity-50"
                        >
                            {processing ? 'Guardando...' : 'Guardar Producto'}
                        </button>
                    </div>
                </form>
            </div>
        </LayoutAutenticado>
    );
}
```

---

## 4. Guía de Instalación y Configuración (Inertia + React)

A continuación se detalla el procedimiento técnico para configurar la integración completa de Inertia.js con React en este proyecto Laravel.

### Paso 1: Dependencias del Backend (Laravel)

Ejecutar en el directorio `laravel/`:

```bash
composer require inertiajs/inertia-laravel
```

Generar y registrar el middleware de Inertia:

```bash
php artisan inertia:middleware
```

Registrar el middleware `HandleInertiaRequests` en `app/Http/Kernel.php` dentro del grupo `$middlewareGroups['web']`:

```php
'web' => [
    // ... otros middlewares
    \App\Http\Middleware\HandleInertiaRequests::class,
],
```

### Paso 2: Plantilla Raíz Blade (`resources/views/app.blade.php`)

Crear el archivo `resources/views/app.blade.php`:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'Sistema') }}</title>

        <!-- Fuentes y estilos -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts y Vite con React Refresh -->
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        @inertia
    </body>
</html>
```

### Paso 3: Dependencias del Frontend (NPM)

Instalar React, ReactDOM, el plugin de Vite y el adaptador de Inertia para React:

```bash
npm install react react-dom @inertiajs/react @vitejs/plugin-react
```

### Paso 4: Configurar `vite.config.js`

Actualizar el archivo `vite.config.js` en la raíz del proyecto Laravel:

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.jsx'],
            refresh: true,
        }),
        react(),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
```

### Paso 5: Archivo de Entrada Frontend (`resources/js/app.jsx`)

Crear o renombrar `resources/js/app.js` a `resources/js/app.jsx`:

```jsx
import './bootstrap';
import '../css/app.css';

import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const nombreApp = import.meta.env.VITE_APP_NAME || 'Sistema';

createInertiaApp({
    title: (title) => `${title} - ${nombreApp}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.jsx`,
            import.meta.glob('./Pages/**/*.jsx')
        ),
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(<App {...props} />);
    },
    progress: {
        color: '#2563EB',
        showSpinner: true,
    },
});
```

### Paso 6: Ejecución del Entorno de Desarrollo

Para iniciar el servidor de desarrollo y compilar los componentes de React en tiempo real:

```bash
npm run dev
```

En otra terminal, iniciar el servidor de Laravel:

```bash
php artisan serve
```

---

## 5. Reglas de Negocio Generales y Buenas Prácticas

1. **Validación Estricta en Backend:** Toda petición `POST`, `PUT`, `PATCH` debe ser validada mediante un `FormRequest` específico antes de interactuar con la base de datos. Nunca delegar la seguridad únicamente a las validaciones del frontend.
2. **Transacciones en Operaciones Complejas:** Toda operación que afecte dos o más tablas dependientes (ej. registrar un pedido y sus detalles) debe envolverse en `DB::transaction(function () { ... });`.
3. **Manejo de Errores y Mensajes Flash:** Compartir mensajes de éxito o error a través del middleware `HandleInertiaRequests` en la clave `flash`:
   ```php
   'flash' => [
       'mensaje' => fn () => $request->session()->get('mensaje'),
       'error'   => fn () => $request->session()->get('error'),
   ],
   ```
4. **Soft Deletes:** Entidades sensibles (ej. `usuarios`, `pedidos`, `productos`) deben implementar el trait `SoftDeletes` para prevenir pérdidas accidentales de datos.
5. **Idioma por Defecto:** Configurar `'locale' => 'es'` en `config/app.php` para asegurar que las fechas, formatos y validaciones se muestren correctamente en español.
