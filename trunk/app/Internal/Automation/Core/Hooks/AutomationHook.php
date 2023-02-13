<?php
/**
 * Essential hooks implementation for automation
 * Automation_hook
 *
 * @package MintMail\App\Internal\Automation\Hooks
 */

namespace MintMail\App\Internal\Automation\Hooks;

use Mint\Mrm\Internal\Traits\Singleton;

/**
 * Handle hooks for automation
 *
 * @package MintMail\App\Internal\Automation\Hooks
 *
 * @since 1.0.0
 */
class AutomationHooks {
	use Singleton;


	/**
	 * Initialization
	 *
	 * @return void
	 * @since  1.0.0
	 */
	public function init() {
		add_filter( 'mrm_rest_api_routes', array( $this, 'add_automation_route' ), 10 );
		add_filter( 'mrm_database_tables', array( $this, 'add_automation_tables' ), 10 );
	}


	/**
	 * Add automation route
	 *
	 * @param Array $routes routes.
	 * @return Array routes
	 */
	public function add_automation_route( $routes ) {
		$routes['automation']      = 'AutomationRoute';
		$routes['automation-step'] = 'AutomationStepRoute';
		$routes['automation-job']  = 'AutomationJobRoute';

		return $routes;
	}


	/**
	 * Add automation tables
	 *
	 * @param Array $tables tables.
	 *
	 * @return Array tables
	 */
	public function add_automation_tables( $tables ) {
		$tables['automation']           = 'AutomationSchema';
		$tables['automation_meta']      = 'AutomationMetaSchema';
		$tables['automation_step']      = 'AutomationStepSchema';
		$tables['automation_step_meta'] = 'AutomationStepMetaSchema';
		$tables['automation_job']       = 'AutomationJobSchema';
		return $tables;
	}
}
