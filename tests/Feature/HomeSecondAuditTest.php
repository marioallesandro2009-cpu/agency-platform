<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSecondAuditTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require base_path("database/migrations/2026_12_10_300000_sharpen_home_copy_after_audit.php"))->up();
    }

    private function oldDefaults(): void
    {
        $this->seed(\Database\Seeders\PageSectionSeeder::class);
        PageSection::where("page", "home")->where("section_type", "hero")->update(["title" => "Rapikan Pekerjaan Manual dan Data yang Tersebar dalam Satu Sistem"]);
        $hero = PageSection::where("page", "home")->where("section_type", "hero")->first();
        $hero->update(["content" => array_merge($hero->content, ["cta_primary_text" => "Diskusikan Kebutuhan Sistem Anda"])]);
        Setting::set("tagline", "Software Custom & AI Solution untuk Bisnis");
        Setting::set("description", "Kami membangun software custom dan solusi AI yang mengikuti cara kerja bisnis Anda, dari sistem operasional dan otomatisasi sampai website perusahaan.");
        $why = PageSection::where("page", "home")->where("section_type", "why_us")->first();
        $why->update(["content" => ["items" => [
            ["title" => "Dirancang dari Proses Anda", "description" => "a"],
            ["title" => "Dikerjakan Bertahap", "description" => "b"],
            ["title" => "Kepemilikan Jelas", "description" => "c"],
            ["title" => "Biaya Disebut di Awal", "description" => "d"],
            ["title" => "Didampingi Setelah Dipakai", "description" => "e"],
            ["title" => "Langsung dengan yang Mengerjakan", "description" => "f"],
        ]]]);
    }

    public function test_migration_replaces_old_defaults_once(): void
    {
        $this->oldDefaults();
        $this->migrate();
        $this->migrate();

        $this->assertSame("Rapikan Pekerjaan Manual dan Data yang Tersebar", PageSection::where("page", "home")->where("section_type", "hero")->value("title"));
        $this->assertSame("Ceritakan Kebutuhan Bisnis Anda", PageSection::where("page", "home")->where("section_type", "hero")->first()->content["cta_primary_text"]);
        $this->assertSame("Sistem dan Software Custom untuk Bisnis di Jakarta", Setting::get("tagline"));
        $this->assertStringContainsString("di Jakarta", Setting::get("description"));
        $titles = collect(PageSection::where("page", "home")->where("section_type", "why_us")->first()->content["items"])->pluck("title")->all();
        $this->assertSame(["Dirancang dari Proses Anda", "Didampingi Setelah Dipakai", "Langsung dengan yang Mengerjakan"], $titles);
    }

    public function test_migration_keeps_admin_edits(): void
    {
        $this->oldDefaults();
        PageSection::where("page", "home")->where("section_type", "hero")->update(["title" => "Judul dari admin"]);
        Setting::set("tagline", "Tagline admin");
        $why = PageSection::where("page", "home")->where("section_type", "why_us")->first();
        $why->update(["content" => ["items" => [["title" => "Dikerjakan Bertahap", "description" => "edit"]]]]);

        $this->migrate();

        $this->assertSame("Judul dari admin", PageSection::where("page", "home")->where("section_type", "hero")->value("title"));
        $this->assertSame("Tagline admin", Setting::get("tagline"));
        $this->assertCount(1, PageSection::where("page", "home")->where("section_type", "why_us")->first()->content["items"]);
    }

    public function test_home_shows_the_new_copy_without_repeats(): void
    {
        Setting::set("whatsapp_number", "628111222333", "contact");
        $this->seed(\Database\Seeders\PageSectionSeeder::class);

        $html = $this->get("/")->assertOk()
            ->assertSee("Dirancang dari Proses Anda")
            ->assertSee("Kami membangun sistem, fitur AI, dan website untuk bisnis di Jakarta.")
            ->assertSee("Kami bantu menilai solusinya.")
            ->assertSee('href="/jasa-website"', false)
            ->assertDontSee("Kepemilikan Jelas")
            ->assertDontSee("Server dan layanan langganan pihak lain")
            ->getContent();

        $this->assertStringContainsString("wa.me/628111222333", $html);
    }

    public function test_the_two_faq_answers_are_shortened(): void
    {
        Faq::create(["question" => "Software custom cocok untuk bisnis seperti apa?", "answer" => "Cocok untuk bisnis yang alur kerjanya tidak terlayani software siap pakai, atau yang datanya tersebar di spreadsheet, chat, dan beberapa aplikasi. Kalau software siap pakai sudah cukup, kami akan menyampaikannya saat konsultasi.", "category" => "software", "order" => 1, "is_published" => true]);
        $this->migrate();
        $this->assertStringStartsWith("Cocok kalau alur kerja Anda", Faq::where("question", "Software custom cocok untuk bisnis seperti apa?")->value("answer"));
    }
}
