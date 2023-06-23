<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/API/Controllers
 */

namespace Mint\MRM\Admin\API\Controllers;

use MailMint\App\Helper;
use Mint\MRM\API\Actions\AnalyticsActionCreator;
use MRM\Common\MrmCommon;
use WP_REST_Request;
use WP_REST_Response;

/**
 * Manages Analytics API callbacks
 *
 * @package /app/API/Controllers
 * @since 1.0.0
 */
class AnalyticsController {

	/**
	 * Get response for analytics route
	 * 
	 * @param WP_REST_Request $request Request object used to generate the response.
	 *
	 * @return WP_REST_Response
	 * @since 1.0.0
	 */
	public function track_email_open( WP_REST_Request $request ) {
		$params         = MrmCommon::get_api_params_values( $request );
		$params         = filter_var_array( $params );
		$action_creator = new AnalyticsActionCreator();
		$action         = $action_creator->makeAction();
		$response       = $action->track_email_open( $params );

		return new WP_REST_Response( $response );
	}


	/**
	 * User accessability check for REST API
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public function rest_permissions_check() {
        return true;
	}
}