<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const FIRST_QUESTION = "Software custom cocok untuk bisnis seperti apa?";

    private const OLD_START_ANSWER = "Anda bisa mengisi form konsultasi atau menghubungi kami langsung lewat WhatsApp untuk mendiskusikan kebutuhan website Anda.";

    /**
     * The FAQ only covered websites. Software and AI questions go first; the
     * website questions stay below them. The answers say nothing that is not
     * already stated elsewhere on the site (stages, ownership, costs named up
     * front, examples are concepts, AI output is checked by people).
     */
    public function up(): void
    {
        $this->fixStaleStartAnswer();

        if (Faq::where("question", self::FIRST_QUESTION)->exists()) {
            return;
        }

        $new = $this->questions();
        Faq::query()->increment("order", count($new));

        foreach ($new as $index => $faq) {
            Faq::create($faq + ["order" => $index + 1, "is_published" => true]);
        }
    }

    public function down(): void
    {
        Faq::whereIn("question", array_column($this->questions(), "question"))->delete();
    }

    /** The consultation form was removed; every enquiry now goes through WhatsApp. */
    private function fixStaleStartAnswer(): void
    {
        Faq::where("question", "Bagaimana cara memulai konsultasi?")
            ->where("answer", self::OLD_START_ANSWER)
            ->update(["answer" => "Hubungi kami lewat WhatsApp lalu ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban."]);
    }

    private function questions(): array
    {
        return [
            [
                "question" => self::FIRST_QUESTION,
                "category" => "general",
                "answer" => "Cocok untuk bisnis yang alur kerjanya tidak terlayani software siap pakai, atau yang datanya tersebar di spreadsheet, chat, dan beberapa aplikasi. Kalau software siap pakai sudah cukup, kami akan menyampaikannya saat konsultasi.",
            ],
            [
                "question" => "Apa yang perlu disiapkan sebelum konsultasi software?",
                "category" => "process",
                "answer" => "Cukup gambaran pekerjaan yang ingin dirapikan, alat yang dipakai sekarang (misalnya spreadsheet atau aplikasi chat), dan contoh laporan atau dokumen yang dipakai tim. Belum rapi juga tidak masalah, kami bantu memetakannya saat konsultasi.",
            ],
            [
                "question" => "Bagaimana software dikerjakan?",
                "category" => "process",
                "answer" => "Dikerjakan bertahap. Setelah ruang lingkup disepakati, tiap tahap bisa Anda periksa dan beri masukan sebelum lanjut ke tahap berikutnya.",
            ],
            [
                "question" => "Siapa pemilik kode, data, dan akses sistemnya?",
                "category" => "general",
                "answer" => "Kepemilikan kode, data, dan akses ditulis di kontrak sejak awal, jadi Anda tahu apa yang menjadi milik perusahaan Anda.",
            ],
            [
                "question" => "Berapa biaya software custom dan apa saja yang termasuk?",
                "category" => "pricing",
                "answer" => "Biayanya bergantung pada ruang lingkup, jadi dibahas setelah konsultasi. Biaya server dan layanan langganan pihak lain, misalnya layanan AI atau WhatsApp, disebut di awal. Harga awal paket tersedia di halaman Harga.",
            ],
            [
                "question" => "Apakah AI bisa menggantikan staf?",
                "category" => "general",
                "answer" => "AI membantu pekerjaan berulang seperti menjawab pertanyaan umum dan membaca dokumen. Hasilnya tetap perlu diperiksa orang, dan kami mengatur kapan sebuah pertanyaan diteruskan ke staf.",
            ],
            [
                "question" => "Apakah contoh sistem di situs ini proyek klien?",
                "category" => "general",
                "answer" => "Bukan. Contoh sistem adalah konsep dengan data ilustrasi untuk menggambarkan apa yang bisa dibangun. Proyek klien yang sebenarnya ada di halaman Portofolio.",
            ],
        ];
    }
};
