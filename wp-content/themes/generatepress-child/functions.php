<?php
/**
 * GeneratePress child theme functions.
 *
 * @package GeneratePress_Child_Remates
 */

/**
 * Make the child theme read the parent theme's Customizer settings.
 *
 * GeneratePress stores its settings per theme. Without this, activating the
 * child theme resets the header, colors, layout and menu locations.
 * Remove this filter once the settings have been saved on the child theme.
 */
add_filter(
	'pre_option_theme_mods_' . get_option( 'stylesheet' ),
	function ( $pre ) {
		if ( false !== $pre || ! is_child_theme() || 'generatepress' !== get_template() ) {
			return $pre;
		}

		$parent_mods = get_option( 'theme_mods_generatepress' );

		return false !== $parent_mods ? $parent_mods : $pre;
	}
);

/**
 * Front page uses no sidebar.
 */
add_filter(
	'generate_sidebar_layout',
	function ( $layout ) {
		return is_front_page() ? 'no-sidebar' : $layout;
	}
);

/**
 * Enqueue child styles and the load-more script.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$style_path = get_stylesheet_directory() . '/assets/css/remates.css';

		wp_enqueue_style(
			'generatepress-child-remates',
			get_stylesheet_directory_uri() . '/assets/css/remates.css',
			array( 'generate-style' ),
			file_exists( $style_path ) ? filemtime( $style_path ) : '1.0.0'
		);

		if ( is_front_page() ) {
			$script_path = get_stylesheet_directory() . '/assets/js/load-more.js';

			wp_enqueue_script(
				'generatepress-child-load-more',
				get_stylesheet_directory_uri() . '/assets/js/load-more.js',
				array(),
				file_exists( $script_path ) ? filemtime( $script_path ) : '1.0.0',
				true
			);
		}
	}
);
