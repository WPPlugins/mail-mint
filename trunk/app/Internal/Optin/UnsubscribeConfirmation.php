<?php
/**
 * Handles unsubscription process
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Internal\Optin;

use Mint\MRM\DataBase\Models\ContactModel;
use Mint\MRM\DataBase\Models\EmailModel;
use MRM\Common\MrmCommon;

/**
 * UnsubscribeConfirmation class.
 *
 * @since 1.1.0
 */
class UnsubscribeConfirmation {


	/**
	 * Class instance.
	 *
	 * @var UnsubscribeConfirmation instance
	 */
	protected static $instance = null;

	/**
	 * Get class instance.
	 */
	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}


	/**
	 * OptinConfirmation constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'unsubscribe_confirmation_page' ), 9999 );
		add_action( 'init', array( $this, 'unsubscribe_confirmation' ), 9999 );
	}


	/**
	 * Unsubscribe confirmation by the contact
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function unsubscribe_confirmation_page() {
		$get = MrmCommon::get_sanitized_get_post();
		$get = isset( $get[ 'get' ] ) ? $get[ 'get' ] : array();
		if ( isset( $get[ 'mrm' ] ) && isset( $get[ 'route' ] ) && 'unsubscribe' === $get[ 'route' ] ) {
			$hash                 = isset( $get[ 'hash' ] ) ? $get[ 'hash' ] : '';
            $contact_hash         = EmailModel::get_contact_id_by_hash( $hash );
            $contact_id           = isset( $contact_hash[ 'contact_id' ] ) ? $contact_hash[ 'contact_id' ] : false;
            $contact              = ContactModel::get($contact_id);
			$contact_status       = isset( $contact[ 'status' ] ) ? $contact[ 'status' ] : '';
			$unsubscribe_settings = get_option( '_mrm_general_unsubscriber_settings' );
			$default_page_id      = MrmCommon::get_page_id_by_slug( 'unsubscribe_confirmation' );

			if ( $contact_id && 'subscribed' === $contact_status ) {
				$page_id      = isset( $unsubscribe_settings[ 'confirmation_page_id' ] ) ? $unsubscribe_settings[ 'confirmation_page_id' ] : $default_page_id;
				$redirect_url = $page_id ? get_permalink( $page_id ) : '';
				exit( wp_redirect( esc_url( add_query_arg( 'hash', $hash, $redirect_url ) ) ) ); //phpcs:ignore
			}
		}
	}


	/**
	 * Unsubscribe confirmation by the contact
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function unsubscribe_confirmation() {
		// get sanitized GET request data.
		$get = MrmCommon::get_sanitized_get_post();
		$get = isset( $get[ 'get' ] ) ? $get[ 'get' ] : array();

		// check if the correct route is accessed.
		if ( isset( $get[ 'mrm' ] ) && isset( $get[ 'route' ] ) && 'unsubscribe-confirmation' === $get[ 'route' ] ) {
			// get the contact's unique hash.
			$hash = isset( $get[ 'hash' ] ) ? $get[ 'hash' ] : '';

			// get the contact's ID by their unique hash.
			$contact_id = EmailModel::get_contact_id_by_hash( $hash );
			$contact_id = isset( $contact_id[ 'contact_id' ] ) ? $contact_id[ 'contact_id' ] : false;

			// get the contact's information.
			$contact        = ContactModel::get( $contact_id );
			$contact_status = isset( $contact[ 'status' ] ) ? $contact[ 'status' ] : '';

			// get the plugin's unsubscribe settings.
			$unsubscribe_settings = get_option( '_mrm_general_unsubscriber_settings' );
			$confirmation_type    = isset( $unsubscribe_settings[ 'confirmation_type' ] ) ? $unsubscribe_settings[ 'confirmation_type' ] : 'redirect-page';
			$broadcast_email      = EmailModel::get_broadcast_email_by_hash( $hash );
			$broadcast_email_id   = isset( $broadcast_email['id'] ) ? $broadcast_email['id'] : '';

			// check if the contact is subscribed.
			if ( $contact_id && 'subscribed' === $contact_status ) {
				if ( 'redirect' === $confirmation_type || 'redirect-page' === $confirmation_type ) {

					// update the contact's subscription status.
					ContactModel::update_subscription_status( $contact_id, 'unsubscribed' );
					EmailModel::insert_or_update_email_meta( 'is_unsubscribe', 1, $broadcast_email_id );

					// if redirecting to a page, get the page's URL.
					if ( 'redirect-page' === $confirmation_type ) {
						$page_id      = isset( $unsubscribe_settings[ 'page_id' ] ) ? $unsubscribe_settings[ 'page_id' ] : '';
						$redirect_url = $page_id ? get_permalink( $page_id ) : home_url();
					}

					// if no page URL is available, get the URL from settings.
					if ( empty( $redirect_url ) ) {
						$redirect_url = isset( $unsubscribe_settings[ 'url' ] ) ? esc_url( $unsubscribe_settings[ 'url' ] ) : false;
					}

					// check if the URL is valid before redirecting.
					if ( $redirect_url && MrmCommon::is_valid_url( $redirect_url ) ) {
						exit( wp_redirect( $redirect_url ) ); //phpcs:ignore
					}
				}
			}
		}
	}
}
