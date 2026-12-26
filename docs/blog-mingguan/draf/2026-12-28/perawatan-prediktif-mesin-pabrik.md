# 7 Langkah Memulai Perawatan Prediktif Mesin Pabrik dengan AI

- Kata kunci: perawatan prediktif
- Kategori: custom-software
- Ringkasan: Mesin berhenti mendadak membuat jadwal, lembur, dan janji kirim berantakan. Begini cara memulai perawatan berbasis data tanpa membeli semuanya sekaligus.

![Jaringan pipa dan alat ukur industri sebagai gambaran pemantauan kondisi peralatan produksi](../../../../public/images/blog/perawatan-prediktif-mesin-pabrik.jpg)

Bayangkan pukul dua siang di lantai produksi, saat pesanan besar harus berangkat besok pagi. Sebuah mesin utama berhenti. Teknisi membongkar, menemukan bantalan yang aus, lalu baru tahu cadangannya habis. Operator menunggu, bagian gudang menelepon pemasok, dan manajer mulai menyusun kalimat permintaan maaf untuk pelanggan. Cerita seperti ini membuat banyak pemilik pabrik bertanya apakah perawatan prediktif bisa memberi peringatan lebih awal.

Jawabannya: bisa membantu, dengan syarat datanya ada dan orang di pabrik mau menindaklanjuti. Tidak ada alat yang menghapus kerusakan, tetapi ada cara mengurangi jumlah kejutan.

## Biaya yang tidak tertulis di nota bengkel

