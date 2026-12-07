# 5 Pengaturan Cookie yang Perlu Dipahami Pemilik Website Perusahaan

- **Kata kunci:** pengaturan cookie
- **Kategori:** tips-website
- **Slug:** `pengaturan-cookie-website-perusahaan`
- **Rencana terbit:** 2026-12-07 07:00:00
- **Judul SEO:** 5 Pengaturan Cookie yang Perlu Dipahami Pemilik Website
- **Deskripsi SEO:** Kenali 5 pengaturan cookie untuk website perusahaan: masa berlaku, Secure, HttpOnly, SameSite, dan cakupan, lengkap dengan pertanyaan untuk tim teknis.

> Cookie menjaga pengunjung tetap masuk, tetapi salah atur bisa membuka celah. Kenali lima pengaturan cookie yang layak Anda tanyakan kepada tim teknis website.

![Ilustrasi abstrak kepingan kecil berlapis perisai yang melambangkan penyimpanan data sesi pengunjung di peramban dengan aman](../../../../public/images/blog/pengaturan-cookie-website-perusahaan.jpg)

---

Bayangkan sebuah perusahaan jasa memiliki area klien di website: klien masuk, melihat status proyek, lalu mengunduh dokumen. Suatu hari tim pemasaran menambahkan komponen pihak ketiga ke halaman yang sama, dan beberapa klien mengeluh tiba-tiba keluar sendiri dari akunnya. Tidak ada yang rusak di server. Penyebabnya ada pada sebuah detail kecil yang jarang dibicarakan di ruang rapat: pengaturan cookie. Detail ini menentukan siapa yang boleh membaca dan mengirim data sesi pengunjung Anda.

Cookie adalah potongan data kecil yang disimpan peramban atas perintah server, lalu dikirim kembali pada permintaan berikutnya. Dokumentasi pengembang web yang disusun komunitas terbuka menyebut kegunaannya yang paling umum: mengelola sesi masuk, menyimpan preferensi pengguna, dan pelacakan. Untuk perusahaan, yang paling penting adalah yang pertama, karena cookie sesi sering menjadi kunci yang membuktikan bahwa seseorang sudah masuk. Berikut lima pengaturan yang layak Anda ketahui.

**Daftar isi:**

- Masa berlaku
- Secure: hanya lewat jalur aman
- HttpOnly: tertutup bagi skrip
- SameSite: kapan cookie ikut terkirim
- Cakupan: ke mana cookie dikirim

## Masa Berlaku: Pengaturan Cookie yang Menentukan Berapa Lama Sesi Hidup

Pengaturan pertama adalah berapa lama cookie bertahan. Menurut [panduan cookie pada dokumentasi pengembang web](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Cookies), cookie tanpa batas waktu disebut cookie sesi, dan dihapus ketika sesi peramban berakhir. Namun, panduan itu juga mencatat bahwa peramban sendiri yang menentukan kapan sesi berakhir, dan sebagian peramban memulihkan sesi saat dibuka kembali sehingga cookie sesi bisa bertahan lebih lama dari perkiraan.

Cookie permanen memakai dua atribut: tanggal kedaluwarsa atau lama hidup dalam hitungan detik. Dokumentasi tersebut menjelaskan bahwa lama hidup dalam detik cenderung lebih sedikit menimbulkan kesalahan, dan didahulukan bila keduanya diisi. Alasannya, tanggal kedaluwarsa dihitung relatif terhadap jam di perangkat pengunjung, sehingga selisih waktu antara server dan perangkat dapat menimbulkan perilaku yang tidak sesuai harapan.

Pertanyaan bisnisnya sederhana: berapa lama pengguna boleh dibiarkan masuk tanpa mengetik kata sandi lagi? Untuk aplikasi internal yang memuat data sensitif, biasanya sesi dibuat lebih singkat. Untuk area klien yang lebih santai, sesi bisa lebih panjang. Angkanya adalah keputusan manajemen, sementara tim teknis menerjemahkannya menjadi pengaturan cookie yang tepat.

