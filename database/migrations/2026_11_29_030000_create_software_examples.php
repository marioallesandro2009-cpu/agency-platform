<?php

use App\Models\PageSection;
use App\Models\SoftwareExample;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Concept pages for custom software (not client projects). They start as a
     * draft: nothing is public until the owner publishes from the admin panel.
     */
    public function up(): void
    {
        Schema::create("software_examples", function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->string("slug")->unique();
            $table->string("category", 60);
            $table->string("keyword")->unique();
            $table->string("seo_title", 60);
            $table->string("seo_description", 160);
            $table->string("card_summary", 200);
            $table->text("about");
            $table->string("problem", 500);
            $table->json("steps");
            $table->json("features");
            $table->string("suitable_for", 500);
            $table->string("mockup", 30)->nullable();
            $table->json("faqs");
            $table->boolean("is_published")->default(true);
            $table->unsignedInteger("order")->default(0);
            $table->timestamps();
        });

        foreach ($this->examples() as $index => $example) {
            SoftwareExample::create($example + ["order" => $index + 1, "is_published" => true]);
        }

        PageSection::firstOrCreate(
            ["page" => SoftwareExample::PAGE, "section_type" => SoftwareExample::SECTION],
            [
                "title" => "Contoh Sistem Software Custom",
                "subtitle" => "Contoh konsep, bukan proyek klien. Gambaran sistem yang dapat kami bangun sesuai cara kerja perusahaan Anda.",
                "content" => [
                    "seo_title" => "Contoh Sistem Software Custom",
                    "seo_description" => "Contoh konsep software custom dari ExodineWeb: pelatihan karyawan, chatbot, konten AI, stok, penagihan, dan persetujuan internal.",
                    // Shown on every concept page, so running costs never come as a surprise.
                    "costs" => [
                        ["title" => "Biaya langganan", "text" => "Layanan pihak lain yang dipakai sistem, misalnya server, domain, layanan AI, atau WhatsApp."],
                        ["title" => "Biaya maintenance", "text" => "Perbaikan, pembaruan, dan penyesuaian setelah sistem dipakai."],
                        ["title" => "Biaya keamanan", "text" => "Pencadangan data, pemantauan, dan pembaruan keamanan."],
                        ["title" => "Biaya lainnya", "text" => "Misalnya perangkat tambahan atau pelatihan lanjutan."],
                    ],
                ],
                "is_visible" => false,
                "order" => 1,
            ]
        );
    }

    public function down(): void
    {
        PageSection::where("page", SoftwareExample::PAGE)->delete();
        Schema::dropIfExists("software_examples");
    }

    private function examples(): array
    {
        $pairs = fn (array $rows, string $first, string $second) => array_map(
            fn (array $row) => [$first => $row[0], $second => $row[1]],
            $rows
        );

        $rows = [
            [
                "slug" => "pelatihan-karyawan-ai",
                "category" => "SDM dan Administrasi",
                "title" => "Software Pelatihan Karyawan AI",
                "keyword" => "software pelatihan karyawan AI",
                "seo_description" => "Contoh konsep software pelatihan karyawan AI dari ExodineWeb: materi, kuis, dan tanya jawab dari dokumen perusahaan Anda.",
                "card_summary" => "Karyawan belajar dari materi perusahaan, bertanya ke asisten AI, lalu mengerjakan kuis.",
                "mockup" => "training",
                "about" => "Ini aplikasi web untuk melatih karyawan memakai materi perusahaan Anda sendiri. Kami dapat membangun asisten AI yang membantu menjawab pertanyaan dan menyusun soal latihan dari materi itu.",
                "problem" => "Karyawan baru diajari berulang kali oleh rekan kerja, dan isi pengajarannya sering berbeda.",
                "steps" => [
                    ["Unggah materi", "Admin memasukkan SOP, panduan produk, atau aturan kerja."],
                    ["Karyawan belajar", "Karyawan membaca modul dan bertanya ke asisten."],
                    ["Atasan memantau", "Atasan melihat siapa yang sudah selesai dan bagian yang masih sulit."],
                ],
                "features" => [
                    ["Pustaka modul per jabatan", "Materi dikelompokkan menurut divisi atau jabatan. Karyawan hanya melihat modul yang memang ditugaskan kepadanya. Admin dapat mengganti isi modul tanpa membuat ulang dari awal."],
                    ["Asisten tanya jawab dari materi", "Karyawan mengetik pertanyaan dengan bahasa sehari-hari. Asisten menjawab berdasarkan materi yang diunggah dan menunjukkan dokumen asalnya. Bila jawabannya tidak ada di materi, asisten mengatakannya, dan pertanyaan itu bisa diteruskan ke pengajar."],
                    ["Draf soal latihan", "AI menyusun draf soal dari isi modul. Pengajar memeriksa, mengubah, atau menghapus soal sebelum dipakai. Tidak ada soal yang tampil tanpa persetujuan pengajar."],
                    ["Kuis dan riwayat nilai", "Karyawan mengerjakan kuis di akhir modul. Nilai dan tanggal pengerjaan tersimpan. Aturan lulus dan mengulang ditentukan oleh perusahaan."],
                    ["Laporan kemajuan", "Atasan melihat modul yang sudah selesai, yang tertunda, dan soal yang sering salah. Data bisa diunduh untuk laporan internal."],
                ],
                "suitable_for" => "Perusahaan yang sering menerima karyawan baru, punya banyak SOP, atau punya beberapa cabang yang harus bekerja dengan cara yang sama.",
                "faqs" => [
                    ["Apakah jawaban AI selalu benar?", "Tidak selalu. Karena itu jawaban disertai dokumen asalnya agar bisa dicek, dan materi penting tetap perlu diperiksa pengajar."],
                    ["Apakah materi perusahaan aman?", "Hak akses diatur per pengguna. Layanan AI yang dipakai dan data apa saja yang dikirim kepadanya disepakati secara tertulis sebelum pengerjaan."],
                    ["Apakah ada biaya pemakaian AI?", "Ada. Layanan AI umumnya menagih sesuai pemakaian, terpisah dari biaya pembuatan. Perkiraannya dibahas saat perancangan."],
                ],
            ],
            [
                "slug" => "chatbot-ai-bisnis",
                "category" => "Penjualan dan Pemasaran",
                "title" => "Chatbot WhatsApp Bisnis dengan AI",
                "keyword" => "chatbot WhatsApp bisnis",
                "seo_description" => "Contoh konsep chatbot WhatsApp bisnis dari ExodineWeb: menjawab pertanyaan umum, mencatat permintaan, dan meneruskan ke staf.",
                "card_summary" => "Menjawab pertanyaan yang sering masuk, mencatat permintaan, lalu meneruskan ke staf.",
                "mockup" => "chat",
                "about" => "Ini asisten yang membalas pesan pelanggan berdasarkan informasi bisnis Anda. Kami dapat membangun chatbot yang meneruskan percakapan ke staf saat pertanyaannya perlu ditangani orang.",
                "problem" => "Pertanyaan yang sama masuk berulang kali, dan pesan di luar jam kerja baru dibalas keesokan hari.",
                "steps" => [
                    ["Siapkan jawaban", "Anda memberikan daftar produk, layanan, dan pertanyaan yang sering muncul."],
                    ["Chatbot membalas", "Pesan masuk dijawab sesuai informasi tersebut."],
                    ["Staf mengambil alih", "Percakapan yang rumit diteruskan ke staf beserta riwayatnya."],
                ],
                "features" => [
                    ["Jawaban dari informasi bisnis Anda", "Chatbot memakai data yang Anda siapkan, seperti layanan, jam kerja, dan syarat pemesanan. Anda dapat memperbaruinya sendiri dari panel admin. Pertanyaan di luar data tidak dikarang, melainkan diteruskan."],
                    ["Pengumpulan data permintaan", "Chatbot menanyakan hal dasar, misalnya nama, kebutuhan, dan lokasi. Jawaban pelanggan disusun menjadi satu catatan. Staf tidak perlu menanyakan ulang dari awal."],
                    ["Alih ke staf", "Pelanggan bisa meminta berbicara dengan orang kapan saja. Staf menerima pemberitahuan beserta isi percakapan sebelumnya. Selama staf menangani, chatbot berhenti membalas."],
                    ["Riwayat percakapan", "Semua percakapan tersimpan dan bisa dicari. Tim dapat melihat pertanyaan yang belum terjawab, lalu melengkapi data jawabannya."],
                    ["Jam layanan dan pesan otomatis", "Anda mengatur pesan yang berbeda di dalam dan di luar jam kerja. Pelanggan tahu kapan staf akan membalas."],
                ],
                "suitable_for" => "Bisnis jasa, distributor, klinik, atau penyewaan yang menerima banyak pertanyaan serupa lewat pesan.",
                "faqs" => [
                    ["Apakah bisa memakai nomor WhatsApp yang sekarang?", "Chatbot memerlukan akses resmi WhatsApp Business Platform. Syarat nomor yang berlaku diperiksa dulu sebelum pengerjaan."],
                    ["Apakah ada biaya selain pembuatan?", "Bisa ada. Penyedia WhatsApp dan layanan AI dapat mengenakan biaya sesuai pemakaian, terpisah dari biaya pembuatan."],
                    ["Bagaimana kalau chatbot salah menjawab?", "Jawaban dibatasi pada data yang Anda siapkan, tetapi kesalahan tetap mungkin terjadi. Riwayat percakapan perlu ditinjau berkala dan hal penting diarahkan ke staf."],
                ],
            ],
            [
                "slug" => "pabrik-konten-ai",
                "category" => "Penjualan dan Pemasaran",
                "title" => "Pembuatan Konten AI untuk Bisnis",
                "keyword" => "pembuatan konten AI untuk bisnis",
                "seo_description" => "Contoh konsep sistem pembuatan konten AI untuk bisnis dari ExodineWeb: draf, pemeriksaan, persetujuan, dan jadwal dalam satu tempat.",
                "card_summary" => "Membuat draf konten dari data produk, diperiksa orang, lalu dijadwalkan.",
                "mockup" => "content",
                "about" => "Ini ruang kerja untuk membuat draf tulisan pemasaran dengan bantuan AI. Kami dapat membangun alur agar setiap draf diperiksa orang sebelum dipakai.",
                "problem" => "Tim kehabisan waktu menulis keterangan produk dan unggahan, sementara gaya bahasanya berubah-ubah.",
                "steps" => [
                    ["Isi data dan gaya bahasa", "Tim memasukkan data produk serta aturan gaya penulisan."],
                    ["Buat draf", "Pengguna memilih jenis konten, lalu AI menyusun draf."],
                    ["Periksa dan jadwalkan", "Penanggung jawab menyunting, menyetujui, dan menentukan tanggal tayang."],
                ],
                "features" => [
                    ["Profil gaya bahasa", "Perusahaan menyimpan sapaan, istilah yang dipakai, dan kata yang dihindari. Setiap draf dibuat mengikuti profil itu. Profil bisa dibedakan per merek atau lini produk."],
                    ["Templat per jenis konten", "Tersedia isian untuk keterangan produk, unggahan media sosial, email, atau draf artikel. Pengguna cukup mengisi pokoknya. Bentuk hasilnya jadi seragam."],
                    ["Alur periksa dan setuju", "Draf berstatus menunggu sampai diperiksa. Pemeriksa dapat memberi catatan atau menyuntingnya langsung. Hanya draf yang disetujui yang bisa dijadwalkan."],
                    ["Kalender konten", "Konten yang disetujui terlihat pada kalender. Tim tahu apa yang tayang kapan dan siapa penanggung jawabnya. Tayang otomatis ke media sosial bergantung pada izin layanan tersebut."],
                    ["Pustaka konten", "Semua draf dan versi akhirnya tersimpan serta bisa dicari. Konten lama dapat dipakai ulang sebagai bahan awal."],
                ],
                "suitable_for" => "Tim pemasaran dengan banyak produk atau cabang yang perlu menulis secara rutin dengan gaya yang konsisten.",
                "faqs" => [
                    ["Apakah hasilnya langsung bisa dipakai?", "Anggap sebagai draf. Fakta, harga, dan janji kepada pelanggan harus diperiksa orang sebelum tayang."],
                    ["Apakah bisa tayang otomatis?", "Tergantung layanan tujuan. Sebagian mengizinkan lewat sambungan resmi, sebagian hanya bisa disalin manual."],
                    ["Apakah ada biaya pemakaian AI?", "Ada. Layanan AI umumnya menagih sesuai pemakaian, terpisah dari biaya pembuatan."],
                ],
            ],
            [
                "slug" => "sistem-stok-gudang",
                "category" => "Gudang dan Keuangan",
                "title" => "Sistem Manajemen Stok Custom",
                "keyword" => "sistem manajemen stok custom",
                "seo_description" => "Contoh konsep sistem manajemen stok custom dari ExodineWeb: barang masuk dan keluar, stok menipis, kedaluwarsa, dan riwayat.",
                "card_summary" => "Mencatat barang masuk, keluar, dan pindah dalam satu data stok yang dipakai bersama.",
                "mockup" => "stock",
                "about" => "Ini aplikasi web untuk mencatat pergerakan barang di gudang. Kami dapat membangun aturannya mengikuti cara gudang Anda menerima, menyimpan, dan mengeluarkan barang.",
                "problem" => "Angka di catatan berbeda dengan barang di rak, dan selisihnya baru ketahuan saat hitung ulang.",
                "steps" => [
                    ["Catat barang masuk", "Petugas mencatat jumlah, lokasi, dan tanggal kedaluwarsa bila ada."],
                    ["Catat barang keluar", "Pengeluaran atau perpindahan mengurangi stok saat itu juga."],
                    ["Cocokkan dan tinjau", "Hasil hitung fisik dibandingkan dengan catatan, selisihnya diberi alasan."],
                ],
                "features" => [
                    ["Stok per lokasi", "Stok dipisah menurut gudang, rak, atau cabang. Perpindahan antar lokasi dicatat sebagai satu transaksi. Pengguna melihat posisi barang tanpa bertanya ke tiap gudang."],
                    ["Peringatan stok menipis", "Setiap barang punya batas minimum yang Anda tentukan. Barang di bawah batas muncul pada daftar tersendiri. Daftar itu bisa menjadi dasar pembelian ulang."],
                    ["Batch dan kedaluwarsa", "Barang bertanggal dicatat per batch. Sistem dapat menyarankan batch yang lebih dulu kedaluwarsa untuk dikeluarkan lebih dulu. Barang yang mendekati batas waktu diberi tanda."],
                    ["Hitung fisik dan selisih", "Petugas mengisi hasil hitung di sistem. Selisih ditampilkan per barang dan harus diberi alasan. Penyesuaian bisa diwajibkan mendapat persetujuan atasan."],
                    ["Riwayat dan hak akses", "Setiap perubahan mencatat siapa dan kapan. Petugas gudang dapat bekerja tanpa melihat harga bila diinginkan. Laporan bisa diunduh sebagai lembar kerja."],
                ],
                "suitable_for" => "Distributor, gudang, toko grosir, dan pabrik skala kecil sampai menengah.",
                "faqs" => [
                    ["Apakah bisa memakai pemindai barcode?", "Bisa dirancang. Jenis pemindai dan format kode barang Anda perlu diperiksa lebih dulu."],
                    ["Bagaimana dengan data stok yang sudah ada?", "Data lama dapat dipindahkan dari lembar kerja setelah dirapikan dan dicocokkan bersama."],
                    ["Apakah bisa dipakai di ponsel?", "Aplikasi web bisa dibuka lewat browser ponsel. Pemakaian tanpa internet perlu dibahas khusus."],
                ],
            ],
            [
                "slug" => "pesanan-sampai-penagihan",
                "category" => "Gudang dan Keuangan",
                "title" => "Otomatisasi Invoice dan Penagihan",
                "keyword" => "otomatisasi invoice dan penagihan",
                "seo_description" => "Contoh konsep otomatisasi invoice dan penagihan dari ExodineWeb: pesanan, surat jalan, invoice, dan pengingat jatuh tempo.",
                "card_summary" => "Satu pesanan ditelusuri dari pengiriman, invoice, sampai pembayaran.",
                "mockup" => "orders",
                "about" => "Ini sistem yang menghubungkan pesanan, pengiriman, invoice, dan pembayaran. Kami dapat membangun alurnya agar data cukup diketik satu kali.",
                "problem" => "Pesanan, pengiriman, dan tagihan dicatat sendiri-sendiri, sehingga ada tagihan yang terlambat dibuat atau terlupa ditagih.",
                "steps" => [
                    ["Catat pesanan", "Sales memasukkan pelanggan, barang atau jasa, dan harga yang disepakati."],
                    ["Kirim dan buat invoice", "Surat jalan dan invoice dibuat dari data pesanan yang sama."],
                    ["Pantau pembayaran", "Keuangan mencatat pembayaran dan melihat tagihan yang jatuh tempo."],
                ],
                "features" => [
                    ["Pesanan dengan status", "Setiap pesanan punya status yang jelas, dari diterima sampai lunas. Semua bagian melihat status yang sama. Perubahan status mencatat siapa dan kapan."],
                    ["Invoice dan surat jalan otomatis", "Dokumen diisi dari data pesanan, dengan nomor berurutan sesuai format perusahaan. Hasilnya bisa diunduh sebagai PDF. Pengiriman sebagian dapat dicatat per tahap."],
                    ["Pengingat jatuh tempo", "Sistem menandai invoice yang mendekati atau melewati jatuh tempo. Pengingat dapat dikirim lewat email sesuai jadwal yang Anda tentukan. Isi pesannya bisa disesuaikan."],
                    ["Pembayaran sebagian dan uang muka", "Pembayaran bertahap dicatat pada invoice yang sama. Sisa tagihan terhitung dari catatan itu. Bukti bayar dapat dilampirkan."],
                    ["Daftar piutang", "Keuangan melihat tagihan terbuka per pelanggan dan umur tagihannya. Batas kredit bisa dijadikan aturan sebelum pesanan baru diterima."],
                ],
                "suitable_for" => "Pemasok, distributor, dan penyedia jasa yang menagih pelanggan perusahaan dengan tempo pembayaran.",
                "faqs" => [
                    ["Apakah bisa tersambung ke aplikasi akuntansi?", "Perlu diperiksa dulu, tergantung apakah aplikasi tersebut menyediakan API atau impor data."],
                    ["Apakah mengurus faktur pajak?", "Konsep ini membuat invoice komersial. Kebutuhan faktur pajak perlu dibahas terpisah bersama bagian pajak Anda."],
                    ["Apakah pengingat bisa lewat WhatsApp?", "Bisa dirancang lewat layanan resmi WhatsApp, yang dapat mengenakan biaya sendiri."],
                ],
            ],
            [
                "slug" => "pengajuan-persetujuan-internal",
                "category" => "SDM dan Administrasi",
                "title" => "Aplikasi Persetujuan Internal",
                "keyword" => "aplikasi persetujuan internal",
                "seo_description" => "Contoh konsep aplikasi persetujuan internal dari ExodineWeb: pengajuan pembelian, biaya, dan cuti dengan riwayat yang jelas.",
                "card_summary" => "Pengajuan pembelian, biaya, atau cuti diteruskan ke atasan yang tepat dan tercatat.",
                "mockup" => "approval",
                "about" => "Ini aplikasi web untuk mengajukan dan menyetujui permintaan di dalam perusahaan. Kami dapat membangun urutan persetujuannya mengikuti aturan yang sudah berlaku di tempat Anda.",
                "problem" => "Pengajuan tertahan di chat dan kertas, lalu tidak jelas sedang menunggu siapa.",
                "steps" => [
                    ["Ajukan", "Karyawan mengisi formulir dan melampirkan bukti."],
                    ["Setujui", "Atasan menerima pemberitahuan, lalu menyetujui atau menolak dengan catatan."],
                    ["Tindak lanjuti", "Bagian terkait memproses pengajuan yang sudah disetujui."],
                ],
                "features" => [
                    ["Formulir per jenis pengajuan", "Pembelian, penggantian biaya, cuti, atau peminjaman punya isian masing-masing. Lampiran seperti penawaran harga dan nota bisa disertakan. Isian wajib dicek sebelum dikirim."],
                    ["Alur persetujuan bertingkat", "Urutan penyetuju ditentukan oleh jenis, divisi, dan nilai pengajuan. Pengajuan bernilai besar bisa diteruskan ke tingkat yang lebih tinggi. Pengganti dapat ditunjuk saat penyetuju berhalangan."],
                    ["Pemberitahuan dan pengingat", "Penyetuju diberi tahu saat ada pengajuan baru. Pengajuan yang lama tidak diproses diingatkan kembali. Pengaju tahu hasilnya tanpa harus bertanya."],
                    ["Status dan riwayat", "Setiap pengajuan menampilkan posisinya saat ini. Persetujuan, penolakan, dan catatan tersimpan berurutan. Riwayat itu tidak dapat diubah oleh pengaju."],
                    ["Rekap dan unduhan", "Pengajuan bisa disaring menurut tanggal, divisi, dan status. Hasilnya dapat diunduh untuk bagian keuangan atau audit internal."],
                ],
                "suitable_for" => "Perusahaan dengan beberapa divisi atau cabang yang punya aturan persetujuan berjenjang.",
                "faqs" => [
                    ["Apakah alurnya bisa diubah sendiri?", "Bisa dirancang agar admin mengganti penyetuju dan batas nilai tanpa mengubah program."],
                    ["Apakah tanda tangan digital tersertifikasi termasuk?", "Tidak otomatis. Persetujuan di aplikasi berupa catatan pengguna yang masuk. Tanda tangan tersertifikasi memerlukan sambungan ke penyedia resmi."],
                    ["Bisakah dipakai atasan dari ponsel?", "Bisa dibuka lewat browser ponsel, sehingga persetujuan tidak harus menunggu di kantor."],
                ],
            ],
        ];

        return array_map(function (array $row) use ($pairs) {
            $row["seo_title"] = $row["title"];
            $row["steps"] = $pairs($row["steps"], "title", "text");
            $row["features"] = $pairs($row["features"], "title", "text");
            $row["faqs"] = $pairs($row["faqs"], "question", "answer");

            return $row;
        }, $rows);
    }
};
