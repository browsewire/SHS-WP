<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
 require_once dirname(__DIR__, 4) . '/wp-load.php'; 
 plugin_dir_path(__FILE__) . '../vendor/autoload.php';
include(plugin_dir_path(__FILE__) . '../vendor/autoload.php'); // Corrected path
use Automattic\WooCommerce\Client;
/*echo "tet";
echo dirname(__DIR__, 4) . '/wp-load.php';*/
 // Adjust based on your plugin directory structure
//die();
// Check if this is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    //$user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    //$woocommerce = wc_residence_sync_get_client();

    // Call the function to create the category
    //create_residence_category_if_not_exists();

    // Fetch data from the provided API
   // $apiUrl = $existing_record->base_url . '/api/bookingStatus';
   // $modified_string = "138";
   // print_r($existing_record);
    // Get the raw POST data
   
    $post_data = file_get_contents('php://input');
    
    // Decode the JSON data
    $order_data = json_decode($post_data, true);

    if ($order_data && isset($order_data['id'])) {
        // Get the order ID from the webhook data
        $order_id = $order_data['id'];
        
        // Load WooCommerce functions
        

        // Get the order object
        $order = wc_get_order($order_id);
         $status = $order->get_status();
          // Prepare order details to send to the external API
    
    $apiUrl = $existing_record->base_url . '/api/bookingswoo/' . $order_id;

   

        $postData1 = [
        'status'    => $status // Replace with dynamic data if needed
    ];

    // Set up the headers, including Authorization and Content-Type
    $args = [
        'headers' => [
            'Authorization' => 'Bearer ' . $existing_record->api_key, // Auth key from your settings
            'Content-Type'  => 'application/json' // Set the content type to JSON
        ],
        'body'    => json_encode($postData1), // Convert the data to JSON
        'method'  => 'POST' // Make sure it's a POST request
    ];

    // Send the POST request to the API
    $response = wp_remote_post($apiUrl, $args);

    //Update availiblty after approve

    

    } else {
        error_log('Invalid data received in webhook.');
    }

} else {
    error_log('Invalid request method received. Only POST requests are accepted.');
}

