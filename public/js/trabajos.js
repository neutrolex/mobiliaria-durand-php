// Amplía las fotos en un diálogo. Sin JavaScript, el enlace abre la foto directamente.
const visor = document.getElementById('visor');
const foto = visor.querySelector('img');

document.querySelectorAll('.trabajo-foto').forEach((enlace) => {
    enlace.addEventListener('click', (e) => {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        foto.src = enlace.href;
        foto.alt = enlace.querySelector('img').alt;
        visor.showModal();
    });
});

visor.addEventListener('click', (e) => { if (e.target === visor) visor.close(); });
