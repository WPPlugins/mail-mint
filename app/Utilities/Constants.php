<?php
/**
 * Shared global constants for use in other classes
 *
 * @package Mint\MRM
 * @namespace Mint\MRM
 * @author [MRM Team]
 * @email [support@rextheme.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 */

namespace Mint\MRM;

use Mint\Mrm\Internal\Traits\Singleton;

/**
 * Constants class
 *
 * Shared global constants for use in other classes.
 *
 * @package Mint\MRM\DataBase\Models
 * @namespace Mint\MRM\DataBase\Models
 *
 * @version 1.0.0
 */
class Constants {

	use Singleton;

	/**
	 * Contact attrs available for mapping
	 *
	 * @var array $contacts_attrs
	 */
	public static $contacts_attrs = array(
		array(
			'name' => 'Email',
			'slug' => 'email',
		),
		array(
			'name' => 'First Name',
			'slug' => 'first_name',
		),
		array(
			'name' => 'Last Name',
			'slug' => 'last_name',
		),
		array(
			'name' => 'Date of Birth',
			'slug' => 'date_of_birth',
		),
		array(
			'name' => 'Company Name',
			'slug' => 'company',
		),
		array(
			'name' => 'Address Line 1',
			'slug' => 'address_line_1',
		),
		array(
			'name' => 'Address Line 2',
			'slug' => 'address_line_2',
		),
		array(
			'name' => 'Postal Code/ Zip',
			'slug' => 'postal',
		),
		array(
			'name' => 'City',
			'slug' => 'city',
		),
		array(
			'name' => 'State',
			'slug' => 'state',
		),
		array(
			'name' => 'Country',
			'slug' => 'country',
		),
		array(
			'name' => 'Phone',
			'slug' => 'phone_number',
		),
		array(
			'name' => 'Gender',
			'slug' => 'gender',
		),
	);


	/**
	 * Contact fields for mapping
	 *
	 * @var array $primary_contact_fields
	 */
	public static $primary_contact_fields = array(
		'first_name',
		'last_name',
		'email',
		'postal',
		'scores',
		'source',
		'status',
		'stage',
		'last_activity',
	);

	/**
	 * Fields slugs array for custom fields validation
	 *
	 * @var array $primary_fields
	 */
	public static $primary_fields = array(
		'first-name',
		'last-name',
		'email',
		'postal-code',
		'last-activity',
		'date-of-birth',
		'company',
		'address-line-1',
		'address-line-2',
		'city',
		'state',
		'country',
		'phone-number',
		'gender',
		'timezone',
		'designation',
	);

	/**
	 * Primary field types for segmentation
	 *
	 * @var array $primary_field_types
	 */
	public static $primary_field_types = array(
		array(
			'label' => 'Email',
			'type'  => 'email',
			'value' => 'email',
		),
		array(
			'label' => 'First Name',
			'type'  => 'name',
			'value' => 'first_name',
		),
		array(
			'label' => 'Last Name',
			'type'  => 'name',
			'value' => 'last_name',
		),
		array(
			'label' => 'Status',
			'type'  => 'status',
			'value' => 'status',
		),
		array(
			'label' => 'List',
			'type'  => 'list',
			'value' => 'list',
		),
		array(
			'label' => 'Tag',
			'type'  => 'tag',
			'value' => 'tag',
		),
		array(
			'label' => 'Country',
			'type'  => 'address',
			'value' => 'country',
		),
		array(
			'label' => 'State',
			'type'  => 'address',
			'value' => 'state',
		),
		array(
			'label' => 'City',
			'type'  => 'address',
			'value' => 'city',
		),
		array(
			'label' => 'Zip/Postal Code',
			'type'  => 'address',
			'value' => 'postal',
		),
	);
}
