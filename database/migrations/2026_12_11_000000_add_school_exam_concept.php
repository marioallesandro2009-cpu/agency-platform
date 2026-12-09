<?php

use App\Models\SoftwareExample;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUG = "ujian-sekolah-kamera";

    /**
     * Concept #7: school exam app with the camera on. Like the other six it is
     * published at example level; the whole /contoh-sistem section stays hidden
     * until the owner turns on the page's visibility switch in the admin panel.
     */
    public function up(): void
    {
        if (SoftwareExample::where("slug", self::SLUG)->exists()) {
            return;
        }

        $pairs = fn (array $rows, string $first, string $second) => array_map(
            fn (array $row) => [$first => $row[0], $second => $row[1]],
            $rows
        );

        SoftwareExample::create([
            "title" => "Aplikasi Ujian Online Sekolah dengan Kamera",
            "slug" => self::SLUG,
            "category" => "Pendidikan",
            "keyword" => "aplikasi ujian online sekolah",
            "seo_title" => "Aplikasi Ujian Online Sekolah dengan Kamera",
            "seo_description" => "Contoh konsep aplikasi ujian online sekolah dari ExodineWeb: soal acak, timer, kamera aktif, dan catatan kejadian untuk ditinjau guru.",
            "card_summary" => "Siswa ujian di browser dengan kamera aktif. Guru meninjau catatan kejadian, bukan menebak-nebak.",
            "mockup" => "exam",
            "about" => "Ini aplikasi web untuk ujian di sekolah, dikerjakan lewat browser. Selama ujian, kamera siswa menyala dan sistem mencatat kejadian seperti pindah tab. Sistem hanya mencatat. Yang memutuskan tetap guru.",
            "problem" => "Ujian di lab komputer butuh banyak pengawas, dan ujian dari rumah hampir tidak bisa diawasi. Guru juga repot memeriksa dan merekap nilai satu per satu.",
            "steps" => $pairs([
                ["Susun ujian", "Guru memasukkan soal, durasi, dan jadwal. Urutan soal bisa diacak."],
                ["Siswa mengerjakan", "Siswa menyalakan kamera, lalu menjawab. Jawaban tersimpan otomatis."],
                ["Guru meninjau", "Guru melihat nilai dan catatan kejadian, lalu memutuskan siapa yang perlu ditanya."],
            ], "title", "text"),
            "features" => $pairs([
                ["Bank soal dan acak urutan", "Soal dikelompokkan per mata pelajaran. Urutan soal dan pilihan jawaban bisa diacak per siswa. Pilihan ganda dinilai otomatis, uraian diperiksa guru."],
                ["Kamera aktif selama ujian", "Siswa menyalakan kamera sebelum mulai, dan pratinjaunya tampil di layar. Sistem mengambil foto berkala, selang waktunya diatur sekolah. Kamera yang mati di tengah ujian ikut tercatat."],
                ["Catatan kejadian", "Pindah tab, keluar dari layar penuh, atau kamera terputus dicatat beserta jamnya. Catatan itu bukan vonis. Guru yang menilai."],
                ["Ruang pantau guru", "Guru melihat siapa yang belum mulai, sedang mengerjakan, atau selesai. Siswa yang kena masalah teknis bisa dibantu tanpa mengganggu yang lain."],
                ["Nilai dan rekap", "Nilai pilihan ganda keluar otomatis. Guru menambah nilai uraian, lalu mengunduh rekap kelas."],
            ], "title", "text"),
            "suitable_for" => "Sekolah yang ingin ujian berbasis komputer, atau punya banyak kelas yang diuji bersamaan.",
            "faqs" => $pairs([
                ["Apakah sistem bisa mendeteksi contekan?", "Tidak. Sistem mencatat kejadian dan menyimpan foto berkala. Guru yang menilai. Kamera juga tidak menangkap semua hal."],
                ["Bagaimana dengan foto siswa?", "Foto siswa adalah data pribadi, dan banyak siswa masih anak-anak. Sekolah perlu meminta izin orang tua atau wali dan menentukan berapa lama foto disimpan. Penghapusan otomatis setelah batas itu bisa dirancang. Foto juga memakan ruang simpan, jadi biaya server naik bila ujiannya banyak."],
                ["Perangkat apa yang dibutuhkan?", "Perangkat siswa perlu kamera dan koneksi internet yang stabil. Jaringan sekolah dan jumlah siswa yang ujian bersamaan diuji dulu sebelum dipakai."],
            ], "question", "answer"),
            "order" => (int) SoftwareExample::max("order") + 1,
            "is_published" => true,
        ]);
    }

    public function down(): void
    {
        SoftwareExample::where("slug", self::SLUG)->delete();
    }
};
