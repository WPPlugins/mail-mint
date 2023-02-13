<?php
/**
 * REST API Automation Controller
 *
 * Handles requests to the Automation endpoint.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Admin\API\Controllers;

use Mint\MRM\DataBase\Models\EmailModel;
use MintMail\App\Internal\Automation\AutomationModel;
use Mint\Mrm\Internal\Traits\Singleton;

use WP_REST_Request;
use Exception;
use MailMint\App\Helper;
use MintMail\App\Internal\Automation\HelperFunctions;
use MRM\Common\MrmCommon;

/**
 * This is the main class that controls the automation feature. Its responsibilities are:
 *
 * - Create or update automation
 * - Delete single or multiple Automation
 * - Retrieve single or multiple automations
 *
 * @package Mint\MRM\Admin\API\Controllers
 */
class AutomationController extends BaseController {

	use Singleton;


	/**
	 * Automation object arguments
	 *
	 * @var object
	 * @since 1.0.0
	 */
	public $args = array();


	/**
	 * Automation array from API response
	 *
	 * @var array
	 * @since 1.0.0
	 */
	public $automation_data;


	/**
	 * Get and send response to create or update a automation
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return \WP_REST_Response
	 * @since 1.0.0
	 */
	public function create_or_update( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );

		try {
			$automation_id = AutomationModel::get_instance()->create_or_update( $params );
			if ( $automation_id ) {
				HelperFunctions::update_automation_meta( $automation_id, 'source', 'mint' );
				$data = array(
					'automation_id' => $automation_id,
				);
				return $this->get_success_response( __( 'Automation has been saved successfully', 'mrm' ), 201, $data );
			}
			return $this->get_error_response( __( 'Failed to save', 'mrm' ), 400 );
		} catch ( Exception $e ) {
			return $this->get_error_response( __( 'Failed to save automation step', 'mrm' ), 400 );
		}
	}

	/**
	 * Update automation status.
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return \WP_REST_Response
	 * @since 1.0.0
	 */
	public function status_update( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );

		$automation_id = isset( $params['id'] ) ? $params[ 'id' ] : 0;

		$status = isset( $params['status'] ) ? strtolower( $params['status'] ) : '';

		try {
			if ( $automation_id ) {
				HelperFunctions::update_status( $automation_id, $status );
				$data = array(
					'automation_id' => $automation_id,
				);
				return $this->get_success_response( __( 'Automation status been saved successfully', 'mrm' ), 201, $data );
			}
			return $this->get_error_response( __( 'Failed to save', 'mrm' ), 400 );
		} catch ( Exception $e ) {
			return $this->get_error_response( __( 'Failed to save automation step', 'mrm' ), 400 );
		}
	}


	/**
	 * Request for deleting a single automation by ID
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function delete_single( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );

		if ( isset( $params['id'] ) ) {
			$success = AutomationModel::destroy( $params['id'] );
			if ( $success ) {
				return $this->get_success_response( __( 'Automation has been deleted successfully', 'mrm' ), 200 );
			}
		}

		return $this->get_error_response( __( 'Failed to delete', 'mrm' ), 400 );
	}


	/**
	 * Request for deleting multiple automations by ID
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function delete_all( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );

		if ( isset( $params['automation_ids'] ) ) {
			$success = AutomationModel::destroy_all( $params['automation_ids'] );
			if ( $success ) {
				return $this->get_success_response( __( 'Automations has been deleted successfully', 'mrm' ), 200 );
			}
		}

		return $this->get_error_response( __( 'Failed to delete', 'mrm' ), 400 );
	}


	/**
	 * Get all automations
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function get_all( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );

		$page     = isset( $params['page'] ) ? absint( $params['page'] ) : 1;
		$per_page = isset( $params['per-page'] ) ? absint( $params['per-page'] ) : 25;
		$offset   = ( $page - 1 ) * $per_page;

		$status = isset( $params['status'] ) ? strtolower( $params['status'] ) : 'all';

		// Automation Search keyword.
		$search = isset( $params['search'] ) ? sanitize_text_field( $params['search'] ) : '';

		$automations = AutomationModel::get_all( $offset, $per_page, $search, $status );
		// Prepare human_time_diff for every Automation.
		if ( isset( $automations['data'] ) ) {
			$automations['data'] = array_map(
				function( $automation ) {
					if ( isset( $automation['created_at'] ) ) {
						$automation['created_ago'] = human_time_diff( strtotime( $automation['created_at'] ), current_time( 'timestamp' ) ); //phpcs:disable
					}
					return $automation;
				},
				$automations['data']
			);
		}
		if ( isset( $automations ) ) {
			return $this->get_success_response( __( 'Query Successfully', 'mrm' ), 200, $automations );
		}

		return $this->get_error_response( __( 'Failed to get data', 'mrm' ), 400 );
	}


	/**
	 * Function use to get single automation
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function get_single( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );
		if( !empty( $params['id'] ) ){
			$automations = AutomationModel::get_single( $params['id'] );
			// Prepare human_time_diff for every Automation.
			if ( isset( $automations['data'] ) ) {
				$automations['data'] = array_map(
					function( $automation ) {
						if ( isset( $automation['created_at'] ) ) {
							$automation['created_ago'] = human_time_diff( strtotime( $automation['created_at'] ), current_time( 'timestamp' ) ); //phpcs:disable
						}
						return $automation;
					},
					$automations['data']
				);
			}
			if ( isset( $automations ) ) {
				return $this->get_success_response( __( 'Query Successfull', 'mrm' ), 200, $automations );
			}
		}
		return $this->get_error_response( 'Failed to Get Data', 400 );
	}

}
