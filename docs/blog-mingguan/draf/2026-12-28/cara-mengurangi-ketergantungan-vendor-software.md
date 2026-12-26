# 8 Cara Mengurangi Ketergantungan Vendor pada Software Perusahaan

- Kata kunci: ketergantungan vendor
- Kategori: custom-software
- Ringkasan: Perubahan kecil menunggu berminggu-minggu dan data sulit diambil. Kenali langkah agar software perusahaan tetap berada dalam kendali Anda.

![Kabel jaringan terpasang pada perangkat sebagai gambaran sistem perusahaan yang perlu dikendalikan](../../../../public/images/blog/cara-mengurangi-ketergantungan-vendor-software.jpg)

Bayangkan perusahaan jasa pemeliharaan gedung yang ingin menambah satu kolom di formulir laporan teknisi. Pembuat aplikasinya baru bisa mengerjakan bulan depan, biayanya terasa tidak sebanding, dan tidak ada orang lain yang berani menyentuh sistem itu karena kodenya tidak pernah diserahkan. Itulah wajah sehari-hari ketergantungan vendor: bukan pertengkaran besar, hanya hal kecil yang selalu harus menunggu.

Bermitra dengan satu pengembang bukan hal yang keliru. Yang perlu dijaga adalah kemampuan perusahaan untuk memilih, termasuk memilih tetap bersama mitra yang sama.

## Tanda Anda sudah terikat

Beberapa gejalanya mudah dikenali. Anda tidak tahu di mana sistem dijalankan. Akun server dan domain atas nama orang lain. Data hanya bisa dilihat di layar, tidak bisa diunduh utuh. Tidak ada dokumen yang menjelaskan cara memasang ulang. Hanya satu orang yang paham, dan orang itu sulit dihubungi.

