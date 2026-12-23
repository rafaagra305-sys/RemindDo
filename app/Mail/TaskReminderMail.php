<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TaskReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public string $taskTitle;
    public string $urgency;
    public string $deadline;
    public string $taskUrl;
    public ?string $description;

    public function __construct(
        string $userName,
        string $taskTitle,
        string $urgency,
        string $deadline,
        string $taskUrl,
        ?string $description = null
    ) {
        $this->userName = $userName;
        $this->taskTitle = $taskTitle;
        $this->urgency = strtolower($urgency);
        $this->deadline = $deadline;
        $this->taskUrl = $taskUrl;
        $this->description = $description;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[RemindDo] Pengingat Tugas: {$this->taskTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.task-reminder',
        );
    }
}
