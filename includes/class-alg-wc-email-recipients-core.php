<?php
/**
 * Email Recipients for WooCommerce - Core Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_Email_Recipients
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_Email_Recipients_Core' ) ) :

	/**
	 * Alg_WC_Email_Recipients_Core class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	class Alg_WC_Email_Recipients_Core {

		/**
		 * Recipient options.
		 *
		 * @since 1.3.0
		 *
		 * @var array
		 */
		public $recipient_options;

		/**
		 * CC email.
		 *
		 * @since 1.3.0
		 *
		 * @var string
		 */
		public $cc_email;

		/**
		 * BCC email.
		 *
		 * @since 1.3.0
		 *
		 * @var string
		 */
		public $bcc_email;

		/**
		 * Constructor.
		 *
		 * @version 1.2.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'init' ) );
		}

		/**
		 * Init.
		 *
		 * @version 2.1.0
		 * @since   1.0.0
		 */
		public function init() {
			// Recipients.
			if ( 'yes' === get_option( 'alg_wc_email_recipients_section_enabled', 'yes' ) ) {
				if ( class_exists( 'WC_Emails' ) ) {
					$this->recipient_options = get_option( 'alg_wc_email_recipients', array() );
					$wc_emails               = WC_Emails::instance();
					foreach ( $wc_emails->emails as $wc_email ) {
						if ( ! empty( $this->recipient_options[ $wc_email->id ] ) ) {
							add_filter(
								'woocommerce_email_recipient_' . $wc_email->id,
								array( $this, 'custom_recipient' ),
								PHP_INT_MAX,
								2
							);
						}
					}
				}
			}

			// Email forwarding.
			if ( 'yes' === get_option( 'alg_wc_email_recipients_forwarding_section_enabled', 'no' ) ) {
				$this->cc_email = (string) get_option( 'alg_wc_email_recipients_cc_email', '' );
				if ( '' !== $this->cc_email ) {
					add_filter(
						'woocommerce_email_headers',
						array( $this, 'add_cc_email' ),
						PHP_INT_MAX,
						3
					);
				}
				$this->bcc_email = (string) get_option( 'alg_wc_email_recipients_bcc_email', '' );
				if ( '' !== $this->bcc_email ) {
					add_filter(
						'woocommerce_email_headers',
						array( $this, 'add_bcc_email' ),
						PHP_INT_MAX,
						3
					);
				}
			}

			// Action.
			do_action( 'alg_wc_email_recipients_init' );
		}

		/**
		 * Add BCC email.
		 *
		 * @version 2.0.0
		 * @since   1.1.0
		 *
		 * @param string $email_headers Email headers.
		 * @param string $id            Email ID.
		 * @param object $_object       Email object (order).
		 *
		 * @return string Modified email headers.
		 *
		 * @todo (feature) Per email (i.e., per `$id`) (same in `add_cc_email()`).
		 */
		public function add_bcc_email( $email_headers, $id, $_object ) {
			return (
				$this->do_forward( $_object, 'bcc' ) ?
				$email_headers . 'Bcc: ' . $this->bcc_email . "\r\n" :
				$email_headers
			);
		}

		/**
		 * Add CC email.
		 *
		 * @version 2.0.0
		 * @since   1.1.0
		 *
		 * @param string $email_headers Email headers.
		 * @param string $id            Email ID.
		 * @param object $_object       Email object (order).
		 *
		 * @return string Modified email headers.
		 */
		public function add_cc_email( $email_headers, $id, $_object ) {
			return (
				$this->do_forward( $_object, 'cc' ) ?
				$email_headers . 'Cc: ' . $this->cc_email . "\r\n" :
				$email_headers
			);
		}

		/**
		 * Do forward.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @param WC_Order $order     Order object.
		 * @param string   $cc_or_bcc 'cc' or 'bcc'.
		 *
		 * @return bool Whether to forward the email.
		 *
		 * @todo (feature) Optionally always forward non-order emails, i.e., `! is_a( $order, 'WC_Order' )`.
		 */
		public function do_forward( $order, $cc_or_bcc ) {
			// Order status.
			$order_statuses = get_option( "alg_wc_email_recipients_{$cc_or_bcc}_order_status", array() );
			if ( ! empty( $order_statuses ) ) {
				if (
					! is_a( $order, 'WC_Order' ) ||
					! in_array( 'wc-' . $order->get_status(), $order_statuses, true )
				) {
					return false;
				}
			}

			// Order downloadable products.
			$order_downloadable_products = get_option(
				"alg_wc_email_recipients_{$cc_or_bcc}_order_downloadable_products",
				''
			);
			if ( ! empty( $order_downloadable_products ) ) {
				if ( ! is_a( $order, 'WC_Order' ) ) {
					return false;
				}

				$order_items           = $order->get_items();
				$total_products        = count( $order_items );
				$downloadable_products = 0;
				foreach ( $order_items as $item ) {
					if (
						is_a( $item, 'WC_Order_Item_Product' ) &&
						( $product = $item->get_product() ) && // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.FoundInControlStructure, Generic.CodeAnalysis.AssignmentInCondition.Found
						$product->is_downloadable()
					) {
						++$downloadable_products;
					}
				}

				$downloadable_passed = true;
				switch ( $order_downloadable_products ) {
					case 'downloadable':         // Forward only when all order products are downloadable.
						$downloadable_passed = ( $total_products === $downloadable_products );
						break;

					case 'downloadable_one':     // Forward only when at least one order product is downloadable.
						$downloadable_passed = ( 0 !== $downloadable_products );
						break;

					case 'not_downloadable':     // Forward only when all order products are not downloadable.
						$downloadable_passed = ( 0 === $downloadable_products );
						break;

					case 'not_downloadable_one': // Forward only when at least one order product is not downloadable.
						$downloadable_passed = ( $total_products !== $downloadable_products );
						break;
				}

				if ( ! $downloadable_passed ) {
					return false;
				}
			}

			// Passed.
			return true;
		}

		/**
		 * Custom recipient.
		 *
		 * @version 1.3.0
		 * @since   1.0.0
		 *
		 * @param string $recipient The current recipient email.
		 * @param object $_object   The current object (e.g., order).
		 *
		 * @return string The modified recipient email.
		 *
		 * @todo (dev) `( $_object && is_object( $_object ) && is_a( $_object, 'WC_Order' ) && is_callable( array( $_object, 'get_billing_email' ) ) ? ... )`?
		 * @todo (feature) Add `low_stock`, `backorder` etc. emails here?
		 */
		public function custom_recipient( $recipient, $_object ) {
			$wc_email_id = current_filter();
			$prefix      = 'woocommerce_email_recipient_';
			if ( substr( $wc_email_id, 0, strlen( $prefix ) ) === $prefix ) {
				$wc_email_id  = substr( $wc_email_id, strlen( $prefix ) );
				$placeholders = array(
					'%customer%' => ( is_a( $_object, 'WC_Order' ) ? $_object->get_billing_email() : '' ),
					'%admin%'    => get_option( 'admin_email' ),
					'%default%'  => $recipient,
				);
				return str_replace(
					array_keys( $placeholders ),
					$placeholders,
					$this->recipient_options[ $wc_email_id ]
				);
			}
			return $recipient;
		}
	}

endif;

return new Alg_WC_Email_Recipients_Core();
