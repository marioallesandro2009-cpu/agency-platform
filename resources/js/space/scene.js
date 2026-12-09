/**
 * Hero 3D scene (framework-free, ogl). The objects follow the theme:
 *   dark  = space  (banded planet with rings, cratered moon, satellite)
 *   light = sky    (sun with rays, soft clouds, hot-air balloons, paper plane)
 * Everything is built from code (primitives, one lathe, a ring) and shaded
 * with small shaders, so there are no model or texture files to download.
 *
 * The camera is fitted to the canvas so nothing is ever cropped, whatever the
 * box shape. Performance: one canvas, a few dozen draw calls, DPR capped at
 * 1.5 (1 on phones), loop paused off-screen / on hidden tabs, one still frame
 * for reduced motion, and no WebGL = nothing drawn.
 */
import { Renderer, Camera, Transform, Program, Mesh, Sphere, Box, Cylinder, Plane, Geometry } from "ogl";

const vertex = `
    attribute vec3 position;
    attribute vec3 normal;
    attribute vec2 uv;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform mat3 normalMatrix;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    varying vec2 vUv;
    void main() {
        vec4 mv = modelViewMatrix * vec4(position, 1.0);
        vN = normalize(normalMatrix * normal);
        vV = normalize(-mv.xyz);
        vObj = position;
        vUv = uv;
        gl_Position = projectionMatrix * mv;
    }
`;

const noiseLib = `
    float hash3(vec3 p) { return fract(sin(dot(p, vec3(127.1, 311.7, 74.7))) * 43758.5453); }
    vec3 hash33(vec3 p) {
        return fract(sin(vec3(dot(p, vec3(127.1, 311.7, 74.7)), dot(p, vec3(269.5, 183.3, 246.1)), dot(p, vec3(113.5, 271.9, 124.6)))) * 43758.5453);
    }
    float noise3(vec3 p) {
        vec3 i = floor(p);
        vec3 f = fract(p);
        f = f * f * (3.0 - 2.0 * f);
        return mix(
            mix(mix(hash3(i), hash3(i + vec3(1.0, 0.0, 0.0)), f.x), mix(hash3(i + vec3(0.0, 1.0, 0.0)), hash3(i + vec3(1.0, 1.0, 0.0)), f.x), f.y),
            mix(mix(hash3(i + vec3(0.0, 0.0, 1.0)), hash3(i + vec3(1.0, 0.0, 1.0)), f.x), mix(hash3(i + vec3(0.0, 1.0, 1.0)), hash3(i + vec3(1.0, 1.0, 1.0)), f.x), f.y),
            f.z
        );
    }
    float fbm(vec3 p) {
        float a = 0.5;
        float s = 0.0;
        for (int i = 0; i < 4; i++) {
            s += a * noise3(p);
            p *= 2.03;
            a *= 0.5;
        }
        return s;
    }
`;

const header = `
    precision highp float;
    uniform float uTime;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    varying vec2 vUv;
    const vec3 L = vec3(-0.55, 0.75, 0.65);
`;

// generic lit surface: flat colour, stripes (balloon), emissive (sun, flame)
const genericFrag = `
    ${header}
    uniform vec3 uColor;
    uniform vec3 uColor2;
    uniform vec3 uShade;
    uniform vec3 uRim;
    uniform float uMode;
    uniform float uAmbient;
    uniform float uSpec;
    void main() {
        vec3 N = normalize(vN);
        if (!gl_FrontFacing) N = -N;
        vec3 Ld = normalize(L);
        vec3 V = normalize(vV);
        float d = dot(N, Ld) * 0.5 + 0.5;
        d = d * d;
        vec3 base = uColor;
        if (uMode > 1.5 && uMode < 2.5) {
            float a = atan(vObj.x, vObj.z) / 6.2831853 + 0.5;
            float g = a * 12.0;
            base = mod(floor(g), 2.0) < 0.5 ? uColor : uColor2;
            float f = fract(g);
            float seam = 1.0 - smoothstep(0.0, 0.05, min(f, 1.0 - f));
            base *= 1.0 - 0.22 * seam;
            base *= 0.95 + 0.12 * smoothstep(-1.0, 1.0, vObj.y);
            float band = step(-0.14, vObj.y) * step(vObj.y, 0.06);
            base = mix(base, vec3(0.98, 0.86, 0.42), band * 0.9);
            base = mix(base, uColor * 0.85, smoothstep(0.82, 0.95, vObj.y));
        }
        vec3 lit = mix(uShade, base * vec3(1.06, 1.02, 0.92), d);
        lit = mix(lit, base, uAmbient);
        float rim = pow(1.0 - max(dot(N, V), 0.0), 3.0);
        lit += uRim * rim;
        lit += vec3(1.0, 0.97, 0.88) * pow(max(dot(reflect(-Ld, N), V), 0.0), 28.0) * uSpec;
        lit += uShade * 0.25 * pow(1.0 - max(dot(N, V), 0.0), 2.0);
        if (uMode > 2.5) lit = base + uRim * rim;
        gl_FragColor = vec4(lit, 1.0);
    }
`;

