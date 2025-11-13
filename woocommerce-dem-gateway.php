<?php
/*
Plugin Name: WooCommerce DEM Gateway
Plugin URI: https://woothemes.com/woocommerce
Description: Version TEST SANS BUILD.
Version: 1.0
Author: WooThemes
Author URI: https://woothemes.com/
	Copyright: © 2009-2011 WooThemes.
	License: GNU General Public License v3.0
	License URI: http://www.gnu.org/licenses/gpl-3.0.html
*/

defined( 'ABSPATH' ) || exit;

// use 

add_action('plugins_loaded', 'woocommerce_dem_gateway_init', 0);

function woocommerce_dem_gateway_init() {
	if ( !class_exists( 'WC_Payment_Gateway' ) ) return;
	/**
 	 * Localisation
	 */
	load_plugin_textdomain('wc-dem-gateway', false, dirname( plugin_basename( __FILE__ ) ) . '/languages');
    
	/**
 	 * Gateway class; instance créée dans woocommerce/includes/class-wc-payment-gateways.php l.101 :
 	 */
	class WC_Dem_Gateway extends WC_Payment_Gateway {

		// cf. woocommerce/includes/class-wc-payment-gateways.php l.101 : pas d'arg dans construct
		public function __construct() {
			$this->id = 'dem_gateway';
			$this->icon = 'dashicons-admin-site';
			$this->has_fields = true;
			$this->method_title = 'Passerelle de DEM';
			$this->title = 'Options de paiement proposées :';
			$this->method_description = 'La nouvelle passerelle de paiement.';
			$this->description = 'Choisissez parmi les options de paiement suivantes.';

			$this->init_form_fields();
			$this->init_settings();

			$this->form_fields = array(
				
					'enabled' => array(
						'title' => __( 'Enable/Disable', 'woocommerce' ),
						'type' => 'checkbox',
						'label' => __( 'Autoriser les chèques vacances', 'woocommerce' ),
						'default' => 'yes'
					),
					'title' => array(
						'title' => __( 'Title', 'woocommerce' ),
						'type' => 'text',
						'description' => __( 'This controls the title which the user sees during checkout.', 'woocommerce' ),
						'default' => __( 'Chèques vacances', 'woocommerce' ),
						'desc_tip' => true,
					),
					'description' => array(
						'title' => __( 'Customer Message', 'woocommerce' ),
						'type' => 'textarea',
						'default' => ''
					)
			);
			add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		}
	}
	
	/**
 	* Add the Gateway to WooCommerce
 	**/
	function woocommerce_add_dem_gateway($methods) {
		$methods[] = 'WC_Dem_Gateway';
		return $methods;
	}
	
	add_filter('woocommerce_payment_gateways', 'woocommerce_add_dem_gateway' );
}