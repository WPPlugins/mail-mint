<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @package /app/API/Actions/Admin
 */

namespace Mint\MRM\API\Actions;

use MailMint\App\Helper;
use Mint\MRM\DataBase\Models\EmailModel;
use MRM\Common\MrmCommon;

/**
 * This class controls AnalyticsRoute controller actions
 * and responsible for tracking email open
 *
 * @package /app/API/Actions/Admin
 * @since 1.0.0
 */
class AnalyticsActions implements Action {

	/**
	 * Track email openning
	 *
	 * @param array $params Email tracking data.
	 *
	 * @return array
	 * @since 1.0.6
	 */
	public function track_email_open( $params ) {

		$hash     = ! empty( $params[ 'hash' ] ) ? $params[ 'hash' ] : '';
		$email_id = EmailModel::get_broadcast_email_by_hash( $hash );

		if( $hash && $email_id ){
			EmailModel::insert_or_update_email_meta( 'is_open', 1, $email_id );
			EmailModel::insert_or_update_email_meta( 'user_open_agent', Helper::get_user_agent(), $email_id );
			$is_ip_store                = get_option( '_mint_compliance' );
			$is_ip_store                = ! empty( $is_ip_store['anonymize_ip'] ) ? $is_ip_store['anonymize_ip'] : 'no';
			if ( 'no' === $is_ip_store ) {
				EmailModel::insert_or_update_email_meta('user_open_ip', Helper::get_user_ip(), $email_id);
			}
		}

		do_action('mailmint_after_email_open', $email_id);

		MrmCommon::generate_gif();
		return array(
			'status'  => 'success',
			'message' => __( 'Email traced successfully', 'mrm' ),
		);
	}
}