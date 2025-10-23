<?php 
// Ensure correct title is set
/*add_action('wp_head', 'shs_dynamic_title');

function shs_dynamic_title() {
    $product_slug = get_query_var('listing_slug');
    $product = get_page_by_path($product_slug, OBJECT, 'product');

    if ($product) {
        echo '<title>' . esc_html($product->post_title) . ' - Student Houses Segovia</title>';
    }
}*/
get_header(); 
remove_action('wp_head', 'rank_math_opengraph', 5);
//include(plugin_dir_path(__FILE__) . 'function.php');
 // Corrected path
 $product_slug = get_query_var('listing_slug'); // This gets the slug part of the URL

// Query the product using the slug
$product = get_page_by_path($product_slug, OBJECT, 'product'); 
  //wp_title($product->post_title); 
  // Set the title dynamically
if ($product) {
    // Set the title dynamically using JavaScript
    ?>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Set the document title to the product title
             document.title = <?php echo json_encode(get_the_title($product->ID) . ' - Student Houses Segovia'); ?>;
        });
    </script>
    <?php
} else {
    // Optional: Handle product not found case
    ?>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            document.title = 'Product Not Found';
        });
    </script>
    <?php
}

/**/



/**/


//echo '<pre>';
//print_r($product);
$product_meta = get_post_meta($product->ID);
 $videos_meta = get_post_meta($product->ID, 'videos', true);
 //print_r($product_meta);

// Unserialize the data (if not already unserialized)
$videos = maybe_unserialize($videos_meta);
//print_r($product_meta);
        // Get attached media
        $attachments = get_attached_media('', $product->ID);
       // print_r($attachments);
//echo '</pre>';
        $slot_detail = get_slot_detail();
        /*echo '<pre>';
        print_r($data);
        echo '</pre>';*/
         $responseBody = wp_remote_retrieve_body($slot_detail);
    $data = json_decode($responseBody, true);
        $slotIds  = get_post_meta($product->ID, 'slots_taken'); 

        /*update code*/
        if(!empty($slotIds)){
        //  $decodedData = json_decode($slotIds[0], true);
          $decodedData = $slotIds[0];


          // Filter and extract slots with booking_status = 'Available'
          $availableSlots = array_filter($decodedData, function ($item) {
                return $item['booking_status'] === 'Available';
            });

            $slotIds = array_column($availableSlots, 'slot');

            // Filter the $dataArray['data'] based on the extracted slot IDs
            $slotDetails = array_filter($data['data'], function ($item) use ($slotIds) {
                return in_array($item['id'], $slotIds);
            });

        }
        else{
          $slotDetails = [];
        }

// Print the result
//print_r($filteredData);

// Print the result
//print_r($availableSlots);

        /*update code*/
        
        $booking_status  = get_post_meta($product->ID, 'booking_status');
        //print_r($slots_taken);

        // Filter the slots by the slotIds array
        $filteredSlots = array_filter($data['data'], function($slot) use ($slotIds) {
            return in_array($slot['id'], $slotIds);
        });

        // Get both the id and slot
        $slotData = array_map(function($slot) {
            return [
                'id' => $slot['id'],
                'slot' => $slot['slot']
            ];
        }, $filteredSlots);
       // echo 'bookingmy';
        $booking_status = get_post_meta($product->ID, 'booking_status', true);
       // echo $booking_status;

       /* if($booking_status === 'Available' || $booking_status === 'available'){
          $slotDetails = $slotData;
        }else{
          $slotDetails = [];
        }*/

        // Output the slot details
        //print_r($slotDetails);

        // Output the slot names
       // print_r($slotNames);

?>


  <head>
    <meta charset="UTF-8" >
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <!-- <title><?php //echo esc_html(get_the_title($product->ID)); ?></title> -->
    <link
      rel="shortcut icon"
      href="assets/img/favicon.png"
      type="image/x-icon"
    >
  <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/font-icons.css'; ?>">

    <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/nice-select2.css';?>" >
    <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/animate.css';?>" >
    <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/swiper-bundle.min.css';?>" >
    <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/glightbox.css';?>" >
    <link rel="stylesheet" href="<?php echo plugin_dir_url( __FILE__ ) . 'assets/css/style.css';?>" >
  </head>
  <style type="text/css">
    .content_wrap{
      width: 100%;
    }
    .menu-right a.right-btn {
    vertical-align: top;
}
.classic-header-inner .menu-right .right-btn {
    padding: 5px 20px !important;
}

  </style>
  
    <!-- header area start -->
    
    <!-- header area start -->
    <!-- main body start -->
    <main>

      <!-- banner section -->
       <!-- <section>
       
        <div
          class="w-full bg-no-repeat bg-cover bg-center relative z-0 after:w-full after:h-full after:absolute after:top-0 after:left-0 after:bg-white after:bg-opacity-30 after:-z-1"
        >
          <div class="container py-110px">
            <ul
              class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pt-4"
            >
              <li class="home relative leading-1.8 lg:leading-1.8">
                <a href="index.html"
                  ><i class="fas fa-home text-secondary-color"></i> Home</a
                >
              </li>
              <li class="leading-1.8 lg:leading-1.8 text-heading-color">
                Property details
              </li>
            </ul>
          </div>
        </div>
      </section>  -->
      

      
      <!---->
    
<script>
 let slideIndex = 1;

document.addEventListener("DOMContentLoaded", function () {
  showSlides(slideIndex); // Initialize on DOM load
});

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  let i;
  let slides = document.getElementsByClassName("shs-mySlides");
  let dots = document.getElementsByClassName("shs-dot");

  if (n > slides.length) { slideIndex = 1; }
  if (n < 1) { slideIndex = slides.length; }

  // Hide all slides
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";
  }

  // Remove active class from all dots
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" shs-active", "");
  }

  // Show the current slide and activate the dot
  slides[slideIndex - 1].style.display = "block";
  dots[slideIndex - 1].className += " shs-active";
}

