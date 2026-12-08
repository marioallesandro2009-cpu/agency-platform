<?php

namespace Tests\Feature;

use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhyUsProcessCopyTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require database_path("migrations/2026_12_08_200000_rewrite_why_us_and_process_for_software.php"))->up();
    }

    private function section(string $type, array $content): PageSection
    {
        return PageSection::updateOrCreate(["page" => "home", "section_type" => $type], [
            "title" => "x", "content" => $content, "order" => 4, "is_visible" => true,
        ]);
    }

    private function oldWhyUs(): array
    {
        $titles = ["Desain Custom", "SEO Friendly", "Support Berkelanjutan", "Harga Transparan", "Respon Cepat", "Kode Custom, Bukan Template"];

        return ["items" => array_map(fn ($title) => ["title" => $title, "description" => "Teks " . $title], $titles)];
    }

    public function test_website_wording_becomes_software_wording_and_keeps_the_owner_response_claim(): void
    {
        $why = $this->section("why_us", $this->oldWhyUs());
        $process = $this->section("process", ["steps" => [["title" => "Konsultasi", "description" => "Diskusi kebutuhan dan tujuan website Anda."]]]);

        $this->migrate();

        $items = $why->fresh()->content["items"];
        $this->assertCount(6, $items);
        $this->assertSame("Dirancang dari Proses Anda", $items[0]["title"]);
        $this->assertSame("Teks Respon Cepat", $items[5]["description"]);
        $this->assertCount(4, $process->fresh()->content["steps"]);
        $this->assertStringContainsString("proses kerja", $process->fresh()->content["steps"][0]["description"]);
    }

    public function test_wording_edited_in_the_admin_is_left_alone(): void
    {
        $why = $this->section("why_us", ["items" => [["title" => "Alasan buatan admin", "description" => "x"]]]);
        $process = $this->section("process", ["steps" => [["title" => "Langkah admin", "description" => "Teks admin"]]]);

        $this->migrate();

        $this->assertSame("Alasan buatan admin", $why->fresh()->content["items"][0]["title"]);
        $this->assertSame("Teks admin", $process->fresh()->content["steps"][0]["description"]);
    }

    public function test_home_lists_the_reasons_without_the_radar(): void
    {
        $this->section("why_us", $this->oldWhyUs());
        $this->migrate();

        $this->get("/")->assertOk()
            ->assertSee("Dirancang dari Proses Anda")
            ->assertDontSee("radar", false)
            ->assertDontSee("SEO Friendly");
    }
}
