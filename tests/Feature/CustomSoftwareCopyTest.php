<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomSoftwareCopyTest extends TestCase
{
    use RefreshDatabase;

    public function test_packages_and_the_free_screen_offer_open_whatsapp(): void
    {
        Setting::set("whatsapp_number", "628111222333", "contact");
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 1]);

        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertSee("Diskusikan Kebutuhan Sistem Anda")
            ->assertDontSee("Contoh Layar Gratis")
            ->assertSee("https://wa.me/628111222333?text=" . rawurlencode("Halo, saya tertarik paket Website + Software Custom."), false)
            ->assertSee("maintenance bulanan")
            ->assertDontSee("<form", false)
            ->assertDontSee("Prioritas");
    }
}
