<?php
/**
 * Settings for the custom gateway.
 */


/**
 	 * Gateway class; instance créée dans woocommerce/includes/class-wc-payment-gateways.php l.101 :
 	 */
	class WC_Dem_Gateway extends WC_Payment_Gateway {

		// cf. woocommerce/includes/class-wc-payment-gateways.php l.101 : pas d'arg dans construct
		public function __construct() {
			$this->id = 'dem_gateway';
			$this->icon = 'dashicons-admin-site';
			$this->has_fields = true;
			$this->method_title = 'Saisie des paiements';
			$this->method_description = 'Saisir les paiements versés par les élèves/stagiaires.';

			$this->init_form_fields();
			$this->init_settings();

			$this->form_fields = array(

				'user' => array(
					'title' => 'Compte utilisateur',
					'type' => 'select'
				),
				'sum' => array(
					'title' => 'Montant versé',
					'type' => 'text'
				),
				'method' => array(
					'title' => 'Méthode de paiement',
					'type' => 'select',
					'default' => ''
				),
				'status' => array(
					'title' => 'Statut de la commande',
					'type' => 'select',
					'default' => 'En attente'
				),
				'stillDue' => array(
					'title' => 'Reste à payer',
					'type' => 'text'
				),
				
				'enabled' => array(
						'title' => __( 'Enable/Disable', 'woocommerce' ),
						'type' => 'checkbox',
						'label' => 'Activer la saisie de paiement manuelle',
						'default' => 'yes'
					)
				// 'title' => array(
					// 	'title' => __( 'Title', 'woocommerce' ),
					// 	'type' => 'text',
					// 	'description' => __( 'This controls the title which the user sees during checkout.', 'woocommerce' ),
					// 	'default' => __( 'Chèques vacances', 'woocommerce' ),
					// 	'desc_tip' => true,
					// ),
				// 'description' => array(
					// 	'title' => __( 'Customer Message', 'woocommerce' ),
					// 	'type' => 'textarea',
					// 	'default' => ''
					// )
			);

			// add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		}

		// public function dem_save_payment(){
		// 	global $wpdb;
    
    	// 	$wpdb->insert(
		// 		$wpdb->prefix . 'wc_order_stats',
		// 		[
		// 			'order_id' => //,
		// 			'amount' => //,
		// 			'date_paid' => //
		// 		],
		// 	);
		// }
	}

