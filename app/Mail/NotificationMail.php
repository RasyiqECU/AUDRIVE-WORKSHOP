<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Satu templat untuk semua notifikasi: judul, pesan, rincian, dan tautan. */
class NotificationMail extends Mailable
{
    /** @param array<string, mixed> $data */
    public function __construct(public string $recipientName, public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->data['title'] ?? 'Notifikasi AUDrive');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.notification');
    }
}
