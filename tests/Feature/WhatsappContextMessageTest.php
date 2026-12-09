<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\Service;
use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappContextMessageTest extends TestCase
{
    use RefreshDatabase;

    private const NUMBER = "628111222333";

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set("whatsapp_number", self::NUMBER, "contact");
    }

    private function link(string $message): string
    {
        return "https://wa.me/" . self::NUMBER . "?text=" . rawurlencode($message);
    }

    /** The prefilled text of every wa.me link on a page, decoded. */
    private function messages(string $uri): array
    {
        $html = $this->get($uri)->assertOk()->getContent();
        preg_match_all('#https://wa\.me/(\d+)\?text=([^"\'&\s]+)#', html_entity_decode($html), $matches);

        foreach ($matches[1] as $number) {
            $this->assertSame(self::NUMBER, $number, "The official number must not change.");
        }

        return array_map("rawurldecode", $matches[2]);
    }

    public function test_the_messages_are_the_agreed_texts_and_all_greet_exodineweb(): void
    {
        $this->assertSame("Halo ExodineWeb, saya ingin mendiskusikan kebutuhan sistem untuk bisnis saya.", WhatsApp::OFFER);
        $this->assertSame("Halo ExodineWeb, saya tertarik mengembangkan software custom untuk kebutuhan operasional bisnis.", WhatsApp::SOFTWARE);
        $this->assertSame("Halo ExodineWeb, saya ingin mengetahui kemungkinan penerapan AI untuk bisnis saya.", WhatsApp::AI);
        $this->assertSame("Halo ExodineWeb, saya tertarik membuat sistem dengan fungsi serupa dan ingin mendiskusikan kebutuhannya.", WhatsApp::PORTFOLIO);
        $this->assertSame("Halo ExodineWeb, saya ingin mendapatkan informasi estimasi biaya pengembangan.", WhatsApp::PRICING);
        $this->assertSame("Halo ExodineWeb, saya ingin bertanya mengenai layanan dan solusi yang tersedia.", WhatsApp::GENERAL);
    }

    public function test_the_url_is_encoded_and_keeps_the_official_number(): void
    {
        $url = WhatsApp::url(WhatsApp::PRICING);

        $this->assertSame($this->link(WhatsApp::PRICING), $url);
        $this->assertSame(WhatsApp::PRICING, rawurldecode(explode("?text=", $url)[1]));
        $this->assertStringNotContainsString(" ", $url);
    }

    public function test_home_and_navbar_use_the_homepage_message_and_the_widget_and_footer_the_general_one(): void
    {
        PageSection::updateOrCreate(["page" => "home", "section_type" => "services"], [
            "title" => "Layanan", "subtitle" => "Layanan Kami", "order" => 3, "is_visible" => true,
        ]);

        $html = $this->get("/")->assertOk()->getContent();

        $this->assertStringContainsString($this->link(WhatsApp::OFFER), $html);
        $this->assertStringContainsString($this->link(WhatsApp::SOFTWARE), $html);
        $this->assertStringContainsString($this->link(WhatsApp::AI), $html);
        $this->assertStringContainsString($this->link(WhatsApp::GENERAL), $html);
        $this->assertStringNotContainsString("nanya-nanya", $html);

        $header = preg_match("#<header.*?</header>#s", $html, $m) ? $m[0] : "";
        $this->assertStringContainsString($this->link(WhatsApp::OFFER), $header);
    }

    public function test_the_software_page_uses_the_software_message_and_its_estimate_button_the_pricing_one(): void
    {
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 1]);

        $messages = $this->messages("/jasa-software-custom");

        $this->assertContains(WhatsApp::SOFTWARE, $messages);
        $this->assertNotContains("Halo, saya mau mendiskusikan kebutuhan software custom.", $messages);
        $this->assertNotContains("Halo, saya mau mendiskusikan kebutuhan Software Custom.", $messages);
        $this->assertNotContains("Halo, saya ingin menanyakan estimasi software custom untuk perusahaan kami.", $messages);
    }

    public function test_the_portfolio_page_uses_the_portfolio_message_and_the_new_closing_copy(): void
    {
        $this->get("/portfolio")->assertOk()
            ->assertSee("Punya Kebutuhan Sistem yang Serupa?")
            ->assertSee("Setiap bisnis memiliki proses kerja yang berbeda. Ceritakan kebutuhan Anda, dan kami akan membantu mengidentifikasi solusi sistem yang paling sesuai.")
            ->assertSee("Diskusikan Kebutuhan Sistem")
            ->assertDontSee("Proyek Anda Bisa Jadi yang Berikutnya")
            ->assertDontSee("Konsultasikan kebutuhan website Anda")
            // The floating widget keeps its accessible name; only the closing button text changed.
            ->assertDontSee("Chat WhatsApp <span", false);

        $messages = $this->messages("/portfolio");

        $this->assertContains(WhatsApp::PORTFOLIO, $messages);
        $this->assertNotContains("Halo, saya punya pertanyaan.", $messages);
    }

    public function test_the_pricing_page_uses_the_pricing_message_for_its_general_buttons(): void
    {
        $messages = $this->messages("/harga");

        $this->assertContains(WhatsApp::PRICING, $messages);
        $this->assertNotContains("Halo, saya mau tanya soal harga.", $messages);
    }

    public function test_the_footer_and_widget_message_is_present_on_other_pages_too(): void
    {
        $html = $this->get("/faq")->assertOk()->getContent();

        $this->assertStringContainsString($this->link(WhatsApp::GENERAL), $html);
        $this->assertStringNotContainsString("nanya-nanya", $html);
    }
}
