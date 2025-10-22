<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/***** ADD WPCSR LOCATION *****/
add_action( 'wp_ajax_ajax_save_wpcptpm_markup', 'ajax_save_wpcptpm_markup' );
add_action( 'wp_ajax_nopriv_ajax_save_wpcptpm_markup', 'ajax_save_wpcptpm_markup' );
function ajax_save_wpcptpm_markup(){
	global $wpdb;
	$p2p_markup_service 	= sanitize_text_field( $_REQUEST['p2p_markup_service'] );
	$p2p_markup_origin 		= sanitize_text_field( $_REQUEST['p2p_markup_origin'] );
	$p2p_markup_destination 		= sanitize_text_field( $_REQUEST['p2p_markup_destination'] );
	$p2p_markup_value 		= sanitize_text_field( $_REQUEST['p2p_markup_value'] );

	$result = $wpdb->insert(
		$wpdb->prefix.WPCPTPM_DB_MARKUP,
		array(
			'p2p_markup_service' => $p2p_markup_service,
			'p2p_markup_origin' => $p2p_markup_origin,
            'p2p_markup_destination' => $p2p_markup_destination,
			'p2p_markup_value' => $p2p_markup_value,
		),
		array(
			'%s',
			'%s',
			'%s',
			'%d',
		)
	);
	if( $result ){
		$result = $wpdb->insert_id;
	}
	echo $result;
	wp_die();
}

/***** DELETE WPCPTPM DATA *****/ 
add_action( 'wp_ajax_ajax_delete_wpcptpm', 'ajax_delete_wpcptpm' );
add_action( 'wp_ajax_nopriv_ajax_delete_wpcptpm', 'ajax_delete_wpcptpm' );
function ajax_delete_wpcptpm(){
	global $wpdb;
	$id 		= $_REQUEST['id'];
	$section 	= $_REQUEST['section'];
	if($section == 'markup'){
		$wpdb->delete( $wpdb->prefix . WPCPTPM_DB_MARKUP, array( 'p2p_markup_id' => $id ) );
	}
	die();
}

/***** BULK WPCPTPM DATA *****/
add_action( 'wp_ajax_wpcptpm_ajax_rate_bulk', 'wpcptpm_ajax_rate_bulk_callback' );
add_action( 'wp_ajax_nopriv_wpcptpm_ajax_rate_bulk', 'wpcptpm_ajax_rate_bulk_callback' );
function wpcptpm_ajax_rate_bulk_callback(){
	global $wpdb;
	$ids 		= $_REQUEST['id'];
	$section 	= $_REQUEST['section'];
	$table_name = '';
	$id_label = 'id';
	if($section == 'markup'){
		$table_name = $wpdb->prefix .WPCPTPM_DB_MARKUP;
		$id_label = 'p2p_markup_id';
	}
	foreach ($ids as $array => $id) {
		$wpdb->delete( $table_name, array( $id_label => $id ) );
	}
}

/***** WPCSR MARKUP MODAL *****/
add_action( 'wp_ajax_get_markup_data', 'markup_data_ajax_get_wpcsr' );
add_action( 'wp_ajax_nopriv_get_markup_data', 'markup_data_ajax_get_wpcsr' );
function markup_data_ajax_get_wpcsr(){
	global $wpdb;
	$id 	= $_REQUEST['id'];
	$markup 	= get_wpcptpm_markup_by_id( $id );

    $api_services = array();

	if(function_exists('registered_api')){
		$api_services = registered_api();
	}
	ob_start();
	?>
	<table class="form-table wpcsr_update_table">
        <tr>
            <td><label><?php esc_html_e('API Service', 'wpcptpm-domain' ); ?></label></td>
            <td> 
                <select name="p2p_markup_service" id="p2p_markup_service_update">
                    <option value=""><?php esc_html_e('-- Select --', 'wpcptpm-domain' ); ?></option>
                    <?php foreach($api_services as $services):?>
                        <?php $name = ucfirst(str_replace("_"," ",$services)); ?>
                        <option value="<?php echo $services;?>" <?php echo selected($services, $markup->p2p_markup_service);?>><?php echo $name;?></option>
                    <?php endforeach;?>								
                </select> 
            </td>
        </tr>
        <tr>
            <td><label><?php esc_html_e('Origin', 'wpcptpm-domain' ); ?></label></td>
            <td><input type="text" name="p2p_markup_origin" id="p2p_markup_origin_update" class="wpcptpm_detail p2p_markup_origin" value="<?php echo $markup->p2p_markup_origin; ?>" required="required" /></td>
        </tr>
        <tr>
            <td><label><?php esc_html_e('Destination', 'wpcptpm-domain' ); ?></label></td>
            <td><input type="text" name="p2p_markup_destination" id="p2p_markup_destination_update" class="wpcptpm_detail p2p_markup_destination" value="<?php echo $markup->p2p_markup_destination; ?>" required="required" /></td>
        </tr>
        <tr>
            <td><label><?php esc_html_e('Markup', 'wpcptpm-domain' ); ?></label></td>
            <td><input type="number" step="0.01" name="p2p_markup_value" id="p2p_markup_value_update" class="wpcptpm_detail p2p_markup_value" value="<?php echo $markup->p2p_markup_value; ?>" /></td>
        </tr>

		<tr>
			<td></td>
			<td>
				<input type="hidden" id="wpcptpm_markup_id" name="update_markup_id" value="<?php echo $id; ?>">
				<input type="submit" id="wpcptpm_edit_markup" class="wpcptpm_btn wpcptpm_submit" value="<?php esc_html_e('Update Markup', 'wpcptpm-domain' ); ?>" />
			</td>
		</tr>
	</table>
	<?php
	$output = ob_get_clean();
	echo $output;
	wp_die();
}

/***** UPDATE WPCSR LOCATION *****/
add_action( 'wp_ajax_ajax_update_wpcptpm_markup', 'ajax_update_wpcptpm_markup' );
add_action( 'wp_ajax_nopriv_ajax_update_wpcptpm_markup', 'ajax_update_wpcptpm_markup' );
function ajax_update_wpcptpm_markup(){
	global $wpdb;
	$p2p_markup_id 			= $_REQUEST['p2p_markup_id'];
	$p2p_markup_service 	= sanitize_text_field( $_REQUEST['p2p_markup_service'] );
	$p2p_markup_origin 		= sanitize_text_field( $_REQUEST['p2p_markup_origin'] );
	$p2p_markup_destination = sanitize_text_field( $_REQUEST['p2p_markup_destination'] );
	$p2p_markup_value 		= sanitize_text_field( $_REQUEST['p2p_markup_value'] );

	$result  	= $wpdb->update(
				$wpdb->prefix . WPCPTPM_DB_MARKUP,
				array(
                    'p2p_markup_service' => $p2p_markup_service,
                    'p2p_markup_origin' => $p2p_markup_origin,
                    'p2p_markup_destination' => $p2p_markup_destination,
                    'p2p_markup_value' => $p2p_markup_value,
				),
				array( 'p2p_markup_id' => $p2p_markup_id ),
				array(
					'%s',
					'%s',
					'%s',
					'%d',
				),
				array( '%d' )
			);
	wp_die();
}
