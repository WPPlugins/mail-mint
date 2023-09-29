<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/Internal/FomrBuilder
 */

namespace Mint\MRM\Internal\FormBuilder;

use MailMint\App\Internal\FormBuilder\Storage;
use Mint\App\Internal\FormBuilder\MintFormBlock;
use Mint\MRM\DataBase\Models\FormModel;
use Mint\MRM\Internal\ShortCode\ContactForm;
use MRM\Common\MrmCommon;


/**
 * MRM Form Builder Helper class.
 *
 * @since 1.0.0
 * @internal
 */
class FormBuilderHelper {

	/**
	 * Flag to track whether a filter has been applied.
	 *
	 * @var bool $filter_applied True if the filter has been applied, false otherwise.
	 * @since 1.5.7
	 */
	private $filter_applied = false;

	/**
	 * Call construct
	 * Call All class for form builder
	 *
	 * @since 5.0.0
	 * @internal
	 */
	public function __construct() {
		$form_block = MintFormBlock::get_instance();
		$form_block->init();

		Storage::get_instance();
		add_action( 'admin_enqueue_scripts', array( $this, 'mrm_block_editor_init' ) );
		if ( !is_admin() ) {
			add_filter( 'the_content', array( $this, 'mrm_render_form_all_sites' ) );
		}
		add_action( 'init', array( $this, 'mint_form_builder_preview' ) );
	}
	/**
	 * Run For builder in specified page
	 *
	 * @param string $hook get Cusrrent page .
	 * @return void
	 */
	public function mrm_block_editor_init( $hook ) {
		global $current_screen;

		if ( 'toplevel_page_mrm-admin' !== $hook ) {
			return;
		}

		$script_handle     = 'mrm-form-builder-scripts';
		$script_path       = 'build/index.js';
		$script_asset_path = dirname( __FILE__ ) . '/build/index.asset.php';

		$script_asset = file_exists( $script_asset_path ) ? require $script_asset_path : array('dependencies' => array() ); //phpcs:ignore
		$script_url   = plugins_url( $script_path, __FILE__ );
		$version      = isset( $script_asset['version'] ) ? $script_asset['version'] : '';
		wp_enqueue_script( $script_handle, $script_url, $script_asset['dependencies'], $version ); //phpcs:ignore

		$settings = $this->get_block_editor_settings();
		wp_add_inline_script( $script_handle, 'window.getmrmsetting = ' . wp_json_encode( $settings ) . ';' );
		wp_add_inline_script( $script_handle, 'window.mint_general_fields = ' . wp_json_encode( MrmCommon::get_contact_general_fields() ) . ';' );
		wp_localize_script(
			$script_handle,
			'MRM_Vars_Form',
			array(
				'admin_email'                    => get_option( 'admin_email' ),
				'is_mailmint_pro_license_active' => MrmCommon::is_mailmint_pro_license_active(),
			)
		);
		wp_add_inline_script(
			'wp-blocks',
			'wp.blocks.unstable__bootstrapServerSideBlockDefinitions(' . wp_json_encode( get_block_editor_server_block_settings() ) . ');'
		);

		wp_enqueue_script( 'wp-format-library' );
		wp_enqueue_style( 'wp-format-library' );

		wp_enqueue_style('mrm-form-builder-styles', //phpcs:ignore
			plugins_url( 'build/index.css', __FILE__ ), //phpcs:ignore
			array( 'wp-edit-blocks' ) //phpcs:ignore
		);
	}

