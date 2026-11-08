<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    // Regla de negocio: Tabla explícita en español
    protected $table = 'pedidos';

    protected $fillable = [
        'numero_pedido',
        'cliente_nombre',
        'cliente_celular',
        'cliente_dni',
        'departamento',
        'tipo_entrega',
        'empresa_encomienda',
        'direccion_entrega',
        'metodo_pago',
        'comprobante_pago',
        'subtotal',
        'costo_envio',
        'total',
        'estado',
        'observaciones_admin',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'costo_envio' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    /**
     * Helper para verificar si está pagado/confirmado
     */
    public function estaConfirmado(): bool
    {
        return $this->estado === 'pago confirmado';
    }

    /**
     * Helper para verificar si está rechazado
     */
    public function estaRechazado(): bool
    {
        return $this->estado === 'rechazado';
    }
}

