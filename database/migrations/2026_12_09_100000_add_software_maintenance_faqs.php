<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const FIRST_QUESTION = "Apakah ada perawatan setelah sistem selesai dipakai?";

    /**
     * The owner confirmed that maintenance and bug fixes are offered after a
     * system is delivered. Nothing is promised about duration, response time
     * or price: the scope is discussed during the consultation. Placed after
     * the payment question so the first six FAQs on the home page stay as they were.
     */
    public function up(): void
    {
        if (Faq::where("question", self::FIRST_QUESTION)->exists()) {
            return;
        }

        $new = $this->questions();
        $position = 8;
        Faq::where("order", ">=", $position)->increment("order", count($new));

        foreach ($new as $index => $faq) {
            Faq::create($faq + ["order" => $position + $index, "is_published" => true]);
        }
    }

    public function down(): void
    {
        Faq::whereIn("question", array_column($this->questions(), "question"))->delete();
    }

    private function questions(): array
    {
        return [
            [
                "question" => self::FIRST_QUESTION,
                "category" => "general",
                "answer" => "Ada. Setelah sistem berjalan, kami menyediakan perawatan agar sistem tetap bisa dipakai tim Anda. Cakupan perawatannya kita bahas saat konsultasi, supaya jelas sejak awal apa yang termasuk.",
            ],
            [
                "question" => "Bagaimana kalau ada bug setelah sistem dipakai?",
                "category" => "process",
                "answer" => "Laporkan ke kami lewat WhatsApp. Bug pada sistem yang kami bangun akan kami perbaiki. Hal-hal seperti batas waktu penanganan dibahas saat konsultasi, bukan dijanjikan di sini.",
            ],
        ];
    }
};
