<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Home page copy and order. Each change applies only while the stored value
     * is still the old default, so wording edited in the admin is left alone.
     */
    public function up(): void
    {
        $section = fn (string $type) => PageSection::where("page", "home")->where("section_type", $type)->first();

        if (($hero = $section("hero")) && $hero->title === "Jasa Website & Software Custom untuk Perusahaan") {
            $content = $hero->content ?? [];
            $content["eyebrow"] = "Jasa Website & Software Custom untuk Perusahaan";
            $content["cta_primary_text"] = "Minta Contoh Layar Gratis";
            $content["cta_primary_url"] = "/konsultasi";
            $content["cta_secondary_text"] = "Lihat Contoh Sistem";
            $content["cta_secondary_url"] = "/contoh-sistem";

            $hero->update([
                "title" => "Pekerjaan Masih Manual, Klien Sulit Percaya?",
                "subtitle" => "Kami buatkan website dan sistem yang mengikuti cara kerja perusahaan Anda.",
                "content" => $content,
            ]);
        }

        if (($cta = $section("cta")) && $cta->title === "Siap Membangun Website Impian Anda?") {
            $content = $cta->content ?? [];
            $content["description"] = "Ceritakan cara kerja Anda. Kami gambarkan satu contoh layarnya, tanpa biaya dan tanpa kewajiban.";
            $content["cta_text"] = "Minta Contoh Layar Gratis";

            $cta->update(["title" => "Mau Lihat Contoh Layarnya Dulu?", "content" => $content]);
        }

        // "About us" moves from second place to after the process and pricing.
        if ($section("about")?->order === 2) {
            $order = ["services" => 2, "portfolio" => 3, "why_us" => 4, "process" => 5, "pricing" => 6, "about" => 7];

            foreach ($order as $type => $position) {
                $section($type)?->update(["order" => $position]);
            }
        }
    }

    public function down(): void
    {
        // Content only; the previous wording can be restored in the admin.
    }
};
