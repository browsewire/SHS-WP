<?php
if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

// Enqueue styles
function my_custom_settings_enqueue_styles() {
    wp_enqueue_style('wp-admin');
}
add_action('admin_enqueue_scripts', 'my_custom_settings_enqueue_styles');
add_action('admin_init', 'my_custom_settings_init');

// Initialize the settings
function my_custom_settings_init() {
    // Add a settings section
    add_settings_section(
        'my_api_settings_section',  // Section ID
        'API Settings',              // Section title
        null,                        // Callback function
        'my-api-settings'            // Page slug
    );

    // Add Username field
    add_settings_field(
        'my_api_username',           // Field ID
        'Username',                  // Field title
        'my_api_username_cb',        // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Add Base URL field
    add_settings_field(
        'my_api_base_url',           // Field ID
        'Base URL',                  // Field title
        'my_api_base_url_cb',        // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Add API Key field
    add_settings_field(
        'my_api_key',                // Field ID
        'API Key',                   // Field title
        'my_api_key_cb',             // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Add WooCommerce Store URL field
    add_settings_field(
        'my_wc_store_url',           // Field ID
        'WooCommerce Store URL',     // Field title
        'my_wc_store_url_cb',        // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Add WooCommerce Consumer Key field
    add_settings_field(
        'my_wc_consumer_key',        // Field ID
        'WooCommerce Consumer Key',  // Field title
        'my_wc_consumer_key_cb',     // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Add WooCommerce Consumer Secret field
    add_settings_field(
        'my_wc_consumer_secret',     // Field ID
        'WooCommerce Consumer Secret',  // Field title
        'my_wc_consumer_secret_cb',  // Callback function
        'my-api-settings',           // Page slug
        'my_api_settings_section'    // Section ID
    );

    // Handle form submission
    if (isset($_POST['my_api_username'])) {
        // Sanitize user input
        $username = sanitize_text_field($_POST['my_api_username']);
        $api_key = sanitize_text_field($_POST['my_api_key']);
        $base_url = esc_url_raw($_POST['my_api_base_url']);
        $store_url = esc_url_raw($_POST['my_wc_store_url']);
        $consumer_key = sanitize_text_field($_POST['my_wc_consumer_key']);
        $consumer_secret = sanitize_text_field($_POST['my_wc_consumer_secret']);
        
        // Insert or update the data in the database table
        global $wpdb;
        $table_name = $wpdb->prefix . 'shs_settings';
       // $user_id = get_current_user_id();

        // Check if a record already exists for the current user
        $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

        if ($existing_record) {
            // Update the record
            $wpdb->update(
                $table_name,
                array(
                    'username' => $username,
                    'api_key'  => $api_key,
                    'base_url' => $base_url,
                    'store_url' => $store_url,
                    'consumer_key' => $consumer_key,
                    'consumer_secret' => $consumer_secret
                ),
                array('user_id' => $user_id)
            );
        } else {
            // Insert a new record
            $wpdb->insert(
                $table_name,
                array(
                    'user_id' => $user_id,
                    'username' => $username,
                    'api_key'  => $api_key,
                    'base_url' => $base_url,
                    'store_url' => $store_url,
                    'consumer_key' => $consumer_key,
                    'consumer_secret' => $consumer_secret
                )
            );
        }

        // Redirect with a success message
        wp_redirect(admin_url('options-general.php?page=student-house-setting&status=success'));
        exit;
    }
}

// Callback functions for each field
function my_api_username_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
   // $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $username = $existing_record ? $existing_record->username : '';
    echo "<input type='text' class='regular-text' name='my_api_username' value='" . esc_attr($username) . "' />";
    echo "<br>";
    echo '<p class="description">Enter UserName to access API</p>'; 
}

function my_api_key_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $api_key = $existing_record ? $existing_record->api_key : '';
    echo "<input type='text' class='regular-text' name='my_api_key' value='" . esc_attr($api_key) . "' />";
    echo "<br>";
    echo '<p class="description">Enter API Key / Token to access API</p>'; 
}

function my_api_base_url_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $base_url = $existing_record ? $existing_record->base_url : '';
    echo "<input type='url' class='regular-text' name='my_api_base_url' value='" . esc_attr($base_url) . "' />";
    echo "<br>";
    echo '<p class="description">Enter Base URL / API URL to access API</p>'; 
}

function my_wc_store_url_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $store_url = $existing_record ? $existing_record->store_url : '';
    echo "<input type='url' class='regular-text' name='my_wc_store_url' value='" . esc_attr($store_url) . "' />";
    echo "<br>";
    echo '<p class="description">Enter WooCommerce Store URL</p>'; 
}

function my_wc_consumer_key_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $consumer_key = $existing_record ? $existing_record->consumer_key : '';
    echo "<input type='text' class='regular-text' name='my_wc_consumer_key' value='" . esc_attr($consumer_key) . "' />";
    echo "<br>";
    echo '<p class="description">Enter WooCommerce Consumer Key</p>'; 
}

function my_wc_consumer_secret_cb() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'shs_settings';
    $user_id = get_current_user_id();
    $existing_record = $wpdb->get_row("SELECT * FROM $table_name");

    $consumer_secret = $existing_record ? $existing_record->consumer_secret : '';
    echo "<input type='text' class='regular-text' name='my_wc_consumer_secret' value='" . esc_attr($consumer_secret) . "' />";
    echo "<br>";
    echo '<p class="description">Enter WooCommerce Consumer Secret</p>'; 
}

// Render the settings page
function shs_render_listing_page() {
    ?>
    <div class="wrap" style="border: 5px solid #59b2a2;padding: 20px;">
        <!-- Add your logo here -->
        <div style="text-align: center;">
            <img src="<?php echo esc_url(plugins_url('images/logo.png', __FILE__)); ?>" alt="Logo" style="max-width: 200px; height: auto; margin-bottom: 2px;">
        </div>
        
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <p><?php echo esc_html('Please configure the API and WooCommerce settings to sync data.'); ?></p>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success') : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php _e('Settings saved successfully!', 'text-domain'); ?></p>
            </div>
        <?php endif; ?>

        <form method="post">
            <?php
            // Output settings sections and their fields
            do_settings_sections('my-api-settings');
            
            // Output save settings button
            submit_button();
            ?>
        </form>
    </div>
    <?php
}
?>