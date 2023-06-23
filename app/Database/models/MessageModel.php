<?php
/**
 * Manage message related databse operation.
 *
 * @package Mint\MRM\DataBase\Models
 * @namespace Mint\MRM\DataBase\Models
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 */

namespace Mint\MRM\DataBase\Models;

use DateInterval;
use DateTime;
use Mint\MRM\DataBase\Tables\ContactSchema;
use Mint\MRM\DataBase\Tables\EmailMetaSchema;
use Mint\MRM\DataBase\Tables\EmailSchema;
use Mint\Mrm\Internal\Traits\Singleton;

/**
 * EmailModel class
 *
 * Manage message related databse operation.
 *
 * @package Mint\MRM\DataBase\Models
 * @namespace Mint\MRM\DataBase\Models
 *
 * @version 1.0.0
 */
class EmailModel {

	/**
	 * SQL query to create a new email
	 *
	 * @param mixed $email Mint email array.
	 * @return bool
	 * @since 1.0.0
	 */
	public static function insert( $email ) {
		global $wpdb;
		$table = $wpdb->prefix . EmailSchema::$table_name;

		$email['created_at'] = current_time( 'mysql' );
		$wpdb->insert(
			$table,
			$email
		); // db call ok. ; no-cache ok.
		return $wpdb->insert_id;
	}


