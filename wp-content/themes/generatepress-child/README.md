# GeneratePress Child - Remates Judiciales

Child theme de GeneratePress con la portada rediseñada de rematesjudiciales.click.

## Instalación

1. Respaldo de staging (archivos + base de datos).
2. `Apariencia → Temas → Añadir nuevo → Subir tema`:
   - `generatepress-3.6.1.zip` (tema padre, si aún no está instalado).
   - `generatepress-child.zip`.
3. Activar **GeneratePress Child - Remates Judiciales**.

## Qué incluye

- `front-page.php`: portada con remates reales de WordPress.
- Filtros por tipo de bien, departamento, ciudad y rango de precio.
- Grid de 3 fichas por fila en escritorio (2 en tablet, 1 en móvil).
- Botón "Cargar más remates".
- Enlaces "Ver remate" a cada entrada real.
- Sección de membresía con aviso de solo información.

## Configuración recomendada en Personalizar

- **Diseño → Ancho del contenedor:** 1240 px.
- **Diseño → Layout:** contenido a ancho completo en la portada (el tema lo fuerza sin sidebar).
- **Colores:** acento `#1256c8`, fondo `#f2f6fb`, texto `#0b1f3a`.
- **Header:** logo existente y menú principal; el child lo pinta en azul marino.
- **Tipografía:** la portada usa Bricolage Grotesque incluida en el tema.

## Herencia de configuración

El child incluye un filtro en `functions.php` para leer los ajustes del Customizer del tema padre (`theme_mods_generatepress`). Los menús se heredan. Los widgets no: reasígnalos en `Apariencia → Widgets` si el footer los usa.

## Cómo revertir la portada

Renombra `front-page.php` a `front-page.php.bak`. WordPress volverá a usar la portada configurada en `Ajustes → Lectura`.

## Notas

- No activar en producción sin probar antes en staging.
- Las imágenes de la portada son demostración; reemplaza la imagen del hero por una real del sitio.
- Las URLs de categorías usadas: `/casas/`, `/apartamentos/`, `/fincas/`, `/lotes/`, `/carros/`, `/motos/`, `/locales-comerciales/`, `/muebles/`.
