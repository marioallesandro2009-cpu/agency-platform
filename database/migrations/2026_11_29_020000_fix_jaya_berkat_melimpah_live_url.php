<?php

use App\Models\PortfolioProject;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const OLD_URL = "https://jbmelimpah.com";

    private const NEW_URL = "https://jayaberkatmelimpah.com";

    /**
     * The portfolio linked to a domain that does not exist. Only the old value
     * is replaced, so an address edited in the admin panel is left alone.
     */
    public function up(): void
    {
        PortfolioProject::where("slug", "jaya-berkat-melimpah")
            ->where("live_url", self::OLD_URL)
            ->update(["live_url" => self::NEW_URL]);
    }

    public function down(): void
    {
        PortfolioProject::where("slug", "jaya-berkat-melimpah")
            ->where("live_url", self::NEW_URL)
            ->update(["live_url" => self::OLD_URL]);
    }
};
