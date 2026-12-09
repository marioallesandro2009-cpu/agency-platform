<?php

use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Home copy from the second audit. Each value is replaced only while it
     * still holds the old default, so anything edited in the admin stays.
     */
    public function up(): void
    {
        PageSection::where("page", "home")->where("section_type", "hero")
            ->where("title", "Rapikan Pekerjaan Manual dan Data yang Tersebar dalam Satu Sistem")
            ->update(["title" => "Rapikan Pekerjaan Manual dan Data yang Tersebar"]);

        $hero = PageSection::where("page", "home")->where("section_type", "hero")->first();
        if ($hero) {
            $content = $hero->content ?? [];
            if (($content["cta_primary_text"] ?? null) === "Diskusikan Kebutuhan Sistem Anda") {
                $content["cta_primary_text"] = "Ceritakan Kebutuhan Bisnis Anda";
                $hero->update(["content" => $content]);
            }
        }

        $this->setting("tagline", "Software Custom & AI Solution untuk Bisnis", "Sistem dan Software Custom untuk Bisnis di Jakarta");
        $this->setting(
            "description",
            "Kami membangun software custom dan solusi AI yang mengikuti cara kerja bisnis Anda, dari sistem operasional dan otomatisasi sampai website perusahaan.",
            "Rapikan pekerjaan manual dan data yang tersebar. Kami buat sistem, fitur AI, dan website sesuai cara kerja bisnis Anda di Jakarta."
        );

        $about = PageSection::where("page", "home")->where("section_type", "about")->first();
        if ($about) {
            $content = $about->content ?? [];
            if (($content["description"] ?? null) === "Kami membangun software custom, solusi AI, dan website untuk bisnis di Indonesia. Setiap proyek dimulai dari memahami cara kerja tim Anda, supaya hasilnya benar-benar dipakai dan mendukung tujuan bisnis.") {
                $content["description"] = "Kami membangun sistem, fitur AI, dan website untuk bisnis di Jakarta. Setiap proyek dimulai dari memahami cara kerja tim Anda, supaya hasilnya benar-benar dipakai.";
                $about->update(["content" => $content]);
            }
        }

        $why = PageSection::where("page", "home")->where("section_type", "why_us")->first();
        if ($why) {
            $content = $why->content ?? [];
            $drop = ["Dikerjakan Bertahap", "Kepemilikan Jelas", "Biaya Disebut di Awal"];
            $items = collect($content["items"] ?? []);
            // Only when all three repeated cards are still there; an edited set is left alone.
            if ($items->whereIn("title", $drop)->count() === 3) {
                $content["items"] = $items->reject(fn ($item) => in_array($item["title"] ?? null, $drop, true))->values()->all();
                $why->update(["content" => $content]);
            }
        }

        $cta = PageSection::where("page", "home")->where("section_type", "cta")->first();
        if ($cta) {
            $content = $cta->content ?? [];
            if (($content["description"] ?? null) === "Cukup gambaran pekerjaan dan alat yang dipakai sekarang. Kami bantu menilai apakah software custom memang Anda perlukan.") {
                $content["description"] = "Cukup gambaran pekerjaan dan alat yang dipakai sekarang. Kami bantu menilai solusinya.";
                $cta->update(["content" => $content]);
            }
        }

        Faq::where("question", "Software custom cocok untuk bisnis seperti apa?")
            ->where("answer", "Cocok untuk bisnis yang alur kerjanya tidak terlayani software siap pakai, atau yang datanya tersebar di spreadsheet, chat, dan beberapa aplikasi. Kalau software siap pakai sudah cukup, kami akan menyampaikannya saat konsultasi.")
            ->update(["answer" => "Cocok kalau alur kerja Anda tidak terlayani software siap pakai, atau data tersebar di spreadsheet, chat, dan beberapa aplikasi. Kalau software siap pakai sudah cukup, kami sampaikan saat konsultasi."]);

        Faq::where("question", "Apa yang perlu disiapkan sebelum konsultasi software?")
            ->where("answer", "Cukup gambaran pekerjaan yang ingin dirapikan, alat yang dipakai sekarang (misalnya spreadsheet atau aplikasi chat), dan contoh laporan atau dokumen yang dipakai tim. Belum rapi juga tidak masalah, kami bantu memetakannya saat konsultasi.")
            ->update(["answer" => "Cukup gambaran pekerjaan yang ingin dirapikan dan alat yang dipakai sekarang. Belum rapi juga tidak apa-apa, kami bantu memetakannya."]);
    }

    public function down(): void
    {
        // Content-only change; nothing to roll back.
    }

    private function setting(string $key, string $old, string $new): void
    {
        if (Setting::get($key) === $old) {
            Setting::set($key, $new);
        }
    }
};
