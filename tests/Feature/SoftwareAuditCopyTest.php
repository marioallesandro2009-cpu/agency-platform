<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftwareAuditCopyTest extends TestCase
{
    use RefreshDatabase;

    private function migration()
    {
        return require base_path("database/migrations/2026_12_10_200000_sharpen_software_page_meta.php");
    }

    private function service(array $attrs = []): Service
    {
        return Service::updateOrCreate(["slug" => "jasa-software-custom"], array_merge([
            "name" => "Software Custom", "is_published" => true, "order" => 1,
            "seo_title" => "Jasa Pembuatan Software Custom dan Solusi AI untuk Bisnis",
            "seo_description" => "Jasa pembuatan software custom dan solusi AI untuk sistem operasional, otomasi alur kerja, chatbot, portal klien, integrasi, dan dashboard, sesuai kebutuhan bisnis.",
        ], $attrs));
    }

    public function test_meta_is_replaced_once_and_admin_edits_stay(): void
    {
        $this->service();
        $this->migration()->up();
        $this->migration()->up();
        $service = Service::where("slug", "jasa-software-custom")->first();
        $this->assertSame("Jasa Pembuatan Software Custom untuk Bisnis", $service->seo_title);
        $this->assertStringStartsWith("Buat aplikasi dan sistem", $service->seo_description);

        $this->service(["seo_title" => "Judul dari admin", "seo_description" => "Deskripsi dari admin"]);
        $this->migration()->up();
        $this->assertSame("Judul dari admin", Service::where("slug", "jasa-software-custom")->value("seo_title"));
        $this->assertSame("Deskripsi dari admin", Service::where("slug", "jasa-software-custom")->value("seo_description"));
    }

    public function test_page_carries_the_audited_copy_and_whatsapp_messages(): void
    {
        Setting::set("whatsapp_number", "628111222333", "contact");
        $this->service();

        $html = $this->get("/jasa-software-custom")->assertOk()
            ->assertSee("Rapikan Pekerjaan Bisnis dalam Satu Sistem yang Dibuat untuk Anda.")
            ->assertSee("Pesanan dan stok dicatat di spreadsheet dan chat")
            ->assertSee("Data Rapi dan Laporan Otomatis")
            ->assertSee("Fitur AI (Kalau Cocok)")
            ->assertSee("Contoh sistem adalah demonstrasi, bukan proyek klien.")
            ->assertSee("bantu cek apakah software custom memang yang Anda butuhkan.")
            ->assertSee("Diskusikan Kebutuhan Sistem")
            ->assertDontSee("Aplikasi Bisnis</h3>", false)
            ->getContent();

        $this->assertStringContainsString("wa.me/628111222333?text=" . rawurlencode(\App\Support\WhatsApp::SOFTWARE), $html);
        $this->assertStringContainsString("wa.me/628111222333?text=" . rawurlencode(\App\Support\WhatsApp::AI), $html);
    }
}
