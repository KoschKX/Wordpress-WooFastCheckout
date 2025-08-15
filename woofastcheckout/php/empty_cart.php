<?php
	global $wp;
	global $wc;

	//global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
  	require_once(plugin_dir_path(__FILE__)."lib.php");

	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
	  WC()->cart->remove_cart_item( $cart_item_key );
	}

	echo "Cart emptied.";