<?php
/**
 * Mail Mint Helper
 *
 * Helper class for the site's plugins.
 *
 * @author   Mail Mint Team
 * @category Action
 * @package  MRM
 * @since    1.0.0
 */

namespace MailMint\App;

use MailMintPro\Mint\Internal\AbandonedCart\Helper\Common;
use MailMintPro\Mint\Internal\AbandonedCart\Helper\Model;
use Mint\MRM\DataBase\Models\CampaignModel;
use Mint\MRM\DataBase\Models\ContactModel;
use Mint\MRM\Utilites\Helper\Contact;
use Mint\MRM\Utilites\Helper\Email;
use MRM\Common\MrmCommon;

/**
 * Class Helper
 */
class Helper {

	/**
	 * Replace email's url with hash value
	 *
	 * @param string $string String to match.
	 * @param string $email_hash Email address hash to generate URL.
	 *
	 * @since 1.0.0
	 * @return array
	 */
	public static function replace_url( $string, $email_hash ) {
		preg_match_all( '/<a[^>]+(href\=["|\'](http.*?)["|\'])/m', $string, $urls );
		$replaces = $urls[1];
		$urls     = $urls[2];
		foreach ( $urls as $index => $url ) {
			$hash = '';
			// Extract hash from URL.
			$url_parts = wp_parse_url( $url );
			if ( isset( $url_parts['fragment'] ) ) {
				$hash = '#' . $url_parts['fragment'];
			}
			// Remove hash from URL fragment.
			unset( $url_parts['fragment'] );

			$scheme = isset( $url_parts['scheme'] ) ? $url_parts['scheme'] : '';
			$host   = isset( $url_parts['host'] ) ? $url_parts['host'] : '';
			$path   = isset( $url_parts['path'] ) ? $url_parts['path'] : '';

			// Reconstruct the URL.
			$reconstructed_url = $scheme . '://' . $host . $path;
			if ( !empty( $url_parts['query'] ) ) {
				$reconstructed_url .= '?' . $url_parts['query'];
			}
			$generated_url = add_query_arg(
				array(
					'action' => 'mint_action',
					'target' => $reconstructed_url,
					'hash'   => $email_hash,
				),
				site_url()
			);

			// Append the extracted hash to the 'hash' query parameter.
			if ( !empty( $hash ) ) {
				$generated_url .= $hash;
			}

			$campaign_url = 'href="' . $generated_url . '"';
			$string       = str_replace( $replaces[ $index ], $campaign_url, $string );
		}

		return $string;
	}


	/**
	 * Generate hash value
	 *
	 * @return string
	 */
	public static function generate_hash() {
		return wp_generate_uuid4();
	}


	/**
	 * Get user agent
	 */
	public static function get_user_agent() {
		// Senitize GLOBAL Variable request.
		$sanitize_server = MrmCommon::get_sanitized_get_post();
		$sanitize_server = !empty( $sanitize_server[ 'server' ] ) ? $sanitize_server[ 'server' ] : array();

		$ua      = isset( $sanitize_server['HTTP_USER_AGENT'] ) ? strtolower( $sanitize_server['HTTP_USER_AGENT'] ) : '';
		$is_mob  = is_numeric( strpos( $ua, 'mobile' ) );
		$is_tab  = is_numeric( strpos( $ua, 'tablet' ) );
		$is_desk = !$is_mob && !$is_tab;

		if ( $is_mob ) {
			return 'mobile';
		} elseif ( $is_tab ) {
			return 'tab';
		} elseif ( $is_desk ) {
			return 'desktop';
		} else {
			return 'unidentified';
		}
	}


	/**
	 * Get user ip
	 *
	 * @return mixed|string
	 */
	public static function get_user_ip() {
		// Senitize GLOBAL Variable request.
		$sanitize_server = MrmCommon::get_sanitized_get_post();
		$sanitize_server = !empty( $sanitize_server[ 'server' ] ) ? $sanitize_server[ 'server' ] : array();
		$ip              = '';

		if ( !empty( $sanitize_server['HTTP_CLIENT_IP'] ) ) {
			$ip = $sanitize_server['HTTP_CLIENT_IP'];
		} elseif ( !empty( $sanitize_server['HTTP_X_FORWARDED_FOR'] ) ) {
			$ip = $sanitize_server['HTTP_X_FORWARDED_FOR'];
		} elseif ( !empty( $sanitize_server['REMOTE_ADDR'] ) ) {
			$ip = $sanitize_server['REMOTE_ADDR'];
		}
		return $ip;
	}

