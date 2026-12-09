<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutTrimTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_copy_is_shortened_once_edits_stay_and_ticker_is_gone(): void
    {
        $this->seed(\Database\Seeders\PageSectionSeeder::class);
        $section = PageSection::where("page", "about")->where("section_type", "about_main")->first();
        $content = $section->content;
        $content["mission"] = "Misi dari admin";
        $section->update(["content" => $content]);

        (require base_path("database/migrations/2026_12_10_600000_shorten_about_copy.php"))->up();

        $after = PageSection::where("page", "about")->where("section_type", "about_main")->first()->content;
        $this->assertSame("Misi dari admin", $after["mission"]);
        $this->assertSame("Jadi mitra teknologi bagi perusahaan yang ingin bekerja lebih rapi.", $after["vision"]);
        $this->assertSame("Harga dan proses jelas sejak awal.", $after["values"][0]["description"]);

        $this->get("/tentang-kami")->assertOk()->assertDontSee("about-ticker", false)->assertDontSee("Terpercaya");
    }
}
