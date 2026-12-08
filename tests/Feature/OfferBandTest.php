<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferBandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set("whatsapp_number", "628111222333", "contact");
    }

    public function test_sales_pages_make_the_same_offer_once_and_collect_nothing(): void
    {
        foreach (["/", "/jasa-website", "/harga", "/portfolio", "/tentang-kami", "/faq"] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, "Konsultasi Awal Gratis, Tanpa Kewajiban"), $uri);
            $this->assertStringContainsString("https://wa.me/628111222333", $html, $uri);
            $this->assertStringNotContainsString('href="/konsultasi', $html, $uri);
            $this->assertStringNotContainsString('href="/kontak', $html, $uri);
            $this->assertStringNotContainsString('name="whatsapp"', $html, $uri);
        }
    }

    public function test_the_old_form_addresses_redirect_home_and_leads_are_not_accepted(): void
    {
        foreach (["/konsultasi", "/kontak", "/konsultasi?service=Website"] as $uri) {
            $this->get($uri)->assertRedirect("/");
        }

        $this->post("/leads", ["name" => "x", "whatsapp" => "081234567890"])->assertNotFound();
        $this->get("/sitemap.xml")->assertDontSee("/konsultasi")->assertDontSee("/kontak");
    }

    public function test_admin_links_to_the_removed_pages_become_whatsapp_links(): void
    {
        $this->assertStringStartsWith("https://wa.me/628111222333", WhatsApp::resolve("/konsultasi?service=a"));
        $this->assertStringStartsWith("https://wa.me/628111222333", WhatsApp::resolve("/kontak"));
        $this->assertSame("/contoh-sistem", WhatsApp::resolve("/contoh-sistem"));
    }
}
