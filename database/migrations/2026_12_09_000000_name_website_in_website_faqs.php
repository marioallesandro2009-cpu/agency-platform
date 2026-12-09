<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Software and AI questions now lead the FAQ, so four website questions that
     * did not say "website" (payment, revisions, yearly cost, domain and hosting)
     * read as if they covered everything. Only the question text changes, and
     * only while it still matches the old default, so admin edits stay.
     */
    private const RENAMES = [
        "Bagaimana cara order dan pembayarannya? Apakah perlu DP?" => "Bagaimana order dan pembayaran website? Apakah perlu DP?",
        "Apakah revisi desain dibatasi?" => "Apakah revisi desain website dibatasi?",
        "Apakah harga berlaku sekali bayar atau ada biaya tahun berikutnya?" => "Apakah harga paket website berlaku sekali bayar atau ada biaya tahun berikutnya?",
        "Apakah harga sudah termasuk domain dan hosting?" => "Apakah harga paket website sudah termasuk domain dan hosting?",
    ];

    public function up(): void
    {
        foreach (self::RENAMES as $old => $new) {
            if (Faq::where("question", $new)->exists()) {
                continue;
            }

            Faq::where("question", $old)->update(["question" => $new]);
        }
    }

    public function down(): void
    {
        foreach (self::RENAMES as $old => $new) {
            Faq::where("question", $new)->update(["question" => $old]);
        }
    }
};
