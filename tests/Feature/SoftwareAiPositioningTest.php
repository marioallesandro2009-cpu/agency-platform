<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftwareAiPositioningTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require database_path("migrations/2026_12_08_000000_position_site_as_software_and_ai_solution.php"))->up();
    }

    private function hero(string $title): PageSection
    {
        return PageSection::updateOrCreate(
            ["page" => "home", "section_type" => "hero"],
            ["title" => $title, "subtitle" => "x", "content" => ["eyebrow" => "Jasa Website & Software Custom untuk Perusahaan"], "order" => 1, "is_visible" => true]
        );
    }

    public function test_old_default_copy_moves_to_software_and_ai(): void
    {
        Setting::set("tagline", "Jasa Website & Software Custom untuk Perusahaan");
        $hero = $this->hero("Pekerjaan Masih Manual, Klien Sulit Percaya?");
        $service = Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 5]);

        $this->migrate();

        $this->assertSame("Software Custom & AI Solution untuk Bisnis", Setting::get("tagline"));
        $this->assertSame("Pekerjaan Masih Manual, Data Tersebar di Mana-Mana?", $hero->fresh()->title);
        $this->assertSame("Software Custom & AI Solution untuk Bisnis", $hero->fresh()->content["eyebrow"]);
        $this->assertSame("Software Custom & AI Solution", $service->fresh()->name);
        $this->assertSame(0, $service->fresh()->order);
    }

    public function test_wording_edited_in_the_admin_is_left_alone(): void
    {
        Setting::set("tagline", "Tagline buatan admin");
        $hero = $this->hero("Judul buatan admin");
        $service = Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Buatan Admin", "is_published" => true, "order" => 5]);

        $this->migrate();

        $this->assertSame("Tagline buatan admin", Setting::get("tagline"));
        $this->assertSame("Judul buatan admin", $hero->fresh()->title);
        $this->assertSame("Software Buatan Admin", $service->fresh()->name);
        $this->assertSame(5, $service->fresh()->order);
    }

    public function test_the_website_service_page_and_prices_stay(): void
    {
        $this->get("/jasa-website")
            ->assertOk()
            ->assertSee("Jasa Website Profesional")
            ->assertSee("Butuh Lebih dari Sekadar Website?", false)
            ->assertSee('href="/jasa-software-custom"', false);

        $this->get("/harga")->assertOk();
    }
}
