<figure data-shot>
    @include('partials.public.mockups.screens.exam')
    <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Layar siswa: soal, sisa waktu, dan kamera yang menyala.</figcaption>
</figure>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <figure data-shot>
        <div class="stage stage--exam stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="phone">
                    <div class="phone__screen">
                        <div class="phone__status"><span>10.19</span><span>Pantau ujian</span></div>
                        <div class="pad stack">
                            <div><p style="font-size:1.3em;font-weight:700;line-height:1.3">Matematika &middot; 9B</p><p class="muted">Sisa waktu 38:12</p></div>
                            <div class="row" style="gap:.4em;flex-wrap:wrap"><span class="chip chip--ok">26 mengerjakan</span><span class="chip">3 selesai</span><span class="chip chip--warn">1 perlu dicek</span></div>
                            <div class="ex-tiles">
                                <div class="ex-tile"><div class="ex-shot"></div><b>Aldi R.</b><span class="chip chip--ok">Mengerjakan</span></div>
                                <div class="ex-tile ex-tile--warn"><div class="ex-shot"></div><b>Rani P.</b><span class="chip chip--warn">Pindah tab 2x</span></div>
                                <div class="ex-tile"><div class="ex-shot"></div><b>Sinta M.</b><span class="chip chip--ok">Mengerjakan</span></div>
                                <div class="ex-tile"><div class="ex-shot"></div><b>Budi K.</b><span class="chip chip--warn">Kamera putus</span></div>
                                <div class="ex-tile"><div class="ex-shot"></div><b>Dewi A.</b><span class="chip">Selesai</span></div>
                                <div class="ex-tile"><div class="ex-shot"></div><b>Eko T.</b><span class="chip chip--ok">Mengerjakan</span></div>
                            </div>
                            <span class="btn btn--wide">Lihat semua siswa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Guru memantau kelas dari ponsel. Siswa yang perlu dicek diberi tanda.</figcaption>
    </figure>

    <figure data-shot>
        <div class="stage stage--exam stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="win">
                    <div class="head"><div><h4>Tinjau kejadian</h4><small>Rani P. &middot; Matematika 9B</small></div><span class="chip chip--warn">3 kejadian</span></div>
                    <div class="pad stack">
                        <ul class="line">
                            <li><span class="node node--now"></span><div style="flex:1"><div class="row row--between"><b>Pindah tab</b><span class="muted num">10.14</span></div><p class="muted">3 detik, lalu kembali ke ujian</p></div></li>
                            <li><span class="node"></span><div style="flex:1"><div class="row row--between"><b>Keluar dari layar penuh</b><span class="muted num">10.21</span></div><p class="muted">5 detik, lalu kembali</p></div></li>
                            <li><span class="node"></span><div style="flex:1"><div class="row row--between"><b>Kamera terputus</b><span class="muted num">10.30</span></div><p class="muted">12 detik, tersambung lagi</p></div></li>
                        </ul>
                        <p class="label">Foto berkala</p>
                        <div class="ex-shots">
                            <div><div class="ex-shot"></div><small>10.08</small></div>
                            <div><div class="ex-shot"></div><small>10.14</small></div>
                            <div><div class="ex-shot"></div><small>10.20</small></div>
                            <div><div class="ex-shot"></div><small>10.26</small></div>
                        </div>
                        <p class="muted">Catatan ini bukan vonis. Guru yang memutuskan.</p>
                        <div class="row"><span class="btn">Tandai aman</span><span class="btn btn--solid">Tanyakan ke siswa</span></div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Catatan kejadian dan foto berkala untuk ditinjau guru.</figcaption>
    </figure>
</div>
