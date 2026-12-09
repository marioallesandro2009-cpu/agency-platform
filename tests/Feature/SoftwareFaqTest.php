<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\PageSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftwareFaqTest extends TestCase
{
    use RefreshDatabase;

    private function migrate(): void
    {
        (require database_path("migrations/2026_12_08_300000_add_software_and_ai_faqs.php"))->up();
    }

    public function test_software_questions_go_first_and_website_questions_follow(): void
    {
        Faq::query()->delete();
        $website = Faq::create(["question" => "Berapa lama waktu pengerjaan website?", "answer" => "x", "category" => "process", "order" => 1, "is_published" => true]);

        $this->migrate();
        $this->migrate(); // running twice must not duplicate

        $questions = Faq::ordered()->pluck("question");
        $this->assertCount(8, $questions);
        $this->assertSame("Software custom cocok untuk bisnis seperti apa?", $questions->first());
        $this->assertSame("Berapa lama waktu pengerjaan website?", $questions->last());
        $this->assertSame(8, $website->fresh()->order);
    }

    public function test_software_payment_question_follows_the_ai_question_and_runs_once(): void
    {
        Faq::query()->delete();
        $this->migrate();
        $payment = fn () => (require database_path("migrations/2026_12_08_400000_add_software_payment_faq.php"))->up();
        $payment();
        $payment();

        $questions = Faq::ordered()->pluck("question")->values();
        $this->assertCount(8, $questions);
        $this->assertSame("Apakah AI bisa menggantikan staf?", $questions[5]);
        $this->assertSame("Bagaimana pembayaran software custom? Apakah perlu DP?", $questions[6]);
        $this->assertStringContainsString("DP 50%", Faq::where("question", $questions[6])->value("answer"));
    }

    public function test_the_stale_consultation_form_answer_is_replaced_but_admin_edits_stay(): void
    {
        Faq::query()->delete();
        $stale = Faq::create(["question" => "Bagaimana cara memulai konsultasi?", "answer" => "Anda bisa mengisi form konsultasi atau menghubungi kami langsung lewat WhatsApp untuk mendiskusikan kebutuhan website Anda.", "category" => "general", "order" => 1, "is_published" => true]);

        $this->migrate();

        $this->assertStringNotContainsString("form", $stale->fresh()->answer);
        $this->assertStringContainsString("WhatsApp", $stale->fresh()->answer);

        $edited = Faq::create(["question" => "Bagaimana cara memulai konsultasi?", "answer" => "Jawaban admin", "category" => "general", "order" => 99, "is_published" => true]);
        $this->migrate();
        $this->assertSame("Jawaban admin", $edited->fresh()->answer);
    }

    public function test_maintenance_and_bug_questions_follow_the_payment_question_and_run_once(): void
    {
        Faq::query()->delete();
        $this->migrate();
        (require database_path("migrations/2026_12_08_400000_add_software_payment_faq.php"))->up();
        $website = Faq::create(["question" => "Berapa lama waktu pengerjaan website?", "answer" => "x", "category" => "process", "order" => 8, "is_published" => true]);

        $maintenance = fn () => (require database_path("migrations/2026_12_09_100000_add_software_maintenance_faqs.php"))->up();
        $maintenance();
        $maintenance();

        $questions = Faq::ordered()->pluck("question")->values();
        $this->assertCount(11, $questions);
        $this->assertSame("Bagaimana pembayaran software custom? Apakah perlu DP?", $questions[6]);
        $this->assertSame("Apakah ada perawatan setelah sistem selesai dipakai?", $questions[7]);
        $this->assertSame("Bagaimana kalau ada bug setelah sistem dipakai?", $questions[8]);
        $this->assertSame(10, $website->fresh()->order);
        $this->assertStringNotContainsString("garansi", strtolower(Faq::where("question", $questions[7])->value("answer") . Faq::where("question", $questions[8])->value("answer")));
    }

    public function test_existing_system_integration_question_follows_maintenance_and_runs_once(): void
    {
        Faq::query()->delete();
        $this->migrate();
        (require database_path("migrations/2026_12_08_400000_add_software_payment_faq.php"))->up();
        (require database_path("migrations/2026_12_09_100000_add_software_maintenance_faqs.php"))->up();
        $website = Faq::create(["question" => "Berapa lama waktu pengerjaan website?", "answer" => "x", "category" => "process", "order" => 10, "is_published" => true]);

        $integration = fn () => (require database_path("migrations/2026_12_09_200000_add_existing_system_integration_faq.php"))->up();
        $integration();
        $integration();

        $questions = Faq::ordered()->pluck("question")->values();
        $this->assertCount(12, $questions);
        $this->assertSame("Bagaimana kalau ada bug setelah sistem dipakai?", $questions[8]);
        $this->assertSame("Bisakah sistem baru disambungkan dengan sistem atau aplikasi yang sudah kami pakai?", $questions[9]);
        $this->assertSame(11, $website->fresh()->order);

        $answer = Faq::where("question", $questions[9])->value("answer");
        $this->assertStringContainsString("API", $answer);
        $this->assertStringContainsString("konsultasi", $answer);
    }

    public function test_ambiguous_website_questions_say_website_and_admin_edits_stay(): void
    {
        Faq::query()->delete();
        $run = fn () => (require database_path("migrations/2026_12_09_000000_name_website_in_website_faqs.php"))->up();
        $revisi = Faq::create(["question" => "Apakah revisi desain dibatasi?", "answer" => "x", "category" => "process", "order" => 1, "is_published" => true]);
        $domain = Faq::create(["question" => "Apakah harga sudah termasuk domain dan hosting?", "answer" => "x", "category" => "pricing", "order" => 2, "is_published" => true]);
        $edited = Faq::create(["question" => "Apakah revisi desain dibatasi? (admin)", "answer" => "x", "category" => "process", "order" => 3, "is_published" => true]);

        $run();
        $run();

        $this->assertSame("Apakah revisi desain website dibatasi?", $revisi->fresh()->question);
        $this->assertSame("Apakah harga paket website sudah termasuk domain dan hosting?", $domain->fresh()->question);
        $this->assertSame("Apakah revisi desain dibatasi? (admin)", $edited->fresh()->question);
        $this->assertSame(3, Faq::count());
    }

    public function test_home_shows_six_questions_and_links_to_the_rest(): void
    {
        PageSection::updateOrCreate(["page" => "home", "section_type" => "faq"], [
            "title" => "Pertanyaan", "subtitle" => "FAQ", "order" => 8, "is_visible" => true,
        ]);

        $this->get("/")->assertOk()
            ->assertSee("Software custom cocok untuk bisnis seperti apa?")
            ->assertSee("Lihat semua pertanyaan")
            ->assertSee('href="/faq"', false);

        $this->get("/faq")->assertOk()->assertSee("Apakah AI bisa menggantikan staf?");
    }
}
