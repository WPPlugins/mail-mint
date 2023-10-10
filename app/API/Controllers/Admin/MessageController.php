<?php
/**
 * REST API Message Controller
 *
 * Handles requests to the messages endpoint.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Admin\API\Controllers;

use Mint\MRM\DataBase\Models\ContactModel;
use Mint\MRM\DataBase\Models\EmailModel;
use Mint\MRM\DataStores\MessageData;
use Mint\Mrm\Internal\Traits\Singleton;
use Mint\MRM\Utilites\Helper\Email;
use MRM\Common\MrmCommon;
use WP_REST_Request;

/**
 * This is the main class that controls the messages feature. Its responsibilities are:
 *
 * - Create or update a message
 * - Delete single or multiple messages
 * - Retrieve single or multiple messages
 *
 * @package Mint\MRM\Admin\API\Controllers
 */
class MessageController extends AdminBaseController {


	use Singleton;

	/**
	 * API values after sanitization
	 *
	 * @var array
	 * @since 1.0.0
	 */
	private $args = array();


	/**
	 * API values after sanitization
	 *
	 * @var array
	 * @since 1.0.0
	 */
	private $meta_args = array();


	/**
	 * Send an email to contact
	 * Stores email information to database
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return bool|WP_REST_Response
	 * @since 1.0.0
	 */
	public function create_or_update( WP_REST_Request $request ) {
		// Get values from API.
		$params     = MrmCommon::get_api_params_values( $request );

		// Get sender id and contact id from request.
		$sender_id     = isset( $params['sender_id'] ) ? sanitize_text_field( $params['sender_id'] ) : null;
		$contact_id    = isset( $params['contact_id'] ) ? sanitize_text_field( $params['contact_id'] ) : null;
		$email_address = isset( $params['email_address'] ) ? sanitize_text_field( $params['email_address'] ) : null;

		// Prepare email information array.
		$this->args = array(
			'email_address' => $email_address,
			'email_subject' => isset( $params['email_subject'] ) ? sanitize_text_field( $params['email_subject'] ) : null,
			'email_body'    => isset( $params['email_body'] ) ? html_entity_decode( $params['email_body'] ) : null,
			'contact_id'	=> $contact_id,
			'email_hash'	=> MrmCommon::get_rand_hash( $email_address )
		);

		// Email address valiation.
		if ( empty( $this->args['email_address'] ) ) {
			return $this->get_error_response( __( 'Email address is mandatory', 'mrm' ), 200 );
		}

		// Email subject validation.
		if ( empty( $this->args['email_subject'] ) ) {
			return $this->get_error_response( __( 'Email subject is mandatory', 'mrm' ), 200 );
		}

		// Email body validation.
		if ( empty( $this->args['email_body'] ) ) {
			return $this->get_error_response( __( 'Email body is mandatory', 'mrm' ), 200 );
		}

		// Prepare message data.
		$message = new MessageData( $this->args );

		// Insert email and email meta inforamtion.
		$inserted_email_id = EmailModel::insert( $this->args );

		$this->meta_args = array(
			'mint_email_id' => $inserted_email_id,
			'meta_key' 		=> 'sender_id',
			'meta_value'    => $sender_id,
			'created_at'    => current_time( 'mysql' )
		);
		EmailModel::insert_broadcast_email_meta( $this->meta_args );

		// Sent email to contact
		$sent = $this->send_message( $message, $contact_id );
		if ( $sent ) {
			EmailModel::update( $inserted_email_id, 'status', 'sent' );
			return $this->get_success_response( __( 'Email has been sent successfully', 'mrm' ), 201 );
		}

		EmailModel::update( $inserted_email_id, 'status', 'failed' );
		return $this->get_error_response( __( 'Email not sent', 'mrm' ), 200 );
	}

	/**
	 * Get all emails for a contact
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_RESR_Response
	 *
	 * @since 1.0.0
	 */
	public function get_all_emails( WP_REST_Request $request ) {
		// Get values from API.
		$params = MrmCommon::get_api_params_values( $request );

		$page     = isset( $params['page'] ) ? $params['page'] : 1;
		$per_page = isset( $params['per-page'] ) ? $params['per-page'] : 25;
		$offset   = ( $page - 1 ) * $per_page;

		// Note Search keyword.
		$search = isset( $params['search'] ) ? sanitize_text_field( $params['search'] ) : '';

		$emails = EmailModel::get_emails_to_contact( $offset, $per_page, $search, $params['contact_id'] );

		if ( isset( $emails ) ) {
			return $this->get_success_response( __( 'Query Successfull', 'mrm' ), 200, $emails );
		}
		return $this->get_error_response( __( 'Failed to get data', 'mrm' ), 400 );
	}



