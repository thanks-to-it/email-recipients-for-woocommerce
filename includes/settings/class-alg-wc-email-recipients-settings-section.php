<?php
/**
 * Email Recipients for WooCommerce - Section Settings
 *
 * @version 2.0.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_Email_Recipients\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Email_Recipients_Settings_Section' ) ) :

	/**
	 * Alg_WC_Email_Recipients_Settings_Section class.
	 *
	 * @version 2.0.0
	 * @since   1.0.0
	 */
	class Alg_WC_Email_Recipients_Settings_Section {

		/**
		 * ID.
		 *
		 * @since 1.3.0
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @since 1.3.0
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Constructor.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_filter(
				'woocommerce_get_sections_alg_wc_email_recipients',
				array( $this, 'settings_section' )
			);
			add_filter(
				'woocommerce_get_settings_alg_wc_email_recipients_' . $this->id,
				array( $this, 'get_settings' ),
				PHP_INT_MAX
			);
		}

		/**
		 * Settings section.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param array $sections Sections.
		 *
		 * @return array Modified sections.
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = $this->desc;
			return $sections;
		}
	}

endif;
