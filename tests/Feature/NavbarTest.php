<?php

namespace Tests\Feature;

use App\Models\NavItem;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    use RefreshDatabase;

    /** Only the <header> element: the footer lists services again on purpose. */
    private function header(): string
    {
        $html = $this->get("/")->assertOk()->getContent();
        preg_match("#<header.*?</header>#s", $html, $match);

        return $match[0] ?? "";
    }

    public function test_a_service_with_its_own_menu_link_is_not_repeated_in_the_dropdown(): void
    {
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom", "is_published" => true, "order" => 1]);
        NavItem::firstOrCreate(["url" => "/jasa-software-custom"], ["label" => "Software Custom", "order" => 2, "is_visible" => true]);

        // One link in the desktop bar and one in the mobile panel: never a third/fourth from the dropdown.
        $this->assertSame(2, substr_count($this->header(), 'href="/jasa-software-custom"'));
    }

    public function test_services_without_a_menu_link_stay_in_the_dropdown(): void
    {
        Service::updateOrCreate(["slug" => "jasa-website-umkm"], ["name" => "Website UMKM", "is_published" => true, "order" => 2]);

        // Dropdown (desktop) + mobile list.
        $this->assertSame(2, substr_count($this->header(), 'href="/jasa-website-umkm"'));
    }

    public function test_the_solutions_menu_lists_software_and_ai_before_the_website_services(): void
    {
        Service::updateOrCreate(["slug" => "jasa-software-custom"], ["name" => "Software Custom & AI Solution", "is_published" => true, "order" => 1]);
        Service::updateOrCreate(["slug" => "jasa-website-umkm"], ["name" => "Website UMKM", "is_published" => true, "order" => 2]);

        $header = $this->header();

        $this->assertStringNotContainsString("Jasa &amp; Layanan", $header);
        $this->assertStringContainsString("Solusi", $header);
        $this->assertStringContainsString('href="/jasa-software-custom#solusi-ai"', $header);
        $this->assertSame(1, preg_match('#Software Custom.*Integrasi AI.*Website.*Website UMKM#s', $header));
        // The software service is the first link, not repeated again under the website group.
        $this->assertStringNotContainsString("Software Custom &amp; AI Solution", $header);
    }

    public function test_the_navbar_whatsapp_button_uses_the_discussion_wording(): void
    {
        \App\Models\Setting::set("whatsapp_number", "628111222333", "contact");

        $header = $this->header();

        $this->assertStringContainsString("Diskusikan Kebutuhan", $header);
        $this->assertStringNotContainsString("nanya-nanya", $header);
        $this->assertStringContainsString("https://wa.me/628111222333?text=" . rawurlencode(\App\Support\WhatsApp::OFFER), $header);
    }

    public function test_the_process_link_is_added_once_after_software_custom_and_points_at_the_home_section(): void
    {
        NavItem::query()->delete();
        NavItem::create(["label" => "Home", "url" => "/", "order" => 1, "is_visible" => true]);
        NavItem::create(["label" => "Software Custom", "url" => "/jasa-software-custom", "order" => 2, "is_visible" => true]);
        $harga = NavItem::create(["label" => "Harga", "url" => "/harga", "order" => 3, "is_visible" => true]);

        $run = fn () => (require database_path("migrations/2026_12_09_300000_add_process_menu_item.php"))->up();
        $run();
        $run();

        $this->assertSame(1, NavItem::where("url", "/#proses-kerja")->count());
        $this->assertSame(3, NavItem::where("url", "/#proses-kerja")->value("order"));
        $this->assertSame(4, $harga->fresh()->order);

        $header = $this->header();
        $this->assertStringContainsString('href="/#proses-kerja"', $header);
        $this->assertSame(1, preg_match('#Solusi.*Proses Kerja.*Harga#s', $header));
    }

    public function test_the_home_process_section_has_the_anchor_the_menu_points_to(): void
    {
        \App\Models\PageSection::updateOrCreate(["page" => "home", "section_type" => "process"], [
            "title" => "Proses Kerja Kami", "subtitle" => "Langkah", "order" => 5, "is_visible" => true,
            "content" => ["steps" => [["title" => "Diskusi", "description" => "Ceritakan kebutuhan."]]],
        ]);

        $this->get("/")->assertOk()->assertSee('id="proses-kerja"', false);
    }

    public function test_the_php_version_is_not_exposed(): void
    {
        $this->get("/")->assertOk()->assertHeaderMissing("X-Powered-By");
    }
}
