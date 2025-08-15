<?php
	global $wp;
	global $wc;

	global $wp_styles;

	require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

	if(function_exists('woositemap_force_update')){
		woositemap_force_update("Order Received");
	}
	if(function_exists('woofinalize_refresh')){
		$order  = new WC_Order( $order_id );
  	$items  = $order->get_items();
  	foreach($items as $item){
    	woofinalize_refresh($item->get_product_id());
  	}
   }

   echo "Order cache flushed.";