Nota perbaikan hanya mencatat jasa dan komponen. Sebuah [kajian tentang cara menghitung ekonomi perawatan prediktif](https://nvlpubs.nist.gov/nistpubs/ams/NIST.AMS.100-18.pdf) juga memisahkan biaya tidak langsung seperti waktu henti, pengerjaan ulang, dan penjualan yang hilang. Ia tidak mencatat operator yang dibayar untuk menunggu, bahan setengah jadi yang rusak, lembur untuk mengejar jadwal, atau pengiriman yang dipecah dua kali. Sebuah [laporan penelitian tentang ekonomi perawatan mesin](https://nvlpubs.nist.gov/nistpubs/ams/NIST.AMS.100-34.pdf) yang mensurvei produsen manufaktur diskret di Amerika Serikat menemukan bahwa kelompok yang paling bergantung pada perbaikan setelah rusak berkaitan dengan waktu henti sekitar 3,3 kali lebih besar daripada kelompok yang paling sedikit bergantung pada cara itu.

Angka itu perlu dibaca hati-hati. Jumlah respondennya terbatas, sebagian hasil tidak signifikan secara statistik, dan hubungan tersebut belum tentu sebab akibat. Meski begitu, arahnya cukup masuk akal untuk dijadikan alasan memeriksa catatan pabrik sendiri.

## Beda jadwal rutin dan perawatan prediktif

Perawatan berkala mengganti komponen berdasarkan kalender atau jam kerja. Sederhana dan berguna, tetapi komponen yang masih baik bisa terbuang, sementara yang cepat aus tetap luput. Perawatan berbasis kondisi membaca data seperti getaran, suhu, arus listrik, atau bunyi, lalu memberi tanda ketika polanya menyimpang dari kebiasaan mesin itu.

Model AI berperan saat polanya terlalu halus atau terlalu banyak untuk diawasi manusia. Ia mempelajari kondisi normal, lalu menandai penyimpangan. Ia tidak tahu penyebabnya sebaik teknisi senior, jadi peringatannya adalah ajakan untuk memeriksa, bukan vonis.

## Tujuh langkah memulai perawatan prediktif

Pertama, pilih satu atau dua mesin yang paling menyakitkan bila berhenti. Jangan memasang sensor di seluruh pabrik pada hari pertama.

Kedua, rapikan riwayat kerusakan. Kapan berhenti, bagian mana, berapa lama, apa yang diganti. Catatan yang berserakan di buku teknisi sudah merupakan modal, asalkan dipindahkan ke satu tempat. Kebiasaan satu riwayat untuk satu unit ini sama seperti pada [pengelolaan armada sewa alat berat](/blog/software-rental-alat-berat).

Ketiga, tentukan tanda yang masuk akal untuk diukur bersama teknisi. Motor mungkin perlu getaran dan suhu, pompa mungkin perlu tekanan dan arus.

Keempat, periksa apa yang sudah tersedia. Sebagian pengendali mesin sudah menyimpan data yang belum pernah diambil siapa pun. Bila perlu sensor tambahan, pasang secukupnya.

Kelima, mulai dengan batas sederhana sebelum model yang rumit. Peringatan saat suhu melewati batas selama beberapa menit sering sudah memberi manfaat, seperti pendekatan pada [sistem pemantauan suhu rantai dingin](/blog/monitoring-suhu-cold-chain).

Keenam, tentukan siapa menerima peringatan, dalam berapa lama harus diperiksa, dan bagaimana hasilnya dicatat. Peringatan tanpa pemilik akan diabaikan dalam dua minggu.

Ketujuh, bandingkan dengan kondisi awal setelah beberapa bulan: jam henti tak terencana, jumlah peringatan yang benar, dan jumlah peringatan palsu.

Masih ragu mesin mana yang layak jadi percobaan? Anda bisa [mendiskusikannya lebih dulu lewat konsultasi](/konsultasi) sebelum membeli perangkat apa pun.

## Data yang dibutuhkan perawatan prediktif

Tantangan terbesar biasanya bukan modelnya. Kerusakan berat jarang terjadi, sehingga contoh untuk dipelajari sedikit. Jam operasi mesin juga sering tidak tercatat rapi, padahal tanpa itu sulit membedakan mesin yang rusak karena tua dari yang rusak karena salah pakai. Di usaha sewa alat berat, misalnya, terasa betapa pentingnya [pencatatan jam kerja yang bisa dipercaya](/blog/pencatatan-jam-kerja-alat-berat).

Karena itu, bulan-bulan pertama sebaiknya dianggap masa mengumpulkan bukti. Teknisi memberi label pada setiap peringatan: benar, keliru, atau belum jelas. Label inilah yang membuat sistem makin sesuai dengan mesin Anda.

Risiko dari keputusan berbasis AI juga perlu dikelola. Ada [kerangka manajemen risiko AI yang bersifat sukarela](https://www.nist.gov/itl/ai-risk-management-framework) untuk membantu organisasi menilai keandalan sistem. Untuk pabrik, terjemahan praktisnya: jangan menghapus jadwal perawatan keselamatan hanya karena model belum memberi peringatan.

## Kapan sistem khusus lebih masuk akal

Perangkat pemantau siap pakai dapat cocok untuk mesin umum dengan sensor dari pabrikan yang sama. Kesulitan muncul ketika pabrik punya mesin beragam usia, riwayat kerusakan di lembar kerja, gudang komponen di aplikasi lain, dan jadwal produksi di tempat berbeda. Peringatan baru bernilai bila langsung membuat tugas untuk teknisi, mengecek stok komponen, dan terlihat oleh penjadwal produksi.

Sistem yang dibuat sesuai alur dapat menyambungkan semuanya tanpa memaksa pabrik mengganti mesin atau aplikasi yang masih berfungsi. Anda dapat melihat [contoh software custom yang sering dibuat perusahaan](/blog/contoh-software-custom-perusahaan) atau membaca [layanan pembuatan sistem dan integrasi AI](/jasa-software-custom).

## Peran orang di balik setiap peringatan

Sistem secanggih apa pun akan diabaikan bila teknisi merasa sedang diawasi atau digantikan. Jelaskan sejak awal bahwa peringatan dipakai untuk mengatur pekerjaan, bukan mencari siapa yang salah. Mintalah teknisi senior ikut menentukan tanda apa yang perlu diperhatikan, karena mereka mengenal bunyi dan kebiasaan tiap mesin yang tidak tertulis di buku panduan.

Buat tampilannya sesederhana mungkin. Di lantai produksi, orang perlu tahu mesin mana, gejalanya apa, sejak kapan, dan apa yang sebaiknya diperiksa. Grafik rumit boleh disediakan untuk analisis, tetapi bukan untuk layar pertama yang dibuka sambil memakai sarung tangan.

Manajemen juga punya bagian. Bila peringatan meminta mesin diperiksa satu jam tetapi target harian selalu didahulukan, tim akan belajar bahwa peringatan tidak penting. Sepakati jendela pemeriksaan, misalnya saat pergantian giliran atau pembersihan, dan tentukan siapa yang berwenang menghentikan mesin bila tandanya berat. Tinjau bersama setiap bulan: peringatan mana yang berguna, mana yang mengganggu, dan kerusakan mana yang lolos tanpa tanda. Kerusakan yang lolos justru paling berharga untuk dipelajari, karena menunjukkan data apa yang belum diukur.

Terakhir, hitung manfaat dengan jujur. Kalau setelah beberapa bulan jam henti tidak berubah dan peringatan palsu banyak, hentikan atau ubah pendekatannya sebelum diperluas. Percobaan kecil ada gunanya justru karena bisa dikoreksi tanpa kerugian besar.

Sekarang ulangi adegan pukul dua siang tadi. Beberapa hari sebelumnya, getaran motor mulai naik. Teknisi menerima tugas, memeriksa saat pergantian giliran, dan memesan bantalan sebelum stok habis. Tidak semua kerusakan akan tertangkap seperti ini, tetapi setiap kejutan yang berubah menjadi pekerjaan terjadwal mengurangi tekanan pada seluruh pabrik.

Coba uji besok pagi: dapatkah tim Anda menyebutkan tiga mesin dengan jam henti terbanyak selama enam bulan terakhir beserta penyebabnya? Jika jawabannya masih perkiraan, mulailah dari sana. [Ajukan konsultasi gratis](/konsultasi) untuk menyusun percobaan pertama yang kecil dan terukur.

---

## Sumber

- https://nvlpubs.nist.gov/nistpubs/ams/NIST.AMS.100-18.pdf
- https://nvlpubs.nist.gov/nistpubs/ams/NIST.AMS.100-34.pdf
- https://www.nist.gov/itl/ai-risk-management-framework

## Lisensi gambar

CC0, Tidak dicantumkan, https://www.rawpixel.com/image/5969682/industrial-machinery
