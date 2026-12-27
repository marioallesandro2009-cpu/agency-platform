<?php

use App\Models\SoftwareExample;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUG = "pelacakan-kiriman";

    /**
     * Concept #8: shipment tracking with a customer status page. Like the other
     * seven it is published at example level; the whole /contoh-sistem section
     * stays hidden until the owner turns on the page's visibility switch.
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
            "title" => "Aplikasi Pelacakan Kiriman untuk Pelanggan",
            "slug" => self::SLUG,
            "category" => "Logistik dan Pengiriman",
            "keyword" => "aplikasi pelacakan kiriman",
            "seo_title" => "Aplikasi Pelacakan Kiriman untuk Pelanggan",
            "seo_description" => "Contoh konsep aplikasi pelacakan kiriman dari ExodineWeb: status tiap kiriman, halaman status untuk pelanggan, dan dokumen dalam satu tempat.",
            "card_summary" => "Staf memperbarui status kiriman. Pelanggan melihatnya sendiri lewat tautan, tanpa bertanya ke admin.",
            "mockup" => "track",
            "about" => "Ini aplikasi web untuk mencatat dan melacak kiriman. Staf memperbarui status dan melampirkan dokumen. Pelanggan membuka tautan untuk melihat posisi kirimannya sendiri.",
            "problem" => "Pelanggan terus menanyakan posisi kiriman lewat chat dan telepon, dan staf harus mencari jawabannya satu per satu. Status, dokumen, dan foto terima tersebar di banyak tempat.",
            "steps" => $pairs([
                ["Catat kiriman", "Staf memasukkan kiriman, tujuan, dan perkiraan tiba. Tiap kiriman mendapat nomor dan tautan status."],
                ["Perbarui status", "Staf mengubah status dan lokasi terakhir, lalu melampirkan surat jalan atau foto terima."],
                ["Pelanggan memantau", "Pelanggan membuka tautan dan melihat status terbaru. Pertanyaan yang tersisa baru sampai ke admin."],
            ], "title", "text"),
            "features" => $pairs([
                ["Daftar kiriman dan statusnya", "Semua kiriman tampil dalam satu daftar dengan status dan perkiraan tiba. Kiriman yang terlambat diberi tanda."],
                ["Halaman status untuk pelanggan", "Pelanggan membuka tautan tanpa perlu masuk. Yang tampil hanya status kirimannya sendiri."],
                ["Dokumen per kiriman", "Surat jalan, invoice, dan foto terima disimpan di kiriman yang sama, jadi mudah dicari kembali."],
                ["Pemberitahuan ke pelanggan", "Saat status berubah, staf bisa memilih untuk memberi tahu pelanggan. Pengiriman lewat WhatsApp bergantung pada layanan pihak ketiga dan biayanya terpisah."],
                ["Ringkasan harian", "Jumlah kiriman di jalan, yang tiba hari ini, dan yang terlambat terlihat di satu layar."],
            ], "title", "text"),
            "suitable_for" => "Usaha pengiriman, distributor, atau bisnis yang mengirim barang ke banyak pelanggan dan sering ditanya soal posisi kiriman.",
            "faqs" => $pairs([
                ["Apakah posisi kiriman bisa dilacak otomatis lewat GPS?", "Tidak otomatis. Di contoh ini staf memperbarui status dan lokasi terakhir. Pelacakan GPS bisa dirancang, tetapi butuh perangkat atau layanan pihak ketiga dan biayanya terpisah."],
                ["Apakah data pelanggan aman?", "Tiap tautan status hanya menampilkan satu kiriman. Staf masuk dengan akun dan hak akses sesuai peran. Detail pengamanan disepakati saat perancangan."],
                ["Bisa dihubungkan dengan sistem yang sudah ada?", "Bisa dibicarakan. Kemungkinannya bergantung pada sistem yang dipakai sekarang dan apakah datanya bisa diakses, jadi perlu dilihat dulu sebelum dijanjikan."],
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
