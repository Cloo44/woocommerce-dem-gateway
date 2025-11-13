<?php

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