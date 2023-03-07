<?php
/**
 * REST API Base Controller
 *
 * Core base controller for managing and interacting with REST API items.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Admin\API\Controllers;

use WP_REST_Request;
use MRM\Common\MrmCommon;
use Mint\MRM\API\Controllers\BaseController;

/**
 * This is the core class that defines abstract function for child controllers
 *
 * @package Mint\MRM\Admin\API\Controllers
 */
abstract class AdminBaseController extends BaseController {


	/**
	 * Create or update an object
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 */
	abstract public function create_or_update( WP_REST_Request $request );


	/**
	 * Delete a single object
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 */
	abstract public function delete_single( WP_REST_Request $request );


	/**
	 * Delete all or multiple objects
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 */
	abstract public function delete_all( WP_REST_Request $request );


	/**
	 * Get an object
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 */
	abstract public function get_single( WP_REST_Request $request );


	/**
	 * Get all or multipla objects
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 */
	abstract public function get_all( WP_REST_Request $request );


    /**
	 * User accessability check for REST API
	 *
	 * @return bool
	 * @since 1.0.0
	 */
    public function rest_permissions_check() {
		if (!MrmCommon::rest_check_manager_permissions() ) {
            return new \WP_Error('MailMint_rest_cannot_edit', __('Sorry, you cannot edit this resources.', 'mrm'), ['status' => rest_authorization_required_code()]);
        }
		return true;
	}
}
