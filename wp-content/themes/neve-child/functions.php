<?php
/**
 * Neve child theme functions.
 */

add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'neve-child-remates',
		get_stylesheet_directory_uri() . '/assets/css/remates.css',
		array('neve-style'),
		filemtime(get_stylesheet_directory() . '/assets/css/remates.css')
	);

	if (is_front_page()) {
		wp_enqueue_script(
			'neve-child-load-more',
			get_stylesheet_directory_uri() . '/assets/js/load-more.js',
			array(),
			filemtime(get_stylesheet_directory() . '/assets/js/load-more.js'),
			true
		);
	}
});
