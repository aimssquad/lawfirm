<?php

namespace App\Mail;

use App\Models\Bill;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BillMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bill;
    public $settings;

    /**
     * Create a new message instance.
     */
    public function __construct(Bill $bill)
    {
        $this->bill = $bill->load(['matter', 'client', 'items']);
        $this->settings = Setting::getAll();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = Setting::get('bill_email_subject', 'Invoice #{bill_number} from {firm_name}');
        $subject = str_replace('{bill_number}', $this->bill->bill_number, $subject);
        $subject = str_replace('{firm_name}', Setting::get('firm_name', 'Law Firm'), $subject);

        return new Envelope(
            subject: $subject,
            from: Setting::get('mail_from_email', 'noreply@lawfirm.com'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.bill',
            with: [
                'bill' => $this->bill,
                'settings' => $this->settings,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
