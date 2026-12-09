/**
 * Hero 3D scene (framework-free, ogl): small low-poly objects that follow the
 * theme. Dark = space (ringed planet, moon, satellite). Light = sky (sun,
 * drifting clouds, hot-air balloon, paper plane). Everything is built from
 * ogl primitives with one tiny shader, so there are no model files to download.
 *
 * Performance: one canvas, ~40 draw calls, DPR capped at 1.5 (1 on phones),
 * loop paused while off-screen or while the tab is hidden, a single still
 * frame for visitors who prefer reduced motion, and no WebGL = nothing drawn
 * (the page works without it).
 */
import { Renderer, Camera, Transform, Program, Mesh, Sphere, Box, Cylinder, Torus, Plane, Geometry } from "ogl";

const vertex = `
    attribute vec3 position;
    attribute vec3 normal;
    uniform mat4 modelViewMatrix;
    uniform mat4 projectionMatrix;
    uniform mat3 normalMatrix;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    void main() {
        vec4 mv = modelViewMatrix * vec4(position, 1.0);
        vN = normalize(normalMatrix * normal);
        vV = normalize(-mv.xyz);
        vObj = position;
        gl_Position = projectionMatrix * mv;
    }
`;

const fragment = `
    precision highp float;
    uniform vec3 uColor;
    uniform vec3 uColor2;
    uniform vec3 uShade;
    uniform vec3 uRim;
    uniform float uMode;   // 0 flat colour, 1 latitude bands, 2 vertical stripes, 3 emissive
    uniform float uAmbient;
    varying vec3 vN;
    varying vec3 vV;
    varying vec3 vObj;
    void main() {
        vec3 N = normalize(vN);
        if (!gl_FrontFacing) N = -N;
        vec3 L = normalize(vec3(-0.55, 0.75, 0.65));
        float d = dot(N, L) * 0.5 + 0.5;
        d = d * d;
        vec3 base = uColor;
        if (uMode > 0.5 && uMode < 1.5) {
            float b = sin(vObj.y * 7.0 + sin(vObj.x * 3.0) * 0.6) * 0.5 + 0.5;
            base = mix(uColor, uColor2, smoothstep(0.25, 0.75, b));
        } else if (uMode > 1.5 && uMode < 2.5) {
            float a = atan(vObj.x, vObj.z) / 6.2831853 + 0.5;
            base = mod(floor(a * 12.0), 2.0) < 0.5 ? uColor : uColor2;
        }
        vec3 lit = mix(uShade, base, d);
        lit = mix(lit, base, uAmbient);
        float rim = pow(1.0 - max(dot(N, normalize(vV)), 0.0), 3.0);
        lit += uRim * rim;
        if (uMode > 2.5) lit = base + uRim * rim;
        gl_FragColor = vec4(lit, 1.0);
    }
`;

