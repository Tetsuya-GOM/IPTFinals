<?php

namespace App\Mail;

use App\Models\Order;
use App\Support\OrderReceiptPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your FoodHub receipt for '.$this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.receipt',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => app(OrderReceiptPdf::class)->generate($this->order),
                'FoodHub-'.$this->order->order_number.'-receipt.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
