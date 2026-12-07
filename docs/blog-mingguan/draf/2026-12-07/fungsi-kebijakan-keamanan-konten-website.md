# 5 Fungsi Kebijakan Keamanan Konten pada Website Perusahaan

- **Kata kunci:** kebijakan keamanan konten
- **Kategori:** website-korporat
- **Slug:** `fungsi-kebijakan-keamanan-konten-website`
- **Rencana terbit:** 2026-12-07 07:00:00
- **Judul SEO:** 5 Fungsi Kebijakan Keamanan Konten pada Website
- **Deskripsi SEO:** Kenali 5 fungsi kebijakan keamanan konten untuk website perusahaan: membatasi sumber, mengatur skrip, menahan penyematan, menaikkan ke https, dan uji bertahap.

> Satu baris pengaturan dapat membatasi skrip dan sumber daya yang boleh dimuat website Anda. Kenali lima fungsi kebijakan keamanan konten dan cara mengujinya dengan aman.

![Ilustrasi abstrak gerbang dengan daftar tamu yang hanya meloloskan kotak berlabel dikenal, melambangkan pembatasan sumber konten halaman web](../../../../public/images/blog/fungsi-kebijakan-keamanan-konten-website.jpg)

---

Bayangkan tim pemasaran sebuah perusahaan menempelkan potongan kode dari penyedia layanan statistik ke halaman utama website. Beberapa bulan kemudian, penyedia itu mengubah isi kodenya, atau ada pihak lain yang berhasil menyelipkan skrip tambahan ke halaman. Pengunjung membuka website seperti biasa, tanpa tahu bahwa ada kode asing yang ikut berjalan di peramban mereka. Salah satu cara membatasi kejadian seperti ini adalah kebijakan keamanan konten, sebuah aturan yang disampaikan website kepada peramban tentang apa saja yang boleh dimuat dan dijalankan.

Dokumentasi pengembang web yang disusun komunitas terbuka menggambarkannya sebagai serangkaian instruksi dari website kepada peramban untuk membatasi hal-hal yang boleh dilakukan oleh kode di dalam halaman. Fungsi utamanya adalah mengendalikan sumber daya yang boleh dimuat oleh sebuah dokumen, terutama skrip. Untuk pemilik dan manajer, Anda tidak perlu menulis aturannya sendiri. Namun memahami lima fungsi berikut membantu Anda mengajukan pertanyaan yang tepat kepada tim teknis.

**Daftar isi:**

- Membatasi asal sumber daya
- Mengatur skrip di dalam halaman
- Menahan penyematan di situs lain
- Menaikkan permintaan ke https
- Menguji bertahap sebelum diberlakukan

## Membatasi Asal Sumber Daya dengan Kebijakan Keamanan Konten

Fungsi pertama adalah menetapkan dari mana saja gambar, skrip, gaya tampilan, dan berkas lain boleh dimuat. [Panduan kebijakan keamanan konten](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP) memberi contoh aturan sederhana: sumber bawaan hanya dari alamat yang sama dengan dokumen, ditambah gambar yang boleh juga berasal dari satu alamat lain yang disebutkan. Aturan bawaan itu menjadi cadangan bagi semua jenis sumber daya yang tidak diatur secara khusus.

Mengapa ini penting bagi website perusahaan? Karena website biasanya memuat banyak hal dari luar: font, peta, kolom komentar, alat statistik, hingga video. Setiap alamat tambahan adalah pihak lain yang ikut memengaruhi halaman Anda. Dengan kebijakan yang tertulis, daftar pihak yang diizinkan menjadi jelas dan bisa ditinjau, tidak tersebar di kode yang sulit dilacak oleh tim non-teknis.

