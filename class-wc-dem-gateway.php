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
			$this->has_fields = false;
			$this->method_title = 'Saisie des paiements : réglages';
			$this->method_description = 'Activer les modes de paiement acceptés.';

			$this->init_form_fields();
			$this->init_settings();

			add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		}

		public function init_form_fields()
		{
			$this->form_fields = array(				
				'ESP' => array(
						'title' => __( 'Enable/Disable', 'woocommerce' ),
						'type' => 'checkbox',
						'label' => 'Saisie de paiement en ESPECES',
						'default' => 'yes'
				),
				'CH' => array(
						'title' => __( 'Enable/Disable', 'woocommerce' ),
						'type' => 'checkbox',
						'label' => 'Saisie de paiement par CHEQUE',
						'default' => 'yes'
				),
				'CB' => array(
						'title' => __( 'Enable/Disable', 'woocommerce' ),
						'type' => 'checkbox',
						'label' => 'Saisie de paiement par CB',
						'default' => 'yes'
				)
			);
		}

		public function process_admin_options() {
    		parent::process_admin_options();
		}
	}

