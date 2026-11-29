<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\BrandEntity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandEntityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set("website_name", "ExodineWeb", "general");
        Setting::set("description", "Website dan software custom untuk perusahaan.", "general");
        Setting::set("logo", "/storage/media/logo.png", "general");
        Setting::set("email", "contact@exodineweb.com", "contact");
        Setting::set("phone", "+62 851-7788-6018", "contact");
        Setting::set("address", "Jakarta, Indonesia", "contact");
        foreach (["instagram", "tiktok", "linkedin", "github", "facebook", "youtube"] as $key) {
            Setting::set($key, null, "social");
        }
        Setting::set("google_site_verification", null, "integrations");
        Setting::set("founder_name", null, "general");
        Setting::set("legal_name", null, "general");
    }

    /** Every JSON-LD block on a page, decoded; fails when any block is not valid JSON. */
    private function blocks(string $uri): array
    {
        $html = $this->get($uri)->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $matches);

        return array_map(function (string $json) use ($uri) {
            $data = json_decode($json, true);
            $this->assertSame(JSON_ERROR_NONE, json_last_error(), "JSON-LD tidak valid di {$uri}: {$json}");

            return $data;
        }, $matches[1]);
    }

    private function ofType(array $blocks, string $type): array
    {
        return array_values(array_filter($blocks, fn ($b) => ($b["@type"] ?? null) === $type));
    }

    public function test_every_page_has_exactly_one_organization_and_website_with_the_same_name(): void
    {
        foreach (["/", "/tentang-kami", "/faq", "/kontak", "/blog", "/portfolio", "/harga"] as $uri) {
            $blocks = $this->blocks($uri);

            $this->assertCount(1, $this->ofType($blocks, "Organization"), $uri);
            $this->assertCount(1, $this->ofType($blocks, "WebSite"), $uri);
            $this->assertSame("ExodineWeb", $this->ofType($blocks, "Organization")[0]["name"], $uri);
            $this->assertSame("ExodineWeb", $this->ofType($blocks, "WebSite")[0]["name"], $uri);
        }
    }

    public function test_organization_takes_its_values_from_settings(): void
    {
        $org = $this->ofType($this->blocks("/"), "Organization")[0];

        $this->assertSame("+6285177886018", $org["telephone"]);
        $this->assertSame("contact@exodineweb.com", $org["email"]);
        $this->assertSame("ID", $org["areaServed"]);
        $this->assertSame(url("/storage/media/logo.png"), $org["logo"]);
        $this->assertSame("Website dan software custom untuk perusahaan.", $org["description"]);
    }

    public function test_empty_settings_are_not_rendered(): void
    {
        $org = $this->ofType($this->blocks("/tentang-kami"), "Organization")[0];

        foreach (["sameAs", "founder", "legalName"] as $field) {
            $this->assertArrayNotHasKey($field, $org);
        }

        $this->get("/tentang-kami")->assertOk()
            ->assertDontSee("google-site-verification", false)
            ->assertDontSee("Pendiri")
            ->assertDontSee("Badan usaha")
            ->assertDontSee("Ikuti Kami")
            ->assertDontSee("googletagmanager", false);
    }

    public function test_filled_settings_appear_in_schema_head_footer_and_about(): void
    {
        Setting::set("instagram", "https://instagram.com/contoh", "social");
        Setting::set("github", "https://github.com/contoh", "social");
        Setting::set("tiktok", "@bukan-alamat", "social");
        Setting::set("google_site_verification", "token-abc123", "integrations");
        Setting::set("founder_name", "Nama Contoh", "general");

        $org = $this->ofType($this->blocks("/tentang-kami"), "Organization")[0];

        $this->assertSame(["https://instagram.com/contoh", "https://github.com/contoh"], $org["sameAs"]);
        $this->assertSame("Nama Contoh", $org["founder"]["name"]);

        $this->get("/tentang-kami")->assertOk()
            ->assertSee('<meta name="google-site-verification" content="token-abc123">', false)
            ->assertSee('href="https://github.com/contoh"', false)
            ->assertDontSee("@bukan-alamat")
            ->assertSee("Nama Contoh");
    }

    public function test_head_carries_the_exact_brand_name(): void
    {
        $this->get("/faq")->assertOk()
            ->assertSee('<meta name="application-name" content="ExodineWeb">', false)
            ->assertSee('<meta property="og:site_name" content="ExodineWeb">', false)
            ->assertSee("| ExodineWeb</title>", false);
    }

    public function test_service_schema_points_to_the_same_organization(): void
    {
        Service::create(["name" => "Web Development", "slug" => "jasa-web-development", "is_published" => true, "order" => 1]);

        $service = $this->ofType($this->blocks("/jasa-web-development"), "Service")[0];

        $this->assertSame(BrandEntity::organizationId(), $service["provider"]["@id"]);
        $this->assertSame("ExodineWeb", $service["provider"]["name"]);
        $this->assertSame("ID", $service["areaServed"]);
    }

    public function test_a_setting_value_cannot_break_out_of_the_json_ld_script(): void
    {
        Setting::set("description", "</script><script>alert(1)</script>", "general");

        $this->assertStringNotContainsString("</script><script>alert(1)", BrandEntity::json(BrandEntity::organization(Setting::allGrouped())));
        $this->assertSame("</script><script>alert(1)</script>", $this->ofType($this->blocks("/faq"), "Organization")[0]["description"]);
    }

    public function test_phone_is_written_in_international_format(): void
    {
        $this->assertSame("+6285177886018", BrandEntity::phone("0851 7788 6018"));
        $this->assertSame("+6285177886018", BrandEntity::phone("6285177886018"));
        $this->assertNull(BrandEntity::phone(""));
    }

    public function test_migration_adds_empty_fields_and_fixes_the_brand_spelling_once(): void
    {
        $section = PageSection::updateOrCreate(
            ["page" => "about", "section_type" => "about_main"],
            ["content" => ["description" => "Exodine Web adalah studio website untuk perusahaan di Indonesia. Kami membantu."], "order" => 0, "is_visible" => true]
        );
        Setting::query()->whereIn("key", ["github", "google_site_verification"])->delete();

        $migration = require database_path("migrations/2026_11_29_000000_add_brand_entity_settings.php");
        $migration->up();
        $migration->up();

        $this->assertSame(
            "ExodineWeb adalah studio website untuk perusahaan di Indonesia, berbasis di Jakarta. Kami membantu.",
            $section->fresh()->content["description"]
        );
        $this->assertSame(1, Setting::where("key", "github")->count());
        $this->assertNull(Setting::where("key", "google_site_verification")->value("value"));
    }

    public function test_admin_can_save_the_new_fields_and_a_pasted_meta_tag_becomes_the_token(): void
    {
        $admin = User::factory()->create();
        $this->withoutMiddleware();

        $this->actingAs($admin)->put("/admin/settings", [
            "group" => "integrations",
            "values" => ["google_site_verification" => '<meta name="google-site-verification" content="XyZ_123" />'],
        ]);

        $this->assertSame("XyZ_123", Setting::where("key", "google_site_verification")->value("value"));
    }

    public function test_every_page_has_a_unique_description_naming_the_brand_and_inner_pages_have_breadcrumbs(): void
    {
        $seen = [];

        foreach (["/", "/harga", "/jasa-website", "/portfolio", "/tentang-kami", "/faq", "/blog", "/konsultasi", "/kontak"] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();
            preg_match('#<meta name="description" content="([^"]*)"#', $html, $match);
            $description = html_entity_decode($match[1] ?? "", ENT_QUOTES);

            $this->assertStringContainsString("ExodineWeb", $description, $uri);
            $this->assertLessThanOrEqual(160, mb_strlen($description), $uri);
            $this->assertNotContains($description, $seen, "Deskripsi ganda di {$uri}");
            $seen[] = $description;

            if ($uri !== "/") {
                $this->assertStringContainsString('aria-label="Breadcrumb"', $html, $uri);
                $this->assertCount(1, $this->ofType($this->blocks($uri), "BreadcrumbList"), $uri);
            }
        }
    }

    public function test_a_long_description_is_shortened_at_a_word_and_still_names_the_brand(): void
    {
        $result = BrandEntity::metaDescription(str_repeat("kalimat panjang sekali ", 20), "ExodineWeb");

        $this->assertLessThanOrEqual(160, mb_strlen($result));
        $this->assertStringEndsWith("… | ExodineWeb", $result);
        $this->assertSame("Sudah menyebut ExodineWeb.", BrandEntity::metaDescription("Sudah menyebut ExodineWeb.", "ExodineWeb"));
    }

    public function test_footer_links_every_important_page(): void
    {
        $html = $this->get("/faq")->assertOk()->getContent();
        preg_match("#<footer.*?</footer>#s", $html, $footer);

        foreach (["/jasa-website", "/harga", "/portfolio", "/blog", "/tentang-kami", "/faq", "/konsultasi", "/kontak"] as $href) {
            $this->assertStringContainsString('href="' . $href . '"', $footer[0] ?? "", $href);
        }
    }

    public function test_the_online_store_mention_is_removed_from_articles(): void
    {
        $post = \App\Models\BlogPost::create([
            "title" => "Biaya", "slug" => "biaya", "status" => "published",
            "content" => "<p>Lebih terjangkau dibanding website dengan sistem CMS penuh atau toko online.</p>",
        ]);

        (require database_path("migrations/2026_11_29_010000_remove_online_store_mention_from_articles.php"))->up();

        $this->assertSame("<p>Lebih terjangkau dibanding website dengan sistem CMS penuh.</p>", $post->fresh()->content);
    }

    public function test_robots_lists_the_sitemap_and_the_website_overview_no_longer_says_umkm(): void
    {
        $this->get("/robots.txt")->assertOk()->assertSee("Sitemap: " . route("sitemap"), false);
        $this->get("/jasa-website")->assertOk()->assertDontSee("dari UMKM");
    }
}