	/**
	 * SQL query to insert a new row on broadcast email meta
	 *
	 * @param mixed $email_meta Mint email meta array.
	 * @return bool
	 * @since 1.0.0
	 */
	public static function insert_broadcast_email_meta( $email_meta ) {
		global $wpdb;
		$table = $wpdb->prefix . EmailMetaSchema::$table_name;
		// phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		// phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		$wpdb->insert(
			$table,
			$email_meta
		); // db call ok. ; no-cache ok.
		return $wpdb->insert_id;
	}


	/**
	 * SQL query to update row on broadcast email meta
	 *
	 * @param mixed $email_meta Mint email meta array.
	 * @param mixed $key Mint email meta key.
	 * @param mixed $email_id Mint broadcast email id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function update_broadcast_email_meta( $email_meta, $key, $email_id ) {
		global $wpdb;
		$table = $wpdb->prefix . EmailMetaSchema::$table_name;
		$wpdb->update(
			$table,
			$email_meta,
			array(
				'mint_email_id' => $email_id,
				'meta_key'      => $key,
			)
		); // db call ok. no-cache ok.
		return true;
	}


	/**
	 * SQL query to get all emails relate to a contact or all users
	 *
	 * @param mixed $offset offset.
	 * @param mixed $limit limit.
	 * @param mixed $search search.
	 * @param mixed $contact_id contact id.
	 * @return bool\array
	 * @since 1.0.0
	 */
	public static function get_emails_to_contact( $offset = 0, $limit = 10, $search = '', $contact_id = null ) {
		global $wpdb;
		$table_name   = $wpdb->prefix . EmailSchema::$table_name;
		$search_terms = null;

		// Search email by address, or subject.
		if ( ! empty( $search ) ) {
			$search       = $wpdb->esc_like( $search );
			$search_terms = "WHERE email_address LIKE '%" . $search . "%' OR email_subject LIKE '%" . $search . "%'";
		}

		if ( ! empty( $contact_id ) ) {
			$search_terms = "WHERE contact_id = {$contact_id}";
		}

		if ( ! empty( $search ) && ! empty( $contact_id ) ) {
			$search_terms = "WHERE email_address LIKE '%" . $search . "%' OR email_subject LIKE '%" . $search . "%' AND contact_id = '%" . $contact_id . "%'";
		}

		// Prepare sql results for list view.
		try {
			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
			$select_query = $wpdb->prepare( "SELECT * FROM {$table_name} %s ORDER BY id DESC LIMIT %d, %d", array( $search_terms, $offset, $limit ) );
			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
			// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared 
			$query_results = $wpdb->get_results( $select_query ); // db call ok. no-cache ok.
			// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared 
			$results = json_decode( wp_json_encode( $query_results ), true );

			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
			$count_query = $wpdb->prepare( "SELECT COUNT(*) as total FROM {$table_name} %s", $search_terms );
			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
			// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared 
			$count_data = $wpdb->get_results( $count_query ); // db call ok. no-cache ok.
			// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared 
			$count_array = json_decode( wp_json_encode( $count_data ), true );

			$count       = (int) $count_array['0']['total'];
			$total_pages = ceil( $count / $limit );

			return array(
				'data'        => $results,
				'total_pages' => $total_pages,
			);
		} catch ( \Exception $e ) {
			return null;
		}
	}



	/**
	 * SQL query to get all emails relate to a contact
	 *
	 * @param mixed $contact_id contact id.
	 * @return bool\array
	 * @since 1.0.0
	 */
	public static function get_messages( $contact_id ) {
		global $wpdb;
		$message_table_name = $wpdb->prefix . EmailSchema::$table_name;
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 
		$sql = $wpdb->prepare( "SELECT * FROM {$message_table_name} WHERE `contact_id` = %d", $contact_id );
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared 

		try {
			$messages = $wpdb->get_results( $sql, ARRAY_A ); // db call ok. no-cache ok.
			$index    = 0;

			foreach ( $messages as $message ) {
				if ( isset( $message['created_at'] ) ) {
					$messages[ $index ]['created_time'] = $message['created_at'];
					$messages[ $index ]['created_at']   = human_time_diff( strtotime( $message['created_at'] ), time() );
					$index++;
				}
			}
			return $messages;
		} catch ( \Exception $e ) {
			return array();
		}
	}

	/**
	 * SQL query to update emails
	 *
	 * @param int $message_id message id.
	 * @param int $key key.
	 * @param int $value value.
	 * @return void
	 * @since 1.0.0
	 */
	public static function update( $message_id, $key, $value ) {
		global $wpdb;
		$msg_table_name = $wpdb->prefix . EmailSchema::$table_name;
		$wpdb->update( $msg_table_name, array( $key => $value ), array( 'id' => $message_id ) ); // db call ok. no-cache ok.
	}


	/**
	 * SQL query to update emails by hash
	 *
	 * @param int $hash email random hash.
	 * @param int $args argumnents to update.
	 * @return void
	 * @since 1.0.0
	 */
	public static function update_email_by_hash( $hash, $args ) {
		global $wpdb;
		$msg_table_name = $wpdb->prefix . EmailSchema::$table_name;
		$wpdb->update( $msg_table_name, $args, array( 'email_hash' => $hash ) ); // db call ok. no-cache ok.
	}


	/**
	 * SQL query to update broadcast email meta
	 *
	 * @param string $key Meta key.
	 * @param string $value Meta value.
	 * @param int    $email_id Email id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function insert_or_update_email_meta( $key, $value, $email_id ) {
		$meta_exist = self::is_email_meta_exist( $key, $email_id );
		if ( ! $meta_exist ) {
			$meta_args = array(
				'mint_email_id' => $email_id,
				'meta_key'      => $key,
				'meta_value'    => $value,
				'created_at'    => current_time( 'mysql' ),
			);
			return self::insert_broadcast_email_meta( $meta_args );
		} else {
			$meta_args = array(
				'meta_value' => $value,
				'updated_at' => current_time( 'mysql' ),
			);
			return self::update_broadcast_email_meta( $meta_args, $key, $email_id );
		}
	}


	/**
	 * SQL query only to insert broadcast email meta
	 *
	 * @param string $key Meta key.
	 * @param string $value Meta value.
	 * @param int    $email_id Email id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function insert_email_meta( $key, $value, $email_id ) {
		$meta_args = array(
			'mint_email_id' => $email_id,
			'meta_key'      => $key,
			'meta_value'    => $value,
			'created_at'    => current_time( 'mysql' ),
		);
		return self::insert_broadcast_email_meta( $meta_args );
	}


	/**
	 * SQL query to get broadcast email meta
	 *
	 * @param string $key Meta key.
	 * @param int    $email_id Email id.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function is_email_meta_exist( $key, $email_id ) {
		global $wpdb;
		$table_name   = $wpdb->prefix . EmailMetaSchema::$table_name;
		$select_query = $wpdb->prepare( "SELECT id FROM $table_name WHERE mint_email_id = %d AND meta_key = %s", array( $email_id, $key ) ); //phpcs:ignore
		$results      = $wpdb->get_var( $select_query ); // db call ok. ; no-cache ok.
		if ( $results ) {
			return true;
		}
		return false;
	}


	/**
	 * Run sql query to get emails information for a contact
	 *
	 * @param int $contact_id contact id.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_emails_to_contact_details( $contact_id ) {
		global $wpdb;
		$table_name = $wpdb->prefix . EmailSchema::$table_name;
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE contact_id = %d ORDER BY id DESC", array( $contact_id ) ), ARRAY_A ); //phpcs:ignore
	}

	/**
	 * Run sql query to get the count of email open on contact
	 *
	 * @param int    $contact_id contact id.
	 * @param string $condition condition.
	 *
	 * @return float
	 * @since 1.0.0
	 */
	public static function count_email_open_click_on_contact( $contact_id, $condition ) {
		global $wpdb;
		$email_table = $wpdb->prefix . EmailSchema::$table_name;
		$meta_table  = $wpdb->prefix . EmailMetaSchema::$table_name;

		$select_query = $wpdb->get_results( $wpdb->prepare( "SELECT COUNT(mail.id) as total FROM $email_table as mail INNER JOIN $meta_table as mail_meta ON mail.id=mail_meta.mint_email_id WHERE mail.contact_id = %d AND mail_meta.meta_key = %s", array( $contact_id, $condition ) ), ARRAY_A ); //phpcs:ignore

		$result = array();

		if ( is_array( $select_query ) ) {
			foreach ( $select_query as $key =>$data ) {
				if ( isset( $data['total'] ) ) {
					$result = $data['total'];
				}
			}
		}

		return $result;
	}


	/**
	 * Run sql query to count delivered emails
	 *
	 * @param int    $email_id mint email id.
	 * @param string $status Email sending status.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_delivered_status( $email_id, $status ) {
		global $wpdb;
		$table_name = $wpdb->prefix . EmailSchema::$table_name;
		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(status) as total_delivered FROM $table_name WHERE email_id = %d AND status = %s", array( $email_id, $status ) ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total emails opening
	 *
	 * @param int $email_id mint email id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_email_open( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_open' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total emails opening on campaign
	 *
	 * @param int $campaign_id mint campaign id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function calculate_open_rate_on_campaign( $campaign_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_open' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE campaign_id = %d)", array( $campaign_id )  ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total emails click on campaign
	 *
	 * @param int $campaign_id mint campaign id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function calculate_click_rate_on_campaign( $campaign_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_click' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE campaign_id = %d)", array( $campaign_id )  ) ); //phpcs:ignore
	}

	/**
	 * Run sql query to count total emails click on campaign
	 *
	 * @param int $campaign_id mint campaign id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function calculate_bounched_on_campaign( $campaign_id ) {
		global $wpdb;
		$broadcast_email_table = $wpdb->prefix . EmailSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) as total_click FROM {$broadcast_email_table} WHERE status = 'failed' AND campaign_id = %d", array( $campaign_id )  ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count delivered emails on campaign
	 *
	 * @param int    $campaign_id mint campaign id.
	 * @param string $status Email sending status.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_delivered_status_on_campaign( $campaign_id, $status ) {
		global $wpdb;
		$table_name = $wpdb->prefix . EmailSchema::$table_name;
		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(status) as total_delivered FROM $table_name WHERE campaign_id = %d AND status = %s", array( $campaign_id, $status ) ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total unsubscribe
	 *
	 * @param int $email_id mint email id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_unsubscribe( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_unsubscribe FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_unsubscribe' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total unsubscribe on campaign
	 *
	 * @param int $campaign_id mint campaign id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_unsubscribe_on_campaign( $campaign_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_unsubscribe FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_unsubscribe' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE campaign_id = %d)", array( $campaign_id )  ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total emails opening on every hour
	 *
	 * @param int $email_id mint email id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_per_hour_total_email_open( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$result = $wpdb->get_results( $wpdb->prepare( "SELECT date_format(created_at,'%H %p') as label, COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_open' AND meta_value = 1 AND created_at >= now() - INTERVAL 1 DAY AND HOUR(created_at) AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d) GROUP BY date_format(created_at,'%H %p')", array( $email_id ) ), ARRAY_A ); //phpcs:ignore
		return array_column( $result, 'total_open', 'label' );
	}


	/**
	 * Run sql query to count total click on every hour
	 *
	 * @param int $email_id mint email id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_per_hour_total_link_click( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$result = $wpdb->get_results( $wpdb->prepare( "SELECT date_format(created_at,'%H %p') as label, COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_click' AND meta_value = 1 AND created_at >= now() - INTERVAL 1 DAY AND HOUR(created_at) AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d) GROUP BY date_format(created_at,'%H %p')", array( $email_id ) ), ARRAY_A ); //phpcs:ignore
		return array_column( $result, 'total_click', 'label' );
	}


	/**
	 * Run sql query to count total emails opening on speceific time range
	 *
	 * @param int    $email_id mint email id.
	 * @param string $meta_key mint email meta key.
	 * @param int    $start_time Start time to count open or click.
	 * @param int    $end_time End time to count open or click.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_four_hours_email_open( $email_id, $meta_key, $start_time, $end_time ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;
		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) FROM {$broadcast_email_meta_table} WHERE meta_key = %s AND meta_value = 1 AND created_at >= now() - INTERVAL 1 DAY AND HOUR(created_at) BETWEEN %d AND %d AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $meta_key, $start_time, $end_time, $email_id ) ) ); //phpcs:ignore
	}


	/**
	 * Run sql query to count total clicks on emails
	 *
	 * @param int $email_id mint email id.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_email_click( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'is_click' AND meta_value = 1 AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
	}


	/**
	 * Get broadcast email id by email hash
	 *
	 * @param string $hash Email address hash.
	 *
	 * @return string
	 *
	 * @since 1.0.0
	 */
	public static function get_broadcast_email_by_hash( $hash ) {
		global $wpdb;
		$email_table  = $wpdb->prefix . EmailSchema::$table_name;
		$select_query = $wpdb->prepare( "SELECT `id` FROM {$email_table} WHERE email_hash=%s", $hash ); //phpcs:ignore
		return $wpdb->get_var( $select_query ); // db call ok. ; no-cache ok.
	}


	/**
	 * Prepare total number of open based on user agent or devices
	 *
	 * @param mixed $email_id Email id.
	 * @param mixed $total_open Total email open.
	 * @return object|array
	 *
	 * @since 1.0.0
	 */
	public static function count_total_email_open_on_device( $email_id, $total_open ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$desktop      = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_open_agent' AND meta_value = 'desktop' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$mobile       = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_open_agent' AND meta_value = 'mobile' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$tab 		  = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_open_agent' AND meta_value = 'tab' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$unidentified = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_open FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_open_agent' AND meta_value = 'unidentified' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore

		$divide_by    = 0 == $total_open ? 1 : $total_open; //phpcs:ignore
		return array(
			'desktop'      => number_format( (float) ( $desktop / $divide_by ) * 100, 2, '.', '' ),
			'mobile'       => number_format( (float) ( $mobile / $divide_by ) * 100, 2, '.', '' ),
			'tab'          => number_format( (float) ( $tab / $divide_by ) * 100, 2, '.', '' ),
			'unidentified' => number_format( (float) ( $unidentified / $divide_by ) * 100, 2, '.', '' ),
		);
	}


	/**
	 * Prepare total number of click based on user agent or devices
	 *
	 * @param mixed $email_id Email id.
	 * @param mixed $total_click Total email click.
	 * @return object|array
	 *
	 * @since 1.0.0
	 */
	public static function count_total_email_click_on_device( $email_id, $total_click ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$desktop      = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_click_agent' AND meta_value = 'desktop' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$mobile       = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_click_agent' AND meta_value = 'mobile' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$tab 		  = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_click_agent' AND meta_value = 'tab' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore
		$unidentified = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_click FROM {$broadcast_email_meta_table} WHERE meta_key = 'user_click_agent' AND meta_value = 'unidentified' AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d)", array( $email_id )  ) ); //phpcs:ignore

		$divide_by    = 0 == $total_click ? 1 : $total_click; //phpcs:ignore
		return array(
			'desktop'      => number_format( (float) ( $desktop / $divide_by ) * 100, 2, '.', '' ),
			'mobile'       => number_format( (float) ( $mobile / $divide_by ) * 100, 2, '.', '' ),
			'tab'          => number_format( (float) ( $tab / $divide_by ) * 100, 2, '.', '' ),
			'unidentified' => number_format( (float) ( $unidentified / $divide_by ) * 100, 2, '.', '' ),
		);
	}

	/**
	 * Run sql query to count delivered emails for a contact
	 *
	 * @param int    $contact_id mint contact id.
	 * @param string $status Email sending status.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function count_delivered_status_single_contact( $contact_id, $status ) {
		global $wpdb;
		$table_name = $wpdb->prefix . EmailSchema::$table_name;
		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(status) as total_delivered FROM $table_name WHERE contact_id = %d AND status = %s", array( $contact_id, $status ) ) ); //phpcs:ignore
	}

	/**
	 * Run sql query to find the last opened email time
	 *
	 * @param int    $contact_id mint contact id.
	 * @param string $condition Email sending status.
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public static function last_opened_email_single_contact( $contact_id, $condition ) {
		global $wpdb;
		$email_table = $wpdb->prefix . EmailSchema::$table_name;
		$meta_table  = $wpdb->prefix . EmailMetaSchema::$table_name;

		$select_query = $wpdb->get_results( $wpdb->prepare( "SELECT mail_meta.created_at as last_opened FROM $email_table as mail INNER JOIN $meta_table as mail_meta ON mail.id=mail_meta.mint_email_id WHERE mail.contact_id = %d AND mail_meta.meta_key = %s ORDER BY mail_meta.id DESC LIMIT 1 ", array( $contact_id, $condition ) ), ARRAY_A ); //phpcs:ignore

		$result = array();

		if ( is_array( $select_query ) ) {
			foreach ( $select_query as $key =>$data ) {
				if ( isset( $data['last_opened'] ) ) {
					$result = $data['last_opened'];
				}
			}
		}

		$time_diff = 'N/A';
		if ( !is_array( $result ) ) {
			$time_diff = human_time_diff( strtotime( $result ), current_time( 'timestamp' ) ); //phpcs:ignore
		}

		return $time_diff;
	}


	/**
	 * Run SQL Query to get a single contact information by hash
	 *
	 * @param mixed $hash Contact email address hash.
	 *
	 * @return object
	 * @since 1.0.0
	 */
	public static function get_contact_id_by_hash( $hash ) {
		global $wpdb;
		$email_table = $wpdb->prefix . EmailSchema::$table_name;
		return $wpdb->get_row( $wpdb->prepare( "SELECT `contact_id` FROM {$email_table} WHERE email_hash = %s", array( $hash ) ), ARRAY_A ); //phpcs:ignore
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared
	}


	/**
	 * Return revenue array for week or month or year
	 *
	 * @param mixed $filter Response filter variable.
	 * @param mixed $email_type Campaign or automation email type.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_total_from_email( $filter, $email_type ) {
		$revenue_arr = array();
		if ( 'weekly' === $filter ) {
			$order_ids = self::get_order_ids_for_week( $email_type );
			if ( !empty( $order_ids ) ) {
				$revenue_arr = self::get_order_total_for_week( $order_ids );
			}
		} elseif ( 'all' === $filter ) {
			global $wpdb;
			$contact_table = $wpdb->prefix . ContactSchema::$table_name;

			$first_date = $wpdb->get_row( $wpdb->prepare( 'SELECT created_at FROM %1s LIMIT 1', $contact_table ), ARRAY_A ); //phpcs:ignore
			$first_date = isset( $first_date['created_at'] ) ? $first_date['created_at'] : '';
			$prev_date  = new DateTime( $first_date );
			$curt_date  = new DateTime();
			$interval   = $prev_date->diff( $curt_date );
			$days       = $interval->days;

			if ( $days <= 7 ) {
				$order_ids = self::get_order_ids_for_week( $email_type );
				if ( !empty( $order_ids ) ) {
					$revenue_arr = self::get_order_total_for_week( $order_ids );
				}
			} elseif ( $days > 7 && $days <= 31 ) {
				$order_ids = self::get_order_ids_for_month( $email_type );
				if ( !empty( $order_ids ) ) {
					$revenue_arr = self::get_order_total_for_month( $order_ids );
				}
			} elseif ( $days > 31 && $days <= 365 ) {
				$order_ids = self::get_order_ids_for_year( $email_type );
				if ( !empty( $order_ids ) ) {
					$revenue_arr = self::get_order_total_for_year( $order_ids );
				}
			} elseif ( $days > 365 && $days <= 1460 ) {
				$order_ids = self::get_order_ids_for_quarterly( $first_date, $email_type );
				if ( !empty( $order_ids ) ) {
					$revenue_arr = self::get_order_total_for_quarterly( $order_ids, $first_date );
				}
			} else {
				$order_ids = self::get_order_ids_for_all_yearly( $first_date, $email_type );
				if ( !empty( $order_ids ) ) {
					$revenue_arr = self::get_order_total_for_all_yearly( $order_ids, $first_date );
				}
			}
		} elseif ( 'monthly' === $filter ) {
			$order_ids = self::get_order_ids_for_month( $email_type );
			if ( !empty( $order_ids ) ) {
				$revenue_arr = self::get_order_total_for_month( $order_ids );
			}
		} else {
			$order_ids = self::get_order_ids_for_year( $email_type );
			if ( !empty( $order_ids ) ) {
				$revenue_arr = self::get_order_total_for_year( $order_ids );
			}
		}
		return $revenue_arr;
	}


	/**
	 * Prepare order total or revenue for week
	 *
	 * @param mixed $order_ids array of all order ids.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_total_for_week( $order_ids ) {
		global $wpdb;

		$week_start_end = get_weekstartend( current_time( 'mysql' ), get_option( 'start_of_week', 1 ) );
		$start_of_week  = date_i18n( 'Y-m-d', $week_start_end[ 'start' ] );
		$end_of_week    = date_i18n( 'Y-m-d', $week_start_end[ 'end' ] );

		$query  = "SELECT DATE_FORMAT(date_created, '%b %e') AS label";
		$query .= ', SUM(total_sales) as order_total ';
		$query .= "FROM {$wpdb->prefix}wc_order_stats ";
		$query .= 'WHERE (order_id IN (' . implode( ',', $order_ids ) . ') OR parent_id IN (' . implode( ',', $order_ids ) . ')) ';
		$query .= "AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order') ";
		$query .= "AND DATE_FORMAT(date_created, '%Y-%m-%d') >= '{$start_of_week}' ";
		$query .= "AND DATE_FORMAT(date_created, '%Y-%m-%d') <= '{$end_of_week}' ";
		$query .= "GROUP BY DATE_FORMAT(date_created, '%b %e') ";
		$query .= "ORDER BY DATE_FORMAT(date_created, '%c %e') ASC";

		$result = $wpdb->get_results( $query, ARRAY_A ); //phpcs:ignore

		$result = array_column( $result, 'order_total', 'label' );

		$week_days = array();
		$interval  = 0;
		while ( $interval < 7 ) {
			$label               = date( 'M j', strtotime( $start_of_week . '+' . $interval . 'day' ) ); //phpcs:ignore
			$week_days[ $label ] = 0;
			$interval++;
		}
		return array_merge( $week_days, $result );
	}


	/**
	 * Prepare order total or revenue for week
	 *
	 * @param mixed $order_ids array of all order ids.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_total_for_month( $order_ids ) {
		global $wpdb;

		$query  = "SELECT DATE_FORMAT(date_created, '%b %e') AS label";
		$query .= ', SUM(total_sales) as order_total ';
		$query .= "FROM {$wpdb->prefix}wc_order_stats ";
		$query .= 'WHERE (order_id IN (' . implode( ',', $order_ids ) . ') OR parent_id IN (' . implode( ',', $order_ids ) . ')) ';
		$query .= "AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order') ";
		$query .= 'AND (EXTRACT(YEAR_MONTH FROM date_created) = EXTRACT(YEAR_MONTH FROM now())) ';
		$query .= "GROUP BY DATE_FORMAT(date_created, '%b %e') ";
		$query .= "ORDER BY DATE_FORMAT(date_created, '%b %e') ASC";

		$result = $wpdb->get_results( $query, ARRAY_A ); //phpcs:ignore
		$result = array_column( $result, 'order_total', 'label' );

		$current_datetime    = current_datetime();
		$current_month       = date_format( $current_datetime, 'n' );
		$current_month_label = date_format( $current_datetime, 'M' );

		if ( 2 === (int) $current_month ) {
			$days = 28;
		} elseif ( 8 === (int) $current_month || ( 0 !== (int) $current_month % 2 && 9 > (int) $current_month ) || ( 0 === (int) $current_month % 2 && 9 < (int) $current_month ) ) {
			$days = 31;
		} else {
			$days = 30;
		}

		$monthly_days = array();

		for ( $day = 1; $day <= $days; $day++ ) {
			$monthly_days[ $current_month_label . ' ' . $day ] = 0;
		}

		return array_merge( $monthly_days, $result );
	}


	/**
	 * Get order total by quarter for the current year and the next 4 years.
	 *
	 * @param array  $order_ids The IDs of the orders to calculate the total for.
	 * @param string $first_date The date of the first order.
	 * @return array An array of the total order amounts for each quarter, indexed by quarter label.
	 * @since 1.0.0
	 */
	public static function get_order_total_for_quarterly( $order_ids, $first_date ) {
		global $wpdb;

		$query  = "SELECT CONCAT(YEAR(date_created), ' Q', QUARTER(date_created)) AS label";
		$query .= ', SUM(total_sales) as order_total ';
		$query .= "FROM {$wpdb->prefix}wc_order_stats ";
		$query .= 'WHERE (order_id IN (' . implode( ',', $order_ids ) . ') OR parent_id IN (' . implode( ',', $order_ids ) . ')) ';
		$query .= "AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order') ";
		$query .= 'AND date_created >= DATE_SUB(NOW(), INTERVAL 5 YEAR)';
		$query .= "GROUP BY CONCAT(YEAR(date_created), ' Q', QUARTER(date_created)) ";
		$query .= "ORDER BY CONCAT(YEAR(date_created), ' Q', QUARTER(date_created)) ASC";
		$result = $wpdb->get_results( $query, ARRAY_A ); //phpcs:ignore
		$result = array_column( $result, 'order_total', 'label' );

		$quarters     = array();
		$current_year = gmdate( 'Y', strtotime( $first_date ) );
		$count        = 0;

		for ( $year = $current_year; $year < $current_year + 4; $year++ ) {
			for ( $quarter = 1; $quarter <= 4; $quarter++ ) {
				$count++;
				if ( $count > 20 ) {
					break 2;
				}

				$label       = $year . ' Q' . $quarter;
				$subscribers = isset( $result[ $label ] ) ? $result[ $label ] : 0;

				$quarters[ $label ] = $subscribers;
			}
		}
		return array_merge( $quarters, $result );
	}

	/**
	 * Get order total by quarter for the current year and the next 4 years.
	 *
	 * @param array  $order_ids The IDs of the orders to calculate the total for.
	 * @param string $first_date The date of the first order.
	 * @return array An array of the total order amounts for each quarter, indexed by quarter label.
	 * @since 1.0.0
	 */
	public static function get_order_total_for_all_yearly( $order_ids, $first_date ) {
		global $wpdb;

		$query  = "SELECT DATE_FORMAT(date_created, '%Y') AS label";
		$query .= ', SUM(total_sales) as order_total ';
		$query .= "FROM {$wpdb->prefix}wc_order_stats ";
		$query .= 'WHERE (order_id IN (' . implode( ',', $order_ids ) . ') OR parent_id IN (' . implode( ',', $order_ids ) . ')) ';
		$query .= "AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order') ";
		$query .= 'AND date_created BETWEEN DATE_SUB(NOW(), INTERVAL 5 YEAR) AND DATE_ADD(NOW(), INTERVAL 1 YEAR) ';
		$query .= 'GROUP BY YEAR(date_created) ';
		$query .= 'ORDER BY YEAR(date_created) ASC';

		$result = $wpdb->get_results( $query, ARRAY_A ); //phpcs:ignore
		$result = array_column( $result, 'order_total', 'label' );

		$start_year = gmdate( 'Y', strtotime( $first_date ) );
		$last_year  = $start_year + 5;

		$years = array();
		for ( $year = $start_year; $year < $last_year; $year++ ) {
			$years[ $year ] = isset( $result[ $year ] ) ? $result[ $year ] : 0;
		}
		return $years;
	}

	/**
	 * Prepare order total or revenue for week
	 *
	 * @param mixed $order_ids array of all order ids.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_total_for_year( $order_ids ) {
		global $wpdb;

		$query  = "SELECT DATE_FORMAT(date_created, '%b') AS label";
		$query .= ', SUM(total_sales) as order_total ';
		$query .= "FROM {$wpdb->prefix}wc_order_stats ";
		$query .= 'WHERE (order_id IN (' . implode( ',', $order_ids ) . ') OR parent_id IN (' . implode( ',', $order_ids ) . ')) ';
		$query .= "AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order') ";
		$query .= 'AND YEAR(date_created) = YEAR(now()) ';
		$query .= "GROUP BY DATE_FORMAT(date_created, '%b') ";
		$query .= "ORDER BY DATE_FORMAT(date_created, '%b') ASC";

		$result = $wpdb->get_results( $query, ARRAY_A ); //phpcs:ignore
		$result = array_column( $result, 'order_total', 'label' );
		$months = array(
			'Jan' => 0,
			'Feb' => 0,
			'Mar' => 0,
			'Apr' => 0,
			'May' => 0,
			'Jun' => 0,
			'Jul' => 0,
			'Aug' => 0,
			'Sep' => 0,
			'Oct' => 0,
			'Nov' => 0,
			'Dec' => 0,
		);

		return array_merge( $months, $result );
	}


	/**
	 * Return broadcast email meta data
	 *
	 * @param mixed $key email meta key.
	 * @param mixed $value email meta value.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_broadcast_email_meta( $key, $value ) {
		global $wpdb;
		$meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$meta_table} WHERE meta_key = %s AND meta_value = %d", array( $key, $value ) ), ARRAY_A ); //phpcs:ignore
	}


	/**
	 * Return total revenue generated through campaign and automation
	 *
	 * @param mixed $order_ids array of all order ids.
	 * @return int|float
	 * @since 1.0.0
	 */
	public static function get_total_revenue_from_email( $order_ids ) {
		global $wpdb;

		$query = "SELECT SUM(total_sales) as total_sales FROM {$wpdb->prefix}wc_order_stats WHERE (order_id IN (".implode(',', $order_ids).") OR parent_id IN (".implode(',', $order_ids).")) AND status IN ('wc-processing', 'wc-completed', 'wc-refunded', 'wc-on-hold', 'wc-wpfnl-main-order')"; //phpcs:ignore
		return $wpdb->get_var( $query ); //phpcs:ignore
	}


	/**
	 * Return all order ids generated through campaign and automation
	 *
	 * @param mixed $filter Variable to filter revenue data.
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 *
	 * @return int|float
	 * @since 1.0.0
	 */
	public static function get_all_order_ids_from_email( $filter, $first = '', $second = '' ) {
		if ( 'weekly' === $filter ) {
			return self::get_order_ids_for_week( $first, $second );
		} elseif ( 'monthly' === $filter ) {
			return self::get_order_ids_for_month( $first, $second );
		} elseif ( 'all' === $filter ) {
			return self::get_order_ids_for_all( $first, $second );
		} else {
			return self::get_order_ids_for_year( $first, $second );
		}
	}

	/**
	 * Return order ids for week
	 *
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_week( $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$condition = '';

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$week_start_end = get_weekstartend( current_time( 'mysql' ), get_option( 'start_of_week', 1 ) );

		if ( ! empty( $week_start_end[ 'start' ] ) && ! empty( $week_start_end[ 'end' ] ) ) {
			$start_of_week = date_i18n( 'Y-m-d', $week_start_end[ 'start' ] );
			$end_of_week   = date_i18n( 'Y-m-d', $week_start_end[ 'end' ] );

			$query  = 'SELECT meta_value ';
			$query .= "FROM {$email_meta_table} ";
			$query .= "WHERE meta_key =  'order_id' ";
			$query .= $condition;
			$query .= "AND DATE_FORMAT(created_at, '%Y-%m-%d') >= '{$start_of_week}' ";
			$query .= "AND DATE_FORMAT(created_at, '%Y-%m-%d') <= '{$end_of_week}' ";
			return $wpdb->get_col( $query ); //phpcs:ignore
		}

		return array();
	}

	/**
	 * Return order ids for week
	 *
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_all( $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;
		$contact_table    = $wpdb->prefix . ContactSchema::$table_name;

		$first_date = $wpdb->get_row( $wpdb->prepare( 'SELECT created_at FROM %1s LIMIT 1', $contact_table ), ARRAY_A ); //phpcs:ignore
		$first_date = isset( $first_date['created_at'] ) ? $first_date['created_at'] : '';
		$prev_date  = new DateTime( $first_date );
		$curt_date  = new DateTime();
		$interval   = $prev_date->diff( $curt_date );
		$days       = $interval->days;

		if ( $days <= 7 ) {
			return self::get_order_ids_for_week( $first, $second );
		} elseif ( $days > 7 && $days <= 31 ) {
			return self::get_order_ids_for_month( $first, $second );
		} elseif ( $days > 31 && $days <= 365 ) {
			return self::get_order_ids_for_year( $first, $second );
		} elseif ( $days > 365 && $days <= 1460 ) {
			return self::get_order_ids_for_quarterly( $first_date, $first, $second );
		} else {
			return self::get_order_ids_for_all_yearly( $first_date, $first, $second );
		}

		$condition = '';

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$week_start_end = get_weekstartend( current_time( 'mysql' ), get_option( 'start_of_week', 1 ) );

		if ( ! empty( $week_start_end[ 'start' ] ) && ! empty( $week_start_end[ 'end' ] ) ) {
			$start_of_week = date_i18n( 'Y-m-d', $week_start_end[ 'start' ] );
			$end_of_week   = date_i18n( 'Y-m-d', $week_start_end[ 'end' ] );

			$query  = 'SELECT meta_value ';
			$query .= "FROM {$email_meta_table} ";
			$query .= "WHERE meta_key =  'order_id' ";
			$query .= $condition;
			$query .= "AND DATE_FORMAT(created_at, '%Y-%m-%d') >= '{$start_of_week}' ";
			$query .= "AND DATE_FORMAT(created_at, '%Y-%m-%d') <= '{$end_of_week}' ";
			return $wpdb->get_col( $query ); //phpcs:ignore
		}

		return array();
	}

	/**
	 * Prepare order ids for month
	 *
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_month( $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$condition = '';

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$query  = 'SELECT meta_value ';
		$query .= "FROM {$email_meta_table} ";
		$query .= "WHERE meta_key =  'order_id' ";
		$query .= $condition;
		$query .= 'AND (EXTRACT(YEAR_MONTH FROM created_at) = EXTRACT(YEAR_MONTH FROM now())) ';

		return $wpdb->get_col( $query ); //phpcs:ignore
	}

	/**
	 * Prepare order ids for month
	 *
	 * @param mixed $first_date First entry date on contacts table.
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_quarterly( $first_date, $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$condition = '';
		$years     = 4;
		$end_date  = date( 'Y-m-d H:i:s', strtotime( "+{$years} years", strtotime( $first_date ) ) ); //phpcs:ignore

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$query  = 'SELECT meta_value ';
		$query .= "FROM {$email_meta_table} ";
		$query .= "WHERE meta_key =  'order_id' ";
		$query .= $condition;
		$query .= $wpdb->prepare( 'AND created_at BETWEEN %s AND %s ', $first_date, $end_date );

		return $wpdb->get_col( $query ); //phpcs:ignore
	}

	/**
	 * Prepare order ids for month
	 *
	 * @param mixed $first_date First entry date on contacts table.
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_all_yearly( $first_date, $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$condition = '';
		$years     = 5;
		$end_date  = date( 'Y-m-d H:i:s', strtotime( "+{$years} years", strtotime( $first_date ) ) ); //phpcs:ignore

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$query  = 'SELECT meta_value ';
		$query .= "FROM {$email_meta_table} ";
		$query .= "WHERE meta_key =  'order_id' ";
		$query .= $condition;
		$query .= $wpdb->prepare( 'AND created_at BETWEEN %s AND %s ', $first_date, $end_date );

		return $wpdb->get_col( $query ); //phpcs:ignore
	}

	/**
	 * Prepare order ids for year
	 *
	 * @param mixed $first First email type.
	 * @param mixed $second Second to filter revenue data.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_order_ids_for_year( $first = '', $second = '' ) {
		global $wpdb;
		$email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		$condition = '';

		if ( empty( $second ) ) {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}') ";
		} else {
			$condition = "AND mint_email_id IN (SELECT id FROM {$email_table} WHERE email_type = '{$first}' OR email_type = '{$second}') ";
		}

		$query  = 'SELECT meta_value ';
		$query .= "FROM {$email_meta_table} ";
		$query .= "WHERE meta_key =  'order_id' ";
		$query .= $condition;
		$query .= 'AND YEAR(created_at) = YEAR(now()) ';

		return $wpdb->get_col( $query ); //phpcs:ignore
	}


	/**
	 * Return total order placed through a campaign email
	 *
	 * @param mixed $email_id Campaign email id.
	 * @return int|float
	 * @since 1.0.0
	 */
	public static function count_total_orders_to_campaign_email( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(mint_email_id) as total_order FROM {$broadcast_email_meta_table} WHERE meta_key = %s AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_id = %d AND email_type = %s)", array( 'order_id', $email_id, 'campaign' ) ) ); //phpcs:ignore
	}


	/**
	 * Return total revenue generated through a campaign email
	 *
	 * @param mixed $email_id Campaign email id.
	 * @return int|float
	 * @since 1.0.0
	 */
	public static function count_total_revenue_to_campaign_email( $email_id ) {
		global $wpdb;
		$broadcast_email_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_email_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;

		return $wpdb->get_var( $wpdb->prepare( "SELECT SUM(meta_value) FROM {$broadcast_email_meta_table} WHERE meta_key = %s AND mint_email_id IN (SELECT id FROM {$broadcast_email_table} WHERE email_type = %s AND email_id = %d)", array( 'order_total', 'campaign', $email_id ) ) ); //phpcs:ignore
	}

	/**
	 * Remove scheduled emails in mint_broadcast_emails for a specific campaign/automation id
	 *
	 * @param string     $column_name [automation_id/campaign_id].
	 * @param string|int $value Automation/Campaign ID.
	 *
	 * @return bool|int|\mysqli_result|resource|null
	 */
	public static function delete_scheduled_emails( $column_name, $value ) {
		global $wpdb;
		$broadcast_table = $wpdb->prefix . EmailSchema::$table_name;
		self::delete_scheduled_emails_meta( $column_name, $value );
		$wpdb->delete( $broadcast_table, array( $column_name => $value ) ); //phpcs:ignore
		return true;
	}

	/**
	 * Remove scheduled email meta in mint_broadcast_email_meta for a specific campaign/automation id
	 *
	 * @param string     $column_name [automation_id/campaign_id].
	 * @param string|int $value Automation/Campaign ID.
	 *
	 * @return bool|int|\mysqli_result|resource|null
	 */
	public static function delete_scheduled_emails_meta( $column_name, $value ) {
		global $wpdb;
		$broadcast_table      = $wpdb->prefix . EmailSchema::$table_name;
		$broadcast_meta_table = $wpdb->prefix . EmailMetaSchema::$table_name;
		$sql           = $wpdb->prepare( 'SELECT `id` FROM %1s WHERE %1s = %d', $broadcast_table, $column_name, $value ); //phpcs:ignore
		$broadcast_ids = $wpdb->get_col( $sql ); //phpcs:ignore
		if ( empty( $broadcast_ids ) ) {
			return true;
		}
		$broadcast_ids = implode( ',', array_map( 'absint', $broadcast_ids ) );
		$id_sql        = $wpdb->prepare( 'DELETE FROM %1s WHERE `mint_email_id` IN(%1s)', $broadcast_meta_table, $broadcast_ids ); //phpcs:ignore
		return $wpdb->query( $id_sql ); //phpcs:ignore
	}
	// phpcs:enable WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	// phpcs:enable WordPress.DB.SlowDBQuery.slow_db_query_meta_key
}
