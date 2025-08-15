<?php
	global $wp;
	global $wc;

	//global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
	require_once(plugin_dir_path(__FILE__)."lib.php");

	$id=$_POST['id'];

  $is_product=false;
  if(isset($_POST['is_product'])){
    $is_product=$_POST['is_product'];
  }
  echo get_cart_item($id,$is_product);
