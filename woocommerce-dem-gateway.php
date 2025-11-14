<?php
/**
 * Plugin Name: WooCommerce DEM Gateway
 * Plugin URI: https://woothemes.com/woocommerce
 * Description: Saisie manuelle des paiements sur l'interface administrateur.
 * Version: 1.0
 * Author: WooThemes
 * Author URI: https://woothemes.com/
 *	Copyright: © 2009-2011 WooThemes.
 *	License: GNU General Public License v3.0
 *	License URI: http://www.gnu.org/licenses/gpl-3.0.html
 * Requires Plugins: woocommerce
 */



defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/vendor/autoload.php';
// use WC_Dem_Gateway;

use App\Controller\WC_Dem_Custom_Menu;

$dem_custom_menu = new WC_Dem_Custom_Menu();

add_action('plugins_loaded', 'woocommerce_dem_gateway_init', 0);

function woocommerce_dem_gateway_init() {
	if ( !class_exists( 'WC_Payment_Gateway' ) ) return;
	/**
 	 * Localisation
	 */
	load_plugin_textdomain('wc-dem-gateway', false, dirname( plugin_basename( __FILE__ ) ) . '/languages');
    
	require_once __DIR__ . '/class-wc-dem-gateway.php';
	
	/**
 	* Add the Gateway to WooCommerce
 	**/
	function woocommerce_add_dem_gateway($methods) {
		$methods[] = 'WC_Dem_Gateway';
		return $methods;
	}
	
	add_filter('woocommerce_payment_gateways', 'woocommerce_add_dem_gateway' );
}
