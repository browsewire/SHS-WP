<?php
/*
* Plugin Name: Student House Plugin
* Plugin URI: https://www.ocode.co/
* Description: The platform must offer an intuitive user experience, with simple navigation and clear functionalities that allow users to search, book and manage their accommodations and services efficiently.
* Version: 1.0
* Author: OcodeTech
* Author URI: https://www.ocode.co/
* License: GPL2
* License URI: https://www.gnu.org/licenses/gpl-2.0.html
* Text Domain: student-house-plugin
* Domain Path: /languages
*/
// Include the admin pages file
include(plugin_dir_path(__FILE__) . 'shs-setting.php');
include(plugin_dir_path(__FILE__) . 'shs-db.php');
include(plugin_dir_path(__FILE__) . 'shs-apartments.php');
include(plugin_dir_path(__FILE__) . 'shs-residence.php');
include(plugin_dir_path(__FILE__) . 'templates/shs_listing_temp.php');
include(plugin_dir_path(__FILE__) . 'templates/sh_slider_temp.php');
include(plugin_dir_path(__FILE__) . 'templates/shs_search.php');
register_activation_hook(__FILE__, 'shs_create_db_table');
register_activation_hook( __FILE__, 'shs_custom_page' );
//add_filter( 'template_include', 'load_plugin_template' );
add_filter('template_include', 'shs_load_custom_listing_template');

function plugin_styles() {
    wp_enqueue_style('css-styles', plugin_dir_url(__FILE__) . 'templates/css/shs_style.css');
}
add_action('wp_enqueue_scripts', 'plugin_styles');

function load_font_awesome() {
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css' );
}
add_action( 'wp_enqueue_scripts', 'load_font_awesome' );

// Register main menu and sub-menu
function shs_register_main_menu() {
    // Add the main menu page
    add_menu_page(
        'Student House', // Page title
        'Student House', // Menu title
        'manage_options', // Capability
        'student-house-setting', // Menu slug
        'shs_render_listing_page' // Callback function
    );

    // Add a sub-menu page under "Appartments"
    add_submenu_page(
        'student-house-setting', // Parent menu slug
        'Apartment Listing', // Page title
        'Appartments', // Menu title
        'manage_options', // Capability
        'apartment-listing', // Menu slug
        'shs_render_apartment_listing_page' // Callback function
    );

    // Add another sub-menu page under "Appartments"
    add_submenu_page(
        'student-house-setting', // Parent menu slug
        'Residence', // Page title
        'Residence', // Menu title
        'manage_options', // Capability
        'residence', // Menu slug
        'shs_render_residence_listing_page' // Callback function
    );
}
add_action('admin_menu', 'shs_register_main_menu');

function shs_add_listing_rewrite_rule() {
    add_rewrite_rule(
        '^listing/([^/]*)/?$', // URL structure for listing
        'index.php?listing_slug=$matches[1]', // Custom query var for listing slug
        'top'
    );
}
add_action('init', 'shs_add_listing_rewrite_rule');

function shs_add_query_vars($vars) {
    $vars[] = 'listing_slug'; // Register listing_slug as a query variable
    return $vars;
}
add_filter('query_vars', 'shs_add_query_vars');


/* woocomerce hooks*/
/*add_filter( 'woocommerce_add_to_cart_redirect', 'bbloomer_redirect_checkout_add_cart' );
function bbloomer_redirect_checkout_add_cart() {
    return wc_get_checkout_url();
}*/
add_filter('gettext', 'custom_update_cart_and_checkout_button_text', 20, 3);
function custom_update_cart_and_checkout_button_text($translated_text, $text, $domain) {
    if ($domain === 'woocommerce') {
        // Change "Update Cart" button text
        if ($text === 'Update cart') {
            $translated_text = 'Update Booking';
        }
        // Change "Proceed to Checkout" button text
        if ($text === 'Proceed to checkout') {
            $translated_text = 'Proceed to booking';
        }
    }
    return $translated_text;
}
// Validate custom field data
// Add custom field data to the cart item
add_filter( 'woocommerce_add_cart_item_data', 'add_custom_field_to_cart_item_data', 10, 2 );
function add_custom_field_to_cart_item_data( $cart_item_data, $product_id ) {
    if( isset( $_POST['booking_slot'] ) && ! empty( $_POST['booking_slot'] ) ) {
        // Add the custom field value to the cart item data
        $cart_item_data['booking_slot'] = sanitize_text_field( $_POST['booking_slot'] );
    }
    return $cart_item_data;
}

