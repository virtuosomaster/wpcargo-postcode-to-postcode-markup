<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

add_filter('postcode_markup','postcode_markup_cb', 10,3);

function postcode_markup_cb($markup, $data, $service){
    $user = wp_get_current_user();
    
    if(get_option('enable_postcode_markup')){

        $origin = $data['post_code_origin'];
        $destination = $data['post_code_destination'];
        $markup = get_markup_by_postcode($origin, $destination, $service);
    }
   
    $markup = get_user_meta($user->ID, $service, true)? $markup + ((int) get_user_meta($user->ID, $service, true)): $markup;

    return $markup;
}