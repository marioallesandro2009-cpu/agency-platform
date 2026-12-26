# 6 Syarat Prediksi Stok Berbasis AI Berguna bagi Distributor

- Kata kunci: prediksi stok
- Kategori: custom-software
- Ringkasan: Barang laku kosong, barang lambat memenuhi gudang. Kenali syarat agar perkiraan permintaan berbasis AI benar-benar membantu keputusan pembelian.

![Rak gudang berisi barang sebagai gambaran persediaan distributor yang perlu direncanakan](../../../../public/images/blog/syarat-prediksi-stok-ai-distributor.jpg)

Bayangkan seorang pelanggan tetap menelepon untuk memesan barang yang biasanya selalu tersedia, lalu gudang menjawab kosong. Sementara itu, tiga rak di belakang penuh barang yang dibeli terlalu banyak enam bulan lalu dan belum bergerak. Dua kejadian ini sering berlangsung di perusahaan distribusi yang sama, pada minggu yang sama. Di situlah pembicaraan tentang prediksi stok biasanya dimulai.

Akar kesulitannya jarang soal staf pembelian yang kurang teliti. Mereka menebak dari ingatan, lembar kerja bulan lalu, dan pesan dari tenaga penjual, untuk ratusan atau ribuan jenis barang sekaligus.

## Dua biaya yang saling tarik

Stok kurang berarti penjualan lewat, pengiriman susulan, dan pelanggan yang mulai mencoba pemasok lain. Stok berlebih berarti modal tertahan, ruang gudang terpakai, serta risiko kedaluwarsa atau usang. Menambah stok untuk semua barang hanya memindahkan kerugian dari satu sisi ke sisi lain.

Coba hitung untuk sepuluh barang utama Anda: berapa hari kosong dalam tiga bulan terakhir, dan berapa nilai barang yang tidak bergerak lebih dari sembilan puluh hari. Dua angka ini menjadi garis awal yang jujur.

## Cara kerja prediksi stok secara sederhana

Sistem membaca riwayat penjualan per barang, lalu mencari pola: tren naik turun, musim, hari libur, dan pengaruh promosi. Dari pola itu keluar perkiraan permintaan beberapa minggu ke depan. Perkiraan tersebut digabung dengan stok saat ini, barang dalam perjalanan, dan lama pengiriman pemasok, sehingga muncul saran pesan ulang.

Hasilnya berupa kisaran, bukan angka keramat. Tim pembelian tetap memutuskan, terutama ketika ada kabar yang tidak tercatat di data, misalnya pelanggan besar akan membuka cabang atau pemasok akan libur panjang.

## Enam syarat agar prediksi stok bisa dipercaya

Pertama, riwayat penjualan harus membedakan permintaan dan penjualan. Saat barang kosong, penjualan tercatat nol, padahal pembeli tetap ada. Bila hari kosong tidak ditandai, sistem akan menyimpulkan barang itu kurang diminati.

Kedua, kode barang harus konsisten. Satu produk dengan tiga kode membuat polanya terpecah. Penerimaan barang juga perlu cocok dengan pesanan, seperti pada [pencocokan pesanan pembelian dan barang yang datang](/blog/purchase-order-material-proyek).

