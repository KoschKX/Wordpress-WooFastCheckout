<?php
	global $wp;
	global $wc;

	//global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");
	require_once(plugin_dir_path(__FILE__)."lib.php");

	if(isset($_POST['id'])){$id=$_POST['id'];}
	if(isset($_POST['qty'])){$qty=$_POST['qty'];}
	if(isset($_POST['submit'])){$sku=$_POST['sku'];}

	$remove=false;
	if(isset($_POST['remove'])){
		$remove=$_POST['remove'];
	}

	if($remove=='true'&&isset($id)&&isset($qty)&&isset($sku)){
		if(isset($id)){
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				if($cart_item['product_id'] == $id ) {
					WC()->cart->remove_cart_item( $cart_item_key );
				}
			}
		}
	}else{
		if(isset($id)&&isset($qty)){
			WC()->cart->add_to_cart($id,$qty);
		}
	}

	echo wcfastcart_get_cart_content();
