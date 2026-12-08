<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_WHY_US = ["Desain Custom", "SEO Friendly", "Support Berkelanjutan", "Harga Transparan", "Respon Cepat", "Kode Custom, Bukan Template"];

    /**
     * "Why us" and the work process were written for websites. They now describe
     * how software is built. Each block is replaced only while it still holds the
     * old default, so wording edited in the admin is left alone.
     */
    public function up(): void
    {
        $this->whyUs();
        $this->process();
    }

    /** Content only; the previous wording can be restored in the admin. */
    public function down(): void
    {
    }

    private function whyUs(): void
    {
        $section = $this->section("why_us");
        if (! $section) {
            return;
        }

        $content = $this->content($section);
        $titles = array_column($content["items"] ?? [], "title");

        if ($titles !== self::OLD_WHY_US) {
            return;
        }

        $kept = $content["items"][4]; // "Respon Cepat" is the owner's own wording about chat and who does the work.
        $content["items"] = [
            ["title" => "Dirancang dari Proses Anda", "description" => "Kami mulai dari cara kerja tim Anda, lalu merancang sistem yang mengikutinya, bukan sebaliknya."],
            ["title" => "Dikerjakan Bertahap", "description" => "Tiap tahap bisa Anda periksa sebelum lanjut, jadi arah pekerjaan tidak melenceng jauh."],
            ["title" => "Kepemilikan Jelas", "description" => "Kepemilikan kode, data, dan akses ditulis di kontrak."],
            ["title" => "Biaya Disebut di Awal", "description" => "Biaya pengerjaan, server, dan layanan langganan dijelaskan sebelum proyek berjalan, tanpa biaya tersembunyi."],
            ["title" => "Didampingi Setelah Dipakai", "description" => "Kami mendampingi setelah sistem dipakai tim Anda, bukan cuma serah terima."],
            ["title" => "Langsung dengan yang Mengerjakan", "description" => $kept["description"] ?? "Langsung berdiskusi dengan yang mengerjakan proyek Anda."],
        ];

        $this->save($section, $content);
    }

    private function process(): void
    {
        $section = $this->section("process");
        if (! $section) {
            return;
        }

        $content = $this->content($section);
        $first = $content["steps"][0]["description"] ?? null;

        if ($first !== "Diskusi kebutuhan dan tujuan website Anda.") {
            return;
        }

        $content["steps"] = [
            ["title" => "Konsultasi", "description" => "Anda menceritakan proses kerja dan masalah yang ingin dirapikan."],
            ["title" => "Perencanaan", "description" => "Kami memetakan alur kerja, data, dan tahap pengerjaan, lalu menyepakati ruang lingkupnya."],
            ["title" => "Pengembangan", "description" => "Sistem dibangun bertahap, dan tiap tahap bisa Anda periksa dan beri masukan."],
            ["title" => "Peluncuran", "description" => "Sistem dipakai tim Anda, lalu kami mendampingi setelah serah terima."],
        ];

        $this->save($section, $content);
    }

    private function section(string $type): ?object
    {
        return DB::table("page_sections")->where("page", "home")->where("section_type", $type)->first();
    }

    private function content(object $section): array
    {
        return json_decode($section->content ?? "[]", true) ?: [];
    }

    private function save(object $section, array $content): void
    {
        DB::table("page_sections")->where("id", $section->id)->update([
            "content" => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }
};