const ringLib = `
    uniform vec3 uRingN;
    uniform mat3 uRingM;
    const vec3 LO = vec3(-0.55, 0.75, 0.65);
    float ringDensity(float u) {
        float rings = 0.5 + 0.5 * sin(u * 70.0) * sin(u * 23.0 + 1.0);
        float gap = smoothstep(0.0, 0.03, abs(u - 0.58));
        float fine = 0.5 + 0.5 * sin(u * 260.0);
        return smoothstep(0.0, 0.06, u) * smoothstep(1.0, 0.9, u) * (0.25 + 0.6 * rings) * (0.8 + 0.2 * fine) * gap;
    }
`;

const planetFrag = `
    ${header}
    ${noiseLib}
    ${ringLib}
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj);
        float sp = uTime * 0.1;
        p = vec3(p.x * cos(sp) - p.z * sin(sp), p.y, p.x * sin(sp) + p.z * cos(sp));
        vec3 q = p + 0.22 * vec3(fbm(p * 3.0 + uTime * 0.01), fbm(p * 3.0 + 7.0), fbm(p * 3.0 + 13.0));
        float warp = fbm(q * 2.4 + 3.0);
        float bands = sin((q.y + warp * 0.26) * 30.0 + fbm(q * 6.0) * 2.5) * 0.5 + 0.5;
        float broad = sin((q.y + warp * 0.4) * 7.0) * 0.5 + 0.5;
        float fine = fbm(q * vec3(2.5, 26.0, 2.5));
        float vein = smoothstep(0.42, 0.5, abs(fbm(q * vec3(6.0, 40.0, 6.0)) - 0.5) + 0.4) ;
        float storm = smoothstep(0.1, 0.0, length((p - normalize(vec3(0.6, -0.28, 0.75))) * vec3(1.0, 2.4, 1.0)));
        vec3 deep = vec3(0.03, 0.13, 0.09);
        vec3 mid = vec3(0.13, 0.36, 0.17);
        vec3 hi = vec3(0.5, 0.74, 0.3);
        vec3 cream = vec3(0.82, 0.88, 0.62);
        vec3 c = mix(deep, mid, broad * 0.8 + bands * 0.2);
        c = mix(c, hi, smoothstep(0.45, 0.95, fine) * (0.25 + 0.5 * broad));
        c = mix(c, cream, smoothstep(0.78, 1.0, bands * fine * 1.6) * 0.35);
        c = mix(c, vec3(0.92, 0.82, 0.48), storm * 0.75);
        c *= 0.85 + 0.3 * fine;
        c = mix(c, c * 0.65, (1.0 - vein) * 0.35);
        float nl = dot(N, normalize(L));
        float lit = smoothstep(-0.12, 0.55, nl);
        // ring shadow cast on the globe
        vec3 P = normalize(vObj) * 1.25;
        float dn = dot(LO, uRingN);
        float shadow = 0.0;
        if (abs(dn) > 0.001) {
            float t = -dot(P, uRingN) / dn;
            if (t > 0.0) {
                float rr = length(P + LO * t);
                shadow = ringDensity((rr - 1.65) / 1.05);
            }
        }
        lit *= 1.0 - shadow * 0.85;
        vec3 warm = vec3(1.05, 1.0, 0.88);
        vec3 col = c * (0.05 + 1.05 * lit) * warm;
        col += c * vec3(0.0, 0.12, 0.08) * (1.0 - lit) * 0.6;
        float spec = pow(max(dot(reflect(-normalize(L), N), V), 0.0), 18.0) * 0.18 * lit;
        float fres = pow(1.0 - max(dot(N, V), 0.0), 2.6);
        col += vec3(0.5, 0.95, 0.3) * fres * (0.15 + 1.0 * smoothstep(-0.4, 0.6, nl)) + spec;
        gl_FragColor = vec4(col, 1.0);
    }
`;

const moonFrag = `
    ${header}
    ${noiseLib}
    ${ringLib}
    float craters(vec3 p) {
        vec3 b = floor(p);
        float m = 1.0;
        for (int x = 0; x <= 1; x++) {
            for (int y = 0; y <= 1; y++) {
                for (int z = 0; z <= 1; z++) {
                    vec3 c = b + vec3(float(x), float(y), float(z));
                    vec3 feat = c + (hash33(c) - 0.5) * 0.6;
                    m = min(m, length(p - feat));
                }
            }
        }
        return m;
    }
    float height(vec3 p) {
        float cr = craters(p);
        float bowl = smoothstep(0.4, 0.15, cr);
        float rim = smoothstep(0.46, 0.4, cr) - smoothstep(0.4, 0.33, cr);
        return -bowl * 0.55 + rim * 0.4 + 0.12 * fbm(p * 2.5);
    }
    void main() {
        vec3 N = normalize(vN);
        vec3 V = normalize(vV);
        vec3 p = normalize(vObj) * 4.0;
        float h0 = height(p);
        float h1 = height(p + normalize(LO) * 0.14);
        float bump = (h1 - h0) / 0.14;
        float maria = smoothstep(0.45, 0.6, fbm(p * 0.7 + 2.0));
        float tone = 0.78 - 0.2 * maria + 0.08 * fbm(p * 5.0) + 0.1 * h0;
        float lit = smoothstep(-0.15, 0.7, dot(N, normalize(L)));
        lit *= 1.0 - clamp(bump * 0.55, -0.4, 0.75);
        vec3 col = vec3(tone) * vec3(0.96, 0.97, 1.0) * (0.08 + 1.05 * lit);
        col += vec3(0.2, 0.4, 0.28) * pow(1.0 - max(dot(N, V), 0.0), 3.0) * 0.5;
        gl_FragColor = vec4(col, 1.0);
    }
`;

