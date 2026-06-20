# kloketen-tema

Tema WordPress para el Sistema de Registro de Indumentaria Escolar Inclusiva del Colegio Provincial Kloketen.

El tema esta basado en Underscores (`_s`) y adapta la portada a una interfaz tipo app/dashboard inspirada en el diseño de referencia:

- Version escritorio con sidebar lateral, barra superior y paneles de gestion.
- Version movil con hero institucional, tarjetas compactas y navegacion inferior.
- Paleta institucional roja, tarjetas blancas, sombras suaves e iconos SVG internos.
- Portada personalizada en `front-page.php`.

## Instalacion

Copiar esta carpeta en:

```text
wp-content/themes/kloketen-tema
```

Luego activar el tema desde el panel de WordPress:

```text
Apariencia > Temas > kloketen-tema
```

## Archivos principales

- `front-page.php`: portada tipo dashboard.
- `style.css`: estilos base del tema y capa visual Kloketen.
- `functions.php`: configuracion del tema, assets e iconos SVG.
- `header.php` / `footer.php`: estructura global, ocultos en portada para mantener la experiencia app.

## Desarrollo

Este repo contiene solo el tema. No incluye WordPress core ni `wp-config.php`.