Ketiga, uji pada data yang belum dilihat model. Rujukan peramalan menjelaskan bahwa [model yang cocok dengan data latih belum tentu meramal dengan baik](https://otexts.com/fpp3/accuracy.html), sehingga sebagian data perlu disisihkan untuk pengujian.

Keempat, bandingkan dengan cara sederhana. Perkiraan yang rumit harus mengalahkan patokan seperti [rata-rata atau angka periode sebelumnya](https://otexts.com/fpp3/simple-methods.html). Kalau tidak, biayanya belum sepadan.

Kelima, perlakukan barang yang jarang laku secara berbeda. Permintaan yang banyak berisi nol memerlukan [pendekatan khusus untuk deret hitungan](https://otexts.com/fpp3/counts.html), dan hasilnya tetap lebih sulit diandalkan daripada barang laris.

Keenam, catat setiap saran yang diubah oleh tim beserta alasannya. Dalam beberapa bulan terlihat kapan manusia lebih benar dan kapan sistem lebih benar. Disiplin membandingkan rencana dengan kenyataan seperti ini juga menjadi inti [pengendalian anggaran proyek yang tetap hidup](/blog/pengendalian-rab-proyek).

Jika data Anda belum memenuhi semuanya, itu wajar. Anda dapat [membahas kondisi datanya dalam konsultasi](/konsultasi) untuk menentukan apa yang perlu dibereskan lebih dulu.

## Menguji prediksi stok sebelum dipakai

Ambil data dua tahun bila ada. Latih dengan bagian awal, lalu minta sistem memperkirakan beberapa bulan terakhir yang disembunyikan. Bandingkan hasilnya dengan penjualan sebenarnya dan dengan keputusan pembelian yang dulu dibuat. Cara ini memberi jawaban sebelum satu pun pesanan pembelian bergantung pada sistem.

Setelah itu jalankan berdampingan selama beberapa siklus. Saran sistem tampil di samping rencana tim, tanpa memesan otomatis. Kepercayaan sebaiknya dibangun per kelompok barang: mulai dari barang laris yang polanya stabil, baru melebar ke yang lain.

Sepakati juga ukuran keberhasilan sebelum percobaan dimulai, misalnya hari kosong pada barang utama dan nilai persediaan yang tidak bergerak. Tanpa kesepakatan itu, perdebatan setelah tiga bulan akan kembali ke kesan masing-masing, dan sulit memutuskan apakah percobaan layak diperluas.

## Mengapa perlu disesuaikan dengan bisnis Anda

Distributor punya kebiasaan yang jarang pas dengan aplikasi umum: minimum pesanan dari pemasok, bonus pembelian per karton, stok titipan di toko, gudang cabang yang saling meminjam, atau barang pengganti saat merek utama kosong. Sistem khusus dapat memasukkan aturan ini ke dalam saran pesan ulang dan mengambil data langsung dari aplikasi penjualan serta gudang yang sudah berjalan.

Membangunnya tidak harus sekaligus. Tahap pertama bisa berupa laporan stok gabungan, tahap berikutnya perkiraan, lalu saran pembelian. Lihat [contoh software custom untuk perusahaan](/blog/contoh-software-custom-perusahaan), pelajari [faktor yang memengaruhi biayanya](/blog/biaya-pembuatan-software-custom), atau buka halaman [layanan software custom](/jasa-software-custom).

## Dari angka perkiraan ke keputusan pembelian

Perkiraan permintaan baru berguna setelah diterjemahkan menjadi tindakan. Tim pembelian tidak membutuhkan grafik untuk seribu barang. Mereka membutuhkan daftar pendek setiap pagi: barang yang akan habis sebelum kiriman berikutnya, barang yang dipesan terlalu banyak, dan barang yang pola permintaannya berubah tajam.

Setiap baris sebaiknya disertai alasan yang bisa dibaca, misalnya stok saat ini cukup untuk sembilan hari sementara pemasok biasanya butuh empat belas hari. Alasan seperti ini membuat staf berani setuju atau menolak. Angka tanpa penjelasan cenderung diikuti membabi buta atau diabaikan sama sekali.

Lama pengiriman pemasok juga perlu dicatat dari kejadian nyata, bukan dari janji di penawaran. Selisih beberapa hari dapat mengubah kapan pesanan harus dibuat. Begitu pula kas dan ruang gudang: saran yang benar secara permintaan bisa tidak layak bila modal sedang ketat, sehingga sistem perlu memperlihatkan nilai rupiah dari setiap rencana pesanan sebelum disetujui.

Terakhir, tentukan siapa yang meninjau daftar itu dan kapan. Daftar yang dibuka seminggu sekali tidak membantu barang yang habis dalam tiga hari. Kebiasaan pagi selama lima belas menit sering lebih berpengaruh daripada mengganti model perkiraan dengan yang lebih rumit. Setelah beberapa bulan, tinjau saran yang ditolak dan kejadian kosong yang tetap terjadi, lalu perbaiki aturannya bersama.

Perhatikan pula barang baru yang belum punya riwayat. Untuk kelompok ini, sistem hanya bisa meminjam pola dari barang yang mirip, dan tim penjual tetap sumber kabar yang penting. Beri mereka cara mudah untuk melaporkan rencana pelanggan, lalu bandingkan laporan itu dengan penjualan yang benar-benar terjadi. Masukan yang diperiksa seperti ini lebih berguna daripada angka target yang ditulis terlalu optimistis.

Kembali ke telepon pelanggan tadi. Dua minggu sebelumnya, sistem sudah menandai bahwa barang itu akan habis sebelum kiriman berikutnya tiba, dan tim memesan lebih awal. Perkiraan tetap bisa meleset, tetapi keputusan tidak lagi bergantung pada ingatan satu orang.

Pertanyaan untuk diuji di kantor: bila kepala pembelian Anda cuti dua minggu, apakah orang lain tahu kapan dan berapa harus memesan? Jika tidak, pengetahuan itu layak dipindahkan ke sistem. [Jadwalkan konsultasi gratis](/konsultasi) dan bawa data penjualan beberapa barang utama sebagai bahan awal.

---

## Sumber

- https://otexts.com/fpp3/accuracy.html
- https://otexts.com/fpp3/simple-methods.html
- https://otexts.com/fpp3/counts.html

## Lisensi gambar

CC0, U.S. Department of Agriculture, https://www.rawpixel.com/image/3307034/free-photo-image-warehouse-box-building
