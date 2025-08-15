<?php

if ( ! function_exists( 'woofastcheckout_bootstrap' ) ) {

	/**
	 * Initialize the plugin.
	 */

	function woofastcheckout_settings_page(){
		require __DIR__ . '/pages/admin.php';
	}

	function woofastcheckout_bootstrap() {

		load_plugin_textdomain( 'woofastcheckout', false, __DIR__ . '/languages' );

		woofastcheckout_register_admin_page();

	}
}

if ( ! function_exists( 'woofastcheckout_register_admin_page' ) ) {

	/**
	 * Register the admin page.
	 */
	 function woofastcheckout_register_admin_page() {
 		add_action("admin_menu", "woofastcheckout_options_submenu");
 		function woofastcheckout_options_submenu() {
 			add_submenu_page(
 			    'options-general.php',
 			    'Fast Checkout Settings',
 			    esc_html__( 'WooFastCheckout', 'woogastcheckout' ),
 			    'administrator',
 			    'woofastcheckout-options',
 			    'woofastcheckout_settings_page');
 		}
 	}

	function woofastcheckout_register_options() {
		register_setting('woofastcheckout_options', 'woofastcheckout_css');
		register_setting('woofastcheckout_options', 'woofastcheckout_js');
	}
	add_action('admin_init', 'woofastcheckout_register_options');

}

if ( ! function_exists( 'wp_body_open' ) ) {

	/**
	 * Add wp_body_open() template tag if it doesn't exist (WP versions less than 5.2).
	 */
	function wp_body_open() {
		/**
		 * Triggered after the opening body tag.
		 *
		 * @since 5.2.0
		 */
		do_action( 'wp_body_open' );
	}
}
