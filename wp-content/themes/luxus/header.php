<?php
/**
 * Theme Header
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Luxus
 */

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KRKSX979');</script>
<!-- End Google Tag Manager -->
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RGV9Q9ZBRV"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RGV9Q9ZBRV');
</script>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KRKSX979"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?php wp_body_open(); ?>

<?php
	// Page Header
	$page_header = luxus_page_meta( '_page_header' );

	// Getting Custom Header IDs
    if ( post_type_exists( 'luxus_content_block' ) ) {
	
        // Get All Custom Header Ids
    	$custom_header_ids = get_posts(array(
            'post_type' => 'luxus_content_block',
            'post_status'    => 'publish',
            'fields'          => 'ids',
            'posts_per_page'  => -1,
            'meta_key'  => 'luxus_content_block_type',
            'meta_value'  => 'header',
        ));
    }

    // Header Breakpoint
	if ( class_exists('CSF') ) {
		$header_breakpoint_opt = luxus_options('mob-header-breakpoint');
		$header_breakpoint = !empty($header_breakpoint_opt) ? $header_breakpoint_opt : 1200;
	} else {
		$header_breakpoint = 1200;
	}

    // Theme Header
    echo '<header class="luxus-header theme-header" data-breakpoint="'.esc_attr($header_breakpoint).'">';

	    if ( !empty($page_header) ) {

			if ( post_type_exists('luxus_content_block') && in_array($page_header, $custom_header_ids) ) {

				echo '<div class="custom-header">';
						do_action( 'luxus_header' );
				echo '</div>';

			} else {

				get_template_part('template-parts/header/header', 'classic');

			}

		} else {

			$site_header = luxus_options('site-header');

			if ( post_type_exists('luxus_content_block') && in_array($site_header, $custom_header_ids) ) {

				echo '<div class="custom-header">';
						do_action('luxus_header');
				echo '</div>';

			} else {

				get_template_part('template-parts/header/header', 'classic');
				
			}
		}

	echo '</header>';
?>

<!-- Page Starts -->
<div id="page" class="site">