// Display custom field data in the cart
add_filter( 'woocommerce_get_item_data', 'display_custom_field_in_cart', 10, 2 );
function display_custom_field_in_cart( $item_data, $cart_item ) {
    if ( isset( $cart_item['booking_slot'] ) ) {
        $item_data[] = array(
            'name' => __( 'Booking Slot', 'your-text-domain' ),
            'value' => sanitize_text_field( $cart_item['booking_slot'] )
        );
    }
    return $item_data;
}

// Save custom field data to order meta when an order is placed
add_action( 'woocommerce_add_order_item_meta', 'save_custom_field_to_order_meta', 10, 2 );
function save_custom_field_to_order_meta( $item_id, $cart_item ) {
    if ( isset( $cart_item['booking_slot'] ) ) {
        wc_add_order_item_meta( $item_id, 'Booking_slot', $cart_item['booking_slot'] );
    }
}

// Function to render the Rooms page
function shs_render_rooms_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Rooms', 'student-house-plugin'); ?></h1>
        <p><?php esc_html_e('Content for the Rooms sub-menu page.', 'student-house-plugin'); ?></p>
    </div>
    <?php
}

// Register plugin settings
function myplugin_register_settings() {
    add_option('myplugin_option_name', 'This is my option value.');
    register_setting('myplugin_options_group', 'myplugin_option_name', 'myplugin_callback');
}
add_action('admin_init', 'myplugin_register_settings');
//custom
// Function to locate the plugin template files
function your_plugin_woocommerce_locate_template( $template, $template_name, $template_path ) {
    global $woocommerce;

    // Set default template path if not provided
    if ( ! $template_path ) {
        $template_path = $woocommerce->template_url;
    }

    // Look within your plugin's templates directory first
    $plugin_path = plugin_dir_path( __FILE__ ) . 'templates/' . $template_name;

    // Check if the template exists in the plugin
    if ( file_exists( $plugin_path ) ) {
        $template = $plugin_path;
    }

    return $template;
}
add_filter( 'woocommerce_locate_template', 'your_plugin_woocommerce_locate_template', 10, 3 );
add_shortcode('shs_listing', 'shs_listing_data');
add_shortcode('shs_slider', 'shs_slider_data');

// Automatically complete order after successful payment
add_action('woocommerce_payment_complete', 'auto_complete_order_after_payment');

function auto_complete_order_after_payment($order_id) {
    if (!$order_id) {
        return;
    }

    // Get the order object
    $order = wc_get_order($order_id);

    // Check if the current status is not "completed" and change the status
    if ($order->get_status() !== 'completed') {
        $order->update_status('completed', __('Order automatically marked complete after payment.', 'woocommerce'));
    }
}
// Add cancel button to "My Account" > Orders page
add_filter('woocommerce_my_account_my_orders_actions', 'shs_add_cancel_button_to_my_orders', 10, 2);
function shs_add_cancel_button_to_my_orders($actions, $order) {
    // Add cancel button only for orders in 'pending' or 'processing' statuses
    if ($order->has_status(array('on-hold','pending', 'processing'))) {
        $actions['cancel'] = array(
            'url'  => wp_nonce_url( add_query_arg( 'cancel_order', $order->get_id() ), 'woocommerce-cancel_order' ),
            'name' => __('Cancel Order', 'woocommerce'),
        );
    }

    return $actions;
}

