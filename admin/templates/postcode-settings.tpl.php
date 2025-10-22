<?php 
	$api_services = array();

	if(function_exists('registered_api')){
		$api_services = registered_api();
	}

?>
<div class="wrap wpcptpm-content">
	<h1 class="wp-heading-inline"><?php esc_html_e('Postcode To Postcode Markup', 'wpcptpm-domain' ); ?></h1>
	<div class="column-wrap">
		<div class="column one-third">
			<div class="wpcptpm-form-section">
			<h4><?php esc_html_e('Add a new markup', 'wpcptpm-domain' ); ?></h4>
				<form class="wpcptpm-form wpcptpm-add-markup-form">
					<table class="form-table wpcptpm_add_table">
						<tr>
							<th><label><?php esc_html_e('API Service', 'wpcptpm-domain' ); ?></label></th>
							<td> 
								<select name="p2p_markup_service" id="p2p_markup_service">
									<option value=""><?php esc_html_e('-- Select --', 'wpcptpm-domain' ); ?></option>
									<?php foreach($api_services as $services):?>
										<?php $name = ucfirst(str_replace("_"," ",$services)); ?>
										<option value="<?php echo $services;?>"><?php echo $name;?></option>
									<?php endforeach;?>								
								</select> 
							</td>
						</tr>
						<tr>
							<th><label><?php esc_html_e('Origin', 'wpcptpm-domain' ); ?></label></th>
							<td><input type="text" name="p2p_markup_origin" id="p2p_markup_origin" class="wpcptpm_detail p2p_markup_origin" value="" required="required" /></td>
							<input id="post_code_p2p_markup_origin" type="hidden" name="post_code_p2p_markup_origin" class="form-control postal_qoute" value="">
						</tr>
						<tr>
							<th><label><?php esc_html_e('Destination', 'wpcptpm-domain' ); ?></label></th>
							<td><input type="text" name="p2p_markup_destination" id="p2p_markup_destination" class="wpcptpm_detail p2p_markup_destination" value="" required="required" /></td>
							<input id="post_code_p2p_markup_destination" type="hidden" name="post_code_p2p_markup_destination" class="form-control postal_qoute" value="">
						</tr>
						<tr>
							<th><label><?php esc_html_e('Markup', 'wpcptpm-domain' ); ?></label></th>
							<td><input type="number" step="0.01" name="p2p_markup_value" id="p2p_markup_value" class="wpcptpm_detail p2p_markup_value" value="" /></td>
						</tr>
						<tr>
							<td></td>
							<td><input type="submit" id="wpcptpm_submit_markup" class="wpcptpm_btn wpcptpm_submit" value="<?php esc_html_e('Add Markup', 'wpcptpm-domain' ); ?>" /></td>
						</tr>
					</table>
				</form>
			</div>

			<div class="wpcptpm-form-section">
				<h4><?php esc_html_e('Import Markups', 'wpcptpm-domain' ); ?></h4>
				<p><a href="#" id="download-markupcsv-template"><?php esc_html_e('Download', 'wpcptpm-domain' ); ?></a> <?php esc_html_e('.csv import template.', 'wpcptpm-domain' ); ?></p>
				<form id="import-markup-form" class="wpcptpm-form" method="post" enctype="multipart/form-data">
					<?php wp_nonce_field( 'wpcptpm_import_ie_results_callback', 'wpcptpm_ie_nonce' ); ?>
					<p><input type="file" name="shipment_file" id="markup_file"/></p>
					<p><label for="compatibility"><?php esc_html_e('Delimiter', 'wpcptpm-domain' ); ?></label><input id="compatibility" type="text" name="compatibility" value="," size="2"></p>
					<p class="description"><?php esc_html_e('Changed the delimiter if your file cannot be read by the system, based on your upload file delimiter.', 'wpcptpm-domain' ); ?></p>
					<p>
					<input type="hidden" name="section" value="markup" />
					<input type="submit" id="import_markup" class="wpcptpm_btn wpcptpm_submit" value="<?php esc_html_e('Import Markup', 'wpcptpm-domain' ); ?>" />
					</p>
				</form>
				<?php
					$templatename_unique = "markup-template.csv";
					$csv_file 		= fopen($templatename_unique, "w");
					$file_header 	= array( 
						wpcptpm_id_label(),
						wpcptpm_api_service_label(), 
						wpcptpm_origin_label(), 
						wpcptpm_destination_label(), 
						wpcptpm_markup_label(),
					);
					fputcsv( $csv_file, $file_header  );
					fputcsv( $csv_file, array( '', 'courier_please', '2000', '3000', '50')  );
					fclose($csv_file);
				?>
				<script>
					jQuery(document).ready(function($) {
						$('#download-markupcsv-template').on('click', function(e){
							e.preventDefault();
							window.location='<?php echo $templatename_unique; ?>';
						});
					});
				</script>
			</div>
			<div class="wpcauto-form-section">
				<h4><?php esc_html_e('Export Markup', 'wpcargo-shipment-rate' ); ?></h4>
				<a id="wpcauto-export-markup" href="#" class="button button-primary button-large"><?php esc_html_e('Download Markup', 'wpcargo-shipment-rate' ); ?></a>
			</div>
		</div>
		<div class="column two-thirds">
			<div class="wpcptpm-table-section wpcptpm-markup-table">
				<div class="wpcptpm-search-section">
					<input type="text" class="wpcptpm-search-table">
					<input type="button" class="wpcptpm-search-button" value="Search">
				</div>
				<?php //wpcptpm_pagination( $pagelink, $page_count, $page ); ?>
				<a href="#" data-section="markup" class="wpcptpm-bulk-delete delete-btn button button-medium"><?php esc_html_e('Delete', 'wpcptpm-domain' ); ?></a>
				<table class="wpcptpm-table markup-table">
					<thead>
						<tr>
							<th class="tbl-head bulk-action"><input id="checkall" type="checkbox"></th>
							<th class="tbl-head"><?php esc_html_e('ID', 'wpcptpm-domain' ); ?></th>
							<th class="tbl-head"><?php esc_html_e('API Service', 'wpcptpm-domain' ); ?></th>
							<th class="tbl-head"><?php esc_html_e('Origin', 'wpcptpm-domain' ); ?></th>
							<th class="tbl-head"><?php esc_html_e('Destination', 'wpcptpm-domain' ); ?></th>
							<th class="tbl-head"><?php esc_html_e('Markup(%)', 'wpcptpm-domain' ); ?></th>
							<th class="tbl-head"><?php esc_html_e('Actions', 'wpcptpm-domain' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if( !empty( $wpcptpm_markup ) ): ?>
							<?php foreach($wpcptpm_markup as $data):?>
								<tr class="tbl-data tbl-data-<?php echo $data->p2p_markup_id;?>">
									<td><input type="checkbox" class="bulk_id" name="rate_bulk_action[]" value="<?php echo $data->p2p_markup_id;?>"></td>
									<td class="wpcptpm-td-id markup"><?php echo $data->p2p_markup_id; ?></td>
									<td class="wpcptpm-td-service markup"><?php echo ucfirst(str_replace("_"," ",$data->p2p_markup_service));?></td>
									<td class="wpcptpm-td-origin markup"><?php echo $data->p2p_markup_origin; ?></td>
									<td class="wpcptpm-td-destination markup"><?php echo $data->p2p_markup_destination; ?></td>
									<td class="wpcptpm-td-value markup"><?php echo $data->p2p_markup_value; ?></td>
									<td>
										<span class="dashicons dashicons-edit wpcptpm-edit edit-markup" data-section="markup" data-id="<?php echo $data->p2p_markup_id;?>"></span>
										<span class="dashicons dashicons-trash wpcptpm-delete" data-section="markup" data-id="<?php echo $data->p2p_markup_id;?>" ></span>
									</td>
								</tr>
							<?php endforeach;?>
						<?php endif; ?>
					</tbody>
				</table>
				<a href="#" data-section="markup" class="wpcptpm-bulk-delete delete-btn button button-medium"><?php esc_html_e('Delete', 'wpcptpm-domain' ); ?></a>
				<?php //wpcptpm_pagination( $pagelink, $page_count, $page ); ?>
			</div>
		</div>
	</div>
</div>
<div id="markup-edit" class="modal">
	<div class="	">
		<div class="modal-title">
			<p><?php esc_html_e('Edit Markup', 'wpcptpm-domain' ); ?>
			<span class="close-btn">&times;</span></p>
		</div>
		<div class="modal-body">
			<form id="wpcptpm-update-markup" class="wpcptpm-form wpcptpm-edit-markup-form">
			</form>
		</div>
	</div>
</div>