	/**
	 * Replace Placeholder
	 *
	 * @param array  $business_settings Business setting for set email footer.
	 * @param string $data email data.
	 * @param string $email_data email data.
	 * @param string $hash Automation and contact email hash.
	 * @return array|string|string[]
	 */
	public static function replace_placeholder( $business_settings, $data, $email_data, $hash ) {
		$exist_email     = ContactModel::is_contact_exist( $email_data );
		$preference_url  = '#';
		$unsubscribe_url = '#';
		$email           = '';
		$first_name      = '';
		$last_name       = '';
		$city            = '';
		$state           = '';
		$country         = '';
		$company         = '';
		$designation     = '';
		$address_1       = '';
		$address_2       = '';
		$meta_fields     = array();
		if ( $exist_email ) {
			$contact_data    = ContactModel::get_contact_by_email( $email_data );
			$contact_id      = $contact_data['id'];
			$contact         = ContactModel::get( $contact_id );
			$email           = isset( $contact['email'] ) ? $contact['email'] : '';
			$first_name      = isset( $contact['first_name'] ) ? $contact['first_name'] : '';
			$last_name       = isset( $contact['last_name'] ) ? $contact['last_name'] : '';
			$city            = isset( $contact['meta_fields']['city'] ) ? $contact['meta_fields']['city'] : '';
			$state           = isset( $contact['meta_fields']['state'] ) ? $contact['meta_fields']['state'] : '';
			$country         = isset( $contact['meta_fields']['country'] ) ? $contact['meta_fields']['country'] : '';
			$company         = isset( $contact['meta_fields']['company'] ) ? $contact['meta_fields']['company'] : '';
			$designation     = isset( $contact['meta_fields']['designation'] ) ? $contact['meta_fields']['designation'] : '';
			$address_1       = isset( $contact['meta_fields']['address_line_1'] ) ? $contact['meta_fields']['address_line_1'] : '';
			$address_2       = isset( $contact['meta_fields']['address_line_2'] ) ? $contact['meta_fields']['address_line_2'] : '';
			$contact_hash    = isset( $contact['hash'] ) ? $contact['hash'] : '#';
			$unsubscribe_url = self::get_unsubscribed_url( $hash );
			$preference_url  = self::get_preferance_url( $contact_hash );
			$meta_fields     = !empty( $contact['meta_fields'] ) ? $contact['meta_fields'] : array();
		}
		$data = self::helper_for_replace_business_setting_data( $data, $business_settings, $unsubscribe_url, $preference_url );
		$data = self::replace_placeholder_email_subject_preview( $data, $first_name, $last_name, $email, $city, $state, $country, $company, $designation, $meta_fields );
		$data = self::replace_placeholder_email_body( $data, $first_name, $last_name, $email, $address_1, $address_2, $company, $designation, $meta_fields );
		return $data;
	}


	/**
	 * Replace business settings placeholder
	 *
	 * @param array $business_settings Business setting for set email footer.
	 * @param array $data email data.
	 * @return array|string|string[]
	 */
	public static function replace_business_settings_placeholder( $business_settings, $data ) {
		$preference_url  = '#';
		$unsubscribe_url = '#';
		$business_name   = !empty( $business_settings[ 'business_name' ] ) ? $business_settings[ 'business_name' ] : '';
		$phone           = !empty( $business_settings[ 'phone' ] ) ? $business_settings[ 'phone' ] : '';
		$image           = self::replace_image_tag_with_placeholder( $business_settings );
		$address         = MrmCommon::business_address_formate_for_email( $business_settings );
		$data            = str_replace( '{{link.unsubscribe}}', $unsubscribe_url, $data );
		$data            = str_replace( '{{link.preference}}', $preference_url, $data );
		$data            = str_replace( '{{business.name}}', $business_name, $data );
		$data            = str_replace( '{{business.address}}', $address, $data );
		$data            = str_replace( '{{business.logo_url}}', $image, $data );
		$data            = str_replace( '{{business.phone}}', $phone, $data );
		$data            = str_replace( '{{site.url}}', site_url(), $data );
		$data            = str_replace( '{{site.title}}', get_bloginfo(), $data );
		return $data;
	}

