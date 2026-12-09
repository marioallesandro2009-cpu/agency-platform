<?php

namespace App\Support;

use App\Models\Setting;

/**
 * The site takes no lead forms: every call to action opens a WhatsApp chat.
 * The forms are preserved in the "arsip-formulir-lead" git tag.
 */
class WhatsApp
{
    /** Homepage and navbar, and the fallback for any button without its own context. */
    public const OFFER = "Halo ExodineWeb, saya ingin mendiskusikan kebutuhan sistem untuk bisnis saya.";

    public const SOFTWARE = "Halo ExodineWeb, saya tertarik mengembangkan software custom untuk kebutuhan operasional bisnis.";

    public const AI = "Halo ExodineWeb, saya ingin mengetahui kemungkinan penerapan AI untuk bisnis saya.";

    public const PORTFOLIO = "Halo ExodineWeb, saya tertarik membuat sistem dengan fungsi serupa dan ingin mendiskusikan kebutuhannya.";

    public const PRICING = "Halo ExodineWeb, saya ingin mendapatkan informasi estimasi biaya pengembangan.";

    /** Floating widget and footer: a question about the services in general. */
    public const GENERAL = "Halo ExodineWeb, saya ingin bertanya mengenai layanan dan solusi yang tersedia.";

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
