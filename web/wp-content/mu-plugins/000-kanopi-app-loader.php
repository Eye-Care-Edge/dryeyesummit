<?php
/**
 * Plugin Name: Kanopi MU Plugin Application Loader
 * Author: Kanopi, Inc.
 * Author URI: https://kanopi.com
 * Description: Kanopi Autoloader initializes Composer based Autoloader along with required plugins
 *
 * @wordpress-plugin
 * Version: 1.0.0
 */

// Run the autoloader for the site if not loaded externally
if ( ! class_exists( 'Kanopi\Assets\Registry\WordPress' ) ) {
	if ( ! file_exists( WP_CONTENT_DIR . '/mu-plugins/vendor/autoload.php' ) ) {
		wp_die( 'Unable to run theme autoloader.' );
	}

	include_once WP_CONTENT_DIR . '/mu-plugins/vendor/autoload.php';
}
