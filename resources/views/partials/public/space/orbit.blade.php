{{--
    Hero art for Software Custom: the business is the planet, and what we build
    (apps, data, automation, AI) are satellites on its orbits. Pure SVG, so it
    stays sharp on phones and follows the light and dark themes.
--}}
<svg viewBox="0 0 480 440" role="img" aria-label="Bisnis Anda di tengah, dikelilingi aplikasi, data, otomasi, dan AI" class="w-full h-auto text-white/70">
    <defs>
        <radialGradient id="orbit-planet" cx="35%" cy="30%" r="80%">
            <stop offset="0" style="stop-color: rgb(var(--lime-400))"/>
            <stop offset="0.55" style="stop-color: rgb(var(--lime-400) / 0.35)"/>
            <stop offset="1" style="stop-color: rgb(var(--lime-400) / 0.06)"/>
        </radialGradient>
    </defs>

    {{-- stars --}}
    <g fill="currentColor" opacity="0.5">
        <circle cx="40" cy="60" r="1.5"/><circle cx="120" cy="30" r="1"/><circle cx="430" cy="70" r="1.6"/>
        <circle cx="455" cy="210" r="1"/><circle cx="25" cy="300" r="1.2"/><circle cx="90" cy="400" r="1.5"/>
        <circle cx="400" cy="400" r="1"/><circle cx="330" cy="25" r="1.2"/><circle cx="200" cy="420" r="1"/>
    </g>

    {{-- orbits --}}
    <ellipse cx="240" cy="220" rx="215" ry="170" fill="none" stroke="currentColor" stroke-opacity="0.25" stroke-dasharray="3 7"/>
    <ellipse cx="240" cy="220" rx="150" ry="115" fill="none" stroke="currentColor" stroke-opacity="0.35" stroke-dasharray="3 7"/>

    {{-- planet with ring --}}
    <circle cx="240" cy="220" r="62" fill="url(#orbit-planet)" style="stroke: rgb(var(--lime-400) / 0.6)" stroke-width="1.5"/>
    <ellipse cx="240" cy="220" rx="96" ry="22" fill="none" style="stroke: rgb(var(--lime-400) / 0.7)" stroke-width="2" transform="rotate(-18 240 220)"/>
    <text x="240" y="225" text-anchor="middle" font-size="13" font-weight="700" fill="currentColor" class="font-mono" letter-spacing="2" style="fill: currentColor">BISNIS</text>

    {{-- satellites --}}
    <g class="font-mono" font-size="11" letter-spacing="1.5" fill="currentColor">
        <g transform="translate(240 50)">
            <circle r="9" style="fill: rgb(var(--lime-400))"/>
            <text y="-18" text-anchor="middle">APLIKASI</text>
        </g>
        <g transform="translate(455 220)">
            <circle r="9" style="fill: rgb(var(--lime-400))"/>
            <text x="-6" y="-18" text-anchor="end">DATA</text>
        </g>
        <g transform="translate(90 305)">
            <circle r="9" style="fill: rgb(var(--lime-400))"/>
            <text y="26" text-anchor="middle">OTOMASI</text>
        </g>
        <g transform="translate(345 304)">
            <circle r="9" style="fill: rgb(var(--lime-400))"/>
            <text y="26" text-anchor="middle">FITUR AI</text>
        </g>
    </g>
</svg>
