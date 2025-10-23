<?php
include(plugin_dir_path(__FILE__) . '../vendor/autoload.php'); // Corrected path
use Automattic\WooCommerce\Client;
/*
function wc_get_client() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name WHERE user_id = $user_id");

    return new Client(
        $existing_record->store_url, // Your WooCommerce store URL
        $existing_record->consumer_key, // Consumer Key
        $existing_record->consumer_secret, // Consumer Secret
        [
            'version' => 'wc/v3',
        ]
    );
}*/

function get_slot_detail() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    //$user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

   // $woocommerce = wc_get_client();

    // Call the function to create the category
    

    // Fetch data from the provided API
    $apiUrl = $existing_record->base_url . '/api/slots';

    // Set up the headers, including the Authorization Bearer token
    $args = [
        'headers' => [
            'Authorization' => 'Bearer ' . $existing_record->api_key
        ]
    ];

    // Make the request with the token
    $response = wp_remote_get($apiUrl, $args);
    return $response;

}
function enqueue_wc_variation_script() {
    if (class_exists('WooCommerce')) {
        // WooCommerce frontend scripts
        wp_enqueue_script('wc-add-to-cart-variation');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_wc_variation_script');

function display_product_variations_on_custom_page($product_id, $slotDetails) {
    // Ensure WooCommerce is active
    if (!class_exists('WooCommerce')) {
        return;
    }

    // Get the product object
    $product = wc_get_product($product_id);

    if ($product && $product->is_type('variable')) {
        // Get available variations
        $available_variations = $product->get_available_variations();
        $attributes = $product->get_variation_attributes();
        $selected_attributes = $product->get_default_attributes();

        // Begin the form for variations
        ?>
        <form action="<?php echo esc_url( wc_get_cart_url() ); ?>" class="variations_form cart" method="post" enctype="multipart/form-data"
            data-product_id="<?php echo esc_attr($product->get_id()); ?>"
            data-product_variations="<?php echo htmlspecialchars(wp_json_encode($available_variations)); // Pass variations data for JS ?>">

            <div class="single_variation_wrap">
                <div class="woocommerce-variation single_variation"></div>
                <div class="woocommerce-variation-add-to-cart variations_button">
                    <!-- <button type="submit" class="single_add_to_cart_button button alt"><?php //echo esc_html($product->single_add_to_cart_text()); ?></button> -->
                    <input type="hidden" name="add-to-cart" value="<?php echo absint($product->get_id()); ?>" />
                    <input type="hidden" name="product_id" value="<?php echo absint($product->get_id()); ?>" />
                    <input type="hidden" name="variation_id" class="variation_id" value="0" />
                </div>
            </div>
            
            <table class="variations" cellspacing="0">
                <tbody>
                    <?php foreach ($attributes as $attribute_name => $options) : ?>
                        <tr>
                           
                            <td class="value">
                                <label for="<?php echo esc_attr($attribute_name); ?>"><?php echo wc_attribute_label($attribute_name); ?></label>
                                <?php
                                // WooCommerce dropdown for variations
                                wc_dropdown_variation_attribute_options([
                                    'options' => $options,
                                    'attribute' => $attribute_name,
                                    'product' => $product,
                                    'selected' => isset($selected_attributes[$attribute_name]) ? $selected_attributes[$attribute_name] : '',
                                ]);
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div id="variation-details"></div>
            <div id="loader" style="display: none;">
  <img src="https://studenthouses.es/wp-content/uploads/loader.gif" alt="Loading..." style="width:10%">
   <span style="display: inline-block; vertical-align: middle; margin-left: 10px;">Please wait...</span>
</div>

            <div class="grid gap-30px mb-10">
                      <!-- Custom Field -->
                      <div class="relative">
                          <!-- <label for="custom-field"><?php// _e( "Custom Field", "your-text-domain" ); ?></label>
                          <input type="text" name="custom_field" id="custom-field" required> -->
                          <label for="custom-field"><?php _e( "Select a Date Range", "your-text-domain" ); ?></label>
                         
                       <select name="booking_slot" id="booking-slot" class="text-paragraph-color px-5 py-15px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color" required>
                        <option value="">Select Slot </option>
                        <?php if (!empty($slotDetails)): ?>
                            <?php foreach ($slotDetails as $slot): ?>
                                <option value="<?php echo esc_attr($slot['id']); ?>">
                                    <?php echo esc_html($slot['slot']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>No slots available</option>
                        <?php endif; ?>
                    </select>

                      </div>
                  </div>
                  
                  <!-- Hidden Field for Product ID -->
                 

                  <!-- Submit Button -->
                  <div>
                      <!-- <button type="submit" class="button"><?php //_e( 'Book Now', 'your-text-domain' ); ?></button> -->
                  </div>

            
                    <button type="submit" class="button"><?php _e( 'Book Now', 'your-text-domain' ); ?></button>
        </form>
        <?php
    } else {
        echo 'This product is not variable or does not exist.';
    }
}


?>