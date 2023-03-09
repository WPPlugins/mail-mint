<?php
/**
 * WordPress triggers
 *
 * @package MintMail\App\Internal\Automation\Connector\trigger
 */

namespace MintMail\App\Internal\Automation\Connector\trigger;

use Mint\MRM\DataBase\Models\ContactModel;
use Mint\Mrm\Internal\Traits\Singleton;
use MintMail\App\Internal\Automation\HelperFunctions;

/**
 * WordPress triggers
 *
 * @package MintMail\App\Internal\Automation\Connector
 */
class MintFormTriggers {

	use Singleton;


	/**
	 * Connector name
	 *
	 * @var $connector_name
	 */
	public $connector_name = 'MintForm';


	/**
	 * Initialization of WordPress hooks
	 */
	public function init() {
		add_action( 'mailmint_after_form_submit', array( $this, 'mrm_after_form_submission' ), 10, 3 );
		add_action( 'mailmint_tag_applied', array( $this, 'mrm_after_tag_applied' ), 10, 2 );
		add_action( 'mailmint_list_applied', array( $this, 'mrm_after_list_applied' ), 10, 2 );
	}


	/**
	 * Validate trigger settings
	 *
	 * @param array $step_data Get Step Data.
	 * @param array $data Get all Data.
	 * @return bool
	 */
	public function validate_settings( $step_data, $data ) {
		$step_data    = HelperFunctions::get_step_data( $step_data['automation_id'], $step_data['step_id'] );
		$trigger_name = isset( $data['trigger_name'] ) ? $data['trigger_name'] : '';
		if ( 'mint_tag_applied' === $trigger_name || 'mint_list_applied' === $trigger_name ) {
			$group_name = '';
			if ( 'mint_tag_applied' === $trigger_name ) {
				$group_name = 'tag_applied';
			}
			if ( 'mint_list_applied' === $trigger_name ) {
				$group_name = 'list_applied';
			}
			if ( isset( $step_data['settings'] ) ) {
				if ( isset( $step_data['settings'][ $group_name ]['type'] ) && 'any' === $step_data['settings'][ $group_name ]['type'] ) {
					return true;
				} elseif ( isset( $step_data['settings'][ $group_name ]['type'] ) && 'selected' === $step_data['settings'][ $group_name ]['type'] ) {
					if ( isset( $step_data['settings'][ $group_name ]['group'] ) && is_array( $step_data['settings'][ $group_name ]['group'] ) ) {
						foreach ( $step_data['settings'][ $group_name ]['group'] as $group ) {
							$key            = false;
							$group_contacts = array_column( $data['data']['groups'], 'id' );
							if ( !$group_contacts ) {
								$form_group_data = $data['data']['groups'];
								if ( !empty( $form_group_data ) ) {
									if ( in_array( $group['id'], $form_group_data ) ) {  //phpcs:ignore
										$key = true;
									}
								}
							} else {
								$key = array_search( $group['id'], array_column( $data['data']['groups'], 'id' ) ); //phpcs:ignore
                                if ( false !== $key ) { //phpcs:ignore
									return true;
								}
							}
							return $key;
						}
					}
				}
				return false;
			}
		}

		if ( 'mint_form_submission' === $trigger_name && !empty( $step_data['settings']['mailmint_form_settings']['form_id'] ) ) {
			return $step_data['settings']['mailmint_form_settings']['form_id'] == $data['data']['form_id']; //phpcs:ignore
		}

		return true;
	}


	/**
	 * Mail Mint form submission
	 *
	 * @param int   $form_id Submitted Form ID.
	 * @param int   $contact_id Get Contact ID.
	 * @param array $contact Get contact Array.
	 */
	public function mrm_after_form_submission( $form_id, $contact_id, $contact ) {
		$data = array(
			'connector_name' => $this->connector_name,
			'trigger_name'   => 'mint_form_submission',
			'data'           => array(
				'user_email' => $contact->get_email(),
				'first_name' => $contact->get_first_name(),
				'last_name'  => $contact->get_last_name(),
				'form_id'    => $form_id,
			),
		);
		do_action( MINT_TRIGGER_AUTOMATION, $data );
	}


	/**
	 * Mint list applied
	 *
	 * @param array $lists Get lists array.
	 * @param int   $contact_ids Get Contact IDs.
	 */
	public function mrm_after_list_applied( $lists, $contact_ids ) {
		$contacts = is_array( $contact_ids ) ? $contact_ids : array( $contact_ids );
		foreach ( $contacts as $contact_id ) {
			$contact = ContactModel::get( $contact_id );
			$data    = array(
				'connector_name' => $this->connector_name,
				'trigger_name'   => 'mint_list_applied',
				'data'           => array(
					'user_email' => isset( $contact['email'] ) ? $contact['email'] : '',
					'first_name' => isset( $contact['first_name'] ) ? $contact['first_name'] : '',
					'last_name'  => isset( $contact['last_name'] ) ? $contact['last_name'] : '',
					'groups'     => $lists,
				),
			);
			do_action( MINT_TRIGGER_AUTOMATION, $data );
		}
	}

	/**
	 * Mint tag applied
	 *
	 * @param array $tags Get tags Array.
	 * @param int   $contact_ids Get Contact IDs.
	 */
	public function mrm_after_tag_applied( $tags, $contact_ids ) {
		$contacts = is_array( $contact_ids ) ? $contact_ids : array( $contact_ids );
		foreach ( $contacts as $contact_id ) {
			$contact = ContactModel::get( $contact_id );
			$data    = array(
				'connector_name' => $this->connector_name,
				'trigger_name'   => 'mint_tag_applied',
				'data'           => array(
					'user_email' => isset( $contact['email'] ) ? $contact['email'] : '',
					'first_name' => isset( $contact['first_name'] ) ? $contact['first_name'] : '',
					'last_name'  => isset( $contact['last_name'] ) ? $contact['last_name'] : '',
					'groups'     => $tags,
				),
			);
			do_action( MINT_TRIGGER_AUTOMATION, $data );
		}
	}
}

