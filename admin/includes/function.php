<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
function wpcptpm_include_template( $file_name ){
	$file_slug              = strtolower( preg_replace('/\s+/', '_', trim( str_replace( '.tpl', '', $file_name ) ) ) );
	$file_slug              = preg_replace('/[^A-Za-z0-9_]/', '_', $file_slug );
	$custom_template_path   = get_stylesheet_directory().'/wpcargo/wpcptpm-domain/'.$file_name.'.php';
	if( file_exists( $custom_template_path ) ){
		$template_path = $custom_template_path;
	}else{
		$template_path  = WPCPTPM_PATH.'templates/'.$file_name.'.php';
		$template_path  = apply_filters( "wpcptpm_locate_template_{$file_slug}", $template_path );
	}
	return $template_path;
}
function wpcptpm_admin_include_template( $file_name ){
	$file_slug              = strtolower( preg_replace('/\s+/', '_', trim( str_replace( '.tpl', '', $file_name ) ) ) );
	$file_slug              = preg_replace('/[^A-Za-z0-9_]/', '_', $file_slug );
	$custom_template_path   = get_stylesheet_directory().'/wpcargo/wpcptpm-domain/admin/'.$file_name.'.php';
	if( file_exists( $custom_template_path ) ){
		$template_path = $custom_template_path;
	}else{
		$template_path  = WPCPTPM_PATH.'admin/templates/'.$file_name.'.php';
		$template_path  = apply_filters( "wpcptpm_locate_admin_template_{$file_slug}", $template_path );
	}
	return $template_path;
}

// Pagination function
function wpcptpm_pagination( $pagelink, $numpages, $paged ){
	$pagination_args = array(
        'base' => $pagelink . '%_%',
        'format' => '&wpcptpm_page=%#%',
        'total' => $numpages,
        'current' => $paged,
        'show_all' => false,
        'end_size' => 1,
        'mid_size' => 4,
        'prev_next' => true,
        'prev_text' => '&laquo;',
        'next_text' => '&raquo;',
        'type' => 'plain',
        'add_args' => false,
        'add_fragment' => ''
    );
    $paginate_links  = paginate_links($pagination_args);
    if ($paginate_links) {
        echo "<nav class='wpcptpm-pagination'>";
        echo "<span class='page-numbers page-num'>Page  " . $paged . " / " . $numpages . "</span> ";
        echo $paginate_links;
        echo "</nav>";
    }
}

// Enqueue plugin script to the Frontend Manager Add on plugin
add_filter('wpcfe_registered_styles', 'wpcptpm_frontend_styles', 10, 1 );
function wpcptpm_frontend_styles( $styles ){
	$styles[] = 'wpcptpm-styles';
	return $styles;
}
add_filter('wpcfe_registered_scripts', 'wpcptpm_frontend_scripts', 10, 1 );
function wpcptpm_frontend_scripts( $scripts ){
	$scripts[] = 'wpcptpm-scripts';
	return $scripts;
}

function get_wpcptpm_result(){
	global $wpdb;
	$wpcptpm_list = $wpdb->get_var( "SELECT COUNT(`p2p_markup_id`) FROM ".$wpdb->prefix .WPCPTPM_DB_MARKUP );
	return $wpcptpm_list;
}

function get_wpcptpm_markup_by_id( $id ){
	global $wpdb;
	$sql = $wpdb->prepare( "SELECT * FROM `".$wpdb->prefix.WPCPTPM_DB_MARKUP ."` WHERE `p2p_markup_id` = %d", $id );
	$wpcptpm_markup = $wpdb->get_row($sql, ARRAY_A);

	$obj_data = new stdClass;
	if( $wpcptpm_markup ){
		foreach ($wpcptpm_markup as $key => $value) {
			$obj_data->$key = stripcslashes($value);
		}
	}
	return $obj_data;
}

