<?php
	//global $wp;
	//require_once($_SERVER['DOCUMENT_ROOT']. "/wp-load.php");

	wp_enqueue_script('admin-script', plugin_dir_url( __FILE__ ) . '../js/admin.js');
	wp_enqueue_style('admin-style', plugin_dir_url( __FILE__ ) . '../css/admin.css');
	wp_localize_script('admin-script', 'adminScript', array(
	    'pluginsUrl' => plugin_dir_url( __FILE__ ).'../',
	));

	$woofastcheckout_options = get_option('plugin_options');
?>

<div class="wrap woofastcheckout">
	<h1><?php esc_html_e( 'Fast Checkout', 'woofastcheckout' ); ?></h1>
	<div id="content_wrap" style="text-align:center;">
		<div id="main" style="visibility:hidden;">
			<div id="controls">
				<label for="woofastcheckout_checkout_enabled">Fast Checkout Enabled: </label><input type="checkbox" id="woofastcheckout_checkout_enabled" name="woofastcheckout_checkout_enabled" value="1"
				<?php if( get_option('woofastcheckout_checkout_enabled')=='true'){ echo 'checked="checked"'; } ?>/>
				<br/>
				<br/>
				<label for="woofastcheckout_cart_enabled">Fast Cart Enabled: </label><input type="checkbox" id="woofastcheckout_cart_enabled" name="woofastcheckout_cart_enabled" value="1"
				<?php if( get_option('woofastcheckout_cart_enabled')=='true'){ echo 'checked="checked"'; } ?>/>
				<br/>
				<br/>
				<label for="woofastcheckout_checkout_page">Checkout Page: </label><input type="text" id="woofastcheckout_checkout_page" name="woofastcheckout_checkout_page" style="width:50%;" maxlength="60" value="<?php echo get_option('woofastcheckout_checkout_page'); ?>" />
				<br/>
				<br/>
				<input type="submit" id="submit" value="save" />
			</div>
			<div id="loader" style="display:none;"></div>
			<div id="kosch_message"></div>
		</div>
	</div>
</div>
