# 5 Tahap Integrasi Aplikasi Klinik agar Data Tak Diketik Ulang

- Kata kunci: integrasi aplikasi
- Kategori: custom-software
- Ringkasan: Nama pasien yang sama diketik di pendaftaran, ruang periksa, apotek, dan kasir. Lihat cara menyambungkan sistem klinik secara bertahap dan aman.

![Stetoskop di samping laptop sebagai gambaran pengelolaan data layanan klinik](../../../../public/images/blog/tahap-integrasi-aplikasi-klinik.jpg)

Bayangkan antrean sore di sebuah klinik. Pasien mendaftar, petugas mengetik nama dan tanggal lahirnya. Di ruang periksa, data yang sama dibuka di aplikasi lain. Apotek menyalin resep dari kertas, lalu kasir mengetik ulang daftar obat untuk membuat tagihan. Setiap meja bekerja keras, tetapi pasien menunggu karena informasi berjalan kaki. Keadaan inilah yang membuat integrasi aplikasi layak dibicarakan oleh pemilik klinik.

Tiap aplikasi mungkin baik untuk tugasnya sendiri. Kesulitan muncul di sela-selanya, tempat manusia menjadi penghubung.

## Harga dari mengetik dua kali

Menyalin data memakan waktu pada setiap kunjungan. Lebih berat lagi, ia membuka peluang selisih: dua rekam untuk satu pasien, resep yang tidak sama dengan tagihan, stok obat yang baru berkurang esok hari. Pemilik kemudian menerima laporan yang angkanya berbeda antar bagian dan menghabiskan rapat untuk menentukan angka mana yang benar.

Cara mengukurnya sederhana. Ikuti satu pasien dari pendaftaran sampai pulang, lalu hitung berapa kali namanya atau resepnya diketik. Setiap pengetikan kedua adalah kandidat untuk dihilangkan.

## Apa arti integrasi aplikasi bagi klinik

