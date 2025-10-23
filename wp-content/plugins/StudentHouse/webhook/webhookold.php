<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
 require_once dirname(__DIR__, 4) . '/wp-load.php'; 
 include(plugin_dir_path(__FILE__) . '../vendor/autoload.php');
 //echo dirname(__DIR__, 1) . '/vendor/autoload.php'; 
//echo include(plugin_dir_path(__FILE__) . '../vendor/autoload.php');
//include(dirname(__DIR__, 1) . '/vendor/autoload.php'); // Corrected path
//include(dirname(__DIR__) . '/../vendor/autoload.php'); // Adjusted to go one level up to wp-content and then to vendor
use Automattic\WooCommerce\Client;
echo "tesdsdst";
if (!defined('ABSPATH')) {
    die('WordPress is not properly loaded.');
}
if (!function_exists('wc')) {
    die('WooCommerce is not initialized.');
}
/*echo "tet";
echo dirname(__DIR__, 4) . '/wp-load.php';*/
 // Adjust based on your plugin directory structure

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
    $apiUrl = $existing_record->base_url . '/api/bookings';
   // $modified_string = "138";
    print_r($existing_record);
    // Get the raw POST data
   
    $post_data = file_get_contents('php://input');
    // Decode the JSON data
    $order_data = json_decode($post_data, true);
    $order_data['id'] = '29248';

    if ($order_data['id']) {
        // Get the order ID from the webhook data
       echo $order_id = '29248';
        
        // Load WooCommerce functions
        

        // Get the order object
        $order = wc_get_order($order_id);
          // Prepare order details to send to the external API
    $postData = [
        'order_id' => $order->get_id(),
        'billing' => [
            'first_name' => $order->get_billing_first_name(),
            'last_name'  => $order->get_billing_last_name(),
            'email'      => $order->get_billing_email(),
            'phone'      => $order->get_billing_phone(),
        ],
        'shipping' => [
            'address_1'  => $order->get_shipping_address_1(),
            'city'       => $order->get_shipping_city(),
            'state'      => $order->get_shipping_state(),
            'postcode'   => $order->get_shipping_postcode(),
        ],
        'items' => [], // This will store the order items later
    ];

    // Get order items
    foreach ($order->get_items() as $item_id => $item) {
        $product = $item->get_product();
        $booking_slot = $item->get_meta('Booking_slot', true); 
        $app_product_id = $product->get_sku();
        
        $modified_string = preg_replace("/^(apartment-|residence-)/i", "", $app_product_id);


        $postData['items'][] = [
            'product_id' => $product->get_id(),
            'product_name' => $product->get_name(),
            'sku'          => $product->get_sku(),
            'quantity' => $item->get_quantity(),
            'subtotal' => $item->get_subtotal(),
            'total' => $item->get_total(),
            'Booking_slot' => $booking_slot,
            'app_product_id' => $modified_string,
        ];
           // update_app_status($modified_string, $existing_record);
        //update_app_status($existing_record, $modified_string);
        $wp_id = $product->get_id();
       // update_wp_status($existing_record, $wp_id);


    }

        $postData1 = [
        'detail'    => $postData // Replace with dynamic data if needed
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
    if (is_wp_error($response)) {
    echo 'Error: ' . $response->get_error_message();
} else {
    $status_code = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);

    echo "Status Code: $status_code\n";
    echo "Response Body: $body";
}

    } else {
        error_log('Invalid data received in webhook.');
    }

} else {
    error_log('Invalid request method received. Only POST requests are accepted.');
}

// function for update status in app

function update_app_status($existing_record, $modified_string ){
    //print_r($existing_record);
   // die();

        $apiUrl = $existing_record->base_url . '/api/apartments/'.$modified_string;

        $postData = [
        'booking_status'    => "Unavailable" // Replace with dynamic data if needed
         ];
        $args = [
                'headers' => [
                    'Authorization' => 'Bearer ' . $existing_record->api_key, // Auth key from your settings
                    'Content-Type'  => 'application/json' // Set the content type to JSON
                ],
                'body'    => json_encode($postData), // Convert the data to JSON
                'method'  => 'POST' // Make sure it's a POST request
            ];

            // Send the POST request to the API
            return $response = wp_remote_post($apiUrl, $args);


}

function update_wp_status($existing_record, $wp_id ){
            $woocommerce = new Client(
                $existing_record->store_url, // Your WooCommerce store URL
                $existing_record->consumer_key, // Consumer Key
                $existing_record->consumer_secret, // Consumer Secret
                [
                    'version' => 'wc/v3',
                ]
            );
         $productData = [
                        
                        'meta_data' => [
                            
                            [
                                'key' => 'booking_status',
                                'value' => "Unavailable"
                            ]
                        ]
                    ];

            $product = $woocommerce->put('products/' . $wp_id, $productData);
}