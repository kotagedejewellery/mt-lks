<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Kalender LKS mengikuti WIB, sedangkan waktu aplikasi dan database tetap UTC.
 * Jangan mengubah app.timezone: cast tanggal akan terkirim ke browser mundur satu hari.
 */
final class LksClock
{
    public const TIMEZONE = 'Asia/Jakarta';

    /** Tanggal kalender hari ini di WIB, setara dengan kolom `date` periode dan checklist (pukul 00:00 UTC). */
    public static function today(): Carbon
    {
        return Carbon::parse(self::now()->toDateString());
    }

    /** Waktu sekarang di WIB, untuk ditampilkan. */
    public static function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }
}
