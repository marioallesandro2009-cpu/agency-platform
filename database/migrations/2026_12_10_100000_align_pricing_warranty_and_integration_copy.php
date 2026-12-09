<?php

use App\Models\Faq;
use App\Models\PricingPackage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const WARRANTY_QUESTION = "Apakah ada garansi setelah website selesai?";

    /**
     * Owner decisions: the Seed value is one figure (Rp650rb for domain,
     * hosting and email, since the email comes free with the hosting); the
     * 30-day bug warranty is for the website packages, while Sistem Informasi
     * keeps the 1/2/3 months written on its own tiers; the warranty of a custom
     * software project depends on its scale and is agreed up front; and
     * integration feasibility is verified per project. Each field is replaced
     * only while it still holds the old default, so admin edits stay.
     */
    public function up(): void
    {
        $seed = PricingPackage::where("category", "landing_page")->where("tier", "seed")->first();
        if ($seed) {
            $features = $seed->features ?? [];
            $changed = false;
            foreach ($features as $i => $feature) {
                if (is_array($feature)
                    && ($feature["label"] ?? null) === "Domain + Hosting 1 Tahun"
                    && ($feature["note"] ?? null) === "senilai Rp500rb, gratis tahun pertama") {
                    $features[$i]["note"] = "gratis tahun pertama";
                    $changed = true;
                }
            }
            if ($changed) {
                $seed->update(["features" => $features]);
            }

            // Renewal stays Rp400.000/year; Rp650rb is the first-year value. Said once, side by side.
            if ($seed->value_note === "Termasuk domain, hosting, dan email bisnis senilai Rp650rb") {
                $seed->update(["value_note" => "Termasuk domain, hosting, dan email bisnis tahun pertama senilai Rp650rb. Perpanjangan mulai tahun kedua Rp400.000/tahun"]);
            }
        }

        // The free consultation is 30 minutes everywhere.
        Faq::where("question", "Bagaimana cara memulai konsultasi?")
            ->where("answer", "Hubungi kami lewat WhatsApp lalu ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban.")
            ->update(["answer" => "Hubungi kami lewat WhatsApp lalu ceritakan proses kerja Anda sekitar 30 menit. Konsultasi awal gratis dan tanpa kewajiban."]);

        Faq::where("question", "Bagaimana kalau ada bug setelah sistem dipakai?")
            ->where("answer", "Laporkan ke kami lewat WhatsApp. Bug pada sistem yang kami bangun akan kami perbaiki. Hal-hal seperti batas waktu penanganan dibahas saat konsultasi, bukan dijanjikan di sini.")
            ->update(["answer" => "Laporkan ke kami lewat WhatsApp. Bug pada sistem yang kami bangun akan kami perbaiki. Masa garansi bug software custom bergantung pada skala proyek dan disepakati sejak awal, sedangkan paket yang sudah punya ketentuan mengikuti paketnya."]);

        Faq::where("question", "Bisakah sistem baru disambungkan dengan sistem atau aplikasi yang sudah kami pakai?")
            ->where("answer", "Bisa, termasuk menyambungkan sistem antar-aplikasi dan memindahkan data dari sistem lama. Berhasil atau tidaknya bergantung pada aplikasi yang sudah Anda pakai: apakah menyediakan API atau impor data. Hal ini kami periksa lebih dulu saat konsultasi, sebelum Anda memutuskan.")
            ->update(["answer" => "Tergantung sistem yang Anda pakai. Kelayakan sambungan antar-aplikasi dan pemindahan data dari sistem lama diverifikasi per proyek, sebelum Anda memutuskan."]);

        // The Harga page lists website packages only; software custom is priced after the consultation.
        Faq::where("question", "Berapa biaya software custom dan apa saja yang termasuk?")
            ->where("answer", "Biayanya bergantung pada ruang lingkup, jadi dibahas setelah konsultasi. Biaya server dan layanan langganan pihak lain, misalnya layanan AI atau WhatsApp, disebut di awal. Harga awal paket tersedia di halaman Harga.")
            ->update(["answer" => "Biayanya bergantung pada ruang lingkup, jadi dibahas setelah konsultasi. Biaya server dan layanan langganan pihak lain, misalnya layanan AI atau WhatsApp, disebut di awal. Halaman Harga hanya memuat paket website."]);

        if (! Faq::where("question", self::WARRANTY_QUESTION)->exists()) {
            Faq::create([
                "question" => self::WARRANTY_QUESTION,
                "answer" => "Ada. Paket Landing Page dan Company Profile mendapat garansi bug 30 hari setelah serah terima. Paket Sistem Informasi memakai masa garansi yang tertulis pada paketnya, dan software custom mengikuti skala proyeknya. Rincian paket website ada di halaman Harga, sedangkan untuk software custom dibahas saat konsultasi.",
                "category" => "pricing",
                "order" => (int) Faq::max("order") + 1,
                "is_published" => true,
            ]);
        }
    }

    /** Content only; earlier wording can be restored in the admin. */
    public function down(): void
    {
        Faq::where("question", self::WARRANTY_QUESTION)->delete();
    }
};
