 <?php
include(plugin_dir_path(__FILE__) . 'function.php');
// Add this function in your theme's functions.php file or in a custom plugin
function shs_product_search_shortcode($atts) {
    ob_start(); // Start output buffering

    $desired_categories = array('apartment', 'residence');

    // Fetch the product categories based on the slugs
    $product_categories = get_terms(array(
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'slug' => $desired_categories // Filter by slugs
    ));

    // Assume get_slot_detail() fetches available slots
    $slots = get_slot_detail();
    $responseBody = wp_remote_retrieve_body($slots);
    $slots_data = json_decode($responseBody, true);

    ?>
    <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
        <!-- Search by Product Title -->
        <label for="product_title">Product Name:</label>
        <input type="text" name="product_title" id="product_title" placeholder="Enter product name" value="<?php echo esc_attr(get_query_var('product_title')); ?>" />

        <!-- Category Selection -->
        <label for="product_cat">Select Category:</label>
        <select name="product_cat" id="product_cat">
            <option value="">All Types</option>
            <?php foreach ($product_categories as $category) : ?>
                <option value="<?php echo esc_attr($category->slug); ?>" <?php selected(get_query_var('product_cat'), $category->slug); ?>>
                    <?php echo esc_html($category->name); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Slot Selection -->
        <label for="slot">Select Slot:</label>
        <select name="slot" id="slot">
            <option value="">All Slots</option>
            <?php foreach ($slots_data['data'] as $slot) : ?>
                <option value="<?php echo esc_attr($slot['id']); ?>" <?php selected(get_query_var('slot'), $slot['id']); ?>>
                    <?php echo esc_html($slot['slot']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- Submit Button -->
        <button type="submit">Search</button>
    </form>
    <?php

    return ob_get_clean(); // Return the output buffer content and clean the buffer
}
add_shortcode('shs_product_search', 'shs_product_search_shortcode');


function shs_filter_products_by_category_and_slot($query) {
    // Check if it's the main query and not admin
    if (!is_admin() && $query->is_main_query()) {

        // Search by product title
        if (!empty($_GET['product_title'])) {
            $product_title = sanitize_text_field($_GET['product_title']);
            $query->set('s', $product_title); // This adds the product title search
        }

        // Filter by product category
        if (!empty($_GET['product_cat'])) {
            $product_cat = sanitize_text_field($_GET['product_cat']);
            $query->set('tax_query', array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $product_cat,
                ),
            ));
        }

        // Filter by slot
        if (!empty($_GET['slot'])) {
            $slot = sanitize_text_field($_GET['slot']);
            $meta_query = $query->get('meta_query') ? $query->get('meta_query') : array();

            $meta_query[] = array(
                'key'     => 'slots_taken',
                'value'   => $slot,
                'compare' => '='
            );

            $query->set('meta_query', $meta_query);
        }
    }
}
add_action('pre_get_posts', 'shs_filter_products_by_category_and_slot');







?>