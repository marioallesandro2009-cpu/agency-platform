<?php

use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /** New admin fields. The admin form only lists rows that exist, so they are created empty. */
    private const NEW_SETTINGS = [
        "founder_name" => "general",
        "legal_name" => "general",
        "github" => "social",
        "google_site_verification" => "integrations",
    ];

    public function up(): void
    {
        foreach (self::NEW_SETTINGS as $key => $group) {
            Setting::firstOrCreate(["key" => $key], ["value" => null, "group" => $group]);
        }

        // The brand is one word, "ExodineWeb"; the About text still had "Exodine Web" and no city.
        $section = PageSection::where("page", "about")->where("section_type", "about_main")->first();
        $description = $section?->content["description"] ?? null;

        if (is_string($description)) {
            $fixed = str_replace("Exodine Web", "ExodineWeb", $description);

            if (! str_contains($fixed, "Jakarta")) {
                $fixed = str_replace("untuk perusahaan di Indonesia.", "untuk perusahaan di Indonesia, berbasis di Jakarta.", $fixed);
            }

            if ($fixed !== $description) {
                $section->content = [...$section->content, "description" => $fixed];
                $section->save();
            }
        }

        Cache::forget("settings");
        Cache::forget("settings.grouped");
    }

    public function down(): void
    {
        Setting::whereIn("key", array_keys(self::NEW_SETTINGS))->whereNull("value")->delete();
        Cache::forget("settings");
        Cache::forget("settings.grouped");
    }
};
