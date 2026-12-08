<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The home pricing section now explains software and AI costs before the
     * website price ladder. Only the old default title is replaced, so a title
     * edited in the admin stays.
     */
    public function up(): void
    {
        DB::table("page_sections")
            ->where("page", "home")
            ->where("section_type", "pricing")
            ->where("title", "Paket Harga")
            ->update(["title" => "Biaya dan Harga Awal"]);
    }

    /** Content only; the previous title can be restored in the admin. */
    public function down(): void
    {
    }
};