Pertanyaan yang bisa Anda ajukan: "Daftar alamat luar apa saja yang boleh dimuat website kita, dan siapa yang menyetujui penambahannya?" Jika jawabannya belum ada, menyusun daftar itu sendiri sudah merupakan hasil yang berguna, sejalan dengan semangat [daftar periksa keamanan website perusahaan](https://exodineweb.com/blog/keamanan-website-perusahaan).

## Mengatur Skrip di Dalam Halaman

Fungsi kedua berkaitan dengan serangan penyisipan skrip lintas situs, yaitu keadaan ketika penyerang berhasil menjalankan kodenya di dalam website target. Dokumentasi yang sama menjelaskan bahwa kode itu kemudian dapat melakukan apa pun yang dapat dilakukan kode milik website, termasuk membaca atau mengubah isi halaman, mengakses penyimpanan lokal, dan mengirim permintaan atas nama pengguna. Cara utama mencegahnya adalah membersihkan masukan yang tidak tepercaya, dan kebijakan ini berperan sebagai lapisan pertahanan tambahan bila pembersihan itu gagal.

Caranya, kebijakan dapat melarang skrip yang ditulis langsung di dalam halaman dan hanya mengizinkan skrip yang membawa tanda khusus. Dokumentasi menyebut dua tanda: nonce, yaitu nilai acak yang dibuat server untuk setiap tanggapan, dan hash, yaitu sidik jari dari isi skrip. Pendekatan berbasis keduanya disebut sebagai praktik yang dianjurkan, dan dinamai kebijakan ketat. Dokumentasi itu juga menyarankan agar kata kunci yang melonggarkan larangan skrip dalam halaman dihindari, karena menghilangkan sebagian besar tujuan kebijakan ini.

Bagi tim teknis, ini berarti ada pekerjaan merapikan. Skrip yang selama ini diselipkan di sana-sini perlu dipindahkan ke berkas tersendiri atau diberi tanda. Itu investasi, bukan beban. Setelah selesai, website punya pagar yang jelas terhadap kode yang tidak dikenal, dan pembaruan website di masa depan lebih tertata. Jenis pekerjaan ini biasanya masuk akal untuk dijadwalkan bersama [perawatan rutin website](https://exodineweb.com/blog/maintenance-website-perusahaan).

## Menahan Penyematan Halaman di Situs Lain

Fungsi ketiga mengatur siapa yang boleh menyematkan halaman Anda ke dalam halaman lain. Dokumentasi pengembang web menjelaskan bahwa instruksi pengaturan pihak yang dapat menanam dokumen ini merupakan perlindungan efektif terhadap pembajakan klik, yaitu serangan yang bergantung pada penyematan website target di dalam situs yang dikuasai penyerang. Kecuali website Anda memang perlu disematkan, nilai yang dianjurkan adalah tidak mengizinkan siapa pun.

Contoh sehari-hari: halaman portal klien atau halaman persetujuan dokumen. Jika halaman semacam itu bisa dibuka di dalam bingkai situs lain, pengunjung berpotensi diarahkan menekan tombol tanpa sadar. Dengan aturan penyematan yang tepat, peramban menolak menampilkan halaman Anda di dalam bingkai milik pihak lain. Dokumentasi itu menyebut instruksi ini sebagai pengganti yang lebih fleksibel bagi pengaturan header lama untuk keperluan yang sama.

Tentu ada pengecualian. Jika mitra Anda memang menyematkan formulir atau peta dari website Anda, tim perlu mendaftar alamat mitra tersebut secara eksplisit. Pertanyaan manajerialnya: siapa saja yang kami izinkan menampilkan halaman kami, dan apakah daftar itu masih berlaku?

## Menaikkan Permintaan Tidak Aman ke https

Fungsi keempat berhubungan dengan koneksi aman. Saat sebuah website dipindahkan ke https, sering ada sisa alamat lama yang masih berawalan http di dalam halaman, misalnya gambar atau skrip yang dipanggil lewat alamat lama. Dokumentasi pengembang web menyebut kondisi ini konten campuran, dan menyatakan bahwa keberadaan sumber daya yang tidak aman sangat melemahkan perlindungan https. Solusi ideal adalah memuat semua sumber daya lewat https.

Namun, merombak setiap alamat di arsip konten yang besar bisa sulit. Untuk itu tersedia instruksi yang meminta peramban menaikkan permintaan tidak aman menjadi https secara otomatis. Instruksi ini tidak membutuhkan nilai apa pun; cukup disebutkan namanya. Bagi perusahaan dengan website yang sudah bertahun-tahun dan penuh artikel lama, ini membantu menutup celah tanpa harus membongkar seluruh isi sekaligus. Tim yang menangani [pengembangan website](https://exodineweb.com/jasa-web-development) biasanya dapat menilai seberapa banyak sisa alamat lama yang perlu dibereskan.

## Menguji Kebijakan Keamanan Konten Secara Bertahap

Fungsi kelima mungkin yang paling relevan bagi manajer: kebijakan ini dapat diuji tanpa langsung memberlakukannya. Dokumentasi tadi menjelaskan mode hanya-laporan. Kebijakan tidak ditegakkan, tetapi setiap pelanggaran dikirim ke alamat penampung laporan yang ditentukan. Mode ini juga bisa dipakai untuk menguji revisi kebijakan di masa depan tanpa memberlakukannya. Jika kedua jenis instruksi hadir bersamaan, yang satu ditegakkan dan yang lain hanya menghasilkan laporan.

Alurnya masuk akal untuk proyek nyata. Tim menyusun kebijakan awal, menjalankannya dalam mode laporan selama beberapa minggu, lalu membaca laporan untuk melihat bagian website mana yang melanggar, misalnya skrip pihak ketiga yang baru diketahui. Setelah daftar pelanggaran bersih atau sudah dimaklumi, kebijakan diberlakukan penuh. Cara bertahap ini menghindari situasi di mana fitur tiba-tiba berhenti bekerja sehari setelah aturan baru dipasang.

Perlu dicatat bahwa kebijakan bukan pengganti langkah keamanan lain seperti pembersihan masukan, pembaruan rutin, dan pengaturan wewenang. Ia melapisi, bukan menggantikan. Itulah sebabnya pembahasannya sebaiknya menjadi bagian dari rencana keamanan yang lebih besar.

## Dari Adegan Awal ke Aturan yang Tertulis

Kembali ke tim pemasaran yang menempelkan kode statistik. Dengan kebijakan keamanan konten, alamat penyedia statistik itu tercantum eksplisit dalam daftar yang diizinkan. Bila ada skrip asing yang ikut muncul dari alamat lain, peramban menolaknya dan melaporkannya. Tim teknis mendapat sinyal, manajemen mendapat bahan diskusi, dan pengunjung tetap membuka website dengan tenang.

Tiga pertanyaan untuk diuji di perusahaan Anda: apakah website kita sudah menyertakan kebijakan semacam ini, dan jika sudah, apakah masih dalam mode laporan atau sudah ditegakkan? Siapa yang menyetujui penambahan alamat luar? Dan kapan terakhir kali laporan pelanggaran dibaca? Jawabannya menunjukkan seberapa terkendali website Anda sebagai aset perusahaan.

Jika Anda ingin website yang tertata dari sisi keamanan sekaligus tampilan, kami siap berdiskusi lewat [konsultasi gratis](https://exodineweb.com/konsultasi). Anda juga dapat melihat contoh pekerjaan kami di halaman [portofolio](https://exodineweb.com/portfolio). Tanyakan apa pun yang ingin Anda pahami lebih dulu sebelum memutuskan.

---

## Sumber dan lisensi gambar

- Sumber angka dan fakta: <https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP>
- Gambar: `public/images/blog/fungsi-kebijakan-keamanan-konten-website.jpg`, karya sendiri (ilustrasi dibuat dengan skrip Python Pillow), lisensi Karya sendiri.
