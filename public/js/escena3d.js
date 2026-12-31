// Vista 3D del configurador. Unidades en metros; solo dibuja cuando algo cambia.
import {
    WebGLRenderer, Scene, PerspectiveCamera, HemisphereLight, DirectionalLight, Mesh, BoxGeometry,
    PlaneGeometry, MeshStandardMaterial, ShadowMaterial, LineSegments, EdgesGeometry, LineBasicMaterial,
    BufferGeometry, Float32BufferAttribute, CanvasTexture, Vector3, SRGBColorSpace, Group, OrbitControls,
} from '../vendor/three.min.js';
import { gsap } from '../vendor/gsap.min.js';

gsap.ticker.lagSmoothing(0); // en equipos lentos salta cuadros en vez de alargar la animación

const T = 0.018; // tablero de 18 mm
const CON_VETA = ['roble', 'nogal'];
const sinMovimiento = matchMedia('(prefers-reduced-motion: reduce)');

/** Pieza: centro (x, y, z), tamaño (w, h, d) y dirección desde la que llega al armarse */
const pieza = (x, y, z, w, h, d, desde, metal = false) => ({ x, y, z, w, h, d, desde, metal });

const repartir = (n, desde, hasta) =>
    Array.from({ length: n }, (_, i) => desde + ((i + 1) * (hasta - desde)) / (n + 1));

function caja(W, H, D) {
    return [
        pieza(0, T / 2, 0, W - 2 * T, T, D, [0, -1, 0]),
        pieza(-W / 2 + T / 2, H / 2, 0, T, H, D, [-1, 0, 0]),
        pieza(W / 2 - T / 2, H / 2, 0, T, H, D, [1, 0, 0]),
        pieza(0, H / 2, -D / 2 + 0.003, W - 2 * T, H - 2 * T, 0.006, [0, 0, -1]),
        pieza(0, H - T / 2, 0, W - 2 * T, T, D, [0, 1, 0]),
    ];
}

const PIEZAS = {
    librero(W, H, D, n) {
        const p = caja(W, H, D);
        const partes = W > 1.2 ? 2 : 1; // sobre 120 cm la repisa necesita un apoyo central
        if (partes === 2) p.push(pieza(0, H / 2, 0.003, T, H - 2 * T, D - 0.01, [0, 0, 1]));
        const w = (W - (partes + 1) * T) / partes;
        for (const y of repartir(n, T, H - T)) {
            for (let i = 0; i < partes; i++) {
                const x = partes === 1 ? 0 : (i ? 1 : -1) * (w + T) / 2;
                p.push(pieza(x, y, 0.003, w, T, D - 0.012, [0, 0, 1]));
            }
        }
        return p;
    },
    escritorio(W, H, D, n) {
        const p = [
            pieza(-W / 2 + T / 2, (H - T) / 2, 0, T, H - T, D, [-1, 0, 0]),
            pieza(W / 2 - T / 2, (H - T) / 2, 0, T, H - T, D, [1, 0, 0]),
            pieza(0, H - T - 0.2, -D / 2 + 0.05, W - 2 * T, 0.4, T, [0, 0, -1]),
            pieza(0, H - T / 2, 0, W, T, D, [0, 1, 0]),
        ];
        if (n > 0) {
            const ancho = 0.4;
            const x = W / 2 - T - ancho / 2;
            const alto = Math.min(0.17 * n + T, H - T - 0.05);
            const base = H - T - alto;
            p.push(pieza(x - ancho / 2, H - T - alto / 2, 0.03, T, alto, D - 0.08, [0, 0, 1]));
            p.push(pieza(x, base + T / 2, 0.03, ancho - T, T, D - 0.08, [0, 0, 1]));
            const h = (alto - T) / n;
            for (let i = 0; i < n; i++) {
                const y = base + T + h * (i + 0.5);
                p.push(pieza(x, y, D / 2 - T, ancho - T - 0.006, h - 0.006, T, [0, 0, 1]));
                p.push(pieza(x, y + h * 0.22, D / 2 + 0.004, 0.13, 0.01, 0.014, [0, 0, 1], true));
            }
        }
        return p;
    },
    closet(W, H, D, n) {
        const p = caja(W, H, D);
        const w = (W - 3 * T) / 2;
        const izquierda = -(w + T) / 2;
        const maletero = H - 0.38;
        p.push(pieza(0, maletero, 0.003, W - 2 * T, T, D - 0.012, [0, 0, 1]));
        p.push(pieza(0, (maletero + T / 2) / 2, 0.003, T, maletero - 1.5 * T, D - 0.012, [0, 0, 1]));
        for (const y of repartir(n - 1, T, maletero)) {
            p.push(pieza(izquierda, y, 0.003, w, T, D - 0.012, [0, 0, 1]));
        }
        // Dos cajones bajos y barra para colgar
        for (let i = 0; i < 2; i++) {
            const y = T + 0.1 + i * 0.2;
            p.push(pieza(-izquierda, y, D / 2 - T, w - 0.006, 0.194, T, [0, 0, 1]));
            p.push(pieza(-izquierda, y + 0.05, D / 2 + 0.004, 0.16, 0.01, 0.014, [0, 0, 1], true));
        }
        p.push(pieza(-izquierda, T + 0.4 + T / 2, 0.003, w, T, D - 0.012, [0, 0, 1]));
        p.push(pieza(-izquierda, maletero - 0.09, 0, w, 0.026, 0.026, [1, 0, 0], true));
        return p;
    },
};

