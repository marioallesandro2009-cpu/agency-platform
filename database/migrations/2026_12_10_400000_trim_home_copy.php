<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Shorter home copy (reasons and process steps). A line is replaced only
     * while it still holds the old default, so admin edits stay.
     */
    private const WHY = [
        "Kami mulai dari cara kerja tim Anda, lalu merancang sistem yang mengikutinya, bukan sebaliknya." => "Sistem mengikuti cara kerja tim Anda, bukan sebaliknya.",
        "Kami mendampingi setelah sistem dipakai tim Anda, bukan cuma serah terima." => "Kami mendampingi setelah sistem dipakai.",
        "Anda berdiskusi langsung dengan orang yang mengerjakan proyeknya, tanpa perantara sales." => "Berdiskusi langsung dengan yang mengerjakan, tanpa perantara.",
    ];

    private const STEPS = [
        "Anda menceritakan proses kerja dan masalah yang ingin dirapikan." => "Ceritakan proses dan masalah Anda.",
        "Kami memetakan alur kerja, data, dan tahap pengerjaan, lalu menyepakati ruang lingkupnya." => "Kami petakan alur kerja, data, dan ruang lingkup.",
        "Sistem dibangun bertahap, dan tiap tahap bisa Anda periksa dan beri masukan." => "Dibangun bertahap, tiap tahap bisa Anda periksa.",
        "Sistem dipakai tim Anda, lalu kami mendampingi setelah serah terima." => "Dipakai tim Anda, kami dampingi setelah serah terima.",
    ];

    public function up(): void
    {
        $this->replace("why_us", "items", self::WHY);
        $this->replace("process", "steps", self::STEPS);
    }

    public function down(): void
    {
        // Content-only change; nothing to roll back.
    }

    private function replace(string $type, string $key, array $map): void
    {
        $section = PageSection::where("page", "home")->where("section_type", $type)->first();
        if (! $section) {
            return;
        }

        $content = $section->content ?? [];
        $changed = false;
        foreach ($content[$key] ?? [] as $i => $row) {
            $old = $row["description"] ?? null;
            if ($old !== null && isset($map[$old])) {
                $content[$key][$i]["description"] = $map[$old];
                $changed = true;
            }
        }

        if ($changed) {
            $section->update(["content" => $content]);
        }
    }
};
