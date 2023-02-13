<?php
/**
 * Helper class for Mail Mint import feature
 *
 * @package Mint\MRM\Utilites\Helper
 * @namespace Mint\MRM\Utilites\Helper
 * @author [MRM Team]
 * @email [support@rextheme.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 */

namespace Mint\MRM\Utilites\Helper;

use Exception;
use Mint\MRM\Constants;

/**
 * Import class
 */
class Import {

	/**
	 * Create import from CSV file
	 *
	 * @param array|object $file File array/object.
	 * @param string       $delimiter CSV delimiter.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function create_csv_from_import( $file, $delimiter = ',' ) {
		$import_meta = array(
			'import_type' => 'csv',
			'delimiter'   => $delimiter,
		);

		/**
		 * CSV file import directory
		 */
		if ( ! file_exists( MRM_IMPORT_DIR . '/' ) ) {
			wp_mkdir_p( MRM_IMPORT_DIR );
		}

		$file_name = isset( $file[ 'name' ] ) ? $file[ 'name' ] : '';
		$tmp_name  = isset( $file[ 'tmp_name' ] ) ? $file[ 'tmp_name' ] : '';

		/**
		 * Move the file to the directory
		 */
		$new_file_name = md5( wp_rand() . time() ) . '-' . $file_name;
		$new_file      = MRM_IMPORT_DIR . '/' . $new_file_name;
		$move_new_file = @move_uploaded_file( $tmp_name, $new_file ); //phpcs:ignore

		if ( false === $move_new_file ) {
			return __( 'Unable to upload CSV file', 'mrm' );
		}

		$import_meta[ 'file' ]          = $new_file;
		$import_meta[ 'new_file_name' ] = $new_file_name;

		return $import_meta;
	}

	/**
	 * Create import from CSV file
	 *
	 * @param array|object $file File array/object.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public static function field_validation( $file ) {
		$array = self::create_array_from_csv( $file );

		$data = array_slice( $array, 1 );
		$flag = 0;

		foreach ( $data as $row ) {
			foreach ( $row as $index ) {
				$index = trim( $index );
				if ( is_email( $index ) ) {
					$flag = 1;
					break;
				}
			}
			if ( $flag ) {
				break;
			}
		}
		if ( $flag ) {
			return true;
		}

		return false;
	}

	/**
	 * Create array by reading the CSV.
	 *
	 * @param string $file file.
	 *
	 * @return array
	 * @since 1.0.0
	 * @throws Exception    $e Throws an exception if the action could not be saved.
	 */
	public static function create_array_from_csv( $file ) {
		if ( isset( $file ) ) {
			$file = MRM_IMPORT_DIR . '/' . $file;
		}

		// if the file does not exist return error.
		if ( ! file_exists( $file ) ) {
			throw new Exception( __( 'The File is not found on this server.', 'mrm' ) );
		}

		$file = fopen( $file, 'r' ); //  phpcs:ignore

		while ( ( $data = fgetcsv( $file ) ) !== false ) { //  phpcs:ignore
			$array[] = $data;
		}

		fclose( $file ); //  phpcs:ignore
		return $array;
	}

	/**
	 * Prepare mapping headers from uploaded CSV and custom fields
	 *
	 * @param string $csv_file CSV file path.
	 * @param string $delimiter CSV delimiter.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function prepare_mapping_options_from_csv( $csv_file, $delimiter ) {
		$handle = fopen( $csv_file, 'r' ); //phpcs:ignore

		/**
		 * Fetching CSV header
		 */
		$headers = false !== $handle ? fgetcsv( $handle, 0, $delimiter ) : false;

		if ( ! is_array( $headers ) && empty( $headers ) ) {
			$headers = array();
		}

		if ( isset( $headers[ 0 ] ) ) {
			$headers[ 0 ] = self::remove_utf8_bom( $headers[ 0 ] );
		}

		/**
		 * Get existing contact fields
		 */
		$contact_attrs = Constants::$contacts_attrs;

		return array(
			'headers' => $headers,
			'fields'  => $contact_attrs,
		);
	}


	/**
	 * Remove UTF8_bom
	 *
	 * @param string $string String.
	 *
	 * @return string
	 */
	public static function remove_utf8_bom( $string ) {
		if ( 'efbbbf' === substr( bin2hex( $string ), 0, 6 ) ) {
			$string = substr( $string, 3 );
		}

		return $string;
	}


	/**
	 * Returns all WordPress core user roles
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_wp_roles() {
		// Get and formatting editable roles.
		$formatted_roles = array();
		global $wp_roles;
		$roles = $wp_roles->get_names();

		foreach ( $roles as $key => $value ) {
			$formatted_roles[] = array(
				'role' => $key,
				'name' => $value,
			);
		}

		return $formatted_roles;
	}


	/**
	 * Import WP users information from users and users metadata table
	 *
	 * @param array $roles WP user roles.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_wp_users( $roles = array() ) {
		$users = get_users(
			array(
				'role__in' => $roles,
				'orderby'  => 'ID',
				'order'    => 'ASC',
			)
		);

		return array_map(
			function( $user ) {
				$user->usermeta = array_map(
					function( $user_data ) {
						return reset( $user_data );
					},
					get_user_meta( $user->ID )
				);

				return $user;
			},
			$users
		);
	}


	/**
	 * Import WC customers information from orders and metadata table
	 *
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_wc_customers() {
		$all_order_ids = wc_get_orders(
			array(
				'return'       => 'ids',
				'numberposts'  => '-1',
				'type'         => 'shop_order',
				'parent'       => 0,
				'date_created' => '<' . time(),
			)
		);

		$customers = array_map(
			function( $all_order_id ) {
				$orders = wc_get_order( $all_order_id );

				$order_arr = array(
					'Email'          => $orders->get_billing_email(),
					'First_name'     => $orders->get_billing_first_name(),
					'Last_name'      => $orders->get_billing_last_name(),
					'Address_line_1' => $orders->get_billing_address_1(),
					'Address_line_2' => $orders->get_billing_address_2(),
					'City'           => $orders->get_billing_city(),
					'Company'        => $orders->get_billing_company(),
					'Country'        => $orders->get_billing_country(),
					'Postcode'       => $orders->get_billing_postcode(),
					'State'          => $orders->get_billing_state(),
					'Phone'          => $orders->get_billing_phone(),
				);

				return $order_arr;
			},
			$all_order_ids
		);
		/**
		 * Count orders
		 */
		$order_count = count( $all_order_ids );

		return $customers;
	}


	/**
	 * Creating batch for contact import
	 *
	 * @param string $file Imported CSV file.
	 * @return array
	 * @throws Exception $e Throws an exception if the action could not be saved.
	 * @since 1.0.1
	 */
	public static function csv_batch_creator( $file ) {
		if ( isset( $file ) ) {
			$file = MRM_IMPORT_DIR . '/' . $file;
		}

		// if the file does not exist return error.
		if ( ! file_exists( $file ) ) {
			throw new Exception( __( 'The File is not found on this server.', 'mrm' ) );
		}

		$file = fopen( $file, 'r' ); //  phpcs:ignore

		while ( ( $data = fgetcsv( $file ) ) !== false ) { //  phpcs:ignore
			$array[] = $data;
		}

		fclose( $file ); //  phpcs:ignore

		$arr = array_slice( $array, 1 );

		$per_batch   = 500;
		$total_batch = ceil( count( $arr ) / $per_batch );
		$offset      = 0;

		return array(
			'all_data'    => $arr,
			'total_batch' => $total_batch,
			'offset'      => $offset,
			'per_batch'   => $per_batch,
		);
	}

}
