<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TAGLINE = "Software Custom & AI Solution untuk Bisnis";

    /**
     * Brand message moves from "website and software" to "software and AI
     * solutions, website is one form of it". The website service page and its
     * packages stay as they are. Each change applies only while the stored value
     * is still the old default, so wording edited in the admin is left alone.
     */
    public function up(): void
    {
        $this->settings();
        $this->homeSections();
        $this->aboutSections();
        $this->softwareService();
    }

    /** Content only; the previous wording can be restored in the admin. */
    public function down(): void
    {
    }

    private function settings(): void
    {
        $this->replaceSetting("tagline", fn ($value) => $value === "Jasa Website & Software Custom untuk Perusahaan", self::TAGLINE);
        $this->replaceSetting(
            "description",
            fn ($value) => (bool) preg_match("/website profesional|hadir online/i", (string) $value),
            "Kami membangun software custom dan solusi AI yang mengikuti cara kerja bisnis Anda, dari sistem operasional dan otomatisasi sampai website perusahaan.",
        );

        Cache::forget("settings");
        Cache::forget("settings.grouped");
    }

    private function replaceSetting(string $key, callable $isOld, string $new): void
    {
        $row = DB::table("settings")->where("key", $key)->first();

        if ($row && $isOld($row->value)) {
            DB::table("settings")->where("id", $row->id)->update(["value" => $new]);
        }
    }

    private function homeSections(): void
    {
        $hero = $this->section("home", "hero");
        if ($hero && $hero->title === "Pekerjaan Masih Manual, Klien Sulit Percaya?") {
            $content = $this->content($hero);
            $content["eyebrow"] = self::TAGLINE;

            $this->save($hero, [
                "title" => "Pekerjaan Masih Manual, Data Tersebar di Mana-Mana?",
                "subtitle" => "Kami bangun software, otomatisasi, dan solusi AI yang mengikuti cara kerja bisnis Anda. Website adalah salah satu bentuknya.",
            ], $content);
        }

        $services = $this->section("home", "services");
        if ($services && $services->title === "Website dan Software untuk Setiap Kebutuhan") {
            $this->save($services, ["title" => "Software, AI, dan Website untuk Setiap Kebutuhan"]);
        }
    }

    private function aboutSections(): void
    {
        $home = $this->section("home", "about");
        if ($home) {
            $content = $this->content($home);
            if (str_contains($content["description"] ?? "", "membangun website dan software custom")) {
                $content["description"] = "Kami membangun software custom, solusi AI, dan website untuk bisnis di Indonesia. Setiap proyek dimulai dari memahami cara kerja tim Anda, supaya hasilnya benar-benar dipakai dan mendukung tujuan bisnis.";
                $this->save($home, [], $content);
            }
        }

        $about = $this->section("about", "about_main");
        if ($about) {
            $content = $this->content($about);
            if (preg_match("/studio pengembangan website/i", $content["description"] ?? "")) {
                $content["description"] = "Exodine Web adalah software house yang membangun software custom dan solusi AI untuk bisnis di Indonesia. Kami membantu tim merapikan pekerjaan yang masih bergantung pada spreadsheet, chat, dan proses manual, dari sistem operasional dan otomatisasi sampai website perusahaan.";
                $this->save($about, [], $content);
            }
        }
    }

    private function softwareService(): void
    {
        $service = DB::table("services")->where("slug", "jasa-software-custom")->first();

        if (! $service || $service->name !== "Software Custom") {
            return;
        }

        $features = json_decode($service->features ?? "[]", true) ?: [];
        $features = array_map(
            fn ($feature) => $feature === "Otomasi alur kerja, chatbot internal, dan pembacaan dokumen"
                ? "Otomasi alur kerja, chatbot AI, dan pembacaan dokumen"
                : $feature,
            $features,
        );

        $update = [
            "name" => "Software Custom & AI Solution",
            "features" => json_encode($features, JSON_UNESCAPED_UNICODE),
            // First on the home page; the website packages follow it.
            "order" => 0,
        ];

        if (str_contains($service->short_description ?? "", "persetujuan otomatis hingga portal klien")) {
            $update["short_description"] = "Dari sistem operasional, otomatisasi, dan chatbot AI hingga portal klien, dibangun untuk kebutuhan yang tidak ada produk jadinya.";
        }

        if ($service->seo_title === "Jasa Pembuatan Software Custom dan Aplikasi Perusahaan") {
            $update["seo_title"] = "Jasa Pembuatan Software Custom dan Solusi AI untuk Bisnis";
        }

        if (str_starts_with($service->seo_description ?? "", "Jasa pembuatan software custom untuk sistem operasional")) {
            $update["seo_description"] = "Jasa pembuatan software custom dan solusi AI untuk sistem operasional, otomasi alur kerja, chatbot, portal klien, integrasi, dan dashboard, sesuai kebutuhan bisnis.";
        }

        DB::table("services")->where("id", $service->id)->update($update);
    }

    private function section(string $page, string $type): ?object
    {
        return DB::table("page_sections")->where("page", $page)->where("section_type", $type)->first();
    }

    private function content(object $section): array
    {
        return json_decode($section->content ?? "[]", true) ?: [];
    }

    private function save(object $section, array $columns, ?array $content = null): void
    {
        if ($content !== null) {
            $columns["content"] = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        DB::table("page_sections")->where("id", $section->id)->update($columns);
    }
};