	/**
	 * Replace image placeholder
	 *
	 * @param array $data get data.
	 * @return mixed
	 */
	public static function replace_image_tag_with_placeholder( $data ) {
		$image = '';
		if ( isset( $data[ 'logo_url' ] ) && !empty( $data[ 'logo_url' ] ) ) {
			$image = '<img style="width:120px; height:120px; margin:auto" src="' . $data[ 'logo_url' ] . '">';
		}
		return $image;
	}

	/**
	 * Replace Email Subject and Preview.
	 *
	 * @param string $data Get all Email Data.
	 * @param string $first_name Recipient First Name.
	 * @param string $last_name  Recipient Fast Name.
	 * @param string $email Recipient email Name.
	 * @param string $city Recipient City Name.
	 * @param string $state Recipient State Name.
	 * @param string $country Recipient Country Name.
	 * @param string $company Recipient company Name.
	 * @param string $designation Recipient Description Name.
	 * @param array  $custom_fields Contact custom fields.
	 * @return array|string|string[]
	 */
	public static function replace_placeholder_email_subject_preview( $data, $first_name, $last_name, $email, $city, $state, $country, $company, $designation, $custom_fields ) {
		$data = self::replace_pipe_data( 'first_name', $data, $first_name );
		$data = str_replace( '{{first_name}}', $first_name, $data );

		$data = self::replace_pipe_data( 'last_name', $data, $last_name );
		$data = str_replace( '{{last_name}}', $last_name, $data );

		$data = self::replace_pipe_data( 'email', $data, $email );
		$data = str_replace( '{{email}}', $email, $data );

		$data = self::replace_pipe_data( 'city', $data, $city );
		$data = str_replace( '{{city}}', $city, $data );

		$data = self::replace_pipe_data( 'state', $data, $state );
		$data = str_replace( '{{state}}', $state, $data );

		$data = self::replace_pipe_data( 'country', $data, $country );
		$data = str_replace( '{{country}}', $country, $data );

		$data = self::replace_pipe_data( 'company', $data, $company );
		$data = str_replace( '{{company}}', $company, $data );

		$data = self::replace_pipe_data( 'designation', $data, $designation );
		$data = str_replace( '{{designation}}', $designation, $data );

		$data = self::replace_custom_fields( $data, $custom_fields );

		return $data;
	}

	/**
	 * Replace all Placeholder.
	 *
	 * @param string $placeholder Get Placeholder.
	 * @param string $data Get All email body.
	 * @param string $name Get Name value eatch Data.
	 * @return array|string|string[]
	 */
	public static function replace_pipe_data( $placeholder, $data, $name ) {
		preg_match( '/{{' . $placeholder . '\|(.*?)}}/', $data, $_matches );
		$pipe_match = isset( $_matches[1] ) ? $_matches[1] : '';
		$value      = '{{' . $placeholder . '|' . $pipe_match . '}}';
		if ( '' === $name ) {
			$data = str_replace( $value, 'fallback' === $pipe_match ? '' : $pipe_match, $data );
		} else {
			$data = str_replace( $value, $name, $data );
		}
		return $data;
	}

	/**
	 * Return placeholder pipe text
	 *
	 * @param string $placeholder Get Placeholder.
	 * @param string $data Get All email body.
	 * @param string $name Get Name value eatch Data.
	 * @return array|string|string[]
	 */
	public static function get_pipe_text( $placeholder, $data, $name ) {
		preg_match( '/{{' . $placeholder . '\|(.*?)}}/', $data, $_matches );
		$pipe_match = isset( $_matches[1] ) ? $_matches[1] : '';
		return $pipe_match;
	}

