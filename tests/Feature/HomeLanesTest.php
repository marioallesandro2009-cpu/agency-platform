<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeLanesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_separates_software_and_ai_and_keeps_websites_as_support(): void
    {
        Setting::set("whatsapp_number", "628111222333", "contact");
        PageSection::updateOrCreate(["page" => "home", "section_type" => "services"], [
            "title" => "Software, AI, dan Website untuk Setiap Kebutuhan", "subtitle" => "Layanan Kami", "order" => 3, "is_visible" => true,
        ]);

        $html = $this->get("/")->assertOk()->getContent();

        $this->assertStringContainsString("Software Custom", $html);
        $this->assertStringContainsString("Solusi AI", $html);
        $this->assertStringContainsString("Diskusikan Kebutuhan Sistem Anda", $html);
        $this->assertStringContainsString("Konsultasikan Solusi AI Anda", $html);
        $this->assertStringContainsString("https://wa.me/628111222333?text=" . rawurlencode("Halo, saya mau mengonsultasikan solusi AI untuk bisnis saya."), $html);
        $this->assertStringContainsString('href="/jasa-website"', $html);
        $this->assertStringContainsString('href="/harga"', $html);
        $this->assertStringNotContainsString("e-commerce", strtolower($html));
    }
}
