<?php

  function wcfastcart_get_cart_content(){
    $_items='';

    $cart_items=WC()->cart->get_cart();
    $empty_message='<li class="woocommerce-mini-cart__empty-message empty" style="list-style: none;text-align: left;">No products in the cart.</li>';
    //if(!count($cart_items)){
    //}else{
      foreach ($cart_items as $cart_item_key => $cart_item) {
          //if ( $cart_item['product_id'] == $your_product_id_here )
        $product = $cart_item['data'];

          $_items.='<li class="woocommerce-mini-cart-item mini_cart_item" data-key="'.$cart_item_key.'">';
          $_items.='<div class="product-image">';
            $_items.='<div class="inner">';
              $_items.='<a href="'.get_permalink($product->get_id()).'" aria-label="product">';
                $_items.='<img width="150" height="150" src="'.wcfastcart_product_image($product).'" class="attachment-woocommerce_gallery_thumbnail size-woocommerce_gallery_thumbnail" alt="" decoding="async">';
              $_items.='</a>';
              $_items.='<a href="/cart/?remove_item='.$cart_item_key.'&amp;_wpnonce=e94f3494a1" class="remove remove-product" aria-label="Remove this item" data-product_id="'.$product->get_id().'" data-cart_id="'.$cart_item_key.'" data-product_sku="'.$product->get_sku().'"></a>';
            $_items.='</div>';
          $_items.='</div>';
          $_items.='<div class="product-details">';
            $_items.='<a href="'.get_permalink($product->get_id()).'" class="text-v-dark">';
              $_items.=$product->get_name();
            $_items.='</a>';
            $_items.='<span class="quantity">';
              $_items.=$cart_item['quantity'].' × <span class="woocommerce-Price-amount amount">';
              $_items.='<bdi><span class="woocommerce-Price-currencySymbol">'.get_woocommerce_currency_symbol().'</span>'.$product->get_price().'</bdi>';
            $_items.='</span>';
          $_items.='</span>';
            $_items.='</div>';
          $_items.='<div class="ajax-loading"></div>';
        $_items.='</li>';
      }
    //}
    $_items.='<div style="display:none;" class="fast-checkout" data-currency="'.get_woocommerce_currency_symbol().'" data-subtotal="'.WC()->cart->get_subtotal().'">';
        $_items.='<div class="empty-message" style="display:none;">';
          $_items.=$empty_message;
        $_items.='</div>';
        $_items.='<p class="woocommerce-mini-cart__total total">';
          $_items.='<strong>Subtotal:</strong>';
          $_items.='<span class="woocommerce-Price-amount amount">';
            $_items.='<bdi>';
              $_items.='<span class="woocommerce-Price-currencySymbol"></span>';
              $_items.='<span class="woocommerce-Price-subtotal"></span>';
            $_items.='</bdi>';
          $_items.='</span>';
        $_items.='</p>';
        $_items.='<p class="woocommerce-mini-cart__buttons buttons">';
          $_items.='<a href="/cart/" class="button wc-forward wp-element-button">View cart</a>';
          $_items.='<a href="/checkout/" class="button checkout wc-forward wp-element-button">Checkout</a>';
        $_items.='</p>';
      //}
    $_items.='</div>';

    return $_items;
  }

  function wcfastcart_product_image($product) {
  	global $wpdb;

  	$image_id  = $product->get_image_id();
  	$image_url = wp_get_attachment_image_url( $image_id, 'full' );

  	$SKU = $product->get_sku();
      //$ID = $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key='_sku' AND meta_value='%s' LIMIT 1", $SKU) );

      $src='';

      if(class_exists( 'Featured_Image_By_URL' )){
      	$knawatfibu_options = get_option( 'knawatfibu_options' );
      	$IMG_META = get_post_meta($product->get_id(), '_knawatfibu_url',true);
      	$IMG= maybe_unserialize( $IMG_META );
  		if( is_array( $IMG ) ){
  			$IMG = $IMG['img_url'];
  			if($knawatfibu_options['resize_images']){
  				//$IMG = pathinfo($IMG)['dirname'].'/'.pathinfo($IMG)['filename'].'_t.'.$knawatfibu_options['thumb_filetype'];
  			}
  		}
      if($IMG==''){
        $IMG='/img/placeholder_t.png';
      }
  		$src=$IMG;
  	}

  	return $src;
  }

  function get_cart_item($pid,$is_product=false){
      if($is_product){
        $product = wc_get_product($pid);
        return $product;
      }else{
        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
          if ( $cart_item['product_id'] == $pid ) {
              return json_encode($cart_item);
              break;
          }
        }
      }
      return;
  }

  function fast_checkout_order_received($o=null,$f=false,$e=false){

    // do_action("woocommerce_thankyou");

    extract(shortcode_atts(array(
         'order_id' => '',
         'flush_cache' => '',
         'empty_cart' => ''
    ), $atts));

    if(isset($o)&&$order_id=''){$order_id=$o;}
    if(isset($f)&&$flush_cache=''){$order_id=$f;}
    if(isset($e)&&$empty_cart=''){$empty_cart=$e;}

    $order_id = ( isset( $_GET['order_id'] ) ) ? sanitize_text_field( $_GET['order_id'] ) : $order_id;
    $flush_cache = ( isset( $_GET['flush_cache'] ) ) ? sanitize_text_field( $_GET['flush_cache'] ) : $flush_cache;
    $empty_cart = ( isset( $_GET['empty_cart'] ) ) ? sanitize_text_field( $_GET['empty_cart'] ) : $empty_cart;

    if($empty_cart){
      woofastcheckout_empty_cart($order_id);
    }
    if($flush_cache){
      woofastcheckout_flush_cache($order_id);
    }

    wp_enqueue_style('woofastcheckout-style', plugin_dir_url(dirname( __FILE__)).'css/user.css');

    $customer_id = get_current_user_id();
    $order_customer_id = get_post_meta($order_id, '_customer_user', true);

    if(!$order_id||(current_user_can('administrator')&&empty(wc_get_order($order_id)))){
      $message="Order does not exist.";
      $message_class="woocommerce-notice--nonexistant woocommerce-nonexistant-order";
      $authorized=false;
    }else if(!current_user_can('administrator')&&$customer_id!=$order_customer_id){
      $message="You are not authorized to view this order.";
      $message_class="woocommerce-notice--unauthorized woocommerce-unauthorized-order";
      $authorized=false;
    }else{
      $message="Thank you. Your order has been received.";
      $message_class="woocommerce-notice--success woocommerce-thankyou-order-received";
      $authorized=true;
    }

    if($authorized){

      $order = wc_get_order($order_id);
      $order_data = $order->get_data(); // The Order data

      $order_id = $order_data['id'];
      $order_parent_id = $order_data['parent_id'];
      $order_status = $order_data['status'];

      if($order_status=="failed"){
        $message="Order failed.";
        $message_class="woocommerce-notice--failture woocommerce-failed-order";
      }else if($order_status=="on-hold"){
        $message="Order On Hold.";
        $message_class="woocommerce-notice--on-hold woocommerce-on-hold-order";
      }else if($order_status=="cancelled"){
        $message="Order cancelled.";
        $message_class="woocommerce-notice--cancelled woocommerce-cancelled-order";
      }else if($order_status=="completed"){
        $message="Order completed.";
        $message_class="woocommerce-notice--completed woocommerce-completed-order";
      }

      $order_currency = $order_data['currency'];
      $order_currency_symbol = get_woocommerce_currency_symbol();
      $order_version = $order_data['version'];
      $order_payment_method = $order_data['payment_method'];
      $order_payment_method_title = $order_data['payment_method_title'];
      $order_payment_method = $order_data['payment_method'];
      $order_payment_method = $order_data['payment_method'];

      ## Creation and modified WC_DateTime Object date string ##

      // Using a formated date ( with php date() function as method)
      $order_date_created = $order_data['date_created']->date('Y-m-d H:i:s');
      $order_date_modified = $order_data['date_modified']->date('Y-m-d H:i:s');

      // Using a timestamp ( with php getTimestamp() function as method)
      $order_timestamp_created = $order_data['date_created']->getTimestamp();
      $order_timestamp_modified = $order_data['date_modified']->getTimestamp();

      $order_discount_total = $order_data['discount_total'];
      $order_discount_tax = $order_data['discount_tax'];
      $order_shipping_total = $order_data['shipping_total'];
      $order_shipping_tax = $order_data['shipping_tax'];
      $order_total = $order_data['total'];
      $order_total_tax = $order_data['total_tax'];
      $order_customer_id = $order_data['customer_id']; // ... and so on

      ## BILLING INFORMATION:

      $order_billing_first_name = $order_data['billing']['first_name'];
      $order_billing_last_name = $order_data['billing']['last_name'];
      $order_billing_company = $order_data['billing']['company'];
      $order_billing_address_1 = $order_data['billing']['address_1'];
      $order_billing_address_2 = $order_data['billing']['address_2'];
      $order_billing_city = $order_data['billing']['city'];
      $order_billing_state = $order_data['billing']['state'];
      $order_billing_postcode = $order_data['billing']['postcode'];
      $order_billing_country = $order_data['billing']['country'];
      $order_billing_email = $order_data['billing']['email'];
      $order_billing_phone = $order_data['billing']['phone'];

      ## SHIPPING INFORMATION:

      $order_shipping_first_name = $order_data['shipping']['first_name'];
      $order_shipping_last_name = $order_data['shipping']['last_name'];
      $order_shipping_company = $order_data['shipping']['company'];
      $order_shipping_address_1 = $order_data['shipping']['address_1'];
      $order_shipping_address_2 = $order_data['shipping']['address_2'];
      $order_shipping_city = $order_data['shipping']['city'];
      $order_shipping_state = $order_data['shipping']['state'];
      $order_shipping_postcode = $order_data['shipping']['postcode'];
      $order_shipping_country = $order_data['shipping']['country'];

      $order_shipping_method = $order->get_shipping_method();
    }

    $_content="";

    //$_content.='<link rel="stylesheet" href="'.plugin_dir_url( dirname( __FILE__) ).'css/user.css'.'" media="all">';

    //echo '<div class="woocommerce">';
    $_content.='<div class="woocommerce-order woocommerce-thankyou col-lg-8 mx-auto px-0">';
        $_content.='<p class="woocommerce-notice woocommerce-thankyou-order-received '.$message_class.' line-height-md text-center text-v-dark">';
          $_content.='<i class="fas fa-check me-2"></i>';
          $_content.=$message;
        $_content.='</p>';

        if($authorized){
          $_content.='<div class="d-flex flex-wrap order-info m-b-xl m-t-xs pt-3 w-100">';
            $_content.='<div class="woocommerce-order-overview__order order order-item">';
                $_content.='Order Number';
                $_content.='<mark class="font-weight-bold order-number">'.$order_id.'</mark>';
            $_content.='</div>';
            $_content.='<div class="woocommerce-order-overview__status status order-item">';
                $_content.='Status';
                $_content.='<mark class="font-weight-bold order-status text-primary text-uppercase">'.$order_status.'</mark>';
            $_content.='</div>';
            $_content.='<div class="woocommerce-order-overview__date date order-item">';
                $_content.='Date';
                $_content.='<mark class="font-weight-bold order-date">'.$order_date_created.'</mark>';
            $_content.='</div>';
            $_content.='<div class="woocommerce-order-overview__total total order-item">';
                $_content.='Total';
                $_content.='<mark class="font-weight-bold order-total"><span class="woocommerce-Price-amount amount">';
                  $_content.='<span class="woocommerce-Price-currencySymbol">'.$order_currency_symbol.'</span>'.$order_total.'</span>';
                $_content.='</mark>';
            $_content.='</div>';

            $_content.='<div class="woocommerce-order-overview__payment-method method order-item">';
              $_content.='Payment method';
              $_content.='<mark class="font-weight-bold order-status">'.$order_payment_method_title.'</mark>';
            $_content.='</div>';
          $_content.='</div>';

          $_content.='<div class="featured-boxes pt-4 pb-3 p-l-lg p-r-lg">';
            $_content.='<h4 class="card-sub-title text-md">Your order</h4>';
            $_content.='<table class="woocommerce-table woocommerce-table--order-details shop_table order_details text-v-dark">';
              $_content.='<thead>';
                $_content.='<tr>';
                  $_content.='<th class="woocommerce-table__product-name product-name" colspan="2">Product</th>';
                $_content.='</tr>';
              $_content.='</thead>';
            $_content.='<tbody>';

              foreach ( $order->get_items() as $item_id => $item ) {
                $product_id = $item->get_product_id();
                  $variation_id = $item->get_variation_id();
                  $product = $item->get_product();
                  $product_price = $product->get_price();
                  $product_name = $item->get_name();
                  $quantity = $item->get_quantity();
                  $subtotal = $item->get_subtotal();
                  $total = $item->get_total();
                  $tax = $item->get_subtotal_tax();
                  $tax_class = $item->get_tax_class();
                  $tax_status = $item->get_tax_status();
                  $allmeta = $item->get_meta_data();
                  $somemeta = $item->get_meta( '_whatever', true );
                  $item_type = $item->get_type();

                  $_content.='<tr class="woocommerce-table__line-item order_item">';

                    $_content.='<td class="woocommerce-table__product-name product-name">';
                      $_content.='<a href="https://jewelbeyours.com/product/4mm-omega-chain-necklace/">'.$product_name.'</a> <strong class="product-quantity">×&nbsp;'.$quantity.'</strong></td>';
                    $_content.='<td class="woocommerce-table__product-total product-total">';
                        $_content.='<span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">'.$order_currency_symbol.'</span>'.$product_price.'</bdi></span>';
                    $_content.='</td>';

                  $_content.='</tr>';
                }

            $_content.='</tbody>';
              $_content.='<tfoot>';
                $_content.='<tr>';
                  $_content.='<th scope="row"><h4 class="mb-0">Subtotal:</h4></th>';
                  $_content.='<td><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">'.$order_currency_symbol.'</span>'.$order_total.'</span></td>';
                    $_content.='</tr>';
                      $_content.='<tr>';
                        $_content.='<th scope="row"><h4 class="mb-0">Shipping:</h4></th>';
                        $_content.='<td>'.$order_shipping_method.'</td>';
                      $_content.='</tr>';
                      $_content.='<tr>';
                        $_content.='<th scope="row"><h4 class="mb-0">Payment method:</h4></th>';
                        $_content.='<td>'.$order_payment_method_title.'</td>';
                      $_content.='</tr>';
                      $_content.='<tr>';
                        $_content.='<th scope="row"><h4 class="mb-0">Total:</h4></th>';
                    $_content.='<td><span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">'.$order_currency_symbol.'</span>'.$order_total.'</span></td>';
                $_content.='</tr>';
              $_content.='</tfoot>';
            $_content.='</table>';
          $_content.='</div>';
        }
      $_content.='</div>';
    $_content.='</div>';

    echo $_content;
  }

  function woofastcheckout_flush_cache($order_id){
    wp_register_script(
          'wooflushcache_script',
          plugin_dir_url(dirname(__FILE__)) . 'js/flush_cache.js',
          array( 'jquery' )
    );
    wp_enqueue_script('wooflushcache_script' );
    wp_localize_script('wooflushcache_script', 'flushcacheScript', array(
        'pluginsUrl' => plugin_dir_url(dirname(__FILE__)),
        'order' => $order_id,
        'enabled' => get_option('woofastcheckout_enabled'),
    ));
  }

  function woofastcheckout_empty_cart($order_id){
    wp_register_script(
          'wooemptycart_script',
          plugin_dir_url(dirname(__FILE__)). 'js/empty_cart.js',
          array( 'jquery' )
    );
    wp_enqueue_script('wooemptycart_script' );
    wp_localize_script('wooemptycart_script', 'emptycartScript', array(
        'pluginsUrl' => plugin_dir_url(dirname(__FILE__)),
        'order' => $order_id,
        'enabled' => get_option('woofastcheckout_enabled'),
    ));
  }


  /* STOCK MANAGER */
    function cart_error_redirect(){
      if (is_page( 'checkout' ) || is_checkout()) {
        global $wc;
        global $wp;
        $cnt=do_shortcode('[woocommerce_checkout]');
        if(strpos($cnt,'There are some issues with the items in your cart.'))
        {
           wp_redirect(wc_get_cart_url());
        }
      }
    }
    function update_tmp_quantity($sku,$txt){
        $cache_base_dir= ABSPATH .'/wp-content/cache_checkout/';
        $cache_file="tmp_quantities.txt";
        if ( ! is_dir( $cache_base_dir) ) {
            wp_mkdir_p( $cache_base_dir);
            chmod( $cache_base_dir, 0775 );
        }
        if (!file_exists($cache_base_dir.$cache_file)) {
            touch($cache_base_dir.$cache_file);
        }
        $cnt=file_get_contents($cache_base_dir.$cache_file);
        if(str_contains($cnt,$sku.":")){
            $val=tmp_quantity_string_between($cnt,$sku.":","\n");
            $cnt=str_replace($sku.":".$val."\n",$sku.":".$val.','.$txt."\n",$cnt);
            file_put_contents($cache_base_dir.$cache_file, $cnt);
        }else{
            file_put_contents($cache_base_dir.$cache_file, $cnt.$sku.":".$txt."\n");
        }
    }
    function remove_tmp_quantity($sku){
      $cache_base_dir= ABSPATH .'/wp-content/cache_checkout/';
      $cache_file="tmp_quantities.txt";
      if (file_exists($cache_base_dir.$cache_file)) {
        $cnt=file_get_contents($cache_base_dir.$cache_file);
        if(str_contains($cnt,$sku.":")){
            $val=tmp_quantity_string_between($cnt,$sku.":","\n");
            $cnt=str_replace($sku.":".$val."\n","",$cnt);
            file_put_contents($cache_base_dir.$cache_file, $cnt);
        }
      }
    }
    function tmp_quantity_string_between($string, $start, $end){
        $string = ' ' . $string;
        $ini = strpos($string, $start);
        if ($ini == 0) return '';
        $ini += strlen($start);
        $len = strpos($string, $end, $ini) - $ini;
        return substr($string, $ini, $len);
    }
    function get_tmp_quantities(){
      $cache_base_dir= ABSPATH .'/wp-content/cache_checkout/';
      $cache_file="tmp_quantities.txt";
      echo '<div id="qty_data" style="display:block;">';
      if (file_exists($cache_base_dir.$cache_file)) {
         $lines = file($cache_base_dir.$cache_file);
         foreach($lines as $line) {
           $qarrA=$keywords = preg_split("/[:]+/", $line);
           $qarrB=$keywords = explode('|', $qarrA[1]);
           $sku=$qarrA[0];
           $val=$qarrA[1];
           //$stat=$qarrB[0];
           //$iqty=$qarrB[1];
           //$sqty=$qarrB[2];
           echo '<div class="item" data-sku="'.$sku.'"><span class="sku">'.$sku.'</span>: <span class="val">'.$val.'</span></div>';
           //echo '<div class="item" data-sku="'.$sku.'"><span class="sku">'.$sku.'</span> | <span class="qty">'.$iqty.'</span> | <span class="stk">'.$sqty.'</span>  | <span class="stt">'.$stat.'</span>'.'</div>';
         }
       }
       echo '</div">';
    }