const glowFragment = `
    precision highp float;
    uniform vec3 uColor;
    varying vec2 vUv;
    void main() {
        float r = length(vUv - 0.5) * 2.0;
        float a = pow(clamp(1.0 - r, 0.0, 1.0), 2.2) * 0.9;
        gl_FragColor = vec4(uColor * a, a);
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
    camera.position.set(0, 0, 8.2);

    const scene = new Transform();
    const root = new Transform();
    root.setParent(scene);
    const darkGroup = new Transform();
    const lightGroup = new Transform();
    darkGroup.setParent(root);
    lightGroup.setParent(root);

    const material = (o = {}) =>
        new Program(gl, {
            vertex,
            fragment,
            cullFace: o.twoSided ? null : gl.BACK,
            uniforms: {
                uColor: { value: o.color || [1, 1, 1] },
                uColor2: { value: o.color2 || o.color || [1, 1, 1] },
                uShade: { value: o.shade || [0.05, 0.06, 0.1] },
                uRim: { value: o.rim || [0, 0, 0] },
                uMode: { value: o.mode || 0 },
                uAmbient: { value: o.ambient ?? 0 },
            },
        });
    const mesh = (geometry, program, parent) => {
        const m = new Mesh(gl, { geometry, program });
        m.setParent(parent);
        return m;
    };

    // ---------- DARK: space ----------
    const planetPivot = new Transform();
    planetPivot.setParent(darkGroup);
    planetPivot.position.set(0.15, -0.1, 0);
    mesh(
        new Sphere(gl, { radius: 1.3, widthSegments: 40, heightSegments: 28 }),
        material({ color: [0.64, 0.9, 0.2], color2: [0.12, 0.3, 0.1], shade: [0.02, 0.05, 0.04], rim: [0.35, 0.55, 0.15], mode: 1 }),
        planetPivot,
    );
    const ring = mesh(
        new Torus(gl, { radius: 2.2, tube: 0.1, radialSegments: 8, tubularSegments: 80 }),
        material({ color: [0.75, 0.95, 0.45], shade: [0.1, 0.2, 0.08], ambient: 0.35 }),
        planetPivot,
    );
    ring.scale.set(1, 1, 0.18);
    ring.rotation.x = Math.PI / 2 - 0.32;
    ring.rotation.z = 0.22;

    const moonOrbit = new Transform();
    moonOrbit.setParent(darkGroup);
    moonOrbit.position.copy(planetPivot.position);
    const moon = mesh(
        new Sphere(gl, { radius: 0.3, widthSegments: 20, heightSegments: 14 }),
        material({ color: [0.78, 0.8, 0.84], shade: [0.04, 0.05, 0.08], rim: [0.15, 0.17, 0.22] }),
        moonOrbit,
    );
    moon.position.set(2.9, 0.7, 0);

    const satOrbit = new Transform();
    satOrbit.setParent(darkGroup);
    satOrbit.position.copy(planetPivot.position);
    const sat = new Transform();
    sat.setParent(satOrbit);
    sat.position.set(0, 0, 2.9);
    const metal = material({ color: [0.85, 0.87, 0.9], shade: [0.08, 0.09, 0.13], rim: [0.1, 0.12, 0.2] });
    const panel = material({ color: [0.15, 0.3, 0.55], color2: [0.15, 0.3, 0.55], shade: [0.03, 0.05, 0.12], rim: [0.2, 0.4, 0.2], ambient: 0.2 });
    mesh(new Box(gl, { width: 0.34, height: 0.26, depth: 0.26 }), metal, sat);
    const pl = mesh(new Box(gl, { width: 0.7, height: 0.03, depth: 0.28 }), panel, sat);
    pl.position.x = -0.55;
    const pr = mesh(new Box(gl, { width: 0.7, height: 0.03, depth: 0.28 }), panel, sat);
    pr.position.x = 0.55;
    const dish = mesh(new Cylinder(gl, { radiusTop: 0.14, radiusBottom: 0.02, height: 0.1, radialSegments: 14 }), metal, sat);
    dish.position.set(0, 0.2, 0);

    // ---------- LIGHT: sky ----------
    const sun = new Transform();
    sun.setParent(lightGroup);
    sun.position.set(2.4, 1.4, -2.5);
    mesh(
        new Sphere(gl, { radius: 0.85, widthSegments: 32, heightSegments: 20 }),
        material({ color: [1, 0.86, 0.36], rim: [0.3, 0.2, 0.0], mode: 3 }),
        sun,
    );
    const glow = new Mesh(gl, {
        geometry: new Plane(gl, { width: 1, height: 1 }),
        program: new Program(gl, {
            vertex: glowVertex,
            fragment: glowFragment,
            transparent: true,
            depthWrite: false,
            uniforms: { uColor: { value: [1, 0.85, 0.35] } },
        }),
    });
    glow.scale.set(5.5, 5.5, 1);
    glow.setParent(sun);
    glow.position.z = -0.3;

    const cloudMat = material({ color: [1, 1, 1], shade: [0.7, 0.8, 0.93], ambient: 0.15, rim: [0.1, 0.1, 0.1] });
    const puffGeo = new Sphere(gl, { radius: 1, widthSegments: 18, heightSegments: 12 });
    const clouds = [];
    const makeCloud = (x, y, z, s, speed) => {
        const c = new Transform();
        c.setParent(lightGroup);
        c.position.set(x, y, z);
        c.scale.set(s, s, s);
        [
            [0, 0, 0, 0.55],
            [0.55, -0.08, 0.05, 0.42],
            [-0.55, -0.1, 0, 0.4],
            [0.2, 0.28, 0, 0.42],
            [-0.2, 0.2, 0.1, 0.36],
            [0.95, -0.15, 0, 0.28],
        ].forEach(([px, py, pz, r]) => {
            const m = mesh(puffGeo, cloudMat, c);
            m.position.set(px, py, pz);
            m.scale.set(r * 1.25, r, r);
        });
        clouds.push({ node: c, speed });
    };
    makeCloud(-2.6, 1.7, -1.2, 1.15, 0.12);
    makeCloud(1.6, -1.7, -1.6, 1.3, 0.09);
    makeCloud(-0.6, -0.6, -0.4, 0.8, 0.16);

    const balloon = new Transform();
    balloon.setParent(lightGroup);
    balloon.position.set(0.4, 0.35, 0.6);
    const env = mesh(
        new Sphere(gl, { radius: 0.85, widthSegments: 36, heightSegments: 24 }),
        material({ color: [0.45, 0.72, 0.1], color2: [1, 0.97, 0.9], shade: [0.3, 0.38, 0.2], mode: 2, ambient: 0.1, rim: [0.1, 0.1, 0.05] }),
        balloon,
    );
    env.scale.set(1, 1.18, 1);
    const wood = material({ color: [0.55, 0.37, 0.2], shade: [0.2, 0.12, 0.06] });
    const basket = mesh(new Box(gl, { width: 0.34, height: 0.24, depth: 0.34 }), wood, balloon);
    basket.position.y = -1.42;
    [[-1, -1], [1, -1], [-1, 1], [1, 1]].forEach(([sx, sz]) => {
        const rope = mesh(new Cylinder(gl, { radiusTop: 0.012, radiusBottom: 0.012, height: 0.62, radialSegments: 4 }), wood, balloon);
        rope.position.set(sx * 0.1, -1.0, sz * 0.1);
        rope.rotation.z = sx * -0.14;
        rope.rotation.x = sz * 0.14;
    });

    // paper plane (flat-shaded wedge, two sided)
    const v = {
        nose: [0, 0, 0.7],
        l: [-0.55, 0.04, -0.4],
        r: [0.55, 0.04, -0.4],
        keel: [0, -0.16, -0.4],
        tail: [0, 0.02, -0.4],
    };
    const tris = [
        [v.nose, v.l, v.tail],
        [v.nose, v.tail, v.r],
        [v.nose, v.keel, v.tail],
    ];
    const pos = [];
    const nor = [];
    tris.forEach(([a, b, c]) => {
        const u = [b[0] - a[0], b[1] - a[1], b[2] - a[2]];
        const w = [c[0] - a[0], c[1] - a[1], c[2] - a[2]];
        let n = [u[1] * w[2] - u[2] * w[1], u[2] * w[0] - u[0] * w[2], u[0] * w[1] - u[1] * w[0]];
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
    });
    const paper = new Transform();
    paper.setParent(lightGroup);
    const planeMesh = mesh(
        planeGeo,
        material({ color: [1, 1, 1], shade: [0.62, 0.7, 0.82], ambient: 0.1, twoSided: true, rim: [0.05, 0.08, 0.04] }),
        paper,
    );
    planeMesh.scale.set(0.9, 0.9, 0.9);

    // ---------- loop ----------
    const isLight = () => document.documentElement.getAttribute("data-theme") === "light";
    const applyTheme = () => {
        const light = isLight();
        darkGroup.visible = !light;
        lightGroup.visible = light;
    };
    applyTheme();
    const themeObserver = new MutationObserver(() => {
        applyTheme();
        if (raf === null) frame(performance.now());
    });
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ["data-theme"] });

    let w = 0;
    let h = 0;
    const resize = () => {
        const box = canvas.parentElement?.getBoundingClientRect() || canvas.getBoundingClientRect();
        if (!box.width || !box.height) return;
        w = box.width;
        h = box.height;
        renderer.setSize(w, h);
        camera.perspective({ aspect: w / h });
    };
    resize();
    const ro = new ResizeObserver(resize);
    ro.observe(canvas.parentElement || canvas);

    let mx = 0;
    let my = 0;
    const onMove = (e) => {
        mx = (e.clientX / window.innerWidth - 0.5) * 2;
        my = (e.clientY / window.innerHeight - 0.5) * 2;
    };
    if (!phone && !still) window.addEventListener("pointermove", onMove, { passive: true });

    let raf = null;
    let visible = true;
    let t0 = performance.now();
    const frame = (now) => {
        const t = (now - t0) / 1000;
        root.rotation.y += (mx * 0.18 - root.rotation.y) * 0.05;
        root.rotation.x += (my * 0.1 - root.rotation.x) * 0.05;

        planetPivot.rotation.y = t * 0.12;
        ring.rotation.z = 0.22 + Math.sin(t * 0.3) * 0.02;
        moonOrbit.rotation.y = t * 0.35;
        satOrbit.rotation.y = -t * 0.55;
        satOrbit.rotation.z = 0.35;
        sat.rotation.y = t * 0.8;
        darkGroup.position.y = Math.sin(t * 0.6) * 0.08;

        clouds.forEach((c) => {
            c.node.position.x += c.speed * 0.016;
            if (c.node.position.x > 5.2) c.node.position.x = -5.2;
        });
        balloon.position.y = 0.35 + Math.sin(t * 0.7) * 0.12;
        balloon.rotation.y = t * 0.15;
        balloon.rotation.z = Math.sin(t * 0.5) * 0.03;
        const a = t * 0.35;
        paper.position.set(Math.cos(a) * 3.3, -1.1 + Math.sin(a * 2.0) * 0.35, Math.sin(a) * 1.6 + 1.2);
        paper.rotation.y = -a + Math.PI;
        paper.rotation.z = Math.cos(a * 2.0) * 0.2;
        sun.rotation.y = t * 0.1;

        renderer.render({ scene, camera });
    };
    const loop = (now) => {
        frame(now);
        raf = requestAnimationFrame(loop);
    };
    const start = () => {
        if (raf === null && !still && visible && !document.hidden) raf = requestAnimationFrame(loop);
    };
    const stop = () => {
        if (raf !== null) cancelAnimationFrame(raf);
        raf = null;
    };

    frame(performance.now()); // first frame right away (and the only one when motion is reduced)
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
