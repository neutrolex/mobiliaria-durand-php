# Mobiliaria Durand

Sitio web de Mobiliaria Durand SAC, taller de muebles de melamina y metal a medida en Lima.

**Sitio publicado:** https://neutrolex.github.io/mobiliaria-durand-php/

## Dos formas de publicarlo

El mismo código PHP sirve para ambas:

| | GitHub Pages | Hosting con PHP (InfinityFree) |
|---|---|---|
| Cómo se sirve | HTML generado por `bin/build-static.php` | PHP en vivo |
| Formulario de contacto | Abre WhatsApp con el mensaje escrito | Guarda en MySQL y avisa por correo |
| Panel `/admin/` | No disponible | Disponible |
| Publicación | Automática al subir a `master` | Subir los archivos por FTP |

GitHub Pages no ejecuta PHP. Por eso el workflow `.github/workflows/pages.yml` genera el HTML y publica solo `dist/`.

## Estructura

```text
index.php            Enrutador
config.php           Ajustes públicos (sin claves)
config.local.php     Claves reales; git lo ignora
bin/                 Generador de la versión estática
controllers/ models/ helpers/   Lógica del sitio
views/               Páginas y componentes
public/js/           Configurador 3D, galería, menú y contacto
public/vendor/       three.js 0.186 y GSAP 3.15 empaquetados
admin/               Panel de consultas recibidas
database/            Esquema MySQL
```

## Instalar en un hosting con PHP 8

1. Importa `database/mysql_schema.sql`.
2. Copia `config.local.example.php` como `config.local.php` y completa los datos.
3. Sube los archivos, incluido `config.local.php`.

El teléfono, el correo y la dirección de la empresa están en `config.php`.

## Generar la versión estática en tu equipo

```bash
php bin/build-static.php
php -S localhost:8000 -t dist
```

## Claves

Nunca pongas contraseñas en `config.php`: el repositorio es público. Usa siempre `config.local.php`.
