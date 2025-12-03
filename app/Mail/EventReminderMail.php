<?php

namespace App\Mail;

use App\Models\CalendarEvent;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $user;
    public $settings;

    public function __construct(CalendarEvent $event, User $user)
    {
        $this->event = $event;
        $this->user = $user;
        $this->settings = Setting::getAll();
    }

    public function envelope(): Envelope
    {
        $subject = Setting::get('event_reminder_subject', 'Event Reminder: {event_title}');
        $subject = str_replace('{event_title}', $this->event->title, $subject);

        return new Envelope(
            subject: $subject,
            from: Setting::get('mail_from_email', 'noreply@lawfirm.com'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.event-reminder',
            with: [
                'event' => $this->event,
                'user' => $this->user,
                'settings' => $this->settings,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
