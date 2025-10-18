<?php
/**
 * Plugin Name: East Texas Calculators
 * Description: Modular calculators for construction and remodeling (Concrete + Rebar, Paint, Drywall). Shortcodes: [etc_concrete], [etc_paint], [etc_drywall]
 * Version: 1.2.0
 * Author: Top Rank Mission
 * License: GPL-2.0-or-later
 * Text Domain: etc
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ETC_VERSION', '1.2.0' );
define( 'ETC_PATH', plugin_dir_path( __FILE__ ) );
define( 'ETC_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register( function( $class ) {
    if ( strpos( $class, 'ETC\\Calculators' ) !== 0 ) { return; }
    $path = str_replace( [ 'ETC\\Calculators\\', '\\' ], [ '', DIRECTORY_SEPARATOR ], $class );
    $file = ETC_PATH . 'includes/' . strtolower( $path ) . '.php';
    if ( file_exists( $file ) ) { require_once $file; }
});

function etc_require($rel){ $file = ETC_PATH . $rel; if ( file_exists( $file ) ) require_once $file; }
etc_require('includes/class-assets.php');
etc_require('includes/class-shortcodes.php');
etc_require('includes/class-settings.php');

add_action( 'plugins_loaded', function(){ (new \ETC\Calculators\Shortcodes())->register(); });
add_action( 'wp_enqueue_scripts', [ '\\ETC\\Calculators\\Assets', 'enqueue' ] );
add_action( 'admin_init', [ '\\ETC\\Calculators\\Settings', 'register' ] );
add_action( 'admin_menu', [ '\\ETC\\Calculators\\Settings', 'menu' ] );