const rockVertex = `
    attribute vec3 position;
    attribute vec3 normal;
    attribute vec3 offset;
    attribute float rscale;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform mat3 normalMatrix;
    varying vec3 vN;
    varying float vH;
    void main() {
        float h = fract(sin(dot(offset, vec3(12.9898, 78.233, 37.719))) * 43758.5453);
        vec3 pos = position * vec3(1.0 + 0.6 * h, 1.0, 1.0 - 0.35 * h) * rscale + offset;
        vN = normalize(normalMatrix * normal);
        vH = h;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
    }
`;
const rockFrag = `
    precision highp float;
    varying vec3 vN;
    varying float vH;
    void main() {
        float d = dot(normalize(vN), normalize(vec3(-0.55, 0.75, 0.65))) * 0.5 + 0.5;
        vec3 base = mix(vec3(0.34, 0.38, 0.28), vec3(0.74, 0.8, 0.52), vH);
        gl_FragColor = vec4(base * (0.16 + d * d * 1.15), 1.0);
    }
`;
const starVertex = `
    attribute vec3 position;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform float uTime;
    varying float vA;
    void main() {
        float h = fract(sin(dot(position, vec3(12.9898, 78.233, 37.719))) * 43758.5453);
        vA = 0.45 + 0.55 * sin(uTime * (0.8 + h * 2.0) + h * 40.0);
        gl_PointSize = (2.0 + h * 3.5) * (0.6 + 0.5 * vA);
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`;
const starFrag = `
    precision highp float;
    varying float vA;
    void main() {
        float r = length(gl_PointCoord - 0.5) * 2.0;
        float a = pow(clamp(1.0 - r, 0.0, 1.0), 1.6) * (0.35 + 0.65 * vA);
        gl_FragColor = vec4(vec3(0.85, 1.0, 0.72) * a, a);
    }
`;

// ring: uv.x = 0 at the inner edge, 1 at the outer edge
const ringFrag = `
    ${header}
    ${ringLib}
    void main() {
        float u = vUv.x;
        float d = ringDensity(u);
        vec3 Pp = uRingM * vObj;
        vec3 Ln = normalize(LO);
        float s = length(cross(Pp, Ln));
        float behind = step(dot(Pp, Ln), 0.0);
        float shadow = behind * (1.0 - smoothstep(1.12, 1.3, s));
        float rings = 0.5 + 0.5 * sin(u * 70.0) * sin(u * 23.0 + 1.0);
        vec3 col = mix(vec3(0.42, 0.68, 0.22), vec3(0.95, 0.98, 0.76), rings);
        col *= 1.0 - shadow * 0.88;
        float a = d * (1.0 - shadow * 0.35);
        gl_FragColor = vec4(col * a, a);
    }
`;

const panelFrag = `
    ${header}
    void main() {
        vec3 N = normalize(vN);
        if (!gl_FrontFacing) N = -N;
        vec2 g = abs(fract(vUv * vec2(6.0, 3.0)) - 0.5);
        float line = smoothstep(0.46, 0.5, max(g.x, g.y));
        vec3 cell = mix(vec3(0.1, 0.22, 0.5), vec3(0.2, 0.45, 0.8), vUv.y);
        vec3 col = mix(cell, vec3(0.7, 0.95, 0.4), line * 0.7);
        float d = dot(N, normalize(L)) * 0.5 + 0.5;
        col *= 0.45 + 0.7 * d;
        col += pow(max(dot(reflect(-normalize(L), N), normalize(vV)), 0.0), 20.0) * 0.5;
        gl_FragColor = vec4(col, 1.0);
    }
`;

const glowVertex = `
    attribute vec3 position;
    attribute vec2 uv;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    varying vec2 vUv;
    void main() {
        vUv = uv;
        gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
`;
const glowFrag = `
    precision highp float;
    uniform vec3 uColor;
    uniform float uTime;
    uniform float uRays;
    varying vec2 vUv;
    void main() {
        vec2 p = vUv - 0.5;
        float r = length(p) * 2.0;
        float a = pow(clamp(1.0 - r, 0.0, 1.0), 2.2) * 0.85;
        if (uRays > 0.5) {
            float ang = atan(p.y, p.x);
            float ray = pow(abs(sin(ang * 8.0 + uTime * 0.18)), 10.0);
            a = ray * smoothstep(1.0, 0.15, r) * 0.55 + a * 0.4;
        }
        gl_FragColor = vec4(uColor * a, a);
    }
`;

