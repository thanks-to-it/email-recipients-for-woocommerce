<?php
/**
 * Email Recipients for WooCommerce - Main Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_Email_Recipients
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Email_Recipients' ) ) :

	/**
	 * Alg_WC_Email_Recipients main class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	final class Alg_WC_Email_Recipients {

		/**
		 * Plugin version.
		 *
		 * @since 1.0.0
		 *
		 * @var string
		 */
		public $version = ALG_WC_EMAIL_RECIPIENTS_VERSION;

		/**
		 * Core.
		 *
		 * @since 1.3.0
		 *
		 * @var Alg_WC_Email_Recipients_Core
		 */
		public $core;

		/**
		 * The single instance of the class.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @var Alg_WC_Email_Recipients
		 */
		protected static $instance = null;

		/**
		 * Main Alg_WC_Email_Recipients Instance.
		 *
		 * Ensures only one instance of Alg_WC_Email_Recipients is loaded or can be loaded.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 *
		 * @static
		 *
		 * @return Alg_WC_Email_Recipients
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Alg_WC_Email_Recipients Constructor.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @access public
		 */
		public function __construct() {
			// Check for active plugins.
			if ( ! function_exists( 'WC' ) ) {
				return;
			}

			// Set up localization.
			add_action( 'init', array( $this, 'localize' ) );

			// Declare compatibility with custom order tables for WooCommerce.
			add_action( 'before_woocommerce_init', array( $this, 'wc_declare_compatibility' ) );

			// Pro.
			if ( 'email-recipients-for-woocommerce-pro.php' === basename( ALG_WC_EMAIL_RECIPIENTS_FILE ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'pro/class-alg-wc-email-recipients-pro.php';
			}

			// Include required files.
			$this->includes();

			// Admin.
			if ( is_admin() ) {
				$this->admin();
			}
		}

		/**
		 * Localize.
		 *
		 * @version 1.2.0
		 * @since   1.1.1
		 */
		public function localize() {
			load_plugin_textdomain(
				'email-recipients-for-woocommerce',
				false,
				dirname( plugin_basename( ALG_WC_EMAIL_RECIPIENTS_FILE ) ) . '/langs/'
			);
		}

		/**
		 * WC declare compatibility.
		 *
		 * @version 1.3.0
		 * @since   1.3.0
		 *
		 * @see https://developer.woocommerce.com/docs/hpos-extension-recipe-book/
		 */
		public function wc_declare_compatibility() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				$files = (
					defined( 'ALG_WC_EMAIL_RECIPIENTS_FILE_FREE' ) ?
					array( ALG_WC_EMAIL_RECIPIENTS_FILE, ALG_WC_EMAIL_RECIPIENTS_FILE_FREE ) :
					array( ALG_WC_EMAIL_RECIPIENTS_FILE )
				);
				foreach ( $files as $file ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
						'custom_order_tables',
						$file,
						true
					);
				}
			}
		}

		/**
		 * Includes.
		 *
		 * @version 1.4.0
		 * @since   1.0.0
		 */
		public function includes() {
			// Core.
			$this->core = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-email-recipients-core.php';
		}

		/**
		 * Admin.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function admin() {
			// Action links.
			add_filter(
				'plugin_action_links_' . plugin_basename( ALG_WC_EMAIL_RECIPIENTS_FILE ),
				array( $this, 'action_links' )
			);

			// Settings.
			add_filter(
				'woocommerce_get_settings_pages',
				array( $this, 'add_woocommerce_settings_tab' )
			);

			// Version updated.
			if ( get_option( 'alg_wc_email_recipients_version', '' ) !== $this->version ) {
				add_action( 'admin_init', array( $this, 'version_updated' ) );
			}
		}

		/**
		 * Action links.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @param mixed $links Plugin action links.
		 *
		 * @return array
		 */
		public function action_links( $links ) {
			$custom_links = array();

			$custom_links[] = '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=alg_wc_email_recipients' ) . '">' .
				__( 'Settings', 'email-recipients-for-woocommerce' ) .
			'</a>';

			return array_merge( $custom_links, $links );
		}

		/**
		 * Add WooCommerce settings tab.
		 *
		 * @version 1.4.0
		 * @since   1.0.0
		 *
		 * @param array $settings WooCommerce settings array.
		 *
		 * @return array Modified WooCommerce settings array.
		 */
		public function add_woocommerce_settings_tab( $settings ) {
			$settings[] = require_once plugin_dir_path( __FILE__ ) . 'settings/class-alg-wc-email-recipients-settings.php';
			return $settings;
		}

		/**
		 * Version updated.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function version_updated() {
			update_option( 'alg_wc_email_recipients_version', $this->version );
		}

		/**
		 * Plugin URL.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_url() {
			return untrailingslashit( plugin_dir_url( ALG_WC_EMAIL_RECIPIENTS_FILE ) );
		}

		/**
		 * Plugin path.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 *
		 * @return string
		 */
		public function plugin_path() {
			return untrailingslashit( plugin_dir_path( ALG_WC_EMAIL_RECIPIENTS_FILE ) );
		}
	}

endif;
