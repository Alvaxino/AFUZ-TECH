<?php

namespace App\Services;

use App\Models\Pedido;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    /**
     * Vendedor WhatsApp
     */
    protected static string $numeroVendedor = '51938561206';

    /**
     * Genera el enlace directo wa.me con mensaje codificado
     */
    public static function generarEnlacePedido(Pedido $pedido): string
    {
        $urlSeguimiento = route('pedidos.confirmacion', $pedido->numero_pedido);
        
        $texto = "👋 ¡Hola *AFUZ TECH*!\n\n"
               . "Acabo de registrar el pedido *#{$pedido->numero_pedido}* en su tienda online.\n\n"
               . "👤 *Cliente:* {$pedido->cliente_nombre}\n"
               . "📱 *Celular:* {$pedido->cliente_celular}\n"
               . "📍 *Destino:* {$pedido->departamento} ({$pedido->tipo_entrega})\n"
               . "💳 *Método de Pago:* " . strtoupper($pedido->metodo_pago) . "\n"
               . "💰 *Total Pagado:* S/ " . number_format($pedido->total, 2) . "\n\n"
               . "Adjunté el comprobante en la web y también te escribo para verificar el pago y coordinar el despacho.\n\n"
               . "🔗 *Enlace de seguimiento:* {$urlSeguimiento}";

        return "https://wa.me/" . self::$numeroVendedor . "?text=" . rawurlencode($texto);
    }

    /**
     * Preparado para integración futura con WhatsApp Cloud API (Meta)
     */
    public static function enviarNotificacionCloudApi(Pedido $pedido): bool
    {
        $token = config('services.whatsapp.token');
        $phoneId = config('services.whatsapp.phone_id');

        if (!$token || !$phoneId) {
            Log::info("WhatsApp Cloud API no configurado. Usando enlace wa.me por defecto.");
            return false;
        }

        try {
            // Estructura lista para enviar template o mensaje cuando el usuario configure las credenciales en .env
            $response = Http::withToken($token)->post("https://graph.facebook.com/v18.0/{$phoneId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => self::$numeroVendedor,
                'type' => 'text',
                'text' => [
                    'body' => "Nuevo Pedido AFUZ TECH #{$pedido->numero_pedido} - Total: S/ {$pedido->total}"
                ]
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Error enviando WhatsApp Cloud API: " . $e->getMessage());
            return false;
        }
    }
}