Dampaknya terasa pada uang dan waktu. Perbaikan tertunda membuat teknisi kembali memakai kertas. Penawaran dari satu pihak sulit dibandingkan. Bila pengembang berhenti beroperasi, pekerjaan harian ikut terancam. Panduan perencanaan darurat sistem informasi menekankan pentingnya [rencana pemulihan sebelum gangguan terjadi](https://csrc.nist.gov/pubs/sp/800/34/r1/upd1/final), termasuk mengetahui apa yang harus dipulihkan dan oleh siapa.

## Delapan cara mengurangi ketergantungan vendor

Pertama, tulis kepemilikan kode dalam perjanjian kerja, termasuk kapan dan dalam bentuk apa diserahkan. Simpan salinannya di repositori atas nama perusahaan.

Kedua, daftarkan domain, server, dan layanan pendukung memakai akun perusahaan. Pengembang diberi akses, bukan menjadi pemiliknya.

Ketiga, minta ekspor data lengkap dalam format terbuka, lalu coba sungguh-sungguh membukanya. Ekspor yang belum pernah diuji sering ternyata tidak utuh.

Keempat, pisahkan pengaturan dan kunci akses dari kode. Prinsip [menyimpan konfigurasi di lingkungan, bukan di dalam kode](https://12factor.net/config) memudahkan sistem dipindahkan ke server lain.

Kelima, minta antarmuka yang terdokumentasi. Dengan [deskripsi antarmuka yang baku](https://spec.openapis.org/oas/latest.html), sistem lain dapat disambungkan tanpa harus menebak isi kode.

Keenam, periksa komponen yang dipakai. Komponen berlisensi terbuka memiliki [kriteria yang jelas, termasuk ketersediaan kode sumber](https://opensource.org/osd), sedangkan komponen tertutup perlu dicatat biaya dan syaratnya.

Ketujuh, wajibkan dokumen pemasangan dan cadangan, lalu uji pemulihannya secara berkala.

Kedelapan, sesekali minta pihak kedua membaca kode dan dokumen. Kalau orang baru tidak bisa memahami dasarnya, Anda tahu risikonya sebelum keadaan mendesak.

Daftar di atas bisa dipakai sebagai bahan periksa. Bila ragu membaca kondisi sistem sekarang, Anda dapat [memintanya ditinjau lewat konsultasi](/konsultasi).

## Keluar dari ketergantungan vendor tanpa membongkar semua

Menulis ulang seluruh sistem sekaligus menggoda, tetapi berisiko: aturan bisnis yang tersembunyi di aplikasi lama mudah terlewat. Ada pendekatan yang lebih tenang, yaitu [mengganti bagian demi bagian di sekitar sistem lama](https://martinfowler.com/bliki/StranglerFigApplication.html) sampai bagian lama tidak lagi diperlukan.

Untuk perusahaan jasa tadi, bagian pertama bisa berupa formulir laporan teknisi yang baru, yang mengirim data ke basis lama. Setelah stabil, jadwal dipindahkan, lalu penagihan. Setiap tahap memberi manfaat dan masih bisa dihentikan bila hasilnya tidak sesuai.

AI dapat membantu di tahap ini, misalnya membaca kode lama untuk menyusun penjelasan awal atau merangkum pola pada data ekspor. Hasilnya tetap perlu diperiksa pengembang karena penjelasan yang terdengar meyakinkan bisa keliru.

Sebelum mulai, kumpulkan apa yang sudah Anda pegang: akun yang bisa diakses, berkas ekspor terakhir, daftar fitur yang dipakai sehari-hari, dan orang yang paling paham alurnya. Daftar sederhana ini menunjukkan celah mana yang perlu ditutup lebih dulu.

## Ketergantungan vendor dan pilihan produk jadi

Produk berlangganan menawarkan kecepatan, tetapi alur Anda mengikuti fiturnya, harga mengikuti kebijakannya, dan ekspor data mengikuti yang disediakan. Software custom memberi ruang lebih besar untuk menentukan alur dan kepemilikan, asalkan hal itu diatur sejak awal. Custom tanpa dokumen dan tanpa penyerahan kode justru bisa mengikat lebih erat daripada produk jadi.

Jadi pertanyaan yang tepat bukan hanya produk mana yang dipakai, melainkan apa yang tetap Anda pegang bila hubungan berakhir. Pertimbangan saat menilai mitra dibahas dalam [sepuluh pertanyaan memilih vendor](/blog/memilih-vendor-website), sedangkan pos biaya seperti pemeliharaan dijelaskan di [tulisan tentang biaya software custom](/blog/biaya-pembuatan-software-custom). Jadwal perawatan yang tertulis, seperti dibahas pada [panduan pemeliharaan berkala](/blog/maintenance-website-perusahaan), juga membantu pengembang baru memahami sistem. Untuk bentuk kerja samanya, lihat [layanan software custom](/jasa-software-custom) dan [pilihan platform aplikasi perusahaan](/blog/pembuatan-aplikasi-perusahaan).

## Apa yang perlu tertulis sebelum proyek dimulai

Sebagian besar keterikatan lahir dari hal yang tidak pernah dibicarakan di awal. Sebelum pekerjaan berikutnya disetujui, minta beberapa hal ditulis dengan bahasa biasa. Di mana kode disimpan dan siapa pemilik akunnya. Seberapa sering salinan diperbarui. Format ekspor data dan seberapa cepat disediakan bila diminta. Dokumen apa yang termasuk dalam pekerjaan. Bagaimana serah terima dilakukan bila kerja sama selesai, termasuk masa pendampingan untuk pihak pengganti.

Bicarakan juga bagian yang wajar tetap milik pengembang, misalnya pustaka umum yang dipakai ulang di banyak proyek. Yang penting perusahaan tahu haknya untuk memakai, mengubah, dan memindahkan bagian itu. Kejelasan seperti ini melindungi kedua pihak, sebab pengembang yang baik juga tidak ingin ditahan oleh harapan yang tidak pernah diucapkan.

Bila sistem sudah terlanjur berjalan tanpa kesepakatan tersebut, ajak pembicaraan yang tenang. Jelaskan bahwa perusahaan sedang merapikan rencana keberlangsungan, lalu minta akses dan dokumen secara bertahap. Banyak mitra bersedia membantu bila diminta dengan jelas dan waktunya dihargai, termasuk dibayar untuk pekerjaan dokumentasi. Catat tiap hal yang sudah diterima, uji apakah benar bisa dipakai, dan simpan di tempat yang dapat diakses lebih dari satu orang di kantor.

Jadwalkan juga peninjauan setahun sekali. Orang berganti, layanan pendukung berubah, dan dokumen cepat usang bila tidak disentuh. Dalam peninjauan itu, pasang ulang sistem di server percobaan dengan hanya mengandalkan dokumen yang ada. Setiap langkah yang harus ditanyakan lisan adalah bagian yang perlu dituliskan. Latihan ini memakan waktu, tetapi jauh lebih ringan daripada mempelajarinya saat layanan sedang mati dan pelanggan menunggu.

Hasil peninjauan sebaiknya sampai ke pemilik, bukan berhenti di bagian teknis. Cukup satu lembar: akun apa saja yang dipegang perusahaan, kapan ekspor data terakhir diuji, bagian mana yang hanya dipahami satu orang, dan apa rencana menutupnya. Dengan gambaran itu, anggaran untuk dokumentasi atau perpindahan bisa diputuskan dengan tenang, jauh sebelum keadaan memaksa.

Kembali ke kolom laporan teknisi. Dengan kode di repositori perusahaan, dokumen pemasangan yang ada, dan data yang bisa diunduh, permintaan kecil dapat dikerjakan mitra lama atau mitra lain. Anda memilih berdasarkan mutu kerja, bukan karena tidak ada jalan lain.

Uji hari ini: bisakah seseorang di kantor Anda menunjukkan akun server, salinan kode, dan ekspor data terbaru dalam satu jam? Bila salah satunya tidak ada, mulailah dari sana. [Ajukan konsultasi gratis](/konsultasi) untuk memetakan langkah keluar yang aman dan bertahap.

---

## Sumber

- https://csrc.nist.gov/pubs/sp/800/34/r1/upd1/final
- https://12factor.net/config
- https://spec.openapis.org/oas/latest.html
- https://opensource.org/osd
- https://martinfowler.com/bliki/StranglerFigApplication.html

## Lisensi gambar

CC0, Tidak dicantumkan, https://www.rawpixel.com/image/6034454/lan-cables-plug-in-free-public-domain-cc0-photo
