<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class HomeCopyAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\PageSectionSeeder::class);
        $this->seed(\Database\Seeders\PricingPackageSeeder::class);
        \App\Models\Service::create(["name" => "Software Custom", "slug" => "jasa-software-custom", "is_published" => true, "order" => 1]);
    }

    private function migrate(): void
    {
        (require base_path("database/migrations/2026_12_10_000000_sharpen_home_copy.php"))->up();
    }

    public function test_the_home_copy_from_the_audit_is_in_place(): void
    {
        $this->get("/")
            ->assertOk()
            ->assertSee("Rapikan Pekerjaan Manual dan Data yang Tersebar")
            ->assertDontSee("dalam Satu Sistem")
            ->assertSee("Ceritakan Kebutuhan Bisnis Anda")
            ->assertSee("Proyek Klien dan Contoh Kapabilitas")
            ->assertSee("Anda berdiskusi langsung dengan orang yang mengerjakan proyeknya")
            ->assertSee("Ceritakan Proses yang Ingin Dirapikan")
            ->assertSee("Butuh website saja?")
            ->assertSee("Software custom dan AI mengikuti ruang lingkup.")
            ->assertSee("Contoh kapabilitas adalah proyek pribadi, bukan proyek klien.")
            ->assertDontSee("Dikerjakan bertahap, tiap tahap bisa Anda periksa")
            ->assertDontSee("Biaya Disebut di Awal")
            ->assertSee("Website Sistem Informasi")
            ->assertDontSee("Mana-Mana")
            ->assertDontSee("Langsung ngobrol")
            ->assertDontSee("hitungan jam");
    }

    public function test_the_migration_keeps_copy_edited_in_the_admin(): void
    {
        PageSection::where("page", "home")->where("section_type", "hero")->update(["title" => "Judul dari admin"]);
        PageSection::where("page", "home")->where("section_type", "cta")->update(["title" => "CTA dari admin"]);

        $this->migrate();

        $this->assertSame("Judul dari admin", PageSection::where("page", "home")->where("section_type", "hero")->value("title"));
        $this->assertSame("CTA dari admin", PageSection::where("page", "home")->where("section_type", "cta")->value("title"));
    }

    public function test_the_migration_replaces_the_old_defaults(): void
    {
        PageSection::where("page", "home")->where("section_type", "hero")->update(["title" => "Pekerjaan Masih Manual, Data Tersebar di Mana-Mana?"]);
        PageSection::where("page", "home")->where("section_type", "portfolio")->update(["title" => "Hasil Karya Kami"]);

        $this->migrate();

        $this->assertSame("Rapikan Pekerjaan Manual dan Data yang Tersebar dalam Satu Sistem", PageSection::where("page", "home")->where("section_type", "hero")->value("title"));
        $this->assertSame("Proyek Klien dan Contoh Kapabilitas", PageSection::where("page", "home")->where("section_type", "portfolio")->value("title"));
    }

    public function test_software_website_and_portfolio_pages_carry_the_new_copy(): void
    {
        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertSee("Rapikan Pekerjaan Bisnis dalam Satu Sistem yang Dibuat untuk Anda.")
            ->assertSee("Kerja Mulai Terasa Ribet?")
            ->assertSee("Yang Bisa Kami Buat")
            ->assertDontSee("Software Custom untuk Proses yang Tidak Cocok")
            ->assertDontSee("Tiga Tempat");

        $this->get("/jasa-website")
            ->assertOk()
            ->assertSee("Posisi di hasil pencarian tidak bisa dijanjikan.")
            ->assertDontSee("lebih cepat dibanding media sosial saja");

        $this->get("/portfolio")
            ->assertOk()
            ->assertSee("Proyek dan Contoh Kapabilitas")
            ->assertDontSee("Hasil Karya Kami");
    }
}
