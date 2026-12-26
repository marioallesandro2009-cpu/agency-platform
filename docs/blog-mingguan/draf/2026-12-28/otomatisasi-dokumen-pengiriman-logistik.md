# 6 Langkah Otomatisasi Dokumen Pengiriman agar Tagihan Tak Tertahan

- Kata kunci: otomatisasi dokumen
- Kategori: custom-software
- Ringkasan: Surat jalan yang menumpuk menahan tagihan berhari-hari. Lihat bagaimana AI dapat membaca dokumen pengiriman dan apa yang tetap perlu dicek manusia.

![Deretan palet kardus di gudang sebagai gambaran pengiriman yang dokumennya perlu diproses](../../../../public/images/blog/otomatisasi-dokumen-pengiriman-logistik.jpg)

Bayangkan hari terakhir bulan di kantor sebuah perusahaan pengiriman barang. Armada sudah jalan, barang sudah diterima pelanggan, tetapi tagihan belum bisa dibuat karena surat jalan bertanda tangan masih ada di dalam tas pengemudi, di meja cabang, atau difoto lalu tenggelam di grup percakapan. Di titik inilah otomatisasi dokumen mulai layak dipikirkan, bukan karena terdengar canggih, melainkan karena uang yang seharusnya sudah ditagih masih menunggu selembar kertas.

Keterlambatan seperti ini jarang tercatat sebagai kerugian. Ia tersamar sebagai kesibukan biasa: staf administrasi lembur, pengemudi ditelepon berkali-kali, pelanggan meminta salinan bukti terima, dan bagian keuangan menebak kapan kas akan masuk.

## Berapa lama satu lembar kertas menahan uang Anda

Cobalah hitung dengan angka kantor Anda sendiri. Ambil tanggal barang diterima, lalu bandingkan dengan tanggal tagihan terkirim untuk dua puluh pengiriman terakhir. Selisihnya adalah masa ketika pekerjaan sudah selesai tetapi penagihan belum dimulai. Jika jangka bayar pelanggan baru dihitung sejak tagihan diterima, setiap hari keterlambatan di meja administrasi ikut memundurkan uang masuk.

Selain waktu, ada risiko salah ketik. Nomor pesanan, jumlah koli, atau tanggal yang dipindahkan dengan tangan dari kertas ke lembar kerja bisa meleset satu digit. Tagihan lalu ditolak, dikoreksi, dan antre ulang. Pola serupa juga muncul pada pembelian material, seperti yang kami bahas dalam [cara mencocokkan pesanan pembelian sebelum tagihan dibayar](/blog/purchase-order-material-proyek).

## Apa yang sebenarnya dikerjakan AI pada dokumen

