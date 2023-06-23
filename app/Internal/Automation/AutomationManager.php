<?php
/**
 * Automation manager
 *
 * @package MintMail\App\Internal\Automation
 */

namespace MintMail\App\Internal\Automation;

use Mint\Mrm\Internal\Traits\Singleton;
use MintMail\App\Internal\Automation\Action\AutomationAction;
/**
 * Automation manager
 *
 * @package MintMail\App\Internal\Automation
 */
class AutomationManager {
	use Singleton;
	/**
	 * Initialization
	 */
	public function __construct() {
		add_action( MINT_TRIGGER_AUTOMATION, array( $this, 'trigger_automation' ), 10 );
		add_action( MINT_PROCESS_AUTOMATION, array( $this, 'process_automation_data' ), 10 );
		add_action( MINT_AUTOMATION_AFTER_DOUBLE_OPTIN, array( $this, 'process_automation_after_double_optin' ), 10 );
		add_action( 'mailmint_after_confirm_double_optin', array( $this, 'mintmail_contact_status_change' ), 10, 1 );
		add_action( 'mailmint_after_email_open', array( $this, 'process_after_email_open' ), 10, 1 );
		add_action( 'mailmint_after_email_click', array( $this, 'process_after_email_click' ), 10, 1 );
	}


	/**
	 * Trigger automation
	 *
	 * @param array $data data.
	 */
	public function trigger_automation( $data ) {
		if ( isset( $data['trigger_name'], $data['connector_name'] ) ) {
			$automations = HelperFunctions::get_all_automations_by_tigger( $data['trigger_name'] );
			if ( is_array( $automations ) && !empty( $automations ) ) {
				foreach ( $automations as $automation ) {
					if ( isset( $automation['id'] ) ) {
						$step_data = HelperFunctions::get_next_step( $automation['id'] );
						if ( is_array( $step_data ) ) {
							if ( isset( $step_data['step_type'], $step_data['step_id'] ) && 'trigger' === $step_data['step_type'] ) {
								$maybe_validate_trigger_settings = true;
								$class_name                      = "MintMail\\App\\Internal\\Automation\\Connector\\trigger\\" . $data['connector_name'] . 'Triggers';
								if ( class_exists( $class_name ) ) {
									$maybe_validate_trigger_settings = $class_name::get_instance()->validate_settings( $step_data, $data );
								}
								if ( !$maybe_validate_trigger_settings ) {
									continue;
								}
								$identifier = uniqid();
								$log_data   = array(
									'status'     => 'processing',
									'email'      => !empty( $data['data']['user_email'] ) ? $data['data']['user_email'] : '',
									'identifier' => $identifier,
								);
								HelperFunctions::update_automation_steps_status( $automation['id'], $log_data );
								$payload = array(
									'automation_id' => $automation['id'],
									'step_id'       => $step_data['step_id'],
									'status'        => 'completed',
									'email'         => !empty( $data['data']['user_email'] ) ? $data['data']['user_email'] : '',
									'identifier'    => $identifier,
								);
								HelperFunctions::update_log( $payload );
								$step_data = HelperFunctions::get_next_step( $automation['id'], $step_data['step_id'] );

								if ( $step_data && is_array( $step_data ) ) {
									$_data = array(
										'step_id'       => $step_data['step_id'],
										'automation_id' => $automation['id'],
										'identifier'    => $identifier,
										'data'          => $data['data'],
									);
									$key   = $step_data['key'];
									$this->action_process( $_data, $key );
								}
							}
						}
					}
				}
			}
		}
	}


