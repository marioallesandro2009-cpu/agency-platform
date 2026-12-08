<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const QUESTION = "Bagaimana pembayaran software custom? Apakah perlu DP?";

    /**
     * The owner confirmed that software follows the same 50% down payment as
     * websites. Placed right after the AI question so the first six FAQs on
     * the home page stay as they were.
     */
    public function up(): void
    {
        if (Faq::where("question", self::QUESTION)->exists()) {
            return;
        }

        $position = 7;
        Faq::where("order", ">=", $position)->increment("order");

        Faq::create([
            "question" => self::QUESTION,
            "answer" => "Setelah ruang lingkup dan biaya disepakati saat konsultasi, order dikonfirmasi dengan DP 50% untuk memulai pengerjaan. Sisa 50% dilunasi setelah sistem selesai dan siap dipakai. Pembayaran via transfer ke rekening resmi kami.",
            "category" => "pricing",
            "order" => $position,
            "is_published" => true,
        ]);
    }

    public function down(): void
    {
        Faq::where("question", self::QUESTION)->delete();
    }
};
