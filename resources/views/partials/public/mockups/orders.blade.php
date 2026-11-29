<figure data-shot>
    @include('partials.public.mockups.screens.orders')
    <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Piutang menurut umur, dengan jejak satu pesanan sampai menunggu pembayaran.</figcaption>
</figure>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <figure data-shot>
        <div class="stage stage--orders stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="doc">
                    <div class="row row--between" style="align-items:flex-start"><p class="doc__title">Invoice</p><div style="text-align:right"><b>Perusahaan Anda</b><p class="muted">INV/11/014<br>2 November</p></div></div>
                    <div style="margin:1.4em 0"><p class="label">Ditagihkan kepada</p><p><b>PT Cahaya Teknik</b></p><p class="muted">Berdasarkan PSN-311 dan SJ-2198</p></div>
                    <table class="grid-t num">
                        <tr><th>Uraian</th><th>Jml</th><th style="text-align:right">Nilai</th></tr>
                        <tr><td>Rak gudang 4 susun</td><td>10</td><td style="text-align:right">22.500.000</td></tr>
                        <tr><td>Pemasangan</td><td>1</td><td style="text-align:right">1.250.000</td></tr>
                        <tr><td class="muted">Uang muka diterima</td><td></td><td style="text-align:right">−5.000.000</td></tr>
                    </table>
                    <div class="row row--between" style="margin-top:1em"><b>Sisa tagihan</b><span class="big num">Rp 18.750.000</span></div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Invoice terisi dari pesanan dan surat jalan.</figcaption>
    </figure>

    <figure data-shot>
        <div class="stage stage--orders stage--detail">
            <div class="ui" aria-hidden="true">
                <div class="win">
                    <div class="head"><h4>Jadwal pengingat</h4><span class="chip chip--ok">aktif</span></div>
                    <div class="pad stack">
                        <div class="card row row--between"><span class="row"><svg><use href="#i-cal"/></svg> 3 hari sebelum jatuh tempo</span><span class="chip chip--ok">email</span></div>
                        <div class="card row row--between"><span class="row"><svg><use href="#i-cal"/></svg> Hari jatuh tempo</span><span class="chip chip--ok">email</span></div>
                        <div class="card row row--between"><span class="row"><svg><use href="#i-cal"/></svg> 7 hari setelah lewat</span><span class="chip chip--warn">email + sales</span></div>
                        <div class="card"><p class="label">Subjek</p><p><b>Pengingat INV/11/014, jatuh tempo 2 Desember</b></p><p class="muted" style="margin-top:.6em">Yth. Bagian Keuangan PT Cahaya Teknik, berikut kami sampaikan sisa tagihan beserta salinan invoice.</p><p class="chip" style="margin-top:.7em"><svg><use href="#i-clip"/></svg> INV-11-014.pdf</p></div>
                    </div>
                </div>
            </div>
        </div>
        <figcaption class="shot__caption">Ilustrasi &middot; data contoh. Jadwal dan isi pengingat yang bisa disesuaikan.</figcaption>
    </figure>
</div>
