<?php
include(plugin_dir_path(__FILE__) . 'vendor/autoload.php'); // Corrected path
use Automattic\WooCommerce\Client;

function create_residence_category_if_not_exists() {
    $category_slug = 'residence';

    // Check if category exists by slug
    $category = get_term_by('slug', $category_slug, 'product_cat');

    if (!$category) {
        // Category doesn't exist, so create it
        $category_id = wp_insert_term(
            'Residence',  // Category name
            'residence',  // Taxonomy (product category)
            array(
                'slug' => $category_slug,
                'description' => 'Category for residence listings',
            )
        );
        
    }
    // Remove echo statement here to prevent output during activation
}

function wc_residence_sync_get_client() {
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
}

function wc_residence_sync_create_products() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name WHERE user_id = $user_id");

    $woocommerce = wc_residence_sync_get_client();

    // Call the function to create the category
    create_residence_category_if_not_exists();

    // Fetch data from the provided API
    $apiUrl = $existing_record->base_url . '/api/residences';

    // Set up the headers, including the Authorization Bearer token
    $args = [
        'headers' => [
            'Authorization' => 'Bearer ' . $existing_record->api_key
        ]
    ];

    // Make the request with the token
    $response = wp_remote_get($apiUrl, $args);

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

    // Set category slug
    $category_slug = 'residence';

    // Check if the category exists
    $category = get_term_by('slug', $category_slug, 'product_cat');
    $category_id = ($category) ? $category->term_id : null;

    if (isset($apartmentsData['data']) && is_array($apartmentsData['data'])) {
        foreach ($apartmentsData['data'] as $apartmentData) {
            /*echo '<pre>';
            print_r($apartmentData);
            echo '</pre>';*/
            // Extract multiple media URLs from the 'media' field
            $images = [];
            $videos = [];
            if (!empty($apartmentData['media'])) {
                // Decode the JSON media data
               // $mediaItems = json_decode($apartmentData['media'], true);
                $mediaItems = $apartmentData['media'];

                // Loop through each media item and check its type
                foreach ($mediaItems as $mediaItem) {
                    if (!empty($mediaItem['media_url']) && !empty($mediaItem['mediaType'])) {
                        if ($mediaItem['mediaType'] === 'image') {
                            // Add image to the product gallery
                            $images[] = ['src' => $mediaItem['media_url']];
                        } elseif ($mediaItem['mediaType'] === 'video') {
                            // Add video to the video array (to be stored as a custom field)
                            $videos[] = $mediaItem['media_url'];
                        }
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
                'sku' => 'residence-' . $apartmentData['residence_id'],
                'manage_stock' => false,
                'status' => $apartmentData['active'] ? 'publish' : 'draft',
                'categories' => [
                    [
                        'id' => $category_id
                    ]
                ],
                'images' => $images,
                'meta_data' => [
                    [
                        'key' => 'apartment_type',
                        'value' => $apartmentData['residence_type']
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
                    [
                        'key' => 'notes',
                        'value' => $apartmentData['notes']
                    ],
                    [
                        'key' => 'payment_terms',
                        'value' => $apartmentData['payment_terms']
                    ],
                    [
                        'key' => 'landlord_conditions',
                        'value' => $apartmentData['landlord_conditions']
                    ],
                    [
                        'key' => 'residence_features',
                        'value' => $apartmentData['residence_features']
                    ],
                    [
                        'key' => 'kitchen',
                        'value' => $apartmentData['kitchen']
                    ],
                    [
                        'key' => 'dining_room',
                        'value' => $apartmentData['dining_room']
                    ],
                    [
                        'key' => 'living_room',
                        'value' => $apartmentData['living_room']
                    ],
                    [
                        'key' => 'bed_room',
                        'value' => $apartmentData['bed_room']
                    ],
                    [
                        'key' => 'residence_features',
                        'value' => $apartmentData['residence_features']
                    ],
                    [
                        'key' => 'address',
                        'value' => $apartmentData['address']
                    ],
                    [
                        'key' => 'zipcode',
                        'value' => $apartmentData['zipcode']
                    ],
                    [
                        'key' => 'deposit',
                        'value' => $apartmentData['deposit']
                    ],
                    [
                        'key' => 'slots_taken',
                        'value' => $apartmentData['slots_taken']
                    ],
                    [
                        'key' => 'latitude',
                        'value' => $apartmentData['latitude']
                    ],
                    [
                        'key' => 'longitude',
                        'value' => $apartmentData['longitude']
                    ],
                    [
                        'key' => 'interior_exterior',
                        'value' => $apartmentData['interior_exterior']
                    ],
                    [
                        'key' => 'booking_status',
                        'value' => $apartmentData['booking_status']
                    ],
                    [
                        'key' => 'videos',
                        'value' => $videos
                    ]
                ]
            ];

            try {
                // Check if the product with the same SKU already exists
                $existingProduct = $woocommerce->get('products', ['sku' => 'residence-' . $apartmentData['residence_id']]);

                if (!empty($existingProduct)) {
                    // Product exists, update it
                    $product = $woocommerce->put('products/' . $existingProduct[0]->id, $productData);
                } else {
                    // Product does not exist, create a new one
                    $product = $woocommerce->post('products', $productData);
                }

            } catch (Exception $e) {
                error_log('Error creating or updating product: ' . $e->getMessage());
            }
        }
    } else {
        error_log('No apartments data found in the API response.');
    }
}
?>