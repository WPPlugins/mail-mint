<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/API/Routes
 */

namespace Mint\MRM\Admin\API\Routes;

use Mint\MRM\Admin\API\Controllers\AnalyticsController;
use WP_REST_Server;

/**
 * Manages Analytics module API
 *
 * @package /app/API/Routes
 * @since 1.0.0
 */
class AnalyticsRoute extends AdminRoute {

	/**
	 * Route base.
	 *
	 * @var string
	 * @since 1.0.0
	 */
	protected $rest_base = 'analytics';


	/**
	 * AnalyticsController class object
	 *
	 * @var AnalyticsController
	 * @since 1.0.0
	 */
	protected $controller;

	/**
	 * Initialize responsible controller for this route
	 */
	public function __construct() {
		$this->controller = new AnalyticsController();
	}

	/**
	 * Register API endpoints routes for analytics module
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			$this->rest_base,
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array(
						$this->controller,
						'track_email_open',
					),
					'permission_callback' => array(
						$this->controller,
						'rest_permissions_check',
					)
				),
			)
		);
	}
}