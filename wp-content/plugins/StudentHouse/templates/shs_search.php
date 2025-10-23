<?php
function shs_product_search_form_shortcode() {
    require_once(plugin_dir_path(__FILE__) . 'function.php');
    
    // Start output buffering
    ob_start();
    
    $slots = get_slot_detail();
    $responseBody = wp_remote_retrieve_body($slots);
    $slots_data = json_decode($responseBody, true);
    ?>
    
    <!-- Search form -->
    <form method="get" action="<?php echo esc_url(home_url('/search-results/')); ?>">
        <div class="shs-filter-form shs_main-search">
            <!-- Search by Product Title -->
           <!-- <div class="shs-filter-field">
                <label for="product_title">Search by Title:</label>
                <input type="text" name="product_title" id="product_title" placeholder="Enter product title">
            </div>-->
            <!-- Search by Category -->
            <div class="shs-filter-field">
                <label for="product_cat">Select Category:</label>
                <select name="product_cat" id="product_cat">
                    <option value="">All</option>
                    <?php 
                    $desired_categories = array('apartment', 'residence');
                    // Fetch the product categories based on the slugs
                    $product_categories = get_terms(array(
                        'taxonomy' => 'product_cat',
                        'hide_empty' => false,
                        'slug' => $desired_categories // Filter by slugs
                    ));
                    foreach ($product_categories as $category) : ?>
                        <option value="<?php echo esc_attr($category->slug); ?>">
                            <?php echo esc_html($category->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Search by Slot Taken (Product Meta) -->
            <div class="shs-filter-field">
                <label for="slot_taken">Slot Taken:</label>
                <select name="slot_taken" id="slot_taken">
                    <option value="">All Slots</option>
                    <?php foreach ($slots_data['data'] as $slot) : ?>
                        <option value="<?php echo esc_attr($slot['id']); ?>" <?php selected(get_query_var('slot'), $slot['id']); ?>>
                            <?php echo esc_html($slot['slot']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <!-- Submit Button -->
            <div class="shs-filter-field">
                <button type="submit">Search</button>
            </div>
        </div>
    </form>
    
    <?php
    return ob_get_clean(); // Return the buffered content
}
add_shortcode('shs_product_search', 'shs_product_search_form_shortcode');

/*// Handle search results page
function shs_product_search_results() {
    if (is_page('search-results')) {
        //ob_start(); // Start buffering output

        $title = isset($_GET['product_title']) ? sanitize_text_field($_GET['product_title']) : '';
        $category = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';
        $slot_taken = isset($_GET['slot_taken']) ? sanitize_text_field($_GET['slot_taken']) : '';

        // Setup query arguments
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 12,
            's' => $title,
            'tax_query' => array(),
            'meta_query' => array(),
        );

        // Add category filter if selected
        if (!empty($category)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $category,
            );
        }

        // Add meta filter for slot taken if selected
        if (!empty($slot_taken)) {
            $args['meta_query'][] = array(
                'key'     => 'slots_taken',
                'value'   => $slot_taken,
                'compare' => 'LIKE',
            );
        }

        // Execute the query
        $products = new WP_Query($args);

        // Check if products are found
        if ($products->have_posts()) {
          //  get_header();

            echo '<div id="primary" class="content-area">';
            echo '<main id="main" class="site-main">';
            echo '<div class="property-grid">';

            // Display products
            while ($products->have_posts()) {
                $products->the_post();
                global $product;
                $product_id = $product->get_id();
                $custom_meta = get_post_meta($product_id, 'apartment_type', true);
                $meta_value_1 = get_post_meta($product_id, 'neighborhood', true);
                $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);
                $booking_status = get_post_meta($product_id, 'booking_status', true);
                $address = get_post_meta($product_id, 'address', true);
                $bed_room = get_post_meta($product_id, 'bed_room', true);
                $size = get_post_meta($product_id, 'size', true);

                ?>
                <div class="property-card">
                    <a href="<?php echo site_url('/listing/'); ?><?php echo get_post_field('post_name', get_the_ID()); ?>" class="product-link">
                        <div class="property-image">
                            <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="Property Image" />
                        </div>
                        <div class="property-details">
                            <h4 class="property-price"><?php the_title(); ?></h4>
                            <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo $address['city']; ?></p>
                            <div class="property-meta">
                                <span><i class="fas fa-bed"></i> <?php echo $bed_room; ?></span>
                                <span><i class="fas fa-bath"></i> <?php echo $meta_value_2; ?></span>
                                <span><i class="fas fa-ruler-combined"></i> <?php echo $size; ?> m2</span>
                            </div>
                            <div class="property-actions">
                                <p><i class="fa fa-home"></i> <?php echo $custom_meta; ?></p>
                                <p><i class="fa fa-calendar"></i> <?php echo $booking_status; ?></p>
                            </div>
                            <div class="property-actions" style="float: right;">
                                <p class="customprice"><?php echo $product->get_price_html(); ?> /month</p>
                            </div>
                        </div>
                    </a>
                </div>
                <?php
            }

            echo '</div>'; // End grid container

            // Display pagination
            echo paginate_links(array(
                'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format' => '?paged=%#%',
                'current' => max(1, get_query_var('paged')),
                'total' => $products->max_num_pages,
                'prev_text' => __('Previous'),
                'next_text' => __('Next'),
            ));

            echo '</main>';
            echo '</div>';

        } else {
            echo '<p>No products found in this category.</p>';
        }

        wp_reset_postdata(); // Reset query data

        //return ob_get_clean(); // Return buffered content
    }
}
add_action('wp', 'shs_product_search_results');*/
// Handle search results page
/*function shs_product_search_results() {
    if (is_page('search-results')) {
        $title = isset($_GET['product_title']) ? sanitize_text_field($_GET['product_title']) : '';
        $category = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';
        $slot_taken = isset($_GET['slot_taken']) ? sanitize_text_field($_GET['slot_taken']) : '';

        // Setup query arguments
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 30,
            's' => $title,
            'tax_query' => array(),
            'meta_query' => array(),
        );

        // Add category filter if selected
        if (!empty($category)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $category,
            );
        }

        // Add meta filter for slot taken if selected
        if (!empty($slot_taken)) {
            $args['meta_query'][] = array(
                'key'     => 'slots_taken',
                'value'   => $slot_taken,
                'compare' => 'LIKE',
            );
        }

        // Execute the query
        $products = new WP_Query($args);

        // Output the results after the main content
        add_filter('the_content', function($content) use ($products) {
            if (is_page('search-results')) {
                ob_start();
                
                // Check if products are found
                if ($products->have_posts()) {
                    echo '<div class="property-grid">';

                    // Display products
                    while ($products->have_posts()) {
                        $products->the_post();
                        global $product;
                        $product_id = $product->get_id();
                        $custom_meta = get_post_meta($product_id, 'apartment_type', true);
                        $meta_value_1 = get_post_meta($product_id, 'neighborhood', true);
                        $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);
                        $booking_status = get_post_meta($product_id, 'booking_status', true);
                        $address = get_post_meta($product_id, 'address', true);
                        $bed_room = get_post_meta($product_id, 'bed_room', true);
                        $rooms = get_post_meta($product_id, 'rooms', true);

                        $size = get_post_meta($product_id, 'size', true);

                        ?>
                        <style type="text/css">
                            h4.property-price {
                                max-height: 65px;
                                height: 65px;
                            }
                        </style>
                        <div class="property-card">
               <!--  <a href="<?php //the_permalink(); ?>" class="product-link"> -->
                    <a href="<?php echo site_url('/listing/'); ?><?php echo get_post_field( 'post_name', get_the_ID() ); ?>" class="product-link">
                    <div class="property-image">
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="Property Image" />
                    </div>
                    <div class="property-details">
                        <h4 class="property-price"> <?php
                                    $title = get_the_title(); // Get the full title
                                    $max_length = 62;  // Set the max length for the title

                                    if (strlen($title) > $max_length) {
                                        $title = substr($title, 0, $max_length) . '...';  // Truncate and add ellipses
                                    }

                                    echo $title;
                                    ?></h4>
                        <p class="property-location"><i class="fas fa-map-marker-alt"></i>  <?php echo $address['city']; ?></p>
                        <div class="property-meta">
                            <span><i class="fas fa-bed"></i>  <?php if(!empty($bed_room)){echo $bed_room; } else{ echo $rooms ;} ?></span>
                            <span><i class="fas fa-bath"></i>  <?php echo $meta_value_2; ?></span>
                            <span><i class="fas fa-ruler-combined"></i>  <?php echo $size; ?> m2</span>
                        </div>
                        <div class="property-actions">
                            <p ><i class="fa fa-home"></i> <?php echo $custom_meta; ?></p> 
                            <p class=""><i class="fa fa-calendar"></i>  <?php echo $booking_status; ?></p>
                        </div>
                        <div class="property-actions" style="float: right;">
                           <!--  <button class="save-button"><i class="fas fa-heart"></i> Save</button> -->
                            <p class="customprice"><?php echo $product->get_price_html(); ?> /month</p>
                        </div>
                    </div>
                </a>
            </div>
                        <?php
                    }

                    echo '</div>'; // End grid container

                    // Display pagination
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

                wp_reset_postdata(); // Reset query data

                return $content . ob_get_clean(); // Append the results to the content
            }

            return $content;
        });
    }
}
add_action('wp', 'shs_product_search_results');*/
function shs_product_search_results() {
    if (is_page('search-results')) {
        // Capture filters from query parameters
        $title = isset($_GET['product_title']) ? sanitize_text_field($_GET['product_title']) : '';
        $category = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';
        $slot_taken = isset($_GET['slot_taken']) ? sanitize_text_field($_GET['slot_taken']) : '';
        $bed_room_filter = isset($_GET['bed_room']) ? sanitize_text_field($_GET['bed_room']) : '';
        $bathrooms_filter = isset($_GET['bathrooms']) ? sanitize_text_field($_GET['bathrooms']) : '';
        $size_filter = isset($_GET['size']) ? sanitize_text_field($_GET['size']) : '';
        $type_filter = isset($_GET['type']) ? sanitize_text_field($_GET['type']) : '';
        $price_filter = isset($_GET['price']) ? sanitize_text_field($_GET['price']) : '';

        // Get the current page number
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

        // Setup query arguments
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 30,
            'paged' => $paged,
            's' => $title,
            'tax_query' => array(),
            'meta_query' => array(
                'relation' => 'AND',
                array(
                    'relation' => 'OR',
                    array('key' => 'booking_status', 'value' => 'Available', 'compare' => '='),
                    array('key' => 'booking_status', 'value' => 'Unavailable', 'compare' => '='),
                    array('key' => 'booking_status', 'compare' => 'NOT EXISTS'),
                ),
            ),
            'meta_key' => 'booking_status',
            'orderby' => array(
                'meta_value' => 'ASC',
                'date' => 'DESC'
            ),
        );

        // Apply filters based on user input
        if (!empty($category)) {
            $args['tax_query'][] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $category,
            );
        }
        if (!empty($slot_taken)) {
            $args['meta_query'][] = array(
                'key'     => 'slots_taken',
                'value'   => $slot_taken,
                'compare' => 'LIKE',
            );
        }
        if (!empty($bed_room_filter)) {
            $args['meta_query'][] = array(
                'key'     => 'rooms',
                'value'   => $bed_room_filter,
                'compare' => '=',
            );
        }
        if (!empty($bathrooms_filter)) {
            $args['meta_query'][] = array(
                'key'     => 'bathrooms',
                'value'   => $bathrooms_filter,
                'compare' => '=',
            );
        }
        if (!empty($type_filter)) {
            $args['meta_query'][] = array(
                'key'     => 'apartment_type',
                'value'   => $type_filter,
                'compare' => '=',
            );
        }
        if (!empty($price_filter)) {
            $price_query = strpos($price_filter, '+') !== false
                ? array(
                    'key'     => '_price',
                    'value'   => (int)str_replace('+', '', $price_filter),
                    'type'    => 'numeric',
                    'compare' => '>='
                )
                : array(
                    'key'     => '_price',
                    'value'   => array_map('intval', explode('-', $price_filter)),
                    'type'    => 'numeric',
                    'compare' => 'BETWEEN'
                );
            $args['meta_query'][] = $price_query;
        }

        // Execute the query
        $products = new WP_Query($args);

        // Output the filter form and results after the main content
        add_filter('the_content', function($content) use ($products, $title, $category, $slot_taken, $bed_room_filter, $bathrooms_filter, $size_filter, $type_filter, $price_filter) {
            if (is_page('search-results')) {
                ob_start(); ?>
                <!-- <form method="get" action="<?php// echo esc_url(get_permalink()); ?>" >
                    <div class="shs-filter-form">
                       
                        <input type="hidden" name="slot_taken" value="<?php //echo esc_attr($slot_taken); ?>" placeholder="slot_taken">
                        <input type="hidden" name="product_cat" value="<?php //echo esc_attr($category); ?>" placeholder="product_cat">
                        
                        <input type="number" name="bed_room" value="<?php //echo esc_attr($bed_room_filter); ?>" placeholder="Bedrooms">
                        <input type="number" name="bathrooms" value="<?php //echo esc_attr($bathrooms_filter); ?>" placeholder="Bathrooms">
                       
                        <select name="type">
                            <option value="">All Types</option>
                            <option value="Entire" <?php //selected($type_filter, 'Entire'); ?>>Entire</option>
                            <option value="Shared" <?php //selected($type_filter, 'Shared'); ?>>Shared</option>
                        </select>
                        <input type="text" name="price" value="<?php //echo esc_attr($price_filter); ?>" placeholder="Price">
                        <button type="submit">Apply Filters</button>
                    </div>
                </form> -->
                <!--  -->
                <form method="get" action="<?php echo esc_url(get_permalink()); ?>">
                    <div class="shs-filter-form">
                        <div class="shs-filter-field">
                            <label for="bed_room">Bedrooms:</label>
                            <input type="hidden" name="slot_taken" value="<?php echo esc_attr($slot_taken); ?>" placeholder="slot_taken">
                        <input type="hidden" name="product_cat" value="<?php echo esc_attr($category); ?>" placeholder="product_cat">
                            <input style="padding: 9px" type="number"  name="bed_room" id="bed_room" value="<?php echo esc_attr($bed_room_filter); ?>" placeholder="All">
                        </div>

                        <div class="shs-filter-field">
                            <label for="bathrooms">Bathrooms:</label>
                            
                            <input style="padding: 9px" type="number"  name="bathrooms" id="bathrooms" value="<?php echo esc_attr($bathrooms_filter); ?>" placeholder="All">
                        </div>

                        <div class="shs-filter-field" style="display: none;">
                            <label for="size">Size:</label>
                           
                            <input style="padding: 9px" type="text"  name="size" id="size" value="<?php echo esc_attr($size_filter); ?>" placeholder="All">
                        </div>

                        <div class="shs-filter-field">
                            <label for="type">Type:</label>
                            <select name="type" id="type">
                                <option value="">All</option>
                                <?php
                                $types = array('Entire', 'Shared');
                                foreach ($types as $type) : ?>
                                    <option value="<?php echo $type; ?>" <?php selected($type_filter, $type); ?>><?php echo $type; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- <div class="shs-filter-field">
                            <?php //echo do_shortcode('[woocommerce_product_filter_price fields="no" slider="yes"]'); ?>
                        </div> -->
                         <div class="shs-filter-field">
                            <label for="price">Price:</label>
                            <select name="price" id="price">
                                <option value="">All</option>
                                <option value="0-1000" <?php selected($price_filter, '0-1000'); ?>>Up to €1000</option>
                                <option value="1001-2000" <?php selected($price_filter, '1001-2000'); ?>>€1001 to €2000</option>
                                <option value="2000+" <?php selected($price_filter, '2000+'); ?>>Above €2000</option>
                            </select>
                        </div>

                        <div class="shs-filter-field">
                             <label for="type"></label>
                            <button type="submit" class="">Apply Filters</button>
                        </div>
                    </div>
                </form>




                <!--  -->

                <?php // Display the product results
                 if ($products->have_posts()) {
                    echo '<div class="property-grid">';

                    // Display products
                    while ($products->have_posts()) {
                        $products->the_post();
                        global $product;
                        $product_id = $product->get_id();
                        $custom_meta = get_post_meta($product_id, 'apartment_type', true);
                        $meta_value_1 = get_post_meta($product_id, 'neighborhood', true);
                        $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);
                        $booking_status = get_post_meta($product_id, 'booking_status', true);
                        $address = get_post_meta($product_id, 'address', true);
                        $bed_room = get_post_meta($product_id, 'bed_room', true);
                        $rooms = get_post_meta($product_id, 'rooms', true);
                        $size = get_post_meta($product_id, 'size', true);

                        ?>
                        <style type="text/css">
                            h4.property-price {
                                max-height: 65px;
                                height: 65px;
                            }
                             span.page-numbers.current {
                                border: 1px #59b2a2 solid;
                                padding: 8px;
                                border-radius: 5px;
                                background: #59b2a2;
                                color: #fff;
                            }
                            a.prev.page-numbers {
                                border: 1px #59b2a2 solid;
                                padding: 8px;
                                border-radius: 5px;
                            }
                            a.page-numbers {
                                border: 1px #59b2a2 solid;
                                padding: 8px;
                                border-radius: 5px;
                            }
                            a.next.page-numbers{
                              border: 1px #59b2a2 solid;
                                padding: 8px;
                                border-radius: 5px;  
                            }
                        </style>

                        <div class="property-card">
                            <a href="<?php echo site_url('/listing/'); ?><?php echo get_post_field( 'post_name', get_the_ID() ); ?>" class="product-link">
                                <div class="property-image">
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="Property Image" />
                                </div>
                                <div class="property-details">
                                    <h4 class="property-price">
                                        <?php
                                        $title = get_the_title();
                                        $max_length = 62;
                                        echo strlen($title) > $max_length ? substr($title, 0, $max_length) . '...' : $title;
                                        ?>
                                    </h4>
                                    <p class="property-location"><i class="fas fa-map-marker-alt"></i>  <?php echo $address['city']; ?></p>
                                    <div class="property-meta">
                                        <span><i class="fas fa-bed"></i>  <?php echo !empty($bed_room) ? $bed_room : $rooms; ?></span>
                                        <span><i class="fas fa-bath"></i>  <?php echo $meta_value_2; ?></span>
                                        <span><i class="fas fa-ruler-combined"></i>  <?php echo $size; ?> m2</span>
                                    </div>
                                    <div class="property-actions">
                                        <p><i class="fa fa-home"></i> <?php echo $custom_meta; ?></p> 
                                        <p><i class="fa fa-calendar"></i>  <?php echo $booking_status; ?></p>
                                    </div>
                                    <div class="property-actions" style="float: right;">
                                        <p class="customprice"><?php echo $product->get_price_html(); ?> /month</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php
                    }

                    echo '</div>'; // End grid container

                    // Display pagination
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
                wp_reset_postdata();

                return $content . ob_get_clean();
            }
            return $content;
        });
    }
}
add_action('wp', 'shs_product_search_results');
?>