<?php
function enqueue_swiper_assets() {
    // Enqueue Swiper CSS
    wp_enqueue_style(
        'shs-swiper-css', 
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', 
        [], 
        '10.0.0' // Specify version to avoid caching issues
    );

    // Enqueue Swiper JS (in footer)
    wp_enqueue_script(
        'shs-swiper-js', 
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', 
        [], 
        '10.0.0', 
        true 
    );
}
add_action('wp_enqueue_scripts', 'enqueue_swiper_assets');

function shs_slider_data($atts) {
    $atts = shortcode_atts(
        [
            'type' => '',
            'posts_per_page' => 20,
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
        ],
        $atts,
        'shs_slider'
    );

    if (!empty($atts['type'])) {
        $categories = array_map('trim', explode(',', $atts['type']));
    }

    $args = [
        'post_type' => 'product',
        'posts_per_page' => $atts['posts_per_page'],
        'paged' => $atts['paged'],
        'tax_query' => [
            [
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $categories,
            ],
        ],
    ];

    $products = new WP_Query($args);
    ob_start();

    if ($products->have_posts()) {
        echo '<div class="swiper-container shs-swiper-container">';
        echo '<div class="swiper-wrapper">';

        while ($products->have_posts()) {
            $products->the_post();
            global $product;
            $product_id = $product->get_id();
            $custom_meta = get_post_meta($product_id, 'apartment_type', true);
            $address = get_post_meta($product_id, 'address', true);
            $bed_room = get_post_meta($product_id, 'bed_room', true);
            $size = get_post_meta($product_id, 'size', true);
            $booking_status = get_post_meta($product_id, 'booking_status', true);
            $meta_value_2 = get_post_meta($product_id, 'bathrooms', true);

            echo '<div class="swiper-slide">';
            echo '<div class="property-card">';
            echo '<a href="' . site_url('/listing/') . get_post_field('post_name', get_the_ID()) . '" class="product-link">';
            echo '<div class="property-image"><img src="' . get_the_post_thumbnail_url(get_the_ID(), 'medium') . '" alt="Property Image" /></div>';
            echo '<div class="property-details">';
            echo '<h4 class="property-price">' . get_the_title() . '</h4>';
            echo '<p class="property-location"><i class="fas fa-map-marker-alt"></i> ' . $address['city'] . '</p>';
            echo '<div class="property-meta">';
            echo '<span><i class="fas fa-bed"></i> ' . $bed_room . '</span>';
            echo '<span><i class="fas fa-bath"></i> ' . $meta_value_2 . '</span>';
            echo '<span><i class="fas fa-ruler-combined"></i> ' . $size . ' m2</span>';
            echo '</div>';
            echo '<div class="property-actions">';
            echo '<p><i class="fa fa-home"></i> ' . $custom_meta . '</p>';
            echo '<p><i class="fa fa-calendar"></i> ' . $booking_status . '</p>';
            echo '</div>';
            echo '<div class="property-actions" style="float: right;"><p class="customprice">' . $product->get_price_html() . ' /month</p></div>';
            echo '</div></a></div></div>';
        }

        echo '</div>';
        echo '<div class="swiper-button-next"></div>';
        echo '<div class="swiper-button-prev"></div>';
        echo '</div>';

        // Inline JavaScript for initializing Swiper
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new Swiper('.shs-swiper-container', {
                    slidesPerView: 5,
                    spaceBetween: 20,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    loop: true,
                    breakpoints: {
                        640: { slidesPerView: 1, spaceBetween: 10 },
                        768: { slidesPerView: 2, spaceBetween: 15 },
                        1024: { slidesPerView: 3, spaceBetween: 20 },
                    },
                });
            });
        </script>
        <?php

        wp_reset_postdata();
    }

    return ob_get_clean();
}
add_shortcode('shs_slider', 'shs_slider_data');