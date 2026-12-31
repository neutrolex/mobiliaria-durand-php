const boton = document.getElementById('menu-boton');
const menu = document.getElementById('menu');

function abrir(estado) {
    boton.setAttribute('aria-expanded', String(estado));
    menu.classList.toggle('abierto', estado);
}

boton.addEventListener('click', () => abrir(boton.getAttribute('aria-expanded') !== 'true'));
menu.addEventListener('click', (e) => { if (e.target.closest('a')) abrir(false); });
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('abierto')) {
        abrir(false);
        boton.focus();
    }
});
