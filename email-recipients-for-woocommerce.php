<?php
/**
 * Plugin Name: Multiple Email Recipients for WooCommerce
 * Plugin URI: https://wordpress.org/plugins/email-recipients-for-woocommerce/
 * Description: Set custom recipients for WooCommerce emails.
 * Version: 2.1.0
 * Author: Algoritmika Ltd
 * Author URI: https://profiles.wordpress.org/algoritmika/
 * Requires PHP: 7.4
 * Text Domain: email-recipients-for-woocommerce
 * Domain Path: /langs
 * WC tested up to: 11.3
 * Requires Plugins: woocommerce
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package Algoritmika\WC_Email_Recipients
 */

defined( 'ABSPATH' ) || exit;

if ( 'email-recipients-for-woocommerce.php' === basename( __FILE__ ) ) {
	if ( ! function_exists( 'alg_wc_email_recipients_is_pro_activated' ) ) {
		/**
		 * Check if Pro plugin version is activated.
		 *
		 * @version 2.1.0
		 * @since   1.2.0
		 */
		function alg_wc_email_recipients_is_pro_activated() {
			$plugin = 'email-recipients-for-woocommerce-pro/email-recipients-for-woocommerce-pro.php';
			return (
				in_array(
					$plugin,
					(array) get_option( 'active_plugins', array() ),
					true
				) ||
				(
					is_multisite() &&
					array_key_exists(
						$plugin,
						(array) get_site_option( 'active_sitewide_plugins', array() )
					)
				)
			);
		}
	}

	if ( alg_wc_email_recipients_is_pro_activated() ) {
		defined( 'ALG_WC_EMAIL_RECIPIENTS_FILE_FREE' ) || define( 'ALG_WC_EMAIL_RECIPIENTS_FILE_FREE', __FILE__ );
		return;
	}
}

/**
 * Plugin version.
 */
defined( 'ALG_WC_EMAIL_RECIPIENTS_VERSION' ) || define( 'ALG_WC_EMAIL_RECIPIENTS_VERSION', '2.1.0' );

/**
 * Plugin file.
 */
defined( 'ALG_WC_EMAIL_RECIPIENTS_FILE' ) || define( 'ALG_WC_EMAIL_RECIPIENTS_FILE', __FILE__ );

/**
 * Include main class file.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-alg-wc-email-recipients.php';

if ( ! function_exists( 'alg_wc_email_recipients' ) ) {
	/**
	 * Returns the main instance of Alg_WC_Email_Recipients to prevent the need to use globals.
	 *
	 * @version 1.0.0
	 * @since   1.0.0
	 */
	function alg_wc_email_recipients() {
		return Alg_WC_Email_Recipients::instance();
	}
}

/**
 * Initialize the plugin.
 */
add_action( 'plugins_loaded', 'alg_wc_email_recipients' );
