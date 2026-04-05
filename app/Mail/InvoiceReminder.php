<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    public $daysBeforeDue;

    public function __construct()
    {
//        $this->invoice = $invoice;
//        $this->daysBeforeDue = $daysBeforeDue;
    }



    public function build()
    {
        return $this->subject("Invoice Reminder - Days Left")
            ->view('invoice.emails.invoice_reminder')
            ->with([
//                'invoice' => $this->invoice,
//                'daysBeforeDue' => $this->daysBeforeDue,
            ]);
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice Reminder',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'view.name',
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
