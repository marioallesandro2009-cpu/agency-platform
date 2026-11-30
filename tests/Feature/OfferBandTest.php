<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferBandTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_pages_make_the_same_offer_exactly_once(): void
    {
        foreach (["/", "/jasa-website", "/harga", "/portfolio", "/tentang-kami", "/faq"] as $uri) {
            $html = $this->get($uri)->assertOk()->assertDontSee("Prioritas")->getContent();

            $this->assertSame(1, substr_count($html, "Lihat Dulu, Baru Putuskan"), $uri);
        }
    }

    public function test_the_form_pages_show_reassurances_without_repeating_the_offer(): void
    {
        foreach (["/konsultasi", "/kontak"] as $uri) {
            $this->get($uri)->assertOk()
                ->assertSee("Kepemilikan kode, data, dan akses ditulis di kontrak")
                ->assertDontSee("Lihat Dulu, Baru Putuskan");
        }
    }
}
