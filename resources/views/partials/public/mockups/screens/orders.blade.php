<div class="stage stage--orders{{ ($thumb ?? false) ? ' stage--thumb' : '' }}">
    <div class="ui" aria-hidden="true">
        <div class="win">
            <div class="win__bar"><span class="win__dot"></span><span class="win__dot"></span><span class="win__dot"></span><span class="win__url">tagihan.perusahaan-anda.co.id</span></div>
            <div class="win__body">
                <div class="side">
                    <div class="side__brand"><span class="logo">T</span> Penjualan</div>
                    <ul class="nav">
                        <li><svg><use href="#i-list"/></svg> Pesanan</li>
                        <li><svg><use href="#i-box"/></svg> Surat jalan</li>
                        <li><svg><use href="#i-doc"/></svg> Invoice</li>
                        <li class="on"><svg><use href="#i-money"/></svg> Piutang <b>2</b></li>
                        <li><svg><use href="#i-users"/></svg> Pelanggan</li>
                    </ul>
                </div>
                <div class="main">
                    <div class="head"><div><h4>Piutang</h4><small>Menurut umur tagihan</small></div><span class="btn btn--solid">Catat pembayaran</span></div>
                        <div class="kpis">
                            <div class="kpi"><span class="kpi__ico"><svg><use href="#i-doc"/></svg></span><div><b class="num">12</b><small>invoice terbuka</small></div></div>
                            <div class="kpi kpi--warn"><span class="kpi__ico"><svg><use href="#i-cal"/></svg></span><div><b class="num">3</b><small>jatuh tempo minggu ini</small></div></div>
                            <div class="kpi kpi--bad"><span class="kpi__ico"><svg><use href="#i-money"/></svg></span><div><b class="num">2</b><small>lewat tempo</small></div></div>
                        </div>
                    <div class="pad">
                        <div class="row row--between" style="align-items:flex-end"><div><p class="label">Belum dibayar</p><p class="big num">Rp 184.350.000</p></div></div>
                        <div class="row" style="gap:3px;margin-top:.8em;height:1em"><span style="width:54%;height:100%;background:var(--accent);border-radius:99em 0 0 99em"></span><span style="width:26%;height:100%;background:#7ea2cf"></span><span style="width:13%;height:100%;background:#e0931f"></span><span style="width:7%;height:100%;background:#d4483b;border-radius:0 99em 99em 0"></span></div>
                        <div class="row muted wide-only" style="margin-top:.5em;gap:1.4em"><span>Belum jatuh tempo 54%</span><span>Minggu ini 26%</span><span>Lewat 1–30 hari 13%</span><span>Lebih 30 hari 7%</span></div>
                    </div>
                    <div class="scroll-x">
                        <table class="grid-t num">
                            <tr><th>Invoice</th><th>Pelanggan</th><th class="wide-only">Jatuh tempo</th><th>Sisa</th><th>Status</th></tr>
                            <tr class="on"><td><b>INV/11/014</b></td><td>PT Cahaya Teknik</td><td class="wide-only">2 Des</td><td>Rp 18.750.000</td><td><span class="chip chip--warn">3 hari lagi</span></td></tr>
                            <tr><td><b>INV/10/088</b></td><td>CV Mitra Lestari</td><td class="wide-only">24 Nov</td><td>Rp 9.200.000</td><td><span class="chip chip--bad">lewat 5 hari</span></td></tr>
                            <tr><td><b>INV/11/021</b></td><td>PT Sumber Makmur</td><td class="wide-only">11 Des</td><td>Rp 42.000.000</td><td><span class="chip chip--ok">dibayar sebagian</span></td></tr>
                            <tr><td><b>INV/11/023</b></td><td>PT Bahari Jaya</td><td class="wide-only">19 Des</td><td>Rp 27.400.000</td><td><span class="chip">terkirim</span></td></tr>
                        </table>
                    </div>
                </div>
                <div class="panel stack">
                    <div><b>INV/11/014</b><p class="muted">PT Cahaya Teknik</p></div>
                    <ul class="line">
                        <li><span class="node node--done"><svg><use href="#i-check"/></svg></span><div><b>Pesanan diterima</b><p class="muted">PSN-311, oleh sales</p></div></li>
                        <li><span class="node node--done"><svg><use href="#i-check"/></svg></span><div><b>Barang dikirim</b><p class="muted">Surat jalan ditandatangani</p></div></li>
                        <li><span class="node node--done"><svg><use href="#i-check"/></svg></span><div><b>Invoice terbit</b><p class="muted">Termin 30 hari</p></div></li>
                        <li><span class="node node--now"></span><div><b>Menunggu bayar</b><p class="muted">Pengingat H-3 terjadwal</p></div></li>
                    </ul>
                    <span class="btn btn--wide">Lihat isi pengingat</span>
                </div>
            </div>
        </div>
    </div>
</div>
