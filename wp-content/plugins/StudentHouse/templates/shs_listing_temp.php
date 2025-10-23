<?php
function shs_listing_data($atts) {
    // Extract the attributes passed in the shortcode
    $atts = shortcode_atts(
        array(
            'type' => '', // The category slug or name
            'posts_per_page' => 20, // Number of products per page
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1, // Current page
        ),
        $atts,
        'shs_listing' // The shortcode name
    );

    /*if (empty($atts['type'])) {
        return '<p>Please specify a category.</p>';
    }*/

    // Check if multiple categories are provided
if (!empty($atts['type'])) {
    $categories = explode(',', $atts['type']); // Split categories by comma
    $categories = array_map('trim', $categories); // Trim whitespace
}

    // Get filter inputs
    $bed_room_filter = isset($_GET['bed_room']) ? $_GET['bed_room'] : '';
    $bathrooms_filter = isset($_GET['bathrooms']) ? $_GET['bathrooms'] : '';
    $size_filter = isset($_GET['size']) ? $_GET['size'] : '';
    $type_filter = isset($_GET['type']) ? $_GET['type'] : '';
    $price_filter = isset($_GET['price']) ? $_GET['price'] : '';

    // Get products from the specified category
 /*   $args = array(
        'post_type' => 'product',
        'posts_per_page' => $atts['posts_per_page'],
        'paged' => $atts['paged'],
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field' => 'slug', // You can change this to 'name' if you're using category names
                'terms' => $categories,
            ),
        ),
        'meta_query' => array(), // Initialize meta query array
    );*/
    $args = array(
    'post_type'      => 'product',
    'posts_per_page' => $atts['posts_per_page'],
    'paged'          => $atts['paged'],
    'tax_query'      => array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $categories,
        ),
    ),
    /*'meta_query'     => array(
        // This ensures all products are queried, with or without booking_status.
        'relation' => 'OR',
        array(
            'key'     => 'booking_status',
            'value'   => 'Available',
            'compare' => '=', // Products with booking_status = "Available"
        ),
        array(
            'key'     => 'booking_status',
            'compare' => 'Unavailable', // Products without booking_status
        ),
    ),*/
