<figure data-shot>
    @include('partials.public.mockups.screens.stock')
    <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Denah gudang: isi rak, barang yang perlu tindakan, dan pergerakan terakhir.</figcaption>
</figure>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <figure data-shot>
        <div class="stage stage--stock stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="phone">
                    <div class="phone__screen">
                        <div class="phone__status"><span>07.52</span><span>Barang masuk</span></div>
                        <div class="pad stack">
                            <div style="height:8.5em;border-radius:.9em;background:#1f2226;display:grid;place-items:center"><div style="width:75%;height:3.6em;background:repeating-linear-gradient(90deg,#fff 0 3px,transparent 3px 5px,#fff 5px 6px,transparent 6px 11px);position:relative"><span style="position:absolute;left:-6%;right:-6%;top:50%;height:2px;background:#ff5a36"></span></div></div>
                            <div class="card"><b>Lem industri 1 kg</b><p class="muted">LMI-01 &middot; surat jalan SJ-2207</p></div>
                            <div class="row row--between"><span class="label">Jumlah</span><span class="row"><span class="btn">−</span><span class="big num">24</span><span class="btn">+</span></span></div>
                            <div><p class="label">Taruh di rak</p><div class="field">B-02</div></div>
                            <div><p class="label">Kedaluwarsa</p><div class="field">14 Agustus 2027</div></div>
                            <span class="btn btn--solid btn--wide">Simpan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Penerimaan di ponsel. Pemindaian kode disesuaikan dengan perangkat Anda.</figcaption>
    </figure>

    <figure data-shot>
        <div class="stage stage--stock stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="win">
                    <div class="head"><div><h4>Kartu stok</h4><small>Pelumas rantai 5 L</small></div><span class="big num">6</span></div>
                    <div class="pad">
                        <ul class="line">
                            <li><span class="node node--now"></span><div style="flex:1"><div class="row row--between"><b>Penyesuaian hitung fisik</b><b class="num" style="color:var(--bad)">−2</b></div><p class="muted">Dua jerigen bocor &middot; menunggu persetujuan</p></div></li>
                            <li><span class="node node--done"></span><div style="flex:1"><div class="row row--between"><b>Keluar ke bengkel</b><b class="num">−10</b></div><p class="muted">Tono &middot; 21 Nov, 10.02</p></div></li>
                            <li><span class="node node--done"></span><div style="flex:1"><div class="row row--between"><b>Pindah A-04 ke A-11</b><b class="num">0</b></div><p class="muted">Tono &middot; 18 Nov, 15.40</p></div></li>
                            <li><span class="node node--done"></span><div style="flex:1"><div class="row row--between"><b>Masuk dari pemasok</b><b class="num" style="color:var(--accent)">+18</b></div><p class="muted">Wulan &middot; 3 Nov, 09.15</p></div></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Kartu stok: siapa mengubah apa, dan alasannya.</figcaption>
    </figure>
</div>
