<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\PricingPackage;
use App\Models\Service;
use Database\Seeders\PricingPackageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingWarrantyCopyTest extends TestCase
{
    use RefreshDatabase;

    private const BUG_OLD = "Laporkan ke kami lewat WhatsApp. Bug pada sistem yang kami bangun akan kami perbaiki. Hal-hal seperti batas waktu penanganan dibahas saat konsultasi, bukan dijanjikan di sini.";
    private const LINK_OLD = "Bisa, termasuk menyambungkan sistem antar-aplikasi dan memindahkan data dari sistem lama. Berhasil atau tidaknya bergantung pada aplikasi yang sudah Anda pakai: apakah menyediakan API atau impor data. Hal ini kami periksa lebih dulu saat konsultasi, sebelum Anda memutuskan.";

    private function migrate(): void
    {
        (require base_path("database/migrations/2026_12_10_100000_align_pricing_warranty_and_integration_copy.php"))->up();
    }

    private function seedOldState(): void
    {
        $this->seed(PricingPackageSeeder::class);
        PricingPackage::where("category", "landing_page")->where("tier", "seed")->update([
            "features" => [["label" => "Domain + Hosting 1 Tahun", "note" => "senilai Rp500rb, gratis tahun pertama"]],
            "value_note" => "Termasuk domain, hosting, dan email bisnis senilai Rp650rb",
        ]);
        Faq::create(["question" => "Berapa biaya software custom dan apa saja yang termasuk?", "answer" => "Biayanya bergantung pada ruang lingkup, jadi dibahas setelah konsultasi. Biaya server dan layanan langganan pihak lain, misalnya layanan AI atau WhatsApp, disebut di awal. Harga awal paket tersedia di halaman Harga.", "category" => "pricing", "order" => 4, "is_published" => true]);
        Faq::create(["question" => "Bagaimana cara memulai konsultasi?", "answer" => "Hubungi kami lewat WhatsApp lalu ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban.", "category" => "general", "order" => 3, "is_published" => true]);
        Faq::create(["question" => "Bagaimana kalau ada bug setelah sistem dipakai?", "answer" => self::BUG_OLD, "category" => "process", "order" => 1, "is_published" => true]);
        Faq::create(["question" => "Bisakah sistem baru disambungkan dengan sistem atau aplikasi yang sudah kami pakai?", "answer" => self::LINK_OLD, "category" => "general", "order" => 2, "is_published" => true]);
    }

    public function test_seed_shows_one_value_figure_not_two(): void
    {
        $this->seedOldState();
        $this->migrate();

        $seed = PricingPackage::where("category", "landing_page")->where("tier", "seed")->first();

        $this->assertSame("gratis tahun pertama", $seed->features[0]["note"]);
        $this->assertStringContainsString("Rp650rb", $seed->value_note);
        $this->assertStringContainsString("Rp400.000/tahun", $seed->value_note);
        $this->assertStringNotContainsString("Rp500rb", json_encode($seed->features));
    }

    public function test_faqs_state_the_warranty_and_that_integration_is_verified_per_project(): void
    {
        $this->seedOldState();
        $this->migrate();

        $this->assertStringContainsString("skala proyek", Faq::where("question", "Bagaimana kalau ada bug setelah sistem dipakai?")->value("answer"));
        $this->assertStringContainsString("diverifikasi per proyek", Faq::where("question", "like", "Bisakah sistem baru disambungkan%")->value("answer"));
        $this->assertStringContainsString("hanya memuat paket website", Faq::where("question", "like", "Berapa biaya software custom%")->value("answer"));
        $this->assertStringContainsString("software custom dibahas saat konsultasi", Faq::where("question", "Apakah ada garansi setelah website selesai?")->value("answer"));
        $this->assertStringContainsString("sekitar 30 menit", Faq::where("question", "Bagaimana cara memulai konsultasi?")->value("answer"));
        $this->assertStringContainsString("garansi bug 30 hari", Faq::where("question", "Apakah ada garansi setelah website selesai?")->value("answer"));
    }

    public function test_the_migration_runs_twice_and_keeps_admin_edits(): void
    {
        $this->seedOldState();
        Faq::where("question", "like", "Bisakah sistem baru disambungkan%")->update(["answer" => "Jawaban admin."]);

        $this->migrate();
        $this->migrate();

        $this->assertSame("Jawaban admin.", Faq::where("question", "like", "Bisakah sistem baru disambungkan%")->value("answer"));
        $this->assertSame(1, Faq::where("question", "Apakah ada garansi setelah website selesai?")->count());
    }

    public function test_pages_state_the_confirmed_terms_consistently(): void
    {
        $this->seed(PricingPackageSeeder::class);
        // Production features are {label, note} rows (an earlier migration converts the seeder's strings).
        foreach (PricingPackage::all() as $package) {
            $package->update(["features" => collect($package->features)->map(fn ($f) => is_array($f) ? $f : ["label" => $f, "note" => null])->all()]);
        }
        Service::create(["name" => "Software Custom", "slug" => "jasa-software-custom", "is_published" => true, "order" => 1]);

        $this->get("/harga")->assertOk()->assertSee("Setelah serah terima (Landing Page dan Company Profile)");

        $this->seed(\Database\Seeders\PageSectionSeeder::class);
        $this->get("/")->assertOk()->assertSee("Semua proyek: DP 50% untuk memulai pengerjaan.")->assertDontSee("sekitar 20 menit");

        $this->get("/jasa-website")->assertOk()
            ->assertSee("Garansi bug 30 hari setelah serah terima (Landing Page dan Company Profile)")
            ->assertSee("Domain dan hosting tahun pertama sudah termasuk")
            ->assertSee("DP 50%, sisanya setelah website siap tayang");

        $this->get("/jasa-software-custom")->assertOk()
            ->assertSee("Pembayaran: DP 50% untuk memulai pengerjaan. Sisanya dilunasi setelah sistem selesai dan siap dipakai.");

        $this->get("/solusi-ai")->assertOk()
            ->assertSee("Kelayakannya diverifikasi per proyek sebelum pengerjaan.")
            ->assertSee("Pembayaran: DP 50% untuk memulai pengerjaan, sisanya dilunasi setelah selesai dan siap dipakai.")
            ->assertSee("Belum tentu. Kelayakan sambungan")
            ->assertDontSee("selama sistem itu menyediakan API");
    }
}
