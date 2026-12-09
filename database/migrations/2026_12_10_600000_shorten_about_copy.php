<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Shorter About copy. A string is replaced only while it still holds the
     * old default, so admin edits stay.
     */
    private const MAP = [
        "ExodineWeb adalah studio pengembangan website dan software custom untuk perusahaan di Indonesia, berbasis di Jakarta. Kami membantu tim merapikan pekerjaan yang masih bergantung pada spreadsheet, chat, dan proses manual, mulai dari website perusahaan sampai sistem operasional yang mengikuti alur kerja Anda." => "ExodineWeb adalah studio software custom dan website untuk perusahaan, berbasis di Jakarta. Kami bantu merapikan pekerjaan yang masih bergantung pada spreadsheet, chat, dan proses manual.",
        "Membangun website dan software yang mudah dipakai, tepat sasaran, dan bisa dikembangkan bertahap sesuai kebutuhan tiap perusahaan." => "Membangun website dan software yang mudah dipakai dan bisa dikembangkan bertahap.",
        "Menjadi mitra teknologi terpercaya bagi perusahaan di Indonesia yang ingin bekerja lebih rapi dan terukur." => "Jadi mitra teknologi bagi perusahaan yang ingin bekerja lebih rapi.",
        "Harga dan proses kerja yang jelas sejak awal, tanpa biaya tersembunyi." => "Harga dan proses jelas sejak awal.",
        "Setiap website dibangun dengan standar kode dan desain yang rapi." => "Kode dan desain dikerjakan rapi.",
        "Kami mendengarkan kebutuhan klien sebagai mitra, bukan sekadar vendor." => "Kami mendengarkan sebagai mitra, bukan sekadar vendor.",
        "Kami menyelesaikan proyek sesuai linimasa yang disepakati sejak awal." => "Linimasa disepakati sejak awal.",
    ];

    public function up(): void
    {
        $section = PageSection::where("page", "about")->where("section_type", "about_main")->first();
        if (! $section) {
            return;
        }

        $content = $section->content ?? [];
        $changed = false;
        foreach (["description", "mission", "vision"] as $key) {
            if (isset($content[$key], self::MAP[$content[$key]])) {
                $content[$key] = self::MAP[$content[$key]];
                $changed = true;
            }
        }
        foreach ($content["values"] ?? [] as $i => $value) {
            $old = $value["description"] ?? null;
            if ($old !== null && isset(self::MAP[$old])) {
                $content["values"][$i]["description"] = self::MAP[$old];
                $changed = true;
            }
        }

        if ($changed) {
            $section->update(["content" => $content]);
        }
    }

    public function down(): void
    {
        // Content-only change; nothing to roll back.
    }
};
