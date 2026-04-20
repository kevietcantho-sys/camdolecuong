<?php
/**
 * CamDoLeCuong functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage CamDoLeCuong
 * @since CamDoLeCuong 1.0
 */

if (!defined('JOKER_TEXT_DOMAIN')) {
	define('JOKER_TEXT_DOMAIN', 'camdolecuong');
}

require_once get_template_directory() . '/inc/joker-menu-walker.php';
require_once get_template_directory() . '/inc/theme-options.php';

function joker_enqueue_styles() {
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
		array(),
		null
	);
	wp_enqueue_style( 'tailwindcss', get_template_directory_uri() . '/assets/css/style.css', array(), filemtime( get_template_directory() . '/assets/css/style.css' ) );
	wp_enqueue_style( 'jokercss', get_template_directory_uri() . '/style.css', array(), filemtime( get_template_directory() . '/style.css' ) );
}

add_action('wp_enqueue_scripts', 'joker_enqueue_styles');

function register_joker_menus() {
	register_nav_menus([
		'main-menu' => __('Main Menu'),
		'pawn-menu' => __('Cầm đồ'),
		'help-menu' => __('Hỗ trợ'),
		'privacy-menu' => __('Thông tin khác'),
	]);
}
add_action('init', 'register_joker_menus');

add_theme_support( 'title-tag' );
