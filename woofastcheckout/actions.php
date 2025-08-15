<?php

    require __DIR__ . '/php/lib.php';

/* FAST CHECK OUT */
    $fastcheckout_enabled=get_option('woofastcheckout_checkout_enabled');
    function woofastcheckout_scripts(){
      if(is_checkout()){
        $customer_id = get_current_user_id();
        $last_order = wc_get_customer_last_order( $customer_id );
        wp_register_script(
            'woofastcheckout_script',
            plugin_dir_url( __FILE__ ) . 'js/fast_checkout.js',
            array( 'jquery' )
        );
        wp_enqueue_script('woofastcheckout_script' );
        wp_localize_script('woofastcheckout_script', 'woofastcheckoutScript', array(
            'pluginsUrl' => plugin_dir_url( __FILE__ ),
            'checkout_url' => WC_AJAX::get_endpoint( 'checkout' ),
            //'checkoutUrl' => WC_AJAX::get_endpoint( 'checkout' ),,
            'last_order' => $last_order,
            'is_checkout'  => is_checkout() && empty( $wp->query_vars['order-pay'] ) && ! isset( $wp->query_vars['order-received'] ) ? 1 : 0,
            'enabled' => get_option('woofastcheckout_enabled'),
        ));
      };
    }
    if($fastcheckout_enabled=='true'){
        add_action('wp_enqueue_scripts', 'woofastcheckout_scripts');
    }

    /* FAST CHECK OUT */
      $fastcart_enabled=get_option('woofastcheckout_cart_enabled');
      function woofastcart_scripts(){
        wp_register_script(
            'woofastcart_script',
            plugin_dir_url( __FILE__ ) . 'js/fast_cart.js',
            array( 'jquery' )
        );
        wp_enqueue_script('woofastcart_script' );
        wp_localize_script('woofastcart_script', 'woofastcartScript', array(
            'pluginsUrl' => plugin_dir_url( __FILE__ ),
            'wc_ajax_url' => WC_AJAX::get_endpoint( '%%endpoint%%' ),
            'redirectUrl' => get_option('woofastcheckout_checkout_page'),
            'enabled' => get_option('woofastcheckout_enabled'),
        ));
      };
      if($fastcart_enabled=='true'){
          add_action('wp_enqueue_scripts', 'woofastcart_scripts');
      }

    /* EDIT CART */
      function wooeditcart_scripts(){
        wp_register_script(
            'wooeditcart_script',
            plugin_dir_url( __FILE__ ) . 'js/edit_cart.js',
            array( 'jquery' )
        );
        wp_enqueue_script('wooeditcart_script' );
      };
      add_action('wp_enqueue_scripts', 'wooeditcart_scripts');
      add_filter( 'woocommerce_cart_item_name', 'showing_stock_in_cart_items', 99, 3 );
      function showing_stock_in_cart_items( $item_name, $cart_item, $cart_item_key  ) {
          if (is_page( 'cart' ) || is_cart()) {
            $product = $cart_item['data'];
            $sku = $product->get_sku();
            $stock = $product->get_stock_quantity();
            $item_name .='<br><p style="color:gray;" class="product-sku">'.$sku.'</p>';
            $item_name .='<p style="color:gray;" class="product-stock">'.__('<span class="stock_amt">'.$stock.'</span> in stock','woocommerce').'</p>';
            return $item_name;
         }
         return $item_name;
      }
      function remove_stock_info_error($error){
        global $woocommerce;
        if (is_page( 'cart' ) || is_cart()) {
         $error='Some item(s) in your shopping cart are not in stock. The product quantities in <span style="color:red;">red</span> are either in insufficient stock or sold out.<br/><span class="error_nudge">Please click "Update Cart" to continue.</span>';
        }
        return $error;
      }
      add_filter( 'woocommerce_add_error', 'remove_stock_info_error' );
      function thankyou_custom_items_data($order_id) {
        $order = wc_get_order( $order_id );
        $items_data = array();
        echo '<div id="order_data" style="display:none;">';
          foreach ($order->get_items() as $item_id => $item ) {
              $product = $item->get_product();
              $stock=$product->get_stock_quantity();
              $val = $item->get_quantity()."|".$stock;
              echo '<div class="item"><span class="sku">'.$product->get_sku().'</span> | <span class="quantity">'.$item->get_quantity().'</span> | <span class="stock">'.$stock.'</span>'.'</div>';
          }
         echo '</div>';
      }
      add_action( 'woocommerce_thankyou', 'thankyou_custom_items_data', 20, 1 );

        // QUANTITY CACHE
          function order_custom_cache_data($order_id,$mode,$status="") {
            $order = wc_get_order( $order_id );
            $items_data = array();
            if($status=="wc-processing"){$status="p";}
            if($status=="wc-on-hold"){$status="p";}
            if($status=="wc-cancelled"){$status="c";}
            foreach ($order->get_items() as $item_id => $item ) {
              $product = $item->get_product();
              if($product){
                $stock = $product->get_stock_quantity();
                $val = $status."|".$item->get_quantity()."|".$stock;
                if($mode=="save"){
                  update_tmp_quantity($product->get_sku(),$val);
                }else if($mode=="remove"){
                  remove_tmp_quantity($product->get_sku());
                }
              }
            }
          }
          function cart_custom_get_cache_data() {
              get_tmp_quantities();
          }
          function cart_custom_save_cache_data($new_status,$old_status,$post) {
            global $woocommerce; $order = wc_get_order($post->ID);
            if($order){
              order_custom_cache_data($order->get_id(),"save",$new_status);
            }
          }
          function cart_custom_remove_cache_data($order_id) {
            order_custom_cache_data($order_id,"remove");
          }
          add_filter( 'woocommerce_after_cart', 'cart_custom_get_cache_data');
          add_filter( 'transition_post_status', 'cart_custom_save_cache_data',  10, 3);
          add_filter( 'woocommerce_order_status_changed', 'cart_custom_remove_cache_data', 10, 3 );

          add_action( 'woocommerce_before_cart_table', 'update_cart_btn', 10 );
          function update_cart_btn() {
              echo '<td colspan="6" class="actions px-md-2">';
									echo '<div class="cart_totals_toggle shop_table cart-table">';
											echo '<div class="actions" style="text-align:right;">';
												echo '<button type="submit" class="button wc-action-btn wc-action-sm" name="update_cart" value="Update cart" disabled="" aria-disabled="true">Update cart</button>';
											echo '</div>';
										echo '</div>';
              echo '</td>';
          }
