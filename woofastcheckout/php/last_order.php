<?php

    global $wp;
    global $wc;

    global $wp_styles;

    require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

    $customer_id = get_current_user_id();
    $last_order = wc_get_customer_last_order( $customer_id );

    echo $last_order;
