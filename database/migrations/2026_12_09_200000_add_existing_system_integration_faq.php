<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const QUESTION = "Bisakah sistem baru disambungkan dengan sistem atau aplikasi yang sudah kami pakai?";

    /**
     * The software page already lists "Integrasi API antar-sistem" and
     * "Migrasi dari sistem lama", and the concept pages say that connecting
     * to another application depends on whether it offers an API or data
     * import. The answer repeats only that. Placed after the maintenance
     * questions so the first six FAQs on the home page stay as they were.
     */
    public function up(): void
    {
        if (Faq::where("question", self::QUESTION)->exists()) {
            return;
        }

        $position = 10;
        Faq::where("order", ">=", $position)->increment("order");

        Faq::create([
            "question" => self::QUESTION,
            "answer" => "Bisa, termasuk menyambungkan sistem antar-aplikasi dan memindahkan data dari sistem lama. Berhasil atau tidaknya bergantung pada aplikasi yang sudah Anda pakai: apakah menyediakan API atau impor data. Hal ini kami periksa lebih dulu saat konsultasi, sebelum Anda memutuskan.",
            "category" => "general",
            "order" => $position,
            "is_published" => true,
        ]);
    }

    public function down(): void
    {
        Faq::where("question", self::QUESTION)->delete();
    }
};