/*    'meta_query'     => array(
        'relation' => 'OR', // Include any matching condition below.

        // Case 1: Products with booking_status = 'Available'.
        array(
            'key'     => 'booking_status',
            'value'   => 'Available',
            'compare' => '=',
        ),

        // Case 2: Products with booking_status = 'Unavailable'.
        array(
            'key'     => 'booking_status',
            'value'   => 'Unavailable',
            'compare' => '=',
        ),

        // Case 3: Products without booking_status (null).
        array(
            'key'     => 'booking_status',
            'compare' => 'NOT EXISTS',
        ),
    ),
    'orderby'        => array(
        'meta_value' => 'ASC', // "Available" products first (because "Available" comes before non-existent meta)
        'id'      => 'DESC',  // Secondary sort by title
    ),
);


    // Add filter criteria to meta query
    if (!empty($bed_room_filter)) {
        $args['meta_query'][] = array(
            'key' => 'rooms',
            'value' => $bed_room_filter,
            'compare' => '=',
        );
    }

    if (!empty($bathrooms_filter)) {
        $args['meta_query'][] = array(
            'key' => 'bathrooms',
            'value' => $bathrooms_filter,
            'compare' => '=',
        );
    }

    if (!empty($size_filter)) {
        $args['meta_query'][] = array(
            'key' => 'size',
            'value' => $size_filter,
            'compare' => '=',
        );
    }

    if (!empty($type_filter)) {
        $args['meta_query'][] = array(
            'key' => 'apartment_type',
            'value' => $type_filter,
            'compare' => '=',
        );
    }

    // Handle price filter
    if (!empty($price_filter)) {
        list($min_price, $max_price) = explode('-', $price_filter);
        if ($max_price == '+') {
            $max_price = PHP_INT_MAX; // Set max price to a very high value if it's "4001+"
        }
        $args['meta_query'][] = array(
            'key' => '_price', // Assuming WooCommerce price meta key
            'value' => array($min_price, $max_price),
            'type' => 'numeric',
            'compare' => 'BETWEEN',
        );
    }*/
    'meta_query'     => array(
        'relation' => 'AND', // All these filters must match (top-level AND).

        // Nested OR relation for booking_status.
        array(
            'relation' => 'OR', // One of these booking status conditions must match.
            array(
                'key'     => 'booking_status',
                'value'   => 'Available',
                'compare' => '=',
            ),
            array(
                'key'     => 'booking_status',
                'value'   => 'Unavailable',
                'compare' => '=',
            ),
            array(
                'key'     => 'booking_status',
                'compare' => 'NOT EXISTS', // Products without booking_status meta field.
            ),
        ),

        // Bedroom filter (if provided).
        !empty($bed_room_filter) ? array(
            'key'     => 'rooms',
            'value'   => $bed_room_filter,
            'compare' => '=',
        ) : '',

        // Bathroom filter (if provided).
        !empty($bathrooms_filter) ? array(
            'key'     => 'bathrooms',
            'value'   => $bathrooms_filter,
            'compare' => '=',
        ) : '',

        // Size filter (if provided).
        !empty($size_filter) ? array(
            'key'     => 'size',
            'value'   => $size_filter,
            'compare' => '=',
        ) : '',

        // Apartment type filter (if provided).
        !empty($type_filter) ? array(
            'key'     => 'apartment_type',
            'value'   => $type_filter,
            'compare' => '=',
        ) : '',

        // Price filter (if provided).
        /*!empty($price_filter) ? array(
            'key'     => '_price',
            'value'   => strpos($price_filter, '+') !== false
                        ? array((int)str_replace('+', '', $price_filter), PHP_INT_MAX)
                        : explode('-', $price_filter),
            'type'    => 'numeric',
            'compare' => strpos($price_filter, '+') !== false ? '>=' : 'BETWEEN',
        ) : '',*/
        !empty($price_filter) ? (
            strpos($price_filter, '+') !== false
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
            )
        ) : '',

    ),
      
    'orderby' => array(
        'meta_value' => 'ASC', // Sort available products first.
        'ID'         => 'DESC', // Secondary sort by product ID.
    ),
);

    $products = new WP_Query($args);

    ob_start(); // Start output buffering

    // Display filter form
    ?>
    <style>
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
h4.property-price {
    max-height: 65px;
    height: 65px;
}
    </style>
    <form method="get" action="<?php echo esc_url(get_permalink()); ?>">
    <div class="shs-filter-form">
        <div class="shs-filter-field">
            <label for="bed_room">Bedrooms:</label>
            <!-- <select name="bed_room" id="bed_room">
                <option value="">All</option>
                <?php //for ($i = 1; $i <= 5; $i++) : ?>
                    <option value="<?php //echo $i; ?>" <?php //selected($bed_room_filter, $i); ?>><?php// echo $i; ?></option>
                <?php //endfor; ?>
            </select> -->
            <input style="padding: 9px" type="number"  name="bed_room" id="bed_room" value="<?php echo $bed_room_filter; ?>" placeholder="All">
        </div>

        <div class="shs-filter-field">
            <label for="bathrooms">Bathrooms:</label>
            <!-- <select name="bathrooms" id="bathrooms">
                <option value="">All</option>
                <?php// for ($i = 1; $i <= 5; $i++) : ?>
                    <option value="<?php //echo $i; ?>" <?php// selected($bathrooms_filter, $i); ?>><?php //echo $i; ?></option>
                <?php //endfor; ?>
            </select> -->
            <input style="padding: 9px" type="number"  name="bathrooms" id="bathrooms" value="<?php echo $bathrooms_filter; ?>" placeholder="All">
        </div>

        <div class="shs-filter-field" style="display: none;">
            <label for="size">Size:</label>
            <!-- <select name="size" id="size">
                <option value="">All</option>
                <?php //for ($i = 100; $i <= 2000; $i += 100) : ?>
                    <option value="<?php //echo $i; ?>" <?php //selected($size_filter, $i); ?>><?php// echo $i; ?> sqft</option>
                <?php //endfor; ?>
            </select> -->
            <input style="padding: 9px" type="text"  name="size" id="size" value="<?php echo $size_filter; ?>" placeholder="All">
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



    <?php
    // Display products in a responsive grid
    if ($products->have_posts()) {
       // echo '<h3>Products in category: ' . esc_html($atts['type']) . '</h3>';
        echo '<div class="property-grid">'; // Start grid container

        while ($products->have_posts()) {
            $products->the_post();
            global $product;
            /*echo '<pre>';
            print_r( $product);
            echo '</pre>';*/
            // Get the product ID
            $product_id = $product->get_id();

            // Retrieve custom meta data (replace '_custom_meta_key' with your actual meta key)
            $custom_meta = get_post_meta($product_id, 'apartment_type', true);

            // Example: Fetching multiple meta values
            $meta_value_1 = get_post_meta($product_id, 'neighborhood', true);
            $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);
            $booking_status = get_post_meta($product_id, 'booking_status', true);
            $address = get_post_meta($product_id, 'address', true);
            $bed_room = get_post_meta($product_id, 'bed_room', true);
            $rooms = get_post_meta($product_id, 'rooms', true);
            $size = get_post_meta($product_id, 'size', true);

            ?>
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