	/**
	 * Get Block editor Setting
	 */
	public function get_block_editor_settings() {
		$theme_color = $this->get_palette_theme_color();

		$allowed_blocks_for_editor = array(
			'core/paragraph',
			'core/heading',
			'core/image',
			'core/media-text',
			'core/columns',
			'core/html',
			'core/spacer',
			'core/subhead',
			'core/group',
			'core/column',
			'core/cover',
			'mrmformfield/email-field-block',
			'mrmformfield/first-name-block',
			'mrmformfield/last-name-block',
			'mrmformfield/mrm-button-block',
			'mrmformfield/country-block',
			'mrmformfield/privacy-policy-block',
		);

		$allowed_blocks = apply_filters( 'mailmint_add_form_builder_blocks_support', $allowed_blocks_for_editor );

		$settings      = array(
			'disableCustomColors'         => get_theme_support( 'disable-custom-colors' ),
			'disableCustomFontSizes'      => get_theme_support( 'disable-custom-font-sizes' ),
			'allowedBlockTypes'           => $allowed_blocks,
			'isRTL'                       => is_rtl(),
			'__experimentalBlockPatterns' => array(),
			'__experimentalFeatures'      => array(
				'appearanceTools' => true,
				'border'          => array(
					'color'  => false,
					'radius' => true,
					'style'  => true,
					'width'  => false,
				),
				'color'           => array(
					'background'       => true,
					'customDuotone'    => false,
					'defaultGradients' => false,
					'defaultPalette'   => false,
					'duotone'          => array(),
					'gradients'        => array(),
					'link'             => false,
					'palette'          => array(
						'theme' => $theme_color['colors'],
					),
					'text'             => true,
				),
				'spacing'         => array(
					'blockGap' => null,
					'margin'   => true,
				),
				'typography'      => array(
					'dropCap'        => false,
					'fontStyle'      => true,
					'fontWeight'     => true,
					'letterSpacing'  => true,
					'textDecoration' => true,
					'textTransform'  => true,
					'fontSize'       => true,
				),
			),
			'disableCustomGradients'      => true,
			'enableCustomLineHeight'      => get_theme_support( 'custom-line-height' ),
			'enableCustomSpacing'         => get_theme_support( 'custom-spacing' ),
			'enableCustomUnits'           => false,
			'keepCaretInsideBlock'        => true,
		);
		$color_palette = current( (array) get_theme_support( 'editor-color-palette' ) );
		if ( false !== $color_palette ) {
			$settings['colors'] = $color_palette;
		} else {
			$settings['colors'] = array();
		}

		if ( $theme_color['font_sizes'] ) {
			$settings['fontSizes'] = $theme_color['font_sizes'];
		} else {
			$settings['fontSizes'] = array();
		}

		return $settings;
	}

	/**
	 * Get Block editor Setting
	 */
	public static function get_palette_theme_color() {
		static $color;
		if ( ! $color ) {
			list($color_palette) = get_theme_support( 'editor-color-palette' );

			if ( empty( $color_palette ) || ! is_array( $color_palette ) || count( $color_palette ) < 2 ) {
				$color_palette = array(
					array(
						'name'  => __( 'Black', 'mrm' ),
						'slug'  => 'black',
						'color' => '#000000',
					),
					array(
						'name'  => __( 'Cyan bluish gray', 'mrm' ),
						'slug'  => 'cyan-bluish-gray',
						'color' => '#abb8c3',
					),
					array(
						'name'  => __( 'White', 'mrm' ),
						'slug'  => 'white',
						'color' => '#ffffff',
					),
					array(
						'name'  => __( 'Pale pink', 'mrm' ),
						'slug'  => 'pale-pink',
						'color' => '#f78da7',
					),
					array(
						'name'  => __( 'Luminous vivid orange', 'mrm' ),
						'slug'  => 'luminous-vivid-orange',
						'color' => '#ff6900',
					),
					array(
						'name'  => __( 'Luminous vivid amber', 'mrm' ),
						'slug'  => 'luminous-vivid-amber',
						'color' => '#fcb900',
					),
					array(
						'name'  => __( 'Light green cyan', 'mrm' ),
						'slug'  => 'light-green-cyan',
						'color' => '#7bdcb5',
					),
					array(
						'name'  => __( 'Vivid green cyan', 'mrm' ),
						'slug'  => 'vivid-green-cyan',
						'color' => '#00d084',
					),
					array(
						'name'  => __( 'Pale cyan blue', 'mrm' ),
						'slug'  => 'pale-cyan-blue',
						'color' => '#8ed1fc',
					),
					array(
						'name'  => __( 'Vivid cyan blue', 'mrm' ),
						'slug'  => 'vivid-cyan-blue',
						'color' => '#0693e3',
					),
					array(
						'name'  => __( 'Vivid purple', 'mrm' ),
						'slug'  => 'vivid-purple',
						'color' => '#9b51e0',
					),
				);
			}

			list($font_sizes) = (array) get_theme_support( 'editor-font-sizes' );

			if ( empty( $font_sizes ) ) {
				$font_sizes = array(
					array(
						'name'      => __( 'Small', 'mrm' ),
						'shortName' => 'S',
						'size'      => 14,
						'slug'      => 'small',
					),
					array(
						'name'      => __( 'Medium', 'mrm' ),
						'shortName' => 'M',
						'size'      => 18,
						'slug'      => 'medium',
					),
					array(
						'name'      => __( 'Large', 'mrm' ),
						'shortName' => 'L',
						'size'      => 24,
						'slug'      => 'large',
					),
					array(
						'name'      => __( 'Larger', 'mrm' ),
						'shortName' => 'XL',
						'size'      => 32,
						'slug'      => 'larger',
					),
				);
			}

			$color = apply_filters(
				'mrm_theme_plate_color',
				array(
					'colors'     => (array) $color_palette,
					'font_sizes' => (array) $font_sizes,
				)
			);
		}

		return $color;
	}


