<?php
	global $wp;
	global $wc;

	//global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
  	require_once(plugin_dir_path(__FILE__)."lib.php");

  	echo wcfastcart_get_cart_content();
