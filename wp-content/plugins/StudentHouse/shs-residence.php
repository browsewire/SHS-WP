<?php
include(plugin_dir_path(__FILE__) . 'residencesync.php');
if (!class_exists('WP_List_Table')) {
    require_once(ABSPATH . 'wp-admin/includes/class-wp-list-table.php');
}

// Custom table class for apartments (WooCommerce Products)
class Residence_List_Table extends WP_List_Table {

    // Define table columns
    function get_columns() {
        $columns = array(
            'cb'            => '<input type="checkbox" />', // Checkbox for bulk actions
            'name'          => __('Residence Name', 'student-house-plugin'),
            'residence_type'      => __('Residence Type', 'student-house-plugin'),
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

    // Fetch data from WooCommerce products
    function get_apartments_data($search = '') {
        $woocommerce = wc_apartment_sync_get_client(); // Assuming `wc_apartment_sync_get_client()` is defined elsewhere to get the WooCommerce client
        // Set category slug
        $category_slug = 'residence';

        // Check if the category exists
        $category = get_term_by('slug', $category_slug, 'product_cat');
        $category_id = ($category) ? $category->term_id : null;


        $query_args = array(
            'per_page' => 100, // Fetch 100 products
            'status'   => 'publish', // Only published products
            'type'     => 'variable',  // Only simple products
            'category' => $category_id,
            
        );

        if (!empty($search)) {
            $query_args['search'] = $search; // Add search functionality
        }

        try {
            $products = $woocommerce->get('products', $query_args); // Get products from WooCommerce API
           
            $data = array();

            foreach ($products as $product) {
               
                // Assuming location is stored as a meta field, otherwise modify as needed
                $location = '';
                foreach ($product->meta_data as $meta) {
                    if ($meta->key == 'residence_type') {
                        $location = $meta->value;
                        break;
                    }
                }

                $data[] = array(
                    'ID'         => $product->id,
                    'name'       => $product->name,
                    'residence_type'   => $location,
                    'price'      => $product->price,
                    'date_added' => date('Y-m-d', strtotime($product->date_created)),
                );
            }

            return $data;

        } catch (Exception $e) {
            error_log('Error fetching WooCommerce products: ' . $e->getMessage());
            return array();
        }
    }

    // Render each column
    function column_default($item, $column_name) {
        switch ($column_name) {
            case 'name':
            case 'residence_type':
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
function shs_render_residence_listing_page() {
    $apartment_list_table = new Residence_List_Table();
    $apartment_list_table->prepare_items();
    if (isset($_POST['wc_apartment_sync'])) {
        wc_residence_sync_create_products();
        echo '<div class="updated"><p>Residence Sync Completed.</p></div>';
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Residence Listing', 'student-house-plugin'); ?></h1>
        <?php
            echo '<form method="post" action="" style="float: inline-start; margin-top: 10px;">';
            echo '<input type="submit" name="wc_apartment_sync" class="button button-primary" value="Residence Import">';
            echo '</form>';
        ?>
        <form method="post">
            <?php
            $apartment_list_table->search_box(__('Search Residence', 'student-house-plugin'), 'search_id');
            $apartment_list_table->display();
            ?>
        </form>
    </div>
    <?php
}
?>
