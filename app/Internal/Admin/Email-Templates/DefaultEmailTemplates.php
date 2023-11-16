<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@getwpfunnels.com]
 * @create date 2022-08-09 11:03:17
 * @modify date 2022-08-09 11:03:17
 * @package /app/Internal/Admin/EmailTemplates
 */

namespace Mint\MRM\Internal\Admin\EmailTemplates;

/**
 * Helper class for email templates
 *
 * @package /app/Internal/Admin/EmailTemplates
 * @since 1.0.0
 */
class DefaultEmailTemplates {

	/**
	 * Get default email templates
	 *
	 * @return array[]
	 *
	 * @since 1.0.0
	 */
	public static function get_default_templates() {
		$image_path = plugins_url( 'images', __FILE__ ) . '/';
		$pinterest  = 'pinterest.png';
		$instagram  = 'instagram.png';
		$facebook   = 'facebook.png';
		$twitter    = 'twitter.png';

		return apply_filters(
			'mail_mint_email_templates',
			array(

                array(
                    'id'              => 1,
                    'is_pro'          => false,
                    'emailCategories' => ['Selling Products'],
                    'industry'        => ['Fashion & Jewelry'],
                    'title'           => 'Product Suggestion',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F4F5FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 20px 0px',
                                                'src' => $image_path . 'your-logo.png',
                                                'width' => '100%',
                                                'href' => '#',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#74CAE3',
                                                'background-position' => 'center center',
                                                'mode' => 'fluid-height',
                                                'padding' => '48px 20px 48px 20px',
                                                'vertical-align' => 'top',
                                                'background-url' => '',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'See Something you like?',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'padding' => '0px 0px 20px 0px',
                                                        'align' => 'center',
                                                        'color' => '#0E1D3F',
                                                        'font-size' => '36px',
                                                        'line-height' => '1',
                                                        'font-weight' => '700',
                                                        'font-family' => 'Lato',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => "Hi there, we noticed you were browsing our site but haven't checked out yet.<div><br><div><span style=\"word-spacing: normal;\">Feel free to contact us if you have any questions about our products</span></div></div>",
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'background-color' => '#414141',
                                                        'color' => '#0E1D3F',
                                                        'font-weight' => '400',
                                                        'border-radius' => '3px',
                                                        'padding' => '0px 20px 0px 20px',
                                                        'inner-padding' => '10px 25px 10px 25px',
                                                        'line-height' => '1.75',
                                                        'target' => '_blank',
                                                        'vertical-align' => 'middle',
                                                        'border' => 'none',
                                                        'text-align' => 'center',
                                                        'href' => '#',
                                                        'font-size' => '16px',
                                                        'font-family' => 'Lato',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                2 => [
                                                    'type' => 'button',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'Shop Now',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'background-color' => '#0E1D3F',
                                                        'color' => '#ffffff',
                                                        'font-size' => '15px',
                                                        'font-weight' => '700',
                                                        'border-radius' => '100px',
                                                        'padding' => '25px 0px 0px 0px',
                                                        'inner-padding' => '17px 35px 17px 35px',
                                                        'line-height' => '1',
                                                        'target' => '_blank',
                                                        'vertical-align' => 'middle',
                                                        'border' => 'none',
                                                        'text-align' => 'center',
                                                        'href' => '#',
                                                        'font-family' => 'Lato',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '20px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '20px 20px 20px 20px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => '50%',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_image',
                                                            'data' => [
                                                                'value' => [
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'height' => 'auto',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'src' => $image_path . 'eugen-left.png',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => '50%',
                                                        'padding' => '40px 0px 40px 20px',
                                                        'vertical-align' => 'middle',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Multicolored Shawl',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0 0px 0',
                                                                'align' => 'left',
                                                                'font-family' => 'Lato',
                                                                'font-size' => '22px',
                                                                'font-weight' => '700',
                                                                'line-height' => '1.45',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => '$99.00',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '6px 0 0 0',
                                                                'align' => 'left',
                                                                'font-family' => 'Lato',
                                                                'font-size' => '34px',
                                                                'font-weight' => '800',
                                                                'line-height' => '1',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Shop Now',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'left',
                                                                'font-family' => 'Lato',
                                                                'background-color' => '#0E1D3F',
                                                                'color' => '#ffffff',
                                                                'font-weight' => '700',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '18px 0px 0 0',
                                                                'inner-padding' => '12px 25px 12px 25px',
                                                                'font-size' => '14px',
                                                                'line-height' => '1.05',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => 'normal',
                                                                'href' => '#',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => [
                                                        0 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $pinterest,
                                                            'content' => '',
                                                        ],
                                                        1 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $facebook,
                                                            'content' => '',
                                                        ],
                                                        2 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $instagram,
                                                            'content' => '',
                                                        ],
                                                        3 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $twitter,
                                                            'content' => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'border-radius' => '3px',
                                                'padding' => '36px 25px 36px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '22px',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '36px 25px 12px 25px',
                                                'align' => 'center',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                                'line-height' => '1.47',
                                                'font-size' => '15px',
                                                'font-family' => 'Lato',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '10px 35px 10px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Lato',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/product-suggestion.png',
                ),
				array(
					'id'              => 2,
					'is_pro'          => true,
                    'emailCategories' => ['Selling Products'],
                    'industry'        => ['Business & Finance'],
					'title'           => 'Product Offer',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/product-offer.png',
				),

                array(
                    'id'              => 3,
                    'is_pro'          => false,
                    'emailCategories' => ['Educate & Inform'],
                    'industry'        => ['E-commerce & Retail'],
                    'title'           => 'Order Received',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F4F5FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 20px 0px',
                                                'src' => $image_path . 'your-logo.png',
                                                'width' => '100%',
                                                'href' => '#',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#74CAE3',
                                                'background-position' => 'center center',
                                                'mode' => 'fluid-height',
                                                'padding' => '80px 30px 80px 30px',
                                                'vertical-align' => 'top',
                                                'background-url' => $image_path . 'thank-you-bg.png',
                                                'background-width' => '',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'That was Mail Mint',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'padding' => '0px 0px 10px 0px',
                                                        'align' => 'center',
                                                        'color' => '#ffff',
                                                        'font-size' => '40px',
                                                        'line-height' => '1.2',
                                                        'font-weight' => '800',
                                                        'font-family' => 'Lato',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'Thanks for using Speed Checkout to place your order with Coffee House on July 14, 2022!',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'background-color' => '#414141',
                                                        'color' => '#FFFFFF',
                                                        'font-weight' => '400',
                                                        'border-radius' => '3px',
                                                        'padding' => '0px 0px 0px 0px',
                                                        'inner-padding' => '10px 25px 10px 25px',
                                                        'line-height' => '1.6',
                                                        'target' => '_blank',
                                                        'vertical-align' => 'middle',
                                                        'border' => 'none',
                                                        'text-align' => 'center',
                                                        'href' => '#',
                                                        'font-size' => '16px',
                                                        'font-family' => 'Lato',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '20px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '40px 30px 40px 30px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => '100%',
                                                        'padding' => '0px 0px 0px 0px',
                                                        'vertical-align' => 'middle',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Hi Jhon Doe,&nbsp;👋',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0 0px 0',
                                                                'align' => 'left',
                                                                'font-family' => 'Lato',
                                                                'font-size' => '24px',
                                                                'font-weight' => '700',
                                                                'line-height' => '1.45',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Thanks for using Speed. You’ll get an order confirmation from Coffee House shortly with your full receipt.',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '6px 0px 0 0',
                                                                'align' => 'left',
                                                                'font-family' => 'Lato',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.6',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'View your order on speed.co',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Lato',
                                                                'background-color' => '#612EAB',
                                                                'color' => '#ffffff',
                                                                'font-weight' => '700',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '15px 0px 0 0',
                                                                'inner-padding' => '17px 35px 17px 35px',
                                                                'font-size' => '14px',
                                                                'line-height' => '1.05',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => 'normal',
                                                                'href' => '#',
                                                                'container-background-color' => '',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => [
                                                        0 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $pinterest,
                                                            'content' => '',
                                                        ],
                                                        1 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $facebook,
                                                            'content' => '',
                                                        ],
                                                        2 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $instagram,
                                                            'content' => '',
                                                        ],
                                                        3 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $twitter,
                                                            'content' => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'border-radius' => '3px',
                                                'padding' => '36px 25px 36px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '22px',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '36px 25px 12px 25px',
                                                'align' => 'center',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                                'line-height' => '1.47',
                                                'font-size' => '15px',
                                                'font-family' => 'Lato',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '10px 35px 10px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Lato',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/order-received.jpeg',
                ),
				array(
					'id'              => 4,
					'is_pro'          => true,
                    'emailCategories' => ['Announcement'],
                    'industry'        => ['Business & Finance'],
					'title'           => 'Coming Soon!',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/coming-soon.png',
				),
				array(
					'id'              => 5,
					'is_pro'          => true,
                    'emailCategories' => ['Welcome'],
                    'industry'        => ['Business & Finance'],
					'title'           => 'Welcome Email-Skin Care!',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/congratulate.png',
				),
				array(
					'id'              => 6,
					'is_pro'          => false,
                    'emailCategories' => ['Welcome'],
                    'industry'        => ['Business & Finance'],
					'title'           => 'Welcome Email',
					'json_content'    => [
						'subject' => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content' => [
							'type' => 'page',
							'data' => [
								'value' => [
									'breakpoint' => '480px',
									'headAttributes' => '',
									'font-size' => '14px',
									'line-height' => '1.7',
									'headStyles' => [
									],
									'fonts' => [
									],
									'responsive' => true,
									'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
									'text-color' => '#000000',
								],
							],
							'attributes' => [
								'background-color' => '#ececec',
								'width' => '600px',
								'css-class' => 'mjml-body',
							],
							'children' => [
								0 => [
									'type' => 'advanced_wrapper',
									'data' => [
										'value' => [
										],
									],
									'attributes' => [
										'background-color' => '#F4F5FB',
										'padding' => '24px 24px 40px 24px',
										'border' => 'none',
										'direction' => 'ltr',
										'text-align' => 'center',
									],
									'children' => [
										0 => [
											'type' => 'advanced_image',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'height' => 'auto',
												'padding' => '0px 0px 20px 0px',
												'src' => $image_path . 'your-logo.png',
												'width' => '100%',
												'href' => '#',
											],
											'children' => [
											],
										],
										1 => [
											'type' => 'advanced_hero',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'background-color' => '#fff',
												'background-position' => 'center center',
												'mode' => 'fluid-height',
												'padding' => '40px 30px 45px 30px',
												'vertical-align' => 'top',
												'background-url' => '',
											],
											'children' => [
												0 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'Welcome to Boom',
														],
													],
													'attributes' => [
														'padding' => '0px 0px 10px 0px',
														'align' => 'center',
														'color' => '#0E1D3F',
														'font-size' => '30px',
														'line-height' => '1.2',
														'font-weight' => '700',
														'font-family' => 'Lato',
													],
													'children' => [
													],
												],
												1 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'Here are the details for your new Boom workspace, along with some tips to get started.',
														],
													],
													'attributes' => [
														'align' => 'center',
														'background-color' => '#414141',
														'color' => '#878792',
														'font-weight' => '400',
														'border-radius' => '3px',
														'padding' => '0px 0px 0px 0px',
														'inner-padding' => '10px 25px 10px 25px',
														'line-height' => '1.75',
														'target' => '_blank',
														'vertical-align' => 'middle',
														'border' => 'none',
														'text-align' => 'center',
														'href' => '#',
														'font-size' => '16px',
														'font-family' => 'Lato',
													],
													'children' => [
													],
												],
												2 => [
													'type' => 'advanced_image',
													'data' => [
														'value' => [
														],
													],
													'attributes' => [
														'align' => 'center',
														'height' => 'auto',
														'padding' => '32px 0px 0px 0px',
														'src' => $image_path . 'welcome-boom.png',
													],
													'children' => [
													],
												],
											],
										],
										2 => [
											'type' => 'advanced_spacer',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'height' => '20px',
												'padding' => '   ',
											],
											'children' => [
											],
										],
										3 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '40px 40px 20px 40px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => 'none',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'data' => [
														'value' => [
														],
													],
													'attributes' => [
														'background-color' => '#ffffff',
														'padding' => '0px 0px 0px 0px',
														'border' => 'none',
														'vertical-align' => 'top',
													],
													'children' => [
														0 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Tips for Getting Started',
																],
															],
															'attributes' => [
																'padding' => '10px 0px 10px 0px',
																'align' => 'center',
																'font-family' => 'Arial',
																'font-size' => '26px',
																'font-weight' => '700',
																'line-height' => '1',
																'letter-spacing' => 'normal',
																'color' => '#000000',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										4 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '0px 20px 40px 20px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => '',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '20%',
														'padding' => '0px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_image',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'height' => 'auto',
																'padding' => '0px 0px 0px 0px',
																'src' => $image_path . 'invite.png',
																'width' => '70px',
															],
															'children' => [
															],
														],
													],
												],
												1 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '80%',
														'padding' => '10px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Invite teammates',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 5px 25px',
																'align' => 'left',
																'font-family' => 'Lato',
																'font-size' => '18px',
																'font-weight' => '700',
																'line-height' => '1.2',
																'letter-spacing' => 'normal',
																'color' => '#000000',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Boom is made for teams. <a href="#" target="_blank" style="text-decoration: underline;"><font color="#0064ff">Invite people</font></a> to work and communicate effortlessly.',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 10px 25px',
																'align' => 'left',
																'font-family' => 'Arial',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.6',
																'letter-spacing' => 'normal',
																'color' => '#878792',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										5 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => '#C9CCCF',
												'padding' => '1px 40px 1px 40px',
												'container-background-color' => '#ffffff',
											],
											'children' => [
											],
										],
										6 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => 'EBEBEB',
												'padding' => '0px 40px 0px 40px',
												'container-background-color' => '#fff',
											],
											'children' => [
											],
										],
										7 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '40px 20px 40px 20px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => '',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '20%',
														'padding' => '0px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_image',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'height' => 'auto',
																'padding' => '0px 0px 0px 0px',
																'src' => $image_path . 'corona.png',
																'width' => '70px',
															],
															'children' => [
															],
														],
													],
												],
												1 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '80%',
														'padding' => '10px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Create Channels',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 5px 25px',
																'align' => 'left',
																'font-family' => 'Lato',
																'font-size' => '18px',
																'font-weight' => '700',
																'line-height' => '1.2',
																'letter-spacing' => 'normal',
																'color' => '#000000',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => '<a href="#" target="_blank" style="color: inherit; text-decoration: underline;"><font color="#0064ff">Keep work in channels</font>.</a> space for everything related to the project or team.',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 10px 25px',
																'align' => 'left',
																'font-family' => 'Arial',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.6',
																'letter-spacing' => 'normal',
																'color' => '#878792',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										8 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => '#EBEBEB',
												'padding' => '1px 40px 1px 40px',
												'container-background-color' => '#ffffff',
											],
											'children' => [
											],
										],
										9 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => 'EBEBEB',
												'padding' => '1px 40px 0px 40px',
												'container-background-color' => '#fff',
											],
											'children' => [
											],
										],
										10 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '40px 20px 50px 20px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => '',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '20%',
														'padding' => '0px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_image',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'height' => 'auto',
																'padding' => '0px 0px 0px 0px',
																'src' => $image_path . 'download.png',
																'width' => '70px',
															],
															'children' => [
															],
														],
													],
												],
												1 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '80%',
														'padding' => '10px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Download Boom',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 5px 25px',
																'align' => 'left',
																'font-family' => 'Lato',
																'font-size' => '18px',
																'font-weight' => '700',
																'line-height' => '1.2',
																'letter-spacing' => 'normal',
																'color' => '#000000',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'For the best experience with Boom, <a href="#" target="_blank" style="text-decoration: underline;"><font color="#0064ff">download our apps</font></a> for desktops.',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 10px 25px',
																'align' => 'left',
																'font-family' => 'Arial',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.7',
																'letter-spacing' => 'normal',
																'color' => '#878792',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										11 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '0px 0px 20px 0px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => 'none',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => [
															0 => '25%',
															1 => '25%',
															2 => '25%',
															3 => '25%',
														],
														'padding' => '0px 0px 0px 0px',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_button',
															'data' => [
																'value' => [
																	'content' => 'See More Tips',
																],
															],
															'attributes' => [
																'align' => 'center',
																'font-family' => 'Lato',
																'background-color' => '#0064FF',
																'color' => '#ffffff',
																'font-weight' => '600',
																'font-style' => 'normal',
																'border-radius' => '100px',
																'padding' => '0px 0px 40px 0px',
																'inner-padding' => '17px 30px 17px 30px',
																'font-size' => '15px',
																'line-height' => '1.2',
																'target' => '_blank',
																'vertical-align' => 'middle',
																'border' => 'none',
																'text-align' => 'center',
																'letter-spacing' => 'normal',
																'href' => '#',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Have questions or need help? Drop us a note at <a href="#" target="_blank" style="text-decoration: underline;"><font color="#0064ff">boom@gmail.com.</font></a> We’re glad you’re here!',
																],
															],
															'attributes' => [
																'padding' => '0px 30px 10px 30px',
																'align' => 'center',
																'font-family' => 'Arial',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.7',
																'letter-spacing' => 'normal',
																'color' => '#878792',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										12 => [
											'type' => 'advanced_social',
											'data' => [
												'value' => [
													'elements' => [
														0 => [
															'href' => '#',
															'target' => '_blank',
															'src' => $image_path . $pinterest,
															'content' => '',
														],
														1 => [
															'href' => '#',
															'target' => '_blank',
															'src' => $image_path . $facebook,
															'content' => '',
														],
														2 => [
															'href' => '',
															'target' => '_blank',
															'src' => $image_path . $instagram,
															'content' => '',
														],
														3 => [
															'href' => '',
															'target' => '_blank',
															'src' => $image_path . $twitter,
															'content' => '',
														],
													],
												],
											],
											'attributes' => [
												'align' => 'center',
												'color' => '#333333',
												'mode' => 'horizontal',
												'font-size' => '13px',
												'font-weight' => 'normal',
												'border-radius' => '3px',
												'padding' => '36px 25px 36px 25px',
												'inner-padding' => '4px 5px 4px 5px',
												'line-height' => '22px',
												'text-padding' => '4px 4px 4px 0px',
												'icon-padding' => '0px',
												'icon-size' => '40px',
											],
											'children' => [
											],
										],
										13 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => '#E2E3EC',
												'padding' => '0px 0px 0px 0px',
											],
											'children' => [
											],
										],
										14 => [
											'type' => 'advanced_text',
											'data' => [
												'value' => [
													'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
												],
											],
											'attributes' => [
												'padding' => '36px 25px 12px 25px',
												'align' => 'center',
												'color' => 'rgba(135, 135, 146, 1)',
												'line-height' => '1.47',
												'font-size' => '15px',
												'font-family' => 'Lato',
												'font-weight' => '400',
											],
											'children' => [
											],
										],
										15 => [
											'type' => 'advanced_text',
											'data' => [
												'value' => [
													'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
												],
											],
											'attributes' => [
												'padding' => '10px 35px 10px 35px',
												'align' => 'center',
												'font-family' => 'Lato',
												'font-size' => '14px',
												'font-weight' => '400',
												'line-height' => '1.7',
												'letter-spacing' => 'normal',
												'color' => 'rgba(135, 135, 146, 1)',
											],
											'children' => [
											],
										],
									],
								],
							],
						],
					],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/welcome-email.png',
				),
				array(
					'id'              => 7,
					'is_pro'          => false,
                    'emailCategories' => ['Announcement'],
                    'industry'        => ['E-commerce & Retail'],
					'title'           => 'Giveaway!',
					'json_content'    => [
						'subject' => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content' => [
							'type' => 'page',
							'data' => [
								'value' => [
									'breakpoint' => '480px',
									'headAttributes' => '',
									'font-size' => '14px',
									'line-height' => '1.7',
									'headStyles' => [
									],
									'fonts' => [
									],
									'responsive' => true,
									'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
									'text-color' => '#000000',
								],
							],
							'attributes' => [
								'background-color' => '#ececec',
								'width' => '600px',
								'css-class' => 'mjml-body',
							],
							'children' => [
								0 => [
									'type' => 'advanced_wrapper',
									'data' => [
										'value' => [
										],
									],
									'attributes' => [
										'background-color' => '#F4F5FB',
										'padding' => '28px 24px 40px 24px',
										'border' => 'none',
										'direction' => 'ltr',
										'text-align' => 'center',
									],
									'children' => [
										0 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#F4F5FB',
												'padding' => '0px 0px 20px 0px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => 'none',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => '100%',
														'padding' => '10px 0px 0px 0px',
														'vertical-align' => 'middle',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_image',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'height' => 'auto',
																'padding' => '0px 0px 0px 0px',
																'src' => $image_path . 'marketing-logo.png',
																'width' => '100%',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										1 => [
											'type' => 'advanced_hero',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'background-color' => '#D6CE72',
												'background-position' => 'center center',
												'mode' => 'fluid-height',
												'padding' => '50px 20px 60px 20px',
												'vertical-align' => 'top',
												'background-url' => '',
											],
											'children' => [
												0 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'Giveaway!',
														],
													],
													'attributes' => [
														'padding' => '0px 0px 20px 0px',
														'align' => 'center',
														'color' => 'rgba(14, 29, 63, 1)',
														'font-size' => '45px',
														'line-height' => '1',
														'font-weight' => '600',
														'font-family' => 'Lato',
													],
													'children' => [
													],
												],
												1 => [
													'type' => 'advanced_text',
													'data' => [
														'value' => [
															'content' => "Exciting giveaway alert!&nbsp;<span style=\"word-spacing: normal;\">Get ready for a chance to\nwin our exclusive skincare products.</span><div><span style=\"word-spacing: normal;\">&nbsp;</span><div><span style=\"word-spacing: normal;\">Stay tuned for our email with all the details.&nbsp;</span></div><div><span style=\"word-spacing: normal;\"><br></span></div><div><span style=\"word-spacing: normal;\">&nbsp;Don't miss out!</span></div></div>",
														],
													],
													'attributes' => [
														'padding' => '0px 0px 10px 0px',
														'align' => 'center',
														'font-family' => 'Lato',
														'font-size' => '16px',
														'font-weight' => '500',
														'line-height' => '1.7',
														'letter-spacing' => 'normal',
														'color' => 'rgba(14, 29, 63, 1)',
													],
													'children' => [
													],
												],
												2 => [
													'type' => 'advanced_button',
													'data' => [
														'value' => [
															'content' => 'Enter To Win',
														],
													],
													'attributes' => [
														'align' => 'center',
														'font-family' => 'Lato',
														'background-color' => '#0E1D3F',
														'color' => '#ffffff',
														'font-weight' => '600',
														'font-style' => 'normal',
														'border-radius' => '100px',
														'padding' => '10px 0px 0px 0px',
														'inner-padding' => '17px 30px 17px 30px',
														'font-size' => '15px',
														'line-height' => '1.2',
														'target' => '_blank',
														'vertical-align' => 'middle',
														'border' => 'none',
														'text-align' => 'center',
														'letter-spacing' => 'normal',
														'href' => '#',
													],
													'children' => [
													],
												],
											],
										],
										2 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '',
												'padding' => '0px 0px 0px 0px',
												'background-repeat' => 'repeat',
												'background-size' => 'auto',
												'background-position' => 'top center',
												'border' => 'none',
												'direction' => 'ltr',
												'text-align' => 'center',
											],
											'children' => [
												0 => [
													'type' => 'advanced_column',
													'attributes' => [
														'width' => [
															0 => '25%',
															1 => '25%',
															2 => '25%',
															3 => '25%',
														],
														'padding' => '0px 0px 0px 0px',
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_image',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'height' => 'auto',
																'padding' => '0px 0px 0px 0px',
																'src' => $image_path . 'giveaway.png',
															],
															'children' => [
															],
														],
													],
												],
											],
										],
										3 => [
											'type' => 'advanced_social',
											'data' => [
												'value' => [
													'elements' => [
														0 => [
															'href' => '#',
															'target' => '_blank',
															'src' => $image_path . $pinterest,
															'content' => '',
														],
														1 => [
															'href' => '#',
															'target' => '_blank',
															'src' => $image_path . $facebook,
															'content' => '',
														],
														2 => [
															'href' => '',
															'target' => '_blank',
															'src' => $image_path . $instagram,
															'content' => '',
														],
														3 => [
															'href' => '',
															'target' => '_blank',
															'src' => $image_path . $twitter,
															'content' => '',
														],
													],
												],
											],
											'attributes' => [
												'align' => 'center',
												'color' => '#333333',
												'mode' => 'horizontal',
												'font-size' => '13px',
												'font-weight' => 'normal',
												'border-radius' => '3px',
												'padding' => '36px 25px 36px 25px',
												'inner-padding' => '4px 5px 4px 5px',
												'line-height' => '22px',
												'text-padding' => '4px 4px 4px 0px',
												'icon-padding' => '0px',
												'icon-size' => '40px',
											],
											'children' => [
											],
										],
										4 => [
											'type' => 'advanced_divider',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'align' => 'center',
												'border-width' => '1px',
												'border-style' => 'solid',
												'border-color' => '#E2E3EC',
												'padding' => '0px 0px 0px 0px',
											],
											'children' => [
											],
										],
										5 => [
											'type' => 'advanced_text',
											'data' => [
												'value' => [
													'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
												],
											],
											'attributes' => [
												'padding' => '36px 25px 12px 25px',
												'align' => 'center',
												'color' => 'rgba(135, 135, 146, 1)',
												'line-height' => '1.47',
												'font-size' => '15px',
												'font-family' => 'Lato',
												'font-weight' => '500',
											],
											'children' => [
											],
										],
										6 => [
											'type' => 'advanced_text',
											'data' => [
												'value' => [
													'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
												],
											],
											'attributes' => [
												'padding' => '10px 35px 10px 35px',
												'align' => 'center',
												'font-family' => 'Lato',
												'font-size' => '14px',
												'font-weight' => '400',
												'line-height' => '1.7',
												'letter-spacing' => 'normal',
												'color' => 'rgba(135, 135, 146, 1)',
											],
											'children' => [
											],
										],
									],
								],
							],
						],
					],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/giveaway.png',
				),
				array(
					'id'              => 8,
					'is_pro'          => false,
                    'emailCategories' => ['Deals & Offers'],
                    'industry'        => ['Others'],
					'title'           => 'Black Friday Deal',
					'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F5F6FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 24px 0px',
                                                'src' => $image_path .'50-your-logo.png',
                                                'width' => '100%',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'background-position' => 'top center',
                                                'mode' => 'fluid-height',
                                                'padding' => '40px 0px 310px 0px',
                                                'vertical-align' => 'top',
                                                'background-url' => $image_path .'50-hero-bg.png',
                                                'background-width' => 'cover',
                                                'background-height' => 'cover',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_image',
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'height' => 'auto',
                                                        'padding' => '0px 0px 24px 0px',
                                                        'src' => $image_path .'black-friday-image.png',
                                                        'width' => '230px',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => '<font color="#f8e71c">50% Off</font> Everything',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'padding' => '10px 0px 10px 0px',
                                                        'align' => 'center',
                                                        'color' => '#FFFFFF',
                                                        'font-size' => '44px',
                                                        'line-height' => '1.1',
                                                        'font-family' => 'Arial',
                                                        'font-weight' => '600',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '24px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '40px 20px 40px 20px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '0px 0px 0px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Black Friday Special Deal Is Here!',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 24px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '30px',
                                                                'font-weight' => '600',
                                                                'line-height' => '1.3',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#2B2D38',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'It\'s that time of year again - Black Friday! We\'re excited to announce our amazing deals that you won\'t want to miss out on.&nbsp;<div><br><div>Starting this Friday, November 26th, we\'re offering discounts of up to 50% off on select products. From electronics to clothing, there\'s something for everyone on your list. Plus, we\'re offering free shipping on all orders over $50!&nbsp;</div><div><br></div><div>&nbsp;Hurry, these deals won\'t last long. Don\'t wait until it\'s too late to get your holiday shopping done.</div></div>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 35px 0px',
                                                                'align' => 'left',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.7',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'GET THE DEAL NOW',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'background-color' => '#2F3033',
                                                                'color' => '#ffffff',
                                                                'font-weight' => 'normal',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'inner-padding' => '16px 30px 16px 30px',
                                                                'font-size' => '15px',
                                                                'line-height' => '1.2',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => 'normal',
                                                                'href' => '#',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => [
                                                        0 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $pinterest,
                                                            'content' => '',
                                                        ],
                                                        1 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $facebook,
                                                            'content' => '',
                                                        ],
                                                        2 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $instagram,
                                                            'content' => '',
                                                        ],
                                                        3 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $twitter,
                                                            'content' => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'font-style' => 'normal',
                                                'font-family' => 'Arial',
                                                'border-radius' => '',
                                                'padding' => '0px 25px 0px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '1.6',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        8 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '30px 0px 24px 0px',
                                                'align' => 'center',
                                                'color' => '#878792',
                                                'line-height' => '1.6',
                                                'font-size' => '15px',
                                                'font-family' => 'Arial',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        9 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '0px 35px 0px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Arial',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/black-friday.jpg',
				),
                array(
                    'id'              => 9,
                    'is_pro'          => true,
                    'emailCategories' => ['Selling Services'],
                    'industry'        => ['Health & Wellness'],
                    'title'           => 'Fitness Gym Membership',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/marketing-email.jpg',
                ),

                array(
                    'id'              => 10,
                    'is_pro'          => false,
                    'emailCategories' => ['Selling Products'],
                    'industry'        => ['E-commerce & Retail'],
                    'title'           => 'Online Store Last Minute Shopping',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F5F6FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 20px 0px',
                                                'src' =>  $image_path .'left-logo.png',
                                                'width' => '100%',
                                                'href' => '#',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 0px 0px',
                                                'src' => $image_path .'last-minute-hero-image.png',
                                                'container-background-color' => '#DBD5D2',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'background-position' => 'center center',
                                                'mode' => 'fluid-height',
                                                'padding' => '40px 30px 50px 30px',
                                                'vertical-align' => 'top',
                                                'background-url' => '',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'Last Minute Shopping Again?',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'padding' => '0px 0px 16px 0px',
                                                        'align' => 'center',
                                                        'color' => '#2B2D38',
                                                        'font-size' => '38px',
                                                        'line-height' => '1.22',
                                                        'font-weight' => '700',
                                                        'font-family' => 'Arial',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => "No Worries! We have got you covered with our ladies' jeans, pants,\nand tops - the perfect gift for the holiday season that they'll surely\nlove!&nbsp;<div><br><div>&nbsp;Order by 10/16 to ensure delivery in time for the holidays.\n\f</div></div>",
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'background-color' => '#414141',
                                                        'color' => '#878792',
                                                        'font-weight' => '400',
                                                        'border-radius' => '3px',
                                                        'padding' => '0px 0px 0px 0px',
                                                        'inner-padding' => '10px 25px 10px 25px',
                                                        'line-height' => '1.62',
                                                        'target' => '_blank',
                                                        'vertical-align' => 'middle',
                                                        'border' => 'none',
                                                        'text-align' => 'center',
                                                        'href' => '#',
                                                        'font-size' => '16px',
                                                        'font-family' => 'Arial',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                2 => [
                                                    'type' => 'advanced_button',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'SHOP NOW',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'font-family' => 'Arial',
                                                        'background-color' => 'rgba(87, 59, 255, 1)',
                                                        'color' => '#ffffff',
                                                        'font-weight' => 'normal',
                                                        'font-style' => 'normal',
                                                        'border-radius' => '100px',
                                                        'padding' => '30px 25px 0px 25px',
                                                        'inner-padding' => '17px 30px 17px 30px',
                                                        'font-size' => '16px',
                                                        'line-height' => '1.2',
                                                        'target' => '_blank',
                                                        'vertical-align' => 'middle',
                                                        'border' => 'none',
                                                        'text-align' => 'center',
                                                        'letter-spacing' => 'normal',
                                                        'href' => '',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '24px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '',
                                                'padding' => '95px 20px 95px 20px',
                                                'background-repeat' => 'no-repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                                'background-url' => $image_path .'happy-women.png',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '0px 0px 0px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'No supply chain issues with a Dame gift card',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 0px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '42px',
                                                                'font-weight' => '700',
                                                                'line-height' => '1.22',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#ffffff',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'GET YOUR GIFT CARD',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'background-color' => '#ffffff',
                                                                'color' => '#573BFF',
                                                                'font-weight' => '600',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '40px 0px 0px 0px',
                                                                'inner-padding' => '17px 30px 17px 30px',
                                                                'font-size' => '16px',
                                                                'line-height' => '1.2',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => '1px',
                                                                'href' => '',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '24px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#2B2D38',
                                                'padding' => '30px 0px 30px 0px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '10px 0px 10px 0px',
                                                        'vertical-align' => 'middle',
                                                        'border' => '',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_image',
                                                            'data' => [
                                                                'value' => [
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'height' => 'auto',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'src' => $image_path .'fast.png',
                                                                'width' => '40px',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Express Shipping Available',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '10px 45px 10px 45px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.5',
                                                                'letter-spacing' => 'normal',
                                                                'color' => 'rgba(255, 255, 255, 0.6);',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '10px 0px 10px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_image',
                                                            'data' => [
                                                                'value' => [
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'height' => 'auto',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'src' => $image_path .'customer-service.png',
                                                                'width' => '40px',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Questions? <a href="" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1"><font color="#ffffff" style="">Contact us</font></a> or visit our <a href="" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1"><font color="#ffffff" style="">FAQ page</font></a>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '10px 45px 10px 45px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.5',
                                                                'letter-spacing' => 'normal',
                                                                'color' => 'rgba(255, 255, 255, 0.6);',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => [
                                                        0 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $pinterest,
                                                            'content' => '',
                                                        ],
                                                        1 => [
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $facebook,
                                                            'content' => '',
                                                        ],
                                                        2 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $instagram,
                                                            'content' => '',
                                                        ],
                                                        3 => [
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src' => $image_path . $twitter,
                                                            'content' => '',
                                                        ],
                                                    ],
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'border-radius' => '3px',
                                                'padding' => '36px 25px 36px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '22px',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        8 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        9 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '36px 0px 12px 0px',
                                                'align' => 'center',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                                'line-height' => '1.6',
                                                'font-size' => '15px',
                                                'font-family' => 'Arial',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        10 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '10px 0px 10px 0px',
                                                'align' => 'center',
                                                'font-family' => 'Arial',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.62',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/last-minute.jpeg',
                ),

                array(
                    'id'              => 11,
                    'is_pro'          => true,
                    'emailCategories' => ['Follow Up'],
                    'industry'        => ['Fashion & Jewelry'],
                    'title'           => 'Post Purchase Follow Up',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/recent-purchase.jpeg',
                ),

                array(
                    'id'              => 12,
                    'is_pro'          => true,
                    'emailCategories' => ['Selling Products'],
                    'industry'        => ['Food & Travel'],
                    'title'           => 'Juice Store',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/abandoned-cart-2.jpg',
                ),
                array(
                    'id'              => 13,
                    'is_pro'          => false,
                    'emailCategories' => ['Educate & Inform'],
                    'industry'        => ['Business & Finance'],
                    'title'           => 'Upgrade Notice',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F5F6FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 24px 0px',
                                                'src' => $image_path . 'left-logo.png',
                                                'width' => '100%',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#C6E5FC',
                                                'background-position' => 'top center',
                                                'mode' => 'fluid-height',
                                                'padding' => '44px 20px 95px 20px',
                                                'vertical-align' => 'top',
                                                'background-url' => '',
                                                'background-width' => 'cover',
                                                'background-height' => 'cover',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_image',
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'height' => 'auto',
                                                        'padding' => '0px 0px 0px 0px',
                                                        'src' => $image_path . 'attention-hero-image.png',
                                                        'width' => '457px',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '40px 20px 40px 20px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '0px 0px 0px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Attention! This announcement is specifically for you.&nbsp;<br>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 14px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '32px',
                                                                'font-weight' => '700',
                                                                'line-height' => '1.22',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Get ready to tune in and discover the exciting 10 major upgrades we\'re introducing with the latest release of Mail Mint.',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 25px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.62',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'LET ME KNOW ABOUT THE UPGRADES',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'background-color' => '#573BFF',
                                                                'color' => '#ffffff',
                                                                'font-weight' => 'normal',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'inner-padding' => '16px 30px 16px 30px',
                                                                'font-size' => '15px',
                                                                'line-height' => '1.5',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => '0.6px',
                                                                'href' => '#',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => array(
                                                        0 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $pinterest,
                                                            'content' => '',
                                                        ),
                                                        1 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $facebook,
                                                            'content' => '',
                                                        ),
                                                        2 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $instagram,
                                                            'content' => '',
                                                        ),
                                                        3 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $twitter,
                                                            'content' => '',
                                                        ),
                                                    ),
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'font-style' => 'normal',
                                                'font-family' => 'Arial',
                                                'border-radius' => '',
                                                'padding' => '0px 25px 0px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '1.6',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '30px 0px 24px 0px',
                                                'align' => 'center',
                                                'color' => '#878792',
                                                'line-height' => '1.6',
                                                'font-size' => '15px',
                                                'font-family' => 'Arial',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        8 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '0px 35px 0px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Arial',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/upgrade-notice.jpeg',
                ),
                array(
                    'id'              => 14,
                    'is_pro'          => false,
                    'emailCategories' => ['Educate & Inform'],
                    'industry'        => ['Business & Finance'],
                    'title'           => 'Subscription Cancellation Notice',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F5F6FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 24px 0px',
                                                'src' => $image_path . 'left-logo.png',
                                                'width' => '100%',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_hero',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#C6E5FC',
                                                'background-position' => 'top center',
                                                'mode' => 'fluid-height',
                                                'padding' => '50px 20px 50px 20px',
                                                'vertical-align' => 'top',
                                                'background-url' => '',
                                                'background-width' => 'cover',
                                                'background-height' => 'cover',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_image',
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'align' => 'center',
                                                        'height' => 'auto',
                                                        'padding' => '0px 0px 25px 0px',
                                                        'src' => $image_path . 'sorry-hero-img.png',
                                                        'width' => '285px',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                                1 => [
                                                    'type' => 'text',
                                                    'data' => [
                                                        'value' => [
                                                            'content' => 'Sorry To See You Go!',
                                                        ],
                                                    ],
                                                    'attributes' => [
                                                        'padding' => '0px 0px 0px 0px',
                                                        'align' => 'center',
                                                        'color' => '#0E1D3F',
                                                        'font-size' => '32px',
                                                        'line-height' => '1.1',
                                                        'font-family' => 'Arial',
                                                        'font-weight' => '700',
                                                    ],
                                                    'children' => [
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '24px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '40px 20px 40px 20px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '0px 0px 0px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Hi Jhon Doe,',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 16px 0px',
                                                                'align' => 'left',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '24px',
                                                                'font-weight' => '700',
                                                                'line-height' => '1.3',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'We wanted to inform you that your Mail Mint subscription has been canceled. We hope to see you return soon and take advantage of our wide selection of templates. If you ever wish to resume your subscription you can resubscribe it at any time.<br>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 30px 0px',
                                                                'align' => 'left',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.7',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'RENEW MY SUBSCRIPTION',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'background-color' => '#573BFF',
                                                                'color' => '#ffffff',
                                                                'font-weight' => 'normal',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '0px 0px 17px 0px',
                                                                'inner-padding' => '16px 30px 16px 30px',
                                                                'font-size' => '15px',
                                                                'line-height' => '1.5',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => 'normal',
                                                                'href' => '#',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        3 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Questions? <font color="#573bff">Contact Us</font> anytime<br>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 0px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '15px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.5',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => array(
                                                        0 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $pinterest,
                                                            'content' => '',
                                                        ),
                                                        1 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $facebook,
                                                            'content' => '',
                                                        ),
                                                        2 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $instagram,
                                                            'content' => '',
                                                        ),
                                                        3 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $twitter,
                                                            'content' => '',
                                                        ),
                                                    ),
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'font-style' => 'normal',
                                                'font-family' => 'Arial',
                                                'border-radius' => '',
                                                'padding' => '0px 25px 0px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '1.6',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        8 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '30px 0px 24px 0px',
                                                'align' => 'center',
                                                'color' => '#878792',
                                                'line-height' => '1.6',
                                                'font-size' => '15px',
                                                'font-family' => 'Arial',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        9 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '0px 35px 0px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Arial',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/subscription-cancellation-notice.jpeg',
                ),
                array(
                    'id'              => 15,
                    'is_pro'          => false,
                    'emailCategories' => ['Deals & Offers'],
                    'industry'        => ['Others'],
                    'title'           => 'Limited Time Deal',
                    'json_content'    => [
                        'subject' => 'Welcome to MINT CRM email',
                        'subTitle' => 'Nice to meet you!',
                        'content' => [
                            'type' => 'page',
                            'data' => [
                                'value' => [
                                    'breakpoint' => '480px',
                                    'headAttributes' => '',
                                    'font-size' => '14px',
                                    'line-height' => '1.7',
                                    'headStyles' => [
                                    ],
                                    'fonts' => [
                                    ],
                                    'responsive' => true,
                                    'font-family' => 'lucida Grande,Verdana,Microsoft YaHei',
                                    'text-color' => '#000000',
                                ],
                            ],
                            'attributes' => [
                                'background-color' => '#ececec',
                                'width' => '600px',
                                'css-class' => 'mjml-body',
                            ],
                            'children' => [
                                0 => [
                                    'type' => 'advanced_wrapper',
                                    'data' => [
                                        'value' => [
                                        ],
                                    ],
                                    'attributes' => [
                                        'background-color' => '#F5F6FB',
                                        'padding' => '24px 24px 40px 24px',
                                        'border' => 'none',
                                        'direction' => 'ltr',
                                        'text-align' => 'center',
                                    ],
                                    'children' => [
                                        0 => [
                                            'type' => 'advanced_image',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'height' => 'auto',
                                                'padding' => '0px 0px 24px 0px',
                                                'src' => $image_path . 'left-logo.png',
                                                'width' => '100%',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        1 => [
                                            'type' => 'advanced_section',
                                            'data' => [
                                                'value' => [
                                                    'noWrap' => false,
                                                ],
                                            ],
                                            'attributes' => [
                                                'background-color' => '#ffffff',
                                                'padding' => '40px 20px 40px 20px',
                                                'background-repeat' => 'repeat',
                                                'background-size' => 'auto',
                                                'background-position' => 'top center',
                                                'border' => 'none',
                                                'direction' => 'ltr',
                                                'text-align' => 'center',
                                            ],
                                            'children' => [
                                                0 => [
                                                    'type' => 'advanced_column',
                                                    'attributes' => [
                                                        'width' => [
                                                            0 => '25%',
                                                            1 => '25%',
                                                            2 => '25%',
                                                            3 => '25%',
                                                        ],
                                                        'padding' => '0px 0px 0px 0px',
                                                    ],
                                                    'data' => [
                                                        'value' => [
                                                        ],
                                                    ],
                                                    'children' => [
                                                        0 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => '48 HOURS ONLY',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 14px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '18px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.62',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#573BFF',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        1 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Limited Time Deal',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 30px 0px',
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '34px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.22',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#0E1D3F',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        2 => [
                                                            'type' => 'advanced_image',
                                                            'data' => [
                                                                'value' => [
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'height' => 'auto',
                                                                'padding' => '0px 0px 30px 0px',
                                                                'src' => $image_path . 'prime-hero-img.png',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        3 => [
                                                            'type' => 'advanced_text',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'Here\'s an exclusive limited-time deal that you don\'t want to miss!&nbsp;<div>For a limited period only, take advantage of our products at a huge 50% discount!&nbsp;</div><div>Seize the opportunity, this deal won\'t be there forever.</div>',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'padding' => '0px 0px 30px 0px',
                                                                'align' => 'left',
                                                                'font-family' => 'Arial',
                                                                'font-size' => '16px',
                                                                'font-weight' => '400',
                                                                'line-height' => '1.62',
                                                                'letter-spacing' => 'normal',
                                                                'color' => '#878792',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                        4 => [
                                                            'type' => 'advanced_button',
                                                            'data' => [
                                                                'value' => [
                                                                    'content' => 'CHECK OUT THE DEAL',
                                                                ],
                                                            ],
                                                            'attributes' => [
                                                                'align' => 'center',
                                                                'font-family' => 'Arial',
                                                                'background-color' => '#573BFF',
                                                                'color' => '#ffffff',
                                                                'font-weight' => 'normal',
                                                                'font-style' => 'normal',
                                                                'border-radius' => '100px',
                                                                'padding' => '0px 0px 0px 0px',
                                                                'inner-padding' => '16px 30px 16px 30px',
                                                                'font-size' => '15px',
                                                                'line-height' => '1.5',
                                                                'target' => '_blank',
                                                                'vertical-align' => 'middle',
                                                                'border' => 'none',
                                                                'text-align' => 'center',
                                                                'letter-spacing' => '0.6px',
                                                                'href' => '#',
                                                            ],
                                                            'children' => [
                                                            ],
                                                        ],
                                                    ],
                                                ],
                                            ],
                                        ],
                                        2 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        3 => [
                                            'type' => 'advanced_social',
                                            'data' => [
                                                'value' => [
                                                    'elements' => array(
                                                        0 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $pinterest,
                                                            'content' => '',
                                                        ),
                                                        1 => array(
                                                            'href' => '#',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $facebook,
                                                            'content' => '',
                                                        ),
                                                        2 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $instagram,
                                                            'content' => '',
                                                        ),
                                                        3 => array(
                                                            'href' => '',
                                                            'target' => '_blank',
                                                            'src'  => $image_path . $twitter,
                                                            'content' => '',
                                                        ),
                                                    ),
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'color' => '#333333',
                                                'mode' => 'horizontal',
                                                'font-size' => '13px',
                                                'font-weight' => 'normal',
                                                'font-style' => 'normal',
                                                'font-family' => 'Arial',
                                                'border-radius' => '',
                                                'padding' => '0px 25px 0px 25px',
                                                'inner-padding' => '4px 5px 4px 5px',
                                                'line-height' => '1.6',
                                                'text-padding' => '4px 4px 4px 0px',
                                                'icon-padding' => '0px',
                                                'icon-size' => '40px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        4 => [
                                            'type' => 'advanced_spacer',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'height' => '30px',
                                                'padding' => '   ',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        5 => [
                                            'type' => 'advanced_divider',
                                            'data' => [
                                                'value' => [
                                                ],
                                            ],
                                            'attributes' => [
                                                'align' => 'center',
                                                'border-width' => '1px',
                                                'border-style' => 'solid',
                                                'border-color' => '#E2E3EC',
                                                'padding' => '0px 0px 0px 0px',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        6 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => 'No longer want to be Mail Mint friends?<br>&nbsp;<a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Email Preference</a>&nbsp; |&nbsp;&nbsp;<a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;" tabindex="-1">Unsubscribe</a><b><br></b>',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '30px 0px 24px 0px',
                                                'align' => 'center',
                                                'color' => '#878792',
                                                'line-height' => '1.6',
                                                'font-size' => '15px',
                                                'font-family' => 'Arial',
                                                'font-weight' => '400',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                        7 => [
                                            'type' => 'advanced_text',
                                            'data' => [
                                                'value' => [
                                                    'content' => '© '.date("Y").' {{business.name}}, {{business.address}}',
                                                ],
                                            ],
                                            'attributes' => [
                                                'padding' => '0px 35px 0px 35px',
                                                'align' => 'center',
                                                'font-family' => 'Arial',
                                                'font-size' => '14px',
                                                'font-weight' => '400',
                                                'line-height' => '1.7',
                                                'letter-spacing' => 'normal',
                                                'color' => 'rgba(135, 135, 146, 1)',
                                            ],
                                            'children' => [
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/limited-time-deal.jpeg',
                ),
                array(
                    'id'              => 16,
                    'is_pro'          => true,
                    'emailCategories' => ['Events'],
                    'industry'        => ['Education & Non Profit'],
                    'title'           => 'Event Registration',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/event-registration.jpeg',
                ),
                array(
                    'id'              => 17,
                    'is_pro'          => true,
                    'emailCategories' => ['Selling Services'],
                    'industry'        => ['Food & Travel'],
                    'title'           => 'Hotel Booking',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/hotel-booking.jpeg',
                ),
                array(
                    'id'              => 18,
                    'is_pro'          => true,
                    'emailCategories' => ['Abandoned Cart Recovery'],
                    'industry'        => ['E-commerce & Retail'],
                    'title'           => 'Abandoned Cart Recovery 1',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/reserve-cart.jpeg',
                ),
                array(
                    'id'              => 19,
                    'is_pro'          => true,
                    'emailCategories' => ['Abandoned Cart Recovery'],
                    'industry'        => ['E-commerce & Retail'],
                    'title'           => 'Abandoned Cart Recovery 2',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/purchase-today.jpeg',
                ),
                array(
                    'id'              => 20,
                    'is_pro'          => true,
                    'emailCategories' => ['Deals & Offers'],
                    'industry'        => ['Others'],
                    'title'           => 'Happy Halloween!',
                    'json_content'    => [],
                    'html_content'    => '',
                    'thumbnail_image' => $image_path . '/thumbnails/halloween-thumb.jpg',
                ),
			)
		);
	}
}
