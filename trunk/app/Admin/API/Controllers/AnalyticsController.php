<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@rextheme.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/API/Controllers
 */

namespace Mint\MRM\Admin\API\Controllers;

use MailMint\App\Helper;
use Mint\MRM\DataBase\Models\EmailModel;
use MRM\Common\MrmCommon;
use WP_REST_Request;
use Mint\Mrm\Internal\Traits\Singleton;
use WP_REST_Controller;

/**
 * Manages Analytics API callbacks
 *
 * @package /app/API/Controllers
 * @since 1.0.0
 */
class AnalyticsController extends WP_REST_Controller {

	use Singleton;


	/**
	 * Track email opening for individual contact
	 * 
	 * @param WP_REST_Request $request Request object used to generate the response.
	 * @return void
	 * @since 1.0.0
	 */
	public function track_email_open( WP_REST_Request $request ) {
		$params = MrmCommon::get_api_params_values( $request );
		$hash   = isset( $params['hash'] ) ? $params['hash'] : '';

		$email    = EmailModel::get_broadcast_email_by_hash( $hash );
		$email_id = isset( $email['id'] ) ? $email['id'] : '';

		if( $hash && $email_id ){
			EmailModel::insert_or_update_email_meta( 'is_open', 1, $email_id );
			EmailModel::insert_or_update_email_meta( 'user_open_agent', Helper::get_user_agent(), $email_id );
            $is_ip_store                = get_option( '_mint_compliance' );
            $is_ip_store                = isset( $is_ip_store['anonymize_ip'] ) ? $is_ip_store['anonymize_ip'] : 'no';
            if ( 'no' === $is_ip_store ) {
                EmailModel::insert_or_update_email_meta('user_open_ip', Helper::get_user_ip(), $email_id);
            }
		}
		
		// we are sending 1x1 pixel transparent gif image.
        nocache_headers();
        header('Content-Type: image/gif');
        // Transparent 1x1 GIF as hex format.
        die("\x47\x49\x46\x38\x39\x61\x01\x00\x01\x00\x90\x00\x00\xff\x00\x00\x00\x00\x00\x21\xf9\x04\x05\x10\x00\x00\x00\x2c\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02\x04\x01\x00\x3b");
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