<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The "free example screen" promise becomes a free first consultation, and the
     * hero says what is built. Each change applies only while the stored value is
     * still the old default, so wording edited in the admin is left alone.
     */
    public function up(): void
    {
        $this->hero();
        $this->closingCta();
    }

    /** Content only; the previous wording can be restored in the admin. */
    public function down(): void
    {
    }

    private function hero(): void
    {
        $hero = $this->section("hero");
        if (! $hero) {
            return;
        }

        $content = $this->content($hero);
        $columns = [];

        if (($content["cta_primary_text"] ?? null) === "Minta Contoh Layar Gratis") {
            $content["cta_primary_text"] = "Diskusikan Kebutuhan Sistem Anda";
        }

        if ($hero->subtitle === "Kami bangun software, otomatisasi, dan solusi AI yang mengikuti cara kerja bisnis Anda. Website adalah salah satu bentuknya.") {
            $columns["subtitle"] = "Sistem untuk pesanan, stok, dan laporan. Asisten AI untuk pertanyaan pelanggan dan dokumen. Semuanya dibuat mengikuti cara kerja tim Anda.";
        }

        $this->save($hero, $columns, $content);
    }

    private function closingCta(): void
    {
        $cta = $this->section("cta");
        if (! $cta || $cta->title !== "Mau Lihat Contoh Layarnya Dulu?") {
            return;
        }

        $content = $this->content($cta);
        $content["description"] = "Ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban, meski akhirnya Anda memutuskan tidak membuat software.";
        $content["cta_text"] = "Diskusikan Kebutuhan Anda";

        $this->save($cta, ["title" => "Mau Membahas Kebutuhan Anda?"], $content);
    }

    private function section(string $type): ?object
    {
        return DB::table("page_sections")->where("page", "home")->where("section_type", $type)->first();
    }

    private function content(object $section): array
    {
        return json_decode($section->content ?? "[]", true) ?: [];
    }

    private function save(object $section, array $columns, array $content): void
    {
        $columns["content"] = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        DB::table("page_sections")->where("id", $section->id)->update($columns);
    }
};
