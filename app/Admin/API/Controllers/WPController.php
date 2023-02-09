<?php
/**
 * REST API WPPagesRoute Controller
 *
 * Handles requests to the wp page api endpoint.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Admin\API\Controllers;

use Mint\MRM\DataBase\Models\WPModel;
use MRM\Common\MrmCommon;
use Mint\Mrm\Internal\Traits\Singleton;

/**
 * This is the main class that controls the wp pages feature.
 *
 * @package Mint\MRM\Admin\API\Controllers
 */
class WPController {

	use Singleton;

	/**
	 * Get all published pages
	 *
	 * @return \WP_REST_Response|\WP_Error|\WP_HTTP_Response|\WP_REST_Response
	 */
	public function get_pages() {
		$pages = WPModel::get_data_by_post_type( 'page' );

		return rest_ensure_response( [ 'data' => $pages, 'status' => 200 ] );
	}

	/**
	 * Get all published posts
	 *
	 * @return \WP_REST_Response|\WP_Error|\WP_HTTP_Response|\WP_REST_Response
	 */
	public function get_posts() {
		$posts = WPModel::get_data_by_post_type( 'post' );

		return rest_ensure_response( [ 'data' => $posts, 'status' => 200 ] );
	}

	/**
	 * Get all published products
	 *
	 * @return \WP_REST_Response|\WP_Error|\WP_HTTP_Response|\WP_REST_Response
	 */
	public function get_products() {
		$products = WPModel::get_data_by_post_type( 'product' );

		return rest_ensure_response( [ 'data' => $products, 'status' => 200 ] );
	}

	/**
	 * User accessibility check for REST API
	 *
	 * @return \WP_Error|bool
	 * @since 1.0.0
	 */
	public function rest_permissions_check() {
		if ( !MrmCommon::rest_check_manager_permissions() ) {
			return new \WP_Error('MailMint_rest_cannot_edit', __('Sorry, you cannot edit this resources.', 'mrm'), ['status' => rest_authorization_required_code()]);
		}
		return true;
	}
}