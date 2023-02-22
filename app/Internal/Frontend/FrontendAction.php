<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@rextheme.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/Internal/Ajax
 */

namespace Mint\MRM\Internal\Frontend;

use Mint\MRM\Admin\API\Controllers\ListController;
use Mint\MRM\Admin\API\Controllers\MessageController;
use Mint\MRM\Admin\API\Controllers\TagController;
use Mint\MRM\DataBase\Models\ContactGroupPivotModel;
use Mint\MRM\DataBase\Models\ContactModel;
use Mint\MRM\DataBase\Models\CustomFieldModel;
use Mint\MRM\DataBase\Models\EmailModel;
use Mint\MRM\DataBase\Models\FormModel;
use Mint\MRM\DataBase\Tables\EmailSchema;
use Mint\MRM\DataStores\ContactData;
use Mint\MRM\DataStores\CustomFieldData;
use Mint\Mrm\Internal\Traits\Singleton;
use MRM\Common\MRMCommon;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

/**
 * [Manages Ajax submit in mrm form ]
 *
 * @desc Manages ajax submit in mrm
 * @package /app/Internal/Ajax
 * @since 1.0.0
 */
class FrontendAction {

	/**
	 * Call Class Constructor
	 * Call Wp ajax Hook
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_rest_api' ) );
	}

	/**
	 * Register Rest API.
	 *
	 * @return void
	 */
	public function register_rest_api() {
		add_action( 'rest_api_init', array( $this, 'register_form_rest_init' ) );
	}

	/**
	 * Register Route.
	 *
	 * @return void
	 */
	public function register_form_rest_init() {
		$namespace  = 'mint-mail/v1';
		$route_form = 'mint-form-submit';

		register_rest_route(
			$namespace,
			$route_form,
			array(
				'methods'             => WP_REST_Server::EDITABLE,
				'callback'            => array( $this, 'mrm_submit_form' ),
				'permission_callback' => array(
					$this,
					'rest_permissions_check',
				),
			)
		);
		$route_preferance = 'mint-preference-submit';
		register_rest_route(
			$namespace,
			$route_preferance,
			array(
				'methods'             => WP_REST_Server::EDITABLE,
				'callback'            => array( $this, 'mrm_preference_update_by_user' ),
				'permission_callback' => array(
					$this,
					'rest_permissions_check',
				),
			)
		);
		$route_form_cookie = 'mint-form-cookie-submit';
		register_rest_route(
			$namespace,
			$route_form_cookie,
			array(
				'methods'             => WP_REST_Server::EDITABLE,
				'callback'            => array( $this, 'set_mint_mail_cookie_for_form' ),
				'permission_callback' => array(
					$this,
					'rest_permissions_check',
				),
			)
		);
	}

	/**
	 * Rest API permission Check
	 *
	 * @return bool
	 */
	public function rest_permissions_check() {
		return true;
	}

