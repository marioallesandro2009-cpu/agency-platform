<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Shorter FAQ answers. An answer is replaced only while it still holds the
     * original seeded text, so admin edits stay.
     */
    public function up(): void
    {
        $map = [
            "Apa saja yang perlu disiapkan sebelum website mulai dikerjakan?" => ["Idealnya siapkan logo (kalau sudah ada), konten teks (deskripsi usaha, daftar produk/layanan), foto-foto produk atau usaha, dan referensi desain kalau ada gambaran tertentu. Belum siap semua juga tidak masalah — kami bisa bantu susun kontennya bersama Anda saat konsultasi.", "Logo (kalau ada), teks tentang usaha, foto produk atau usaha, dan referensi desain. Belum lengkap juga tidak masalah, kami bantu susun kontennya saat konsultasi."],
            "Apakah revisi desain website dibatasi?" => ["Setiap paket sudah mencakup jumlah revisi standar (lihat tabel fitur di halaman Harga) — tapi kami fleksibel selama masukan masih dalam scope kebutuhan awal, bukan sistem kaku \"revisi habis, bayar lagi\". Perubahan besar di luar scope awal (mis. ganti struktur/fitur total) akan kami diskusikan terpisah.", "Tiap paket punya jumlah revisi standar (lihat tabel di halaman Harga). Selama masukan masih dalam scope awal, kami fleksibel. Perubahan besar di luar scope dibahas terpisah."],
            "Apakah harga paket website berlaku sekali bayar atau ada biaya tahun berikutnya?" => ["Harga paket adalah biaya sekali bayar untuk pengerjaan website plus domain & hosting tahun pertama. Mulai tahun kedua hanya ada biaya renewal domain & hosting tahunan (rinciannya ada di halaman Harga) — tidak ada biaya development ulang selama Anda tidak minta penambahan fitur baru.", "Sekali bayar untuk pengerjaan plus domain dan hosting tahun pertama. Mulai tahun kedua hanya biaya renewal domain dan hosting (lihat halaman Harga)."],
            "Apakah harga paket website sudah termasuk domain dan hosting?" => ["Ya. Domain & hosting tahun pertama sudah termasuk dalam harga paket, dan kami yang mengurus penuh proses setup serta pengelolaan teknisnya — Anda tidak perlu membuat akun atau login ke panel hosting sendiri. Domain tetap terdaftar atas nama Anda (data WHOIS Anda), kami hanya mengelola sisi teknisnya.", "Ya, untuk tahun pertama. Domain tetap terdaftar atas nama Anda."],
            "Bagaimana order dan pembayaran website? Apakah perlu DP?" => ["Setelah paket dan kebutuhan disepakati saat konsultasi, order dikonfirmasi dengan DP 50% untuk memulai pengerjaan. Sisa 50% dilunasi setelah website selesai dan siap sebelum go-live. Pembayaran via transfer ke rekening resmi kami.", "Ya. Setelah kebutuhan disepakati saat konsultasi, order dikonfirmasi dengan DP 50%. Sisanya dilunasi setelah website selesai dan siap tayang."],
        ];

        foreach ($map as $question => [$old, $new]) {
            Faq::where("question", $question)->where("answer", $old)->update(["answer" => $new]);
        }
    }

    public function down(): void
    {
        // Content-only change; nothing to roll back.
    }
};
