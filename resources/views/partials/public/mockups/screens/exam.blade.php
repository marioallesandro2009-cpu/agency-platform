@php
    // Question map: 40 questions, answered / unsure / current / not yet.
    $map = array_fill(1, 40, '');
    foreach (range(1, 11) as $n) { $map[$n] = 'd'; }
    foreach ([4, 9] as $n) { $map[$n] = 'f'; }
    foreach ([14, 15, 19, 23] as $n) { $map[$n] = 'd'; }
    $map[12] = 'n';
@endphp
<div class="stage stage--exam{{ ($thumb ?? false) ? ' stage--thumb' : '' }}">
    <div class="ui" aria-hidden="true">
        <div class="win ex">
            <div class="ex-top">
                <b class="ex-title"><span class="logo">U</span> Ujian Matematika &middot; Kelas 9B</b>
                <span class="ex-user wide-only"><span class="ava ava--b">RP</span>Rani P.</span>
                <span class="ex-time"><svg><use href="#i-clock"/></svg> 38:12</span>
            </div>
            <div class="ex-body">
                <div class="ex-main">
                    <div class="ex-prog"><b>Soal 12 dari 40</b><span>20 sudah dijawab</span></div>
                    <div class="bar"><i style="width:30%"></i></div>
                    <div class="ex-q">
                        <small>Pilihan ganda</small>
                        <p class="ex-qt">Sebuah persegi panjang memiliki keliling 36 cm. Jika panjangnya 10 cm, berapa lebarnya?</p>
                        <ul class="ex-opt">
                            <li><i>A</i>6 cm</li>
                            <li class="on"><i>B</i>8 cm</li>
                            <li><i>C</i>13 cm</li>
                            <li><i>D</i>26 cm</li>
                        </ul>
                    </div>
                    <div class="ex-map">@foreach ($map as $state)<i class="{{ $state }}"></i>@endforeach</div>
                    <div class="row row--between"><span class="btn">Sebelumnya</span><span class="btn">Ragu-ragu</span><span class="btn btn--solid">Berikutnya</span></div>
                </div>
                <div class="ex-side">
                    <div class="ex-cam">
                        <div class="ex-cam__view"></div>
                        <span class="ex-cam__tag"><i class="ex-dot"></i>Kamera aktif</span>
                    </div>
                    <ul class="ex-checks">
                        <li><svg><use href="#i-check"/></svg>Layar penuh</li>
                        <li><svg><use href="#i-cam"/></svg>Kamera tersambung</li>
                        <li><svg><use href="#i-doc"/></svg>Jawaban tersimpan 10.19</li>
                    </ul>
                    <p class="muted">Foto berkala terakhir 10.14</p>
                </div>
            </div>
        </div>
    </div>
</div>
