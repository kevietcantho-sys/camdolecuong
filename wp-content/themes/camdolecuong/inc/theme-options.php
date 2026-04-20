<?php
if ( ! class_exists( 'Redux' ) ) {
	return;
}

$optionName = "joker_theme_options";
$theme      = wp_get_theme(); // For use with some settings. Not necessary.
$args       = array(
	'display_name'    => $theme->get( 'Name' ),
	'display_version' => $theme->get( 'Version' ),
	'menu_title'      => esc_html__( 'Theme Options', JOKER_TEXT_DOMAIN ),
	'menu_position'   => 99,
	'customizer'      => true,
);

Redux::set_args( $optionName, $args );

Redux::set_section(
	$optionName,
	array(
		'title'  => esc_html__( 'General Setting', JOKER_TEXT_DOMAIN ),
		'id'     => 'general',
		'desc'   => esc_html__( '', JOKER_TEXT_DOMAIN ),
		'icon'   => 'el el-dashboard',
		'fields' => array(
			array(
				'id'       => 'hotline',
				'type'     => 'text',
				'title'    => esc_html__( 'Hotline', JOKER_TEXT_DOMAIN ),
				'desc'     => esc_html__( '', JOKER_TEXT_DOMAIN ),
				'subtitle' => esc_html__( '', JOKER_TEXT_DOMAIN ),
			)
		)
	)
);

Redux::set_section(
	$optionName,
	array(
		'title'  => esc_html__( 'Homepage Setting', JOKER_TEXT_DOMAIN ),
		'id'     => 'home',
		'desc'   => esc_html__( '', JOKER_TEXT_DOMAIN ),
		'icon'   => 'el el-home',
		'fields' => array(
			array(
				'id'       => 'home-banner',
				'type'     => 'media',
				'title'    => esc_html__( 'Banner Image', JOKER_TEXT_DOMAIN ),
				'desc'     => esc_html__( '', JOKER_TEXT_DOMAIN ),
				'subtitle' => esc_html__( '', JOKER_TEXT_DOMAIN ),
				'hint'     => array(
					'content' => 'Update homepage banner image',
				)
			)
		)
	)
);
