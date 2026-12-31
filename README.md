# Mobiliaria Durand

Sitio web de Mobiliaria Durand SAC, taller de muebles de melamina y metal a medida en Lima.

**Sitio publicado:** https://neutrolex.github.io/mobiliaria-durand-php/

## Cómo se publica

Al subir cambios a `master`, GitHub Actions genera el HTML desde las vistas PHP y lo publica en GitHub Pages. PHP solo se usa para generar el sitio: no hay servidor, base de datos ni contraseñas. Las consultas llegan por WhatsApp.

## Estructura

```text
config.php        Teléfono, correo y dirección de la empresa
views/            Páginas y secciones
helpers/          Funciones que usan las vistas
public/css/       Estilos
public/js/        Configurador 3D, galería, menú y contacto
public/vendor/    three.js 0.186 y GSAP 3.15 empaquetados
bin/              Generador del sitio
```

## Verlo en tu equipo (PHP 8.1 o superior)

```bash
php bin/build-static.php
php -S localhost:8000 -t dist
```
