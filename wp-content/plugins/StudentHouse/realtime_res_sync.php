<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
//die();
require_once(dirname(__FILE__) . '/../../../wp-load.php');
//include(plugin_dir_path(__FILE__) . 'apartmentsync.php');
require_once(plugin_dir_path(__FILE__) . 'residencesync.php');
   // wc_apartment_sync_create_products();

 // Check if function exists before calling it
if (function_exists('wc_residence_sync_create_products')) {
    // Call the sync function
    wc_residence_sync_create_products();

    // Provide feedback if sync completes
    echo '<div class="updated"><p>residence Sync Completed.</p></div>';
} else {
    // Error handling if the function does not exist
    echo '<div class="error"><p>Error: wc_apartment_sync_get_client function does not exist.</p></div>';
}


