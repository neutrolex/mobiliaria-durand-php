// La consulta sale por WhatsApp: el sitio no tiene servidor que la reciba.
const formulario = document.getElementById('formulario');

formulario.addEventListener('submit', (e) => {
    e.preventDefault();
    const { nombre, servicio, mensaje } = Object.fromEntries(new FormData(formulario));
    const texto = [
        `Hola, soy ${nombre.trim()}.`,
        servicio && `Necesito: ${servicio}.`,
        mensaje.trim(),
    ].filter(Boolean).join('\n');
    const enlace = `https://wa.me/${formulario.dataset.numero}?text=${encodeURIComponent(texto)}`;
    window.open(enlace, '_blank', 'noopener');
});
