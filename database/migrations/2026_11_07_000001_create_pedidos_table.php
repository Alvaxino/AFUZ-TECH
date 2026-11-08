<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_pedido')->unique(); // Ej: AFUZ-20261107-XXXX
            
            // Datos del cliente
            $table->string('cliente_nombre');
            $table->string('cliente_celular', 20);
            $table->string('cliente_dni', 20)->nullable();
            
            // Datos de entrega / envío
            $table->string('departamento', 100);
            $table->string('tipo_entrega', 50); // 'envio_encomienda' o 'recojo'
            $table->string('empresa_encomienda', 100)->nullable(); // Olva, Shalom, Marvisur, etc.
            $table->text('direccion_entrega'); // Dirección de entrega o agencia de recojo
            
            // Pago
            $table->string('metodo_pago', 50); // 'yape' o 'bcp'
            $table->string('comprobante_pago'); // Ruta de imagen en storage
            $table->decimal('subtotal', 10, 2);
            $table->decimal('costo_envio', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            
            // Estado
            // 'pendiente de verificación', 'pago confirmado', 'rechazado'
            $table->string('estado', 50)->default('pendiente de verificación');
            $table->text('observaciones_admin')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

