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
    //$user_id = get_current_user_id();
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

/**/

///
function wc_residence_sync_create_products() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    //$user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $woocommerce = wc_residence_sync_get_client();

    // Call the function to create the category
    create_residence_category_if_not_exists();

    // Fetch data from the provided API
    $apiUrl = $existing_record->base_url . '/api/allresidences';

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
            // Prepare images
            $images = [];
            $videos = [];
            if (!empty($apartmentData['media'])) {
                $mediaItems = $apartmentData['media'];
                foreach ($mediaItems as $mediaItem) {
                    if (!empty($mediaItem['media_url']) && !empty($mediaItem['mediaType'])) {
                        if ($mediaItem['mediaType'] === 'image') {
                            $images[] = ['src' => $mediaItem['media_url']];
                        } elseif ($mediaItem['mediaType'] === 'video') {
                            $videos[] = $mediaItem['media_url'];
                        }
                    }
                }
            }

            // Fetch room data
            $roomapiUrl = $existing_record->base_url . '/api/viewRoombyResidence/' . $apartmentData['residence_id'];
            $response_room = wp_remote_get($roomapiUrl, $args);

            if (is_wp_error($response_room)) {
                error_log('Error fetching room data: ' . $response_room->get_error_message());
                return;
            }

            $responseBodyRoom = wp_remote_retrieve_body($response_room);
            $roomsData = json_decode($responseBodyRoom, true);
           // print_r($roomsData);

            // Check if the API has room types
            if (!empty($roomsData['data'])) {
                $room_types = [];
    
                    // Iterate over each room
                    foreach ($roomsData['data']['rows'] as $room) {
                        //echo $room['name'];
                        // Safely check if the 'name' key exists before trying to use it
                        if (isset($room['name'])) {
                           // echo '<pre>';
                           // print_r($room['name']); // Print room name for debugging
                          //  echo '</pre>';
                            
                            // Add room name to room_types array
                            $room_types[] = $room['name'];
                        } else {
                            error_log('Room data does not contain a name field.');
                        }
                    }

                   // die();

                // Create the product data
                $productData = [
                    'name' => $apartmentData['name'],
                    'type' => 'variable', // Set product type as variable
                    'description' => $apartmentData['description'],
                    'short_description' => $apartmentData['neighborhood'],
                    'sku' => 'residence-' . $apartmentData['residence_id'],
                    'manage_stock' => false,
                    'status' => 'publish',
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
                        'key' => 'owner_id',
                        'value' => $apartmentData['owner_id']
                    ],
                    [
                        'key' => 'videos',
                        'value' => $apartmentData['video']
                    ],
                    [
                        'key' => 'neighborhood',
                        'value' => $apartmentData['neighborhood']
                    ]

                ]
            ];

                // Create the product
                try {
                    $existingProduct = $woocommerce->get('products', ['sku' => 'residence-' . $apartmentData['residence_id']]);
                    if (!empty($existingProduct)) {
                        $product = $woocommerce->put('products/' . $existingProduct[0]->id, $productData);
                    } else {
                        $product = $woocommerce->post('products', $productData);
                    }
                } catch (Exception $e) {
                    error_log('Error creating or updating product: ' . $e->getMessage());
                }

                // Create product attribute for room type
                $attribute = [
                    'id' => 0, // 0 means it's a custom attribute
                    'name' => 'Room Type',
                    'position' => 0,
                    'visible' => true,
                    'variation' => true,
                    'options' => $room_types // Add room types as attribute options
                ];

                // Update product with the room type attribute
                $woocommerce->put('products/' . $product->id, [
                    'attributes' => [$attribute]
                ]);

                // Add variations for each room type
                 $variations = [];
                 $attribute_name = 'Room Type';
                    foreach ($roomsData['data']['rows'] as $room) {
                        $room_price = $room['price'];
                        $room_status = 'instock';
                        $room_services = !empty($room['services']) ? $room['services'] : '';
                            $attribute_value = !empty($room['name']) ? $room['name'] : 'Default Room';


                        // Variation data for WooCommerce
                        $variation_data = [
                            'regular_price' => (string) $room_price,
                            'sku' => 'room-' . $room['id'],
                            'stock_status' => $room_status,
                            'manage_stock' => false, // Enable stock management for variations
                            'description' => !empty($room['description']) ? $room['description'] : '',
                            'attributes' => [
                                    [
                                        'name' => $attribute_name, // The attribute name must match the parent product attribute
                                        'option' => $attribute_value // The specific room type (e.g., 'Deluxe', 'Standard')
                                    ]
                                ],
                                                    'meta_data' => [
                                [
                                    'key' => 'room_number',
                                    'value' => $room['number']
                                ],
                                [
                                    'key' => 'services',
                                    'value' => $room_services
                                ],
                                [
                                    'key' => 'deposit',
                                    'value' => $room['deposit']
                                ],
                                [
                                    'key' => 'slot',
                                    'value' => $room['slot']
                                ],
                                [
                                    'key' => 'status',
                                    'value' => $room['status']
                                ],
                                
                                [
                                    'key' => 'media',
                                    'value' => $room['media']
                                ]
                            ]
                        ];

                        $variations[] = $variation_data;
                    }

                    // Assuming $product_id is the ID of the main apartment product
                    foreach ($variations as $variation) {
                        // Create variation in WooCommerce
                        try {
                            $existingVariation = $woocommerce->get('products/' . $product->id . '/variations', ['sku' => $variation['sku']]);

                            if (!empty($existingVariation)) {
                                // Update existing variation
                                $woocommerce->put('products/' . $product->id . '/variations/' . $existingVariation[0]->id, $variation);
                            } else {
                                // Create new variation
                                $woocommerce->post('products/' . $product->id . '/variations', $variation);
                            }
                        } catch (Exception $e) {
                            error_log('Error creating or updating variation: ' . $e->getMessage());
                        }
                }
            } else {
                error_log('No room data found for residence ID ' . $apartmentData['residence_id']);
            }
        }
    } else {
        error_log('No apartments data found in the API response.');
    }
}

?>
