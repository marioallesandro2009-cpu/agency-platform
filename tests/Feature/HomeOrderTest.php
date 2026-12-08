<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeOrderTest extends TestCase
{
    use RefreshDatabase;

    private function section(string $type, int $order, string $title, array $content = []): PageSection
    {
        return PageSection::updateOrCreate(
            ["page" => "home", "section_type" => $type],
            ["title" => $title, "content" => $content, "order" => $order, "is_visible" => true]
        );
    }

    private function migrate(): void
    {
        (require database_path("migrations/2026_11_30_000000_lead_the_home_page_with_the_problem.php"))->up();
    }

    public function test_the_offer_follows_the_hero_and_about_moves_down(): void
    {
        $this->section("hero", 1, "Jasa Website & Software Custom untuk Perusahaan");
        $this->section("about", 2, "Kenalan Lebih Dekat dengan Kami");
        $this->section("services", 3, "Layanan Kami Lengkap");

        $this->migrate();

        $html = $this->get("/")->assertOk()->getContent();

        $this->assertLessThan(strpos($html, "Kenalan"), strpos($html, "Konsultasi Awal Gratis, Tanpa Kewajiban"));
        $this->assertLessThan(strpos($html, "Kenalan"), strpos($html, "Layanan"));
        $this->assertSame(1, substr_count($html, "Konsultasi Awal Gratis, Tanpa Kewajiban"));
        $this->assertMatchesRegularExpression('#<h1[^>]*>.*Jasa Website &amp; Software Custom untuk Perusahaan.*</h1>#s', $html);
        $this->assertStringNotContainsString("data-hud-clock", $html);
        $this->assertStringContainsString("Lihat Contoh Sistem", $html);
    }

    public function test_wording_edited_in_the_admin_is_left_alone(): void
    {
        $hero = $this->section("hero", 1, "Judul buatan admin");

        $this->migrate();

        $this->assertSame("Judul buatan admin", $hero->fresh()->title);
    }
}
