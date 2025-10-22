<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class WPCPTPM_CLASS{
    function __construct(){
        add_action( 'admin_menu', array( $this, 'wpcptpm_admin_menu_callback') );
        add_action( 'admin_enqueue_scripts', array( $this, 'wpcptpm_admin_enqueue_scripts' ) );
		
    }
    // Callbacks
    function wpcptpm_admin_menu_callback() {
        $enable_postcode_markup = get_option('enable_postcode_markup');

        if($enable_postcode_markup){
         
            add_menu_page(
                'Postcode Settings',
                'Postcode Settings',
                'manage_options',
                'wpcptpm-settings',
                array( $this, 'wpcptpm_rate_page_callback' ),
                '',
                8
            );
        }
	
	}

    function wpcptpm_rate_page_callback(){
        global $wpdb;
        wpcptpm_import_markup_callback();
        $per_page 		= WPCPTPM_PER_PAGE;
		$page 			= ( isset( $_GET['wpcptpm_page'] ) ) ? (int)$_GET['wpcptpm_page'] : 1 ;
		$offset 		= ($page - 1) * $per_page;
		$total_row 		= get_wpcptpm_result();
        $page_count 	= (int)ceil($total_row / $per_page);
		if( isset( $_GET['search-label'] ) ){
			$label = $_GET['search-label'];
			$sql = "SELECT * FROM `".$wpdb->prefix.WPCPTPM_DB_MARKUP ."` WHERE `p2p_markup_service` LIKE '%$label%' ORDER BY `p2p_markup_service` ASC LIMIT {$offset}, {$per_page}";
		}else{
			$sql = "SELECT * FROM `".$wpdb->prefix.WPCPTPM_DB_MARKUP ."` ORDER BY `p2p_markup_id` ASC LIMIT {$offset}, {$per_page}";
		}
		$wpcptpm_markup 	= $wpdb->get_results( $sql );

        $pagelink = admin_url( 'admin.php?page=wpcptpm-settings' );
        require_once( wpcptpm_admin_include_template('postcode-settings.tpl') );
    }
   
    /*** ADMIN ***/
    function wpcptpm_admin_enqueue_scripts() {
        global $wpcargo;

        // Style

		wp_enqueue_style( 'wpcptpm-styles', WPCPTPM_URL . 'admin/assets/css/styles.css', WPCPTPM_VERSION );
		wp_register_script( 'wpcptpm-scripts', WPCPTPM_URL. 'admin/assets/js/scripts.js', array( 'jquery' ), WPCPTPM_VERSION, true );
		wp_enqueue_script( 'wpcptpm-scripts' );
        
        wp_localize_script('wpcptpm-scripts', 'wpcptpm_ajax_obj', array(
            'ajaxurl'           => admin_url('admin-ajax.php'),
            'deleteRepeaterMsg' => wpc_ccp_remove_package_msg(),
            'inputCheckerMsg'   => wpc_ccp_input_checker_msg(),
            'loadingAjaxMsg'    => wpc_ccp_fetch_rate_msg(),
            'orderConfirmMsg'   => wpc_ccp_select_rate_msg(),
            'saveTrackingMsg'   => wpc_ccp_save_tracking_msg(),
            'list_type'         => json_encode(get_option('api_rows')),
            'restricted_origin'         => json_encode(get_option('restricted_location_origin_postcode')),
            'restricted_destination'         => json_encode(get_option('restricted_location_destination_postcode')),
            'WPCCP_URL'         => WPCCP_URL
        ));
    }
}
$wpcptpm_class = new WPCPTPM_CLASS;