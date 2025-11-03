<?php

namespace App\Mail;

use App\Models\Compra;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompraProveedorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $compra;

    public function __construct(Compra $compra)
    {
        $this->compra = $compra;
    }

    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Orden de Compra Nº'.$this->compra->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.compra_proveedor',
            with:[
                'compra' => $this->compra,
                'detalles' => $this->compra->detalles,
                'proveedor' => $this->compra->proveedor
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
