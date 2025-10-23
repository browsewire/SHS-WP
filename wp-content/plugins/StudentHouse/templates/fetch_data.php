<?php
//die();
require_once(dirname(__FILE__) . '/../../../../wp-load.php');
// Corrected path
 include  plugin_dir_path(__FILE__) .'function.php';

if (isset($_POST['value'])) {
    // Get the selected value from the AJAX request
    $var_id = $_POST['value'];

 //$var_id = "23607";
    $slot_detail = get_slot_detail();
    $responseBody = wp_remote_retrieve_body($slot_detail);
    $data = json_decode($responseBody, true);
    $slotIds  = get_post_meta($var_id, 'slot'); 

    /*update code*/
        if(!empty($slotIds)){
        //  $decodedData = json_decode($slotIds[0], true);
          $decodedData = $slotIds[0];

    //print_r($decodedData);

          // Filter and extract slots with booking_status = 'Available'
          $availableSlots = array_filter($decodedData, function ($item) {
                return $item['status'] === 'Available';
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



    /*$product_meta = get_post_meta($var_id);
    
     $booking_status  = get_post_meta($var_id, 'status');
       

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
       
//print_r($slotData);
         $booking_status = get_post_meta($var_id, 'status', true);
        


        if($booking_status === 'Available' || $booking_status === 'available'){
          $slotDetails = $slotData;
        }else{
          $slotDetails = [];
        }*/
    // Example: Fetch data from the database based on the selected value
    // Assuming you have a database connection setup already
    
    // Return the data as a JSON response
    echo json_encode($slotDetails);
}
?>