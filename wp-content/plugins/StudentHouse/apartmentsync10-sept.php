<?php
include(plugin_dir_path(__FILE__) . 'vendor/autoload.php'); // Corrected path
use Automattic\WooCommerce\Client;

function create_apartment_category_if_not_exists() {
    $category_slug = 'apartment';

    // Check if category exists by slug
    $category = get_term_by('slug', $category_slug, 'product_cat');

    if (!$category) {
        // Category doesn't exist, so create it
        $category_id = wp_insert_term(
            'Apartment',  // Category name
            'product_cat',  // Taxonomy (product category)
            array(
                'slug' => $category_slug,
                'description' => 'Category for apartment listings',
            )
        );

        if (!is_wp_error($category_id)) {
            echo 'Category created successfully!';
        } else {
            echo 'Error creating category: ' . $category_id->get_error_message();
        }
    } else {
        echo 'Category already exists!';
    }
}




function wc_apartment_sync_get_client() {
    return new Client(
        'https://psd2htmlx.com/shswp', // Your WooCommerce store URL
        'ck_009c9e2b895fa791c0e02db46f222f8066019987', // Consumer Key
        'cs_f027d9f5a3a9612f3f81a4d750c489199f00e421', // Consumer Secret
        [
            'version' => 'wc/v3',
        ]
    );
}

function wc_apartment_sync_create_products() {
    $woocommerce = wc_apartment_sync_get_client();
    // Call the function to create the category
        create_apartment_category_if_not_exists();

    // Fetch data from the provided API
    $apiUrl = 'https://psd2htmlx.com/beyondapi/api/apartments';

    // Set up the headers, including the Authorization Bearer token
    $args = [
        'headers' => [
            'Authorization' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6OCwiaWF0IjoxNzI1OTUwNTM4LCJleHAiOjE3MjYwMzY5Mzh9.gINnN2bYijjNr43vNq78p0lELreGC61Em4tr0cRuJ_g'
        ]
    ];

    // Make the request with the token
    $response = wp_remote_get($apiUrl, $args);
    print_r( $response);

    if (is_wp_error($response)) {
        error_log('Error fetching API data: ' . $response->get_error_message());
        return;
    }

    $responseBody = wp_remote_retrieve_body($response);
    $apartmentsData = json_decode($responseBody, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('JSON ERROR: ' . json_last_error_msg());
        return;
    } 

    //Check 
    $category_slug = 'apartment';

        // Check if the category exists
        $category = get_term_by('slug', $category_slug, 'product_cat');
        $category_id = ($category) ? $category->term_id : null;

    if (isset($apartmentsData['data']) && is_array($apartmentsData['data'])) {
    foreach ($apartmentsData['data'] as $apartmentData) {
        echo '<pre>';
        print_r($apartmentData);
        echo '</pre>';

        // Extract multiple media URLs from the 'media' field
        $images = [];
        if (!empty($apartmentData['media'])) {
            foreach (json_decode($apartmentData['media'], true) as $mediaItem) {
                if (!empty($mediaItem['media_url'])) {
                    $images[] = ['src' => $mediaItem['media_url']];
                }
            }
        }

        // Map the fetched data to WooCommerce product fields
        $productData = [
            'name' => $apartmentData['name'],
            'type' => 'simple',
            'regular_price' => (string)$apartmentData['price'],
            'description' => $apartmentData['description'],
            'short_description' => $apartmentData['neighborhood'],
            'sku' => 'apartment-' . $apartmentData['apartment_id'],
            'manage_stock' => false,
            'status' => $apartmentData['active'] ? 'publish' : 'draft',
            'categories' => [
                [
                    'id' => $category_id
                ]
            ],
            // Assign multiple images if available
            'images' => $images,
            'meta_data' => [
                [
                    'key' => 'apartment_type',
                    'value' => $apartmentData['apartment_type']
                ],
                [
                    'key' => 'rooms',
                    'value' => $apartmentData['rooms']
                ],
                [
                    'key' => 'bathrooms',
                    'value' => $apartmentData['bathrooms']
                ],
                [
                    'key' => 'size',
                    'value' => $apartmentData['size']
                ],
                [
                    'key' => 'rules',
                    'value' => $apartmentData['rules']
                ],
                // Add more custom meta fields as needed
            ]
        ];

        try {
            $jsonProductData = json_encode($productData);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log('JSON Encoding Error: ' . json_last_error_msg());
                echo 'JSON Encoding Error: ' . json_last_error_msg();
                return;
            }

            // Post product to WooCommerce
            $product = $woocommerce->post('products', $productData);
            echo '<pre>';
            print_r($product);
            echo '</pre>';

            if (isset($product->id)) {
                echo 'Product created with ID: ' . $product->id;
            } else {
                echo 'Unexpected response: ' . print_r($product, true);
            }
        } catch (Exception $e) {
            echo 'Error creating product: ' . $e->getMessage();
            error_log('Error creating product: ' . $e->getMessage());
        }
    }
} else {
    error_log('No apartments data found in the API response.');
}

}
