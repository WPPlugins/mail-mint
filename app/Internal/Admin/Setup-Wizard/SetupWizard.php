<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/Internal/Admin/Setup-Wizard
 */

namespace Mint\MRM\Internal\Admin;

use Mint\Mrm\Internal\Traits\Singleton;

/**
 * Manages Setup Wizard
 *
 * @package /app/Internal/Admin/Setup-Wizard
 * @since 1.0.0
 */
class SetupWizard {

	use Singleton;

	public function init() {
		add_action( 'mailmint_loaded', function() {
//			header( 'Location: ' . admin_url( 'admin.php?page=mrm-admin#/setup-wizard/welcome' ) );
//			exit();
		} );
	}
}