	/**
	 * Form Submit by Ajax
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function mrm_submit_form( WP_REST_Request $request ) {
		$params = MRMCommon::get_api_params_values( $request );
		$params = filter_var_array( $params );
		$nonce  = $params['wp_nonce'];
		if ( !wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'mailmint_unauthorized_submission', __( 'Seems like you are a bot! Try again later', 'mrm' ) );
		}
		$response = array(
			'status'  => 'failed',
			'message' => 'Form is not valid',
		);
		if ( isset( $params['action'] ) && 'mrm_submit_form' === $params['action'] ) {
			$get_post_data = isset( $params['post_data'] ) ? wp_unslash( $params['post_data'] ) : '';
			parse_str( $get_post_data, $post_data );

			$form_data                = array();
			$form_data['meta_fields'] = array();

			if ( $post_data ) {
				foreach ( $post_data as $key => $value ) {
					if ( 'email' === $key ) {
						$form_data['email'] = sanitize_email( $value );
					} elseif ( 'last_name' === $key ) {
						$form_data['last_name'] = sanitize_text_field( $value );
					} elseif ( 'first_name' === $key ) {
						$form_data['first_name'] = sanitize_text_field( $value );
					} elseif ( 'form_id' === $key ) {
						$form_data['form_id'] = intval( $value );
					} else {
						$form_data['meta_fields'][ $key ] = $value;
					}
				}
			}

			$form_id    = isset( $form_data['form_id'] ) ? $form_data['form_id'] : 0;
			$form_email = isset( $form_data['email'] ) ? $form_data['email'] : '';
			if ( ! $form_email ) {
				$response['status']  = 'success';
				$response['message'] = __( "<p style='color: #F9B333'> Email Field Not found.</p>", 'mrm' );

				return new WP_REST_Response( $response );
			}

			$parms        = array(
				'first_name' => isset( $form_data['first_name'] ) ? $form_data['first_name'] : '',
				'last_name'  => isset( $form_data['last_name'] ) ? $form_data['last_name'] : '',
				'source'     => 'Form-' . $form_id,
				'status'     => MRMCommon::is_double_optin_enable() ? 'pending' : 'subscribed',
			);
			$get_group_id = FormModel::get( $form_id );
            $group_ids    = isset( $get_group_id['group_ids'] ) ? unserialize( $get_group_id['group_ids'] ) : array(); //phpcs:ignore
			$group_tag    = isset( $group_ids['tags'] ) ? $group_ids['tags'] : array();
			$group_list   = isset( $group_ids['lists'] ) ? $group_ids['lists'] : array();
			$group_data   = array_merge( $group_tag, $group_list );
			$ids          = array();
			foreach ( $group_data as $id ) {
				$ids[] = $id['id'];
			}

			/**
			 * After form submit
			 * get status and check this will done after submit form
			 */
			$get_setting  = FormModel::get_meta( $form_id );
			$form_setting = isset( $get_setting['meta_fields']['settings'] ) ? $get_setting['meta_fields']['settings'] : array();
			$form_setting = json_decode( $form_setting );
			$show_always  = isset( $form_setting->settings->extras->show_always ) ? $form_setting->settings->extras->show_always : true;
			if ( !$show_always ) {
				$cookie_time  = !empty( $form_setting->settings->extras->cookies_timer ) ? $form_setting->settings->extras->cookies_timer : 7;
				$time         = time() +60 *60 *24 *$cookie_time;
				$cookie_name  = 'mintmail_form_dismissed_' . $form_id;
				$cookie_value = (object) array(
					'show'   => 1,
					'expire' => $time,
				);
				$cookie       = MRMCommon::get_sanitized_get_post();
				$cookie       = !empty( $cookie[ 'cookie' ] ) ? $cookie[ 'cookie' ] : array();
				if ( ! isset( $cookie[ $cookie_name ] ) ) {
					setcookie( $cookie_name, wp_json_encode( $cookie_value ), $time, '/' );
				}
			}