function get_markup_by_postcode($origin, $destination, $service){
	global $wpdb;

  
    $query = $wpdb->prepare(
        "SELECT `p2p_markup_value` FROM " . $wpdb->prefix . WPCPTPM_DB_MARKUP .
        " WHERE `p2p_markup_service` = %s AND `p2p_markup_origin` = %s AND `p2p_markup_destination` = %s LIMIT 1",
        $service,
        $origin,
        $destination
    );
    
    $wpcptpm_markup = $wpdb->get_var($query);
    
    return $wpcptpm_markup;
}

function wpcptpm_get_item_if_exist($markup_api, $markup_origin, $markup_destination) {
    global $wpdb;
    $table_name = $wpdb->prefix . WPCPTPM_DB_MARKUP; 

    $sql = $wpdb->prepare(
        "SELECT * FROM `$table_name` WHERE `p2p_markup_service` = %s AND `p2p_markup_origin` = %s AND `p2p_markup_destination` = %s" ,
        $markup_api,
        $markup_origin,
		$markup_destination
    );

    $wpcauto_data = $wpdb->get_row( $sql, ARRAY_A );
   	return empty($wpcauto_data);
}

// all markup 
function get_wpcptpm_markup(){
	global $wpdb;
	$wpcauto_markup = $wpdb->get_results( "SELECT * FROM `".$wpdb->prefix.WPCPTPM_DB_MARKUP ."` ORDER BY p2p_markup_service ASC", ARRAY_A );
	$arr_markup 	= array();
	if( $wpcauto_markup ){
		foreach ($wpcauto_markup as $value ) {
			$obj_data = new stdClass;
			foreach ($value as $key => $_value) {
				$obj_data->$key = stripcslashes($_value);
			}
			$arr_markup[] = $obj_data;
		}
	}
	return $arr_markup;
}


// Language helper 
function wpcptpm_id_label(){
	return apply_filters( 'wpcptpm_id_label', __('ID','wpcptpm-domain' ) );
}
function wpcptpm_api_service_label(){
	return apply_filters( 'wpcptpm_api_service_label', __('API Service','wpcptpm-domain' ) );
}
function wpcptpm_origin_label(){
	return apply_filters( 'wpcptpm_origin_label', __('Origin','wpcptpm-domain' ) );
}
function wpcptpm_destination_label(){
	return apply_filters( 'wpcptpm_destination_label', __('Destination','wpcptpm-domain' ) );
}
function wpcptpm_markup_label(){
	return apply_filters( 'wpcptpm_markup_label', __('Markup','wpcptpm-domain' ) );
}
function wpcptpm_phperror_0_label(){
	return __('There is no error, the file uploaded with success.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_1_label(){
	return __('The uploaded file exceeds the upload_max_filesize directive in php.ini.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_2_label(){
	return __('The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_3_label(){
	return __('The uploaded file was only partially uploaded.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_4_label(){
	return __('No file was uploaded.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_5_label(){
	return __('Missing a temporary folder.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_6_label(){
	return __('Failed to write file to disk.', 'wpcptpm-domain' );
}
function wpcptpm_phperror_7_label(){
	return __('A PHP extension stopped the file upload.', 'wpcptpm-domain' );
}
function wpcptpm_file_format_error_label(){
	return __( 'Wrong file upload format, it must .csv format', 'wpcptpm-domain' );
}
function wpcptpm_import_error_message(){
	return __('The Following errors exist during import process.', 'wpcptpm-domain' );
}
function wpcptpm_data_process_label(){
	return __('Data Processed', 'wpcptpm-domain');
}
function wpcptpm_import_error_save_message(){
	return __('Failed to save', 'wpcptpm-domain' );
}
function wpcptpm_import_error_data_exist_message(){
	return __('Already exist', 'wpcptpm-domain' );
}
function wpcptpm_file_header_error_label(){
	return __( 'Found wrong file header format, Please download the import template.', 'wpcargo-shipment-rate' );
}