	/**
	 * Send a message to contact
	 *
	 * @param mixed $message Single message object.
	 * @return bool
	 * @since 1.0.0
	 */
	public function send_message( $message, $contact_id ) {

		$contact = ContactModel::get( $contact_id );
		$hash    = isset( $contact['hash'] ) ? $contact['hash'] : '';

		$to      = $message->get_receiver_email();
		$subject = $message->get_email_subject();

		$sanitize_server = MrmCommon::get_sanitized_get_post();
		$sanitize_server = !empty( $sanitize_server[ 'server' ] ) ? $sanitize_server[ 'server' ] : array();
		$server          = !empty( $sanitize_server['SERVER_PROTOCOL'] ) ? $sanitize_server['SERVER_PROTOCOL'] : '';
		$protocol        = strpos( strtolower( $server ), 'https' ) === false ? 'http' : 'https';
		$domain_link     = $protocol . '://' . $sanitize_server['HTTP_HOST'];

        $get_preference_url = MrmCommon::get_default_preference_page_id_title();
		$body = $message->get_email_body();
        $preference_link = add_query_arg(
            array(
                'mrm'   => 1,
                'route' => 'mrm-preference',
                'hash'  => $hash,
            ),
            $get_preference_url
        );
        $unsubscribe_link = site_url( '?mrm=1&route=unsubscribe&hash=' . $hash );
        $body = str_replace( 'http://', '', $body );
        $body = str_replace( '{{preference_link}}', $preference_link, $body );
        $body = str_replace( '{{unsubscribe_link}}', $unsubscribe_link, $body );
        $body = Email::get_mail_template( $body, $domain_link, $hash );
		$headers = Email::get_mail_header();

		try {
			return wp_mail( $to, $subject, $body, $headers );
		} catch ( \Exception $e ) {
			return false;
		}
	}


	/**
	 * Get all emails from the database to a contact or entire users
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function get_all( WP_REST_Request $request ) {
		// Get values from API.
		$params = MrmCommon::get_api_params_values( $request );

		$page     = isset( $params['page'] ) ? $params['page'] : 1;
		$per_page = isset( $params['per-page'] ) ? $params['per-page'] : 25;
		$offset   = ( $page - 1 ) * $per_page;

		// Contact Search keyword.
		$search     = isset( $params['search'] ) ? sanitize_text_field( $params['search'] ) : '';
		$contact_id = isset( $params['contact_id'] ) ? sanitize_text_field( $params['contact_id'] ) : null;

		$emails = EmailModel::get_emails_to_contact( $offset, $per_page, $search, $contact_id );
		if ( isset( $emails ) ) {
			return $this->get_success_response( __( 'Query Successfull', 'mrm' ), 200, $emails );
		}
		return $this->get_error_response( __( 'Failed to get data', 'mrm' ), 400 );
	}


	/**
	 * Get all emails for a specific contact
	 *
	 * @param mixed $contact Single contact object.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_messages_to_contact( $contact ) {
		$contact_id       = isset( $contact['id'] ) ? $contact['id'] : '';
		$contact['messages'] = EmailModel::get_emails_to_contact_details( $contact_id );
		$contact['messages'] = array_map(
			function( $message ) {
				if ( isset( $message['created_at'] ) ) {
					$message['created_time'] = $message['created_at'];
					$message['created_at']   = human_time_diff( strtotime( $message['created_at'] ), current_time( 'timestamp' ) ); //phpcs:disable
				}
				if ( isset( $message['created_by'] ) && ! empty( $message['created_by'] ) ) {
					$user_meta          = get_userdata( $message['created_by'] );
					$message['created_by'] = $user_meta->data->user_login;
				}
				return $message;
			},
			$contact['messages']
		);
		return $contact;
	}


	/**
	 * TODO: use this function to get single email
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return void
	 */
	public function get_single( WP_REST_Request $request ) {
	}


	/**
	 * TODO: use this function to delete multiple emails
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return void
	 */
	public function delete_all( WP_REST_Request $request ) {
	}


	/**
	 * TODO: use this function to delete single email
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return void
	 */
	public function delete_single( WP_REST_Request $request ) {
	}


