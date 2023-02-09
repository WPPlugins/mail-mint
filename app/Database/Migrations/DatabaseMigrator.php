<?php
/**
 * DatabaseMigrator class.
 *
 * @package Mint\MRM\DataBase\Migration
 * @namespace Mint\MRM\DataBase\Migration
 * @author [MRM Team]
 * @email [support@rextheme.com]
 */

namespace Mint\MRM\DataBase\Migration;

use Mint\MRM\DataBase\Tables\CampaignSchema;
use Mint\MRM\DataBase\Tables\EmailSchema;
use Mint\Mrm\Internal\Traits\Singleton;
use Mint\MRM\DataBase\Tables\AutomationLogSchema;

/**
 * DatabaseMigrator class
 *
 * Manages database migrations.
 *
 * @package Mint\MRM\DataBase\Migration
 * @namespace Mint\MRM\DataBase\Migration
 *
 * @version 1.0.0
 */
class DatabaseMigrator {

	use Singleton;

	/**
	 * Existing database version
	 *
	 * @var string
	 *
	 * @since 1.0.0
	 */
	private $current_db_version;

	/**
	 * New database version
	 *
	 * @var array
	 *
	 * @since 1.0.0
	 */
	private $update_db_versions;

	/**
	 * Initialize class functionalities
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	public function init() {
		$this->update_db_versions = array(
			/* //phpcs:ignore
			'1.0.1-beta.1' => array(              //phpcs:ignore
				'upgrade_broadcast_emails_table', //phpcs:ignore
			),*/ //phpcs:ignore
			'1.0.2-beta.1' => array(
				'change_campaigns_table_enum_type',
			),
			'1.0.3-beta.1' => array(
				'add_reply_email_name_in_campaigns',
			),
		);

		$this->current_db_version = get_option( 'mail_mint_db_version', null );

		/* //phpcs:ignore
		if ( !is_null( $this->current_db_version ) ) { //phpcs:ignore
			$this->upgrade_database_tables(); //phpcs:ignore
		}*/ //phpcs:ignore
	}

	/**
	 * Render db upgrade notice
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	public function render_update_notice() {
		?>
		<div id="message" class="updated mailmint-db-update-message">
			<p>
				<strong><?php esc_html_e( 'Mail Mint database update required', 'mrm' ); ?></strong>
			</p>
			<p>
				<?php
				esc_html_e( 'Mail Mint has been updated! To keep things running smoothly, we have to update your database to the newest version.', 'mrm' );

				/* translators: 1: Link to docs 2: Close link. */
				printf( ' ' . esc_html__( 'The database update process runs in the background and may take a little while, so please be patient.', 'mrm' ) );
				?>
			</p>
			<p class="submit">
				<a class="mailmint-update-now button-primary">
					<?php esc_html_e( 'Update Mail Mint Database', 'mrm' ); ?>
				</a>
			</p>
		</div>
		<?php
	}

	/**
	 * Upgrade all required database
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	public function upgrade_database_tables() {
		$update_versions = $this->get_db_update_versions();

		foreach ( $update_versions as $version => $callbacks ) {
			if ( version_compare( $this->current_db_version, $version, '<' ) ) {
				foreach ( $callbacks as $callback ) {
					if ( method_exists( $this, $callback ) ) {
						$this->$callback();
					}
				}
			}
		}

		$this->update_db_version();
	}

	/**
	 * Upgrade broadcast_emails table
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	private function upgrade_broadcast_emails_table() {
		global $wpdb;
		$broadcast_table = $wpdb->prefix . EmailSchema::$table_name;

		$query  = "ALTER TABLE {$broadcast_table} ";
		$query .= 'ADD `sender_email` varchar(192) NULL AFTER `email_headers`, ';
		$query .= 'ADD `sender_name` varchar(192) NULL AFTER `sender_email`';

		$wpdb->query( $query ); //phpcs:ignore
	}


	/**
	 * Update database version
	 *
	 * @return void
	 */
	private function update_db_version() {
		$new_version = apply_filters( 'mail_mint_db_version', MRM_DB_UPDATE_VERSION );
		update_option( 'mail_mint_db_version', $new_version, false );
	}

	/**
	 * Get update database versions
	 *
	 * @return mixed|void
	 *
	 * @since 1.0.0
	 */
	public function get_db_update_versions() {
		return apply_filters( 'mailmint_update_db_versions', $this->update_db_versions );
	}

	/**
	 * Change campaigns table enum types to varchar
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	private function change_campaigns_table_enum_type() {
		global $wpdb;
		$campaigns_table = $wpdb->prefix . CampaignSchema::$campaign_table;

		$query  = "ALTER TABLE {$campaigns_table} ";
		$query .= 'CHANGE `status` ';
		$query .= '`status` varchar(50) ';
		$query .= "NOT NULL DEFAULT 'draft'";
		$query .= 'AFTER `title`, ';
		$query .= 'CHANGE `type` ';
		$query .= '`type` varchar(50) ';
		$query .= 'NOT NULL ';
		$query .= 'AFTER `status`';

	    $wpdb->query( $query ); //phpcs:ignore
	}

	/**
	 * Add reply email and name columns in campaigns table
	 *
	 * @return void
	 *
	 * @since 1.0.0
	 */
	private function add_reply_email_name_in_campaigns() {
		global $wpdb;
		$campaign_emails_table = $wpdb->prefix . CampaignSchema::$campaign_emails_table;

		$query  = "ALTER TABLE {$campaign_emails_table} ";
		$query .= 'ADD `reply_email` varchar(192) NULL AFTER `sender_name`, ';
		$query .= 'ADD `reply_name` varchar(192) NULL AFTER `reply_email`';

	    $wpdb->query( $query ); //phpcs:ignore
	}
}
