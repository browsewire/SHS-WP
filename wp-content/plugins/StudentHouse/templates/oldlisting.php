function shs_listing_data($atts) {
    // Extract the attributes passed in the shortcode
    $atts = shortcode_atts(
        array(
            'type' => $atts['type'], // The category slug or name
            'posts_per_page' => 10, // Number of products per page
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1, // Current page
        ),
        $atts,
        'shs_listing' // The shortcode name
    );

    if (empty($atts['type'])) {
        return '<p>Please specify a category.</p>';
    }

    // Get products from the specified category
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['posts_per_page'],
        'paged' => $atts['paged'],
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug', // You can change this to 'name' if you're using category names
                'terms' => $atts['type'],
            ),
        ),
    );

    // Apply filters if any
    if (isset($_GET['filter'])) {
        $filter = $_GET['filter'];
        // Example: Filter by price
        if (isset($filter['price'])) {
            $args['meta_query'] = array(
                array(
                    'key' => '_price',
                    'value' => $filter['price'],
                    'compare' => 'BETWEEN',
                    'type' => 'DECIMAL',
                ),
            );
        }
        // Add more filter conditions as needed
    }

    $products = new WP_Query($args);

    ob_start(); // Start output buffering

    // Display products in a responsive grid
    if ($products->have_posts()) {
        echo '<h3>Products in category: ' . esc_html($atts['type']) . '</h3>';
        echo '<div class="product-grid">'; // Start grid container

        while ($products->have_posts()) {
            $products->the_post();
            global $product;
            // Get the product ID
            $product_id = $product->get_id();

            // Retrieve custom meta data (replace '_custom_meta_key' with your actual meta key)
            $custom_meta = get_post_meta($product_id, 'apartment_type', true);

            // Example: Fetching multiple meta values
            $meta_value_1 = get_post_meta($product_id, 'neighborhood', true);
            $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);

            ?>
            <div class="product-item">
                <a href="<?php the_permalink(); ?>" class="product-link">
                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="<?php the_title(); ?>" class="product-image">
                    <h4 class="product-title"><?php the_title(); ?></h4>
                    <p class="product-price"><?php echo $product->get_price_html(); ?></p>
                    <p class="product-price"><?php echo $custom_meta; ?></p>
                    <p class="product-price"><?php echo $meta_value_1; ?></p>
                    <p class="product-price"><?php echo $meta_value_2; ?></p>
                </a>
            </div>
            <?php
        }

        echo '</div>'; // End grid container

        // Pagination
        echo paginate_links(array(
            'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
            'format' => '?paged=%#%',
            'current' => max(1, get_query_var('paged')),
            'total' => $products->max_num_pages,
            'prev_text' => __('Previous'),
            'next_text' => __('Next'),
        ));
    } else {
        echo '<p>No products found in this category.</p>';
    }

    wp_reset_postdata(); // Reset the post data

    return ob_get_clean(); // End output buffering and return the content
}