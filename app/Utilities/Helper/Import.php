<?php
/**
 * Helper class for Mail Mint import feature
 *
 * @package Mint\MRM\Utilites\Helper
 * @namespace Mint\MRM\Utilites\Helper
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 */

namespace Mint\MRM\Utilites\Helper;

use EDD\Database\Queries\Customer;
use EDD_Customer;
use Exception;
use Mint\MRM\Admin\API\Controllers\MessageController;
use Mint\MRM\Constants;
use Mint\MRM\DataBase\Models\ContactModel;
use Mint\MRM\DataStores\ContactData;
use MRM\Common\MrmCommon;
use stdClass;

/**
 * Import class
 */
class Import {

	/**
	 * Creates a CSV file from the uploaded file and returns the import metadata.
	 *
	 * @param array  $file       The uploaded file information.
	 * @param string $delimiter  Optional. The delimiter to use for CSV parsing. Default is ','.
	 *
	 * @return array|string      The import metadata array on success, or an error message on failure.
	 * @since 1.0.0
	 */
	public static function create_csv_from_import( $file, $delimiter = ',' ) {
		if ( ! is_array( $file ) || ! isset( $file['name'], $file['tmp_name'] ) ) {
			return array(
				'import_type' => 'csv',
				'delimiter'   => $delimiter,
			);
		}

		// CSV file import directory.
		if ( ! file_exists( MRM_IMPORT_DIR . '/' ) ) {
			wp_mkdir_p( MRM_IMPORT_DIR );
		}

		$file_name = isset( $file[ 'name' ] ) ? $file[ 'name' ] : '';
		$tmp_name  = isset( $file[ 'tmp_name' ] ) ? $file[ 'tmp_name' ] : '';

		// Move the file to the directory.
		$new_file_name = md5( wp_rand() . time() ) . '-' . $file_name;
		$new_file      = MRM_IMPORT_DIR . '/' . $new_file_name;
		$move_new_file = @move_uploaded_file( $tmp_name, $new_file ); //phpcs:ignore

		return array(
			'import_type'   => 'csv',
			'delimiter'     => $delimiter,
			'file'          => $new_file,
			'new_file_name' => $new_file_name,
		);
	}

