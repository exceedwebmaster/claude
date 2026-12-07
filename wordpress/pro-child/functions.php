<?php
/**
 * Pro child theme bootstrap. Never edit the Pro parent theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EX_CHILD_VERSION', '0.1.0' );

function ex_enqueue_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	wp_enqueue_style( 'ex-tokens', $uri . '/assets/tokens.css', array(), filemtime( $dir . '/assets/tokens.css' ) );
	wp_enqueue_style( 'ex-components', $uri . '/assets/components.css', array( 'ex-tokens' ), filemtime( $dir . '/assets/components.css' ) );
}
add_action( 'wp_enqueue_scripts', 'ex_enqueue_assets', 20 );

require_once get_stylesheet_directory() . '/inc/components.php';
