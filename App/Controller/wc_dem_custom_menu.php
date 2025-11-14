<?php

/**
 * @copyright for remove_payments_from_wp_sidebar_menu() : Rodolfo Melogli, Business Bloomer
 * @author : Chloé Leroy
 * @compatible    WooCommerce 10
 * @tutorial      https://businessbloomer.com/woocommerce-customization
 * @community     https://businessbloomer.com/club/
 */

namespace App\Controller;

class WC_Dem_Custom_Menu {

    public function __construct() {
        $this->dem_admin_menu();
    }

    public function dem_admin_menu() {
        add_action('admin_menu', [$this, 'dem_create_tab']);
        // add_action('admin_menu', [$this, 'dem_remove_payments_from_wp_sidebar_menu'], 9999);
    }

    // Delete default "Payments" tab
    public function dem_remove_payments_from_wp_sidebar_menu() {   
        remove_menu_page( 'admin.php?page=wc-settings&tab=checkout' );
        remove_menu_page( 'admin.php?page=wc-admin&path=/wc-pay-welcome-page' ); 
        remove_menu_page( 'admin.php?page=wc-admin&task=payments' ); 
        remove_menu_page( 'admin.php?page=wc-admin&task=woocommerce-payments' );
        remove_menu_page( 'admin.php?page=wc-settings&tab=checkout&from=PAYMENTS_MENU_ITEM' ); 
    }

    // Add custom "Payments" tab in a submenu
    public function dem_create_tab() {
        add_submenu_page('woocommerce','Saisir paiements', 'Saisir Paiements', 'manage_options', 'set_payments', [$this,'dem_go_to_set_payments']);
    }

    public function dem_go_to_set_payments() {
        include_once __DIR__ . '/../View/dem_set_payments.php';
    }

}

