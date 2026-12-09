<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Software Custom page title and description from the copy audit. Replaced
     * only while they still hold the old defaults, so admin edits stay.
     */
    public function up(): void
    {
        Service::where("slug", "jasa-software-custom")
            ->where("seo_title", "Jasa Pembuatan Software Custom dan Solusi AI untuk Bisnis")
            ->update(["seo_title" => "Jasa Pembuatan Software Custom untuk Bisnis"]);

        Service::where("slug", "jasa-software-custom")
            ->where("seo_description", "Jasa pembuatan software custom dan solusi AI untuk sistem operasional, otomasi alur kerja, chatbot, portal klien, integrasi, dan dashboard, sesuai kebutuhan bisnis.")
            ->update(["seo_description" => "Buat aplikasi dan sistem sesuai cara kerja bisnis Anda: data rapi, kerjaan otomatis, bisa ditambah fitur AI. Diskusi dulu lewat WhatsApp."]);
    }

    public function down(): void
    {
        // Content-only change; nothing to roll back.
    }
};
