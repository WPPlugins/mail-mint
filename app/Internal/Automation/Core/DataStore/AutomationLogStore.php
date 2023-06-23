<?php
/**
 * Manage Automation related database operations
 *
 * @package MintMail\App\Internal\Automation
 * @namespace MintMail\App\Internal\Automation
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 */

namespace MintMail\App\Internal\Automation;

use Mint\MRM\DataBase\Tables\AutomationLogSchema;
use Mint\Mrm\Internal\Traits\Singleton;
use Mint\MRM\DataBase\Tables\AutomationSchema;
use Mint\MRM\DataBase\Tables\AutomationStepSchema;
use MintMail\App\Internal\Automation\AutomationStepModel;
use MintMail\App\Internal\Automation\HelperFunctions;
use wpdb;

/**
 * AutomationLogModel class
 *
 * Manage Automation database related operations.
 *
 * @package MintMail\App\Internal\Automation
 * @namespace MintMail\App\Internal\Automation
 *
 * @version 1.0.0
 */
class AutomationLogModel {

	use Singleton;

	/**
	 * Create or update automation log
	 *
	 * @param array $payload payload.
	 * @return int Automation id.
	 */
	public function create_or_update( $payload ) {
		try {
			if ( isset( $payload['automation_id'], $payload['step_id'], $payload['email'], $payload['status'] ) ) {
				$exist_log = $this->is_automation_log_exist( $payload['email'] );
				if ( !$exist_log ) {
					$this->create( $payload );
				} else {
					$payload['count'] = isset( $exist_log['count'] ) ? (int) $exist_log['count'] + 1 : 1;
					$this->create( $payload );
				}
			}
		} catch ( \Exception $e ) {
			return false;
		}

		return false;
	}


	/**
	 * Create automation log
	 *
	 * @param array $payload payload.
	 * @return int Automation id.
	 */
	private function create( $payload ) {
		try {
			global $wpdb;
			$automation_log_table = $wpdb->prefix . AutomationLogSchema::$table_name;
			$wpdb->insert(
				$automation_log_table,
				array(
					'automation_id' => $payload['automation_id'],
					'step_id'       => $payload['step_id'],
					'email'         => $payload['email'],
					'count'         => 1,
					'status'        => $payload['status'],
					'created_at'    => current_time( 'mysql' ),
					'updated_at'    => current_time( 'mysql' ),
				)
			); // db call ok.

			return $wpdb->insert_id;
		} catch ( \Exception $e ) {
			return false;
		}
	}

	/**
	 * Update automation log
	 *
	 * @param array $payload payload.
	 * @return int Automation id.
	 */
	private function update( $payload ) {
		try {
			global $wpdb;
			$automation_log_table = $wpdb->prefix . AutomationLogSchema::$table_name;

			if ( isset( $payload['created_at'] ) ) {
				unset( $payload['created_at'] );
			}

			$payload['updated_at'] = current_time( 'mysql' );
			$updated               = $wpdb->update(
				$automation_log_table,
				$payload,
				array( 'ID' => $payload['id'] )
			); // db call ok. ; no-cache ok.

			if ( $updated ) {
				return true;
			} else {
				return false;
			}
		} catch ( \Exception $e ) {
			return false;
		}
	}

	/**
	 * Run SQL query to get or search automations automation database
	 *
	 * @param int    $offset offset.
	 * @param int    $limit limit.
	 * @param string $search search.
	 * @param string $status status.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_all( $offset = 0, $limit = 10, $search = '', $status = '' ) {
		global $wpdb;
		$automation_table      = $wpdb->prefix . AutomationSchema::$table_name;
		$automation_step_table = $wpdb->prefix . AutomationStepSchema::$table_name;
		$search_terms          = null;
		$condition             = 'WHERE';

		// Search automation by name.
		if ( ! empty( $search ) ) {
			$search       = $wpdb->esc_like( $search );
			$search_terms = "WHERE name LIKE '%%$search%%'";
			$condition    = 'AND';
		}

		// Prepare sql results for list view.
		try {
			// Return automations in list view.
			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( 'all' === $status ) {
				$select_query = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $automation_table {$search_terms} ORDER BY id DESC LIMIT %d, %d", array( $offset, $limit ) ), ARRAY_A ); // db call ok. ; no-cache ok.
				if ( is_array( $select_query ) ) {
					foreach ( $select_query as $key =>$data ) {
						if ( isset( $data['id'] ) ) {
							$select_query[ $key ]['steps'] = HelperFunctions::get_all_automation_step_by_id( $data['id'] );
						}
					}
				}
				$count_query = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) as total FROM $automation_table" ) ); // db call ok. ; no-cache ok.
			} else {
				$select_query = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $automation_table {$search_terms} {$condition} status=%s ORDER BY id DESC LIMIT %d, %d", array( $status, $offset, $limit ) ), ARRAY_A ); // db call ok. ; no-cache ok.
				if ( is_array( $select_query ) ) {
					foreach ( $select_query as $key =>$data ) {
						if ( isset( $data['id'] ) ) {
							$select_query[ $key ]['steps'] = HelperFunctions::get_all_automation_step_by_id( $data['id'] );
						}
					}
				}
				$count_query = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) as total FROM $automation_table WHERE status=%s", array( $status ) ) ); // db call ok. ; no-cache ok.
			}

			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared

			$count       = (int) $count_query;
			$total_pages = ceil( $count / $limit );

			return array(
				'data'        => $select_query,
				'total_pages' => $total_pages,
				'count'       => $count,
			);
		} catch ( \Exception $e ) {
			return null;
		}
	}

	/**
	 * Delete a automation automation the database
	 *
	 * @param mixed $id automation id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function destroy( $id ) {
		global $wpdb;
		$automation_table = $wpdb->prefix . AutomationSchema::$table_name;

		if ( ! self::is_automation_exist( $id ) ) {
			return false;
		}
		return $wpdb->delete( $automation_table, array( 'id' => $id ) ); // db call ok. ; no-cache ok.
	}

	/**
	 * Check existing form on database
	 *
	 * @param mixed $id Form id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function is_automation_exist( $id ) {
		global $wpdb;
		$form_table = $wpdb->prefix . AutomationSchema::$table_name;
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$select_query = $wpdb->prepare( "SELECT * FROM $form_table WHERE id = %d", array( $id ) );
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared
		$results = $wpdb->get_results( $select_query ); // db call ok. ; no-cache ok.
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared

		if ( $results ) {
			return true;
		}
		return false;
	}

	/**
	 * Delete multiple forms
	 *
	 * @param array $automation_ids form ids.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function destroy_all( $automation_ids ) {
		global $wpdb;
		$automation_table = $wpdb->prefix . AutomationLogSchema::$table_name;

		if ( is_array( $automation_ids ) && count( $automation_ids ) > 0 ) {
			$automation_ids = implode( ',', array_map( 'intval', $automation_ids ) );
			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$result = $wpdb->query( $wpdb->prepare( 'DELETE FROM %1s WHERE id IN(%1s)', $automation_table, $automation_ids ) ); //  phpcs:ignore.
			return $result;
			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
		return false;
	}

	/**
	 * Check existing automation on database
	 *
	 * @param string $email user email.
	 *
	 * @return mixed
	 * @since 1.0.0
	 */
	public static function is_automation_log_exist( $email ) {
		global $wpdb;
		$automation_log_table = $wpdb->prefix . AutomationLogSchema::$table_name;
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$select_query = $wpdb->prepare( "SELECT * FROM $automation_log_table WHERE email = %s", array( $email ) );
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared
		$results = $wpdb->get_results( $select_query ); // db call ok. ; no-cache ok.
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared

		if ( $results ) {
			return isset( $results[0] ) ? $results[0] : false;
		}
		return false;
	}



