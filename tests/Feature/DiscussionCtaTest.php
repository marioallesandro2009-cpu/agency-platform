<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscussionCtaTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require database_path("migrations/2026_12_08_100000_replace_free_screen_offer_with_discussion.php"))->up();
    }

    public function test_old_free_screen_copy_becomes_a_free_consultation(): void
    {
        $hero = PageSection::updateOrCreate(["page" => "home", "section_type" => "hero"], [
            "title" => "x", "subtitle" => "Kami bangun software, otomatisasi, dan solusi AI yang mengikuti cara kerja bisnis Anda. Website adalah salah satu bentuknya.",
            "content" => ["cta_primary_text" => "Minta Contoh Layar Gratis"], "order" => 1, "is_visible" => true,
        ]);
        $cta = PageSection::updateOrCreate(["page" => "home", "section_type" => "cta"], [
            "title" => "Mau Lihat Contoh Layarnya Dulu?", "content" => ["description" => "x", "cta_text" => "Minta Contoh Layar Gratis"],
            "order" => 9, "is_visible" => true,
        ]);

        $this->migrate();

        $this->assertSame("Diskusikan Kebutuhan Sistem Anda", $hero->fresh()->content["cta_primary_text"]);
        $this->assertStringContainsString("pesanan, stok, dan laporan", $hero->fresh()->subtitle);
        $this->assertSame("Mau Membahas Kebutuhan Anda?", $cta->fresh()->title);
        $this->assertSame("Diskusikan Kebutuhan Anda", $cta->fresh()->content["cta_text"]);
    }

    public function test_wording_edited_in_the_admin_is_left_alone(): void
    {
        $hero = PageSection::updateOrCreate(["page" => "home", "section_type" => "hero"], [
            "title" => "x", "subtitle" => "Subjudul admin", "content" => ["cta_primary_text" => "Chat Kami"], "order" => 1, "is_visible" => true,
        ]);

        $this->migrate();

        $this->assertSame("Chat Kami", $hero->fresh()->content["cta_primary_text"]);
        $this->assertSame("Subjudul admin", $hero->fresh()->subtitle);
    }

    public function test_no_page_promises_a_free_example_screen(): void
    {
        foreach (["/", "/jasa-website", "/tentang-kami"] as $url) {
            $this->get($url)->assertOk()->assertDontSee("Contoh Layar Gratis");
        }
    }
}
