<?php



function shs_create_db_table() {
    global $wpdb;
    
    // Set the table name
    $table_name = $wpdb->prefix . 'shs_settings';
    
    // Set the charset collate
    $charset_collate = $wpdb->get_charset_collate();
    
    // Create the SQL statement to create the table
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id varchar(255) NOT NULL,
        username varchar(255) NOT NULL,
        api_key varchar(255) NOT NULL,
        base_url varchar(255) NOT NULL,
        store_url varchar(255) NOT NULL,
        consumer_key varchar(255) NOT NULL,
        consumer_secret varchar(255) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    
    // Include the WordPress upgrade file
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    
    // Run the dbDelta function to create the table
    dbDelta($sql);
}
// Hook to run on plugin activation
register_activation_hook( __FILE__, 'shs_custom_page' );
// Create custom template for single listing 
function shs_custom_page() {
    // Define the page details
    $page_title = 'Listing';
    $page_content = 'This is the content of the custom page.';
    $page_template = 'shs-single-template.php'; // The custom template filename
    $page_slug = 'listing';

    // Check if the page already exists
    $page = get_page_by_path( $page_slug );

    // If the page doesn't exist, create it
    if ( ! $page ) {
        // Create page array
        $new_page = array(
            'post_title'    => $page_title,
            'post_content'  => $page_content,
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_name'     => $page_slug,
        );

        // Insert the page into the database
        $page_id = wp_insert_post( $new_page );

        // Check if the page was created successfully
        if ( ! is_wp_error( $page_id ) ) {
            // Assign the custom template to the page
            update_post_meta( $page_id, '_wp_page_template', $page_template );
        }
    }
}

//Activate template


function load_plugin_template( $template ) {
    if ( get_page_template_slug() === 'shs-single-template.php' ) {
        // Load the custom template from the plugin folder
        $plugin_template = plugin_dir_path( __FILE__ ) . 'templates/shs-single-template.php';
        if ( file_exists( $plugin_template ) ) {
            return $plugin_template;
        }
    }

    return $template; // Otherwise, return the original template
}
function shs_load_custom_listing_template($template) {
    $listing_slug = get_query_var('listing_slug');
    
    if ($listing_slug) {
        // Load custom template for listing
        $new_template = plugin_dir_path(__FILE__) . 'templates/shs-single-template.php'; // Path to your custom template
        if (file_exists($new_template)) {
            return $new_template;
        }
    }

    return $template;
}
add_filter('template_include', 'shs_load_custom_listing_template');



?>