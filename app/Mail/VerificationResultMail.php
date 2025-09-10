<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $result;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $result, string $reason = null)
    {
        $this->user = $user;
        $this->result = $result;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->result === 'approved' 
            ? 'Akun Alumni Anda Telah Disetujui' 
            : 'Pemberitahuan Verifikasi Akun Alumni';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.verification-result',
            with: [
                'user' => $this->user,
                'result' => $this->result,
                'reason' => $this->reason,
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
