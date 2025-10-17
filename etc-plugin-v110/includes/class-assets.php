<?php
namespace ETC\Calculators;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Assets {
  public static function enqueue() {
    if ( ! is_singular() ) { return; }
    global $post;
    $content = isset($post->post_content) ? $post->post_content : '';

    $need_css = false;

    if ( has_shortcode( $content, 'etc_concrete' ) ) {
      $need_css = true;
      wp_enqueue_script( 'etc-common', ETC_URL . 'assets/js/calculators.js', [ 'jquery' ], ETC_VERSION, true );
      wp_enqueue_script( 'etc-concrete', ETC_URL . 'assets/js/concrete.js', [ 'jquery', 'etc-common' ], ETC_VERSION, true );
    }
    if ( has_shortcode( $content, 'etc_paint' ) ) {
      $need_css = true;
      wp_enqueue_script( 'etc-common', ETC_URL . 'assets/js/calculators.js', [ 'jquery' ], ETC_VERSION, true );
      wp_enqueue_script( 'etc-paint', ETC_URL . 'assets/js/paint.js', [ 'jquery', 'etc-common' ], ETC_VERSION, true );
    }
    if ( has_shortcode( $content, 'etc_drywall' ) ) {
      $need_css = true;
      wp_enqueue_script( 'etc-common', ETC_URL . 'assets/js/calculators.js', [ 'jquery' ], ETC_VERSION, true );
      wp_enqueue_script( 'etc-drywall', ETC_URL . 'assets/js/drywall.js', [ 'jquery', 'etc-common' ], ETC_VERSION, true );
    }

    $opts = get_option('etc_options', [] );
    $disable_css = isset($opts['disable_css']) ? (bool)$opts['disable_css'] : false;

    if ( $need_css && ! $disable_css ) {
      wp_enqueue_style( 'etc-calculators', ETC_URL . 'assets/css/calculators.css', [], ETC_VERSION );
    }
  }
}
