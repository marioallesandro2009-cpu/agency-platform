<?php

namespace Tests\Feature;

use App\Models\SoftwareExample;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePainAndExamplesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pain_block_names_the_consequence_of_each_problem(): void
    {
        $this->get("/")
            ->assertOk()
            ->assertSee("Di Mana Waktu Tim Terbuang?")
            ->assertSee("Diketik ulang tiap hari")
            ->assertDontSee("Akibatnya")
            ->assertDontSee("Terasa Akrab?");

        $this->get("/jasa-website")->assertOk()->assertSee("Di Mana Calon Klien Berhenti?");
    }

    public function test_home_examples_lead_with_operational_systems(): void
    {
        SoftwareExample::page()->update(["is_visible" => true]);

        $html = $this->get("/")->assertOk()->getContent();

        $stock = strpos($html, "Sistem Manajemen Stok Custom");
        $billing = strpos($html, "Otomatisasi Invoice dan Penagihan");
        $chat = strpos($html, "Chatbot WhatsApp Bisnis dengan AI");

        $this->assertNotFalse($stock);
        $this->assertNotFalse($billing);
        $this->assertNotFalse($chat);
        $this->assertLessThan($billing, $stock);
        $this->assertLessThan($chat, $billing);
        $this->assertFalse(strpos($html, "Software Pelatihan Karyawan AI"));
    }
}