// ---------- geometry helpers ----------
function lathe(gl, profile, segments) {
    // Catmull-Rom smooth the profile, then spin it around Y
    const pts = [];
    for (let i = 0; i < profile.length - 1; i++) {
        const p0 = profile[Math.max(i - 1, 0)];
        const p1 = profile[i];
        const p2 = profile[i + 1];
        const p3 = profile[Math.min(i + 2, profile.length - 1)];
        for (let s = 0; s < 6; s++) {
            const t = s / 6;
            const t2 = t * t;
            const t3 = t2 * t;
            pts.push([
                0.5 * (2 * p1[0] + (-p0[0] + p2[0]) * t + (2 * p0[0] - 5 * p1[0] + 4 * p2[0] - p3[0]) * t2 + (-p0[0] + 3 * p1[0] - 3 * p2[0] + p3[0]) * t3),
                0.5 * (2 * p1[1] + (-p0[1] + p2[1]) * t + (2 * p0[1] - 5 * p1[1] + 4 * p2[1] - p3[1]) * t2 + (-p0[1] + 3 * p1[1] - 3 * p2[1] + p3[1]) * t3),
            ]);
        }
    }
    pts.push(profile[profile.length - 1]);
    const position = [];
    const normal = [];
    const uv = [];
    const index = [];
    for (let i = 0; i < pts.length; i++) {
        const a = pts[Math.max(i - 1, 0)];
        const b = pts[Math.min(i + 1, pts.length - 1)];
        const dr = b[0] - a[0];
        const dy = b[1] - a[1];
        const len = Math.hypot(dr, dy) || 1;
        const nr = dy / len;
        const ny = -dr / len;
        for (let j = 0; j <= segments; j++) {
            const ang = (j / segments) * Math.PI * 2;
            const c = Math.cos(ang);
            const s = Math.sin(ang);
            position.push(pts[i][0] * s, pts[i][1], pts[i][0] * c);
            normal.push(nr * s, ny, nr * c);
            uv.push(j / segments, i / (pts.length - 1));
        }
    }
    const row = segments + 1;
    for (let i = 0; i < pts.length - 1; i++) {
        for (let j = 0; j < segments; j++) {
            const a = i * row + j;
            const b = a + 1;
            const c = a + row;
            const d = c + 1;
            index.push(a, c, b, b, c, d);
        }
    }
    return new Geometry(gl, {
        position: { size: 3, data: new Float32Array(position) },
        normal: { size: 3, data: new Float32Array(normal) },
        uv: { size: 2, data: new Float32Array(uv) },
        index: { data: new Uint16Array(index) },
    });
}

function ringGeometry(gl, inner, outer, segments) {
    const position = [];
    const normal = [];
    const uv = [];
    const index = [];
    for (let i = 0; i <= segments; i++) {
        const a = (i / segments) * Math.PI * 2;
        const c = Math.cos(a);
        const s = Math.sin(a);
        position.push(c * inner, 0, s * inner, c * outer, 0, s * outer);
        normal.push(0, 1, 0, 0, 1, 0);
        uv.push(0, i / segments, 1, i / segments);
        if (i < segments) {
            const k = i * 2;
            index.push(k, k + 1, k + 2, k + 1, k + 3, k + 2);
        }
    }
    return new Geometry(gl, {
        position: { size: 3, data: new Float32Array(position) },
        normal: { size: 3, data: new Float32Array(normal) },
        uv: { size: 2, data: new Float32Array(uv) },
        index: { data: new Uint16Array(index) },
    });
}

