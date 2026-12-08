<?php

declare(strict_types=1);

namespace App\Services\Notification\Channels;

use App\Mail\NotificationMail;
use App\Models\User;
use App\Services\Notification\Contracts\NotificationChannelContract;
use App\Support\Contact;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailNotificationChannel implements NotificationChannelContract
{
    public function send(User $user, string $type, array $data = []): bool
    {
        return $this->sendTo((string) $user->email, $user->name, $type, $data);
    }

    /** Kirim ke alamat mana pun, mis. pengirim form kontak yang belum punya akun. */
    public function sendTo(string $email, string $name, string $type, array $data = []): bool
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            Log::warning('Email dilewati: alamat tidak valid', ['type' => $type]);

            return false;
        }

        if (Contact::sendsRealEmail()) {
            if (Contact::isDummyEmail($email)) {
                Log::info('Email dilewati: alamat contoh/demo', ['type' => $type, 'email' => $email]);

                return false;
            }

            if ($this->smtpIncomplete()) {
                Log::warning('Email tidak dikirim: MAIL_USERNAME / MAIL_PASSWORD belum diisi', ['type' => $type]);

                return false;
            }
        }

        try {
            Mail::to($email)->send(new NotificationMail($name, $data));
            Log::info('Email notification sent', ['type' => $type, 'email' => $email]);

            return true;
        } catch (\Throwable $e) {
            // Gangguan server email tidak boleh memutus transaksi
            Log::error('Email notification failed', ['type' => $type, 'error' => $e->getMessage()]);

            return false;
        }
    }

    public function getName(): string
    {
        return 'email';
    }

    /** SMTP ke server luar tanpa kredensial pasti ditolak. Server lokal (Mailpit) boleh tanpa login. */
    private function smtpIncomplete(): bool
    {
        $smtp = config('mail.mailers.smtp');

        return config('mail.default') === 'smtp'
            && ! in_array($smtp['host'] ?? '', ['127.0.0.1', 'localhost', 'mailpit'], true)
            && (blank($smtp['username'] ?? null) || blank($smtp['password'] ?? null));
    }
}
