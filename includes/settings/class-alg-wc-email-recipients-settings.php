<?php
/**
 * Email Recipients for WooCommerce - Settings
 *
 * @version 1.4.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_Email_Recipients\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Email_Recipients_Settings' ) ) :

	/**
	 * Alg_WC_Email_Recipients_Settings class.
	 *
	 * @version 1.4.0
	 * @since   1.0.0
	 */
	class Alg_WC_Email_Recipients_Settings extends WC_Settings_Page {

		/**
		 * Constructor.
		 *
		 * @version 1.4.0
		 * @since   1.0.0
		 */
		public function __construct() {
			$this->id    = 'alg_wc_email_recipients';
			$this->label = __( 'Email Recipients', 'email-recipients-for-woocommerce' );

			parent::__construct();

			add_filter( 'woocommerce_admin_settings_sanitize_option', array( $this, 'alg_wc_er_sanitize' ), PHP_INT_MAX, 3 );

			// Sections.
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-email-recipients-settings-section.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-email-recipients-settings-general.php';
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-email-recipients-settings-forwarding.php';
		}

		/**
		 * Sanitize.
		 *
		 * @version 1.2.1
		 * @since   1.2.1
		 *
		 * @param mixed $value     Sanitized value.
		 * @param array $option    Option array.
		 * @param mixed $raw_value Raw value.
		 *
		 * @return mixed Sanitized value.
		 */
		public function alg_wc_er_sanitize( $value, $option, $raw_value ) {
			if ( ! empty( $option['alg_wc_er_sanitize'] ) ) {
				switch ( $option['alg_wc_er_sanitize'] ) {
					case 'textarea':
						return wp_kses_post( trim( $raw_value ) );
					default:
						$func = $option['alg_wc_er_sanitize'];
						return ( function_exists( $func ) ? $func( $raw_value ) : $value );
				}
			}
			return $value;
		}

		/**
		 * Get settings.
		 *
		 * @version 1.1.1
		 * @since   1.0.0
		 */
		public function get_settings() {
			global $current_section;
			return array_merge(
				apply_filters( 'woocommerce_get_settings_' . $this->id . '_' . $current_section, array() ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
				array(
					array(
						'title' => __( 'Reset Settings', 'email-recipients-for-woocommerce' ),
						'type'  => 'title',
						'id'    => $this->id . '_' . $current_section . '_reset_options',
					),
					array(
						'title'    => __( 'Reset section settings', 'email-recipients-for-woocommerce' ),
						'desc'     => '<strong>' . __( 'Reset', 'email-recipients-for-woocommerce' ) . '</strong>',
						'desc_tip' => __( 'Check the box and save changes to reset.', 'email-recipients-for-woocommerce' ),
						'id'       => $this->id . '_' . $current_section . '_reset',
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => $this->id . '_' . $current_section . '_reset_options',
					),
				)
			);
		}

		/**
		 * Maybe reset settings.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function maybe_reset_settings() {
			global $current_section;
			if ( 'yes' === get_option( $this->id . '_' . $current_section . '_reset', 'no' ) ) {
				foreach ( $this->get_settings() as $value ) {
					if ( isset( $value['id'] ) ) {
						$id = explode( '[', $value['id'] );
						delete_option( $id[0] );
					}
				}
				add_action(
					'admin_notices',
					array( $this, 'admin_notices_settings_reset_success' ),
					PHP_INT_MAX
				);
			}
		}

		/**
		 * Admin notices settings reset success.
		 *
		 * @version 1.3.0
		 * @since   1.0.0
		 */
		public function admin_notices_settings_reset_success() {
			echo '<div class="notice notice-success is-dismissible"><p><strong>' .
				esc_html__( 'Your settings have been reset.', 'email-recipients-for-woocommerce' ) .
			'</strong></p></div>';
		}

		/**
		 * Save.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function save() {
			parent::save();
			$this->maybe_reset_settings();
		}
	}

endif;

return new Alg_WC_Email_Recipients_Settings();