	/**
	 * Replace Email Subject and Preview.
	 *
	 * @param array  $data Get all Email Data.
	 * @param string $first_name Recipient First Name.
	 * @param string $last_name  Recipient Fast Name.
	 * @param string $email Recipient email Name.
	 * @param string $address_1 Recipient Country Name.
	 * @param string $address_2 Recipient company Name.
	 * @param string $company Recipient State Name.
	 * @param string $designation Recipient Description Name.
	 * @param array  $custom_fields Contact custom fields.
	 *
	 * @return array|string|string[]
	 */
	public static function replace_placeholder_email_body( $data, $first_name, $last_name, $email, $address_1, $address_2, $company, $designation, $custom_fields ) {
		$data = self::replace_pipe_data( 'contact.email', $data, $email );
		$data = str_replace( '{{contact.email}}', $email, $data );

		$data = self::replace_pipe_data( 'contact.firstName', $data, $first_name );
		$data = str_replace( '{{contact.firstName}}', $first_name, $data );

		$data = self::replace_pipe_data( 'contact.lastName', $data, $last_name );
		$data = str_replace( '{{contact.lastName}}', $last_name, $data );

		$data = self::replace_pipe_data( 'contact.companyName', $data, $company );
		$data = str_replace( '{{contact.companyName}}', $company, $data );

		$data = self::replace_pipe_data( 'contact.designation', $data, $designation );
		$data = str_replace( '{{contact.designation}}', $designation, $data );

		$data = self::replace_pipe_data( 'contact.address_1', $data, $address_1 );
		$data = str_replace( '{{contact.address_1}}', $address_1, $data );

		$data = self::replace_pipe_data( 'contact.address_2', $data, $address_2 );
		$data = str_replace( '{{contact.address_2}}', $address_2, $data );

		$data = self::replace_custom_fields( $data, $custom_fields );

		return $data;
	}

	/**
	 * Replaces custom fields in the given data.
	 *
	 * This function replaces custom fields in the provided data by their corresponding values.
	 *
	 * @access public
	 *
	 * @param string $data         The data to replace custom fields in.
	 * @param array  $custom_fields An array containing custom field values.
	 * @return string The data with custom fields replaced by their values.
	 * @since 1.5.1
	 */
	public static function replace_custom_fields( $data, $custom_fields ) {
		$fields = CampaignModel::get_all_customfield();
		foreach ( $fields as $key => $field ) {
			if ( isset( $custom_fields[ $field ] ) ) {
				$data = self::replace_pipe_data( 'custom.' . $field . '', $data, $custom_fields[ $field ] );
				$data = str_replace( '{{custom.' . $field . '}}', $custom_fields[ $field ], $data );
			} else {
				$data = self::replace_pipe_data( 'custom.' . $field . '', $data, '' );
				$data = str_replace( '{{custom.' . $field . '}}', '', $data );
			}
		}
		return $data;
	}

	/**
	 * Replace placeholder for Business Setting.
	 *
	 * @param string $data Get all Email Data.
	 * @param string $hash Customer email Hash.
	 * @return mixed
	 */
	public static function replace_placeholder_business_setting( $data, $hash ) {
		$default_business_settings = MrmCommon::business_settings_default_configuration();
		$business_settings         = get_option( '_mrm_business_basic_info_setting', $default_business_settings );
		$business_settings         = is_array( $business_settings ) && ! empty( $business_settings ) ? $business_settings : $default_business_settings;
		// Prepare unsubscribe and preference url for individual contact.

		$unsubscribe_url = self::get_unsubscribed_url( $hash );
		$preference_url  = self::get_preferance_url( $hash );
		$data            = self::helper_for_replace_business_setting_data( $data, $business_settings, $unsubscribe_url, $preference_url );

		return $data;
	}