## Secure: Hanya Dikirim Lewat Koneksi Terenkripsi

Pengaturan kedua adalah penanda Secure. Dokumentasi yang sama menjelaskan bahwa cookie bertanda ini hanya dikirim ke server melalui permintaan terenkripsi (https), dan tidak pernah dikirim lewat koneksi biasa, sehingga pihak yang menyadap jaringan tidak mudah mengambilnya. Situs yang masih beralamat http bahkan tidak dapat menetapkan cookie dengan penanda ini.

Ini mengapa pembahasan tentang cookie terkait erat dengan koneksi aman pada website. Jika pengunjung sempat membuka halaman lewat jaringan umum di kafe atau bandara, cookie sesi yang tidak bertanda Secure berpeluang ikut terkirim tanpa perlindungan. Dokumentasi itu mengingatkan agar penanda ini tidak dianggap menyelesaikan segala hal: orang yang dapat mengakses penyimpanan di perangkat pengunjung tetap dapat membaca isi cookie.

Pertanyaan untuk tim teknis: "Apakah cookie sesi di website dan aplikasi kita bertanda Secure?" Peramban modern memungkinkan Anda melihat cookie sebuah situs lewat alat pengembang, sehingga tim bisa menunjukkannya dalam beberapa menit. Aspek pemeliharaan semacam ini idealnya masuk ke [jadwal perawatan rutin website perusahaan](https://exodineweb.com/blog/maintenance-website-perusahaan).

## HttpOnly: Tidak Bisa Dibaca oleh Skrip di Halaman

Pengaturan ketiga adalah penanda HttpOnly. Cookie dengan penanda ini tidak dapat dibaca oleh JavaScript di halaman; ia hanya dibaca ketika dikirim ke server. Menurut dokumentasi yang sama, cookie yang menjaga sesi pengguna semestinya memakai penanda ini, karena membiarkannya terbuka bagi JavaScript tidak aman. Langkah ini membantu menahan dampak serangan penyisipan skrip lintas situs.

Mari kembali ke perusahaan jasa di awal. Misalkan salah satu komponen pihak ketiga di halaman klien ternyata memuat skrip yang tidak semestinya. Jika cookie sesi bisa dibaca skrip, kunci akses klien berada dalam jangkauan skrip itu. Dengan penanda HttpOnly, skrip tidak bisa membacanya, sehingga luas dampaknya lebih terbatas. Tentu saja ini bukan pagar tunggal. Bacaan tentang [keamanan website perusahaan](https://exodineweb.com/blog/keamanan-website-perusahaan) menjelaskan lapisan lain yang perlu dipikirkan bersama.

Penanda ini juga punya konsekuensi bagi pengembang: karena skrip tidak dapat mengubah cookie tersebut, perubahan harus dilakukan lewat server. Itu wajar, dan sebaiknya diterima sebagai keputusan rancangan sejak awal agar tidak menjadi kejutan di tengah proyek.

## SameSite: Kapan Cookie Ikut Terkirim

Pengaturan keempat inilah yang kemungkinan besar terkait dengan cerita klien yang keluar sendiri tadi. SameSite mengatur apakah cookie dikirim pada permintaan lintas situs, yaitu permintaan dari situs lain atau dari konten pihak ketiga yang tertanam. Dokumentasi pengembang web menyebut tiga nilai: Strict, Lax, dan None.

- **Strict:** cookie hanya dikirim bila permintaan berasal dari situs yang sama.
- **Lax:** cookie juga dikirim saat pengunjung tiba di situs Anda lewat tautan dari situs lain.
- **None:** cookie dikirim pada semua permintaan, termasuk lintas situs, dan wajib disertai penanda Secure.

Dokumentasi itu menambahkan bahwa bila atribut ini tidak ditetapkan, sebagian peramban memperlakukannya seperti Lax. Artinya, hasil di layar pengunjung bisa berbeda antarperamban jika tim tidak menetapkannya secara eksplisit. Pengaturan ini juga membantu mengurangi kebocoran informasi dan memberi sebagian perlindungan terhadap pemalsuan permintaan lintas situs.

Dalam konteks perusahaan, tanyakan: apakah ada bagian website yang memang perlu tertanam di situs lain, misalnya formulir atau portal yang dibuka dari halaman mitra? Jika tidak, nilai yang lebih ketat biasanya lebih sesuai. Jika ya, tim teknis perlu menimbang nilai yang membuat fitur itu tetap berjalan tanpa membuka lebih banyak dari yang dibutuhkan.

## Cakupan: Ke Mana Cookie Boleh Dikirim

Pengaturan kelima adalah cakupan, yaitu atribut Domain dan Path. Domain menentukan server mana yang menerima cookie, dan Path menentukan bagian alamat mana yang disertakan. Dokumentasi yang sama menjelaskan bahwa jika Domain diisi, cookie ikut dikirim ke subdomain; jika tidak, cookie hanya milik alamat yang menetapkannya. Untuk perusahaan yang memiliki beberapa subdomain, misalnya satu untuk website utama dan satu untuk aplikasi, keputusan ini berpengaruh pada siapa saja yang bisa menerima cookie sesi Anda.

Ada pula awalan nama yang membantu memastikan aturan ketat. Cookie berawalan khusus mengharuskan penanda Secure dan, pada varian yang lebih ketat, melarang atribut Domain serta mewajibkan Path berupa garis miring. Dokumentasi itu menggambarkan hasilnya sebagai cookie yang sedekat mungkin memperlakukan satu alamat sebagai batas keamanan. Pilihan ini biasanya dipakai untuk cookie yang paling penting.

Satu hal lagi dari dokumentasi tersebut yang layak dicatat: jika situs mengautentikasi pengguna, cookie sesi sebaiknya dibuat ulang dan dikirim kembali setiap kali pengguna masuk. Langkah itu membantu mencegah penyerang memakai ulang sesi yang sudah ada. Ini pertanyaan teknis, tetapi dampaknya terasa pada keamanan area klien Anda.

## Cara Menguji Pengaturan Cookie di Website Anda Sendiri

Anda tidak perlu menjadi pengembang untuk memulai. Buka website atau aplikasi Anda di peramban, masuk dengan akun uji, lalu minta tim teknis menampilkan daftar cookie melalui alat pengembang di peramban. Untuk tiap cookie, lihat lima hal tadi: masa berlaku, apakah bertanda Secure, apakah bertanda HttpOnly, nilai SameSite, dan cakupan domain serta path.

Perhatikan juga cookie dari pihak ketiga, misalnya dari komponen yang ditempelkan tim pemasaran. Dokumentasi pengembang web mencatat bahwa sebagian peramban memblokir cookie pihak ketiga secara bawaan, dan pembatasan semacam itu dapat membuat sejumlah komponen tidak berfungsi seperti dimaksud. Karena itu, mengurangi ketergantungan pada cookie pihak ketiga adalah langkah yang masuk akal untuk jangka panjang.

Setelah memeriksa, catat hasilnya dalam satu halaman sederhana. Berikan kepada tim teknis sebagai dasar diskusi: mana yang sudah sesuai kebutuhan bisnis, mana yang perlu disesuaikan. Jika Anda ingin ditemani menilai website atau merancang area klien yang lebih tertata, tim kami siap membantu lewat [konsultasi gratis](https://exodineweb.com/konsultasi). Gambaran layanan kami ada di halaman [jasa pengembangan website](https://exodineweb.com/jasa-web-development), dan Anda bebas mengajukan pertanyaan apa pun sebelum memutuskan.

---

## Sumber dan lisensi gambar

- Sumber angka dan fakta: <https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Cookies>
- Gambar: `public/images/blog/pengaturan-cookie-website-perusahaan.jpg`, karya sendiri (ilustrasi dibuat dengan skrip Python Pillow), lisensi Karya sendiri.