// Handle the order cancellation
add_action('template_redirect', 'shs_handle_order_cancellation');
function shs_handle_order_cancellation() {
    // Check if the 'cancel_order' parameter is present in the URL
    if (isset($_GET['cancel_order']) && isset($_GET['_wpnonce'])) {
        $order_id = absint($_GET['cancel_order']);
        $order = wc_get_order($order_id);

        // Verify nonce for security
        if (wp_verify_nonce($_GET['_wpnonce'], 'woocommerce-cancel_order')) {
            // Check if the order belongs to the current user and can be canceled
            if ($order && $order->get_user_id() === get_current_user_id() && $order->has_status(array('pending', 'processing'))) {
                // Cancel the order
                $order->update_status('cancelled', __('Order cancelled by customer', 'woocommerce'));

                // Add a notice to let the customer know the order was cancelled
                wc_add_notice(__('Your order has been cancelled.', 'woocommerce'));

                // Redirect to the My Account > Orders page
                wp_redirect(wc_get_account_endpoint_url('orders'));
                exit;
            }
        }
    }
}
add_filter('woocommerce_order_button_text', 'custom_checkout_place_order_text');

function custom_checkout_place_order_text($button_text) {
    return 'Send Request'; // Replace with your desired text
}
add_filter('woocommerce_thankyou_order_received_text', 'custom_thank_you_message', 10, 2);

function custom_thank_you_message($thank_you_text, $order) {
    return 'Thank you. Your request has been sent.';
}
function shs_replace_product_text($translated_text, $text, $domain) {
    if ($domain === 'woocommerce') {
        switch (strtolower($text)) {
            case 'product':
                $translated_text = 'Property'; // Singular
                break;
            case 'products':
                $translated_text = 'Properties'; // Plural
                break;
        }
    }
    return $translated_text;
}
add_filter('gettext', 'shs_replace_product_text', 10, 3);
add_filter('ngettext', 'shs_replace_product_text', 10, 3);
add_filter('woocommerce_add_to_cart_validation', 'restrict_multiple_cart_entries', 10, 3);
function restrict_multiple_cart_entries($passed, $product_id, $quantity) {
    // Loop through the cart to check if the product is already there
    foreach (WC()->cart->get_cart() as $cart_item) {
        if ($cart_item['product_id'] === $product_id) {
            // Prevent adding to cart and show a notice
            wc_add_notice(__('This booking is already in your booking detail. You cannot add it twice or remove first'), 'error');
            return false; // Stop the product from being added again
        }
    }
    return $passed; // Allow adding to cart if the product is not already there
}
add_action('template_redirect', function() {
    // Get the current requested URL path
    $current_url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    // Check if the URL starts with "shswp/product/"
    if (preg_match('#^product/(.*)#', $current_url, $matches)) {
        // Build the new URL with "shswp/listing/"
        $new_url = home_url('/listing/' . $matches[1]);

        // Perform a 301 redirect to the new URL
        wp_safe_redirect($new_url, 301);
        exit;
    }
});
/*add_action('woocommerce_before_calculate_totals', 'charge_deposit_at_checkout');
function charge_deposit_at_checkout($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    foreach ($cart->get_cart() as $cart_item) {
        $product_id = $cart_item['product_id'];
        
        // Retrieve the deposit amount from the product meta
        $deposit = get_post_meta($product_id, 'deposit', true); // replace '_deposit_amount' with the actual meta key

        // If a deposit amount exists, set it as the cart item price
        if (!empty($deposit)) {
            $cart_item['data']->set_price((float) $deposit);
        }
    }
}*/
add_action('woocommerce_before_calculate_totals', 'charge_deposit_at_checkout');
function charge_deposit_at_checkout($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    foreach ($cart->get_cart() as $cart_item) {
        $product_id = $cart_item['product_id'];
        $variation_id = $cart_item['variation_id'];

        // Check if the product is a variable product and has a variation
        if ($variation_id) {
            // Retrieve the deposit amount from the variation meta
            $deposit = get_post_meta($variation_id, 'deposit', true); // replace 'deposit' with the actual meta key
        } else {
            // Retrieve the deposit amount from the product meta
            $deposit = get_post_meta($product_id, 'deposit', true); // replace 'deposit' with the actual meta key
        }

        // If a deposit amount exists, set it as the cart item price
        if (!empty($deposit)) {
            $cart_item['data']->set_price((float) $deposit);
        }
    }
}
?>