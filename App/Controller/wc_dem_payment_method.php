<?php 


namespace App\Controller;
use WC_Dem_Gateway;
use App\Controller\WC_Dem_Custom_Menu;

$dem_gateway = new WC_Dem_Gateway;
$dem_custom_menu = new WC_Dem_Custom_Menu;

class WC_Dem_Payment_Method {
    // méthode de paiement = saisie manuelle dans l'interface admin
}