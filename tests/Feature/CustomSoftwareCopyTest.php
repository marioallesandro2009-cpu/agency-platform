<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomSoftwareCopyTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_offers_the_free_screen_packages_and_extras(): void
    {
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 1]);

        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertSee("Minta Contoh Layar Gratis")
            ->assertSee("Lihat Dulu, Baru Putuskan")
            ->assertSee('value="Website + Software Custom"', false)
            ->assertSee('name="tambahan[]" value="maintenance"', false)
            ->assertDontSee("Prioritas");
    }

    public function test_the_consultation_form_is_prefilled_with_package_and_known_extras_only(): void
    {
        $this->get("/konsultasi?service=Website+Perusahaan&tambahan[]=pelatihan&tambahan[]=lainnya&tambahan[][x]=1")
            ->assertOk()
            ->assertSee('value="Website Perusahaan (tambahan: Pelatihan tim)"', false)
            ->assertDontSee("lainnya");
    }
}
