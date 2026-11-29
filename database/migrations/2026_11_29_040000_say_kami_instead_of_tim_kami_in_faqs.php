<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** The owner works alone; copy should say "kami", not "tim kami". */
    public function up(): void
    {
        Faq::where("answer", "like", "%tim kami bisa bantu%")->get()->each(
            fn (Faq $faq) => $faq->update(["answer" => str_replace("tim kami bisa bantu", "kami bisa bantu", $faq->answer)])
        );
    }

    public function down(): void
    {
        // Wording only; nothing to restore.
    }
};
