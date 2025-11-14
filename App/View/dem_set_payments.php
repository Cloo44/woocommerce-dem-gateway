<?php

use App\Controller\WC_Dem_Enter_Payment;
$dem_paymment_method = new WC_Dem_Enter_Payment;

use WC_Dem_Gateway;
$dem_gateway = new WC_Dem_Gateway;

echo $dem_gateway->get_field_key('ESP');
echo $dem_gateway->get_option('ESP');
// echo $dem_gateway->get_field_value('woocommerce_dem_gateway_settings','');
echo '<pre>';
var_dump($dem_gateway->get_form_fields());
echo '</pre>';
// echo $dem_gateway->get_option_key('CB');

echo '<pre>';
var_dump(explode('_',$dem_gateway->get_field_key('CB')))  ;
echo '</pre>';

for ($i=0; $i<count(explode('_',$dem_gateway->get_field_key('CB'))); $i++) {
    echo explode('_',$dem_gateway->get_field_key('CB'))[$i] . '<br>';
}

?>

<h1>Saisie des Paiements</h1>

<form action="" method="post" style="display: grid; grid-template-columns: 150px 200px; grid-template-rows: 1fr 1fr 1fr 1fr 1fr 1fr; grid-gap: 20px">
  
        <label for="amount" style="grid-column: 1; grid-row: 1;">Montant payé</label>
        <input type="text" name="amount" id="amount" style="grid-column: 2; grid-row: 1;">        
    
   
        <label for="type",style="grid-column: 1; grid-row: 2;">Mode de paiement</label>
        <select name="type" id="type" style="grid-column: 2; grid-row: 2;">
            <option value="0">options définies les settings</option>
        </select>
    
    <!-- indiqué dans Commandes -->
        <label for="status" style="grid-column: 1; grid-row: 3;">Statut de l'insctiption</label>
        <select name="status" id="status" style="grid-column: 2; grid-row: 3;">
         
            <option value="0">voir statut commande</option>
        </select>
    
  
        <label for="user" style="grid-column: 1; grid-row: 4;">Utilisateur</label>
        <select name="user" id="user" style="grid-column: 2; grid-row: 4;">
            <option value="0">nom user</option>
        </select>    
 
        <label for="order" style="grid-column: 1; grid-row: 5;">Commande</label>
        <select name="order" id="order" style="grid-column: 2; grid-row: 5;">
            <option value="0">commande x</option>
        </select>
   
        <label for="stillDue" style="grid-column: 1; grid-row: 6;">Reste à payer</label>
        <input type="text" name="stillDue" id="stillDue" style="grid-column: 2; grid-row: 6;">  

    <div style="grid-column: 2;">
        <?php submit_button('VALIDER', 'primary', 'submit') ?>
    </div>
    
</form>

