<?php
/**
 * Automation action class for MRM Autoamtion
 *
 * Class Delay
 *
 * @package MintMail\App\Internal\Automation\Action
 */

namespace MintMail\App\Internal\Automation\Action;

use MintMail\App\Internal\Automation\Automation_Connector;
use Mint\Mrm\Internal\Traits\Singleton;
use MintMail\App\Internal\Automation\Action\AbstractAutomationAction;
use MintMail\App\Internal\Automation\HelperFunctions;
use MintMail\App\Internal\Automation\ActionScheduler;

/**
 * Delay
 *
 * Class Delay
 *
 * @package MintMail\App\Internal\Automation\Action
 */
class Condition extends AbstractAutomationAction {

	use Singleton;
	/**
	 * Action scheduler.
	 *
	 * @var $action_scheduler
	 */
	private $action_scheduler;
	/**
	 * Initialization
	 */
	public function __construct() {
		$this->action_scheduler = new ActionScheduler();
	}


	/**
	 * Get action name
	 *
	 * @return String
	 * @since  1.0.0
	 */
	public function get_name() {
		return __( 'Condition', 'mrm' );
	}

	/**
	 * Process.
	 *
	 * @param array $data Get All data.
	 */
	public function process( $data ) {
		if ( $data ) {
			$step_data          = HelperFunctions::get_step_data( $data['automation_id'], $data['step_id'] );
			$next_step          = HelperFunctions::get_next_step( $data['automation_id'], $data['step_id'] );
			$condition_settings = isset( $step_data['settings']['condition_settings'] ) ? $step_data['settings']['condition_settings'] : array();

			if ( !empty( $condition_settings ) && is_array( $condition_settings ) ) {
				$maybe_matched = true;
				foreach ( $condition_settings as $key =>$conditions ) {
					if ( is_array( $conditions ) ) {
						foreach ( $conditions as $condition ) {
							$class_name = 'Mint\\MRM\\Automation\\Condition\\' . ucfirst( $condition['param'] );
							if ( class_exists( $class_name ) ) {
								$is_matched = $class_name::get_instance()->match( $condition, $data );
								if ( !$is_matched && count( $conditions ) > 1 ) {
									$maybe_matched = false;
									break;
								}
							}
						}
						if ( !$maybe_matched ) {
							break;
						}
					}
				}
			}

			if ( $maybe_matched ) {
				HelperFunctions::update_job( $data['automation_id'], isset( $next_step['true']['step_id'] ) ? $next_step['true']['step_id'] : null, isset( $next_step['true']['step_id'] ) ? 'processing' : 'completed' );
			} else {
				HelperFunctions::update_job( $data['automation_id'], isset( $next_step['false']['step_id'] ) ? $next_step['false']['step_id'] : null, isset( $next_step['false']['step_id'] ) ? 'processing' : 'completed' );
			}
			if ( $next_step ) {
				if ( $maybe_matched ) {
					$next_step['true']['data'] = $data['data'];
				} else {
					$next_step['false']['data'] = $data['data'];
				}
				$scheduler_data = $maybe_matched ? array( $next_step['true'] ) : array( $next_step['false'] );
				if ( $this->action_scheduler->hasScheduledAction( MINT_PROCESS_AUTOMATION ) ) {
					return;
				}
				$this->action_scheduler->enqueue( MINT_PROCESS_AUTOMATION, $scheduler_data );
			}
		}
	}



}