	/**
	 * Send double optin email
	 *
	 * @param mixed $contact_id Contact Id to get contact information.
	 *
	 * @return array|bool|\WP_Error
	 * @since 1.0.0
	 */
	public function send_double_opt_in( $contact_id ) {
		$contact = ContactModel::get( $contact_id );

		// Contact status check and validation.
		$status = isset( $contact['status'] ) ? $contact['status'] : '';
		if ( 'subscribed' === $status ) {
			return $this->get_error_response( __( 'Contact Already Subscribed', 'mrm' ), 400 );
		}

		if ( 'unsubscribed' === $status ) {
			return $this->get_error_response( __( 'Unsubscribed contacts will not receive the double optin email.', 'mrm' ), 400 );
		}

        $get_preference_url = MrmCommon::get_default_preference_page_id_title();

		// Get double opt-in settings.
		$default  = MrmCommon::double_optin_default_configuration();
		$settings = get_option( '_mrm_optin_settings', $default );

		$enable   = isset( $settings['enable'] ) ? $settings['enable'] : '';
		if ( ! $enable ) {
			return false;
		}
		if ( $enable ) {
			$to   = isset( $contact['email'] ) ? $contact['email'] : '';
			$hash = isset( $contact['hash'] ) ? $contact['hash'] : '';

			$subscribe_url = site_url( '?mrm=1&route=confirmation&hash=' . $hash );
			$preference_link = add_query_arg(
                array(
                    'mrm'   => 1,
                    'route' => 'mrm-preference',
                    'hash'  => $hash,
                ),
                $get_preference_url
            );
			$unsubscribe_link = site_url( '?mrm=1&route=unsubscribe&hash=' . $hash );

			// Prepare email subject.
			$site_title    = html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES );
			$subject       = isset( $settings['email_subject'] ) ? $settings['email_subject'] : '';
			$subject       = str_replace( '{{site_title}}', $site_title, $subject );

			$preview = isset( $settings['preview_text'] ) ? $settings['preview_text'] : '';
			$preview = str_replace( '{{site_title}}', $site_title, $preview );

			// Prepare email body.
			$email_body = isset( $settings['email_body'] ) ? $settings['email_body'] : '';
			$email_body = str_replace( 'http://', '', $email_body );
			$email_body = str_replace( '{{subscribe_link}}', $subscribe_url, $email_body );
			$email_body = str_replace( '{{site_title}}', $site_title, $email_body );
            $email_body = str_replace( '{{preference_link}}', $preference_link, $email_body );
            $email_body = str_replace( '{{unsubscribe_link}}', $unsubscribe_link, $email_body );

			$sanitize_server = MrmCommon::get_sanitized_get_post();
			$sanitize_server = !empty( $sanitize_server[ 'server' ] ) ? $sanitize_server[ 'server' ] : array();
			$server          = !empty( $sanitize_server['SERVER_PROTOCOL'] ) ? $sanitize_server['SERVER_PROTOCOL'] : '';
			$protocol        = strpos( strtolower( $server ), 'https' ) === false ? 'http' : 'https';
			$domain_link     = !empty( $sanitize_server['HTTP_HOST'] ) ? $protocol . '://' . $sanitize_server['HTTP_HOST'] : '';

			$body = Email::get_mail_template( $email_body, $domain_link, $hash, $preview );

			$headers   = Email::get_mail_header();
			$headers[] = 'X-PreHeader: ' . $preview;

			try {
				return wp_mail( $to, $subject, $body, $headers );
			} catch ( \Exception $e ) {
				return false;
			}
		}
	}


	/**
	 * Prepare total email delivery and percentage reports for campaign emails
	 * 
	 * @param mixed $email_id Email ID
	 * @param mixed $total_recipients Total number of recipients
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_delivered_reports( $email_id, $total_recipients ) {
		$total_delivered = EmailModel::count_delivered_status( $email_id, 'sent' );
		$divide_by       = 0 === $total_recipients ? 1 : $total_recipients;

		$delivered_percentage = number_format( (float) ( $total_delivered / $divide_by) * 100, 2, '.', '' );
		return array(
			'total_delivered'      => $total_delivered,
			'delivered_percentage' => $delivered_percentage
		);
	}


	/**
	 * Prepare total email open and percentage reports for campaign emails
	 * 
	 * @param mixed $email_id Email ID
	 * @param mixed $total_bounced Total number of bounced emails
	 * @param mixed $total_recipients Total number of recipients emails
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_open_rate_reports( $email_id, $total_bounced, $total_recipients ) {
		$total_opened = EmailModel::count_email_open( $email_id );

		$divide_by       = $total_recipients - $total_bounced;
		$divide_by       = 0 === $divide_by ? 1 : $divide_by;
		$open_percentage = number_format( (float)( $total_opened / $divide_by ) * 100, 2, '.', '' );

		return array(
			'total_opened'    => $total_opened,
			'open_percentage' => $open_percentage
		);
	}


	/**
	 * Prepare unsubscribe reports for campaign emails
	 * 
	 * @param mixed $email_id Email ID
	 * @param mixed $total_bounced Total number of bounced emails
	 * @param mixed $total_recipients Total number of recipients emails
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_unsubscribe_reports( $email_id, $total_bounced, $total_recipients ) {
		$total_unsubscribe = EmailModel::count_unsubscribe( $email_id );

		$divide_by              = $total_recipients - $total_bounced;
		$divide_by              = 0 === $divide_by ? 1 : $divide_by;
		$unsubscribe_percentage = number_format( (float)( $total_unsubscribe / $divide_by ) * 100, 2, '.', '' );

		return array(
			'total_unsubscribe'      => $total_unsubscribe,
			'unsubscribe_percentage' => $unsubscribe_percentage
		);
	}


	/**
	 * Prepare last twnety four hours email open and click rate
	 * 
	 * @param mixed $email_id Email ID
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_last_day_reports( $email_id ) {
		$open_labels = array();
		$open_values = array();
		$click_labels = array();
		$click_values = array();

		$opened = self::prepare_last_day_email_open( $email_id );
		if ( ! empty( $opened ) ) {
			$open_labels = array_keys( $opened );
			$open_values = array_values( $opened );
		}
		
		$clicked = self::prepare_last_day_email_click( $email_id );
		if ( ! empty( $clicked ) ) {
			$click_labels = array_keys( $clicked );
			$click_values = array_values( $clicked );
		}

		// Calculate maximum value.
		$opened_max  = ! empty( $opened ) ? max( $opened ) : 0;
		$clicked_max = ! empty( $clicked ) ? max( $clicked ) : 0;

		$max = max( array( $opened_max, $clicked_max ) );

		return array(
			'last_day' => array(
				'open' 	=> array(
					'labels' => $open_labels,
					'values' => $open_values,
				),
				'click'	=> array(
					'labels' => $click_labels,
					'values' => $click_values,
				),
				'max'	=> (int)$max
			)
		);
	}


	/**
	 * Prepare last twnety four hours email open rate
	 * 
	 * @param mixed $email_id Email ID
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_last_day_email_open( $email_id ) {
		$hours       = MrmCommon::get_last_day_hours();
		$open_array  = EmailModel::count_per_hour_total_email_open( $email_id );
		return array_merge( $hours, $open_array );
	}


	/**
	 * Prepare last twnety four hours email click rate
	 * 
	 * @param mixed $email_id Email ID
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_last_day_email_click( $email_id ) {
		$hours       = MrmCommon::get_last_day_hours();
		$click_array = EmailModel::count_per_hour_total_link_click( $email_id );
		return array_merge( $hours, $click_array );
	}


	/**
	 * Prepare total number of open and click based on user agent or devices
	 * 
	 * @param mixed $email_id Email ID
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_device_reports( $email_id ) {
		$total_open  = EmailModel::count_email_open( $email_id );
		$total_click = EmailModel::count_email_click( $email_id );

		$open_devices  = EmailModel::count_total_email_open_on_device( $email_id, $total_open );
		$click_devices = EmailModel::count_total_email_click_on_device( $email_id, $total_click );
		return array(
			'devices' => array(
				'open' 	=> $open_devices,
				'click'	=> $click_devices
			)
		);
	}


	/**
	 * Prepare total email click and percentage reports for campaign emails
	 * 
	 * @param mixed $email_id Email ID
	 * @param mixed $total_recipients Total number of bounded emails
	 * @param mixed $total_delivered Total number of delivered emails
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_click_rate_reports( $email_id, $total_bounced, $total_delivered ) {
		$total_click = EmailModel::count_email_click( $email_id );

		$divide_by        = $total_delivered - $total_bounced;
		$divide_by        = 0 === $divide_by ? 1 : $divide_by;
		$click_percentage = number_format( (float)( $total_click / $divide_by ) * 100, 2, '.', '' );

		return array(
			'total_click'      => $total_click,
			'click_percentage' => $click_percentage
		);
	}


	/**
	 * Prepare total email bounced and percentage reports for campaign emails
	 * 
	 * @param mixed $email_id Email ID
	 * @param mixed $total_recipients Total number of recipients
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_bounced_reports( $email_id, $total_recipients ) {
		$total_bounced = EmailModel::count_delivered_status( $email_id, 'failed' );
		$divide_by     = 0 === $total_recipients ? 1 : $total_recipients;

		$bounced_percentage = number_format( (float)( $total_bounced / $divide_by ) * 100, 2, '.', '' );
		return array(
			'total_bounced' => $total_bounced,
			'bounced_percentage' => $bounced_percentage
		);
	}


	/**
	 * Prepare total orders and revenue for a campaign email
	 * 
	 * @param mixed $email_id Campaign email id.
	 * 
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_order_reports( $email_id ) {
		$total_orders  = EmailModel::count_total_orders_to_campaign_email( $email_id );
		$total_revenue = EmailModel::count_total_revenue_to_campaign_email( $email_id );

		return array(
			'total_orders'  => $total_orders,
			'total_revenue'	=> $total_revenue
		);
	}
}
