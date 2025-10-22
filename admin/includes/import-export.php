<?php if( !defined('ABSPATH')) exit;

//IMPORT SHIPMENT
function wpcptpm_import_shipment_csv( $data_values = array(), $section = '', $row = 0 ) {
    global $user_ID, $wpdb;
    require_once("../wp-load.php");
    $import_result 	= array(
        'status' 	=> false,
        'message' 	=> ''
    );
    $key_array 		= array();
    if( $section == 'markup' ){
        $markup_id = $data_values[0];
		$markup_api = sanitize_text_field( trim( $data_values[1] ) );
        $markup_origin = sanitize_text_field( trim( $data_values[2] ) );
        $markup_destination = sanitize_text_field( trim( $data_values[3] ) );
        $markup_value = sanitize_text_field( trim( $data_values[4] ) );

		$item_exist = wpcptpm_get_item_if_exist($markup_api, $markup_origin, $markup_destination);

        if( !empty( $markup_origin) && $item_exist) {
            if( empty( $markup_id ) ){
                $save_result = $wpdb->insert(
                    $wpdb->prefix . WPCPTPM_DB_MARKUP,
                    array(
                        'p2p_markup_service'  => $markup_api,
                        'p2p_markup_origin' => $markup_origin,
                        'p2p_markup_destination' => $markup_destination,
                        'p2p_markup_value' => $markup_value
                    ),
                    array(
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                    )
                );
            }else{
                $save_result = $wpdb->update(
                    $wpdb->prefix . WPCARGO_AUTO_DB_CAR_LIST,
                    array(
                        'p2p_markup_id'	=> $markup_id,
                        'p2p_markup_service'     => $markup_api,
                        'p2p_markup_origin' => $markup_origin,
                        'p2p_markup_destination' => $markup_destination,
                        'p2p_markup_value' => $markup_value
                    ),
                    array(
                        'p2p_markup_id' => $markup_id,
                    )
                );
            }
            
            if( $save_result !== false ){
                $import_result['status'] = true;
            }else{
                $import_result['message'] = wpcptpm_import_error_save_message().' '.$markup_model.' in row #'.$row;
            }
        }else{
            $import_result['message'] = $markup_model.' '.wpcptpm_import_error_data_exist_message().' in row #'.$row;
        }
    }
    return $import_result;
}


function wpcptpm_import_markup_callback() {
	if ( isset( $_REQUEST['wpcptpm_ie_nonce'] ) && wp_verify_nonce( $_REQUEST['wpcptpm_ie_nonce'], 'wpcptpm_import_ie_results_callback' ) ) {
		$section = $_REQUEST['section'];
		$file_header = array();
		if( $section == 'markup' ){
			$file_header 	= array( 
					wpcptpm_id_label(),
					wpcptpm_api_service_label(), 
					wpcptpm_origin_label(), 
					wpcptpm_destination_label(), 
					wpcptpm_markup_label(),
			);
		}
		//* Prepare variables
		$result_error = '';
		$upload_error = TRUE;
		$allowed_file = array('application/vnd.ms-excel', 'text/csv');
		$phpFileUploadErrors = array(
			0 => wpcptpm_phperror_0_label(),
			1 => wpcptpm_phperror_1_label(),
			2 => wpcptpm_phperror_2_label(),
			3 => wpcptpm_phperror_3_label(),
			4 => wpcptpm_phperror_4_label(),
			6 => wpcptpm_phperror_5_label(),
			7 => wpcptpm_phperror_6_label(),
			8 => wpcptpm_phperror_7_label()
		);
		$compatiblity = ( isset( $_REQUEST['compatibility'] ) && !empty( $_REQUEST['compatibility'] ) ) ? $_REQUEST['compatibility'] : ',' ;
		if( $_FILES['shipment_file']['error'] > 0 ) {
			$upload_error = TRUE;
			?>
			<div class="notice notice-error">
				<p><?php echo $phpFileUploadErrors[ $_FILES['shipment_file']['error'] ]; ?></p>
			</div>
			<?php
		}else{
			if( in_array( $_FILES['shipment_file']['type'], $allowed_file) ) {
				$upload_error = FALSE;
				if (($handle = fopen($_FILES['shipment_file']['tmp_name'], "r")) !== FALSE) {
					$data_header = fgetcsv($handle, 1000, $compatiblity );
					$meta_counter = 0;

					if( !empty( array_diff( $file_header, $data_header ) ) ){
						$upload_error = true;
					}

					if( !$upload_error ) {
						$counter 		= 0;
						$row_counter 	= 2;
						$errors  = array();
						while ( ( $data = fgetcsv($handle, 1000, $compatiblity ) ) !== FALSE) {
							$num = count($data);
							$meta_data_counter = 0;

							$result = wpcptpm_import_shipment_csv( $data, $section, $row_counter, $data_header );
							if( $result['status'] ){
								$counter++;
							}else{
								if( !empty( $result['message'] ) ){
									$errors[] = $result['message'];
								}
							}
							$row_counter++;
						}
						?>
						<div class="notice notice-<?php echo ( !empty( $errors ) ) ? 'error' : 'success' ?>">
							<p><?php echo '<strong><span class="dashicons dashicons-upload"></span> '.$counter.' '.wpcptpm_data_process_label().'.</strong>'; ?></p>
							<?php
							if( !empty( $errors ) ){
								?><p class="description" style="color:#dc3232;font-weight: bold;">* <?php echo wpcptpm_import_error_message(); ?></p><ol><?php
								foreach ($errors as $error ) {
									?><li><?php echo $error; ?></li><?php
								}
								?></ol><?php
							}
							?>
						</div>
						<?php
					} else {
						?>
						<div class="notice notice-error">
							<p><strong><?php echo wpcptpm_file_header_error_label(); ?></a></p>
						</div>
						<?php
					}
					fclose($handle);
				}
			}else{
				$upload_error = TRUE;
				?>
				<div class="notice notice-error">
					<p><?php echo wpcptpm_file_format_error_label(); ?></p>
				</div>
				<?php
			}
		}
	}
}

//EXPORT CAR
function wpcptpm_export_markup_callback(){
	$car = get_wpcptpm_markup();
	$filename = "wpcauto-markup-".time().".csv";
	$fileheader 	= array( 
			wpcptpm_id_label(),
			wpcptpm_api_service_label(), 
			wpcptpm_origin_label(), 
			wpcptpm_destination_label(), 
			wpcptpm_markup_label(),
	);
	$csv_file = fopen($filename, "w");
	fputcsv( $csv_file, $fileheader  );
	if( !empty( $car ) ){
		foreach ($car as $data ) {
			fputcsv( $csv_file, array( $data->p2p_markup_id, $data->p2p_markup_service, $data->p2p_markup_origin, $data->p2p_markup_destination , $data->p2p_markup_value )  );
		}
	}
	fclose($csv_file);
	echo $filename;
	wp_die();
}


// Hooks
add_action( 'wp_ajax_nopriv_export_markup', 'wpcptpm_export_markup_callback'  );
add_action( 'wp_ajax_export_markup', 'wpcptpm_export_markup_callback'  );
add_action( 'wp_ajax_nopriv_import_markup', 'wpcptpm_import_markup_callback'  );
add_action( 'wp_ajax_import_markup', 'wpcptpm_import_markup_callback'  );