	/**
	 * Process automation after double opt-in
	 *
	 * @param array $data Data.
	 * @return void
	 * @since 1.0.0
	 */
	public function process_automation_after_double_optin( $data ) {
		if ( $data && is_array( $data ) && isset( $data['automation_id'], $data['step_id'] ) ) {
			$is_active = HelperFunctions::step_exist_with_active_automation( $data['automation_id'], $data['step_id'] );
			if ( !$is_active ) {
				return;
			}
			$prev_step = HelperFunctions::get_prev_step( $data['automation_id'], $data['step_id'] );

			if ( $prev_step && isset( $prev_step['key'] ) && ( 'delay' === $prev_step['key'] || 'specificTimeDelay' === $prev_step['key'] ) ) {
				$data['step_id'] = $prev_step['step_id'];
				$data['key']     = $prev_step['key'];
			}

			$step_data = array(
				'step_id'       => $data['step_id'],
				'automation_id' => $data['automation_id'],
				'identifier'    => $data['identifier'],
				'data'          => $data['data'],
				'double_optin'  => 'yes',
			);
			$key       = $data['key'];
			$this->action_process( $step_data, $key );
		}
	}


	/**
	 * Process automation data;
	 *
	 * @param array $data Get All data .
	 */
	public function process_automation_data( $data ) {
		if ( $data && is_array( $data ) && isset( $data['automation_id'], $data['step_id'] ) ) {
			$is_active = HelperFunctions::step_exist_with_active_automation( $data['automation_id'], $data['step_id'] );
			if ( !$is_active ) {
				return;
			}
			$step_data = array(
				'step_id'       => $data['step_id'],
				'automation_id' => $data['automation_id'],
				'identifier'    => $data['identifier'],
				'data'          => $data['data'],
			);
			$key       = $data['key'];
			if ( isset( $data['double_optin'] ) ) {
				$step_data['double_optin'] = $data['double_optin'];
			}
			$this->action_process( $step_data, $key );
		}
	}


	/**
	 * Create action instance and process data.
	 *
	 * @param array $data Get All data .
	 * @param array $key Get All data .
	 */
	private function action_process( $data, $key ) {
		if ( $data && $key ) {
			AutomationAction::get_instance()->init( $key, $data );
		}
	}

	/**
	 * Perform after contact status has been changed
	 *
	 * @param array $contact Contact data.
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	public function mintmail_contact_status_change( $contact ) {
		$contact_email = isset( $contact['email'] ) ? $contact['email'] : '';
		$status        = isset( $contact['status'] ) ? $contact['status'] : 'pending';
		if ( $contact_email && 'pending' === $status ) {
			$status         = array(
				'processing',
				'hold',
			);
			$automation_log = HelperFunctions::get_automaiton_log_data_by_email( $contact_email, $status );
			if ( is_array( $automation_log ) && !empty( $automation_log ) ) {
				foreach ( $automation_log as $log ) {
					if ( !empty( $log['automation_id'] ) && !empty( $log['step_id'] ) ) {
						$step_id       = $log['step_id'];
						$automation_id = $log['automation_id'];
						$identifier    = $log['identifier'];
						$step_data     = HelperFunctions::get_step_data( $automation_id, $step_id );
						if ( isset( $step_data['key'] ) && ( 'sendMail' === $step_data['key'] || 'sequence' === $step_data['key'] ) ) {
							$data = array(
								'automation_id' => $automation_id,
								'step_id'       => $step_id,
								'identifier'    => $identifier,
								'key'           => $step_data['key'],
								'data'          => array(
									'user_email' => $contact_email,
								),

							);
							do_action( MINT_AUTOMATION_AFTER_DOUBLE_OPTIN, $data );
						}
					}
				}
			}
		}
	}

	/**
	 * Processes the action hook 'mailmint_after_email_open'
	 * by retrieving automation log data and triggering automation after email open.
	 *
	 * @param int $email_id The ID of the email that was opened.
	 *
	 * @return void
	 * @since 1.2.6
	 */
	public function process_after_email_open( $email_id ) {
		$email_address = HelperFunctions::get_email_address_by_email_id( $email_id );

		$status = array(
			'processing',
			'hold',
		);

		$automation_log = HelperFunctions::get_automaiton_log_data_by_email( $email_address, $status );

		if ( is_array( $automation_log ) && !empty( $automation_log ) ) {
			foreach ( $automation_log as $log ) {
				if ( !empty( $log['automation_id'] ) && !empty( $log['step_id'] ) ) {
					$step_id       = $log['step_id'];
					$automation_id = $log['automation_id'];
					$identifier    = $log['identifier'];
					$step_data     = HelperFunctions::get_step_data( $automation_id, $step_id );
					if ( isset( $step_data['key'] ) && ( 'condition' === $step_data['key'] ) ) {
						$data = array(
							'automation_id' => $automation_id,
							'step_id'       => $step_id,
							'identifier'    => $identifier,
							'key'           => $step_data['key'],
							'data'          => array(
								'user_email' => $email_address,
							),

						);

						$this->process_automation_after_email_open( $data );
					}
				}
			}
		}
	}

