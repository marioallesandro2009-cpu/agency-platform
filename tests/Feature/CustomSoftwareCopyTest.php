<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomSoftwareCopyTest extends TestCase
{
    use RefreshDatabase;

    public function test_cta_buttons_open_whatsapp_with_the_software_message(): void
    {
        Setting::set("whatsapp_number", "628111222333", "contact");
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 1]);

        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertSee("Konsultasikan Kebutuhan Sistem")
            ->assertSee("Minta Estimasi Biaya")
            ->assertDontSee("Contoh Layar Gratis")
            ->assertDontSee("Tampil")
            ->assertSee("https://wa.me/628111222333?text=" . rawurlencode(\App\Support\WhatsApp::SOFTWARE), false)
            ->assertDontSee("<form", false)
            ->assertDontSee("Prioritas");
    }
}
