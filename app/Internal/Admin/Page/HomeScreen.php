<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/Internal/Admin
 */

namespace Mint\MRM\Internal\Admin\Page;

use Mint\Mrm\Internal\Traits\Singleton;
use MRM\Common\MrmCommon;

/**
 * [Register plugin menus]
 *
 * @desc Register plugin menus
 * @package /app/Internal/Admin
 * @since 1.0.0
 */
class HomeScreen {

	use Singleton;

	const MENU_SLUG = 'mrm-admin';


	/**
	 * [Initialize class functionalities]
	 *
	 * @desc Initialize class functionalities
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_page' ) );
		add_action( 'admin_head', function() {
			remove_submenu_page( self::MENU_SLUG, 'mint-mail-automation-editor' );
		} );
        add_action('activated_plugin', array($this, 'mint_admin_redirects'));

        add_filter( 'plugin_action_links_' . MAILMINT_BASE_NAME, [ $this, 'plugin_action_links' ] );
        add_action( 'admin_head', array( $this,'hide_update_noticee_to_mailmint' ), 1 );
        add_action( 'admin_notices', array( $this,'wpfunnels_promotional_banner' ), 1 );
		add_action("wp_ajax_mint_delete_promotional_banner", array( $this, 'mint_delete_promotional_banner' ));
    }



	/**
	 * [Register menus]
	 *
	 * @desc Register menus
	 * @since 1.0.0
	 */
	public function register_page() {
		add_menu_page(
			__( 'Mail Mint', 'mrm' ),
			__( 'Mail Mint', 'mrm' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'load_wrapper' ),
			$this->get_menu_icon(),
			2
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Dashboard', 'mrm' ),
			__( 'Dashboard', 'mrm' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'load_wrapper' )
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Contacts', 'mrm' ),
			__( 'Contacts', 'mrm' ),
			'manage_options',
			'mrm-admin#/contacts/',
			array( $this, 'load_wrapper' )
		);
		add_submenu_page(
			self::MENU_SLUG,
			__( 'Campaigns', 'mrm' ),
			__( 'Campaigns', 'mrm' ),
			'manage_options',
			'mrm-admin#/campaigns/',
			array(
				$this,
				'load_wrapper',
			)
		);
		add_submenu_page(
			self::MENU_SLUG,
			__( 'Automations', 'mrm' ),
			__( 'Automations', 'mrm' ),
			'manage_options',
			'mrm-admin#/automations/',
			array($this, 'load_wrapper_automation_editor'),
		);
		add_submenu_page(
			self::MENU_SLUG,
			__( 'Automation', 'mrm' ),
			__( 'Automation', 'mrm' ),
			'manage_options',
			'mint-mail-automation-editor',
			array($this, 'load_wrapper_automation_editor'),
		);

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Forms', 'mrm' ),
			__( 'Forms', 'mrm' ),
			'manage_options',
			'mrm-admin#/forms/',
			array(
				$this,
				'load_wrapper',
			)
		);

		if( MrmCommon::is_wc_active() ){
			add_submenu_page(
				self::MENU_SLUG,
				__( 'Abandoned Cart', 'mrm' ),
				__( 'Abandoned Cart', 'mrm' ),
				'manage_options',
				'mrm-admin#/abandoned-cart/',
				array(
					$this,
					'load_wrapper',
				)
			);
		}