	/**
	 * Process automation step after email is opened.
	 *
	 * @param array $data An array of data related to the automation step.
	 *
	 * @return void
	 * @since 1.2.6
	 */
	public function process_automation_after_email_open( $data ) {
		if ( $data && is_array( $data ) ) {
			$step_data = array(
				'step_id'       => $data['step_id'],
				'automation_id' => $data['automation_id'],
				'identifier'    => $data['identifier'],
				'data'          => $data['data'],
				'email_opened'  => 'yes',
			);
			$key       = $data['key'];
			$this->action_process( $step_data, $key );
		}
		do_action( MINT_AUTOMATION_AFTER_EMAIL_OPEN, $data );
	}

	/**
	 * Process automation step after email is clicked.
	 *
	 * @param array $data An array of data related to the automation step.
	 *
	 * @return void
	 * @since 1.2.6
	 */
	public function process_automation_after_email_click( $data ) {
		if ( $data && is_array( $data ) && isset( $data['automation_id'], $data['step_id'] ) ) {
			$is_active = HelperFunctions::step_exist_with_active_automation( $data['automation_id'], $data['step_id'] );
			if ( !$is_active ) {
				return;
			}
			$step_data = array(
				'step_id'       => $data['step_id'],
				'automation_id' => $data['automation_id'],
				'identifier'    => $data['identifier'],
				'data'          => $data['data'],
				'email_clicked' => 'yes',
			);
			$key       = $data['key'];
			$this->action_process( $step_data, $key );
		}

		do_action( MINT_AUTOMATION_AFTER_EMAIL_CLICK, $data );
	}

	/**
	 * Processes the action hook 'mailmint_after_email_click'
	 * by retrieving automation log data and triggering automation after email click.
	 *
	 * @param int $email_id The ID of the email that was clicked.
	 *
	 * @return void
	 * @since 1.2.6
	 */
	public function process_after_email_click( $email_id ) {
		$email_address = HelperFunctions::get_email_address_by_email_id( $email_id );

		$status = array(
			'processing',
			'hold',
		);

		$automation_log = HelperFunctions::get_automaiton_log_data_by_email( $email_address, $status );

		if ( is_array( $automation_log ) && !empty( $automation_log ) ) {
			foreach ( $automation_log as $log ) {
				if ( !empty( $log['automation_id'] ) && !empty( $log['step_id'] ) ) {
					$step_id       = $log['step_id'];
					$automation_id = $log['automation_id'];
					$identifier    = $log['identifier'];
					$step_data     = HelperFunctions::get_step_data( $automation_id, $step_id );
					if ( isset( $step_data['key'] ) && ( 'condition' === $step_data['key'] ) ) {
						$data = array(
							'automation_id' => $automation_id,
							'step_id'       => $step_id,
							'identifier'    => $identifier,
							'key'           => $step_data['key'],
							'data'          => array(
								'user_email' => $email_address,
							),

						);

						$this->process_automation_after_email_click( $data );
					}
				}
			}
		}
	}
}
