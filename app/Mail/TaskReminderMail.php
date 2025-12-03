<?php

namespace App\Mail;

use App\Models\Task;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TaskReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $settings;

    public function __construct(Task $task)
    {
        $this->task = $task;
        $this->settings = Setting::getAll();
    }

    public function envelope(): Envelope
    {
        $subject = Setting::get('task_reminder_subject', 'Task Reminder: {task_title}');
        $subject = str_replace('{task_title}', $this->task->title, $subject);

        return new Envelope(
            subject: $subject,
            from: Setting::get('mail_from_email', 'noreply@lawfirm.com'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.task-reminder',
            with: [
                'task' => $this->task,
                'settings' => $this->settings,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
