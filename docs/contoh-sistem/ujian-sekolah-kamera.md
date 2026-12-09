# Usulan contoh konsep #7: Aplikasi ujian sekolah dengan kamera aktif

Status: **usulan, belum ada kode.** Menunggu persetujuan pemilik (alur: usulan, persetujuan, implementasi, tes, tanpa deploy tanpa izin).
Dibuat 9 Des 2026. Mengikuti bentuk 6 contoh yang sudah ada di `/contoh-sistem` dan gaya tulis pendek dan santai.

## Batas konsep ini (supaya jujur)

- Kamera dipakai untuk **pratinjau di layar siswa dan foto berkala**. Sistem **tidak** menyatakan siswa menyontek, dan tidak ada klaim pengenalan wajah atau AI. Sistem mencatat, guru yang menilai.
- Yang bisa dirancang sendirian dengan teknologi browser biasa: kamera menyala, foto berkala, deteksi pindah tab, keluar layar penuh, dan kamera terputus.
- Foto siswa adalah data pribadi, dan banyak siswa masih anak-anak. Ini ditulis terbuka di FAQ.

## Isi halaman (siap dimasukkan ke baris `software_examples`)

| Kolom | Isi |
|---|---|
| title | Aplikasi Ujian Online Sekolah dengan Kamera |
| slug | `ujian-sekolah-kamera` |
| category | Pendidikan (kategori baru; lihat pertanyaan 2) |
| keyword | aplikasi ujian online sekolah |
| seo_title | Aplikasi Ujian Online Sekolah dengan Kamera |
| seo_description | Contoh konsep aplikasi ujian online sekolah dari ExodineWeb: soal acak, timer, kamera aktif, dan catatan kejadian untuk ditinjau guru. |
| card_summary | Siswa ujian di browser dengan kamera aktif. Guru meninjau catatan kejadian, bukan menebak-nebak. |
| about | Ini aplikasi web untuk ujian di sekolah, dikerjakan lewat browser. Selama ujian, kamera siswa menyala dan sistem mencatat kejadian seperti pindah tab. Sistem hanya mencatat. Yang memutuskan tetap guru. |
| problem | Ujian di lab komputer butuh banyak pengawas, dan ujian dari rumah hampir tidak bisa diawasi. Guru juga repot memeriksa dan merekap nilai satu per satu. |
| suitable_for | Sekolah yang ingin ujian berbasis komputer, atau punya banyak kelas yang diuji bersamaan. |
| mockup | `exam` (ilustrasi baru, lihat di bawah) |

**Tiga langkah**
1. **Susun ujian.** Guru memasukkan soal, durasi, dan jadwal. Urutan soal bisa diacak.
2. **Siswa mengerjakan.** Siswa menyalakan kamera, lalu menjawab. Jawaban tersimpan otomatis.
3. **Guru meninjau.** Guru melihat nilai dan catatan kejadian, lalu memutuskan siapa yang perlu ditanya.

**Lima fitur**
1. **Bank soal dan acak urutan.** Soal dikelompokkan per mata pelajaran. Urutan soal dan pilihan jawaban bisa diacak per siswa. Pilihan ganda dinilai otomatis, uraian diperiksa guru.
2. **Kamera aktif selama ujian.** Siswa menyalakan kamera sebelum mulai, dan pratinjaunya tampil di layar. Sistem mengambil foto berkala, selang waktunya diatur sekolah. Kamera yang mati di tengah ujian ikut tercatat.
3. **Catatan kejadian.** Pindah tab, keluar dari layar penuh, atau kamera terputus dicatat beserta jamnya. Catatan itu bukan vonis. Guru yang menilai.
4. **Ruang pantau guru.** Guru melihat siapa yang belum mulai, sedang mengerjakan, atau selesai. Siswa yang kena masalah teknis bisa dibantu tanpa mengganggu yang lain.
5. **Nilai dan rekap.** Nilai pilihan ganda keluar otomatis. Guru menambah nilai uraian, lalu mengunduh rekap kelas.

**Tiga FAQ**
1. **Apakah sistem bisa mendeteksi contekan?** Tidak. Sistem mencatat kejadian dan menyimpan foto berkala. Guru yang menilai. Kamera juga tidak menangkap semua hal.
2. **Bagaimana dengan foto siswa?** Foto siswa adalah data pribadi, dan banyak siswa masih anak-anak. Sekolah perlu meminta izin orang tua atau wali dan menentukan berapa lama foto disimpan. Penghapusan otomatis setelah batas itu bisa dirancang. Foto juga memakan ruang simpan, jadi biaya server naik bila ujiannya banyak.
3. **Perangkat apa yang dibutuhkan?** Perangkat siswa perlu kamera dan koneksi internet yang stabil. Jaringan sekolah dan jumlah siswa yang ujian bersamaan diuji dulu sebelum dipakai.

## Tiga ilustrasi layar (data rekaan, label "Ilustrasi · data contoh")

1. **Layar siswa.** Bar atas "Ujian Matematika Kelas 9" dengan sisa waktu. Kartu soal 12 dari 40 dengan empat pilihan. Kotak kamera kecil di pojok kanan atas berisi siluet dan titik hijau "Kamera aktif". Deretan nomor soal bawah: dijawab, ragu, belum.
2. **Ruang pantau guru.** Kisi 12 siswa dengan inisial saja (tanpa nama lengkap) dan status: mengerjakan, selesai, belum mulai. Satu chip kuning "Kamera terputus". Ringkasan di atas: berapa yang mengerjakan, selesai, belum mulai.
3. **Tinjau kejadian.** Satu siswa, daftar kejadian dengan jam (pindah tab 3 detik, keluar layar penuh, kamera terputus 12 detik), deretan foto berkala berupa siluet, tombol "Tandai aman" dan "Tanyakan ke siswa".

Warna tema: teal, supaya beda dari 6 ilustrasi lain. Tanpa wajah asli, tanpa logo sekolah, tanpa nama sekolah.

## Rencana implementasi (bila disetujui)

- Migrasi baru menambah baris ke-7 dengan `is_published = false`, jadi tidak langsung tayang. Pemilik menerbitkannya dari admin.
- Ilustrasi `resources/views/partials/public/mockups/exam.blade.php` dan `exam` di daftar `SoftwareExample::MOCKUPS`.
- Tes yang ada menghitung tepat 6 contoh (daftar slug, jumlah kartu, urutan kategori). Semuanya diperbarui menjadi 7 dan ditambah tes untuk halaman baru.
- Cek tampilan desktop dan ponsel, label "Contoh konsep, bukan proyek klien" tampil.
- Tidak ada deploy. Migrasi baru di server mengikuti DEPLOY.md (cadangkan database dulu).

## Butuh konfirmasi pemilik

1. Anda mau menawarkan fitur kamera? Catatan lama Anda menghindari analisis kamera yang rumit. Konsep ini hanya foto berkala dan catatan kejadian, tanpa AI.
2. Kategori baru "Pendidikan", atau masuk "SDM dan Administrasi"?
3. Targetnya sekolah saja, atau juga bimbel dan lembaga kursus? Anda lebih suka klien kantor yang bayarannya besar.
4. Siap menjawab pertanyaan privasi dari sekolah dan orang tua (izin foto, lama penyimpanan)?

AUDIT SELESAI — MENUNGGU PERSETUJUAN
