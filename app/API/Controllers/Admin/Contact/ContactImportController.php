<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2023-06-09 11:03:17
 * @modify date 2023-06-09 11:03:17
 * @package /app/API/Controllers/Admin/Contact
 */

namespace Mint\MRM\Admin\API\Controllers;

use Mint\MRM\Admin\API\Controllers\AdminBaseController;
use Mint\MRM\API\Actions\ContactImportActionCreator;
use MRM\Common\MrmCommon;
use WP_REST_Request;
use WP_REST_Response;

/**
 * Class ContactImportController
 *
 * Summary: Contact Import Controller.
 * Description: Extends the AdminBaseController class and handles actions related to contact import from MailChimp.
 *
 * @since 1.4.9
 */
class ContactImportController extends AdminBaseController {

    /**
	 * Summary: Retrieves attributes for MailChimp lists.
     * 
     * Description: Retrieves attributes for MailChimp lists based on the provided API key.
     * 
     * @access public
	 *
	 * @param WP_REST_Request $request Request object used to generate the response.
     * 
	 * @return WP_REST_Response Returns a REST response containing the status, data, and message.
	 * @since 1.4.9
	 */
	public function get_mailchimp_lists_attributes( WP_REST_Request $request ) {
		// Get API key from the request object.
        $key = isset( MrmCommon::get_api_params_values( $request )['key'] ) ? MrmCommon::get_api_params_values( $request )['key'] : '';

        $creator  = new ContactImportActionCreator();
		$action   = $creator->makeAction();
        $response = $action->fetch_mailchimp_lists_and_contact_attributes( $key );

        if( isset($response['status']) && 401 == $response['status'] ){
            return new WP_REST_Response([
				'status' => 'failed',
				'message' => __($response['message'], 'mrm'),
			]);
        }
        
        return new WP_REST_Response([
			'status' => 'success',
			'data' => $response,
			'message' => __('MailChimp lists have been retrieved successfully.', 'mrm'),
		]); 
	}

    /**
     * Summary: Handles MailChimp member headers.
     * Description: Handles the request for MailChimp member headers based on the provided API parameters.
     *
     * @access public
     * 
     * @param WP_REST_Request $request The REST request object.
     * 
     * @return array Returns the MailChimp member headers.
     * @since 1.4.9
     */
	public function handle_mailchimp_member_headers( WP_REST_Request $request ) {
		// Get parameters.
        $params  = MrmCommon::get_api_params_values( $request );
        $params  = filter_var_array( $params );

        $creator  = new ContactImportActionCreator();
		$action   = $creator->makeAction();
        $response = $action->get_mailchimp_member_headers( $params );

        if( empty( $response ) ) {
            return new WP_REST_Response([
                'status'  => 'failed',
                'message' => __('MailChimp headers have not been retrieved successfully.', 'mrm'),
            ]);
        }

        return new WP_REST_Response([
			'status'  => 'success',
			'data'    => $response,
			'message' => __('MailChimp headers have been retrieved successfully.', 'mrm'),
		]); 
	}

    /**
     * Summary: Retrieves the total number of EDD contacts.
     * Description: Retrieves the total number of contacts from Easy Digital Downloads.
     * 
     * @access public
     *
     * @return WP_REST_Response Returns a REST response containing the total batch count of contacts.
     * @since 1.4.9
     */
    public function get_edd_contacts_total() {
        if ( !class_exists( '\Easy_Digital_Downloads' ) ) {
			return false;
		}
        $total = edd_count_customers();

        /**
         * Get the import batch limit per operation.
         *
         * @param int $per_batch The default import batch limit per operation.
         * @return int The modified import batch limit per operation.
         * 
         * @since 1.4.9
         */
        $per_batch = apply_filters( 'mint_import_batch_limit', 500 );

        return $this->get_success_response( __( 'Total orders has been retrieved successfully.', 'mrm' ), 200, array(
            'total_batch' => ceil( $total / (int) $per_batch )
        ) );
    }
}