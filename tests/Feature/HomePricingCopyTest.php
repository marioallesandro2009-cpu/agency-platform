<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePricingCopyTest extends TestCase
{
    use RefreshDatabase;

    private function pricing(string $title): PageSection
    {
        return PageSection::updateOrCreate(["page" => "home", "section_type" => "pricing"], [
            "title" => $title, "subtitle" => "Investasi", "order" => 6, "is_visible" => true,
        ]);
    }

    public function test_home_explains_software_costs_before_the_website_prices(): void
    {
        $this->pricing("Biaya dan Harga Awal");

        $this->get("/")->assertOk()
            ->assertSeeInOrder([
                "Biaya mengikuti ruang lingkup",
                "DP 50%",
                "Website: harga awal per paket",
            ])
            ->assertSee("Diskusikan Kebutuhan Anda");
    }

    public function test_old_default_title_is_replaced_but_admin_title_stays(): void
    {
        $run = fn () => (require database_path("migrations/2026_12_08_500000_retitle_home_pricing_section.php"))->up();

        $section = $this->pricing("Paket Harga");
        $run();
        $this->assertSame("Biaya dan Harga Awal", $section->fresh()->title);

        $section->update(["title" => "Judul admin"]);
        $run();
        $this->assertSame("Judul admin", $section->fresh()->title);
    }
}
