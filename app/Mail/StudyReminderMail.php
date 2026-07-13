<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudyReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public int $incompleteHabits;
    public int $activeHabits;
    public int $upcomingTasks;
    
    public function __construct(User $user, int $incompleteHabits, int $activeHabits, int $upcomingTasks)
    {
        $this->user = $user;
        $this->incompleteHabits = $incompleteHabits;
        $this->activeHabits = $activeHabits;
        $this->upcomingTasks = $upcomingTasks;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📚 Waktunya Belajar',
        );
    }


    public function content(): Content
    {
        return new Content(
            view: 'emails.study-reminder',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
