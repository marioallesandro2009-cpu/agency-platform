<?php

namespace Tests\Feature;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTrimTest extends TestCase
{
    use RefreshDatabase;

    public function test_answers_are_shortened_once_and_admin_edits_stay(): void
    {
        $q = "Apakah revisi desain website dibatasi?";
        $other = "Apakah harga paket website sudah termasuk domain dan hosting?";
        $this->seed(\Database\Seeders\FaqSeeder::class);
        Faq::where("question", $q)->update(["answer" => "Teks dari admin"]);

        (require base_path("database/migrations/2026_12_10_500000_shorten_faq_answers.php"))->up();

        $this->assertSame("Teks dari admin", Faq::where("question", $q)->value("answer"));
        $this->assertSame("Ya, untuk tahun pertama. Domain tetap terdaftar atas nama Anda.", Faq::where("question", $other)->value("answer"));
    }
}
