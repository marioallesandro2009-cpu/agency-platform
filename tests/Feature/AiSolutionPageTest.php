<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\SoftwareExample;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiSolutionPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_covers_what_ai_does_where_people_stay_and_the_costs(): void
    {
        $this->get("/solusi-ai")
            ->assertOk()
            ->assertSee("AI untuk Pekerjaan Berulang. Keputusan Tetap di Tangan Staf Anda.")
            ->assertSee("Tetap dikerjakan orang")
            ->assertSee("Tugas yang dibantu")
            ->assertSee("Tersambung ke")
            ->assertSee("Ada biaya layanan AI di luar biaya pembuatan")
            ->assertSee("AI tidak selalu benar")
            ->assertSee("WhatsApp Business Platform");
    }

    public function test_it_carries_seo_markup_and_the_ai_whatsapp_message(): void
    {
        Setting::set("whatsapp_number", "6281234567890", "contact");
        $html = $this->get("/solusi-ai")->getContent();

        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringContainsString("Integrasi AI untuk Bisnis: Chatbot dan Dokumen", $html);
        $this->assertStringContainsString("text=" . rawurlencode(WhatsApp::AI), $html);
    }

    public function test_it_makes_no_claim_that_would_be_invented(): void
    {
        $this->get("/solusi-ai")
            ->assertDontSee("100%")
            ->assertDontSee("menggantikan seluruh")
            ->assertDontSee("ChatGPT")
            ->assertDontSee("Claude")
            ->assertDontSee("GPT");
    }

    public function test_it_links_to_concepts_only_once_they_are_published(): void
    {
        $this->get("/solusi-ai")->assertDontSee("Lihat contoh konsepnya");

        SoftwareExample::page()->update(["is_visible" => true]);
        SoftwareExample::query()->update(["is_published" => true]);

        $this->get("/solusi-ai")
            ->assertSee("Lihat contoh konsepnya")
            ->assertSee("/contoh-sistem/chatbot-ai-bisnis");
    }

    public function test_navbar_home_lane_and_sitemap_point_to_the_page(): void
    {
        $this->get("/")->assertSee('href="/solusi-ai"', false);
        $this->get("/sitemap.xml")->assertSee(url("/solusi-ai"));
    }
}
