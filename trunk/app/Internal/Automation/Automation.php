<?php
/**
 * Automation class
 *
 * MRM Autoamtion
 *
 * @package Mint\MRM
 *
 * @since 1.0.0
 */

namespace MintMail\App\Internal;

use Mint\Mrm\Internal\Traits\Singleton;
use MintMail\App\Internal\Automation\AutomationManager;
use MintMail\App\Internal\Automation\Connector;
use MintMail\App\Internal\Automation\Action\AutomationAction;

/**
 * Automation class
 *
 * MRM Autoamtion
 *
 * @package Mint\MRM
 *
 * @since 1.0.0
 */
class Automation {

	use Singleton;


	/**
	 * Automation hook instance
	 *
	 * @var $hook_instance
	 *
	 * @since 1.0.0
	 */
	public $hook_instance;

	/**
	 * Automation manager instance
	 *
	 * @var $manager
	 *
	 * @since 1.0.0
	 */
	public $manager;

	/**
	 * Connector manager instance
	 *
	 * @var $connector_instance
	 *
	 * @since 1.0.0
	 */
	public $connector_instance;


	/**
	 * Actions
	 *
	 * @var $actions
	 *
	 * @since 1.0.0
	 */
	public $actions;

	/**
	 * Triggers
	 *
	 * @var $triggers
	 *
	 * @since 1.0.0
	 */
	public $triggers;


	/**
	 * Initialization
	 */
	public function __construct() {
		define( 'MINT_TRIGGER_AUTOMATION', 'mint_trigger_automation' );
		define( 'MINT_PROCESS_AUTOMATION', 'mint_process_automation_data' );
		define( 'MINT_PROCESS_SEQUENCE', 'mint_process_sequence' );
		define( 'MINT_AUTOMATION_GROUP', 'mint-automation' );
		define( 'MINT_AUTOMATION_AFTER_DOUBLE_OPTIN', 'mint_automation_after_double_optin' );

		$this->manager            = AutomationManager::get_instance();
		$this->connector_instance = Connector::get_instance();
		$this->triggers           = Connector::get_instance()->get_triggers();
		$this->actions            = AutomationAction::get_instance()->get_actions();
	}

}
