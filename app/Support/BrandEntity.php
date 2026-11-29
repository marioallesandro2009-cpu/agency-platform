<?php

namespace App\Support;

/**
 * One definition of the business for search engines and the page chrome.
 * Everything comes from the admin settings; an empty setting is left out,
 * nothing is filled in with a guess.
 */
class BrandEntity
{
    /** Social profile settings, in display order: key => label. */
    public const SOCIAL = [
        "instagram" => "Instagram",
        "tiktok" => "TikTok",
        "linkedin" => "LinkedIn",
        "github" => "GitHub",
        "facebook" => "Facebook",
        "youtube" => "YouTube",
    ];

    /** @return array<string, string> label => url, only for settings holding a full web address. */
    public static function socialLinks(array $social): array
    {
        $links = [];

        foreach (self::SOCIAL as $key => $label) {
            $url = trim((string) ($social[$key] ?? ""));

            if (preg_match('#^https?://\S+$#i', $url)) {
                $links[$label] = $url;
            }
        }

        return $links;
    }

    /** "+62 851-7788-6018", "0851 7788 6018" or "6285177886018" all become "+6285177886018". */
    public static function phone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', "", (string) $phone);

        if ($digits === "") {
            return null;
        }

        if (str_starts_with($digits, "0")) {
            $digits = "62" . substr($digits, 1);
        } elseif (! str_starts_with($digits, "62")) {
            $digits = "62" . $digits;
        }

        return "+" . $digits;
    }

    public static function organizationId(): string
    {
        return url("/") . "#organization";
    }

    /** Short reference used as "provider"/"publisher" so every block points at the same entity. */
    public static function reference(array $settings): array
    {
        return array_filter([
            "@type" => "Organization",
            "@id" => self::organizationId(),
            "name" => $settings["general"]["website_name"] ?? null,
            "url" => url("/"),
        ]);
    }

    public static function organization(array $settings): array
    {
        $general = $settings["general"] ?? [];
        $contact = $settings["contact"] ?? [];
        $logo = $general["logo"] ?? null;
        $address = $contact["address"] ?? null;
        $founder = $general["founder_name"] ?? null;

        return array_filter([
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "@id" => self::organizationId(),
            "name" => $general["website_name"] ?? null,
            "legalName" => $general["legal_name"] ?? null,
            "url" => url("/"),
            "logo" => $logo ? (preg_match('#^https?://#', $logo) ? $logo : url($logo)) : null,
            "description" => $general["description"] ?? null,
            "email" => $contact["email"] ?? null,
            "telephone" => self::phone($contact["phone"] ?? null),
            "areaServed" => "ID",
            "address" => $address ? ["@type" => "PostalAddress", "addressLocality" => $address] : null,
            "founder" => $founder ? ["@type" => "Person", "name" => $founder] : null,
            "sameAs" => array_values(self::socialLinks($settings["social"] ?? [])),
        ]);
    }

    public static function website(array $settings): array
    {
        return array_filter([
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "@id" => url("/") . "#website",
            "name" => $settings["general"]["website_name"] ?? null,
            "url" => url("/"),
            "inLanguage" => "id-ID",
            "publisher" => ["@id" => self::organizationId()],
        ]);
    }

    /**
     * Meta description that always names the business. Text that already does is kept;
     * otherwise the brand is appended and the sentence shortened at a word so the
     * result stays within what search engines show (about 160 characters).
     */
    public static function metaDescription(?string $text, string $brand, int $max = 160): string
    {
        $text = trim(preg_replace('/\s+/u', " ", strip_tags((string) $text)));

        if ($brand === "" || (str_contains($text, $brand) && mb_strlen($text) <= $max)) {
            return $text;
        }

        if ($text === "") {
            return $brand;
        }

        $suffix = str_contains($text, $brand) ? "" : " | {$brand}";
        $room = $max - mb_strlen($suffix);

        if (mb_strlen($text) > $room) {
            $cut = mb_substr($text, 0, $room - 1);
            $space = mb_strrpos($cut, " ");
            $text = rtrim($space ? mb_substr($cut, 0, $space) : $cut, " ,;:.-") . "…";
        }

        return $text . $suffix;
    }

    /** Safe to print inside <script type="application/ld+json">: "<" cannot close the tag. */
    public static function json(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }
}