</script>
<style>
    

   

    /* Slideshow container (Full width) */
    .shs-slideshow-container {
      width: 100%;
      position: relative;
      margin: auto;
      overflow: hidden;
    }
    .shs-mySlides {
          display: none;
          width: 100%; /* Ensure slides take full width */
        }
        
        .shs-mySlides:first-child {
          display: block; /* Ensure the first slide is visible by default */
        }

    /* Next & previous buttons */
    .shs-prev, .shs-next {
      cursor: pointer;
      position: absolute;
      top: 50%;
      width: auto;
      padding: 16px;
      margin-top: -22px;
      color: white;
      font-weight: bold;
      font-size: 18px;
      transition: 0.6s ease;
      border-radius: 0 3px 3px 0;
      user-select: none;
    }

    /* Position the "next button" to the right */
    .shs-next {
      right: 0;
      border-radius: 3px 0 0 3px;
    }

    /* On hover, add a black background color with some opacity */
    .shs-prev:hover, .shs-next:hover {
      background-color: rgba(0, 0, 0, 0.8);
    }

    /* Caption text */
    .shs-text {
      color: #f2f2f2;
      font-size: 15px;
      padding: 8px 12px;
      position: absolute;
      bottom: 8px;
      width: 100%;
      text-align: center;
    }

    /* Number text (1/3, etc.) */
    .shs-numbertext {
      color: #f2f2f2;
      font-size: 12px;
      padding: 8px 12px;
      position: absolute;
      top: 0;
    }

    /* The dots (bullets/indicators) */
    .shs-dot {
      cursor: pointer;
      height: 15px;
      width: 15px;
      margin: 0 2px;
      background-color: #bbb;
      border-radius: 50%;
      display: inline-block;
      transition: background-color 0.6s ease;
    }

    .shs-active, .shs-dot:hover {
      background-color: #717171;
    }
    .bath_shs{
width: 100% ;
}

    /* Fading animation */
    .shs-fade {
      animation-name: shs-fade;
      animation-duration: 1.5s;
    }

    @keyframes shs-fade {
      from { opacity: 0.4; }
      to { opacity: 1; }
    }

    /* On smaller screens, decrease text size */
    @media only screen and (max-width: 300px) {
      .shs-prev, .shs-next, .shs-text { font-size: 11px; }
    }
    @media only screen and (max-width: 600px) {
  .sh_mob .py-5{
    padding-top: 2px !important; 
    padding-bottom: 2px !important;
  }
  .sh_mob{
    padding-top: 2px !important; 
    padding-bottom: 2px !important;
  }
  ul.breadcrumb.flex.gap-30px.items-center.text-sm.lg\:text-base.font-bold.pb-1.pt-1 {
    font-size: 12px;
}
.bath_shs{
width: auto ;
}
}
.breadcrumb .home::after{
content: none !important;
}

  </style>




      <!-- product details section -->
      <section>
        <div class="container modal-container property-tab pt-10px pb-10">
          <ul
              class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pb-1 pt-1"
            >
              <li class="home relative leading-1.8 lg:leading-1.8">
                <a href="<?php echo home_url('/apartments/'); ?>"
                  ><i class="fa fa-arrow-left text-secondary-color"></i> Back To Apartments</a
                >
              </li>
              
            </ul>
          <!-- <ul
              class="breadcrumb flex gap-30px items-center text-sm lg:text-base font-bold pb-1 pt-1"
            >
              <li class="home relative leading-1.8 lg:leading-1.8">
                <a href="<?php echo home_url(); ?>"
                  ><i class="fas fa-home text-secondary-color"></i> </a
                >
              </li>
              <li class="home relative leading-1.8 lg:leading-1.8">
                <a href="<?php echo home_url('/listing/'); ?>">Listing</a>

              </li>
              <li class="leading-1.8 lg:leading-1.8 text-heading-color">
                <?php echo $product->post_title; ?>
              </li>
            </ul> -->
            <!---->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px">
                <div class="lg:col-start-1 lg:col-span-8">
                    <div class="shs-slideshow-container">
                          <?php
                              $gallery_image_ids = get_post_meta($product->ID, '_product_image_gallery', true);
                        
                              if ($gallery_image_ids) {
                                  $gallery_image_ids = explode(',', $gallery_image_ids);
                                  foreach ($gallery_image_ids as $image_id) {
                                      $gallery_image_url = wp_get_attachment_url($image_id);
                              ?>
                              <div class="shs-mySlides shs-fade">
                                <div class="shs-numbertext"></div>
                                <img src="<?php echo esc_url($gallery_image_url); ?>" style="width:100%; pointer-events: none; vertical-align: middle;">
                                <!--<div class="shs-text">Caption Text</div>-->
                              </div>
                              
                              
                               <?php } } ?>
                                <a class="shs-prev" onclick="plusSlides(-1)">❮</a>
                                <a class="shs-next" onclick="plusSlides(1)">❯</a>
                          
                          
                                  </div>
                                  <div style="text-align:center; display:none;" >
                                          <span class="shs-dot" onclick="currentSlide(1)"></span> 
                                          <span class="shs-dot" onclick="currentSlide(2)"></span> 
                                          <span class="shs-dot" onclick="currentSlide(3)"></span> 
                                        </div>
                    
                </div>
                    
                <div class="lg:col-start-9 lg:col-span-4 pt-60px lg:pt-0">
                    <div class="shs_box_layout">
                    
                  <ul
                class="flex flex-wrap gap-x-15px md:gap-x-35px gap-y-15px items-center mb-30px"
              >
                <li>
                  <ul class="flex gap-x-15px md:gap-x-30px items-center">
                    <li>
                      <a
                        class="shs_type_cl text-xs md:text-sm uppercase text-white px-15px pt-5px pb-0.5 bg-secondary-color hover:bg-primary-color hover:text-white font-semibold"
                        href="#"
                        ><span class="leading-1.8 md:leading-1.8"
                          ><?php echo $product_meta['apartment_type'][0]; ?></span
                        ></a
                      >
                    </li>
                    <li>
                      <a
                        class="shs_st_cl text-xs md:text-sm uppercase text-white px-15px pt-5px pb-0.5 font-semibold hover:text-white"
                        href="#"
                        ><span class="leading-1.8 md:leading-1.8"
                          ><?php 
                          if(!empty($slotDetails)){
                            echo "Available";

                          }else{
                            echo "Unavailable";

                          }
                          // echo $booking_status = get_post_meta($product->ID, 'booking_status', true); ?></span
                        ></a
                      >
                    </li>
                  </ul>
                </li>
                
              </ul>
                <h4
                  class="text-2xl md:text-26px lg:text-3xl xl:text-4xl font-bold text-heading-color mb-15px"
                >
                  <span class="leading-1.3 lg:leading-1.3 xl:leading-1.3"
                    ><?php echo $product->post_title ?></span
                  >
                </h4>
                <p class="text-sm">
                  <span class="leading-1.8"
                    ><i class="flaticon-pin text-secondary-color"></i><?php 
            $address = get_post_meta($product->ID, 'address', true);
            echo $address['city']; 

             ?>
            </span
                  >
                </p>
                </div>
                            <div
                        class="shs_box_layout px-5 pt-35px pb-10 xl:pl-35px xl:pr-30px mb-10 border-2 border-border-color-11"
                      >
                        <h4 class="text-lg font-semibold text-heading-color mb-25px">
                          <span
                            class="leading-1.3 pl-10px border-l-2 border-secondary-color"
                            ><?php echo wc_price($product_meta['_regular_price'][0]); ?> /month</span
                          >
                        </h4>
        
                        <form action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                          <div class="grid gap-30px mb-10">
                              <!-- Custom Field -->
                              <div class="relative">
                                  <!-- <label for="custom-field"><?php// _e( "Custom Field", "your-text-domain" ); ?></label>
                                  <input type="text" name="custom_field" id="custom-field" required> -->
                                  <label for="custom-field"><?php _e( "Select a Date Range", "your-text-domain" ); ?></label>
                                 
                               <select name="booking_slot" id="booking-slot" class="text-paragraph-color px-5 py-15px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color" required>
                                <option value="">Select Slot </option>
                                <?php if (!empty($slotDetails)): ?>
                                    <?php foreach ($slotDetails as $slot): ?>
                                        <option value="<?php echo esc_attr($slot['slot']); ?>">
                                            <?php echo esc_html($slot['slot']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>No slots available</option>
                                <?php endif; ?>
                            </select>
        
                              </div>
                          </div>
                          
                          <!-- Hidden Field for Product ID -->
                          <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->ID ); ?>">
        
                          <!-- Submit Button -->
                          <div>
                              <button type="submit" class="button"><?php _e( 'Book Now', 'your-text-domain' ); ?></button>
                          </div>
                      </form>
        
                      </div>
                        
                </div>
                
            </div>
            
            
            <!---->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-30px">
            <!-- details body -->
            <div class="lg:col-start-1 lg:col-span-8">
              <!--  top -->
              

              <!-- main -->
              <div>
                <div class="shs_box_layout" style="display:none">
                    
                  <ul
                class="flex flex-wrap gap-x-15px md:gap-x-35px gap-y-15px items-center mb-30px"
              >
                <li>
                  <ul class="flex gap-x-15px md:gap-x-30px items-center">
                    <li>
                      <a
                        class="shs_type_cl text-xs md:text-sm uppercase text-white px-15px pt-5px pb-0.5 bg-secondary-color hover:bg-primary-color hover:text-white font-semibold"
                        href="#"
                        ><span class="leading-1.8 md:leading-1.8"
                          ><?php echo $product_meta['apartment_type'][0]; ?></span
                        ></a
                      >
                    </li>
                    <li>
                      <a
                        class="shs_st_cl text-xs md:text-sm uppercase text-white px-15px pt-5px pb-0.5 font-semibold hover:text-white"
                        href="#"
                        ><span class="leading-1.8 md:leading-1.8"
                          ><?php
                          if(!empty($slotDetails)){
                            echo "Available";

                          }else{
                            echo "Unavailable";

                          }
                          // echo $booking_status = get_post_meta($product->ID, 'booking_status', true); ?></span
                        ></a
                      >
                    </li>
                  </ul>
                </li>
                
              </ul>
                <h4
                  class="text-2xl md:text-26px lg:text-3xl xl:text-4xl font-bold text-heading-color mb-15px"
                >
                  <span class="leading-1.3 lg:leading-1.3 xl:leading-1.3"
                    ><?php echo $product->post_title ?></span
                  >
                </h4>
                <p class="text-sm">
                  <span class="leading-1.8"
                    ><i class="flaticon-pin text-secondary-color"></i><?php 
            $address = get_post_meta($product->ID, 'address', true);
            echo $address['city']; 

             ?>
            </span
                  >
                </p>
                </div>
                <!-- Description -->
                <div class="shs_box_layout">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Description
                </h4>
                <p class="text-sm lg:text-base my-5">
                  <?php echo $product->post_content; ?>
                 <!--  <span class="leading-1.8 lg:leading-1.8"
                    ></span
                  > -->
                </p>
              </div>

                
                <!-- Property Detail -->
                <div class="shs_box_layout">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Property Detail
                </h4>
                <div class="flex flex-col md:flex-row bg-section-bg-1 mb-60px">
                  <ul
                    class="sh_mob px-30px md:px-50px py-5 md:pt-30px md:pb-10 md:border-r md:border-border-color-7"
                  >
                    <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Property ID:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"> <?php 
                        $productsku = wc_get_product($product->ID);
                        $app_product_id = $productsku->get_sku();
                        $modified_id = preg_replace("/^(apartment-|residence-)/i", "", $app_product_id);
                        echo $modified_id; ?></span>
                      </p>
                    </li>
                    
                    <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Rooms:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"> <?php echo $product_meta['rooms'][0]; ?></span>
                      </p>
                    </li>
                    
                    <!-- <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Year built:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"> 1992</span>
                      </p>
                    </li> -->
                  </ul>
                  <ul
                    class="sh_mob px-30px md:px-50px py-5 md:pt-30px md:pb-10 md:border-r md:border-border-color-7"
                  >
                    <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Price:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"><?php echo wc_price($product_meta['_regular_price'][0]); ?> /month</span>
                      </p>
                    </li>
                    <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0 bath_shs"
                        >Baths:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"> <?php echo $product_meta['bathrooms'][0]; ?></span>
                      </p>
                    </li>
                    
                  </ul>
                  <ul class="sh_mob px-30px md:px-50px py-5 md:pt-30px md:pb-10">
                      <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Size:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8">
                           <?php echo $product_meta['size'][0]; ?>m2</span
                        >
                      </p>
                    </li>
                    <!-- <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Lot Area:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"> HZ29</span>
                      </p>
                    </li> -->
                    <!-- <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Lot dimensions:
                      </span>
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8">
                          120 m2</span
                        >
                      </p>
                    </li> -->
                    <!-- <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Living Rooms:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8"><?php //echo $product_meta['living_room'][0]; ?></span>
                      </p>
                    </li> -->
                   
                    <li class="text-sm mt-4 font-semibold">
                      <span
                        class="leading-1.8 min-w-[110px] inline-block flex-shrink-0"
                        >Neighborhood:</span
                      >
                      <p
                        class="text-sm lg:text-base inline-block text-heading-color"
                      >
                        <span class="leading-1.8 lg:leading-1.8">
                          <?php echo $product_meta['neighborhood'][0]; ?>
                           <?php //if(!empty($slotDetails)){
                          //  echo "Available";

                         // }else{
                         //   echo "Unavailable";

                         // } ?></span
                        >
                      </p>
                    </li>
                  </ul>
                </div>
              </div>
                <!-- Facts and Features-->
                <div class="shs_box_layout" style="display:none;">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Facts and Features
                </h4>

                <ul class="flex flex-wrap mb-45px">
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Living Room</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Garage</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Dining Area</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Bedroom</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Bathroom</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Gym Area</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Garden</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                  <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                    <div
                      class="w-10 h-10 flex items-center justify-center flex-shrink-0 bg-section-bg-5"
                    >
                      <i
                        class="flaticon-double-bed text-22px text-secondary-color"
                      ></i>
                    </div>
                    <div>
                      <h6 class="text-sm text-heading-color font-normal mb-0.5">
                        <span class="leading-1.3"> Parking</span>
                      </h6>
                      <p class="text-[12.25px] lg:text-sm">
                        <span class="lg:leading-1.8"> 20 x 16 sq feet </span>
                      </p>
                    </div>
                  </li>
                </ul>
              </div>
                <!-- Gallery -->
                <div class="shs_box_layout" style="display: none;">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  From Our Gallery
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-30px mb-60px">
                  <div class="md:cols-start-1 md:col-span-1 leading-1">
                    <a
                      href="assets/img/others/14.jpg"
                      class="glightbox w-full leading-1 md:h-full"
                    >
                      <img
                        src="./assets/img/others/14.jpg"
                        alt=""
                        class="w-full md:h-full"
                      >
                    </a>
                  </div>

                  <div
                    class="md:cols-start-1 md:col-span-1 md:row-start-2 md:row-sapn-1 leading-1"
                  >
                    <a
                      href="assets/img/others/15.jpg"
                      class="glightbox w-full leading-1"
                    >
                      <img
                        src="./assets/img/others/15.jpg"
                        alt=""
                        class="w-full"
                      >
                    </a>
                  </div>
                  <div
                    class="md:cols-start-2 md:col-span-1 md:row-start-1 md:row-span-2 leading-1"
                  >
                    <a
                      href="assets/img/others/16.jpg"
                      class="glightbox w-full leading-1 md:h-full"
                      data-width="56vh"
                    >
                      <img
                        src="./assets/img/others/16.jpg"
                        alt=""
                        class="w-full md:h-full"
                      >
                    </a>
                  </div>
                </div>
              </div>

                <!-- Amenities -->
                <div class="shs_box_layout">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Amenities
                </h4>
                <div>
                <ul class="flex flex-wrap mb-45px">
                  <?php $features = unserialize($product_meta['features'][0]);?>

                    <?php if (!empty($features)): ?>
                        <?php foreach ($features as $feature_name => $is_available): ?>
                            <?php if ($is_available): ?>
                                <li class="text-sm pt-4 pb-10px pr-6 flex items-center gap-4">
                                  <div class="w-10 h-10 flex items-center justify-center flex-shrink-0">
                                   <!-- <i class="flaticon-secure text-22px shs_color"></i>-->
                                    <img  src="<?php echo esc_url($is_available); ?>" alt="<?php echo esc_attr($feature_name); ?>"  />
                                  </div>
                                  <div>
                                      <h6 class="text-sm text-heading-color font-normal mb-0.5 shs_text">
                                        <span class="leading-1.3">  <?php echo esc_html($feature_name); ?></span>
                                      </h6>
                                      
                                    </div>
                                    
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-sm font-bold">No features available.</li>
                    <?php endif; ?>
                </ul>
                
                </div>
              </div>
               

                <!-- Floor Plans -->
                <div class="shs_box_layout">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Other Details
                </h4>
                <div class="tab plan-tab mb-60px">
                  <div
                    class="tab-links flex flex-wrap items-center gap-x-5 lg:gap-x-30px xl:gap-x-50px gap-y-10px text-sm lg:text-lg xl:text-xl text-heading-color mb-50px"
                  >
                    <span
                      class="active p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%"
                    >
                      Notes
                    </span>

                    <span
                      class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%"
                    >
                      Rules
                    </span>

                    <span
                      class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%"
                    >
                      Payment Terms
                    </span>

                   <!-- <span
                      class="p-1px border-b-2 border-transparent font-semibold relative leading-1.2 after:w-10px after:h-10px after:border-3px after:border-white after:bg-transparent after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:translate-y-1/2 after:z-10 after:rounded-100%"
                    >
                      Landlord Conditions
                    </span>-->
                  </div>

                  <div class="tab-contents tabshs">
                    <!-- content 1 -->
                    <div>
                      <div
                        class="grid grid-cols-1 gap-x-30px gap-y-1px"
                      >


                         <!--  <p class="text-sm lg:text-base">
                            <span class="leading-1.8"
                              > -->
                              <?php //echo esc_html(strip_tags($product_meta['notes'][0])); 
                              echo wp_kses_post($product_meta['notes'][0]);

                            ?>
                            <!-- </span
                            >
                          </p> -->
                        <!-- <div class="lg:col-start-1 lg:col-span-7">
                          <img
                            src="./assets/img/others/10.png"
                            class="w-full"
                            alt="#"
                          >
                        </div> -->
                        
                      </div>
                      
                    </div>
                    <!-- content 2 -->
                    <div class="hidden opacity-0">
                      <div
                        class="grid grid-cols-1 gap-x-30px gap-y-1px"
                      >
                      <?php //echo esc_html(strip_tags($product_meta['rules'][0]));
                              echo wp_kses_post($product_meta['rules'][0]);
                               ?>
                         <!--  <p class="text-sm lg:text-base">
                            <span class="leading-1.8"
                              ></span
                            >
                          </p> -->
                        <!-- <div class="lg:col-start-1 lg:col-span-7">
                          <img
                            src="./assets/img/others/10.png"
                            class="w-full"
                            alt="#"
                          >
                        </div> -->
                        
                      </div>
                    </div>
                    <!-- content 3 -->
                    <div class="hidden opacity-0">
                      
                      <div
                        class="grid grid-cols-1 gap-x-30px gap-y-1px"
                      >
                      <?php //echo esc_html(strip_tags($product_meta['payment_terms'][0]));
                                echo wp_kses_post($product_meta['payment_terms'][0]);
                            ?>
                          <!-- <p class="text-sm lg:text-base">
                            <span class="leading-1.8"
                              ></span
                            >
                          </p> -->
                        <!-- <div class="lg:col-start-1 lg:col-span-7">
                          <img
                            src="./assets/img/others/10.png"
                            class="w-full"
                            alt="#"
                          >
                        </div> -->
                        
                      </div>
                    </div>
                    <!-- content 4 -->
                   <!-- <div class="hidden opacity-0">
                      
                      <div
                        class="grid grid-cols-1 gap-x-30px gap-y-1px"
                      >
                      <?php 
                             // if(!empty($product_meta['landlord_conditions'][0])){

                             // echo esc_html(strip_tags($product_meta['landlord_conditions'][0])); 
                              // echo wp_kses_post($product_meta['landlord_conditions'][0]);
                           // }else{
                           //   echo "Empty";
                           // }

                            ?>
                          
                        
                      </div>
                    </div>-->
                  </div>
                </div>
              </div>

               <!-- Location -->
                <div class="shs_box_layout" style="display: none;">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Location
                </h4>
                <div class="h-360px mb-60px">
                  <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9334.271551495209!2d-73.97198251485975!3d40.668170674982946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25b0456b5a2e7%3A0x68bdf865dda0b669!2sBrooklyn%20Botanic%20Garden%20Shop!5e0!3m2!1sen!2sbd!4v1590597267201!5m2!1sen!2sbd"
                 
                   style="height:100%;width:100%;border:0px;"
                   
                    allowfullscreen=""
                    aria-hidden="false"
                    tabindex="0"
                  ></iframe>

                </div>
              </div>
                <!-- Property Video -->
                
                <?php
               // $videos_meta = get_post_meta($product->ID, 'videos', true);
                    // Check if the array contains valid data
                        if (!empty($videos_meta) ) {
                            //$video_url = $videos[0];
                            //$thumbnail_url = get_the_post_thumbnail_url($product->ID, 'full');

                            /*echo '<a href="' . esc_url($video_url) . '" target="_blank">Watch Video</a>';*/
                       
//} ?>

<div class="shs_box_layout">
                <h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Property Video
                </h4>
                <?php foreach ($videos_meta as $video) { ?>
                 
               
                
                <div class="h-360px mb-60px">
                      
                      <iframe width="100%" height="300" src="<?php echo $video; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                    <!-- <video width="300" controls>
                      <source src="<?php //echo $video; ?>" >
                    </video> -->
                    </div>
                   <?php  }?>
                  
                  
                  
                </div>
                <?php  }  ?>
                <!-- Customer Reviews -->
                <!--<h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Customer Reviews
                </h4>-->
                <?php
                /*$args = array(
                      'post_id' => $product->ID, // The ID of the product
                      'status'  => 'approve',   // Only show approved comments (reviews)
                      'post_type' => 'product', // Only get reviews for WooCommerce products
                  );

                  $reviews = get_comments($args);
                  if ($reviews) {
                    foreach ($reviews as $review) {
                        echo '<h3>' . esc_html($review->comment_author) . '</h3>';
                        echo '<p>' . esc_html($review->comment_content) . '</p>';
                        echo '<p>Rating: ' . get_comment_meta($review->comment_ID, 'rating', true) . '/5</p>';
                    }
                } else {
                    echo 'No reviews yet.';
                }*/

                ?>
                <div style="display:none;">
                  <ul class="text-xs text-ratings flex items-center">
                    <li class="pt-2">
                      <a href="#"><i class="fas fa-star"></i></a>
                    </li>
                    <li class="pt-2">
                      <a href="#"><i class="fas fa-star"></i></a>
                    </li>
                    <li class="pt-2">
                      <a href="#"><i class="fas fa-star"></i></a>
                    </li>
                    <li class="pt-2">
                      <a href="#"><i class="fas fa-star-half-alt"></i></a>
                    </li>
                    <li class="pt-2">
                      <a href="#"><i class="far fa-star"></i></a>
                    </li>
                    <li class="pt-2"><a href="#"> ( 95 Reviews )</a></li>
                  </ul>
                </div>
                <hr
                  class="my-50px border-t border-border-color-11 opacity-40"
                >
                <!-- reviews -->
                <ul class="mb-20px" style="display:none;">
                  <li
                    class="flex flex-col md:flex-row gap-x-30px gap-y-5 pb-30px"
                  >
                    <div class="flex-shrink-0">
                      <img
                        src="./assets/img/testimonial/1.jpg"
                        alt=""
                        class="w-20 h-20 md:w-100px md:h-100px rounded-100%"
                      >
                    </div>
                    <div class="relative">
                      <h4
                        class="text-lg text-heading-color font-semibold mb-5px"
                      >
                        <a href="#" class="leading-1.3">Adam Smit</a>
                      </h4>
                      <div>
                        <ul
                          class="text-xs text-ratings flex items-center pt-22px md:pt-0 mb-10px"
                        >
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star-half-alt"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="far fa-star"></i></a>
                          </li>
                        </ul>
                      </div>
                      <p class="text-sm mb-5 md:mb-0">
                        <span class="leading-1.8"
                          >Lorem ipsum dolor sit amet, consectetur adipisicing
                          elit. Doloribus, omnis fugit corporis iste magnam
                          ratione.</span
                        >
                      </p>
                      <p
                        class="text-xs md:text-sm mb-5 md:mb-0 font-bold h-10 px-25px border-2 border-border-color-11 hover:border-secondary-color transition-all duration-300 text-nowrap md:absolute md:top-0 md:right-0 rounded-[25px] box-border md:box-border inline-block"
                      >
                        <span class="leading-9 md:leading-9"
                          >September 3, 2024</span
                        >
                      </p>
                    </div>
                  </li>
                  <li
                    class="flex flex-col md:flex-row gap-x-30px gap-y-5 py-30px border-t border-border-color-12"
                  >
                    <div class="flex-shrink-0">
                      <img
                        src="./assets/img/testimonial/3.jpg"
                        alt=""
                        class="w-20 h-20 md:w-100px md:h-100px rounded-100%"
                      >
                    </div>
                    <div class="relative">
                      <h4
                        class="text-lg text-heading-color font-semibold mb-5px"
                      >
                        <a href="#" class="leading-1.3">Jhone Doe</a>
                      </h4>
                      <div>
                        <ul
                          class="text-xs text-ratings flex items-center pt-22px md:pt-0 mb-10px"
                        >
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star-half-alt"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="far fa-star"></i></a>
                          </li>
                        </ul>
                      </div>
                      <p class="text-sm mb-5 md:mb-0">
                        <span class="leading-1.8"
                          >Lorem ipsum dolor sit amet, consectetur adipisicing
                          elit. Doloribus, omnis fugit corporis iste magnam
                          ratione.</span
                        >
                      </p>
                      <p
                        class="text-xs md:text-sm mb-5 md:mb-0 font-bold h-10 px-25px border-2 border-border-color-11 hover:border-secondary-color transition-all duration-300 text-nowrap md:absolute md:top-0 md:right-0 rounded-[25px] box-border md:box-border inline-block"
                      >
                        <span class="leading-9 md:leading-9"
                          >September 3, 2024</span
                        >
                      </p>
                    </div>
                  </li>
                  <li
                    class="flex flex-col md:flex-row gap-x-30px gap-y-5 py-30px border-t border-border-color-12"
                  >
                    <div class="flex-shrink-0">
                      <img
                        src="./assets/img/testimonial/2.jpg"
                        alt=""
                        class="w-20 h-20 md:w-100px md:h-100px rounded-100%"
                      >
                    </div>
                    <div class="relative">
                      <h4
                        class="text-lg text-heading-color font-semibold mb-5px"
                      >
                        <a href="#" class="leading-1.3">Arnold Jack</a>
                      </h4>
                      <div>
                        <ul
                          class="text-xs text-ratings flex items-center pt-22px md:pt-0 mb-10px"
                        >
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="fas fa-star-half-alt"></i></a>
                          </li>
                          <li class="pt-2">
                            <a href="#"><i class="far fa-star"></i></a>
                          </li>
                        </ul>
                      </div>
                      <p class="text-sm mb-5 md:mb-0">
                        <span class="leading-1.8"
                          >Lorem ipsum dolor sit amet, consectetur adipisicing
                          elit. Doloribus, omnis fugit corporis iste magnam
                          ratione.</span
                        >
                      </p>
                      <p
                        class="text-xs md:text-sm mb-5 md:mb-0 font-bold h-10 px-25px border-2 border-border-color-11 hover:border-secondary-color transition-all duration-300 text-nowrap md:absolute md:top-0 md:right-0 rounded-[25px] box-border md:box-border inline-block"
                      >
                        <span class="leading-9 md:leading-9"
                          >September 3, 2024</span
                        >
                      </p>
                    </div>
                  </li>
                </ul>

                <!-- add reviews -->
                <form style="display:none;"
                  class="form-primary bg-white-5 shadow-box-shadow-2 px-25px pt-10 pb-50px md:p-50px md:pt-10 mt-5 mb-60px"
                >
                  <h4
                    class="text-17px md:text-lg lg:text-xl font-bold text-heading-color mb-5"
                  >
                    <span class="leading-1.3 md:leading-1.3 lg:leading-1.3">
                      Add a Review</span
                    >
                  </h4>
                  <div class="flex gap-15px items-center mb-30px">
                    <h5
                      class="text-sm md:text-15px lg:text-base font-bold text-heading-color mb-0"
                    >
                      <span class="leading-1.3 md:leading-1.3 lg:leading-1.3">
                        Your Ratings:</span
                      >
                    </h5>
                    <ul class="text-xs text-ratings flex items-center">
                      <li>
                        <a href="#"><i class="fas fa-star"></i></a>
                      </li>
                      <li>
                        <a href="#"><i class="fas fa-star"></i></a>
                      </li>
                      <li>
                        <a href="#"><i class="fas fa-star"></i></a>
                      </li>
                      <li>
                        <a href="#"><i class="fas fa-star"></i></a>
                      </li>
                      <li>
                        <a href="#"><i class="fas fa-star"></i></a>
                      </li>
                    </ul>
                  </div>
                  <div class="grid gap-30px mb-35px">
                    <!-- message -->
                    <div class="relative mb-2">
                      <textarea
                       
                        
                        placeholder="Enter message"
                        class="min-h-[150px] text-paragraph-color bg-white pl-5 pr-50px py-15px outline-none border-2 focus:border-0 border-white-5 h-65px block w-full rounded-none transition-none"
                      ></textarea>
                      <span
                        class="absolute top-[30px] -translate-y-1/2 right-4"
                      >
                        <i
                          class="fas fa-pencil text-sm lg:text-base text-secondary-color font-bold"
                        ></i>
                      </span>
                    </div>
                    <!-- name -->
                    <div class="relative">
                      <input
                        type="text"
                        placeholder="Type your name...."
                        class="text-paragraph-color pl-5 pr-50px outline-none border-2 focus:border-0 bg-white border-white-5 h-65px block w-full rounded-none transition-none"
                      >
                      <span class="absolute top-1/2 -translate-y-1/2 right-4">
                        <i
                          class="fas fa-user text-sm lg:text-base text-secondary-color font-bold"
                        ></i>
                      </span>
                    </div>
                    <!-- email -->
                    <div class="relative">
                      <input
                        type="text"
                        placeholder="Type your email...."
                        class="text-paragraph-color pl-5 pr-50px outline-none border-2 focus:border-0 bg-white border-white-5 h-65px block w-full rounded-none transition-none"
                      >
                      <span class="absolute top-1/2 -translate-y-1/2 right-4">
                        <i
                          class="fas fa-envelope text-sm lg:text-base text-secondary-color font-bold"
                        ></i>
                      </span>
                    </div>

                    <!-- website -->
                    <div class="relative">
                      <input
                        type="text"
                        placeholder="Type your website...."
                        class="text-paragraph-color pl-5 pr-50px outline-none border-2 focus:border-0 bg-white border-white-5 h-65px block w-full rounded-none transition-none"
                      >
                      <span class="absolute top-1/2 -translate-y-1/2 right-4">
                        <i
                          class="fas fa-globe text-sm lg:text-base text-secondary-color font-bold"
                        ></i>
                      </span>
                    </div>
                  </div>
                  <!-- agree -->
                  <div class="text-sm flex items-center mb-35px">
                    <input type="checkbox" id="agree" >
                    <label for="agree" class="text-sm ml-1">
                      Save my name, email, and website in this browser for the
                      next time I comment.
                    </label>
                  </div>

                  <!-- submit button -->

                  <div>
                    <h5
                      class="uppercase text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block z-0"
                    >
                      <span
                        class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black -z-1 group-hover:w-0 transition-all duration-300"
                      ></span>
                      <button
                        type="submit"
                        class="relative z-1 px-5 md:px-25px lg:px-10 py-10px md:py-15px lg:py-17px group-hover:text-heading-color leading-23px uppercase"
                      >
                        Submit
                      </button>
                    </h5>
                  </div>
                </form>

                <!-- Related Properties -->
                <!--<h4
                  class="text-22px font-semibold leading-1.3 pl-10px border-l-2 border-secondary-color text-heading-color my-30px"
                >
                  Related Properties
                </h4>-->
                <div class="-mx-15px modal-container" style="display:none;">
                  <div class="grid grid-cols-1 sm:grid-cols-2">
                    <!-- card 1 -->
                    <div class="apart-card mb-50px px-15px">
                      <div
                        class="group border border-border-color-13 shadow-box-shadow-4"
                      >
                        <!-- card thumbs -->
                        <div class="relative leading-1">
                          <a
                            href="product-details.html"
                            class="overflow-hidden"
                          >
                            <img
                              src="./assets/img/product-3/1.jpg"
                              class="w-full group-hover:scale-110 transition-all duration-700"
                              alt=""
                            >
                          </a>

                          <div class="absolute top-10 lg:top-5 right-[30px]">
                            <a href="team-details.html" class="w-50px h-50px"
                              ><img
                                src="./assets/img/blog/author.jpg"
                                alt=""
                                class="w-full h-full rounded-100% group-hover:scale-110 border-3px border-border-color-1 transition-all duration-300"
                            ></a>
                          </div>
                        </div>
                        <!-- card body -->
                        <div class="px-5 pt-30px lg:px-30px">
                          <p
                            class="text-secondary-color font-semibold mb-15px uppercase"
                          >
                            <span class="leading-25px">For Rent</span>
                          </p>
                          <h4
                            class="text-lg md:text-xl lg:text-22px font-semibold text-heading-color mb-15px"
                          >
                            <a
                              href="product-details.html"
                              class="hover:text-secondary-color leading-1.3"
                              >New Apartment Nice View</a
                            >
                          </h4>

                          <div class="text-sm">
                            <a
                              href="locations.html"
                              class="hover:text-secondary-color"
                              ><i
                                class="flaticon-pin text-secondary-color mr-0.5"
                              ></i>
                              Belmont Gardens, Chicago</a
                            >
                          </div>

                          <ul class="flex flex-wrap gap-15px pt-4 pb-5">
                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                3 <span class="font-normal">Bed</span>
                              </p>
                            </li>
                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                2 <span class="font-normal">Bath</span>
                              </p>
                            </li>

                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                3450 <span class="font-normal">Square Ft</span>
                              </p>
                            </li>
                          </ul>
                          <div
                            class="card-quick-area flex gap-x-2 pb-30px leading-1 transition-all duration-300"
                          >
                            <ul class="flex gap-x-2">
                              <li>
                                <button
                                  data-modal-index="1"
                                  class="modal-open w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                >
                                  <i class="flaticon-expand leading-1"></i>
                                </button>
                              </li>
                              <li>
                                <button
                                  data-modal-index="2"
                                  class="modal-open w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                >
                                  <i class="flaticon-heart-1 leading-1"></i>
                                </button>
                              </li>
                              <li>
                                <a
                                  href="product-details.html"
                                  class="w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                  ><i class="flaticon-add leading-1"></i
                                ></a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- cart footer -->
                        <div
                          class="p-5 lg:px-30px border-t border-border-color-1"
                        >
                          <h5
                            class="text-lg text-secondary-color font-semibold mb-5px"
                          >
                            <span class="leading-1.8">$34,900</span>
                            <label class="text-sm font-normal">/Month</label>
                          </h5>
                        </div>
                      </div>
                    </div>
                    <!-- card 2 -->
                    <div class="apart-card mb-50px px-15px">
                      <div
                        class="group border border-border-color-13 shadow-box-shadow-4"
                      >
                        <!-- card thumbs -->
                        <div class="relative leading-1">
                          <a
                            href="product-details.html"
                            class="overflow-hidden"
                          >
                            <img
                              src="./assets/img/product-3/2.jpg"
                              class="w-full group-hover:scale-110 transition-all duration-700"
                              alt=""
                            >
                          </a>

                          <div class="absolute top-10 lg:top-5 right-[30px]">
                            <a href="team-details.html" class="w-50px h-50px"
                              ><img
                                src="./assets/img/blog/author.jpg"
                                alt=""
                                class="w-full h-full rounded-100% group-hover:scale-110 border-3px border-border-color-1 transition-all duration-300"
                            ></a>
                          </div>
                        </div>
                        <!-- card body -->
                        <div class="px-5 pt-30px lg:px-30px">
                          <p
                            class="text-secondary-color font-semibold mb-15px uppercase"
                          >
                            <span class="leading-25px">For Sale</span>
                          </p>
                          <h4
                            class="text-lg md:text-xl lg:text-22px font-semibold text-heading-color mb-15px"
                          >
                            <a
                              href="product-details.html"
                              class="hover:text-secondary-color leading-1.3"
                              >New Apartment Nice View</a
                            >
                          </h4>

                          <div class="text-sm">
                            <a
                              href="locations.html"
                              class="hover:text-secondary-color"
                              ><i
                                class="flaticon-pin text-secondary-color mr-0.5"
                              ></i>
                              Belmont Gardens, Chicago</a
                            >
                          </div>

                          <ul class="flex flex-wrap gap-15px pt-4 pb-5">
                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                3 <span class="font-normal">Bed</span>
                              </p>
                            </li>
                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                2 <span class="font-normal">Bath</span>
                              </p>
                            </li>

                            <li>
                              <p class="leading-1.8 font-bold text-sm">
                                3450 <span class="font-normal">Square Ft</span>
                              </p>
                            </li>
                          </ul>
                          <div
                            class="card-quick-area flex gap-x-2 pb-30px leading-1 transition-all duration-300"
                          >
                            <ul class="flex gap-x-2">
                              <li>
                                <button
                                  data-modal-index="1"
                                  class="modal-open w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                >
                                  <i class="flaticon-expand leading-1"></i>
                                </button>
                              </li>
                              <li>
                                <button
                                  data-modal-index="2"
                                  class="modal-open w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                >
                                  <i class="flaticon-heart-1 leading-1"></i>
                                </button>
                              </li>
                              <li>
                                <a
                                  href="product-details.html"
                                  class="w-9 h-9 flex items-center justify-center bg-section-bg-1 text-center hover:bg-secondary-color hover:text-white font-bold"
                                  ><i class="flaticon-add leading-1"></i
                                ></a>
                              </li>
                            </ul>
                          </div>
                        </div>
                        <!-- cart footer -->
                        <div
                          class="p-5 lg:px-30px border-t border-border-color-1"
                        >
                          <h5
                            class="text-lg text-secondary-color font-semibold mb-5px"
                          >
                            <span class="leading-1.8">$34,900</span>
                            <label class="text-sm font-normal">/Month</label>
                          </h5>
                        </div>
                      </div>
                    </div>

                    <!-- modals -->
                    <!-- modal apartment details-->
                    <div
                      class="modal hidden fixed top-0 left-0 w-full h-full z-xxl transition-all duration-500 bg-lightBlack opacity-0 overflow-y-auto"
                    >
                      <div
                        class="modal-close fixed md:absolute top-0 left-0 w-full h-full z-xsmall cursor-zoom-out"
                      ></div>
                      <div
                        class="modal-content transition-all duration-500 -translate-y-20 sm:max-w-500px lg:max-w-980px m-2 mt-150px sm:mx-auto relative z-small rounded-lg"
                      >
                        <div
                          class="grid grid-cols-1 lg:grid-cols-2 gap-x-30px p-30px bg-white relative"
                        >
                          <div>
                            <img
                              src="./assets/img/product/4.png"
                              class="w-full"
                              alt=""
                            >
                          </div>

                          <!-- card body -->
                          <div class="pl-25px">
                            <div class="absolute right-4 top-4">
                              <button
                                class="modal-close w-10 h-10 leading-10 text-center bg-section-bg-1 text-black text-25px inline-block"
                              >
                                <span>×</span>
                              </button>
                            </div>
                            <ul class="flex items-center mb-5px">
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                  ><i class="fas fa-star leading-1.8"></i
                                ></a>
                              </li>
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                  ><i class="fas fa-star leading-1.8"></i
                                ></a>
                              </li>
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                  ><i class="fas fa-star leading-1.8"></i
                                ></a>
                              </li>
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                  ><i
                                    class="fas fa-star-half-alt leading-1.8"
                                  ></i
                                ></a>
                              </li>
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                  ><i class="far fa-star leading-1.8"></i
                                ></a>
                              </li>
                              <li>
                                <a
                                  href="#"
                                  class="text-xs text-ratings hover:text-secondary-color"
                                >
                                  ( 95 Reviews )</a
                                >
                              </li>
                            </ul>

                            <h4
                              class="text-22px md:text-2xl font-bold text-heading-color mb-0"
                            >
                              <a
                                href="product-details.html"
                                class="leading-1.3 hover:text-secondary-color"
                                >3 Rooms Manhattan</a
                              >
                            </h4>
                            <p
                              class="text-34px md:text-50px text-secondary-color font-semibold mb-5 pb-0 border-b border-border-color-12 border-opacity-25 leading-1.2"
                            >
                              <span>$34,900</span>
                              <del
                                class="text-26px md:text-40px leading-1.2 opacity-60 pl-1"
                                >$36,500</del
                              >
                            </p>
                            <p class="text-sm lg:text-base mb-9 md:mb-10">
                              <span class="leading-1.8"
                                >Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Dignissimos repellendus
                                repudiandae incidunt quidem pariatur expedita,
                                quo quis modi tempore non.</span
                              >
                            </p>

                            <ul
                              class="flex flex-wrap gap-5 pb-5 mb-5 border-b border-border-color-12 border-opacity-25"
                            >
                              <li class="text-sm">
                                <button
                                  data-modal-index="3"
                                  class="modal-open leading-1.8 font-semibold hover:text-secondary-color transition-all duration-300"
                                >
                                  <i class="far fa-heart px-0.5"></i> Add to
                                  Wishlist
                                </button>
                              </li>

                              <li class="text-sm">
                                <button
                                  class="leading-1.8 font-semibold hover:text-secondary-color transition-all duration-300"
                                >
                                  <i class="fas fa-exchange-alt px-0.5"></i>
                                  Compare
                                </button>
                              </li>
                            </ul>
                            <!-- social area -->
                            <ul class="flex gap-x-[18px] items-center">
                              <li>
                                <p class="text-sm lg:text-base">
                                  <span class="leading-1.8">Share</span>
                                </p>
                              </li>
                              <li>
                                <a
                                  href="https://www.facebook.com/"
                                  class="text-sm lg:text-base hover:text-secondary-color"
                                >
                                  <i class="fab fa-facebook-f leading-1.8"></i>
                                </a>
                              </li>
                              <li>
                                <a
                                  href="https://x.com/"
                                  class="text-sm lg:text-base hover:text-secondary-color"
                                >
                                  <i class="fab fa-twitter leading-1.8"></i>
                                </a>
                              </li>
                              <li>
                                <a
                                  href="https://www.linkedin.com/"
                                  class="text-sm lg:text-base hover:text-secondary-color"
                                >
                                  <i class="fab fa-linkedin leading-1.8"></i>
                                </a>
                              </li>
                              <li>
                                <a
                                  href="https://www.instagram.com/"
                                  class="text-sm lg:text-base hover:text-secondary-color"
                                >
                                  <i class="fab fa-instagram leading-1.8"></i>
                                </a>
                              </li>
                            </ul>

                            <!-- action -->
                            <div class="text-end">
                              <a
                                href="product-details.html"
                                class="text-xs hover:text-secondary-color underline hover:underline"
                              >
                                <span class="leading-1.8">View Details</span></a
                              >
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- modal  wishlist 1-->
                    <div
          class="modal hidden fixed top-0 left-0 w-full h-full z-xxl transition-all duration-500 bg-lightBlack opacity-0 overflow-y-auto"
        >
          <div
            class="modal-close fixed md:absolute top-0 left-0 w-full h-full z-xsmall cursor-zoom-out"
          ></div>

          <div
            class="modal-content transition-all duration-500 -translate-y-20 max-w-500px m-2 mt-150px sm:mx-auto relative z-small p-30px bg-white"
          >
            <div class="flex">
              <div class="w-125px mr-5 flex-shrink-0">
                <img src="./assets/img/product/4.png" class="w-full" alt="" >
              </div>

              <!-- card body -->
              <div class="pl-25px">
                <div class="absolute right-4 top-4">
                  <button
                    class="modal-close w-10 h-10 leading-10 text-center bg-black bg-opacity-5 text-black text-25px inline-block"
                  >
                    <span>×</span>
                  </button>
                </div>

                <h4
                  class="text-base lg:text-lg font-bold text-heading-color mb-10px"
                >
                  <a
                    href="product-details.html"
                    class="leading-1.3 hover:text-secondary-color"
                    >3 Rooms Manhattan</a
                  >
                </h4>

                <p
                  class="text-sm lg:text-base mb-5 md:mb-6  "
                >
                  <i class="fa fa-check-circle leading-1 text-green float-left clear-both pr-1.5 mt-1.5"></i>
                 Successfully added to your Wishlist
                </p>
                <!-- action -->
                <div>
                  <h5
                    class="capitalize text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block"
                  >
                    <span
                      class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black hover:bg-primary-cogroup-lor z-1 group-hover:w-0 transition-all duration-300"
                    ></span>
                    <a
                      href="wishlist.html"
                      class="relative z-10 px-5 py-5px group-hover:text-heading-color leading-23px"
                      >View Wishlist</a
                    >
                  </h5>
                </div>
              </div>
            </div>
          </div>
        </div>
                   
                  </div>
                </div>
              </div>
            </div>
            <!-- sidebar -->
            <div class="lg:col-start-9 lg:col-span-4 pt-60px lg:pt-0" style="display:none">
              
              <!-- Drop Messege For Book -->

              <div
                class="shs_box_layout px-5 pt-35px pb-10 xl:pl-35px xl:pr-30px mb-10 border-2 border-border-color-11"
              >
                <h4 class="text-lg font-semibold text-heading-color mb-25px">
                  <span
                    class="leading-1.3 pl-10px border-l-2 border-secondary-color"
                    ><?php echo wc_price($product_meta['_regular_price'][0]); ?> /month</span
                  >
                </h4>

                <form action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                  <div class="grid gap-30px mb-10">
                      <!-- Custom Field -->
                      <div class="relative">
                          <!-- <label for="custom-field"><?php// _e( "Custom Field", "your-text-domain" ); ?></label>
                          <input type="text" name="custom_field" id="custom-field" required> -->
                          <label for="custom-field"><?php _e( "Select a Date Range", "your-text-domain" ); ?></label>
                         
                       <select name="booking_slot" id="booking-slot" class="text-paragraph-color px-5 py-15px outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:text-sm placeholder:text-paragraph-color" required>
                        <option value="">Select Slot </option>
                        <?php if (!empty($slotDetails)): ?>
                            <?php foreach ($slotDetails as $slot): ?>
                                <option value="<?php echo esc_attr($slot['slot']); ?>">
                                    <?php echo esc_html($slot['slot']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>No slots available</option>
                        <?php endif; ?>
                    </select>

                      </div>
                  </div>
                  
                  <!-- Hidden Field for Product ID -->
                  <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->ID ); ?>">

                  <!-- Submit Button -->
                  <div>
                      <button type="submit" class="button"><?php _e( 'Book Now', 'your-text-domain' ); ?></button>
                  </div>
              </form>

              </div>
              <!-- Top Rated Product -->
              <div
                class="shs_box_layout px-5 pt-35px pb-10 xl:pl-35px xl:pr-30px mb-10 border-2 border-border-color-11"
              style="display:none;">
                <h4 class="text-lg font-semibold text-heading-color mb-25px">
                  <span
                    class="leading-1.3 pl-10px border-l-2 border-secondary-color"
                    >Top Rated </span
                  >
                </h4>
                <ul>
                  <li class="pb-25px mb-25px border-b border-white-4">
                    <div class="flex gap-x-15px xl:gap-x-5">
                      <div class="w-70px xl:w-90px flex-shrink-0">
                        <a href="product-details.html"
                          ><img src="./assets/img/product/1.png" alt=""
                        ></a>
                      </div>

                      <div>
                        <ul
                          class="text-10px text-ratings flex items-center mb-5px leading-1"
                        >
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                        </ul>

                        <h6 class="text-sm font-medium mb-1">
                          <a href="product-details.html" class="leading-1.3"
                            >Luxury House In Greenville</a
                          >
                        </h6>
                        <p class="text-sm font-bold text-secondary-color">
                          <span class="leading-1.8">$30,000.00 </span>
                          <del class="text-11px opacity-60 ml-1"
                            >$35,000.00</del
                          >
                        </p>
                      </div>
                    </div>
                  </li>
                  <li class="pb-25px mb-25px border-b border-white-4">
                    <div class="flex gap-x-15px xl:gap-x-5">
                      <div class="w-70px xl:w-90px flex-shrink-0">
                        <a href="product-details.html"
                          ><img src="./assets/img/product/2.png" alt=""
                        ></a>
                      </div>

                      <div>
                        <ul
                          class="text-10px text-ratings flex items-center mb-5px leading-1"
                        >
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                        </ul>

                        <h6 class="text-sm font-medium mb-1">
                          <a href="product-details.html" class="leading-1.3"
                            >Apartment with Subunits</a
                          >
                        </h6>
                        <p class="text-sm font-bold text-secondary-color">
                          <span class="leading-1.8">$30,000.00 </span>
                          <del class="text-11px opacity-60 ml-1"
                            >$35,000.00</del
                          >
                        </p>
                      </div>
                    </div>
                  </li>
                  <li>
                    <div class="flex gap-x-15px xl:gap-x-5">
                      <div class="w-70px xl:w-90px flex-shrink-0">
                        <a href="product-details.html"
                          ><img src="./assets/img/product/3.png" alt=""
                        ></a>
                      </div>

                      <div>
                        <ul
                          class="text-10px text-ratings flex items-center mb-5px leading-1"
                        >
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="fas fa-star-half-alt"></i></a>
                          </li>
                          <li>
                            <a href="#"><i class="far fa-star"></i></a>
                          </li>
                        </ul>

                        <h6 class="text-sm font-medium mb-1">
                          <a href="product-details.html" class="leading-1.3"
                            >3 Rooms Manhattan</a
                          >
                        </h6>
                        <p class="text-sm font-bold text-secondary-color">
                          <span class="leading-1.8">$30,000.00 </span>
                          <del class="text-11px opacity-60 ml-1"
                            >$35,000.00</del
                          >
                        </p>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
              <!-- Top Categories-->
            
              <!-- Popular Properties-->
              

              <!-- Leatest Blogs -->
              
              <!-- Follow Us -->
              
              <!-- Popular Tags -->
              
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- footer start -->
    <?php get_footer(); ?>

    <!-- scroll top -->
   <!-- <button
      class="scroll-up w-30px h-30px lg:w-10 lg:h-10 lg:text-xl bg-section-bg-1 text-heading-color hover:bg-secondary-color hover:text-white rotate-[45deg] shadow-box-shadow-3 fixed bottom-[50px] lg:bottom-[70px] right-[3%] flex justify-center items-center z-xl"
    >
      <i class="fa fa-angle-up leading-1 -rotate-[45deg] inline-block"></i>
    </button>-->
    <script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/stickyHeader.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/accordion.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/service.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/nice-select2.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/search.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/drawer.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/swiper-bundle.min.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/silder.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/counterup.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/modal.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/tabs.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/glightbox.min.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/scrollUp.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/smoothScroll.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/isotope.pkgd.min.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/filter.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/nice_checkbox.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/count.js'; ?>"></script>
<script src="<?php echo plugin_dir_url( __FILE__ ) . 'assets/js/main.js'; ?>"></script>
<script>
  // Disable right-click
  document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
  }, false);

  // Disable certain key combinations (like F12 or Ctrl+Shift+I)
  document.addEventListener('keydown', function(e) {
    if (e.key === "F12" || 
        (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "J" || e.key === "C")) || 
        (e.ctrlKey && e.key === "U")) {
      e.preventDefault();
    }
  });
</script>
