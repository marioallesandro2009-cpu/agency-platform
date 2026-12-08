<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                "page" => "home",
                "section_type" => "hero",
                "title" => "Pekerjaan Masih Manual, Data Tersebar di Mana-Mana?",
                "subtitle" => "Sistem untuk pesanan, stok, dan laporan. Asisten AI untuk pertanyaan pelanggan dan dokumen. Semuanya dibuat mengikuti cara kerja tim Anda.",
                "content" => [
                    "eyebrow" => "Software Custom & AI Solution untuk Bisnis",
                    "cta_primary_text" => "Diskusikan Kebutuhan Sistem Anda",
                    "cta_primary_url" => "/konsultasi",
                    "cta_secondary_text" => "Lihat Contoh Sistem",
                    "cta_secondary_url" => "/contoh-sistem",
                ],
                "is_visible" => true,
                "order" => 1,
            ],
            [
                "page" => "home",
                "section_type" => "about",
                "title" => "Kenalan Lebih Dekat dengan Kami",
                "subtitle" => null,
                "content" => [
                    "description" => "Kami membangun website dan software custom untuk perusahaan di Indonesia. Setiap proyek dimulai dari memahami cara kerja tim Anda, supaya hasilnya benar-benar dipakai dan mendukung tujuan bisnis.",
                    "button_text" => "Lihat Selengkapnya",
                    "button_url" => "/tentang-kami",
                ],
                "is_visible" => true,
                "order" => 2,
            ],
            [
                "page" => "home",
                "section_type" => "services",
                "title" => "Software, AI, dan Website untuk Setiap Kebutuhan",
                "subtitle" => "Layanan Kami",
                "content" => null,
                "is_visible" => true,
                "order" => 3,
            ],
            [
                "page" => "home",
                "section_type" => "portfolio",
                "title" => "Hasil Karya Kami",
                "subtitle" => "Portfolio",
                "content" => null,
                "is_visible" => true,
                "order" => 4,
            ],
            [
                "page" => "home",
                "section_type" => "why_us",
                "title" => "Kenapa Memilih Kami",
                "subtitle" => "Keunggulan",
                "content" => [
                                        "items" => [
                        ["title" => "Dirancang dari Proses Anda", "description" => "Kami mulai dari cara kerja tim Anda, lalu merancang sistem yang mengikutinya, bukan sebaliknya."],
                        ["title" => "Dikerjakan Bertahap", "description" => "Tiap tahap bisa Anda periksa sebelum lanjut, jadi arah pekerjaan tidak melenceng jauh."],
                        ["title" => "Kepemilikan Jelas", "description" => "Kepemilikan kode, data, dan akses ditulis di kontrak."],
                        ["title" => "Biaya Disebut di Awal", "description" => "Biaya pengerjaan, server, dan layanan langganan dijelaskan sebelum proyek berjalan, tanpa biaya tersembunyi."],
                        ["title" => "Didampingi Setelah Dipakai", "description" => "Kami mendampingi setelah sistem dipakai tim Anda, bukan cuma serah terima."],
                        ["title" => "Langsung dengan yang Mengerjakan", "description" => "Langsung ngobrol dengan yang mengerjakan project Anda, bukan lewat sales berlapis. Respon chat dalam hitungan jam, bukan hari."],
                    ],
                ],
                "is_visible" => true,
                "order" => 4,
            ],
            [
                "page" => "home",
                "section_type" => "process",
                "title" => "Proses Kerja Kami",
                "subtitle" => "Bagaimana Kami Bekerja",
                "content" => [
                    "steps" => [
                        ["title" => "Konsultasi", "description" => "Anda menceritakan proses kerja dan masalah yang ingin dirapikan."],
                        ["title" => "Perencanaan", "description" => "Kami memetakan alur kerja, data, dan tahap pengerjaan, lalu menyepakati ruang lingkupnya."],
                        ["title" => "Pengembangan", "description" => "Sistem dibangun bertahap, dan tiap tahap bisa Anda periksa dan beri masukan."],
                        ["title" => "Peluncuran", "description" => "Sistem dipakai tim Anda, lalu kami mendampingi setelah serah terima."],
                    ],
                ],
                "is_visible" => true,
                "order" => 5,
            ],
            [
                "page" => "home",
                "section_type" => "pricing",
                "title" => "Biaya dan Harga Awal",
                "subtitle" => "Investasi",
                "content" => null,
                "is_visible" => true,
                "order" => 6,
            ],
            [
                "page" => "home",
                "section_type" => "testimonials",
                "title" => "Apa Kata Klien Kami",
                "subtitle" => "Testimoni",
                "content" => null,
                "is_visible" => true,
                "order" => 7,
            ],
            [
                "page" => "home",
                "section_type" => "faq",
                "title" => "Pertanyaan yang Sering Diajukan",
                "subtitle" => "FAQ",
                "content" => null,
                "is_visible" => true,
                "order" => 8,
            ],
            [
                "page" => "home",
                "section_type" => "cta",
                "title" => "Mau Membahas Kebutuhan Anda?",
                "subtitle" => "Mulai Sekarang",
                "content" => [
                    "description" => "Ceritakan proses kerja Anda sekitar 20 menit. Konsultasi awal gratis dan tanpa kewajiban, meski akhirnya Anda memutuskan tidak membuat software.",
                    "cta_text" => "Diskusikan Kebutuhan Anda",
                    "cta_url" => "/konsultasi",
                ],
                "is_visible" => true,
                "order" => 9,
            ],
            [
                "page" => "about",
                "section_type" => "about_main",
                "title" => "Tentang Kami",
                "subtitle" => "Siapa Kami",
                "content" => [
                    "description" => "ExodineWeb adalah studio pengembangan website dan software custom untuk perusahaan di Indonesia, berbasis di Jakarta. Kami membantu tim merapikan pekerjaan yang masih bergantung pada spreadsheet, chat, dan proses manual, mulai dari website perusahaan sampai sistem operasional yang mengikuti alur kerja Anda.",
                    "mission" => "Membangun website dan software yang mudah dipakai, tepat sasaran, dan bisa dikembangkan bertahap sesuai kebutuhan tiap perusahaan.",
                    "mission_icon" => "target",
                    "vision" => "Menjadi mitra teknologi terpercaya bagi perusahaan di Indonesia yang ingin bekerja lebih rapi dan terukur.",
                    "vision_icon" => "compass",
                    "values" => [
                        ["title" => "Transparansi", "description" => "Harga dan proses kerja yang jelas sejak awal, tanpa biaya tersembunyi.", "icon" => "shield-check"],
                        ["title" => "Kualitas", "description" => "Setiap website dibangun dengan standar kode dan desain yang rapi.", "icon" => "check-circle"],
                        ["title" => "Kolaboratif", "description" => "Kami mendengarkan kebutuhan klien sebagai mitra, bukan sekadar vendor.", "icon" => "users"],
                        ["title" => "Tepat Waktu", "description" => "Kami menyelesaikan proyek sesuai linimasa yang disepakati sejak awal.", "icon" => "clock"],
                    ],
                    "technologies" => ["Laravel", "Vue.js", "Inertia.js", "Tailwind CSS", "MySQL"],
                ],
                "is_visible" => true,
                "order" => 1,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::updateOrCreate(
                ["page" => $section["page"], "section_type" => $section["section_type"]],
                $section
            );
        }
    }
}