			$confirmation_type = $form_setting->settings->confirmation_type;
			if ( ! empty( $confirmation_type->same_page ) ) {
				$same_page                         = $confirmation_type->same_page;
				$response['confirmation_type']     = 'same_page';
				$response['after_form_submission'] = $same_page->after_form_submission;
				$response['message']               = $same_page->message_to_show;
			}if ( ! empty( $confirmation_type->to_a_page ) ) {
				$to_a_page                     = $confirmation_type->to_a_page;
                $page_id                       = false;
				if( property_exists($to_a_page->page, 'value') ) {
                    $page_id    = $to_a_page->page->value;
                }
                $response['confirmation_type'] = 'to_a_page';
				$response['redirect_page']     = get_permalink( $page_id );
				$response['message']           = $to_a_page->redirection_message;
			}
			if ( ! empty( $confirmation_type->to_a_custom_url ) ) {
				$to_a_custom_url               = $confirmation_type->to_a_custom_url;
				$response['confirmation_type'] = 'to_a_custom_url';
				$response['custom_url']        = $to_a_custom_url->custom_url;
				$response['message']           = $to_a_custom_url->custom_redirection_message;
			}
			$contact     = new ContactData( $form_email, $parms );
			$exist_email = ContactModel::is_contact_exist( $form_email );
			if ( $exist_email ) {
				$contact_id = ContactModel::get_id_by_email( $form_email );
				do_action( 'mrm_after_form_submit', $form_id, $contact_id, $contact );
				$contact = ContactModel::get( $contact_id );

				if ( $contact ) {
					$groups_list = ContactGroupPivotModel::get_groups_to_contact( $contact_id );
					$gids        = array();
					foreach ( $groups_list as $list ) {
						$gids[] = (array) $list;
					}
					$gids   = array_column( $gids, 'group_id' );
					$result = array_diff( $ids, $gids );
					if ( !empty( $result ) ) {
						TagController::set_tags_to_contact( $ids, $contact_id );
						ListController::set_lists_to_contact( $ids, $contact_id );
						$response['status'] = 'success';
						echo wp_json_encode( $response, true );
						wp_die();
					} else {
						$response['status']  = 'success';
						$response['message'] = 'You are already in the desired list.';
						return new WP_REST_Response( $response );
					}
				}
			}
			do_action( 'mrm_before_form_submit', $contact );
			$contact_id = ContactModel::insert( $contact );
			if ( $contact_id ) {
				do_action( 'mrm_after_form_submit', $form_id, $contact_id, $contact );
				/**
				 * Send Double Optin Email
				 */
				MessageController::get_instance()->send_double_opt_in( $contact_id );

				$entries       = FormModel::get_form_meta_value_with_key( $form_id, 'entries' );
				$entries_count = isset( $entries['meta_fields']['entries'] ) ? $entries['meta_fields']['entries'] : 0;

				$args['meta_fields'] = array(
					'entries' => $entries_count + 1,
				);
				FormModel::update_meta_fields( $form_id, $args );

				/**
				 * Assign Tag and List for contact
				 */

				TagController::set_tags_to_contact( $ids, $contact_id );
				ListController::set_lists_to_contact( $ids, $contact_id );
				$meta_fields['meta_fields'] = isset( $form_data['meta_fields'] ) ? $form_data['meta_fields'] : array();
				$is_ip_store                = get_option( '_mint_compliance' );
				$is_ip_store                = isset( $is_ip_store['anonymize_ip'] ) ? $is_ip_store['anonymize_ip'] : 'no';
				if ( 'no' === $is_ip_store ) {
                    $meta_fields['meta_fields']['_ip_address'] = MRMCommon::get_user_ip(); //phpcs:ignore
				}
				$meta_fields['meta_fields']['_form_id'] = $form_id;
				ContactModel::update_meta_fields( $contact_id, $meta_fields );

				$response['status'] = 'success';
				return new WP_REST_Response( $response );
			}
		}
		return new WP_REST_Response( $response );
	}

	/**
	 * Preference Form Submit by Ajax
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response|\WP_Error
	 * @since 1.0.0
	 */
	public function mrm_preference_update_by_user( WP_REST_Request $request ) {
		$params = MRMCommon::get_api_params_values( $request );
		$params = filter_var_array( $params );
		$nonce  = $params['wp_nonce'];
		if ( !wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new \WP_Error( 'mailmint_unauthorized_submission', __( 'Seems like you are a bot! Try again later', 'mrm' ) );
		}
		$response = array(
			'status'  => 'failed',
			'message' => 'Something went wrong. Please try again',
		);
		if ( isset( $params['action'] ) && 'mrm_preference_update_by_user' === $params['action'] ) {
            $get_param_data = isset( $params['post_data'] ) ? wp_unslash( $params['post_data'] ) : ''; //phpcs:ignore

			parse_str( $get_param_data, $post_data );
			$pref_data = array();
			if ( !empty( $post_data ) ) {
				foreach ( $post_data as $key => $value ) {
					if ( 'last_name' === $key ) {
						$pref_data['last_name'] = sanitize_text_field( $value );
					} elseif ( 'first_name' === $key ) {
						$pref_data['first_name'] = sanitize_text_field( $value );
					} elseif ( 'status' === $key ) {
						$pref_data['status'] = sanitize_text_field( $value );
					}
				}
			}
			$list_ids = array();
			if ( !empty( $post_data['mrm_list'] ) ) {
				$list_ids = $post_data['mrm_list'];
			}
			$contact_id = 0;
			if ( ! empty( $post_data[ 'contact_hash' ] ) ) {
				$contact_id = EmailModel::get_contact_id_by_hash( $post_data[ 'contact_hash' ] );
				if ( ! empty( $contact_id[ 'contact_id' ] ) ) {
					$contact_id = $contact_id[ 'contact_id' ];
				}
				else {
					$contact_id = ContactModel::get_by_hash( $post_data[ 'contact_hash' ] );
					if ( ! empty( $contact_id[ 'id' ] ) ) {
						$contact_id = $contact_id[ 'id' ];
					}
				}
			}
			$contact     = $contact_id ? ContactModel::get( $contact_id ) : [];
			$assign_list = ListController::get_lists_to_contact( $contact );
			$assign_id   = array();
			if ( !empty( $assign_list['lists'] ) ) {
				foreach ( $assign_list['lists'] as $list ) {
					$assign_id[] = $list->id;
				}
			}

            $settings = get_option( '_mrm_general_preference' ); //phpcs:ignore
			if ( isset( $settings['preference'] ) ) {
				if ( 'contact-manage-following' === $settings['preference'] ) {
					$_removed_ids = array();
					foreach ( $assign_id as $_id ) {
						if ( !in_array( $_id, $list_ids, true ) ) {
							$_removed_ids[] = $_id;
						}
					}
					if ( !empty( $_removed_ids ) ) {
						ContactGroupPivotModel::delete_groups_to_contact( $contact_id, $_removed_ids );
					}
				} elseif ( 'contact-manage' === $settings['preference'] ) {
					ContactGroupPivotModel::delete_groups_to_contact( $contact_id, $assign_id );
				}
			}

			$update_contact = ContactModel::update( $pref_data, $contact_id );
			if ( $update_contact ) {
				TagController::set_tags_to_contact( $list_ids, $contact_id );
				$response = array(
					'status'  => 'success',
					'message' => 'Preference Updated Successfully',
				);
			}
		}
		return new WP_REST_Response( $response );
	}

	/**
	 * Set Cookies for Individual form.
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response
	 */
	public function set_mint_mail_cookie_for_form( WP_REST_Request $request ) {
		$params = MRMCommon::get_api_params_values( $request );
		$params = filter_var_array( $params );
		$nonce  = $params['wp_nonce'];
		if ( !wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'mailmint_unauthorized_submission', __( 'Seems like you are a bot! Try again later', 'mrm' ) );
		}
        if ( isset( $params['action'], $params['form_id'] ) && 'set_mint_mail_cookie_for_form' === $params['action'] && !empty( $params['form_id'] ) ) { //phpcs:ignore
            $form_id     = wp_unslash( $params['form_id'] ); //phpcs:ignore
			$cookie_name = 'mintmail_form_dismissed_' . intval( $form_id );
			$cookie      = MRMCommon::get_sanitized_get_post();
			$cookie      = !empty( $cookie[ 'cookie' ] ) ? $cookie[ 'cookie' ] : array();
			$cookies     = isset( $cookie[ $cookie_name ] ) ? wp_unslash( $cookie[ $cookie_name ] ) : '';
			if ( '' === $cookies ) {
				$get_setting  = FormModel::get_meta( $form_id );
				$form_setting = isset( $get_setting[ 'meta_fields' ][ 'settings' ] ) ? $get_setting[ 'meta_fields' ][ 'settings' ] : (object) array();
				$form_setting = json_decode( $form_setting );
				$show_always  = isset( $form_setting->settings->extras->show_always ) ? $form_setting->settings->extras->show_always : true;
				if ( !$show_always ) {
					$cookie_time  = !empty( $form_setting->settings->extras->cookies_timer ) ? $form_setting->settings->extras->cookies_timer : 7;
					$cookies_data = array(
						'show'   => true,
						'expire' => time() +60 *60 *24 *$cookie_time,
					);
					setcookie( $cookie_name, wp_json_encode( $cookies_data ), time() +60 *60 *24 *$cookie_time, '/' );
				}

				$response = array(
					'status'  => 'success',
					'message' => 'Form cookie set successfully',
				);
				return new WP_REST_Response( $response );
			}
		}
		$response = array(
			'status'  => 'failed',
			'message' => 'Something went wrong. Please try again',
		);
		return new WP_REST_Response( $response );
	}

}