	/**
	 * Run SQL query to get a automation from automation database
	 *
	 * @param int $id automation id.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_single( $id ) {
		try {
			$enterance        = HelperFunctions::count_total_enterance( $id );
			$completed        = HelperFunctions::count_completed_automation( $id );
			$exited           = HelperFunctions::count_exited_automation( $id );
			$steps            = HelperFunctions::get_all_automation_step_by_id( $id );
			$total_email_send = 0;
			$step_data        = array();
			if ( is_array( $steps ) ) {
				foreach ( $steps as $step ) {
					if ( isset( $step['step_id'] ) ) {
						$step_enterance = HelperFunctions::count_total_enterance_in_step( $step['step_id'] );
						$step_completed = HelperFunctions::count_completed_step( $step['step_id'] );
						$step_exited    = HelperFunctions::count_exited_step( $step['step_id'] );
						$data           = array(
							'step_id'   => $step['step_id'],
							'key'       => $step['key'],
							'type'      => $step['type'],
							'enterance' => $step_enterance,
							'completed' => $step_completed,
							'exited'    => $step_exited,
						);

						if ( 'sendMail' === $step['key'] ) {
							$data['send']     = HelperFunctions::count_sent_mail( $step['step_id'] );
							$total_email_send = $total_email_send + $data['send'];
							$data['opend']    = HelperFunctions::count_opend_mail( $step['step_id'] );
							$data['clicked']  = HelperFunctions::count_clicked_mail( $step['step_id'] );
						}

						$step_data[ $step['step_id'] ] = $data;
					}
				}
			}

			$response = array(
				'enterance' => $enterance,
				'completed' => $completed,
				'exited'    => $exited,
				'step_data' => $step_data,
			);

			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			return array(
				'data' => $response,
			);
		} catch ( \Exception $e ) {
			return null;
		}
	}


	/**
	 * Run SQL query to get a automation from automation database
	 *
	 * @param int    $id automation id.
	 * @param string $filter Filter by Week/Month/Year.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_automation_performance_analytics( $id, $filter ) {
		try {
			$performance_data = HelperFunctions::count_performance_data( $id, $filter );

			foreach ( $performance_data as $key =>$data ) {
				$performance_data[ $key ]['open_rate']  = ( $data['total_sent'] ) ? ( $data['total_open'] / $data['total_sent'] ) * 100 : 0;
				$performance_data[ $key ]['click_rate'] = ( $data['total_sent'] ) ? ( $data['total_click'] / $data['total_sent'] ) * 100 : 0;

				$date                                  = date_create( $key );
				$performance_data[ $key ]['bar_title'] = date_format( $date, 'l' );
			}

			$response = array(
				'performance' => $performance_data,
			);

			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			return array(
				'data' => $response,
			);
		} catch ( \Exception $e ) {
			return null;
		}
	}

	/**
	 * Run SQL query to get a automation from automation database
	 *
	 * @param int    $id automation id.
	 * @param string $filter Filter by Week/Month/Year.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_automation_overall_analytics( $id, $filter ) {
		try {
			$total_email_send     = HelperFunctions::count_total_email_sent( $id, $filter );
			$subscriber_completed = HelperFunctions::count_completed_subscribers( $id, $filter );
			$entrance             = HelperFunctions::count_total_entrance_with_filter( $id, $filter );

			$overall_data = array(
				'subscriber_completed' => $subscriber_completed,
				'email_sent'           => $total_email_send['total_sent'],
				'entrance'             => $entrance,
			);
			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			return array(
				'data' => $overall_data,
			);
		} catch ( \Exception $e ) {
			return null;
		}
	}

}