	/**
	 * Placement the Form in content.
	 *
	 * @param string $content All content in the page.
	 * @return string
	 */
	public function mrm_render_form_all_sites( $content ) {
		if ( $this->filter_applied ) {
			return $content;
		}
		global $post;
		$form_display = '';
		$forms        = FormModel::get_all_form_position();
		// Check if this is the blog page.
		if ( is_home() && is_front_page() ) {
			foreach ( $forms['data'] as $data ) {
				$form_data      = isset( $data['form_position'] ) ? maybe_unserialize( $data['form_position'] ) : array();
				$form_placement = json_decode( $form_data );
				$form_pages     = (array) $form_placement->pages;

				$display_on_homepage = isset( $form_pages['homepage'] ) ? $form_pages['homepage'] : false;
				if ( $display_on_homepage ) {
					$this->filter_applied = true;
					$contact_form         = new ContactForm();
					$form_display        .= $contact_form->render_content( $data['id'] );
				}
			}
		} elseif ( is_home() && !is_front_page() ) {
			foreach ( $forms['data'] as $data ) {
				$form_data      = isset( $data['form_position'] ) ? maybe_unserialize( $data['form_position'] ) : array();
				$form_placement = json_decode( $form_data );
				$form_pages     = (array) $form_placement->pages;

				$contact_form  = new ContactForm();
				$posts_page_id = get_option( 'page_for_posts' );

				if ( ! empty( $form_pages['selected'] ) || ! $form_pages['all'] ) {
					foreach ( $form_pages['selected'] as $item ) {
						if ( $item->value === $posts_page_id ) {
							$this->filter_applied = true;
							$form_display        .= $contact_form->render_content( $data['id'] );
						}
					}
				} else {
					$this->filter_applied = true;
					$form_display        .= $contact_form->render_content( $data['id'] );
				}
			}
		} elseif ( !is_home() && is_front_page() ) {
			foreach ( $forms['data'] as $data ) {
				$form_data      = isset( $data['form_position'] ) ? maybe_unserialize( $data['form_position'] ) : array();
				$form_placement = json_decode( $form_data );
				$form_pages     = (array) $form_placement->pages;

				$display_on_homepage = isset( $form_pages['homepage'] ) ? $form_pages['homepage'] : false;

				$contact_form = new ContactForm();
				$page_id      = get_option( 'page_on_front' );
				if ( ! empty( $form_pages['selected'] ) ) {
					foreach ( $form_pages['selected'] as $item ) {
						if ( $item->value === $page_id ) {
							$this->filter_applied = true;
							$form_display        .= $contact_form->render_content( $data['id'] );
						} else {
							if ( $display_on_homepage ) {
								$this->filter_applied = true;
								$form_display        .= $contact_form->render_content( $data['id'] );
							}
						}
					}
				} elseif ( empty( $form_pages['selected'] ) && $form_pages['all'] ) {
					$this->filter_applied = true;
					$form_display        .= $contact_form->render_content( $data['id'] );
				} else {
					if ( $display_on_homepage ) {
						$this->filter_applied = true;
						$form_display        .= $contact_form->render_content( $data['id'] );
						$content             .= $form_display;
					}
				}
			}
		} else {
			foreach ( $forms['data'] as $data ) {
				if ( !empty( $data['form_position'] ) ) {
					$form_data      = isset( $data['form_position'] ) ? maybe_unserialize( $data['form_position'] ) : array();
					$form_placement = json_decode( $form_data );

					$form_pages = (array) $form_placement->pages;

					$form_post    = (array) $form_placement->post;
					$form_product = (array) $form_placement->product;
					if ( $this->_is_page( $post ) ) {
						if ( isset( $form_pages ) && $form_pages['all'] ) {
							$form_display .= $this->form_page_placement( $post, $form_pages, $data );
						} elseif ( !empty( $form_pages['selected'] ) ) {
							$form_display .= $this->form_page_placement( $post, $form_pages, $data );
						}
					}
					if ( $this->_is_post( $post ) ) {
						if ( isset( $form_post ) && $form_post['all'] ) {
							$form_display .= $this->form_post_placement( $post, $form_post, $data );
						} elseif ( !empty( $form_post['selected'] ) ) {
							$form_display .= $this->form_post_placement( $post, $form_post, $data );
						}
					}
					if ( $this->_is_product( $post ) ) {
						if ( isset( $form_product ) && $form_product['all'] ) {
							$form_display .= $this->form_product_page_placement( $post, $form_product, $data );
						} elseif ( !empty( $form_product['selected'] ) ) {
							$form_display .= $this->form_product_page_placement( $post, $form_product, $data );
						}
					}
				}
			}
		}
		$content .= $form_display;
		return $content;
	}

