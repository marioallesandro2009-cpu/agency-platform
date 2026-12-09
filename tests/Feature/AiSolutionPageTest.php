<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use App\Models\SoftwareExample;
use App\Support\WhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** AI is part of Software Custom: one page, with the AI section inside it. */
class AiSolutionPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Service::create(["name" => "Software Custom", "slug" => "jasa-software-custom", "is_published" => true, "order" => 1]);
    }

    public function test_ai_is_a_section_of_the_software_custom_page(): void
    {
        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertSee('id="solusi-ai"', false)
            ->assertSee("Sistem yang Lebih Cerdas dengan Integrasi AI.")
            ->assertSee("Diskusikan Kebutuhan AI Anda")
            ->assertSee("Kesesuaian teknologi, integrasi, dan kebutuhan data akan dievaluasi berdasarkan proyek.")
            ->assertSee("Tetap dikerjakan orang")
            ->assertSee("Tugas yang dibantu")
            ->assertSee("Ada biaya layanan AI di luar biaya pembuatan")
            ->assertSee("AI tidak selalu benar")
            ->assertSee("Kelayakannya diverifikasi per proyek sebelum pengerjaan.");
    }

    public function test_the_old_ai_url_redirects_to_that_section(): void
    {
        $this->get("/solusi-ai")->assertStatus(301)->assertRedirect("/jasa-software-custom#solusi-ai");
    }

    public function test_the_ai_button_uses_the_ai_whatsapp_message(): void
    {
        Setting::set("whatsapp_number", "6281234567890", "contact");

        $this->assertStringContainsString("text=" . rawurlencode(WhatsApp::AI), $this->get("/jasa-software-custom")->getContent());
    }

    public function test_it_makes_no_claim_that_would_be_invented(): void
    {
        $this->get("/jasa-software-custom")
            ->assertDontSee("100%")
            ->assertDontSee("menggantikan seluruh")
            ->assertDontSee("ChatGPT");
    }

    public function test_concept_links_appear_only_once_the_concepts_are_published(): void
    {
        $this->get("/jasa-software-custom")->assertDontSee("Lihat contoh konsepnya");

        SoftwareExample::page()->update(["is_visible" => true]);
        SoftwareExample::query()->update(["is_published" => true]);

        $this->get("/jasa-software-custom")
            ->assertSee("Lihat contoh konsepnya")
            ->assertSee("/contoh-sistem/chatbot-ai-bisnis");
    }

    public function test_navbar_home_lane_point_to_the_section_and_sitemap_has_no_separate_ai_page(): void
    {
        $this->get("/")->assertSee('href="/jasa-software-custom#solusi-ai"', false);
        $this->get("/sitemap.xml")->assertDontSee("/solusi-ai");
    }
}
