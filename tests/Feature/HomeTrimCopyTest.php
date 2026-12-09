<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTrimCopyTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require base_path("database/migrations/2026_12_10_400000_trim_home_copy.php"))->up();
    }

    public function test_reasons_and_steps_are_shortened_once_and_edits_stay(): void
    {
        $this->seed(\Database\Seeders\PageSectionSeeder::class);
        $why = PageSection::where("page", "home")->where("section_type", "why_us")->first();
        $items = $why->content["items"];
        $items[0]["description"] = "Kami mulai dari cara kerja tim Anda, lalu merancang sistem yang mengikutinya, bukan sebaliknya.";
        $items[1]["description"] = "Teks dari admin";
        $why->update(["content" => ["items" => $items]]);
        $process = PageSection::where("page", "home")->where("section_type", "process")->first();
        $steps = $process->content["steps"];
        $steps[0]["description"] = "Anda menceritakan proses kerja dan masalah yang ingin dirapikan.";
        $process->update(["content" => ["steps" => $steps]]);

        $this->migrate();
        $this->migrate();

        $after = PageSection::where("page", "home")->where("section_type", "why_us")->first()->content["items"];
        $this->assertSame("Sistem mengikuti cara kerja tim Anda, bukan sebaliknya.", $after[0]["description"]);
        $this->assertSame("Teks dari admin", $after[1]["description"]);
        $this->assertSame("Ceritakan proses dan masalah Anda.", PageSection::where("page", "home")->where("section_type", "process")->first()->content["steps"][0]["description"]);
    }
}
