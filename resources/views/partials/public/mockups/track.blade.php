<figure data-shot>
    @include('partials.public.mockups.screens.track')
    <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Staf melihat semua kiriman, statusnya, dan perkiraan tibanya dalam satu daftar.</figcaption>
</figure>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <figure data-shot>
        <div class="stage stage--track stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="phone">
                    <div class="phone__screen">
                        <div class="phone__status"><span>08.02</span><span>Status kiriman</span></div>
                        <div class="pad stack">
                            <div><p class="muted">Nomor kiriman</p><p style="font-size:1.3em;font-weight:700;line-height:1.3">KRM-1215-0187</p></div>
                            <div class="tr-eta"><small>Perkiraan tiba</small><b>Rabu, 16 Des</b><span>di Surabaya</span></div>
                            <ul class="line">
                                <li><span class="node node--done"><svg><use href="#i-check"/></svg></span><div><b>Diterima gudang</b><p class="muted">Sen &middot; 09.12</p></div></li>
                                <li><span class="node node--done"><svg><use href="#i-check"/></svg></span><div><b>Dimuat ke truk</b><p class="muted">Sen &middot; 16.40</p></div></li>
                                <li><span class="node node--now"></span><div><b>Dalam perjalanan</b><p class="muted">Cirebon &middot; 07.55</p></div></li>
                                <li><span class="node"></span><div><b>Tiba di tujuan</b><p class="muted">Menunggu</p></div></li>
                            </ul>
                            <span class="btn btn--wide">Tanya admin lewat WhatsApp</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Pelanggan membuka tautan dan melihat statusnya sendiri, tanpa bertanya ke admin.</figcaption>
    </figure>

    <figure data-shot>
        <div class="stage stage--track stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="win">
                    <div class="head"><div><h4>Perbarui status</h4><small>KRM-1215-0187 &middot; PT Sinar Pangan</small></div><span class="chip chip--ok">Dalam perjalanan</span></div>
                    <div class="pad stack">
                        <div><p class="label">Status baru</p><div class="tr-steps"><span>Dikemas</span><span>Dimuat</span><span class="on">Di jalan</span><span>Tiba</span></div></div>
                        <div><p class="label">Lokasi terakhir</p><div class="field">Cirebon, Jawa Barat</div></div>
                        <div><p class="label">Catatan</p><div class="field">Sopir istirahat, lanjut pukul 09.00</div></div>
                        <div class="tr-docs">
                            <div><svg><use href="#i-doc"/></svg><b>Surat jalan</b><small>SJ-2204</small></div>
                            <div><svg><use href="#i-doc"/></svg><b>Invoice</b><small>INV/12/031</small></div>
                            <div class="tr-docs__add"><svg><use href="#i-clip"/></svg><b>Foto terima</b><small>Tambah</small></div>
                        </div>
                        <div class="row"><span class="btn">Simpan saja</span><span class="btn btn--solid">Simpan dan beri tahu pelanggan</span></div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Staf memperbarui status dan melampirkan dokumen. Pelanggan menerima pemberitahuannya.</figcaption>
    </figure>
</div>
