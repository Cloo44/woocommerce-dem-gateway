# WOOCOMMERCE DEM GATEWAY

This code is intended to be used as a Woocommerce plugin to allow staff to manually enter payments into the administrator dashboard, because clients cannot validate payments themselves.

The custom "Payments/Paiements" tab in the sidebar replaces the default one.

### Structure of the plugin

```
woocommerce-dem-gateway/  
|-- woocommerce-dem-gateway.php  
|-- class-wc-dem-gateway.php  
|-- README.md  
|-- App
|---|-- Controller/  
|   |      |-- wc_dem_custom_menu.php  
|   |      |-- wc_dem_payment_method.php  
|   |-- View/  
|          |-- dem_set_payments.php 
|-- assets/  
    |-- img/  
    |-- js/  
    |-- style/  
```
