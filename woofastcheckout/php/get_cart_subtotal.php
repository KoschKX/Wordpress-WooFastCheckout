<?php
	global $wp;
	global $wc;

	//global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
	require_once(plugin_dir_path(__FILE__)."lib.php");

	$_total.='';
 	$_total.='<span class="woocommerce-Price-currencySymbol">';
      $_total.=get_woocommerce_currency_symbol();
  $_total.='</span>'.WC()->cart->get_subtotal();

  echo $_total;