Teknologi pembaca dokumen sekarang tidak berhenti pada mengubah gambar menjadi teks. Layanan pembaca dokumen di komputasi awan, misalnya, dirancang untuk [mengenali teks cetak, tulisan tangan, formulir, dan tabel](https://docs.aws.amazon.com/textract/latest/dg/what-is.html). Artinya nomor surat jalan, nama penerima, daftar barang, dan tanggal dapat diambil dari foto lalu dimasukkan ke kolom yang sesuai.

Yang sering dilupakan adalah skor keyakinan. Hasil bacaan dapat disertai [nilai yang menunjukkan seberapa yakin sistem atas sebuah isian](https://learn.microsoft.com/en-us/azure/ai-services/document-intelligence/concept/accuracy-confidence). Nilai ini yang membuat prosesnya aman dipakai: isian dengan keyakinan tinggi diteruskan, sedangkan isian yang meragukan ditampilkan kepada petugas untuk diperiksa. Orang tidak lagi mengetik semua data, hanya memutuskan bagian yang belum jelas.

Perlu jujur juga soal batasnya. Foto yang gelap, kertas terlipat, stempel yang menimpa angka, dan tulisan yang terburu-buru dapat menurunkan hasil bacaan. Karena itu ukur kemampuan dengan dokumen Anda sendiri, bukan dengan contoh rapi dari brosur.

## Enam langkah otomatisasi dokumen yang masuk akal

Pertama, pilih satu jenis dokumen yang paling menahan tagihan. Biasanya surat jalan bertanda tangan. Jangan mulai dari semua berkas sekaligus.

Kedua, kumpulkan contoh nyata, termasuk yang jelek. Seratus foto dengan berbagai kondisi memberi gambaran yang jauh lebih berguna daripada lima pindaian bersih.

Ketiga, tentukan isian wajib dan aturan pemeriksaannya. Nomor pesanan harus ada di daftar pesanan, jumlah diterima tidak boleh melebihi jumlah dikirim, tanggal terima tidak boleh mendahului tanggal berangkat. Aturan khusus tiap pelanggan sering tercantum di perjanjian kerja, sehingga layak dirapikan lewat [pengelolaan kontrak yang tidak mengandalkan ingatan](/blog/aplikasi-manajemen-kontrak).

Keempat, sediakan layar pemeriksaan yang menampilkan foto asli di sebelah hasil bacaan. Petugas dapat membetulkan dalam beberapa detik tanpa mencari berkas fisik.

Kelima, atur siapa yang boleh mengubah dan menyetujui. Koreksi jumlah barang berpengaruh pada tagihan, jadi perlu jejak siapa mengubah apa, dan hak itu sebaiknya dibedakan antara petugas cabang dan bagian keuangan.

Keenam, sambungkan hasilnya ke pembuatan tagihan. Tanpa sambungan ini, Anda hanya memindahkan pekerjaan mengetik dari satu layar ke layar lain.

Jika ingin tahu dokumen mana yang paling layak didahulukan di perusahaan Anda, Anda bisa [membawa contoh alurnya ke sesi konsultasi](/konsultasi) dan membahasnya dari kondisi yang ada sekarang.

## Di mana otomatisasi dokumen sering meleset

Proyek semacam ini biasanya tersandung bukan pada teknologi bacanya, melainkan pada kebiasaan di lapangan. Pengemudi memotret dari jauh, cabang memakai format surat jalan berbeda, atau pelanggan menandatangani di atas kolom jumlah. Perbaikannya sering sederhana: panduan memotret di aplikasi pengemudi, penolakan otomatis untuk foto buram saat masih di lokasi, dan format dokumen yang diseragamkan. Karena sistem ini ikut memengaruhi tagihan, ada baiknya menilai risikonya dengan [kerangka sukarela untuk keandalan sistem AI](https://www.nist.gov/itl/ai-risk-management-framework), terutama soal kapan manusia wajib memeriksa.

Ukur hasilnya dengan tiga angka yang mudah dipahami: berapa hari dari barang diterima sampai tagihan terkirim, berapa persen dokumen lolos tanpa koreksi, dan berapa tagihan yang ditolak pelanggan karena data keliru. Catat angka awalnya sebelum mengubah apa pun, supaya perbandingannya adil.

Jangan lupakan juga orang yang pekerjaannya berubah. Staf yang tadinya mengetik seharian sebaiknya dilibatkan sejak awal, karena merekalah yang paling tahu pelanggan mana yang formatnya aneh dan cabang mana yang sering terlambat mengirim. Pengalaman itu menjadi bahan aturan pemeriksaan yang tidak akan muncul dari rapat manajemen.

## Mengapa otomatisasi dokumen perlu mengikuti alur Anda

Aplikasi siap pakai cocok bila dokumen dan alurnya umum. Perusahaan pengiriman sering punya aturan sendiri: pelanggan tertentu meminta cap gudang, sebagian menerima pengiriman bertahap, sebagian menagih per tonase. Sistem yang dibuat khusus dapat memakai aturan itu apa adanya, tersambung ke data pesanan yang sudah Anda miliki, dan memakai layanan pembaca dokumen yang bisa diganti bila ada pilihan yang lebih cocok.

Biayanya bergantung pada jumlah jenis dokumen, sistem yang harus disambungkan, dan tingkat pemeriksaan yang diinginkan. Gambaran komponennya dapat dibaca di [penjelasan tentang biaya pembuatan software custom](/blog/biaya-pembuatan-software-custom). Untuk melihat jenis pekerjaan yang dapat dibangun, tersedia halaman [layanan software custom dan integrasi AI](/jasa-software-custom).

## Contoh alur satu pengiriman dari gudang sampai tagihan

Supaya terbayang, ikuti satu pengiriman. Pesanan pelanggan sudah tercatat di sistem, lengkap dengan daftar barang dan tarif. Saat armada berangkat, surat jalan dicetak dengan kode yang menunjuk ke pesanan itu. Di lokasi, penerima menandatangani dan pengemudi memotret lembarnya dari ponsel. Aplikasi memeriksa apakah foto cukup terang dan seluruh tepi kertas terlihat, sehingga pengulangan dilakukan saat pengemudi masih berdiri di sana.

Sesudah terkirim, sistem membaca kode dan isian, lalu membandingkannya dengan pesanan. Bila jumlah diterima sama, pengiriman ditandai siap ditagih. Bila ada coretan yang menyebut dua koli rusak, petugas menerima tugas untuk memeriksa, menghubungi pelanggan, dan mencatat keputusannya. Tagihan untuk bagian yang tidak diperdebatkan dapat diproses sesuai kebijakan perusahaan, sementara selisihnya punya pemilik dan tanggal.

Manfaat sampingannya adalah arsip. Ketika pelanggan bertanya tiga bulan kemudian, petugas mencari berdasarkan nomor pesanan dan langsung melihat foto, waktu pengambilan, serta riwayat koreksinya. Tidak perlu membongkar kardus berkas di gudang. Perlu disepakati juga berapa lama foto disimpan, siapa boleh mengunduhnya, dan apakah lembar asli masih harus dikirim ke pelanggan tertentu. Keputusan kecil seperti ini lebih murah dibahas di awal daripada setelah sistem dipakai semua cabang.

Sekarang putar ulang akhir bulan tadi. Pengemudi memotret surat jalan di lokasi, sistem membaca dan mencocokkannya dengan pesanan, petugas hanya memeriksa dua isian yang ditandai, lalu tagihan dapat disusun pada hari yang sama. Hasilnya tetap bergantung pada mutu foto dan kedisiplinan proses, tetapi antrean tidak lagi menunggu tas pengemudi.

Pertanyaan yang bisa Anda uji minggu ini: dari pengiriman yang sudah diterima pelanggan, berapa yang belum ditagih hanya karena dokumennya belum sampai ke meja? Bila angkanya membuat Anda tidak nyaman, [jadwalkan konsultasi gratis](/konsultasi) dan bawa beberapa contoh dokumen untuk dibedah bersama.

---

## Sumber

- https://docs.aws.amazon.com/textract/latest/dg/what-is.html
- https://learn.microsoft.com/en-us/azure/ai-services/document-intelligence/concept/accuracy-confidence
- https://www.nist.gov/itl/ai-risk-management-framework

## Lisensi gambar

CC0, U.S. Department of Agriculture, https://www.rawpixel.com/image/3306102/free-photo-image-delivery-cargo-warehouse