		add_submenu_page(
			self::MENU_SLUG,
			__( 'Settings', 'mrm' ),
			__( 'Settings', 'mrm' ),
			'manage_options',
			'mrm-admin#/settings/business-info/',
			array(
				$this,
				'load_wrapper',
			)
		);
	}

	public function mint_delete_promotional_banner( $payload ){
		check_ajax_referer( 'promotional_banner_nonce', 'nonce' );
		update_option( '_is_mint_promotion', 'no' );
		return [
            'success' => true,
        ];
    }

	/**
     * Redirects the user to the Mail Mint setup wizard or the Mail Mint admin page based on the presence of a transient.
     *
	 * @param string $plugin The path of the plugin being activated or deactivated.
	 * @return void
	 *
     * @since 1.0.0
	 */
	public function mint_admin_redirects( $plugin) {
		if ( sanitize_text_field( $plugin ) === plugin_basename( 'mail-mint/mail-mint.php' ) ) {
			$url = admin_url('/admin.php?page=mrm-admin#/setup-wizard/welcome');
			$url = esc_url($url, FILTER_SANITIZE_URL);
			if ( 'yes' === get_transient('mailmint_show_setup_wizard') ) {
				delete_transient('mailmint_show_setup_wizard');
				wp_redirect($url);
    			exit;
			}else{
				wp_redirect(admin_url('/admin.php?page=mrm-admin'));
    			exit;
			}
		}
	}


	public function load_wrapper_automation_editor() {
        ?>
        <div class="mrm-app-wrapper" style="display: block; ">
            <div id="mrm-app-editor" class="mintmrm"></div>
        </div>
        <?php
    }


	/**
	 * [Loads plugin default wrapper]
	 *
	 * @desc Loads plugin default wrapper
	 * @return void
	 * @since 1.0.0
	 */
	public function load_wrapper() {
		?>
		<div class="crm-app-wrapper" style="display: block; ">
			<?php
				echo $this->wpfunnels_promotional_banner();
			?>
			<div id="mint-mail-app"></div>
			<div id="crm-portal"></div>
		</div>
		<?php
	}

	/**
	 * Gets the SVG icon for menu
	 *
	 * @desc Gets the SVG icon for menu
	 * @return string
	 * @since 1.0.0
	 */
	private function get_menu_icon() {
		return 'data:image/svg+xml;base64,' . base64_encode(        //phpcs:ignore
			'<?xml version="1.0" encoding="utf-8"?>
			<!-- Generator: Adobe Illustrator 27.1.1, SVG Export Plug-In . SVG Version: 6.00 Build 0)  -->
			<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
				viewBox="0 0 22 18" style="enable-background:new 0 0 22 18;" xml:space="preserve">
			<style type="text/css">
				.st0{fill:#AFA9FF;}
				.st1{fill:#FF810D;}
				.st2{fill:#FFFFFF;}
			</style>
			<path class="st0" d="M19.2,6.7l-0.7,9.7l1-1.4l1.1-11.3l-10.2,6.8L8.1,8.1L1.5,2.5l8.4,9.8c0.3,0.3,0.7,0.4,1.1,0.1L19.2,6.7z"/>
			<path class="st1" d="M16.7,3.1c-4.3,0.9-8,1-9.3,0.9l1.1,1.2c5-0.3,7.4-1,8-1.4C16.9,3.5,16.8,3.2,16.7,3.1z"/>
			<path class="st2" d="M15.1,5.3c-2.7,0.8-5,1-5.8,1L10.1,7c3.1-0.4,4.6-1,4.9-1.3C15.3,5.5,15.2,5.3,15.1,5.3z"/>
			<path class="st2" d="M21.1,2.8c-0.1,0-0.3,0.1-0.4,0.1L20.6,3l-10,6.8L6,4.8L5.2,3.9L4.3,3c1.9,0.2,9.7-0.1,14-1.1
				c2-0.5,1.6-1.4,1.4-1.3C10.4,1.9,2.3,1.1,2.3,1.1C1.9,1,1.6,1.2,1.4,1.5s-0.1,0.7,0.1,1L2,3l2.3,2.3l5.7,6c0.3,0.3,0.7,0.3,1.1,0.1
				L20,5.3c-0.5,4.5-1.1,9-1.4,10.1c-2,0.4-13.7,0.5-15.3,0.1c-0.5-0.8-1.1-4.7-1.5-8.8C1.7,6.1,1.1,5.7,0.5,6c0,0-0.4,0.2-0.4,0.8
				c1,9.5,2,10,2.3,10.2c0.6,0.3,4.6,0.5,8.7,0.5s8.1-0.2,8.7-0.7c0.2-0.2,0.9-0.8,2.1-12.6V4.1C22,3.2,21.7,2.8,21.1,2.8z"/>
			</svg>'
		);
	}


    /**
     * Plugin action links
     *
     * Adds action link to plugin list window
     *
     *
     * @param $links
     * @return mixed
     *
     * @since 1.0.0
     */
    public function plugin_action_links($links) {

        // settings link
        $settings_link = sprintf(
            '<a href="%1$s">%2$s</a>',
            admin_url('admin.php?page=mrm-admin#/settings/business-info'),
            esc_html__('Settings', 'mrm')
        );
        array_unshift($links, $settings_link);

        if (!defined('MAILMINT_PRO')) {
            $doc_link = sprintf(
                '<a href="%1$s" target="_blank" style="color: #7742e6;font-weight: bold;">%2$s</a>',
                'https://getwpfunnels.com/email-marketing-automation-mail-mint/?utm_source=mm-plugins-page-CTA&utm_medium=wp-plugins-page+&utm_campaign=mm-plugins-page-pro-CTA&utm_id=mm-plugins-page-pro-CTA#price',
                esc_html__('Upgrade to Pro', 'mrm')
            );
            $links[] = $doc_link;
        }

        return $links;
    }


    /**
     * Hide Admin notice for Mailmint.
     *
     * @return void
     */
    public function hide_update_noticee_to_mailmint()
    {
        global $current_screen;
        if( 'toplevel_page_mrm-admin' === $current_screen->base){
            remove_all_actions( 'admin_notices' );
        }
        if( 'mail-mint_page_mint-mail-automation-editor' === $current_screen->base){
            remove_all_actions( 'admin_notices' );
        }
    }


	/**
     * Mail Mint promotional banner
     *
     * @return void
     * @since 1.5.11
     */
    public function wpfunnels_promotional_banner() {
        $satrt_date   = new \DateTime("2023-10-04 19:00:00", new \DateTimeZone(wp_timezone_string()));
        $today        = new \DateTime();
        $end_date     = new \DateTime("2023-10-11 18:00:00", new \DateTimeZone(wp_timezone_string()));

		if( (!defined( 'MAIL_MINT_PRO_VERSION' ) && ($today >= $satrt_date && $today <= $end_date) && 'no' !== get_option( '_is_wpfnl_promotion' ) && ! MrmCommon::is_wpfnl_active()) && 'no' !== get_option( '_is_mint_promotion' ) ) {
			$screen = get_current_screen();

			$promotional_notice_pages = [
				'dashboard',
				'plugins',
				'toplevel_page_mrm-admin',
				'toplevel_page_mrm-admin',
			];

			if( in_array($screen->id, $promotional_notice_pages) ) {

				?>
				<style id="mailmint-promotional-banner-style">
					@font-face {
						font-family: "Circular Std Bold";
						src: url(<?php echo MRM_DIR_URL.'admin/assets/fonts/circularstd-bold.woff2'; ?>) format("woff2"),
						url(<?php echo MRM_DIR_URL.'admin/assets/fonts/circularstd-bold.woff'; ?>) format("woff");
						font-weight: normal;
						font-style: normal;
						font-display: swap;
					}

					@font-face {
						font-family: "Circular Std Book";
						src: url(<?php echo MRM_DIR_URL.'admin/assets/fonts/CircularStd-Book.woff2'; ?>) format("woff2"),
						url(<?php echo MRM_DIR_URL.'admin/assets/fonts/CircularStd-Book.woff'; ?>) format("woff");
						font-weight: normal;
						font-style: normal;
						font-display: swap;
					}

					@font-face {
						font-family: 'Creepster';
						src: url(<?php echo MRM_DIR_URL.'admin/assets/fonts/Creepster-Regular.woff2'; ?>) format('woff2'),
							url(<?php echo MRM_DIR_URL.'admin/assets/fonts/Creepster-Regular.woff'; ?>) format('woff');
						font-weight: normal;
						font-style: normal;
						font-display: swap;
					}

					@font-face {
						font-family: 'Inter', sans-serif;
						src: url(<?php echo MRM_DIR_URL.'admin/assets/fonts/Inter-Medium.woff2'; ?>) format('woff2'),
							url(<?php echo MRM_DIR_URL.'admin/assets/fonts/Inter-Medium.woff'; ?>) format('woff');
						font-weight: normal;
						font-style: normal;
						font-display: swap;
					}

					.mailmint-promotional-banner,
					.mailmint-promotional-banner * {
						box-sizing: border-box;
					}

					.mailmint-promotional-banner {
						background-color: #060619;
						width: 100%;
						background-image: url(<?php echo MRM_DIR_URL.'admin/assets/images/halloween-banner-bg.webp'; ?>);
						background-position: center;
						background-repeat: no-repeat;
						background-size: 100% 100%;
						position: relative;
						border: none;
						padding: 0;
						box-shadow: none;
						display: block;
					}

					.toplevel_page_mrm-admin .mailmint-promotional-banner {
						width: calc(100% - 30px);
						margin: 15px 15px 0;
					}

					.mailmint-promotional-banner .banner-overflow {
						overflow: hidden;
						position: relative;
						height: 110px;
						width: 100%;
					}

					.mailmint-promotional-banner figure {
						margin: 0;
					}

					.mailmint-promotional-banner .banner-left-image {
						position: absolute;
						left: 0;
						top: 0;
					}

					.mailmint-promotional-banner .banner-right-image {
						position: absolute;
						right: 0;
						top: 0;
					}

					.mailmint-promotional-banner-wrapper {
						display: flex;
						flex-flow: row wrap;
						align-items: center;
						justify-content: space-between;
						gap: 100px;
						max-width: 1180px;
						margin: 0 auto;
						padding: 0 20px;
						z-index: 1;
						position: relative;
					}

					.mailmint-promotional-banner-wrapper .promotional-content h4 {
						font-family: 'Inter', sans-serif;
						font-size: 36px;
						font-weight: 500;
						line-height: 1.2;
						color: #fff;
						margin: 0;
						text-align: left;
					}

					.mailmint-promotional-banner-wrapper .promotional-content {
						max-width: 420px;
					}

					.mailmint-promotional-banner-wrapper .promotional-content h4 {
						font-family: 'Inter', sans-serif;
						font-size: 36px;
						font-weight: 500;
						line-height: 1.2;
						color: #fff;
						margin: 0;
					}

					.mailmint-promotional-banner-wrapper .promotional-content h4 span {
						display: inline-block;
						font-size: 42px;
						font-family: 'Creepster', cursive;
						letter-spacing: 1.68px;
						color: #02C4FB;
						line-height: 1.07;
					}

					.mailmint-promotional-banner-wrapper .get-plugin-btn a {
						color: #FFF;
						font-size: 22px;
						font-style: normal;
						font-weight: 500;
						text-decoration: none;
						font-family: "Circular Std Book";
						border-radius: 30px;
						background: #6E42D3;
						padding: 21px 32px 17px;
						line-height: 1;
						box-shadow: 0 5px 0px 0 #5B36AE;
					}

					.mailmint-promotional-banner-wrapper .get-plugin-btn span {
						font-size: 28px;
						font-weight: 900;
						font-family: "Circular Std Bold";
					}

					.mailmint-promotional-banner .close-promotional-banner {
						position: absolute;
						top: -10px;
						right: -9px;
						background: #fff;
						border: none;
						padding: 8px 9px;
						border-radius: 50%;
						cursor: pointer;
					}

					.mailmint-promotional-banner .close-promotional-banner svg {
						display: block;
						width: 10px;
					}


					@media only screen and (max-width: 1699px) {

						.mailmint-promotional-banner-wrapper {
							max-width: 970px;
							gap: 50px;
						}

						.mailmint-promotional-banner .banner-left-image {
							left: -50px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content {
							max-width: 372px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content h4 {
							font-size: 32px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content h4 span {
							font-size: 38px;
						}

						.mailmint-promotional-banner .promotional-discount img {
							max-width: 200px;
						}

						.mailmint-promotional-banner .banner-right-image {
							right: -10px;
						}
					}

					@media only screen and (max-width: 1399px) {
						.mailmint-promotional-banner-wrapper {
							max-width: 830px;
							gap: 30px;
						}

						.mailmint-promotional-banner .banner-overflow {
							height: auto;
						}

						.mailmint-promotional-banner .banner-left-image img {
							max-height: 97px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content {
							max-width: 322px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content h4 {
							font-size: 28px;
						}

						.mailmint-promotional-banner-wrapper .promotional-content h4 span {
							font-size: 32px;
						}

						.mailmint-promotional-banner .promotional-discount img {
							max-width: 180px;
						}

						.mailmint-promotional-banner-wrapper .get-plugin-btn a {
							font-size: 18px;
							padding: 17px 22px 13px;
							box-shadow: 0 3px 0px 0 #5B36AE;
						}

						.mailmint-promotional-banner-wrapper .get-plugin-btn span {
							font-size: 22px;
						}

						.mailmint-promotional-banner .banner-right-image img {
							max-height: 97px;
						}
					}

					@media only screen and (max-width: 1199px) {

						.mailmint-promotional-banner .promotional-discount img {
							max-width: 160px;
						}
						.mailmint-promotional-banner .banner-left-image img {
							filter: brightness(0.4);
						}

						.mailmint-promotional-banner .banner-right-image img {
							filter: brightness(0.4);
						}

						.mailmint-promotional-banner .close-promotional-banner {
							position: absolute;
							top: -13px;
							right: -13px;
							padding: 8px 9px;
						}

						.mailmint-promotional-banner .close-promotional-banner svg {
							width: 10px;
						}
					}

				</style>

				<div class="mailmint-promotional-banner notice">
					<div class="banner-overflow">
						<figure class="banner-left-image">
							<img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/halloween-left-img.webp' ); ?>" alt="halloween-left-img" />
						</figure>

						<div class="mailmint-promotional-banner-wrapper">
							<div class="promotional-content">
								<h4>Get a Head Start on<span>Halloween</span> Sales Today!</h4>
							</div>

							<div class="promotional-discount">
								<figure>
									<img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/halloween-20-off.svg' ); ?>" alt="halloween-20%off" />
								</figure>
							</div>

							<div class="get-plugin-btn">
								<a href="<?php echo esc_url('https://getwpfunnels.com/pricing/?utm_source=plugin-cta&utm_medium=mm-plugin&utm_campaign=mm-plugin-pricing-page-pre-halloween'); ?>" target="_blank">
									Get <span>20%</span> OFF
								</a>
							</div>
						</div>

						<figure class="banner-right-image">
							<img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/halloween-right-img.webp' ); ?>" alt="halloween-right-img" />
						</figure>
					</div>

					<button class="close-promotional-banner" type="button" aria-label="close banner">
						<svg width="12" height="13" fill="none" viewBox="0 0 12 13" xmlns="http://www.w3.org/2000/svg"><path stroke="#7A8B9A" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 1.97L1 11.96m0-9.99l10 9.99"/></svg>
					</button>

				</div>
				<!-- /.mailmint-promotional-banner -->

				<?php
			}
		}
    }
}
