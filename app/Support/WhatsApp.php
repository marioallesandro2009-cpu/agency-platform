<?php

namespace App\Support;

use App\Models\Setting;

/**
 * The site takes no lead forms: every call to action opens a WhatsApp chat.
 * The forms are preserved in the "arsip-formulir-lead" git tag.
 */
class WhatsApp
{
    public const OFFER = "Halo, saya mau mendiskusikan kebutuhan sistem untuk bisnis saya.";

    public static function url(?string $message = null): string
    {
        $number = preg_replace('/\D+/', "", (string) Setting::get("whatsapp_number"));

        // Without a number there is nothing to chat with: stay on the site.
        return $number === "" ? "/" : "https://wa.me/{$number}?text=" . rawurlencode($message ?? self::OFFER);
    }

    /** Links typed in the admin may still point at the removed form pages. */
    public static function resolve(?string $url, ?string $message = null): string
    {
        return $url === null || $url === "" || preg_match('#^/(konsultasi|kontak)(\?|\#|/|$)#', $url)
            ? self::url($message)
            : $url;
    }
}
