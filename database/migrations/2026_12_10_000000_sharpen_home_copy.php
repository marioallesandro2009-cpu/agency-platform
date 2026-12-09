<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Home copy from the content audit. Each field is replaced only while it
     * still holds the old default, so anything edited in the admin stays.
     */
    public function up(): void
    {
        PageSection::where("page", "home")->where("section_type", "hero")
            ->where("title", "Pekerjaan Masih Manual, Data Tersebar di Mana-Mana?")
            ->update(["title" => "Rapikan Pekerjaan Manual dan Data yang Tersebar dalam Satu Sistem"]);

        PageSection::where("page", "home")->where("section_type", "portfolio")
            ->where("title", "Hasil Karya Kami")
            ->update(["title" => "Proyek Klien dan Contoh Kapabilitas"]);

        $cta = PageSection::where("page", "home")->where("section_type", "cta")->first();
        if ($cta && $cta->title === "Mau Membahas Kebutuhan Anda?") {
            $content = $cta->content ?? [];
            if (($content["description"] ?? null) === "Ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban, meski akhirnya Anda memutuskan tidak membuat software.") {
                $content["description"] = "Cukup gambaran pekerjaan dan alat yang dipakai sekarang. Kami bantu menilai apakah software custom memang Anda perlukan.";
                if (($content["cta_text"] ?? null) === "Diskusikan Kebutuhan Anda") {
                    $content["cta_text"] = "Diskusikan Kebutuhan Sistem";
                }
                $cta->update(["title" => "Ceritakan Proses yang Ingin Dirapikan", "content" => $content]);
            }
        }

        $why = PageSection::where("page", "home")->where("section_type", "why_us")->first();
        if ($why) {
            $content = $why->content ?? [];
            $changed = false;
            foreach ($content["items"] ?? [] as $i => $item) {
                if (($item["title"] ?? null) === "Langsung dengan yang Mengerjakan"
                    && str_contains($item["description"] ?? "", "Langsung ngobrol")) {
                    $content["items"][$i]["description"] = "Anda berdiskusi langsung dengan orang yang mengerjakan proyeknya, tanpa perantara sales.";
                    $changed = true;
                }
            }
            if ($changed) {
                $why->update(["content" => $content]);
            }
        }
    }

    /** Content only; the previous wording can be restored in the admin. */
    public function down(): void
    {
    }
};
