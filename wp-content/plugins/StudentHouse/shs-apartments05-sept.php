<?php
include(plugin_dir_path(__FILE__) . 'apartmentsync.php');
if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

// Custom table class for apartments
class Apartment_List_Table extends WP_List_Table {

    // Define table columns
    function get_columns() {
        $columns = array(
            'cb'            => '<input type="checkbox" />', // Checkbox for bulk actions
            'name'          => __('Apartment Name', 'student-house-plugin'),
            'location'      => __('Location', 'student-house-plugin'),
            'price'         => __('Price', 'student-house-plugin'),
            'date_added'    => __('Date Added', 'student-house-plugin'),
        );
        return $columns;
    }

    // Define sortable columns
    function get_sortable_columns() {
        $sortable_columns = array(
            'name'       => array('name', true),
            'price'      => array('price', false),
            'date_added' => array('date_added', false),
        );
        return $sortable_columns;
    }

    // Define bulk actions
    function get_bulk_actions() {
        $actions = array(
            'delete' => __('Delete', 'student-house-plugin')
        );
        return $actions;
    }

    // Process bulk actions
    function process_bulk_action() {
        if ('delete' === $this->current_action()) {
            // Handle the delete action here
            // Example: Delete selected apartments from the database
        }
    }

    // Prepare the table's items
    function prepare_items() {
        $this->_column_headers = array($this->get_columns(), array(), $this->get_sortable_columns());

        $this->process_bulk_action();

        // Example: Add search functionality
        $search = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';

        $this->items = $this->get_apartments_data($search);

        // Set pagination parameters
        $per_page = 10;
        $current_page = $this->get_pagenum();
        $total_items = count($this->items);

        $this->set_pagination_args(array(
            'total_items' => $total_items,
            'per_page'    => $per_page,
        ));

        // Paginate items
        $this->items = array_slice($this->items, (($current_page - 1) * $per_page), $per_page);
    }

    // Sample data (replace with actual data retrieval logic)
    function get_apartments_data($search = '') {
        $data = array(
            // Example data (replace with database query results)
            array('ID' => 1, 'name' => 'Apartment A', 'location' => 'Location A', 'price' => '1000', 'date_added' => '2024-01-01'),
            array('ID' => 2, 'name' => 'Apartment B', 'location' => 'Location B', 'price' => '1200', 'date_added' => '2024-02-01'),
            array('ID' => 3, 'name' => 'Apartment C', 'location' => 'Location C', 'price' => '1100', 'date_added' => '2024-03-01'),
        );

        // Filter by search query
        if (!empty($search)) {
            $data = array_filter($data, function ($item) use ($search) {
                return strpos(strtolower($item['name']), strtolower($search)) !== false;
            });
        }

        return $data;
    }

    // Render each column
    function column_default($item, $column_name) {
        switch ($column_name) {
            case 'name':
            case 'location':
            case 'price':
            case 'date_added':
                return $item[$column_name];
            default:
                return print_r($item, true); // Show the whole array for debugging purposes
        }
    }

    // Render checkbox column
    function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="id[]" value="%s" />',
            $item['ID']
        );
    }
}

// Render the Apartment Listing page
function shs_render_apartment_listing_page() {
    $apartment_list_table = new Apartment_List_Table();
    $apartment_list_table->prepare_items();
    if (isset($_POST['wc_apartment_sync'])) {
        wc_apartment_sync_create_products();
        echo '<div class="updated"><p>Apartment Sync Completed.</p></div>';
    }

    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Apartment Listing', 'student-house-plugin'); ?></h1>
        <?php

            echo '<form method="post" action="">';
            echo '<input type="submit" name="wc_apartment_sync" class="button button-primary" value="Run Sync Now">';
            echo '</form>';
            


        ?>
        <form method="post">
            <?php
            $apartment_list_table->search_box(__('Search Apartments', 'student-house-plugin'), 'search_id');
            $apartment_list_table->display();
            ?>
        </form>
    </div>
    <?php
}


    