function texturaVeta() {
    const lienzo = document.createElement('canvas');
    lienzo.width = 512;
    lienzo.height = 128;
    const c = lienzo.getContext('2d');
    c.fillStyle = '#fff';
    c.fillRect(0, 0, 512, 128);
    let semilla = 7; // veta idéntica en cada visita
    const azar = () => (semilla = (semilla * 16807) % 2147483647) / 2147483647;
    for (let i = 0; i < 90; i++) {
        const y = azar() * 128;
        const onda = 1 + azar() * 4;
        c.strokeStyle = `rgba(60,35,15,${0.04 + azar() * 0.13})`;
        c.lineWidth = 0.5 + azar() * 1.8;
        c.beginPath();
        for (let x = 0; x <= 512; x += 16) c.lineTo(x, y + Math.sin(x / 90 + i) * onda);
        c.stroke();
    }
    const textura = new CanvasTexture(lienzo);
    textura.colorSpace = SRGBColorSpace;
    textura.anisotropy = 4;
    return textura;
}

export function crearEscena(contenedor, inicial) {
    const renderer = new WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    contenedor.append(renderer.domElement);
    renderer.domElement.setAttribute('role', 'img');

    const scene = new Scene();
    const camera = new PerspectiveCamera(30, 1, 0.1, 60);
    camera.position.set(-2.4, 1.5, 4.4);

    scene.add(new HemisphereLight(0xffffff, 0xd6cbc0, 2));
    const luz = new DirectionalLight(0xffffff, 2);
    luz.position.set(2.5, 5, 4);
    luz.castShadow = true;
    luz.shadow.mapSize.set(2048, 2048);
    luz.shadow.normalBias = 0.01;
    luz.shadow.bias = -0.0002;
    Object.assign(luz.shadow.camera, { left: -2.6, right: 2.6, top: 3.2, bottom: -2.6, near: 0.5, far: 12 });
    scene.add(luz);

    const piso = new Mesh(new PlaneGeometry(14, 14), new ShadowMaterial({ opacity: 0.16 }));
    piso.rotation.x = -Math.PI / 2;
    piso.receiveShadow = true;
    scene.add(piso);

    const cubo = new BoxGeometry(1, 1, 1);
    const aristas = new EdgesGeometry(cubo);
    const veta = texturaVeta();
    const lisa = new MeshStandardMaterial({ roughness: 0.65 });
    const conVeta = new MeshStandardMaterial({ roughness: 0.6, map: veta });
    // En piezas verticales la veta corre a lo alto
    const vetaVertical = veta.clone();
    vetaVertical.center.set(0.5, 0.5);
    vetaVertical.rotation = Math.PI / 2;
    const conVetaVertical = new MeshStandardMaterial({ roughness: 0.6, map: vetaVertical });
    const metal = new MeshStandardMaterial({ color: 0x9aa3a6, roughness: 0.35, metalness: 0.4 });
    const linea = new LineBasicMaterial({ color: 0x3b2e24, transparent: true, opacity: 0.28 });
    const cota = new LineBasicMaterial({ color: 0xa95636 });

    const mueble = new Group();
    const cotas = new LineSegments(new BufferGeometry(), cota);
    cotas.frustumCulled = false;
    cotas.geometry.setAttribute('position', new Float32BufferAttribute(new Float32Array(54), 3));
    scene.add(mueble, cotas);

    const etiquetas = ['ancho', 'alto', 'fondo'].map(() => {
        const el = document.createElement('span');
        el.className = 'cota';
        el.setAttribute('aria-hidden', 'true');
        contenedor.append(el);
        return { el, punto: new Vector3() };
    });

    const controles = new OrbitControls(camera, renderer.domElement);
    Object.assign(controles, {
        enableZoom: false, enablePan: false,
        minPolarAngle: 0.7, maxPolarAngle: 1.52, minAzimuthAngle: -1.25, maxAzimuthAngle: 1.25,
    });
    renderer.domElement.style.touchAction = 'pan-y'; // en el celular se puede seguir bajando por la página

    const medida = { W: inicial.ancho / 100, H: inicial.alto / 100, D: inicial.fondo / 100 };
    let modelo = inicial;
    let armado = [];
    let pendiente = 0;
    const tmp = new Vector3();

    function dibujar() {
        pendiente = 0;
        renderer.render(scene, camera);
        const { clientWidth: w, clientHeight: h } = contenedor;
        for (const { el, punto } of etiquetas) {
            tmp.copy(punto).project(camera);
            el.style.transform = `translate(-50%, -50%) translate(${((tmp.x + 1) / 2) * w}px, ${((1 - tmp.y) / 2) * h}px)`;
        }
    }
    const pedirDibujo = () => { pendiente ||= requestAnimationFrame(dibujar); };

    function encuadrar() {
        const { W, H, D } = medida;
        const radio = Math.hypot(W + 0.35, H + 0.25, D + 0.3) / 2;
        const vertical = (camera.fov * Math.PI) / 360;
        const horizontal = Math.atan(Math.tan(vertical) * camera.aspect);
        const distancia = radio / Math.sin(Math.min(vertical, horizontal));
        tmp.copy(camera.position).sub(controles.target).setLength(distancia);
        controles.target.set(0, H / 2 - 0.04, 0);
        camera.position.copy(controles.target).add(tmp);
        controles.update();
    }

    function acotar() {
        const { W, H, D } = medida;
        const x = -W / 2 - 0.1;
        const z = D / 2 + 0.12;
        const xf = W / 2 + 0.1;
        const m = 0.03; // marcas en los extremos
        cotas.geometry.attributes.position.array.set([
            -W / 2, 0.002, z, W / 2, 0.002, z, -W / 2, 0.002, z - m, -W / 2, 0.002, z + m, W / 2, 0.002, z - m, W / 2, 0.002, z + m,
            x, 0, D / 2, x, H, D / 2, x - m, 0, D / 2, x + m, 0, D / 2, x - m, H, D / 2, x + m, H, D / 2,
            xf, 0.002, -D / 2, xf, 0.002, D / 2, xf - m, 0.002, -D / 2, xf + m, 0.002, -D / 2, xf - m, 0.002, D / 2, xf + m, 0.002, D / 2,
        ]);
        cotas.geometry.attributes.position.needsUpdate = true;
        etiquetas[0].punto.set(0, 0, z);
        etiquetas[1].punto.set(x, H / 2, D / 2);
        etiquetas[2].punto.set(xf, 0, 0);
        etiquetas.forEach(({ el }, i) => { el.textContent = `${Math.round([W, H, D][i] * 100)} cm`; });
    }

    function colocar() {
        const piezas = PIEZAS[modelo.tipo](medida.W, medida.H, medida.D, modelo.divisiones);
        while (mueble.children.length < piezas.length) {
            const malla = new Mesh(cubo, lisa);
            malla.castShadow = malla.receiveShadow = true;
            malla.add(new LineSegments(aristas, linea));
            mueble.add(malla);
        }
        const tieneVeta = CON_VETA.includes(modelo.acabado);
        mueble.children.forEach((malla, i) => {
            const p = piezas[i];
            malla.visible = Boolean(p);
            if (!p) return;
            const lejos = (1 - (armado[i]?.avance ?? 1)) * 0.7;
            malla.position.set(p.x + p.desde[0] * lejos, p.y + p.desde[1] * lejos, p.z + p.desde[2] * lejos);
            malla.scale.set(p.w, p.h, p.d);
            malla.material = p.metal ? metal : !tieneVeta ? lisa : p.h > p.w ? conVetaVertical : conVeta;
        });
        acotar();
        encuadrar();
        pedirDibujo();
        return piezas.length;
    }

    function pintar() {
        for (const material of [lisa, conVeta, conVetaVertical]) material.color.set(modelo.color);
        renderer.domElement.setAttribute('aria-label',
            `Vista 3D: ${modelo.tipo === 'closet' ? 'clóset' : modelo.tipo} de ${modelo.ancho} por ${modelo.alto} por ${modelo.fondo} centímetros, acabado ${modelo.acabadoNombre}`);
    }

    /** Las piezas llegan una a una y encajan, como en el taller */
    function armar() {
        gsap.killTweensOf(armado);
        armado = [];
        const total = colocar();
        if (sinMovimiento.matches) return;
        armado = Array.from({ length: total }, () => ({ avance: 0 }));
        gsap.timeline({ defaults: { duration: 0.7, ease: 'power3.out' }, onUpdate: colocar })
            .to(armado, { avance: 1, stagger: { amount: 0.6 } });
        colocar();
    }

    new ResizeObserver(() => {
        const { clientWidth: w, clientHeight: h } = contenedor;
        if (!w || !h) return;
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        encuadrar();
        dibujar();
    }).observe(contenedor);

    controles.addEventListener('change', pedirDibujo);
    pintar();
    armar();

    return {
        actualizar(nuevo) {
            const otroTipo = nuevo.tipo !== modelo.tipo;
            modelo = nuevo;
            pintar();
            const destino = { W: nuevo.ancho / 100, H: nuevo.alto / 100, D: nuevo.fondo / 100 };
            gsap.killTweensOf(medida);
            if (otroTipo || sinMovimiento.matches) {
                Object.assign(medida, destino);
                otroTipo ? armar() : colocar();
            } else {
                gsap.to(medida, { ...destino, duration: 0.35, ease: 'power2.out', onUpdate: colocar });
                colocar();
            }
        },
    };
}
