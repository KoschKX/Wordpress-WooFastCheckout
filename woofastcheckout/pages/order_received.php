<?php
	global $wp;
	global $wc;

	global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
	require_once(plugin_dir_path(__FILE__)."../php/lib.php");

/*
	echo '<link rel="stylesheet" href="/css/font-icons.css">';
	echo '<link rel="stylesheet" href="/css/svg-icons.css">';

	echo '<link rel="stylesheet" id="bootstrap-css" href="https://jewelbeyours.com/wp-content/uploads/porto_styles/bootstrap.css?ver=6.8.3" type="text/css" media="all">';
	echo '<link rel="stylesheet" id="porto-dynamic-style-css" href="https://jewelbeyours.com/wp-content/uploads/porto_styles/dynamic_style.css?ver=6.8.3" type="text/css" media="all">';
	echo '<link rel="stylesheet" href="/css/porto_plugins.optimized.css">';
	echo '<link rel="stylesheet" id="porto-theme-css" href="/wp-content/themes/porto/css/theme.css?ver=6.8.3" type="text/css" media="all">';
	echo '<link rel="stylesheet" href="/css/changes.css">';
	echo '<link rel="stylesheet" href="/css/header.css">';
	echo '<link rel="stylesheet" href="/css/pre.css">';

	echo '<script src="/js/pre.js"></script>';


*/


	get_header();

		echo '<div class="woocommerce">';

			if(isset($_GET['order_id'])){
				fast_checkout_order_recieved($_GET['order_id']);
			}

		echo '</div>';

	get_footer();

	woofastcheckout_emptycart();