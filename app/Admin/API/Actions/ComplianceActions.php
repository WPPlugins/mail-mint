<?php
/**
 * REST API General Setting Controller
 *
 * Handles requests to the general setting endpoint.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace Mint\MRM\Admin\API\Actions;

use MRM\Common\MrmCommon;
use WP_REST_Request;

/**
 * This is the class that controls the compliance setting action. Its responsibilities are:
 *
 *
 * @package Mint\MRM\Admin\API\Actions
 */
class ComplianceActions {

    /**
     * Get compliance settings
     *
     * @return array $settings
     * @since 1.0.0
     */
    public function get_compliance() {
        $default = array(
            "anonymize_ip" => "no",
            "user_id_delete" => "no"
        );
        $settings = get_option( '_mint_compliance',  $default);
        return $settings;
    }
}
