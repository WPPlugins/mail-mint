<?php
/**
 * App Class for Create Instance
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app
 */

namespace Mint\MRM;

use Mint\MRM\Admin\API\Server;
use Mint\MRM\DataBase\Migration\DatabaseMigrator;
use Mint\MRM\Internal\Admin\AdminAssets;
use Mint\MRM\Internal\Admin\FrontendAssets;
use Mint\MRM\Internal\Admin\HandleFrontendMenu;
use Mint\MRM\Internal\Admin\Page\PageController;
use Mint\MRM\Internal\Admin\SetupWizard;
use Mint\MRM\Internal\Admin\UserAssignContact;
use Mint\MRM\Internal\Admin\WPUserDelete;
use Mint\MRM\Internal\FormBuilder\FormBuilderHelper;
use Mint\MRM\Internal\Frontend\FrontendAction;
use Mint\MRM\Internal\Frontend\WooCommerceCheckoutContact;
use Mint\MRM\Internal\Optin\OptinConfirmation;
use Mint\MRM\Internal\ShortCode\ShortCode;
use Mint\Mrm\Internal\Traits\Singleton;
use Mint\MRM\Internal\Cron\CampaignsBackgroundProcess;
use Mint\MRM\Internal\Optin\UnsubscribeConfirmation;
use Mint\MRM\Internal\Admin\WooCommerceOrderDetails;
use Mint\MRM\Internal\Templates\TemplateHandler;
use MintMail\App\Internal\Automation;

/**
 * MRM App class.
 *
 * @since 1.0.0
 */
class App {

	use Singleton;

	/**
	 * Init the plugin
	 *
	 * @since 1.0.0
	 */
	public function init() {
		$this->init_hooks();

		if ( $this->is_request( 'admin' ) ) {
			// Load assets.
			AdminAssets::get_instance();

			SetupWizard::get_instance()->init();
		}

		// init form-builder.
		new FormBuilderHelper();

		// init plugin shortcodes.
		ShortCode::get_instance()->init();

		if ( $this->is_request( 'frontend' ) ) {
			// Load assets.
			FrontendAssets::get_instance();
			// Opt-in.
			OptinConfirmation::get_instance();
			// Unsubscription.
			UnsubscribeConfirmation::get_instance();

			WooCommerceCheckoutContact::get_instance()->init();
		}

		HandleFrontendMenu::get_instance()->init();

		// User assign contact form user in Sign up and comment.
		UserAssignContact::get_instance();

		CampaignsBackgroundProcess::get_instance()->init();

		WooCommerceOrderDetails::get_instance()->init();

		TemplateHandler::get_instance()->init();

		WPUserDelete::get_instance()->init();

		// Initialize server class.
		$server = new Server();
		$server->init();

		add_action(
			'init',
			function() {
				$automation_manager   = Automation\AutomationManager::get_instance();
				$automation_connector = Automation\Connector::get_instance();
				$automation_action    = Automation\Action\AutomationAction::get_instance();
				new Automation( $automation_manager, $automation_connector, $automation_action );
			}
		);

		if ( $this->is_request( 'admin' ) ) {
			// Initialize Page.
			PageController::get_instance();

			DatabaseMigrator::get_instance()->init();
		}

		new \MailMint\App\Actions\Hooks();
	}


	/**
	 * Hook into actions and filters.
	 *
	 * @since 1.0.0
	 */
	public function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ), -1 );
		add_action( 'init', array( $this, 'init_mail_mint' ), 0 );
	}


	/**
	 * When WP has loaded all plugins, trigger the `woocommerce_loaded` hook.
	 *
	 * @since 1.0.0
	 */
	public function on_plugins_loaded() {
		do_action( 'mailmint_loaded' );
	}


	/**
	 * Init MailMint when WordPress Initialises.
	 *
	 * @since 1.0.0
	 */
	public function init_mail_mint() {
		register_post_type( 'mint_email_template' );
	}



	/**
	 * Check the type of the request
	 *
	 * @param string $type get request type .
	 * @return bool
	 * @since 1.0.0
	 */
	private function is_request( $type ) {
		switch ( $type ) {
			case 'admin':
				return is_admin();
			case 'ajax':
				return defined( 'DOING_AJAX' );
			case 'cron':
				return defined( 'DOING_CRON' );
			case 'frontend':
				return ( ! is_admin() || defined( 'DOING_AJAX' ) ) && ! defined( 'DOING_CRON' );
		}
	}
}
