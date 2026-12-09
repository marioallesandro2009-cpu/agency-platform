<?php

use App\Models\NavItem;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const URL = "/#proses-kerja";

    /**
     * "Proses Kerja" becomes a menu link to the process section of the home
     * page, placed right after Software Custom. Added once, so a menu the
     * admin has already rearranged or edited is left alone on later runs.
     */
    public function up(): void
    {
        if (NavItem::where("url", self::URL)->exists()) {
            return;
        }

        $software = NavItem::where("url", "/jasa-software-custom")->first();
        $position = $software ? $software->order + 1 : (int) NavItem::max("order") + 1;

        NavItem::where("order", ">=", $position)->increment("order");

        NavItem::create([
            "label" => "Proses Kerja",
            "url" => self::URL,
            "order" => $position,
            "is_visible" => true,
        ]);
    }

    public function down(): void
    {
        NavItem::where("url", self::URL)->delete();
    }
};
