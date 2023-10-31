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
        add_action( 'admin_notices', array( $this,'mailmint_promotional_banner' ), 1 );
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
		update_option( '_is_mint_anniversary_promotion', 'no' );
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
				echo $this->mailmint_promotional_banner();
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
    public function mailmint_promotional_banner() {
        $satrt_date   = new \DateTime("2023-10-31 19:00:00", new \DateTimeZone(wp_timezone_string()));
        $today        = new \DateTime();
        $end_date     = new \DateTime("2023-11-15 19:00:00", new \DateTimeZone(wp_timezone_string()));

		if( (!defined( 'MAIL_MINT_PRO_VERSION' ) && ($today >= $satrt_date && $today <= $end_date) && 'no' !== get_option( '_is_wpfnl_anniversary_promotion' ) && ! MrmCommon::is_wpfnl_active()) && 'no' !== get_option( '_is_mint_anniversary_promotion' ) ) {
			$screen = get_current_screen();

			$promotional_notice_pages = [
				'plugins',
				'dashboard',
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

					.toplevel_page_mrm-admin .mailmint-promotional-banner {
						width: calc(100% - 30px);
						margin: 15px 15px 0;
					}


					.mailmint-promotional-banner,
					.mailmint-promotional-banner * {
						box-sizing: border-box;
					}

					.mailmint-promotional-banner {
                        background-color: #3B2276;
                        width: 100%;
                        background-image: url(<?php echo MRM_DIR_URL.'admin/assets/images/anniversary-bg.webp'; ?>);
                        background-position: center;
                        background-repeat: no-repeat;
                        background-size: 100% 100%;
                        position: relative;
                        border: none;
                        padding: 0;
                        box-shadow: none;
                        display: block;
                    }

                    .toplevel_page_wp_funnels .mailmint-promotional-banner,
                    .wp-funnels_page_wpfnl_settings .mailmint-promotional-banner {
                        display: block;
                    }

                    .wp-funnels_page_wpfnl_settings .mailmint-promotional-banner,
                    .toplevel_page_wp_funnels .mailmint-promotional-banner {
                        margin: 20px 0;
                        width: calc(100% - 20px);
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
                        left: -20px;
                        top: 0;
                        height: 110px;
                    }

                    .mailmint-promotional-banner .banner-right-image img,
                    .mailmint-promotional-banner .banner-left-image img {
                        max-width: 100%;
                        max-height: 100%;
                    }

                    .mailmint-promotional-banner .banner-right-image {
                        position: absolute;
                        right: 0;
                        top: 0;
                        height: 110px;
                    }

                    .mailmint-promotional-banner-wrapper {
                        display: flex;
                        flex-flow: row wrap;
                        align-items: center;
                        justify-content: space-between;
                        gap: 50px;
                        max-width: 1280px;
                        margin: 0 auto;
                        padding: 0 20px;
                        z-index: 1;
                        position: relative;
                        height: 100%;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-content {
                        max-width: 420px;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-content h4 {
                        margin: 0;
                        color: #FFF;
                        font-family: 'Circular Std';
                        font-size: 24px;
                        font-style: normal;
                        font-weight: 500;
                        line-height: 1.3;
                        letter-spacing: 1.2px;
                        text-transform: uppercase;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-content h4 span {
                        display: inline-block;
                        color: #EF8235;
                        font-family: "Circular Std Bold";
                        font-size: 26px;
                        font-weight: 900;
                        line-height: 1.3;
                        letter-spacing: 1.3px;
                        text-transform: uppercase;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-content .svg {
                        display: block;
                        line-height: 1;
                        height: 39px;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-content .svg svg {
                        position: relative;
                        top: -10px;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-discount {
                        height: 100%;
                        padding-top: 6px;
                    }

                    .mailmint-promotional-banner-wrapper .promotional-discount img {
                        height: 92px;
                    }

                    .mailmint-promotional-banner-wrapper .mailmint__countdown ul {
                        display: flex;
                        justify-content: center;
                        gap: 20px;
                        margin: 0;
                        padding: 0;
                    }

                    .mailmint-promotional-banner-wrapper .mailmint__countdown li {
                        display: flex;
                        flex-direction: column;
                        text-align: center;
                        width: 68.5px;
                        font-size: 16px;
                        list-style-type: none;
                        font-family: "Circular Std Book";
                        line-height: 1.2;
                        font-weight: 500;
                        letter-spacing: 1.6px;
                        text-transform: uppercase;
                        text-align: center;
                        color: #A89CC3;
                        margin: 0;
                    }

                    .mailmint-promotional-banner-wrapper .mailmint__countdown {
                        position: relative;
                        top: 3px;
                    }

                    .mailmint-promotional-banner-wrapper .mailmint__countdown li span {
                        font-size: 44px;
                        font-family: 'Inter', sans-serif;
                        font-weight: 700;
                        line-height: 1;
                        color: #fff;
                        text-align: center;
                        margin-bottom: 10px;
                        padding: 4px 2px;
                        border-radius: 10px;
                        border: 1px solid #8E7BFF;
						background: linear-gradient(94deg, #ABA1FF -2.27%, #573BFF 92.03%);
						box-shadow: 0px 5px 0px 0px #3D2BAA;

                    }

                    .mailmint-promotional-banner-wrapper .get-plugin-btn a {
                        color: #FFF;
                        font-size: 22px;
                        font-style: normal;
                        font-weight: 500;
                        font-weight: 500;
                        text-decoration: none;
                        padding: 15px 29px 13px;
                        line-height: 1;
                        border-radius: 10px;
                        border: 1px solid #24CFFF;
						background: linear-gradient(94deg, #02C4FB 3.29%, #01ACDD 87.38%);
						box-shadow: 4px 5px 0px 0px #027596;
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
                            max-width: 910px;
                            gap: 10px;
                        }
                        .mailmint-promotional-banner .banner-overflow {
                            height: 94px;
                        }

                        .mailmint-promotional-banner .banner-left-image {
                            left: -50px;
                            height: 94px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content {
                            max-width: 370px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content h4 {
                            font-size: 18px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content h4 span {
                            font-size: 18px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content .svg {
                            height: 42px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content .svg svg {
                            top: 0px;
                        }
                        .mailmint-promotional-banner-wrapper .promotional-discount img {
                            height: 72px;
                        }   

                        .mailmint-promotional-banner .mailmint__countdown li {
                            width: 50px;
                            font-size: 13px;
                        }
                        .mailmint-promotional-banner .mailmint__countdown li span {
                            font-size: 24px;
                            box-shadow: 0 3px 0 0 #3D2BAA;
                            margin-bottom: 6px;
                            padding: 8px 2px;
                        }

                        .mailmint-promotional-banner-wrapper .get-plugin-btn a {
                            font-size: 18px;
                            padding: 14px 19px 10px;
                            box-shadow: 3px 4px 0px 0px #027596;
                        }

                        .mailmint-promotional-banner-wrapper .get-plugin-btn span {
                            font-size: 24px;
                        }

                        .mailmint-promotional-banner .banner-right-image {
                            right: -10px;
                        }
                    }

                    @media only screen and (max-width: 1399px) {

                        .mailmint-promotional-banner .banner-overflow {
                            height: auto;
                        }

                        .mailmint-promotional-banner .promotional-discount img {
                            max-width: 180px;
                        }

                        .mailmint-promotional-banner .banner-right-image img, 
                        .mailmint-promotional-banner .banner-left-image img {
                            filter: brightness(0.5);
                        }

                        .mailmint-promotional-banner-wrapper .get-plugin-btn a {
                            box-shadow: 2px 3px 0px 0px #027596;
                        }

                        .mailmint-promotional-banner-wrapper .get-plugin-btn span {
                            font-size: 22px;
                        }

                        .mailmint-promotional-banner .banner-right-image img {
                            max-height: 97px;
                        }
                    }

                    @media only screen and (max-width: 1199px) {
                        .mailmint-promotional-banner-wrapper .promotional-content {
                            max-width: 210px;
                        }
                        .mailmint-promotional-banner .promotional-discount img {
                            height: 65px;
                        }
                        .mailmint-promotional-banner-wrapper .promotional-discount {
                            padding-top: 10px;
                        }

                        .mailmint-promotional-banner-wrapper .promotional-content h4 {
                            font-size: 14px;
                        }
                        .mailmint-promotional-banner-wrapper .promotional-content h4 span {
                            font-size: 14px;
                        }
                        .mailmint-promotional-banner-wrapper .promotional-content .svg {
                            height: 30px;
                        }
                        
                        .mailmint-promotional-banner-wrapper .mailmint__countdown ul {
                            gap: 10px;
                        }

                        .mailmint-promotional-banner .mailmint__countdown li {
                            width: 45px;
                            font-size: 13px;
                        }
                        .mailmint-promotional-banner .mailmint__countdown li span {
                            font-size: 21px;
                            padding: 6px 2px;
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
                        .mailmint-promotional-banner-wrapper .get-plugin-btn a {
                            font-size: 16px;
                            padding: 11px 16px 7px;
                            display: block;
                        }
                        .mailmint-promotional-banner-wrapper .get-plugin-btn span {
                            font-size: 20px;
                        }
                    }

				</style>

				<div class="mailmint-promotional-banner notice">
					<div class="banner-overflow">
                        <figure class="banner-left-image">
                            <img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/anniversary-logo.webp' ); ?>" alt="anniversary-logo" />
                        </figure>
                        
                        <div class="mailmint-promotional-banner-wrapper">
                            <div class="promotional-content">
                                <h4>
                                    Save Big On <span>WPFunnels</span>
                                </h4>

                                <span class="svg">
                                    <svg fill="none" viewBox="0 0 365 60" xmlns="http://www.w3.org/2000/svg"><path fill="url(#paint0_linear_214_2)" d="M266.6 20.875c0-6.725 3.325-9.975 10.825-9.975 6.025 0 10.575 1.65 10.575 8.25v.175c0 2.075-.275 2.9-1.825 2.9h-5.4c-1.225 0-2-.225-2-1.9V18.65c0-1.1-.25-1.9-1.525-1.9-1.375 0-1.6.825-1.6 1.75v1.45c0 2.85 1.775 4.075 3.25 5.15l3.625 2.65c4.35 3.025 5.825 6 5.825 11.35 0 5.85-1.975 9.35-10.375 9.35-7.3 0-10.825-2.5-10.825-8.6v-.15c0-2.025.275-2.85 1.8-2.85h5.475c1.575 0 1.95.65 1.95 2.175v1.7c0 1.225.25 1.9 1.55 1.9 1.225 0 1.475-.675 1.475-1.8V38.85c0-2.275-.75-3.25-3.175-5l-4-2.95c-4.125-2.975-5.625-5.5-5.625-10.025zm23.832 19c0-4.775 2.05-8.675 10.3-8.675h2.95v-3.7c0-.975-.225-1.7-1.55-1.7-1.125 0-1.575.525-1.575 1.35v.95c0 1.5-1.025 1.65-2.225 1.65h-4.6c-1.525 0-2.125-.55-2.125-2.1 0-3.5 2.35-6.65 10.6-6.65 9.1 0 11.35 2.225 11.35 9.725v16.15c0 .625-.525 1.125-1.2 1.125h-1.45c-1.675 0-3.5-.5-4.7-1.6l-.125-.15c-.875 1.35-2.975 2.2-6.25 2.2-6.05 0-9.4-2.35-9.4-8.575zm13.25-4.75h-1.425c-1.475 0-1.8.75-1.8 2.1v4.05c0 .85.275 1.725 1.55 1.725 1.15 0 1.675-.55 1.675-1.7v-6.175zm22.147 9.825c0 2.075-.575 3.05-2.65 3.05h-4.775c-1.85 0-2.35-1.025-2.35-3.3V12.8c0-2.375 1.05-2.65 3.75-2.65h2.325c2.9 0 3.7.65 3.7 2.7v32.1zm2.255-10.5c0-9.95 2.1-13.45 11.525-13.45 9.925 0 12.025 2.675 12.025 12.475 0 1.95-1.175 3.2-2.8 3.2h-10.6V41c0 1.35.25 1.975 1.675 2 1.275 0 1.55-.675 1.55-1.6v-.525c0-1.65 1.025-1.875 2.225-1.875h5.8c1.525 0 1.8.675 1.8 1.425 0 6.275-4.325 8.025-11.475 8.025-10.25 0-11.725-3.5-11.725-14zm10.15-1.95h3.25v-4.325c0-1-.3-1.725-1.625-1.725-1.375 0-1.625.725-1.625 1.725V32.5zm25.164.05c0 2.1-.525 3.075-2.6 3.075h-4.825c-1.85 0-2.325-1.075-2.325-3.3V14.1c0-2.375 1.025-2.65 3.75-2.65h2.275c2.975 0 3.725.65 3.725 2.7v18.4zm-9.825 9.35c0-1.575 1.2-2.8 2.825-2.8h4.25c1.625 0 2.825 1.225 2.825 2.8v3.325c0 1.575-1.2 2.775-2.825 2.775h-4.25c-1.625 0-2.825-1.2-2.825-2.775V41.9z"/><path fill="#27175C" d="M.7 44.7l3.775-29.925c.4-3.075 2-3.325 3.9-3.325h8.95c1.9 0 3.525.25 3.9 3.325L24.9 44.7c.3 2.275-.175 3.3-2.05 3.3h-6c-.875 0-1.575-.65-1.625-1.55l-.4-5.6h-4.05l-.45 5.6C10.3 47.4 9.6 48 8.725 48h-5.95C.925 48 .425 46.975.7 44.7zm10.525-9.45H14.4l-1.15-14.375-.05-2.225c0-.35-.15-.45-.325-.45h-.1c-.125 0-.3.05-.325.45l-.025 2.225-1.2 14.375zM27.312 45.4V23.6c0-2 1-2.6 2.675-2.6 1.7 0 4.05.75 5.75 2.225 1.275-1.3 3.5-2.275 6.95-2.225 5.3.05 7.325 2.375 7.325 7.25V45.4c0 2.175-.725 2.65-3.7 2.65h-2.275c-3 0-3.75-.475-3.75-2.65V28.775c0-1.45-.4-1.925-1.5-1.925-1.075 0-1.575.525-1.7 1.425V45.4c0 2.175-.75 2.65-3.7 2.65h-2.3c-3 0-3.775-.475-3.775-2.65zm25.793 0V23.6c0-2 1-2.6 2.675-2.6 1.7 0 4.05.75 5.75 2.225 1.275-1.3 3.5-2.275 6.95-2.225 5.3.05 7.325 2.375 7.325 7.25V45.4c0 2.175-.725 2.65-3.7 2.65H69.83c-3 0-3.75-.475-3.75-2.65V28.775c0-1.45-.4-1.925-1.5-1.925-1.075 0-1.575.525-1.7 1.425V45.4c0 2.175-.75 2.65-3.7 2.65h-2.3c-3 0-3.775-.475-3.775-2.65zm25.744-29v-3.35c0-2.175.775-2.675 3.775-2.675h2.3c2.95 0 3.7.5 3.7 2.675v3.35c0 2.175-.75 2.625-3.7 2.625h-2.3c-3 0-3.775-.45-3.775-2.625zm0 29V24.2c0-2.2.775-2.7 3.775-2.7h2.3c2.95 0 3.7.5 3.7 2.7v21.2c0 2.175-.75 2.65-3.7 2.65h-2.3c-3 0-3.775-.475-3.775-2.65zm12.205-20.25c-.425-2.125-.55-3.65 1.525-3.65h6.8c.7 0 1.5.525 1.5 1.175l1.275 14.725.2 3.6c.025.55.05.75.35.75h.15c.3 0 .325-.2.35-.75l.225-3.6 1.225-14.725c0-.675.775-1.175 1.475-1.175h6.8c2.225 0 2 2 1.5 3.975l-4.325 20.175c-.3 1.4-1.65 2.35-3.125 2.35h-8.45c-1.45 0-2.825-.95-3.125-2.35l-4.35-20.5zm24.897 9.3c0-9.95 2.1-13.45 11.525-13.45 9.925 0 12.025 2.675 12.025 12.475 0 1.95-1.175 3.2-2.8 3.2h-10.6V41c0 1.35.25 1.975 1.675 2 1.275 0 1.55-.675 1.55-1.6v-.525c0-1.65 1.025-1.875 2.225-1.875h5.8c1.525 0 1.8.675 1.8 1.425 0 6.275-4.325 8.025-11.475 8.025-10.25 0-11.725-3.5-11.725-14zm10.15-1.95h3.25v-4.325c0-1-.3-1.725-1.625-1.725-1.375 0-1.625.725-1.625 1.725V32.5zm16.065 12.9V23.6c0-2.225 1.1-2.6 2.5-2.6 2 0 5.225 1 6.4 4.075 1.025-2.3 2.8-4.075 5.7-4.075h.1c1.35 0 2.275.2 2.275 1.525v7.05c0 1.2-.775 1.975-1.75 1.975-.625 0-2.125-.675-3.2-.675-1.3 0-2.3.575-2.3 2.175V45.4c0 2.175-.75 2.65-3.7 2.65h-2.275c-3.025 0-3.75-.475-3.75-2.65zm19.163-16.675c0-5.125 3.175-7.675 10.3-7.725 6.2-.05 10.3 1.975 10.3 6.05 0 1.275-.05 2.45-2.05 2.45h-4.5c-1.775 0-2.225-.7-2.225-1.575v-.675c0-.725-.425-1.3-1.5-1.3s-1.475.525-1.475 1.975c0 1.525.725 1.775 3.725 3.175l3.15 1.525c3.2 1.5 5.275 3.8 5.275 8.05 0 5.725-3.875 7.775-10.6 7.775-6.1 0-10.225-1.325-10.225-6.35 0-1.2.325-2.375 2.525-2.375h4.1c1.675 0 2.225.5 2.225 1.625v.575c0 1.125.6 1.5 1.575 1.5 1.05 0 1.525-.425 1.55-1.85 0-1.5-.7-2.25-2.8-3.225l-3.375-1.575c-3.4-1.55-5.975-3.575-5.975-8.05zm23.206 11.15c0-4.775 2.05-8.675 10.3-8.675h2.95v-3.7c0-.975-.225-1.7-1.55-1.7-1.125 0-1.575.525-1.575 1.35v.95c0 1.5-1.025 1.65-2.225 1.65h-4.6c-1.525 0-2.125-.55-2.125-2.1 0-3.5 2.35-6.65 10.6-6.65 9.1 0 11.35 2.225 11.35 9.725v16.15c0 .625-.525 1.125-1.2 1.125h-1.45c-1.675 0-3.5-.5-4.7-1.6l-.125-.15c-.875 1.35-2.975 2.2-6.25 2.2-6.05 0-9.4-2.35-9.4-8.575zm13.25-4.75h-1.425c-1.475 0-1.8.75-1.8 2.1v4.05c0 .85.275 1.725 1.55 1.725 1.15 0 1.675-.55 1.675-1.7v-6.175zM210.707 45.4V23.6c0-2.225 1.1-2.6 2.5-2.6 2 0 5.225 1 6.4 4.075 1.025-2.3 2.8-4.075 5.7-4.075h.1c1.35 0 2.275.2 2.275 1.525v7.05c0 1.2-.775 1.975-1.75 1.975-.625 0-2.125-.675-3.2-.675-1.3 0-2.3.575-2.3 2.175V45.4c0 2.175-.75 2.65-3.7 2.65h-2.275c-3.025 0-3.75-.475-3.75-2.65zM229.85 26c-.6-2.475-.975-4.5 1.35-4.5h6.775c.7 0 1.475.525 1.5 1.175l1.4 14.725.2 3.55c.025.45.025.65.45.65h.3l.275-4.2 1.2-14.725c0-.65.775-1.175 1.475-1.175h6.8c2.1 0 2 1.8 1.55 3.65l-4.425 20.7c-1.95 8.975-5 11.55-10.625 11.55h-2.3c-1.55 0-2.525-.425-2.425-1.95l.225-3.225c.05-1.15.65-2.125 1.9-2.125h.25c3.275 0 5-.225 5.175-2.1h-3.7c-1.45 0-2.825-.95-3.125-2.35L229.85 26z"/><path fill="url(#paint1_linear_214_2)" d="M.7 44.7l-.744-.094v.004l.744.09zm3.775-29.925l-.744-.097v.003l.744.094zm16.75 0l-.745.09v.001l.745-.091zM24.9 44.7l-.744.091v.007l.744-.098zm-9.675 1.75l.749-.042v-.011l-.749.053zm-.4-5.6l.748-.053-.05-.697h-.698v.75zm-4.05 0v-.75h-.692l-.056.69.748.06zm-.45 5.6l-.748-.06-.001.02v.02l.749.02zm.9-11.2l-.747-.062-.068.812h.815v-.75zm3.175 0V36h.812l-.064-.81-.748.06zm-1.15-14.375l-.75.017v.021l.002.022.748-.06zm-.05-2.225h-.75v.017l.75-.017zm-.75 0l-.748-.047-.002.02v.019l.75.008zm-.025 2.225l.747.062.003-.027v-.027l-.75-.008zM1.445 44.794l3.774-29.925-1.488-.188-3.775 29.925 1.488.188zm3.774-29.922c.184-1.42.62-2.003 1.052-2.284.482-.313 1.148-.388 2.104-.388v-1.5c-.944 0-2.028.05-2.921.63-.943.613-1.507 1.693-1.723 3.348l1.488.194zM8.375 12.2h8.95v-1.5h-8.95v1.5zm8.95 0c.957 0 1.629.075 2.114.39.434.28.869.86 1.041 2.276l1.49-.182c-.203-1.659-.768-2.741-1.716-3.354-.896-.58-1.986-.63-2.929-.63v1.5zm3.156 2.666l3.675 29.925 1.488-.182-3.675-29.925-1.488.182zm3.675 29.932c.149 1.124.065 1.722-.113 2.027-.123.21-.38.425-1.193.425v1.5c1.063 0 1.98-.297 2.488-1.169.453-.776.457-1.828.306-2.98l-1.488.197zM22.85 47.25h-6v1.5h6v-1.5zm-6 0c-.477 0-.848-.339-.876-.842l-1.498.084a2.356 2.356 0 002.374 2.258v-1.5zm-.877-.853l-.4-5.6-1.496.106.4 5.6 1.496-.106zM14.825 40.1h-4.05v1.5h4.05v-1.5zm-4.798.69l-.45 5.6 1.496.12.45-5.6-1.496-.12zm-.452 5.64c-.013.516-.353.82-.85.82v1.5c1.253 0 2.313-.895 2.35-2.28l-1.5-.04zm-.85.82h-5.95v1.5h5.95v-1.5zm-5.95 0c-.795 0-1.06-.212-1.19-.43-.184-.31-.276-.91-.14-2.03l-1.49-.18c-.14 1.155-.119 2.205.341 2.977.514.863 1.424 1.163 2.479 1.163v-1.5zM11.225 36H14.4v-1.5h-3.175V36zm3.923-.81l-1.15-14.375-1.496.12 1.15 14.375 1.496-.12zM14 20.858l-.05-2.225-1.5.034.05 2.225 1.5-.034zm-.05-2.208c0-.264-.054-.586-.28-.846a1.035 1.035 0 00-.795-.354v1.5a.468.468 0 01-.34-.166c-.106-.123-.085-.22-.085-.134h1.5zm-1.075-1.2h-.1v1.5h.1v-1.5zm-.1 0c-.16 0-.47.033-.73.295-.246.245-.325.57-.344.858l1.497.094c.008-.111.028-.012-.093.108a.484.484 0 01-.33.145v-1.5zM11.7 18.642l-.025 2.225 1.5.016.025-2.225-1.5-.016zm-.022 2.17l-1.2 14.376 1.494.124 1.2-14.375-1.494-.124zm24.06 2.413l-.492.566.532.463.495-.504-.536-.525zM42.687 21l-.012.75h.004l.007-.75zm-5.6 7.275l-.744-.103-.007.051v.052h.75zM28.061 45.4V23.6h-1.5v21.8h1.5zm0-21.8c0-.886.22-1.283.452-1.484.254-.222.698-.366 1.473-.366v-1.5c-.9 0-1.793.156-2.458.734-.687.599-.967 1.502-.967 2.616h1.5zm1.925-1.85c1.525 0 3.7.689 5.259 2.041l.983-1.133c-1.841-1.597-4.367-2.408-6.242-2.408v1.5zm6.286 2c1.092-1.114 3.095-2.048 6.403-2l.022-1.5c-3.592-.052-6.039.964-7.496 2.45l1.07 1.05zm6.407-2c2.56.024 4.153.599 5.12 1.59.97.992 1.462 2.555 1.462 4.91h1.5c0-2.52-.52-4.557-1.888-5.958-1.37-1.403-3.44-2.016-6.18-2.042l-.014 1.5zm6.582 6.5V45.4h1.5V28.25h-1.5zm0 17.15c0 1.054-.188 1.366-.417 1.528-.146.103-.39.204-.82.273-.426.07-.982.099-1.713.099v1.5c.757 0 1.407-.03 1.953-.118.544-.088 1.039-.242 1.445-.529.878-.62 1.052-1.632 1.052-2.753h-1.5zm-2.95 1.9h-2.275v1.5h2.275v-1.5zm-2.275 0c-.737 0-1.3-.03-1.733-.099-.436-.07-.687-.17-.84-.276-.235-.164-.427-.477-.427-1.525h-1.5c0 1.127.184 2.14 1.072 2.757.41.285.91.438 1.458.525.551.088 1.207.118 1.97.118v-1.5zm-3-1.9V28.775h-1.5V45.4h1.5zm0-16.625c0-.748-.093-1.458-.5-1.972-.448-.567-1.112-.703-1.75-.703v1.5c.463 0 .549.101.575.134.068.087.175.339.175 1.041h1.5zm-2.25-2.675c-.656 0-1.25.162-1.704.564-.452.4-.661.948-.739 1.508l1.486.206c.047-.34.15-.505.248-.592.096-.085.29-.186.71-.186v-1.5zm-2.45 2.175V45.4h1.5V28.275h-1.5zm0 17.125c0 1.048-.192 1.363-.425 1.527-.149.105-.395.205-.822.274-.426.07-.979.099-1.703.099v1.5c.75 0 1.398-.03 1.943-.118.543-.088 1.037-.242 1.444-.528.88-.617 1.063-1.627 1.063-2.754h-1.5zm-2.95 1.9h-2.3v1.5h2.3v-1.5zm-2.3 0c-.737 0-1.302-.03-1.738-.099-.438-.07-.694-.171-.85-.279-.242-.166-.437-.48-.437-1.522h-1.5c0 1.133.192 2.144 1.088 2.759.413.283.913.436 1.464.523.553.088 1.21.118 1.973.118v-1.5zM61.53 23.225l-.491.566.532.463.495-.504-.536-.525zM68.48 21l-.01.75h.003l.007-.75zm-5.6 7.275l-.743-.103-.007.051v.052h.75zM53.855 45.4V23.6h-1.5v21.8h1.5zm0-21.8c0-.886.22-1.283.452-1.484.254-.222.698-.366 1.473-.366v-1.5c-.9 0-1.793.156-2.458.734-.687.599-.967 1.502-.967 2.616h1.5zm1.925-1.85c1.525 0 3.7.689 5.259 2.041l.983-1.133c-1.841-1.597-4.367-2.408-6.242-2.408v1.5zm6.285 2c1.093-1.114 3.096-2.048 6.404-2l.022-1.5c-3.592-.052-6.039.964-7.496 2.45l1.07 1.05zm6.408-2c2.56.024 4.153.599 5.12 1.59.97.992 1.462 2.555 1.462 4.91h1.5c0-2.52-.52-4.557-1.888-5.958-1.37-1.403-3.44-2.016-6.18-2.042l-.014 1.5zm6.582 6.5V45.4h1.5V28.25h-1.5zm0 17.15c0 1.054-.188 1.366-.417 1.528-.146.103-.39.204-.82.273-.426.07-.982.099-1.713.099v1.5c.757 0 1.407-.03 1.953-.118.544-.088 1.039-.242 1.445-.529.878-.62 1.052-1.632 1.052-2.753h-1.5zm-2.95 1.9H69.83v1.5h2.275v-1.5zm-2.275 0c-.737 0-1.3-.03-1.733-.099-.436-.07-.687-.17-.84-.276-.235-.164-.427-.477-.427-1.525h-1.5c0 1.127.183 2.14 1.072 2.757.41.285.91.438 1.458.525.551.088 1.207.118 1.97.118v-1.5zm-3-1.9V28.775h-1.5V45.4h1.5zm0-16.625c0-.748-.093-1.458-.5-1.972-.448-.567-1.112-.703-1.75-.703v1.5c.463 0 .549.101.575.134.068.087.175.339.175 1.041h1.5zM64.58 26.1c-.656 0-1.25.162-1.704.564-.452.4-.661.948-.739 1.508l1.486.206c.047-.34.15-.505.248-.592.096-.085.29-.186.71-.186v-1.5zm-2.45 2.175V45.4h1.5V28.275h-1.5zm0 17.125c0 1.048-.192 1.363-.425 1.527-.149.105-.395.205-.822.274-.426.07-.979.099-1.703.099v1.5c.75 0 1.398-.03 1.943-.118.543-.088 1.037-.242 1.444-.528.88-.617 1.063-1.627 1.063-2.754h-1.5zm-2.95 1.9h-2.3v1.5h2.3v-1.5zm-2.3 0c-.737 0-1.302-.03-1.738-.099-.438-.07-.694-.171-.85-.279-.242-.166-.437-.48-.437-1.522h-1.5c0 1.133.193 2.144 1.088 2.759.413.283.913.436 1.464.523.553.088 1.21.118 1.973.118v-1.5zM79.6 16.4v-3.35h-1.5v3.35h1.5zm0-3.35c0-1.041.194-1.366.44-1.538.158-.11.413-.213.85-.285.435-.07.998-.102 1.734-.102v-1.5c-.764 0-1.422.031-1.976.122-.553.09-1.053.247-1.465.535-.891.621-1.084 1.634-1.084 2.768h1.5zm3.024-1.925h2.3v-1.5h-2.3v1.5zm2.3 0c.723 0 1.275.031 1.7.102.425.07.671.174.82.28.239.17.43.495.43 1.543h1.5c0-1.127-.183-2.14-1.058-2.764-.407-.29-.901-.448-1.446-.539-.546-.09-1.194-.122-1.946-.122v1.5zm2.95 1.925v3.35h1.5v-3.35h-1.5zm0 3.35c0 1.049-.192 1.354-.42 1.511-.148.103-.394.201-.823.269-.427.067-.981.095-1.707.095v1.5c.75 0 1.396-.028 1.94-.113.54-.085 1.035-.235 1.443-.517.884-.611 1.067-1.619 1.067-2.745h-1.5zm-2.95 1.875h-2.3v1.5h2.3v-1.5zm-2.3 0c-.738 0-1.303-.028-1.741-.096-.44-.067-.696-.167-.851-.272-.237-.16-.433-.465-.433-1.507h-1.5c0 1.133.192 2.141 1.093 2.75.413.279.913.427 1.463.512.551.085 1.207.113 1.97.113v-1.5zM79.6 45.4V24.2h-1.5v21.2h1.5zm0-21.2c0-1.056.196-1.387.444-1.561.156-.11.411-.215.847-.286.435-.072.998-.103 1.734-.103v-1.5c-.764 0-1.422.031-1.977.122-.553.091-1.054.25-1.467.54-.89.625-1.08 1.644-1.08 2.788h1.5zm3.025-1.95h2.3v-1.5h-2.3v1.5zm2.3 0c.723 0 1.275.031 1.699.102.425.071.67.175.82.282.239.172.431.503.431 1.566h1.5c0-1.137-.182-2.156-1.056-2.784-.407-.293-.902-.452-1.447-.543-.546-.092-1.195-.123-1.947-.123v1.5zm2.95 1.95v21.2h1.5V24.2h-1.5zm0 21.2c0 1.048-.192 1.363-.425 1.527-.148.105-.395.205-.822.274-.426.07-.979.099-1.703.099v1.5c.751 0 1.398-.03 1.943-.118.543-.088 1.037-.242 1.444-.528.88-.617 1.063-1.627 1.063-2.754h-1.5zm-2.95 1.9h-2.3v1.5h2.3v-1.5zm-2.3 0c-.737 0-1.301-.03-1.738-.099-.438-.07-.694-.171-.85-.279-.242-.166-.437-.48-.437-1.522h-1.5c0 1.133.193 2.144 1.088 2.759.413.283.913.436 1.464.523.553.088 1.21.118 1.973.118v-1.5zm8.43-22.15l-.736.147.002.009.734-.156zm9.825-2.475h-.75v.032l.003.033.747-.065zm1.275 14.725l.749-.042-.001-.011-.001-.012-.747.065zm.2 3.6l.749-.034v-.008l-.749.042zm.85 0l-.749-.047v.013l.749.034zm.225-3.6l-.748-.062v.008l-.001.007.749.047zm1.225-14.725l.747.062.003-.03v-.032h-.75zm9.775 2.8l-.727-.184-.004.013-.002.014.733.157zm-4.325 20.175l-.733-.157.733.157zm-14.7 0l-.734.156v.001l.734-.157zM91.79 25.003a13.306 13.306 0 01-.22-1.386c-.037-.404-.02-.693.034-.893.048-.179.12-.264.209-.322.109-.07.33-.152.767-.152v-1.5c-.6 0-1.142.109-1.58.391-.457.295-.718.723-.844 1.191-.121.447-.123.938-.081 1.417.043.485.137 1.012.245 1.548l1.47-.294zm.79-2.753h6.8v-1.5h-6.8v1.5zm6.8 0c.177 0 .398.072.567.197.175.13.183.225.183.228h1.5c0-.647-.392-1.139-.792-1.434a2.51 2.51 0 00-1.458-.491v1.5zm.753.49l1.275 14.725 1.494-.13-1.275-14.725-1.494.13zm1.273 14.702l.2 3.6 1.498-.084-.2-3.6-1.498.084zm.2 3.592c.006.136.013.274.026.397.013.117.037.273.097.426.067.168.189.36.408.494.206.125.418.149.568.149V41s.096-.001.212.07c.13.078.188.186.207.236.014.034.008.036-.001-.039a5.451 5.451 0 01-.019-.301l-1.498.068zm1.099 1.466h.15V41h-.15v1.5zm.15 0a.999.999 0 00.976-.643c.06-.153.083-.309.096-.426.014-.123.021-.261.027-.397l-1.498-.068a5.23 5.23 0 01-.02.301c-.008.075-.014.073-.001.039a.509.509 0 01.208-.236c.116-.071.212-.07.212-.07v1.5zm1.098-1.453l.225-3.6-1.497-.094-.225 3.6 1.497.094zm.224-3.585l1.225-14.725-1.495-.124-1.225 14.725 1.495.124zm1.228-14.787c0-.03.017-.123.173-.239a.972.972 0 01.552-.186v-1.5c-.515 0-1.041.18-1.448.483-.407.303-.777.797-.777 1.442h1.5zm.725-.425h6.8v-1.5h-6.8v1.5zm6.8 0c.448 0 .672.1.786.188.108.083.199.217.252.465.119.555-.012 1.388-.265 2.388l1.454.368c.247-.975.479-2.13.278-3.069-.106-.498-.344-.987-.805-1.341-.454-.35-1.036-.499-1.7-.499v1.5zm.767 3.068l-4.325 20.175 1.466.314 4.325-20.175-1.466-.314zm-4.325 20.175c-.215 1-1.212 1.757-2.392 1.757v1.5c1.77 0 3.473-1.143 3.858-2.943l-1.466-.314zm-2.392 1.757h-8.45v1.5h8.45v-1.5zm-8.45 0c-1.159 0-2.178-.76-2.392-1.757l-1.466.314c.386 1.803 2.117 2.943 3.858 2.943v-1.5zm-2.391-1.756l-4.35-20.5-1.468.312 4.35 20.5 1.468-.312zm29.963-8.819v-.75h-.75v.75h.75zM127.776 43l-.013.75h.013V43zm-1.675-10.5h-.75v.75h.75v-.75zm3.25 0v.75h.75v-.75h-.75zm-12.65 1.95c0-4.984.542-8.094 2.063-9.986 1.478-1.84 4.051-2.714 8.712-2.714v-1.5c-4.763 0-7.953.875-9.881 3.274-1.885 2.345-2.394 5.96-2.394 10.926h1.5zm10.775-12.7c4.963 0 7.66.687 9.186 2.324 1.542 1.654 2.089 4.481 2.089 9.401h1.5c0-4.88-.503-8.29-2.492-10.424-2.005-2.15-5.321-2.801-10.283-2.801v1.5zm11.275 11.725c0 .825-.247 1.437-.6 1.832-.347.389-.84.618-1.45.618v1.5c1.016 0 1.923-.396 2.569-1.12.641-.717.981-1.705.981-2.83h-1.5zm-2.05 2.45h-10.6v1.5h10.6v-1.5zm-11.35.75V41h1.5v-4.325h-1.5zm0 4.325c0 .664.047 1.393.448 1.94.45.613 1.17.796 1.964.81l.026-1.5c-.63-.01-.748-.153-.78-.197-.08-.109-.158-.367-.158-1.053h-1.5zm2.425 2.75c.763 0 1.414-.205 1.838-.734.395-.491.462-1.112.462-1.616h-1.5c0 .42-.07.6-.132.678-.032.04-.155.172-.668.172v1.5zm2.3-2.35v-.525h-1.5v.525h1.5zm0-.525c0-.659.192-.844.32-.926.206-.133.561-.199 1.155-.199v-1.5c-.606 0-1.363.047-1.969.439-.685.442-1.006 1.195-1.006 2.186h1.5zm1.475-1.125h5.8v-1.5h-5.8v1.5zm5.8 0c.674 0 .883.152.939.208.051.053.111.163.111.467h1.5c0-.446-.078-1.048-.544-1.52-.464-.47-1.155-.655-2.006-.655v1.5zm1.05.675c0 2.937-.993 4.671-2.701 5.728-1.787 1.106-4.475 1.547-8.024 1.547v1.5c3.602 0 6.651-.434 8.814-1.772 2.241-1.386 3.411-3.665 3.411-7.003h-1.5zM127.676 47.7c-5.096 0-7.689-.884-9.107-2.764-.725-.96-1.199-2.25-1.487-3.991-.288-1.742-.381-3.88-.381-6.495h-1.5c0 2.634.092 4.872.401 6.74.309 1.869.844 3.422 1.769 4.65 1.882 2.494 5.152 3.36 10.305 3.36v-1.5zm-1.575-14.45h3.25v-1.5h-3.25v1.5zm4-.75v-4.325h-1.5V32.5h1.5zm0-4.325c0-.543-.074-1.19-.476-1.7-.433-.553-1.103-.775-1.899-.775v1.5c.53 0 .672.14.72.2.079.102.155.318.155.775h1.5zm-2.375-2.475c-.81 0-1.491.217-1.924.782-.395.516-.451 1.17-.451 1.693h1.5c0-.476.069-.686.143-.782.036-.048.168-.193.732-.193v-1.5zm-2.375 2.475V32.5h1.5v-4.325h-1.5zm25.715-3.1l-.701.268.647 1.694.739-1.657-.685-.305zm-8.15 20.325V23.6h-1.5v21.8h1.5zm0-21.8c0-1.005.248-1.387.452-1.556.236-.195.629-.294 1.298-.294v-1.5c-.731 0-1.589.089-2.253.637-.695.575-.997 1.493-.997 2.713h1.5zm1.75-1.85c1.843 0 4.682.93 5.699 3.593l1.401-.536c-1.332-3.487-4.944-4.557-7.1-4.557v1.5zm7.085 3.63c.95-2.132 2.509-3.63 5.015-3.63v-1.5c-3.294 0-5.286 2.052-6.385 4.52l1.37.61zm5.015-3.63h.1v-1.5h-.1v1.5zm.1 0c.682 0 1.072.06 1.287.176a.348.348 0 01.158.15c.036.07.08.202.08.449h1.5c0-.415-.073-.805-.252-1.146a1.851 1.851 0 00-.774-.774c-.585-.315-1.331-.355-1.999-.355v1.5zm1.525.775v7.05h1.5v-7.05h-1.5zm0 7.05c0 .847-.499 1.225-1 1.225v1.5c1.448 0 2.5-1.172 2.5-2.725h-1.5zm-1 1.225c-.052 0-.181-.019-.426-.082-.232-.06-.49-.138-.799-.226-.574-.165-1.316-.367-1.975-.367v1.5c.416 0 .961.136 1.561.308.28.08.58.171.839.238.246.063.539.129.8.129v-1.5zm-3.2-.675c-.745 0-1.519.163-2.118.661-.624.52-.932 1.3-.932 2.264h1.5c0-.635.191-.943.392-1.111.227-.19.602-.314 1.158-.314v-1.5zm-3.05 2.925V45.4h1.5V33.05h-1.5zm0 12.35c0 1.048-.192 1.363-.425 1.527-.149.105-.395.205-.823.274-.425.07-.978.099-1.702.099v1.5c.75 0 1.398-.03 1.942-.118.543-.088 1.038-.242 1.445-.528.879-.617 1.063-1.627 1.063-2.754h-1.5zm-2.95 1.9h-2.275v1.5h2.275v-1.5zm-2.275 0c-.744 0-1.31-.03-1.745-.099-.436-.07-.686-.17-.835-.275-.232-.162-.42-.472-.42-1.526h-1.5c0 1.121.174 2.136 1.061 2.756.41.286.909.439 1.459.526.552.088 1.211.118 1.98.118v-1.5zM171.629 21l.005.75h.001l-.006-.75zm2.275 10.1l.327-.675-.01-.005-.317.68zm3.15 1.525l-.327.675.009.004.318-.679zm-3.575 8.95l.75.013v-.013h-.75zm-2.8-3.225l-.317.68h.001l.316-.68zm-3.375-1.575l.317-.68-.006-.002-.311.682zm-5.225-8.05c0-2.396.732-4.063 2.183-5.17 1.494-1.139 3.873-1.78 7.372-1.805l-.01-1.5c-3.627.026-6.397.683-8.272 2.113-1.918 1.463-2.773 3.633-2.773 6.362h1.5zm9.556-6.975c3.036-.024 5.462.463 7.102 1.382 1.598.896 2.442 2.19 2.442 3.918h1.5c0-2.346-1.206-4.103-3.208-5.226-1.961-1.1-4.684-1.6-7.848-1.574l.012 1.5zm9.544 5.3c0 .686-.031 1.08-.174 1.327-.078.134-.274.373-1.126.373v1.5c1.148 0 1.976-.349 2.424-1.12.382-.66.376-1.491.376-2.08h-1.5zm-1.3 1.7h-4.5v1.5h4.5v-1.5zm-4.5 0c-.813 0-1.156-.165-1.292-.28-.107-.092-.183-.234-.183-.545h-1.5c0 .564.149 1.21.711 1.687.532.453 1.302.638 2.264.638v-1.5zm-1.475-.825v-.675h-1.5v.675h1.5zm0-.675c0-.506-.151-1.047-.574-1.46-.421-.41-1.009-.59-1.676-.59v1.5c.408 0 .57.107.63.165.058.058.12.167.12.385h1.5zm-2.25-2.05c-.651 0-1.305.162-1.741.744-.39.52-.484 1.23-.484 1.981h1.5c0-.698.105-.976.184-1.081.033-.044.117-.144.541-.144v-1.5zm-2.225 2.725c0 .435.051.853.224 1.246.178.402.456.713.806.983.338.26.764.496 1.263.745.501.25 1.124.535 1.865.88l.634-1.359c-.759-.354-1.352-.625-1.83-.864-.481-.24-.799-.423-1.017-.591-.206-.159-.297-.283-.349-.4-.056-.128-.096-.313-.096-.64h-1.5zm4.148 3.85l3.15 1.525.654-1.35-3.15-1.525-.654 1.35zm3.159 1.53c1.526.715 2.724 1.593 3.544 2.748.814 1.147 1.299 2.626 1.299 4.622h1.5c0-2.254-.553-4.05-1.576-5.49-1.017-1.433-2.457-2.455-4.131-3.24l-.636 1.36zm4.843 7.37c0 2.67-.889 4.355-2.449 5.414-1.621 1.1-4.086 1.611-7.401 1.611v1.5c3.41 0 6.245-.514 8.243-1.87 2.058-1.397 3.107-3.6 3.107-6.655h-1.5zm-9.85 7.025c-3.028 0-5.425-.335-7.046-1.202-.795-.425-1.389-.97-1.791-1.662-.402-.694-.638-1.584-.638-2.736h-1.5c0 1.36.28 2.52.841 3.489.563.97 1.381 1.697 2.38 2.232 1.966 1.051 4.682 1.379 7.754 1.379v-1.5zm-9.475-5.6c0-.564.084-.934.272-1.168.161-.2.528-.457 1.503-.457v-1.5c-1.225 0-2.12.33-2.672 1.018-.525.653-.603 1.47-.603 2.107h1.5zm1.775-1.625h4.1v-1.5h-4.1v1.5zm4.1 0c.802 0 1.143.128 1.285.236.084.065.19.192.19.639h1.5c0-.678-.169-1.363-.778-1.83-.553-.423-1.324-.545-2.197-.545v1.5zm1.475.875v.575h1.5v-.575h-1.5zm0 .575c0 .69.187 1.313.682 1.74.472.406 1.082.51 1.643.51v-1.5c-.415 0-.591-.084-.664-.146-.048-.042-.161-.17-.161-.604h-1.5zm2.325 2.25c.604 0 1.254-.119 1.719-.642.439-.493.568-1.188.581-1.945l-1.5-.026c-.012.668-.133.898-.201.974-.041.045-.153.139-.599.139v1.5zm2.3-2.6c0-.887-.215-1.64-.8-2.305-.546-.621-1.369-1.106-2.434-1.6l-.632 1.36c1.035.48 1.612.858 1.941 1.231.289.33.425.701.425 1.314h1.5zm-3.233-3.905l-3.375-1.575-.634 1.36 3.375 1.575.634-1.36zm-3.381-1.577c-1.665-.76-3.039-1.597-4.002-2.731-.943-1.112-1.534-2.56-1.534-4.637h-1.5c0 2.398.696 4.2 1.891 5.607 1.175 1.385 2.787 2.334 4.523 3.125l.622-1.364zm30.17-4.893v.75h.75v-.75h-.75zm2.525 15.2l-.576.48.032.039.037.034.507-.553zm-.125-.15l.576-.48-.651-.782-.554.854.629.408zm-2.4-11.125h.75v-.75h-.75v.75zm-12.5 4.75c0-2.296.495-4.231 1.841-5.603 1.347-1.37 3.687-2.322 7.709-2.322v-1.5c-4.228 0-7.037.998-8.779 2.771-1.741 1.773-2.271 4.175-2.271 6.654h1.5zm9.55-7.925h2.95v-1.5h-2.95v1.5zm3.7-.75v-3.7h-1.5v3.7h1.5zm0-3.7c0-.505-.048-1.147-.423-1.659-.416-.568-1.082-.791-1.877-.791v1.5c.531 0 .639.14.667.177.069.095.133.303.133.773h1.5zm-2.3-2.45c-.666 0-1.275.154-1.719.565-.454.421-.606.99-.606 1.535h1.5c0-.28.074-.386.125-.434.063-.058.241-.166.7-.166v-1.5zm-2.325 2.1v.95h1.5v-.95h-1.5zm0 .95c0 .293-.05.458-.097.55a.407.407 0 01-.179.181c-.216.12-.585.169-1.199.169v1.5c.586 0 1.329-.026 1.926-.356.323-.18.6-.444.788-.812.183-.36.261-.775.261-1.232h-1.5zm-1.475.9h-4.6v1.5h4.6V29zm-4.6 0c-.705 0-.986-.134-1.111-.256-.121-.118-.264-.386-.264-1.094h-1.5c0 .842.157 1.624.718 2.169.555.54 1.338.681 2.157.681V29zm-1.375-1.35c0-1.566.515-2.985 1.909-4.04 1.432-1.083 3.891-1.86 7.941-1.86v-1.5c-4.2 0-7.041.798-8.846 2.164-1.844 1.396-2.504 3.302-2.504 5.236h1.5zm9.85-5.9c4.553 0 7.123.572 8.593 1.863 1.434 1.26 2.007 3.383 2.007 7.112h1.5c0-3.771-.551-6.51-2.517-8.238-1.931-1.697-5.035-2.237-9.583-2.237v1.5zm10.6 8.975v16.15h1.5v-16.15h-1.5zm0 16.15c0 .17-.146.375-.45.375v1.5c1.047 0 1.95-.794 1.95-1.875h-1.5zm-.45.375h-1.45v1.5h1.45v-1.5zm-1.45 0c-1.556 0-3.175-.47-4.193-1.403l-1.014 1.106c1.382 1.266 3.413 1.797 5.207 1.797v-1.5zm-4.124-1.33l-.125-.15-1.152.96.125.15 1.152-.96zm-1.33-.078c-.658 1.015-2.41 1.858-5.621 1.858v1.5c3.339 0 5.788-.857 6.88-2.542l-1.259-.816zm-5.621 1.858c-2.951 0-5.085-.577-6.481-1.773-1.37-1.174-2.169-3.07-2.169-6.052h-1.5c0 3.243.876 5.635 2.693 7.191 1.793 1.536 4.358 2.134 7.457 2.134v-1.5zm3.85-13.325h-1.425v1.5h1.425v-1.5zm-1.425 0c-.854 0-1.588.22-2.054.845-.423.568-.496 1.314-.496 2.005h1.5c0-.659.09-.963.198-1.108.065-.087.231-.242.852-.242v-1.5zm-2.55 2.85v4.05h1.5v-4.05h-1.5zm0 4.05c0 .48.073 1.1.433 1.612.396.564 1.037.863 1.867.863v-1.5c-.445 0-.579-.139-.639-.225-.096-.137-.161-.38-.161-.75h-1.5zm2.3 2.475c.682 0 1.334-.163 1.805-.644.468-.479.62-1.132.62-1.806h-1.5c0 .476-.11.673-.192.757-.079.08-.265.193-.733.193v1.5zm2.425-2.45v-6.175h-1.5V41.3h1.5zm21.072-16.225l-.701.268.647 1.694.739-1.657-.685-.305zm-8.15 20.325V23.6h-1.5v21.8h1.5zm0-21.8c0-1.005.248-1.387.452-1.556.236-.195.629-.294 1.298-.294v-1.5c-.731 0-1.589.089-2.253.637-.695.575-.997 1.493-.997 2.713h1.5zm1.75-1.85c1.843 0 4.682.93 5.699 3.593l1.401-.536c-1.332-3.487-4.944-4.557-7.1-4.557v1.5zm7.085 3.63c.95-2.132 2.509-3.63 5.015-3.63v-1.5c-3.294 0-5.286 2.052-6.385 4.52l1.37.61zm5.015-3.63h.1v-1.5h-.1v1.5zm.1 0c.682 0 1.072.06 1.288.176a.35.35 0 01.157.15c.036.07.08.202.08.449h1.5c0-.415-.073-.805-.252-1.146a1.846 1.846 0 00-.774-.774c-.585-.315-1.331-.355-1.999-.355v1.5zm1.525.775v7.05h1.5v-7.05h-1.5zm0 7.05c0 .847-.499 1.225-1 1.225v1.5c1.448 0 2.5-1.172 2.5-2.725h-1.5zm-1 1.225c-.052 0-.181-.019-.426-.082-.232-.06-.49-.138-.799-.226-.574-.165-1.316-.367-1.975-.367v1.5c.416 0 .961.136 1.561.308.28.08.58.171.839.238.246.063.539.129.8.129v-1.5zm-3.2-.675c-.745 0-1.519.163-2.118.661-.623.52-.932 1.3-.932 2.264h1.5c0-.635.191-.943.392-1.111.227-.19.602-.314 1.158-.314v-1.5zm-3.05 2.925V45.4h1.5V33.05h-1.5zm0 12.35c0 1.048-.192 1.363-.425 1.527-.149.105-.395.205-.823.274-.425.07-.978.099-1.702.099v1.5c.75 0 1.398-.03 1.942-.118.543-.088 1.038-.242 1.445-.528.879-.617 1.063-1.627 1.063-2.754h-1.5zm-2.95 1.9h-2.275v1.5h2.275v-1.5zm-2.275 0c-.744 0-1.31-.03-1.745-.099-.436-.07-.686-.17-.835-.275-.232-.162-.42-.472-.42-1.526h-1.5c0 1.121.174 2.136 1.061 2.756.41.286.909.439 1.459.526.552.088 1.211.118 1.98.118v-1.5zM229.85 26l.733-.158-.002-.01-.003-.009-.728.177zm9.625-3.325l-.75.029.001.02.002.022.747-.071zm1.4 14.725l.748-.042v-.015l-.002-.014-.746.071zm.2 3.55l.748-.042-.748.042zm.75.65v.75h.702l.046-.701-.748-.049zm.275-4.2l-.748-.06-.001.011.749.049zm1.2-14.725l.747.06.003-.03v-.03h-.75zm9.825 2.475l-.729-.177-.003.01-.002.01.734.157zm-4.425 20.7l.733.16v-.003l-.733-.157zm-15.35 9.6l-.749-.052v.003l.749.049zm.225-3.225l.748.052v-.01l.001-.01-.749-.032zM240.9 48l.746.07.077-.82h-.823V48zm-6.825-2.35l.733-.157-.733.157zm-3.497-19.827a21.563 21.563 0 01-.356-1.685c-.079-.51-.097-.908-.053-1.205.043-.286.133-.42.226-.495.102-.082.323-.188.805-.188v-1.5c-.682 0-1.286.148-1.748.522-.472.382-.687.91-.766 1.439-.077.518-.034 1.09.053 1.656.089.573.232 1.19.382 1.81l1.457-.354zm.622-3.573h6.775v-1.5H231.2v1.5zm6.775 0c.175 0 .388.07.554.195.17.127.195.233.196.259l1.499-.058c-.024-.624-.399-1.105-.797-1.403a2.48 2.48 0 00-1.452-.493v1.5zm.753.496l1.4 14.725 1.493-.142-1.4-14.725-1.493.142zm1.398 14.696l.2 3.55 1.497-.084-.2-3.55-1.497.084zm.2 3.55c.005.098.011.228.025.342.014.111.044.286.136.46a.997.997 0 00.496.457c.193.083.388.099.542.099v-1.5c-.06 0-.024-.009.049.022a.491.491 0 01.268.294c.002.008.001.004-.002-.017a4.205 4.205 0 01-.017-.24l-1.497.083zm1.199 1.358h.3v-1.5h-.3v1.5zm1.048-.701l.275-4.2-1.497-.098-.275 4.2 1.497.098zm.274-4.188l1.2-14.725-1.495-.122-1.2 14.725 1.495.122zm1.203-14.786c0-.013.012-.108.177-.233a.962.962 0 01.548-.192v-1.5c-.524 0-1.05.191-1.453.495-.397.3-.772.793-.772 1.43h1.5zm.725-.425h6.8v-1.5h-6.8v1.5zm6.8 0c.422 0 .642.09.757.172.107.076.193.193.249.402.127.478.041 1.221-.185 2.149l1.457.354c.225-.922.413-2.004.178-2.889-.126-.471-.38-.92-.831-1.24-.443-.314-.998-.448-1.625-.448v1.5zm.816 2.743l-4.425 20.7 1.467.314 4.425-20.7-1.467-.314zm-4.424 20.698c-.967 4.45-2.18 7.166-3.741 8.778-1.52 1.57-3.461 2.181-6.151 2.181v1.5c2.934 0 5.331-.677 7.229-2.638 1.859-1.92 3.145-4.977 4.129-9.503l-1.466-.318zm-9.892 10.959h-2.3v1.5h2.3v-1.5zm-2.3 0c-.744 0-1.176-.11-1.402-.268-.15-.105-.313-.3-.275-.883l-1.497-.098c-.062.942.213 1.722.913 2.21.623.436 1.455.539 2.261.539v-1.5zm-1.677-1.148l.225-3.225-1.497-.104-.225 3.225 1.497.104zm.226-3.244c.02-.466.15-.827.334-1.056.166-.205.411-.352.817-.352v-1.5c-.845 0-1.525.34-1.984.91-.441.547-.636 1.248-.666 1.932l1.499.066zm1.151-1.408h.25v-1.5h-.25v1.5zm.25 0c1.615 0 2.99-.05 3.989-.386.52-.175.988-.443 1.34-.864.355-.426.538-.946.592-1.53l-1.493-.14c-.033.353-.131.565-.251.709-.124.148-.324.288-.667.403-.726.245-1.85.308-3.51.308v1.5zm5.175-3.6h-3.7v1.5h3.7v-1.5zm-3.7 0c-1.159 0-2.178-.76-2.392-1.757l-1.467.314c.387 1.803 2.117 2.943 3.859 2.943v-1.5zm-2.392-1.758l-4.225-19.65-1.467.316 4.225 19.65 1.467-.316z"/><defs><linearGradient id="paint0_linear_214_2" x1="272.5" x2="365.032" y1="12" y2="42.904" gradientUnits="userSpaceOnUse"><stop stop-color="#02C4FB"/><stop offset=".485" stop-color="#EED034"/><stop offset="1" stop-color="#CEBFFF"/></linearGradient><linearGradient id="paint1_linear_214_2" x1="-22.679" x2="253.76" y1="4.545" y2="49.479" gradientUnits="userSpaceOnUse"><stop stop-color="#02C4FB"/><stop offset=".501" stop-color="#FD3DFF"/><stop offset="1" stop-color="#CCC4FF"/></linearGradient></defs></svg>
                                </span>
                            </div>
                            
                            <div class="promotional-discount">
                                <figure>
                                    <img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/anniversary-40.webp' ); ?>" alt="anniversary 40% off" />
                                </figure>
                            </div>

                            <div class="promotional-counter">
                                <div id="mailmint__countdown" class="mailmint__countdown">
                                    <ul>
                                        <li><span id="mailmint__days">00</span>days</li>
                                        <li><span id="mailmint__hours">00</span>Hours</li>
                                        <li><span id="mailmint__mins">00</span>Mins</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="get-plugin-btn">
                                <a href="<?php echo esc_url('https://getwpfunnels.com/email-marketing-automation-mail-mint/?utm_source=notification-banner-cta&utm_medium=mm-plugin-dashboard&utm_campaign=wpf-anniversary-2023&utm_id=anniversary-wpf-2023#price'); ?>" target="_blank">
                                Flat <span>40%</span> OFF
                                </a>
                            </div>
                        </div>

                        <figure class="banner-right-image">
                            <img src="<?php echo esc_url( MRM_DIR_URL.'admin/assets/images/right-side-image.webp' ); ?>" alt="right-side-image" />
                        </figure>
                    </div>

                    <button class="close-promotional-banner" type="button" aria-label="close banner">
                        <svg width="12" height="13" fill="none" viewBox="0 0 12 13" xmlns="http://www.w3.org/2000/svg"><path stroke="#7A8B9A" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 1.97L1 11.96m0-9.99l10 9.99"/></svg>
                    </button>

				</div>
				<!-- /.mailmint-promotional-banner -->

				<script>
                    if(document.getElementById("mailmint__countdown")) {
						const second = 1000,
						minute = second * 60,
						hour = minute * 60,
						day = hour * 24;

						//remove this if you don't need it
						let today = new Date(),
							dd = String(today.getDate()).padStart(2, "0"),
							mm = String(today.getMonth() + 1).padStart(2, "0"),
							yyyy = today.getFullYear(),
							nextYear = yyyy + 1,
							dayMonth = "11/15/", //--- month/day----
							launching = dayMonth + yyyy;

						today = mm + "/" + dd + "/" + yyyy;
						if (today > launching) {
							launching = dayMonth + nextYear;
						}
						//end

						const countDown = new Date(launching).getTime(),
						vrCounter = setInterval(function() {    

							const now = new Date().getTime(),
								distance = countDown - now;

							let formattedDay = Math.floor(distance / (day)),
								formattedHours = Math.floor((distance % (day)) / (hour)),
								formattedMin =  Math.floor((distance % (hour)) / (minute));

							document.getElementById("mailmint__days").innerText = formattedDay.toString().length > 1 ? formattedDay : '0'+formattedDay.toString(),
							document.getElementById("mailmint__hours").innerText = formattedHours.toString().length > 1 ? formattedHours : '0'+formattedHours.toString(),
							document.getElementById("mailmint__mins").innerText = formattedMin.toString().length > 1 ? formattedMin : '0'+formattedMin.toString();

							//do something later when date is reached
							if (distance < 0) {
								document.getElementById("mailmint__countdown").style.display = "none";
								clearInterval(vrCounter);
							}
							//seconds
						}, 0);

					}
                </script>
                <!-- /.mailmint-promotional-banner -->

				<?php
			}
		}
    }
}