export function mountScene(canvas) {
    const phone = window.innerWidth < 768;
    const still = window.matchMedia?.("(prefers-reduced-motion: reduce)").matches;

    let renderer;
    try {
        renderer = new Renderer({
            canvas,
            alpha: true,
            antialias: !phone,
            premultipliedAlpha: true,
            dpr: Math.min(window.devicePixelRatio || 1, phone ? 1 : 1.5),
        });
    } catch {
        return () => {};
    }
    const gl = renderer.gl;
    gl.clearColor(0, 0, 0, 0);

    const camera = new Camera(gl, { fov: 35 });
    camera.position.set(0, 0.2, 10);
    camera.lookAt([0, 0, 0]);

    const scene = new Transform();
    const root = new Transform();
    root.setParent(scene);
    const darkGroup = new Transform();
    const lightGroup = new Transform();
    darkGroup.setParent(root);
    lightGroup.setParent(root);

    const timeUniforms = [];
    let ringUniforms = null;
    const make = (frag, o = {}, vert = vertex) => {
        const uniforms = {
            uTime: { value: 0 },
            uColor: { value: o.color || [1, 1, 1] },
            uColor2: { value: o.color2 || o.color || [1, 1, 1] },
            uShade: { value: o.shade || [0.05, 0.06, 0.1] },
            uRim: { value: o.rim || [0, 0, 0] },
            uMode: { value: o.mode || 0 },
            uAmbient: { value: o.ambient ?? 0 },
            uSpec: { value: o.spec ?? 0 },
            uRays: { value: o.rays ? 1 : 0 },
            uRingN: { value: [0, 1, 0] },
            uRingM: { value: [1, 0, 0, 0, 1, 0, 0, 0, 1] },
        };
        if (o.ring) ringUniforms = uniforms;
        timeUniforms.push(uniforms.uTime);
        return new Program(gl, {
            vertex: vert,
            fragment: frag,
            cullFace: o.twoSided || o.transparent ? null : gl.BACK,
            transparent: Boolean(o.transparent),
            depthWrite: o.transparent ? false : true,
            uniforms,
        });
    };
    const mesh = (geometry, program, parent) => {
        const m = new Mesh(gl, { geometry, program });
        m.setParent(parent);
        return m;
    };
    const generic = (o) => make(genericFrag, o);

    // =============== DARK: space ===============
    const planet = new Transform();
    planet.setParent(darkGroup);
    const planetProg = make(planetFrag, { ring: true });
    const planetUniforms = ringUniforms;
    mesh(new Sphere(gl, { radius: 1.25, widthSegments: 64, heightSegments: 48 }), planetProg, planet);
    const ringNode = mesh(ringGeometry(gl, 1.65, 2.7, 128), make(ringFrag, { transparent: true, ring: true }), planet);
    ringNode.rotation.x = 0.28;
    ringNode.rotation.z = -0.32;
    ringNode.updateMatrix();
    const rm = ringNode.matrix;
    const ringM = [rm[0], rm[1], rm[2], rm[4], rm[5], rm[6], rm[8], rm[9], rm[10]];
    const ringN = [rm[4], rm[5], rm[6]];
    planetUniforms.uRingN.value = ringN;
    ringUniforms.uRingM.value = ringM;
    // debris riding in the ring plane
    const rockNode = new Transform();
    rockNode.setParent(planet);
    rockNode.rotation.x = 0.28;
    rockNode.rotation.z = -0.32;
    const rockGeo = new Sphere(gl, { radius: 1, widthSegments: 7, heightSegments: 5 });
    const ROCKS = 110;
    const rOff = new Float32Array(ROCKS * 3);
    const rScale = new Float32Array(ROCKS);
    for (let i = 0; i < ROCKS; i++) {
        let r = 1.75 + Math.random() * 0.9;
        if (Math.abs((r - 1.65) / 1.05 - 0.58) < 0.04) r += 0.1;
        const a = Math.random() * Math.PI * 2;
        rOff.set([Math.cos(a) * r, (Math.random() - 0.5) * 0.05, Math.sin(a) * r], i * 3);
        rScale[i] = 0.014 + Math.random() * Math.random() * 0.05;
    }
    rockGeo.addAttribute("offset", { size: 3, data: rOff, instanced: 1 });
    rockGeo.addAttribute("rscale", { size: 1, data: rScale, instanced: 1 });
    mesh(rockGeo, new Program(gl, { vertex: rockVertex, fragment: rockFrag }), rockNode);

    // twinkling dust behind the planet
    const STARS = 70;
    const sp = new Float32Array(STARS * 3);
    for (let i = 0; i < STARS; i++) sp.set([(Math.random() - 0.5) * 7.2, (Math.random() - 0.5) * 5.4, -1.5 - Math.random() * 2], i * 3);
    const starUniforms = { uTime: { value: 0 } };
    timeUniforms.push(starUniforms.uTime);
    const stars = new Mesh(gl, {
        mode: gl.POINTS,
        geometry: new Geometry(gl, { position: { size: 3, data: sp } }),
        program: new Program(gl, { vertex: starVertex, fragment: starFrag, transparent: true, depthWrite: false, uniforms: starUniforms }),
    });
    stars.setParent(darkGroup);
    const halo = new Mesh(gl, {
        geometry: new Plane(gl, { width: 1, height: 1 }),
        program: make(glowFrag, { color: [0.45, 0.85, 0.2], transparent: true }, glowVertex),
    });
    halo.scale.set(5.4, 5.4, 1);
    halo.setParent(planet);
    halo.position.z = -1.6;

    const moonOrbit = new Transform();
    moonOrbit.setParent(darkGroup);
    const moon = mesh(new Sphere(gl, { radius: 0.3, widthSegments: 40, heightSegments: 28 }), make(moonFrag), moonOrbit);
    moon.position.set(2.8, 0.85, 0);

    const satOrbit = new Transform();
    satOrbit.setParent(darkGroup);
    satOrbit.rotation.z = 0.45;
    const sat = new Transform();
    sat.setParent(satOrbit);
    sat.position.set(0, 0, 2.6);
    sat.scale.set(1.0, 1.0, 1.0);
    const foil = generic({ color: [0.92, 0.76, 0.3], shade: [0.25, 0.14, 0.04], spec: 0.8, rim: [0.2, 0.15, 0.05] });
    const steel = generic({ color: [0.86, 0.88, 0.92], shade: [0.1, 0.12, 0.18], spec: 0.7, rim: [0.1, 0.14, 0.22] });
    const bus = mesh(new Cylinder(gl, { radiusTop: 0.2, radiusBottom: 0.2, height: 0.36, radialSegments: 8 }), foil, sat);
    bus.rotation.z = Math.PI / 2;
    const arm = mesh(new Cylinder(gl, { radiusTop: 0.025, radiusBottom: 0.025, height: 1.3, radialSegments: 6 }), steel, sat);
    arm.rotation.z = Math.PI / 2;
    const panelProg = make(panelFrag, { twoSided: true });
    [-1, 1].forEach((side) => {
        [0.62, 1.26].forEach((x) => {
            const pan = mesh(new Plane(gl, { width: 0.6, height: 0.34 }), panelProg, sat);
            pan.position.set(side * x, 0, 0);
            pan.rotation.x = 0.15;
        });
    });
    const dishCone = mesh(new Cylinder(gl, { radiusTop: 0.16, radiusBottom: 0.02, height: 0.1, radialSegments: 16 }), steel, sat);
    dishCone.position.set(0, 0.36, 0);
    const mast = mesh(new Cylinder(gl, { radiusTop: 0.012, radiusBottom: 0.012, height: 0.2, radialSegments: 5 }), steel, sat);
    mast.position.set(0, 0.24, 0);

    // satellite: panel frames, truss, thrusters, second dish, blinking beacon
    const frameMat = generic({ color: [0.78, 0.8, 0.86], shade: [0.1, 0.12, 0.18], spec: 0.6 });
    [-1, 1].forEach((side) => {
        [[0.17], [-0.17]].forEach(([y]) => {
            const bar = mesh(new Box(gl, { width: 1.28, height: 0.02, depth: 0.025 }), frameMat, sat);
            bar.position.set(side * 0.94, y, 0.0);
        });
        const mid = mesh(new Box(gl, { width: 0.02, height: 0.36, depth: 0.025 }), frameMat, sat);
        mid.position.set(side * 0.94, 0, 0);
        const tip = mesh(new Box(gl, { width: 0.02, height: 0.36, depth: 0.025 }), frameMat, sat);
        tip.position.set(side * 1.58, 0, 0);
    });
    [[0.09, -0.2], [-0.09, -0.2]].forEach(([x, y]) => {
        const nozzle = mesh(new Cylinder(gl, { radiusTop: 0.025, radiusBottom: 0.045, height: 0.08, radialSegments: 10 }), steel, sat);
        nozzle.position.set(x, y - 0.03, 0.14);
        nozzle.rotation.x = Math.PI / 2;
    });
    const dish2 = mesh(new Cylinder(gl, { radiusTop: 0.09, radiusBottom: 0.015, height: 0.06, radialSegments: 14 }), steel, sat);
    dish2.position.set(-0.12, -0.24, -0.12);
    dish2.rotation.x = Math.PI / 2 + 0.6;
    const beacon = mesh(new Sphere(gl, { radius: 0.03, widthSegments: 10, heightSegments: 8 }), generic({ color: [0.7, 1, 0.3], mode: 3, rim: [0.2, 0.4, 0.1] }), sat);
    beacon.position.set(0, 0.36, 0);

    // =============== LIGHT: sky ===============
    const sun = new Transform();
    sun.setParent(lightGroup);
    sun.position.set(2.5, 1.5, -2.8);
    mesh(new Sphere(gl, { radius: 0.8, widthSegments: 36, heightSegments: 24 }), generic({ color: [1, 0.9, 0.45], rim: [0.25, 0.12, 0], mode: 3 }), sun);
    const rays = new Mesh(gl, {
        geometry: new Plane(gl, { width: 1, height: 1 }),
        program: make(glowFrag, { color: [1, 0.85, 0.3], transparent: true, rays: true }, glowVertex),
    });
    rays.scale.set(6.2, 6.2, 1);
    rays.setParent(sun);
    rays.position.z = -0.2;

    const cloudMat = generic({ color: [1, 1, 1], shade: [0.66, 0.77, 0.93], ambient: 0.2, rim: [0.12, 0.12, 0.1] });
    const puffGeo = new Sphere(gl, { radius: 1, widthSegments: 24, heightSegments: 16 });
    const clouds = [];
    const puffs = [
        [0, 0, 0, 0.62],
        [0.72, -0.1, 0.05, 0.52],
        [-0.72, -0.1, 0, 0.5],
        [0.28, 0.34, 0, 0.52],
        [-0.3, 0.28, 0.1, 0.44],
        [1.24, -0.2, 0, 0.36],
        [-1.2, -0.22, 0, 0.34],
        [0.5, 0.05, 0.3, 0.42],
        [-0.1, -0.05, 0.38, 0.4],
        [0.9, 0.18, 0.12, 0.3],
        [-0.85, 0.16, 0.1, 0.3],
        [0.0, 0.52, -0.05, 0.3],
        [0.62, -0.26, 0.28, 0.3],
        [-0.55, -0.24, 0.3, 0.3],
        [1.5, -0.28, 0, 0.22],
        [-1.5, -0.3, 0, 0.2],
    ];
    const makeCloud = (x, y, z, s, speed) => {
        const c = new Transform();
        c.setParent(lightGroup);
        c.position.set(x, y, z);
        c.scale.set(s, s, s);
        puffs.forEach(([px, py, pz, r]) => {
            const m = mesh(puffGeo, cloudMat, c);
            m.position.set(px, py, pz);
            m.scale.set(r * 1.2, r * 0.95, r);
        });
        clouds.push({ node: c, speed, base: s });
    };
    makeCloud(-2.4, 1.9, -1.6, 0.95, 0.1);
    makeCloud(2.2, -1.9, -1.2, 1.1, 0.07);
    makeCloud(-1.6, -0.9, -0.6, 0.7, 0.13);

    const balloonGeo = lathe(
        gl,
        [
            [0.26, -1.08],
            [0.36, -0.92],
            [0.66, -0.68],
            [0.9, -0.32],
            [0.98, 0.1],
            [0.86, 0.55],
            [0.55, 0.88],
            [0.2, 1.08],
            [0.0, 1.12],
        ],
        48,
    );
    const wood = generic({ color: [0.56, 0.37, 0.2], shade: [0.2, 0.12, 0.06] });
    const flameMat = generic({ color: [1, 0.62, 0.15], rim: [0.3, 0.1, 0], mode: 3 });
    const flames = [];
    const makeBalloon = (scale, c1, c2) => {
        const g = new Transform();
        g.setParent(lightGroup);
        g.scale.set(scale, scale, scale);
        mesh(balloonGeo, generic({ color: c1, color2: c2, shade: [0.28, 0.36, 0.2], mode: 2, ambient: 0.12, spec: 0.35, rim: [0.1, 0.1, 0.06] }), g);
        const basket = mesh(new Box(gl, { width: 0.36, height: 0.24, depth: 0.36 }), wood, g);
        basket.position.y = -1.62;
        const lip = mesh(new Box(gl, { width: 0.42, height: 0.05, depth: 0.42 }), wood, g);
        lip.position.y = -1.5;
        [[-1, -1], [1, -1], [-1, 1], [1, 1]].forEach(([sx, sz]) => {
            const rope = mesh(new Cylinder(gl, { radiusTop: 0.012, radiusBottom: 0.012, height: 0.62, radialSegments: 4 }), wood, g);
            rope.position.set(sx * 0.14, -1.2, sz * 0.14);
            rope.rotation.z = sx * -0.16;
            rope.rotation.x = sz * 0.16;
        });
        const flame = mesh(new Cylinder(gl, { radiusTop: 0.0, radiusBottom: 0.07, height: 0.26, radialSegments: 10 }), flameMat, g);
        flame.position.y = -1.18;
        flames.push(flame);
        const skirt = mesh(new Cylinder(gl, { radiusTop: 0.27, radiusBottom: 0.15, height: 0.22, radialSegments: 20 }), generic({ color: [0.95, 0.85, 0.55], shade: [0.4, 0.3, 0.15], spec: 0.2 }), g);
        skirt.position.y = -1.0;
        return g;
    };
    const balloon = makeBalloon(0.72, [0.45, 0.72, 0.1], [1, 0.97, 0.9]);
    balloon.position.set(0.5, 0.2, 0.6);
    const balloon2 = makeBalloon(0.36, [0.98, 0.55, 0.18], [1, 0.97, 0.9]);
    balloon2.position.set(-1.9, 0.9, -1.4);

    // distant birds with flapping wings
    const wingGeo = new Geometry(gl, {
        position: { size: 3, data: new Float32Array([0, 0, 0, 0.3, 0.05, 0.05, 0.1, 0, -0.12]) },
        normal: { size: 3, data: new Float32Array([0, 1, 0, 0, 1, 0, 0, 1, 0]) },
        uv: { size: 2, data: new Float32Array([0, 0, 1, 0, 0, 1]) },
    });
    const birdMat = generic({ color: [0.2, 0.26, 0.36], shade: [0.1, 0.14, 0.22], ambient: 0.6, twoSided: true });
    const birds = [];
    [[1.55, -1.5, 0.11, 0.2, 0.28], [1.25, -1.9, 0.09, 0.55, 0.2], [-1.45, -2.0, 0.1, 0.8, 0.14]].forEach(([y, z, size, phase, speed]) => {
        const node = new Transform();
        node.setParent(lightGroup);
        const l = new Transform();
        l.setParent(node);
        const r = new Transform();
        r.setParent(node);
        const wl = mesh(wingGeo, birdMat, l);
        const wr = mesh(wingGeo, birdMat, r);
        wr.scale.x = -1;
        wl.scale.set(2.4);
        wr.scale.set(-2.4, 2.4, 2.4);
        birds.push({ node, l, r, y, z, size: size * 3.4, phase, speed });
    });

    const v = { nose: [0, 0, 0.7], l: [-0.55, 0.04, -0.4], r: [0.55, 0.04, -0.4], keel: [0, -0.16, -0.4], tail: [0, 0.02, -0.4] };
    const tris = [[v.nose, v.l, v.tail], [v.nose, v.tail, v.r], [v.nose, v.keel, v.tail]];
    const pos = [];
    const nor = [];
    tris.forEach(([a, b, c]) => {
        const u = [b[0] - a[0], b[1] - a[1], b[2] - a[2]];
        const w2 = [c[0] - a[0], c[1] - a[1], c[2] - a[2]];
        let n = [u[1] * w2[2] - u[2] * w2[1], u[2] * w2[0] - u[0] * w2[2], u[0] * w2[1] - u[1] * w2[0]];
        const len = Math.hypot(...n) || 1;
        n = n.map((q) => q / len);
        [a, b, c].forEach((p) => {
            pos.push(...p);
            nor.push(...n);
        });
    });
    const planeGeo = new Geometry(gl, {
        position: { size: 3, data: new Float32Array(pos) },
        normal: { size: 3, data: new Float32Array(nor) },
        uv: { size: 2, data: new Float32Array((pos.length / 3) * 2) },
    });
    const paper = new Transform();
    paper.setParent(lightGroup);
    mesh(planeGeo, generic({ color: [1, 1, 1], shade: [0.62, 0.7, 0.82], ambient: 0.1, twoSided: true, rim: [0.05, 0.08, 0.04] }), paper).scale.set(0.95, 0.95, 0.95);

    // =============== theme + loop ===============
    let halfW = 3.7;
    let halfH = 2.8;
    let w = 0;
    let h = 0;
    function fit() {
        if (!w || !h) return;
        const t = Math.tan((35 * Math.PI) / 360);
        const z = Math.max(halfH / t, halfW / ((w / h) * t));
        camera.position.set(0, 0.2, z);
    }
    const applyTheme = () => {
        const light = document.documentElement.getAttribute("data-theme") === "light";
        darkGroup.visible = !light;
        lightGroup.visible = light;
        halfW = light ? 3.6 : 3.7;
        halfH = light ? 2.8 : 2.8;
        fit();
    };
    const resize = () => {
        const box = canvas.parentElement?.getBoundingClientRect() || canvas.getBoundingClientRect();
        if (!box.width || !box.height) return;
        w = box.width;
        h = box.height;
        renderer.setSize(w, h);
        camera.perspective({ aspect: w / h });
        fit();
    };
    resize();
    applyTheme();
    let raf = null;
    const themeObserver = new MutationObserver(() => {
        applyTheme();
        if (raf === null) frame(performance.now());
    });
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ["data-theme"] });
    const ro = new ResizeObserver(() => {
        resize();
        if (raf === null) frame(performance.now());
    });
    ro.observe(canvas.parentElement || canvas);

    let mx = 0;
    let my = 0;
    const onMove = (e) => {
        mx = (e.clientX / window.innerWidth - 0.5) * 2;
        my = (e.clientY / window.innerHeight - 0.5) * 2;
    };
    if (!phone && !still) window.addEventListener("pointermove", onMove, { passive: true });

    let visible = true;
    const t0 = performance.now();
    function frame(now) {
        const t = (now - t0) / 1000;
        timeUniforms.forEach((u) => (u.value = t));
        root.rotation.y += (mx * 0.16 - root.rotation.y) * 0.05;
        root.rotation.x += (my * 0.08 - root.rotation.x) * 0.05;

        moonOrbit.rotation.y = t * 0.3;
        moonOrbit.rotation.z = 0.12;
        satOrbit.rotation.y = -t * 0.5;
        rockNode.rotation.y = t * 0.04;
        beacon.scale.set(0.7 + 0.6 * Math.max(0, Math.sin(t * 4)));
        darkGroup.position.y = Math.sin(t * 0.6) * 0.06;

        clouds.forEach((c) => {
            c.node.position.x += c.speed * 0.016;
            if (c.node.position.x > 3.6) c.node.position.x = -3.6;
            const k = c.base * Math.min(1, Math.max(0, (3.4 - Math.abs(c.node.position.x)) / 0.9));
            c.node.scale.set(k, k, k);
        });
        balloon.position.y = 0.2 + Math.sin(t * 0.7) * 0.1;
        balloon.rotation.y = t * 0.18;
        balloon.rotation.z = Math.sin(t * 0.5) * 0.03;
        balloon2.position.y = 0.9 + Math.sin(t * 0.55 + 1) * 0.08;
        flames.forEach((f, i) => f.scale.set(1 + 0.15 * Math.sin(t * 18 + i), 1 + 0.35 * Math.sin(t * 23 + i * 2), 1 + 0.15 * Math.sin(t * 17 + i)));
        birds.forEach((b, i) => {
            const u = ((t * b.speed + b.phase) % 1);
            b.node.position.set(-3.5 + u * 7, b.y + Math.sin(t * 1.3 + i * 2) * 0.12, b.z);
            const k = Math.min(1, Math.min(u, 1 - u) * 8);
            b.node.scale.set(b.size * k);
            const flap = Math.sin(t * 9 + i * 1.7) * 0.6;
            b.l.rotation.z = flap;
            b.r.rotation.z = -flap;
        });
        const a = t * 0.35;
        paper.position.set(Math.cos(a) * 2.8, -1.1 + Math.sin(a * 2.0) * 0.3, Math.sin(a) * 1.4 + 1.0);
        paper.rotation.y = -a + Math.PI;
        paper.rotation.z = Math.cos(a * 2.0) * 0.2;

        renderer.render({ scene, camera });
    }
    const loop = (now) => {
        try {
            frame(now);
        } catch (err) {
            console.error(err);
        }
        raf = requestAnimationFrame(loop);
    };
    const start = () => {
        if (raf === null && !still && visible && !document.hidden) raf = requestAnimationFrame(loop);
    };
    const stop = () => {
        if (raf !== null) cancelAnimationFrame(raf);
        raf = null;
    };

    frame(performance.now());
    canvas.classList.add("is-ready");
    const io = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        visible ? start() : stop();
    });
    io.observe(canvas);
    document.addEventListener("visibilitychange", () => (document.hidden ? stop() : start()));
    start();

    return () => {
        stop();
        io.disconnect();
        ro.disconnect();
        themeObserver.disconnect();
        window.removeEventListener("pointermove", onMove);
    };
}