	/**
	 * Validate the fields in a row array.
	 *
	 * This function checks if any of the fields in the row array is a valid email.
	 *
	 * @access public
	 *
	 * @param array $row_array The array of rows.
	 * @return bool True if a valid email is found, false otherwise.
	 * @since 1.5.1
	 */
	public static function field_validation( $row_array ) {
		$data = array_slice( $row_array, 1 );

		foreach ( $data as $row ) {
			foreach ( $row as $index ) {
				$index = trim( $index );
				if ( is_email( $index ) ) {
					// Found a valid email, no need to continue searching.
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * Create array by reading the CSV.
	 *
	 * @param string $file file.
	 * @param string $delimiter  The delimiter used in the CSV file.
	 *
	 * @return array
	 * @since 1.0.0
	 * @throws Exception    $e Throws an exception if the action could not be saved.
	 */
	public static function create_array_from_csv( $file, $delimiter ) {
		if ( isset( $file ) ) {
			$file = MRM_IMPORT_DIR . '/' . $file;
		}

		// if the file does not exist return error.
		if ( ! file_exists( $file ) ) {
			throw new Exception( __( 'The File is not found on this server.', 'mrm' ) );
		}

		$file = fopen( $file, 'r' ); //  phpcs:ignore

		while ( false !== ( $data = fgetcsv( $file, 0, $delimiter ) ) ) { //  phpcs:ignore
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

		// Get contact general fields.
		$contacts_attrs   = self::get_contact_general_fields();
		$contacts_attrs   = apply_filters( 'mint_contacts_attrs', $contacts_attrs );
		$contacts_attrs[] = array(
			'name' => 'Status',
			'slug' => 'status',
		);

		return array(
			'headers' => $headers,
			'fields'  => $contacts_attrs,
		);
	}

	/**
	 * Retrieves the contact general fields.
	 * Retrieves the contact general fields from the primary contact fields option and prepares them for display.
	 *
	 * @return array An array of contact general fields.
	 * @since 1.5.0
	 */
	public static function get_contact_general_fields() {
		$fields = get_option( 'mint_contact_primary_fields', Constants::$primary_contact_fields );
		$fields = array_merge( ...array_values( $fields ) );

		$contact_attrs = array_map(
			function( $field ) {
				return array(
					'name' => $field['meta']['label'],
					'slug' => $field['slug'],
				);
			},
			$fields
		);

		return $contact_attrs;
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
	 * Retrieve WordPress users based on specified roles.
	 *
	 * @param array $roles   Optional. An array of role names to filter the users by. Default empty array.
	 * @param int   $number  Optional. The maximum number of users to retrieve. Default 5.
	 * @param int   $offset  Optional. The number of users to offset the result by. Default 0.
	 * @return array An array of user objects with additional 'usermeta' property containing user meta data.
	 *
	 * @since 1.0.0
	 */
	public static function get_wp_users( $roles = array(), $number = 5, $offset = 0 ) {
		$users = get_users(
			array(
				'role__in' => $roles,
				'orderby'  => 'ID',
				'order'    => 'ASC',
				'offset'   => $offset,
				'number'   => $number,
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
	 * @param int $offset The starting point of orders to retrieve customers.
	 * @return array
	 * @since 1.0.0
	 */
	public static function get_wc_customers( $offset ) {
		$all_order_ids = wc_get_orders(
			array(
				'return'       => 'ids',
				'limit'        => 500,
				'offset'       => $offset,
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
		return $customers;
	}


	/**
	 * Query for customers.
	 *
	 * @see \EDD\Database\Queries\Customer::__construct()
	 *
	 * @since 3.0
	 *
	 * @param array $args Arguments. See `EDD\Database\Queries\Customer` for
	 *                    accepted arguments.
	 * @return \EDD_Customer[] Array of `EDD_Customer` objects.
	 */
	public static function edd_get_customers( $args = array() ) {
		if ( !class_exists( '\Easy_Digital_Downloads' ) ) {
			return false;
		}
		// Parse args.
		$r = wp_parse_args(
			$args,
			array(
				'number' => 30,
			)
		);
		if ( -1 === $r['number'] ) {
			_doing_it_wrong( __FUNCTION__, esc_html__( 'Do not use -1 to retrieve all results.', 'mrm' ), '3.0' );
			$r['number'] = 9999999;
		}

		// Instantiate a query object.
		$customer_query = new Customer();
		$customer_query = $customer_query->query( $r );
		$customer_count = 0;

		if ( $customer_query ) {
			foreach ( $customer_query as $customer_obj ) {
				// Setup a new EDD_Customer object so additional details are defined (like additional emails).
				$customer_obj = new EDD_Customer( $customer_obj->id );

				$names      = explode( ' ', $customer_obj->name );
				$first_name = ! empty( $names[0] ) ? $names[0] : '';
				$last_name  = '';
				if ( ! empty( $names[1] ) ) {
					unset( $names[0] );
					$last_name = implode( ' ', $names );
				}

				$customers[ $customer_count ]['customer_id']       = $customer_obj->id;
				$customers[ $customer_count ]['user_id']           = 0;
				$customers[ $customer_count ]['username']          = '';
				$customers[ $customer_count ]['display_name']      = '';
				$customers[ $customer_count ]['first_name']        = $first_name;
				$customers[ $customer_count ]['last_name']         = $last_name;
				$customers[ $customer_count ]['email']             = $customer_obj->email;
				$customers[ $customer_count ]['additional_emails'] = null;
				$customers[ $customer_count ]['date_created']      = $customer_obj->date_created;

				if ( ! empty( $customer_obj->emails ) && count( $customer_obj->emails ) > 1 ) {
					$additional_emails = $customer_obj->emails;

					$primary_email_key = array_search( $customer_obj->email, $customer_obj->emails, true );
					if ( false !== $primary_email_key ) {
						unset( $additional_emails[ $primary_email_key ] );
					}

					$customers[ $customer_count ]['additional_emails'] = $additional_emails;
				}

				if ( ! empty( $customer_obj->user_id ) && $customer_obj->user_id > 0 ) {
					$user_data = get_userdata( $customer_obj->user_id );

					// Customer with registered account.

					// id is going to get deprecated in the future, user user_id or customer_id instead.
					$customers[ $customer_count ]['user_id']      = $customer_obj->user_id;
					$customers[ $customer_count ]['username']     = $user_data->user_login;
					$customers[ $customer_count ]['display_name'] = $user_data->display_name;
				}

				$customers[ $customer_count ]['total_purchases'] = $customer_obj->purchase_count;
				$customers[ $customer_count ]['total_spent']     = edd_format_amount( $customer_obj->purchase_value, true, '', 'typed' );
				$customers[ $customer_count ]['total_downloads'] = edd_count_file_downloads_of_customer( $customer_obj->id );

				$customer_count++;
			}
		}
		return $customers;
	}


	/**
	 * Creating batch for contact import
	 *
	 * @param string $file Imported CSV file.
	 * @param string $delimiter  The delimiter used in the CSV file.
	 *
	 * @return array
	 * @throws Exception $e Throws an exception if the action could not be saved.
	 * @since 1.0.1
	 */
	public static function csv_batch_creator( $file, $delimiter ) {
		if ( isset( $file ) ) {
			$file = MRM_IMPORT_DIR . '/' . $file;
		}

		// if the file does not exist return error.
		if ( ! file_exists( $file ) ) {
			throw new Exception( __( 'The File is not found on this server.', 'mrm' ) );
		}

		$file = fopen( $file, 'r' ); //  phpcs:ignore

		while ( ( false !== $data = fgetcsv( $file, 0, $delimiter ) ) ) { //  phpcs:ignore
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
			'delimiter'   => $delimiter,
		);
	}

	/**
	 * Summary: Retrieves MailChimp response.
	 * Description: Retrieves the MailChimp response based on the provided API key, endpoint, and offset.
	 *
	 * @access public
	 *
	 * @param string $api_key The MailChimp API key.
	 * @param string $endpoint The MailChimp API endpoint.
	 * @param int    $offset Optional. The offset value for pagination. Default is 0.
	 *
	 * @return array Returns the MailChimp response or an error array.
	 * @since 1.0.9
	 */
	public static function get_mailchimp_response( string $api_key, string $endpoint, int $offset = 0 ) {
		$key = ( preg_match( '/[a-zA-Z0-9]{32}-[a-zA-Z0-9]{2,4}$/', $api_key ) ) ? $api_key : false;
		if ( empty( $key ) ) {
			$error = array(
				'status'  => 401,
				'message' => 'Your API key may be invalid, or you\'ve attempted to access the wrong datacenter.',
			);
			return $error;
		}

		$key_array = explode( '-', $key );

		if ( count( $key_array ) <= 1 ) {
			$error = array(
				'status'  => 401,
				'message' => 'Your API key may be invalid, or you\'ve attempted to access the wrong datacenter.',
			);
			return $error;
		}

		$key_server = $key_array[1];

		$url = sprintf( 'https://user:%s@%s.api.mailchimp.com/3.0/', $key, $key_server );

		$url .= $endpoint . '?' . http_build_query(
			array(
				'count'  => 100,
				'offset' => $offset,
			)
		);

		$args = array(
			'headers' => array(
				'Content-Type' => 'application/json',
				'X-Api-Key'    => $api_key,
			),
		);

		$response = wp_remote_get(
			esc_url_raw( $url ),
			$args
		);

		if ( ( !is_wp_error( $response ) ) && ( 200 === wp_remote_retrieve_response_code( $response ) ) ) {
			return json_decode( wp_remote_retrieve_body( $response ), true );
		}

		$error = array(
			'status' => 401,
			'detail' => 'Your API key may be invalid, or you\'ve attempted to access the wrong datacenter.',
		);
		return $error;
	}

	/**
	 * Summary: Formats MailChimp lists.
	 *
	 * Description: Formats the MailChimp lists into a specific format containing name, ID, and member count.
	 *
	 * @access public
	 *
	 * @param array $lists The MailChimp lists array.
	 * @return array Returns the formatted MailChimp lists array.
	 * @since 1.4.9
	 */
	public static function get_format_mailchimp_lists( $lists ) {
		if ( empty( $lists ) || ! is_array( $lists ) ) {
			return array();
		}

		$formatted_lists = array();

		foreach ( $lists as $list ) {
			$formatted_lists[] = array(
				'name'         => isset( $list['name'] ) ? $list['name'] : '',
				'id'           => isset( $list['id'] ) ? $list['id'] : '',
				'member_count' => isset( $list['stats']['member_count'] ) ? $list['stats']['member_count'] : 0,
			);
		}

		return $formatted_lists;
	}

	/**
	 * Validate the uploaded CSV file.
	 *
	 * This function checks whether the uploaded file is a valid CSV file.
	 *
	 * @access public
	 *
	 * @param array $file The file information array.
	 * @return bool True if the file is a valid CSV, false otherwise.
	 * @since 1.5.1
	 */
	public static function csv_file_upload_validation( $file ) {
		// Get allowed CSV mime types from MrmCommon class.
		$csv_mimes = MrmCommon::csv_mimes();

		// Get file type and temporary name from the file array.
		$file_type     = isset( $file['type'] ) ? $file['type'] : '';
		$file_tmp_name = isset( $file['tmp_name'] ) ? $file['tmp_name'] : '';

		// CSV file upload validation.
		if ( empty( $file ) ||
			! is_array( $file ) ||
			! is_uploaded_file( $file_tmp_name ) ||
			! in_array( $file_type, $csv_mimes, true )
			) {
				return false;
		}
		return true;
	}

	/**
	 * Parse raw data into headers and content using a specified delimiter.
	 *
	 * This function splits the provided raw data into headers and content using the given delimiter.
	 *
	 * @access public
	 *
	 * @param string $raw The raw data to be parsed.
	 * @param string $delimiter The delimiter used to separate values in the raw data.
	 *
	 * @return array An array containing headers as the first element and content as the second element.
	 *
	 * @since 1.5.2
	 */
	public static function parse_raw_data( $raw, $delimiter ) {
		$lines = preg_split( "/\r\n|\n|\r/", $raw );

		$parsed_data = array(
			'headers' => array(),
			'content' => array(),
		);

		if ( count( $lines ) > 1 ) {
			// Trim whitespace from the first line.
			$first_line = trim( $lines[0] );

			// Check if the delimiter exists in the first line.
			if ( empty( $first_line ) ) {
				return $parsed_data;
			} elseif ( !empty( $first_line ) && strpos( $first_line, $delimiter ) !== false ) {
				$parsed_data['headers'] = explode( $delimiter, $first_line );
			} else {
				// Handle case when delimiter doesn't match.
				$parsed_data['headers'] = false;
			}
		}

		$parsed_data['content'] = array_slice( $lines, 1 );

		return $parsed_data;
	}

	/**
	 * Validate raw data for the presence of valid email addresses.
	 *
	 * This function checks if the provided raw data contains valid email addresses.
	 *
	 * @access public
	 *
	 * @param array  $content   An array containing rows of raw data to be validated.
	 * @param string $delimiter The delimiter used to separate values in the raw data.
	 * @param array  $headers   An array containing column headers.
	 *
	 * @return bool True if valid email addresses are found, false otherwise.
	 *
	 * @since 1.5.2
	 */
	public static function validate_raw_data_format( $content, $delimiter, $headers ) {
		$flag = true;

		foreach ( $content as $row ) {
			if ( !empty( $row ) ) {
				$row = str_getcsv( $row, $delimiter, '"' );
				if ( count( $headers ) !== count( $row ) ) {
					$flag = false;
					break;
				}
			}
		}
		return $flag;
	}

	/**
	 * Retrieve WordPress Users by Roles with Limit and Offset.
	 *
	 * Retrieves an array of WordPress user objects based on specified roles, with the option to limit the number
	 * of users returned and provide an offset. User metadata is also fetched and included in the user objects.
	 *
	 * @access public
	 *
	 * @param array $roles   An array of roles to filter users by.
	 * @param int   $number  The maximum number of users to retrieve.
	 * @param int   $offset  The offset for pagination.
	 * @return array An array of WordPress user objects with associated metadata.
	 * @since 1.5.4
	 */
	public static function get_wp_users_by_roles_with_limit_offset( $roles = array(), $number = 5, $offset = 0 ) {
		if ( empty( $roles ) ) {
			return array();
		}

		$users = get_users(
			array(
				'role__in' => $roles,
				'orderby'  => 'ID',
				'order'    => 'ASC',
				'offset'   => $offset,
				'number'   => $number,
			)
		);

		if ( empty( $users ) ) {
			return array();
		}

		$formatted_users = array_map(
			function ( $user ) {
				$user->usermeta = array_map(
					function ( $user_data ) {
						return reset( $user_data );
					},
					get_user_meta( $user->ID )
				);

				return $user;
			},
			$users
		);

		return $formatted_users;
	}

		/**
		 * Prepare Contact Data for Import.
		 *
		 * This function prepares the contact data and arguments for the import process.
		 * It processes mappings and creates contact arguments including status, source, meta fields, and more.
		 *
		 * @access public
		 *
		 * @param array  $csv_contact The contact data from the CSV.
		 * @param array  $mappings    The mappings for contact data fields.
		 * @param string $import_type The type of import, either 'csv' or 'raw'.
		 * @param string $status      The status of the imported contact.
		 * @param int    $created_by  The ID of the user who created the contact.
		 * @return array Prepared contact arguments for the import process.
		 *
		 * @since 1.5.4
		 */
	public static function prepare_contact_arguments( $csv_contact, $mappings, $import_type, $status, $created_by ) {
		$contact_args = array(
			'status'      => $status,
			'source'      => 'csv' === $import_type ? strtoupper( $import_type ) : ucfirst( $import_type ),
			'meta_fields' => array(),
			'created_by'  => $created_by,
		);

		foreach ( $mappings as $map ) {
			$target = isset( $map['target'] ) ? $map['target'] : '';
			$source = isset( $map['source'] ) ? $map['source'] : '';

			if ( in_array( $target, array( 'first_name', 'last_name', 'email' ), true ) ) {
				$contact_args[ $target ] = $csv_contact[ $source ];
			} else {
				$contact_args['meta_fields'][ $target ] = $csv_contact[ $source ];
			}
		}

		return $contact_args;
	}
}
