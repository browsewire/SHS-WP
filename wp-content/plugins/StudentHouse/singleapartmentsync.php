<?php
include(plugin_dir_path(__FILE__) . 'vendor/autoload.php'); // Corrected path
use Automattic\WooCommerce\Client;

function create_apartments_category_if_not_exists() {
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
        
    }
    // Remove echo statement here to prevent output during activation
}

function wc_single_apartment_sync_get_client() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
  //  $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    return new Client(
        $existing_record->store_url, // Your WooCommerce store URL
        $existing_record->consumer_key, // Consumer Key
        $existing_record->consumer_secret, // Consumer Secret
        [
            'version' => 'wc/v3',
        ]
    );
}

function wc_single_apartment_sync_create_products($id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    //$user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $woocommerce = wc_single_apartment_sync_get_client();

    // Call the function to create the category
    create_apartments_category_if_not_exists();

    // Fetch data from the provided API
    $apiUrl = $existing_record->base_url . '/api/apartments/'.$id;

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

   /* echo '<pre>';
    print_r($apartmentsData);
    echo '</pre>';
    die();*/
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('JSON ERROR: ' . json_last_error_msg());
        return;
    }

    // Set category slug
    $category_slug = 'apartment';

    // Check if the category exists
    $category = get_term_by('slug', $category_slug, 'product_cat');
    $category_id = ($category) ? $category->term_id : null;

    if (isset($apartmentsData['data']) && is_array($apartmentsData['data'])) {
          ///  echo '<pre>';
   // print_r($apartmentsData['data']);
   // echo '</pre>';
   // echo $apartmentsData['data']['name'];
       // foreach ($apartmentsData['data'] as $apartmentData) {
           // print_r($apartmentData);
            // Extract multiple media URLs from the 'media' field
            /*$images = [];
            if (!empty($apartmentData['media'])) {
                foreach (json_decode($apartmentData['media'], true) as $mediaItem) {
                    if (!empty($mediaItem['media_url'])) {
                        $images[] = ['src' => $mediaItem['media_url']];
                    }
                }
            }*/
            $images = [];
            $videos = [];
            if (!empty($apartmentsData['data']['media'])) {
                // Decode the JSON media data
               // $mediaItems = json_decode($apartmentData['media'], true);
                 $mediaItems = $apartmentsData['data']['media'];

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
                'name' => $apartmentsData['data']['name'],
                'type' => 'simple',
                'regular_price' => (string)$apartmentsData['data']['price'],
                'description' => $apartmentsData['data']['description'],
                'short_description' => $apartmentsData['data']['neighborhood'],
                'sku' => 'apartment-' . $apartmentsData['data']['apartment_id'],
                'manage_stock' => false,
                'status' => $apartmentsData['data']['active'] ? 'publish' : 'draft',
                'slug' => sanitize_title($apartmentsData['data']['name']) . '-' . $apartmentsData['data']['apartment_id'],
                'categories' => [
                    [
                        'id' => $category_id
                    ]
                ],
                'images' => $images,
                'meta_data' => [
                    [
                        'key' => 'apartment_type',
                        'value' => $apartmentsData['data']['apartment_type']
                    ],
                    [
                        'key' => 'rooms',
                        'value' => $apartmentsData['data']['rooms']
                    ],
                    [
                        'key' => 'bathrooms',
                        'value' => $apartmentsData['data']['bathrooms']
                    ],
                    [
                        'key' => 'size',
                        'value' => $apartmentsData['data']['size']
                    ],
                    [
                        'key' => 'rules',
                        'value' => $apartmentsData['data']['rules']
                    ],
                    [
                        'key' => 'notes',
                        'value' => $apartmentsData['data']['notes']
                    ],
                    [
                        'key' => 'payment_terms',
                        'value' => $apartmentsData['data']['payment_terms']
                    ],
                    [
                        'key' => 'landlord_conditions',
                        'value' => $apartmentsData['data']['landlord_conditions']
                    ],
                    [
                        'key' => 'apartment_features',
                        'value' => $apartmentsData['data']['apartment_features']
                    ],
                    [
                        'key' => 'kitchen',
                        'value' => $apartmentsData['data']['kitchen']
                    ],
                    [
                        'key' => 'dining_room',
                        'value' => $apartmentsData['data']['dining_room']
                    ],
                    [
                        'key' => 'living_room',
                        'value' => $apartmentsData['data']['living_room']
                    ],
                    [
                        'key' => 'bed_room',
                        'value' => $apartmentsData['data']['bed_room']
                    ],
                    [
                        'key' => 'features',
                        'value' => $apartmentsData['data']['features']
                    ],
                    [
                        'key' => 'address',
                        'value' => $apartmentsData['data']['address']
                    ],
                    [
                        'key' => 'zipcode',
                        'value' => $apartmentsData['data']['zipcode']
                    ],
                    [
                        'key' => 'deposit',
                        'value' => $apartmentsData['data']['deposit']
                    ],
                    [
                        'key' => 'slots_taken',
                        'value' => $apartmentsData['data']['slots_taken']
                    ],
                    [
                        'key' => 'latitude',
                        'value' => $apartmentsData['data']['latitude']
                    ],
                    [
                        'key' => 'longitude',
                        'value' => $apartmentsData['data']['longitude']
                    ],
                    [
                        'key' => 'interior_exterior',
                        'value' => $apartmentsData['data']['interior_exterior']
                    ],
                    [
                        'key' => 'booking_status',
                        'value' => $apartmentsData['data']['booking_status']
                    ],
                    [
                        'key' => 'owner_id',
                        'value' => $apartmentsData['data']['owner_id']
                    ],
                    [
                        'key' => 'neighborhood',
                        'value' => $apartmentsData['data']['neighborhood']
                    ],
                    [
                        'key' => 'videos',
                        'value' => $apartmentsData['data']['video']
                    ]
                ]
            ];
            

            try {
                // Check if the product with the same SKU already exists
                $existingProduct = $woocommerce->get('products', ['sku' => 'apartment-' . $apartmentsData['data']['apartment_id']]);

                if (!empty($existingProduct)) {
                    // Product exists, update it
                    $product = $woocommerce->put('products/' . $existingProduct[0]->id, $productData);
                } else {
                    // Product does not exist, create a new one
                    $product = $woocommerce->post('products', $productData);
                }

            } catch (Exception $e) {
                error_log('Error creating or updating product: ' . $e->getMessage());
               // echo 'Error creating or updating product: ' . $e->getMessage();
            }
      //  }
    } else {
        error_log('No apartments data found in the API response.');
    }
}
?>