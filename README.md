# Dox Functions

Administra funciones de PHP y scripts del sitio (el píxel de Meta, Google Analytics, una verificación de dominio) desde un panel visual con la marca Dox Studio, **sin tocar `functions.php` ni el tema**. Activa o desactiva cada uno con un clic.

## Características

- **Dos tipos**: PHP (se ejecuta con `eval()`) y **HTML, JS o CSS**, que se pega tal cual y se imprime en la **cabecera**, al **inicio del body** o en el **pie** de la web pública (nunca en el escritorio ni en `wp-login.php`)
- **Activa/desactiva** snippets con un clic (sin recargar la página)
- **Ámbitos**: todo el sitio, solo admin, solo frontend, o **"ejecutar una vez"** (corre en la siguiente carga y se desactiva solo; ideal para migraciones y arreglos puntuales)
- **Editor** con resaltado de sintaxis PHP, guardado con `Ctrl/Cmd+S` y botón para validar la sintaxis sin guardar
- **Auto-desactivación segura**: si un snippet falla al cargar, se desactiva solo (evita la pantalla blanca) y el error queda visible en la lista, el editor y un aviso del admin
- **Exportar/importar** funciones en JSON para reutilizarlas entre sitios (las importadas llegan siempre desactivadas)
- **Modo seguro de emergencia**: añade `?dox_safe_mode=1` a cualquier URL del admin para detener todos los snippets, o `define( 'DOX_FUNCTIONS_SAFE_MODE', true );` en `wp-config.php` si no puedes ni iniciar sesión

## Seguridad

Quién puede hacer qué depende del tipo de snippet:

- **PHP** se ejecuta con `eval()`. Si el sitio define `DISALLOW_FILE_EDIT` o `DISALLOW_FILE_MODS`, los snippets PHP no se ejecutan y no se pueden guardar, importar, duplicar ni activar: la pantalla avisa arriba y la tarjeta del tipo PHP sale desactivada. Los que ya estaban guardados se ven y se pueden borrar.
- **HTML, JS o CSS** se imprime sin filtrar en la web pública, así que pide el permiso `unfiltered_html`, el mismo que WordPress exige para publicar scripts en una entrada. Sin él (por ejemplo con `DISALLOW_UNFILTERED_HTML`), los snippets HTML no se pueden guardar, importar, duplicar ni activar, y la tarjeta del tipo HTML sale desactivada con el motivo. Las constantes `DISALLOW_FILE_*` no los paran: no ejecutan nada en el servidor.
* Apagar cualquier snippet siempre se puede. El modo seguro para los dos tipos.

En una red **multisitio** solo los **Super Admins** de red pueden crear, editar, activar o ejecutar snippets de los dos tipos, igual que WordPress reserva la edición de código y `unfiltered_html` a los Super Admins.

## Requisitos

- WordPress 5.5+
- PHP 7.4+

## Instalación

1. Descarga el ZIP de la [última release](https://github.com/davidzoque/dox-functions/releases/latest) (`dox-functions.zip`).
2. En WordPress: **Plugins → Añadir nuevo → Subir plugin**, elige el ZIP y actívalo.
3. Ve a **Dox Plugins → Dox Functions**.

## Ámbitos

Para los snippets **PHP**:

- **Todo el sitio**: en cualquier petición, incluida la pantalla de acceso.
- **Solo admin**: solo en el escritorio con sesión iniciada (no en admin-ajax, admin-post ni cron).
- **Solo frontend**: todo lo que no es el escritorio. Eso incluye la API REST, XML-RPC, el cron de WordPress y `wp-login.php`.
- **Ejecutar una vez**: en la siguiente petición, y se desactiva solo.

Para los snippets **HTML, JS o CSS** (ubicación):

- **Cabecera**: dentro de `<head>` (`wp_head`). Píxeles, Analytics, verificaciones y estilos.
- **Inicio del body**: justo al abrir `<body>` (`wp_body_open`). El `<noscript>` de Google Tag Manager. Necesita un tema que llame a `wp_body_open()`.
- **Pie de página**: antes de cerrar `</body>` (`wp_footer`).

La prioridad ordena los snippets que comparten ubicación (el menor sale antes). El modo seguro para también los HTML; `DISALLOW_FILE_MODS` / `DISALLOW_FILE_EDIT` no, porque solo bloquean el PHP (ver Seguridad).

## Modo seguro

Si un snippet rompe el sitio, visita `/wp-admin/?dox_safe_mode=1` (o añade `?dox_safe_mode=1` a cualquier URL del admin) para **detener** la ejecución de todos los snippets: esa página ya carga sin ellos y pide pulsar "Activar Modo Seguro" para dejarlo guardado (con nonce, para que un enlace puesto en otra web no pueda apagarle los snippets a un administrador). Para **reactivar** la ejecución, entra en **Dox Plugins → Dox Functions** y pulsa "Desactivar Modo Seguro" (protegido con nonce; no se hace por URL).

Si el snippet rompe también la pantalla de acceso (`wp-login.php`) y no puedes entrar al admin, añade esta línea a `wp-config.php` (por FTP o el administrador de archivos del hosting), encima de `/* That's all, stop editing! */`:

`define( 'DOX_FUNCTIONS_SAFE_MODE', true );`

Con ella no se ejecuta ningún snippet, sin necesidad de iniciar sesión. Entra, arregla o desactiva el snippet culpable y luego borra la línea. Mientras esté puesta, el panel lo avisa y el botón "Desactivar Modo Seguro" no aparece.

## Actualizaciones automáticas

Incluye [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) leyendo el archivo `info.json` que el workflow adjunta a cada **release** de este repositorio (público), así que **no requiere configuración ni token**: las actualizaciones aparecen en la pantalla normal de plugins de WordPress. Ese archivo se descarga desde github.com y no cuenta contra el límite de peticiones por hora de la API de GitHub.

## Licencia

GPL-2.0-or-later
