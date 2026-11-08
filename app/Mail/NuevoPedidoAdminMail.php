<?php

namespace App\Mail;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevoPedidoAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public Pedido $pedido;
    public ?string $pdfBytes;

    /**
     * Create a new message instance.
     */
    public function __construct(Pedido $pedido, ?string $pdfBytes = null)
    {
        $this->pedido = $pedido;
        $this->pdfBytes = $pdfBytes;
    }

    /**
     * Get the message envelope.
     */
    public function Envelope(): Envelope
    {
        return new Envelope(
            subject: "🔔 Nuevo Pedido #{$this->pedido->numero_pedido} - AFUZ TECH (S/ " . number_format($this->pedido->total, 2) . ")",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.nuevo-pedido-admin',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->pdfBytes) {
            $attachments[] = Attachment::fromData(fn () => $this->pdfBytes, "Boleta-{$this->pedido->numero_pedido}.pdf")
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}

