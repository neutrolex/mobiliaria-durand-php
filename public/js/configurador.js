// Controles del configurador. Funcionan aunque el 3D no cargue.
const TIPOS = {
    librero: {
        nombre: 'librero', etiqueta: 'Repisas', unidad: ['repisa', 'repisas'],
        ancho: [40, 240, 120], alto: [60, 240, 180], fondo: [20, 60, 30], divisiones: [1, 7, 4],
    },
    escritorio: {
        nombre: 'escritorio', etiqueta: 'Cajones', unidad: ['cajón', 'cajones'],
        ancho: [80, 240, 150], alto: [70, 110, 75], fondo: [45, 90, 60], divisiones: [0, 4, 3],
    },
    closet: {
        nombre: 'clóset', etiqueta: 'Repisas', unidad: ['repisa', 'repisas'],
        ancho: [80, 300, 200], alto: [180, 260, 240], fondo: [45, 70, 60], divisiones: [2, 7, 5],
    },
};
const MEDIDAS = ['ancho', 'alto', 'fondo', 'divisiones'];

const form = document.getElementById('controles');
const cotizar = document.getElementById('cotizar');
let escena = null;

function leer() {
    const acabado = form.querySelector('[name=acabado]:checked');
    return {
        tipo: form.elements.tipo.value,
        ancho: Number(form.elements.ancho.value),
        alto: Number(form.elements.alto.value),
        fondo: Number(form.elements.fondo.value),
        divisiones: Number(form.elements.divisiones.value),
        acabado: acabado.value,
        acabadoNombre: acabado.dataset.nombre,
        color: acabado.dataset.color,
    };
}

function cambiarTipo(tipo) {
    for (const medida of MEDIDAS) {
        const [min, max, valor] = TIPOS[tipo][medida];
        Object.assign(form.elements[medida], { min, max, value: valor });
    }
    document.getElementById('divisiones-etiqueta').textContent = TIPOS[tipo].etiqueta;
}

function actualizar() {
    const m = leer();
    const { nombre, unidad } = TIPOS[m.tipo];
    for (const medida of MEDIDAS) {
        const texto = medida === 'divisiones' ? String(m[medida]) : `${m[medida]} cm`;
        document.getElementById(`${medida}-valor`).textContent = texto;
        if (medida !== 'divisiones') form.elements[medida].setAttribute('aria-valuetext', texto);
    }
    document.getElementById('acabado-nombre').textContent = m.acabadoNombre;

    const interior = m.divisiones ? `, con ${m.divisiones} ${unidad[m.divisiones === 1 ? 0 : 1]}` : '';
    const mensaje = `Hola, quiero cotizar un ${nombre} de melamina de ${m.ancho} cm de ancho, `
        + `${m.alto} cm de alto y ${m.fondo} cm de fondo${interior}. Acabado: ${m.acabadoNombre}.`;
    cotizar.href = `https://wa.me/${cotizar.dataset.numero}?text=${encodeURIComponent(mensaje)}`;

    escena?.actualizar(m);
}

form.addEventListener('input', (e) => {
    if (e.target.name === 'tipo') cambiarTipo(e.target.value);
    actualizar();
});
form.addEventListener('submit', (e) => e.preventDefault());

// Al volver atrás, el navegador puede restaurar valores con los límites de otro mueble
form.reset();
actualizar();

try {
    const { crearEscena } = await import('./escena3d.js');
    escena = crearEscena(document.getElementById('escena-lienzo'), leer());
    document.getElementById('escena').classList.add('lista');
    document.getElementById('escena-ayuda').hidden = false;
} catch (error) {
    // Sin WebGL queda la foto de respaldo y los controles siguen sirviendo
    console.warn('Vista 3D no disponible:', error);
}
