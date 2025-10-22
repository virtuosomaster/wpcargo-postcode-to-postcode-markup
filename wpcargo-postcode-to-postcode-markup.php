<?php 

/**
 * Plugin Name: WPCargo Postcode to Postcode Markup    
 * Plugin URI: http://wpcargo.com/
 * Description: WPCargo Postcode to Postcode Markup 
 * Text domain: wpcptpm-domain
 * Author: WPCargo Karl
 * Domain Path: /languages
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) {
  exit;
}


# define constants
define('WPCPTPM_FILE', __FILE__ );
define('WPCPTPM_URL', plugin_dir_url(WPCPTPM_FILE));
define('WPCPTPM_PATH', plugin_dir_path(WPCPTPM_FILE));
define('WPCPTPM_TEXTDOMAIN', 'wpcptpm-domain');
define('WPCPTPM_VERSION', '1.0.0');
define('WPCPTPM_DB_VERSION', '1.0');
define('WPCPTPM_HOME_URL', home_url());
define('WPCPTPM_BASENAME', plugin_basename(__FILE__));
define('WPCPTPM_PER_PAGE', 24 );
define( 'WPCPTPM_DB_MARKUP', 'p2p_markup' );

# include files
include_once( WPCPTPM_PATH.'includes/function.php' );
include_once( WPCPTPM_PATH.'admin/includes/function.php' );
include_once( WPCPTPM_PATH.'admin/includes/ajax.php' );
include_once( WPCPTPM_PATH.'admin/includes/hooks.php' );
include_once( WPCPTPM_PATH.'admin/classes/wpcptpm-class.php' );
require_once( WPCPTPM_PATH.'admin/includes/wpcptpm-install-db.php');
require_once( WPCPTPM_PATH.'admin/includes/import-export.php');

register_activation_hook(__FILE__, array( 'WPCPTPM_Install_DB', 'wpcptpm_plugin_activated' ) );