	/**
	 * Placement the form in when page.
	 *
	 * @param object $post Post object.
	 * @param array  $form_placement Form place data.
	 * @param array  $data form placement Data.
	 * @return string|void|null
	 */
	public function form_page_placement( $post, $form_placement, $data ) {
		if ( !empty( $form_placement['all'] ) && $form_placement['all'] ) {
			$is_page = $this->_is_page( $post );
			if ( $is_page ) {
				$contact_form = new ContactForm();
				return $contact_form->render_content( $data['id'] );
			}
		} else {
			$selected = (array) $form_placement['selected'];
			return $this->render_selected( $selected, $post, $data );
		}
	}
	/**
	 * Placement the form in when post.
	 *
	 * @param object $post Post object.
	 * @param array  $form_placement Form place data.
	 * @param array  $data form placement Data.
	 * @return string|void|null
	 */
	public function form_post_placement( $post, $form_placement, $data ) {
		if ( !empty( $form_placement['all'] ) && $form_placement['all'] ) {
			$is_post = $this->_is_post( $post );
			if ( $is_post ) {
				$contact_form = new ContactForm();
				return $contact_form->render_content( $data['id'] );
			}
		} else {
			$selected = (array) $form_placement['selected'];
			return $this->render_selected( $selected, $post, $data );
		}
	}
	/**
	 * Placement the form in when product page.
	 *
	 * @param object $post Post object.
	 * @param array  $form_placement Form place data.
	 * @param array  $data form placement Data.
	 * @return string|void|null
	 */
	public function form_product_page_placement( $post, $form_placement, $data ) {
		if ( !empty( $form_placement['all'] ) && $form_placement['all'] ) {
			$is_product = $this->_is_product( $post );
			if ( $is_product ) {
				$contact_form = new ContactForm();
				return $contact_form->render_content( $data['id'] );
			}
		} else {
			$selected = (array) $form_placement['selected'];
			return $this->render_selected( $selected, $post, $data );
		}
	}

	/**
	 * Return Post type  is page.
	 *
	 * @param object $post Global post data .
	 * @return bool
	 */
	public function _is_page( $post ) { //phpcs:ignore
		if ( 'page' === get_post_type( $post->ID ) ) { //phpcs:ignore
			return true;
		}
		return false;
	}

	/**
	 * Return Post type  is Post.
	 *
	 * @param object $post Global post Data.
	 * @return bool
	 */
	public function _is_post( $post ) { //phpcs:ignore
		if ( 'post' === get_post_type( $post->ID ) ) { //phpcs:ignore
			return true;
		}
		return false;
	}

	/**
	 * Return Post type  is Product.
	 *
	 * @param object $post Global post Data.
	 * @return bool
	 */
	public function _is_product( $post ) { //phpcs:ignore
		if ( 'product' === get_post_type( $post->ID ) ) { //phpcs:ignore
			return true;
		}
		return false;
	}

	/**
	 * Render When Selected
	 *
	 * @param array  $selected Selected Data.
	 * @param object $post Global post data.
	 * @param array  $data from builder setting.
	 * @return string|void
	 */
	public function render_selected( $selected, $post, $data ) {
		foreach ( $selected as $select ) {
			$get_selected[] = $select->value;
		}
		if ( in_array( $post->ID, $get_selected ) ) { //phpcs:ignore
			return do_shortcode( '[mintmrm id="' . $data['id'] . '"]' );
		}
	}


	/**
	 * Form Preview in Admin section.
	 *
	 * @return void
	 */
	public function mint_form_builder_preview() {
		$get = MrmCommon::get_sanitized_get_post();
		if ( isset( $get[ 'get' ]['mint_preview_page'], $get[ 'get' ]['form_preview'] ) && 'mint_form_preview' === $get[ 'get' ]['mint_preview_page'] && $get[ 'get' ]['form_preview'] ) {
			$this->register_form_page_preview_post_type();
			add_filter( 'show_admin_bar', '__return_false' );
		}
	}

	/**
	 * Register Post type for Mint Form Preview
	 *
	 * @return void
	 */
	public function register_form_page_preview_post_type() {
		$post_type = 'mint_preview_page';
		$args      = array(
			'labels'              => array(
				'name'          => __( 'Mint mail Page ', 'mrm' ),
				'singular_name' => __( 'Mint mail Page', 'mrm' ),
			),
			'public'              => true,
			'has_archive'         => false,
			'show_ui'             => false,
			'show_in_menu'        => false,
			'rewrite'             => false,
			'show_in_nav_menus'   => false,
			'can_export'          => false,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
		);
		register_post_type( $post_type, $args );

		$pages = get_posts(
			array(
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post_type'      => 'mint_preview_page',
			)
		);
		if ( empty( $pages ) ) {
			wp_insert_post(
				array(
					'post_status'  => 'publish',
					'post_type'    => 'mint_preview_page',
					'post_author'  => 1,
					'post_content' => '[mintmail_preview_page]',
					'post_title'   => __( 'Mintmail Preview Page', 'mrm' ),
					'post_name'    => 'mint_form_preview',
				)
			);
		}
	}
}
