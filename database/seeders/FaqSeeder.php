<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ["question" => "Apa saja yang perlu disiapkan sebelum website mulai dikerjakan?", "answer" => "Logo (kalau ada), teks tentang usaha, foto produk atau usaha, dan referensi desain. Belum lengkap juga tidak masalah, kami bantu susun kontennya saat konsultasi.", "category" => "process", "order" => 1],
            ["question" => "Berapa lama waktu pengerjaan website?", "answer" => "Umumnya 1-3 minggu tergantung kompleksitas fitur dan jumlah halaman. Landing page bisa lebih cepat, sedangkan sistem custom butuh waktu lebih lama.", "category" => "process", "order" => 2],
            ["question" => "Bagaimana order dan pembayaran website? Apakah perlu DP?", "answer" => "Ya. Setelah kebutuhan disepakati saat konsultasi, order dikonfirmasi dengan DP 50%. Sisanya dilunasi setelah website selesai dan siap tayang.", "category" => "pricing", "order" => 3],
            ["question" => "Apakah revisi desain website dibatasi?", "answer" => "Tiap paket punya jumlah revisi standar (lihat tabel di halaman Harga). Selama masukan masih dalam scope awal, kami fleksibel. Perubahan besar di luar scope dibahas terpisah.", "category" => "process", "order" => 4],
            ["question" => "Apakah harga paket website berlaku sekali bayar atau ada biaya tahun berikutnya?", "answer" => "Sekali bayar untuk pengerjaan plus domain dan hosting tahun pertama. Mulai tahun kedua hanya biaya renewal domain dan hosting (lihat halaman Harga).", "category" => "pricing", "order" => 5],
            ["question" => "Apakah harga paket website sudah termasuk domain dan hosting?", "answer" => "Ya, untuk tahun pertama. Domain tetap terdaftar atas nama Anda.", "category" => "pricing", "order" => 6],
            ["question" => "Apakah website yang dibuat sudah SEO friendly?", "answer" => "Ya, kami menerapkan dasar-dasar SEO seperti struktur heading yang benar, meta tag, dan kecepatan loading yang baik.", "category" => "seo", "order" => 7],
            ["question" => "Bagaimana cara memulai konsultasi?", "answer" => "Anda bisa mengisi form konsultasi atau menghubungi kami langsung lewat WhatsApp untuk mendiskusikan kebutuhan website Anda.", "category" => "general", "order" => 8],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(["question" => $faq["question"]], $faq);
        }
    }
}