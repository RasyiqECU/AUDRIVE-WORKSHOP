<?php

declare(strict_types=1);

namespace App\Support;

/** Format nomor HP / email, dan penyaring data contoh sebelum mengirim ke luar. */
class Contact
{
    /**
     * Nomor Indonesia disimpan sebagai 08..., nomor luar negeri sebagai +kode negara.
     * Input yang tidak dikenali dikembalikan apa adanya agar ditolak validasi.
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $value = preg_replace('/[\s\-.()]+/', '', $phone);

        return match (true) {
            str_starts_with($value, '+62') => '0'.substr($value, 3),
            preg_match('/^62\d{8,13}$/', $value) === 1 => '0'.substr($value, 2),
            preg_match('/^8\d{8,12}$/', $value) === 1 => '0'.$value,
            default => $value,
        };
    }

    public static function isValidPhone(?string $phone): bool
    {
        return preg_match('/^(0\d{8,13}|\+[1-9]\d{7,14})$/', (string) self::normalizePhone($phone)) === 1;
    }

    /** Angka berkode negara tanpa "+", untuk gateway WhatsApp dan tautan wa.me. */
    public static function internationalPhone(?string $phone): ?string
    {
        if (! self::isValidPhone($phone)) {
            return null;
        }

        $value = self::normalizePhone($phone);

        return str_starts_with($value, '+') ? substr($value, 1) : '62'.substr($value, 1);
    }

    public static function isDummyEmail(?string $email): bool
    {
        $email = strtolower(trim((string) $email));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return true;
        }

        $domain = substr(strrchr($email, '@'), 1);

        return in_array($email, config('notifications.dummy_emails', []), true)
            || collect(config('notifications.dummy_domains', []))
                ->contains(fn (string $dummy) => $domain === $dummy || str_ends_with($domain, '.'.$dummy));
    }

    public static function isDummyPhone(?string $phone): bool
    {
        if (! self::isValidPhone($phone)) {
            return true;
        }

        return collect(config('notifications.dummy_phone_prefixes', []))
            ->contains(fn (string $prefix) => str_starts_with(self::normalizePhone($phone), $prefix));
    }

    /** Apakah mailer saat ini benar-benar mengirim ke luar (bukan hanya log/array). */
    public static function sendsRealEmail(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array'], true);
    }
}
