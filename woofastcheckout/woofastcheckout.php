<?php
/**
 * Blank Slate
 *
 * @package           woofastcheckout
 * @author            Gary Angelone
 * @copyright         Copyright 2019-2020 by Gary Angelone - All rights reserved.
 * @license           GPL2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Woo Fast Checkout
 * Plugin URI:
 * Description:       Speed up checkout and mini cart.
 * Version:           1.2.1
 * Requires PHP:      5.3
 * Requires at least: 4.7
 * Author:            Gary Angelone
 * Author URI:
 * Text Domain:       woofastcheckout
 * Domain Path:       /languages
 * License:           GPL V2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

/**
 * This code uses WooCommerce, which is licensed under the GNU General Public License v3.
 * https://woocommerce.com/
 */

require __DIR__ . '/functions.php';
require __DIR__ . '/actions.php';
require __DIR__ . '/shortcodes.php';
require __DIR__ . '/styles.php';


add_action( 'plugins_loaded', 'woofastcheckout_bootstrap' );
