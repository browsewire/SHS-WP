 <?php
include(plugin_dir_path(__FILE__) . 'function.php');
 // Corrected path
$product_slug = get_query_var('listing_slug'); // This gets the slug part of the URL

// Query the product using the slug
$product = get_page_by_path($product_slug, OBJECT, 'product'); 
$product_meta = get_post_meta($product->ID);
$terms = wp_get_post_terms($product->ID, 'product_cat'); 
$seo_title = RankMath\Post::get_meta('title', $product->ID);
$seo_description = RankMath\Post::get_meta('description', $product->ID);
if(!empty($seo_title)){
    $seotitle = $seo_title;
}else{
  $seotitle = $product->post_title;  
}
?>
<head>
<title><?php echo esc_html($product->post_title) . ' - Student Houses Segovia'; ?></title>
<!-- <meta property="og:title" content="<?php //echo esc_html($product->post_title) . ' - Student Houses Segovia'; ?>" /> -->
<meta property="og:title" content="<?php echo esc_html($seotitle); ?>" />
<meta property="og:description" content="<?php echo esc_html($seo_description); ?>" />
<meta name="twitter:title" content="<?php echo esc_html($seotitle); ?>" />

</head>

<?php
//add_filter('pre_get_document_title', 'custom_meta_title');

/*function custom_meta_title($title) {
    $product_slug = get_query_var('listing_slug'); // Get the product slug
    $product = get_page_by_path($product_slug, OBJECT, 'product'); // Fetch product by slug

    if ($product) {
        $title = get_the_title($product->ID); // Use product title
    } else {
        $title = 'Product Not Found';
    }

    return $title;
}*/
    // Check if the product is in the "apartment" category
    $is_apartment = false;
    foreach ($terms as $term) {
        if ($term->slug === 'apartment') {
            $is_apartment = true;
            break;
        }
    }

    if ($is_apartment) {
        // Include shs-apart-template.php directly
        
            include  plugin_dir_path(__FILE__) .'shs-apart-template.php';
        
    } else {
        // Include shs-listingnew-template.php directly
            include plugin_dir_path(__FILE__) .'shs-resi-template.php';
    }

    // Optionally exit to prevent loading the default template
    exit();


?>