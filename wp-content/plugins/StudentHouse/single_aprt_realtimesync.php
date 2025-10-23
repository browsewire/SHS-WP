<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
//die();
require_once(dirname(__FILE__) . '/../../../wp-load.php');
//include(plugin_dir_path(__FILE__) . 'apartmentsync.php');
require_once(plugin_dir_path(__FILE__) . 'singleapartmentsync.php');
   // wc_apartment_sync_create_products();
$id = $_GET['id'];
 // Check if function exists before calling it
if (function_exists('wc_single_apartment_sync_create_products')) {
    // Call the sync function
    wc_single_apartment_sync_create_products($id);

    // Provide feedback if sync completes
    echo '<div class="updated"><p>Apartment Sync Completed.</p></div>';
} else {
    // Error handling if the function does not exist
    echo '<div class="error"><p>Error: wc_apartment_sync_get_client function does not exist.</p></div>';
}


