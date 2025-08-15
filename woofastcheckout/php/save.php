<?php
	global $wp;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

	$fastcheckout_enabled='';
	if(isset($_POST['fastcheckout_enabled'])){
		$fastcheckout_enabled=$_POST['fastcheckout_enabled'];
	}
	$fastcart_enabled='';
	if(isset($_POST['fastcart_enabled'])){
		$fastcart_enabled=$_POST['fastcart_enabled'];
	}
	$fastcheckout_page='';
	if(isset($_POST['fastcheckout_page'])){
		$fastcheckout_page=$_POST['fastcheckout_page'];
	}

	update_option( 'woofastcheckout_checkout_enabled',$fastcheckout_enabled);
	update_option( 'woofastcheckout_cart_enabled',$fastcart_enabled);
	update_option( 'woofastcheckout_checkout_page',$fastcheckout_page);
