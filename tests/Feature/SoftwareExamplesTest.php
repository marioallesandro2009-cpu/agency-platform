<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use App\Models\SoftwareExample;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftwareExamplesTest extends TestCase
{
    use RefreshDatabase;

    private const SLUGS = [
        "pelatihan-karyawan-ai", "chatbot-ai-bisnis", "pabrik-konten-ai",
        "sistem-stok-gudang", "pesanan-sampai-penagihan", "pengajuan-persetujuan-internal",
        "ujian-sekolah-kamera", "pelacakan-kiriman",
    ];

    private function admin(): User
    {
        return User::factory()->create(["role" => "admin"]);
    }

    private function publishPages(): void
    {
        SoftwareExample::page()->update(["is_visible" => true]);
    }

    private function softwareService(): void
    {
        Service::create(["name" => "Software Custom", "slug" => "jasa-software-custom", "is_published" => true, "order" => 1]);
    }

    public function test_the_eight_concepts_meet_the_content_and_seo_limits(): void
    {
        $examples = SoftwareExample::ordered()->get();

        $this->assertSame(self::SLUGS, $examples->pluck("slug")->all());
        $this->assertCount(8, $examples->pluck("keyword")->unique());

        foreach ($examples as $example) {
            $this->assertLessThanOrEqual(60, mb_strlen("{$example->seo_title} | ExodineWeb"), $example->slug);
            $this->assertLessThanOrEqual(160, mb_strlen($example->seo_description), $example->slug);
            $this->assertStringContainsString("ExodineWeb", $example->seo_description);
            $this->assertStringContainsStringIgnoringCase($example->keyword, $example->seo_description);
            $this->assertCount(3, $example->steps, $example->slug);
            $this->assertContains(count($example->features), [4, 5], $example->slug);
            $this->assertCount(3, $example->faqs, $example->slug);
            $this->assertContains($example->mockup, SoftwareExample::MOCKUPS);
            $this->assertTrue(view()->exists("partials.public.mockups.{$example->mockup}"), $example->slug);
        }
    }

    public function test_pages_start_as_a_draft_hidden_from_visitors_menus_and_search(): void
    {
        $this->softwareService();

        $this->get("/contoh-sistem")->assertNotFound();
        $this->get("/contoh-sistem/sistem-stok-gudang")->assertNotFound();
        $this->get("/sitemap.xml")->assertDontSee("contoh-sistem");
        $this->get("/jasa-software-custom")->assertOk()->assertDontSee("contoh-sistem");
    }

    public function test_admin_previews_the_draft_without_it_being_indexable(): void
    {
        $this->softwareService();
        $this->actingAs($this->admin());

        $this->get("/contoh-sistem/chatbot-ai-bisnis")
            ->assertOk()
            ->assertSee("Pratinjau draf")
            ->assertSee('content="noindex, nofollow"', false);

        $this->get("/jasa-software-custom")->assertSee("hanya terlihat oleh admin")->assertSee("/contoh-sistem/chatbot-ai-bisnis");
    }

    public function test_published_detail_page_has_its_label_seo_and_links(): void
    {
        Setting::updateOrCreate(["key" => "website_name"], ["value" => "ExodineWeb", "group" => "general"]);
        $this->publishPages();

        foreach (SoftwareExample::all() as $example) {
            $html = $this->get("/contoh-sistem/{$example->slug}")
                ->assertOk()
                ->assertSee("Contoh konsep, bukan proyek klien")
                ->assertSee("Biaya Lain yang Mungkin Berlaku")
                ->assertSee("Biaya maintenance")
                ->assertSee("bukan aplikasi yang sudah jadi")
                ->assertSee("Ilustrasi &middot; data contoh", false)
                ->assertSee("concept-ui", false)
                ->assertSee("<title>{$example->seo_title} | ExodineWeb</title>", false)
                ->assertSee('<link rel="canonical" href="' . url("/contoh-sistem/{$example->slug}") . '">', false)
                ->assertSee('"@type":"Service"', false)
                ->assertSee('"@type":"FAQPage"', false)
                ->assertSee('"@type":"BreadcrumbList"', false)
                ->assertDontSee("aggregateRating")
                ->assertDontSee('"@type":"Review"', false)
                ->assertDontSee("noindex")
                ->assertSee("/jasa-software-custom")
                ->getContent();

            $this->assertSame(1, substr_count($html, "<h1"), $example->slug);
            $this->assertSame(3, substr_count($html, "<figure data-shot"), $example->slug);

            foreach (array_diff(self::SLUGS, [$example->slug]) as $other) {
                $this->assertStringContainsString("/contoh-sistem/{$other}", $html);
            }
        }
    }

    public function test_publishing_adds_the_pages_to_sitemap_menu_footer_and_service_page(): void
    {
        $this->softwareService();
        $this->publishPages();

        $sitemap = $this->get("/sitemap.xml")->getContent();
        $servicePage = $this->get("/jasa-software-custom")->assertOk()->getContent();

        foreach (self::SLUGS as $slug) {
            $this->assertStringContainsString("/contoh-sistem/{$slug}", $sitemap);
            $this->assertStringContainsString("/contoh-sistem/{$slug}", $servicePage);
        }

        // Dropdown, mobile menu and footer.
        $this->assertSame(3, substr_count($this->get("/faq")->getContent(), 'href="/contoh-sistem"'));
        $this->get("/contoh-sistem")->assertOk()->assertSee("Chatbot WhatsApp Bisnis dengan AI");
    }

    public function test_index_groups_examples_by_category(): void
    {
        $this->publishPages();

        $html = $this->get("/contoh-sistem")->assertOk()->getContent();
        $this->assertSame(8, substr_count($html, "stage--thumb"), "Every card shows its own screen.");

        $this->get("/contoh-sistem")->assertOk()->assertSeeInOrder([
            'id="sdm-dan-administrasi"', "Software Pelatihan Karyawan AI", "Aplikasi Persetujuan Internal",
            'id="penjualan-dan-pemasaran"', "Chatbot WhatsApp Bisnis dengan AI",
            'id="gudang-dan-keuangan"', "Sistem Manajemen Stok Custom",
            'id="pendidikan"', "Aplikasi Ujian Online Sekolah dengan Kamera",
            'id="logistik-dan-pengiriman"', "Aplikasi Pelacakan Kiriman untuk Pelanggan",
        ], false);
    }

    public function test_exam_concept_is_honest_about_the_camera(): void
    {
        $this->publishPages();

        $this->get("/contoh-sistem/ujian-sekolah-kamera")
            ->assertOk()
            ->assertSee("Kamera aktif")
            ->assertSee("Tidak. Sistem mencatat kejadian")
            ->assertSee("izin orang tua")
            ->assertSee("Guru yang memutuskan");
    }

    public function test_tracking_concept_does_not_promise_gps_or_free_messaging(): void
    {
        $this->publishPages();

        $this->get("/contoh-sistem/pelacakan-kiriman")
            ->assertOk()
            ->assertSee("Halaman status untuk pelanggan")
            ->assertSee("Tidak otomatis")
            ->assertSee("biayanya terpisah");
    }

    public function test_hidden_example_is_not_public(): void
    {
        $this->publishPages();
        SoftwareExample::where("slug", "pabrik-konten-ai")->update(["is_published" => false]);

        $this->get("/contoh-sistem/pabrik-konten-ai")->assertNotFound();
        $this->get("/contoh-sistem")->assertDontSee("pabrik-konten-ai");
        $this->get("/sitemap.xml")->assertDontSee("pabrik-konten-ai");
    }

    public function test_software_custom_page_no_longer_has_findings_or_the_cost_calculator(): void
    {
        $this->softwareService();

        $this->get("/jasa-software-custom")
            ->assertOk()
            ->assertDontSee("Temuan")
            ->assertDontSee("Biaya Menunda")
            ->assertDontSee("data-roi", false)
            ->assertSee("Biaya Tergantung Kebutuhan");
    }

    public function test_admin_can_edit_add_reorder_and_publish(): void
    {
        $this->actingAs($this->admin());
        $this->get("/admin/software-examples")->assertOk();

        $stock = SoftwareExample::where("slug", "sistem-stok-gudang")->first();
        $data = collect($stock->toArray())->only($stock->getFillable())->except(["slug", "order", "is_published"])->all();

        $this->put("/admin/software-examples/{$stock->id}", array_merge($data, ["about" => "Isi baru."]))->assertSessionHasNoErrors();
        $this->assertSame("Isi baru.", $stock->fresh()->about);
        $this->assertSame("sistem-stok-gudang", $stock->fresh()->slug);

        $this->post("/admin/software-examples", $data)->assertSessionHasErrors("keyword");
        $this->post("/admin/software-examples", array_merge($data, ["keyword" => "kata kunci lain"]))->assertSessionHasNoErrors();
        $new = SoftwareExample::orderByDesc("id")->first();
        $this->assertSame(9, $new->order);

        $ids = SoftwareExample::ordered()->pluck("id")->all();
        array_unshift($ids, array_pop($ids));
        $this->post("/admin/software-examples/reorder", ["order" => $ids])->assertSessionHasNoErrors();
        $this->assertSame($new->id, SoftwareExample::ordered()->first()->id);

        $this->put("/admin/software-examples/page", [
            "title" => "Judul baru", "subtitle" => "Sub.",
            "content" => ["seo_title" => "Judul SEO", "seo_description" => "Deskripsi."],
        ])->assertSessionHasNoErrors();
        $this->assertFalse(SoftwareExample::page()->is_visible, "Saving the text must not publish.");
        $this->assertCount(4, SoftwareExample::page()->content["costs"], "Costs that were not submitted stay.");

        $this->put("/admin/software-examples/page", [
            "title" => "Judul baru", "subtitle" => "Sub.",
            "content" => ["seo_title" => "Judul SEO", "seo_description" => "Deskripsi.", "costs" => [["title" => "Biaya server", "text" => "Sewa tahunan."]]],
        ])->assertSessionHasNoErrors();
        $this->get("/contoh-sistem/sistem-stok-gudang")->assertSee("Biaya server")->assertDontSee("Biaya maintenance");

        $this->patch("/admin/software-examples/page/toggle-publish");
        $this->assertTrue(SoftwareExample::page()->is_visible);
    }

    public function test_guests_cannot_publish(): void
    {
        $this->patch("/admin/software-examples/page/toggle-publish")->assertRedirect("/login");

        $this->assertFalse(SoftwareExample::page()->is_visible);
    }
}