Menyambungkan sistem berarti data dicatat sekali di tempat asalnya, lalu diteruskan ke bagian yang berhak memakainya. Sambungan biasanya memakai antarmuka pemrograman yang dijelaskan secara baku, misalnya dengan [spesifikasi terbuka untuk mendeskripsikan antarmuka layanan](https://spec.openapis.org/oas/latest.html). Di bidang kesehatan tersedia pula [standar pertukaran informasi layanan kesehatan secara elektronik](https://www.hl7.org/fhir/overview.html) yang dapat dijadikan acuan agar istilah dan bentuk data tidak dikarang sendiri.

Tidak semua aplikasi lama menyediakan jalur sambungan. Sebagian hanya bisa mengekspor berkas. Itu masih dapat dimanfaatkan, dengan catatan jeda dan kemungkinan gagalnya harus terlihat oleh petugas.

## Lima tahap integrasi aplikasi yang bertahap

Pertama, petakan alur nyata, bukan alur di buku pedoman. Tulis data apa lahir di meja mana, siapa memakainya, dan di mana disalin.

Kedua, tentukan sumber utama untuk tiap data. Identitas pasien milik pendaftaran, resep milik dokter, harga milik keuangan. Tanpa kesepakatan ini, dua sistem akan saling menimpa.

Ketiga, sambungkan satu jalur yang paling sering dipakai, biasanya resep dari ruang periksa ke apotek dan kasir. Uji berdampingan dengan cara lama sampai selisihnya dipahami.

Keempat, rancang keadaan gagal. Bila jaringan putus, petugas perlu tahu apa yang belum terkirim dan bisa mengirim ulang tanpa menggandakan tagihan.

Kelima, baru tambahkan laporan gabungan dan bantuan AI, misalnya merapikan catatan menjadi ringkasan yang tetap diperiksa tenaga kesehatan, atau menandai dua rekam yang kemungkinan milik orang yang sama.

Urutan ini membuat manfaat terasa lebih awal. Bila ingin memeriksa jalur mana yang paling padat di klinik Anda, silakan [bahas lewat konsultasi](/konsultasi).

## Keamanan saat integrasi aplikasi data pasien

Sambungan yang memudahkan petugas juga dapat memudahkan orang yang tidak berhak bila dirancang sembarangan. Daftar [risiko keamanan antarmuka pemrograman](https://owasp.org/API-Security/editions/2023/en/0x11-t10/) menempatkan lemahnya pemeriksaan hak atas tiap objek di urutan pertama. Contohnya, pengguna mengganti nomor rekam di alamat lalu melihat data pasien lain.

Beberapa kebiasaan yang perlu diminta sejak awal: hak akses sesuai tugas, jejak siapa membuka dan mengubah data, sambungan terenkripsi, serta akun pribadi untuk tiap petugas. Banyak pertanyaan dasarnya sama dengan [daftar periksa keamanan untuk tim non-teknis](/blog/keamanan-website-perusahaan), sehingga pemilik klinik dapat ikut menanyakannya.

Untuk fitur berbasis AI, batasi data yang dikirim ke layanan luar hanya pada yang dibutuhkan, dan pahami di mana data itu disimpan sebelum menyetujuinya.

Libatkan petugas saat menguji. Perawat dan apoteker cepat menemukan keadaan yang tidak terpikirkan perancang, seperti pasien yang batal menebus sebagian resep, pemeriksaan lanjutan di hari yang sama, atau penanggung biaya yang berganti di tengah kunjungan. Setiap keadaan itu perlu punya jalur di layar, supaya orang tidak kembali ke kertas.

## Mengapa tidak selalu harus ganti semua

Mengganti seluruh aplikasi terdengar rapi, tetapi berarti memindahkan riwayat, melatih ulang semua orang, dan mengubah banyak kebiasaan sekaligus. Lapisan penghubung yang dibuat khusus dapat membiarkan aplikasi yang masih berfungsi tetap dipakai, sambil menutup celah penyalinan. Bila kelak salah satu aplikasi diganti, sambungannya saja yang disesuaikan.

Pilihan bentuk aplikasinya juga perlu dipikirkan, misalnya untuk tablet di ruang periksa, seperti dibahas dalam [perbandingan web, PWA, dan aplikasi ponsel](/blog/pembuatan-aplikasi-perusahaan). Gambaran pekerjaan yang bisa ditangani ada di halaman [software custom dan integrasi AI](/jasa-software-custom).

## Menyiapkan data sebelum sistem disambungkan

Sambungan yang baik akan meneruskan data dengan cepat, termasuk data yang keliru. Karena itu rapikan dulu daftar pasien, obat, dan tindakan. Cari rekam ganda, nama obat yang ditulis dalam beberapa cara, dan harga yang berbeda antara apotek dengan kasir. Penggabungan rekam pasien sebaiknya disetujui manusia, sebab dua orang bisa memiliki nama dan tanggal lahir yang mirip.

Tentukan juga kode yang dipakai bersama. Bila apotek dan ruang periksa memakai daftar obat yang sama, resep tidak perlu ditafsirkan ulang. Perubahan daftar dilakukan oleh satu peran yang jelas, dengan catatan kapan harga mulai berlaku.

Pikirkan hari peralihan. Pilih waktu dengan kunjungan sedikit, sediakan cara kerja cadangan di kertas, dan tunjuk satu orang di tiap meja untuk mencatat kejanggalan. Pada minggu pertama, cocokkan jumlah resep, tagihan, dan pengeluaran obat setiap sore. Selisih yang ditemukan hari itu masih mudah ditelusuri, sedangkan selisih sebulan sering berakhir sebagai tebakan.

Setelah stabil, manfaatnya dapat diukur dengan hal sederhana: lama tunggu dari selesai periksa sampai obat diterima, jumlah koreksi tagihan per minggu, dan waktu yang dihabiskan untuk menyusun laporan bulanan. Bandingkan dengan catatan sebelum perubahan. Bila tidak ada catatan awal, ambil dulu selama satu minggu sebelum memulai, supaya keputusan memperluas sambungan bertumpu pada pengamatan klinik sendiri.

Jangan lupa menyepakati siapa yang dihubungi bila sambungan berhenti di jam sibuk. Sistem yang menghubungkan empat meja membuat gangguan kecil terasa di semuanya, jadi nomor kontak, langkah cadangan, dan cara memeriksa data yang tertunda sebaiknya tertempel di tempat yang mudah dilihat petugas.

Sediakan pula catatan singkat untuk petugas baru tentang data mana yang diisi di meja mereka dan apa akibatnya di meja berikutnya. Orang yang paham bahwa satu kolom kosong akan menahan apotek atau kasir cenderung mengisinya dengan lebih teliti. Penjelasan satu halaman dengan contoh layar sering lebih membantu daripada pelatihan panjang yang hanya diadakan sekali.

Sekarang lihat lagi antrean sore itu. Pendaftaran mengisi data satu kali, dokter menulis resep di layar, apotek langsung melihatnya, dan kasir menerima daftar yang sama. Petugas masih memeriksa, tetapi tidak lagi menyalin. Hasilnya bergantung pada disiplin mengisi di sumber pertama.

Uji pertanyaan ini besok: berapa kali satu resep ditulis atau diketik sebelum pasien pulang? Bila lebih dari sekali, ada pekerjaan yang dapat dikurangi. [Jadwalkan konsultasi gratis](/konsultasi) dan bawa daftar aplikasi yang dipakai klinik Anda.

---

## Sumber

- https://spec.openapis.org/oas/latest.html
- https://www.hl7.org/fhir/overview.html
- https://owasp.org/API-Security/editions/2023/en/0x11-t10/

## Lisensi gambar

CC0, Negative Space, https://stocksnap.io/photo/stethoscope-medical-9M1HWW2JFV
