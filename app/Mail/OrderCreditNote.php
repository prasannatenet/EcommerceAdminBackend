<?php

namespace App\Mail;

use App\Models\Refund;
use App\Support\OrderPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCreditNote extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Refund $refund) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Credit note for order #'.$this->refund->order_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.refund-credit-note',
        );
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        return [Attachment::fromData(fn (): string => app(OrderPdf::class)->creditNote($this->refund), 'credit-note-'.$this->refund->id.'.pdf')->withMime('application/pdf')];
    }
}
