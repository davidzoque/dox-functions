<?php
/**
 * Plugin Name: Dox Functions
 * Plugin URI:  https://doxstudio.com
 * Description: Administra funciones de PHP y scripts del sitio (píxeles, Analytics, verificaciones) con un panel visual. Activa o desactiva cada uno con un clic, sin tocar functions.php.
 * Version:     1.4.2
 * Author:      Dox Studio
 * Author URI:  https://doxstudio.com
 * License:     GPL-2.0+
 * Update URI:  https://github.com/davidzoque/dox-functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOX_FUNCTIONS_VERSION', '1.4.2' );
define( 'DOX_FUNCTIONS_FILE', __FILE__ );
define( 'DOX_FUNCTIONS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DOX_FUNCTIONS_URL', plugin_dir_url( __FILE__ ) );

// Menú común de los plugins de Dox Studio. Cada plugin Dox lleva su copia y se
// carga solo la más nueva de las instaladas.
// Con file_exists: si la carpeta llegara a medias (una subida cortada), el plugin
// sigue en pie en vez de tumbar el sitio con un error fatal. Se apunta igual en
// Dox Plugins si otro plugin Dox trae el core y, si no, vuelve a Herramientas (el
// respaldo de Dox_Functions_Admin::menu()).
if ( file_exists( DOX_FUNCTIONS_DIR . 'dox-core/loader.php' ) && file_exists( DOX_FUNCTIONS_DIR . 'dox-core/version.php' ) ) {
	require_once DOX_FUNCTIONS_DIR . 'dox-core/loader.php';
	if ( class_exists( 'Dox_Core_Loader' ) ) { // Un loader.php vacío (la subida se cortó ahí) existe pero no define nada.
		Dox_Core_Loader::register( require DOX_FUNCTIONS_DIR . 'dox-core/version.php', DOX_FUNCTIONS_DIR . 'dox-core/dox-core.php' );
	}
}

require_once DOX_FUNCTIONS_DIR . 'includes/class-dox-functions-i18n.php';
require_once DOX_FUNCTIONS_DIR . 'includes/class-dox-functions.php';
require_once DOX_FUNCTIONS_DIR . 'includes/class-dox-functions-admin.php';
require_once DOX_FUNCTIONS_DIR . 'includes/class-dox-functions-runner.php';

register_activation_hook( __FILE__, array( 'Dox_Functions', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'Dox_Functions', 'deactivate' ) );

add_action( 'plugins_loaded', array( 'Dox_Functions', 'instance' ) );

// ─── Auto-actualizaciones desde GitHub (Plugin Update Checker) ────────────────
// El plugin lee un info.json estático que el workflow adjunta a cada release.
// Esa descarga sale de github.com y no cuenta contra el límite de 60 peticiones
// por hora de la API REST de GitHub, que se agotaría con muchas webs en la misma
// IP. La ruta larga hace que PUC use el modo JSON y no el modo GitHub. El slug no
// cambia, así que la opción guardada external_updates-dox-functions se conserva.
$dox_functions_puc = DOX_FUNCTIONS_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
if ( file_exists( $dox_functions_puc ) ) {
	require_once $dox_functions_puc;

	$dox_functions_update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
		'https://github.com/davidzoque/dox-functions/releases/latest/download/info.json',
		__FILE__,
		'dox-functions'
	);
}