	/**
	 * Helper for replace business Setting Data.
	 *
	 * @param string $data Get all Email Data.
	 * @param array  $business_settings Get all Setting Data.
	 * @param string $unsubscribe_url Get all Setting Data.
	 * @param string $preference_url Get all Setting Data.
	 * @return array|string|string[]
	 */
	public static function helper_for_replace_business_setting_data( $data, $business_settings, $unsubscribe_url, $preference_url ) {

		// Replace for classic editor.
		$classice_preferance_url = '<a href ="' . $preference_url . '">Manage your preference</a>';
		$classic_unsubscribe_url = '<a href ="' . $unsubscribe_url . '">Unsubscribe</a>';

		$image   = self::replace_image_tag_with_placeholder( $business_settings );
		$address = MrmCommon::business_address_formate_for_email( $business_settings );

		$unsubscribe_text     = self::get_pipe_text( 'link.unsubscribe_html', $data, $unsubscribe_url );
		$unsubscribe_url_html = '<a href ="' . $unsubscribe_url . '">' . $unsubscribe_text . '</a>';

		$data = self::replace_pipe_data( 'link.unsubscribe_html', $data, $unsubscribe_url_html );
		$data = str_replace( '{{link.unsubscribe_html|' . $unsubscribe_text . '}}', $unsubscribe_url_html, $data );
		$data = str_replace( '{{link.unsubscribe_html}}', $classic_unsubscribe_url, $data );

		$preference_text     = self::get_pipe_text( 'link.preference_html', $data, $preference_url );
		$preference_url_html = '<a href ="' . $preference_url . '">' . $preference_text . '</a>';

		$data = self::replace_pipe_data( 'link.preference_html', $data, $preference_url_html );
		$data = str_replace( '{{link.preference_html|' . $preference_text . '}}', $preference_url_html, $data );
		$data = str_replace( '{{link.preference_html}}', $classice_preferance_url, $data );

		$data = self::replace_pipe_data( 'link.unsubscribe', $data, $unsubscribe_url );
		$data = str_replace( '{{link.unsubscribe}}', $unsubscribe_url, $data );

		$data = self::replace_pipe_data( 'link.preference', $data, $preference_url );
		$data = str_replace( '{{link.preference}}', $preference_url, $data );
		$data = self::replace_pipe_data( 'business.name', $data, $business_settings[ 'business_name' ] );
		if ( $business_settings[ 'business_name' ] ) {
			$data = str_replace( '{{business.name}}', $business_settings[ 'business_name' ], $data );
		} else {
			$data = str_replace( '<div><br></div><div style="text-align: center;"><span style="font-size: 12px;">{{business.name}}</span></div>', $business_settings[ 'business_name' ], $data );
		}

		$data = self::replace_pipe_data( 'business.address', $data, $address );
		if ( $address ) {
			$data = str_replace( '{{business.address}}', $address, $data );
		} else {
			$data = str_replace( '<div><br></div><div style="text-align: center;"><span style="font-size: 10px; font-weight: 400;">{{business.address}}</span></div>', '', $data );
		}

		$data = self::replace_pipe_data( 'business.logo_url', $data, $image );
		if ( $image ) {
			$data = str_replace( '{{business.logo_url}}', $image, $data );
		} else {
			$data = str_replace( '<div><br></div><div style="text-align: center;">{{business.logo_url}}</div>', '', $data );
		}

		$data = self::replace_pipe_data( 'business.phone', $data, $business_settings[ 'phone' ] );
		if ( $business_settings[ 'phone' ] ) {
			$data = str_replace( '{{business.phone}}', $business_settings[ 'phone' ], $data );
		} else {
			$data = str_replace( '<div><br></div><div style="text-align: center;"><span style="font-size: 10px; font-weight: 400;">{{business.phone}}</span></div>', '', $data );
		}

		$data = self::replace_pipe_data( 'site.url', $data, site_url() );
		$data = str_replace( '{{site.url}}', site_url(), $data );

		$data = self::replace_pipe_data( 'site.title', $data, get_bloginfo() );
		$data = str_replace( '{{site.title}}', get_bloginfo(), $data );

		return $data;
	}

	/**
	 * Get Preferance Url
	 *
	 * @param string $hash get String.
	 * @return string
	 */
	public static function get_preferance_url( $hash ) {
		return add_query_arg(
			array(
				'mrm'   => '1',
				'route' => 'mrm-preference',
				'hash'  => $hash,
			),
			MrmCommon::get_default_preference_page_id_title()
		);
	}
	/**
	 * Get Unsubscribe Url
	 *
	 * @param string $hash get String.
	 * @return string
	 */
	public static function get_unsubscribed_url( $hash ) {
		return add_query_arg(
			array(
				'mrm'   => '1',
				'route' => 'unsubscribe',
				'hash'  => $hash,
			),
			site_url()
		);
	}
	/**
	 * Retrieves the email frequency setting.
	 *
	 * @return array The email frequency setting.
	 * @since 1.5.13
	 */
	public static function get_email_frequency_setting() {
		$get_frequency = get_option( '_mrm_email_settings', Email::default_email_settings() );
		return is_array( $get_frequency ) && !empty( $get_frequency['email_frequency'] ) ? $get_frequency['email_frequency'] : array();
	}
}
