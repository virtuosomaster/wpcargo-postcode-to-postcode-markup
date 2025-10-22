<?php
class WPCPTPM_Install_DB{
    public static function wpcptpm_plugin_activated(){
		global $wpdb;
		$p2p_markup = $wpdb->prefix . WPCPTPM_DB_MARKUP;
		if($wpdb->get_var("SHOW TABLES LIKE '$p2p_markup'") != $p2p_markup) {
			$charset_collate = $wpdb->get_charset_collate();
			$wpcptpm_sql  = "CREATE TABLE IF NOT EXISTS $p2p_markup (
							`p2p_markup_id` int(100) NOT NULL auto_increment,
							`p2p_markup_service` VARCHAR(255) NOT NULL,
							`p2p_markup_origin` VARCHAR(255) NOT NULL,
							`p2p_markup_destination` VARCHAR(255) NOT NULL,
							`p2p_markup_value` INT(100) NOT NULL,
							PRIMARY KEY `p2p_markup_id` (`p2p_markup_id`)
							) $charset_collate;";
			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
			dbDelta($wpcptpm_sql);
		}
	}
}