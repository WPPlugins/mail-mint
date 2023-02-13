<?php
/**
 * Mail Mint
 *
 * @author [MRM Team]
 * @email [support@rextheme.com]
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
					'title'           => 'Email Confirmation',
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
												'padding' => '50px 90px 50px 90px',
												'vertical-align' => 'top',
												'background-url' => '',
												'background-width' => '',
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
														'src' => $image_path . 'email-icon.png',
														'width' => '140%',
													],
													'children' => [
													],
												],
												1 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'That was Mail Mint',
														],
													],
													'attributes' => [
														'padding' => '20px 0px 10px 0px',
														'align' => 'center',
														'color' => '#0E1D3F',
														'font-size' => '40px',
														'line-height' => '1',
														'font-weight' => '800',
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
												'background-color' => '#0E1D3F',
												'padding' => '40px 60px 40px 60px',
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
																	'content' => 'Jack Shaw,',
																],
															],
															'attributes' => [
																'padding' => '0px 0 0px 0',
																'align' => 'center',
																'font-family' => 'Lato',
																'font-size' => '24px',
																'font-weight' => '600',
																'line-height' => '1.45',
																'letter-spacing' => 'normal',
																'color' => '#fff',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Thank you signing up with Voice! Please confirm your email address by clicking the link below',
																],
															],
															'attributes' => [
																'padding' => '6px 10px 0 10px',
																'align' => 'center',
																'font-family' => 'Lato',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.6',
																'letter-spacing' => 'normal',
																'color' => 'rgba(255, 255, 255, 0.7)',
															],
															'children' => [
															],
														],
														2 => [
															'type' => 'advanced_button',
															'data' => [
																'value' => [
																	'content' => 'Confirm email address',
																],
															],
															'attributes' => [
																'align' => 'center',
																'font-family' => 'Lato',
																'background-color' => '#B370F4',
																'color' => '#ffffff',
																'font-weight' => '800',
																'font-style' => 'normal',
																'border-radius' => '100px',
																'padding' => '35px 0px 20px 0',
																'inner-padding' => '17px 35px 17px 35px',
																'font-size' => '15px',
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
														3 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'Thanks, The Voice Team ',
																],
															],
															'attributes' => [
																'padding' => '6px 10px 0 10px',
																'align' => 'center',
																'font-family' => 'Lato',
																'font-size' => '16px',
																'font-weight' => '400',
																'line-height' => '1.6',
																'letter-spacing' => 'normal',
																'color' => 'rgba(255, 255, 255, 0.7)',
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
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
					'thumbnail_image' => $image_path . '/thumbnails/email-confirmation.png',
				),
				array(
					'id'              => 2,
					'is_pro'          => true,
					'title'           => 'Product Offer',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/product-offer.png',
				),
				array(
					'id'              => 3,
					'is_pro'          => false,
					'title'           => 'Password Reset',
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
												'padding' => '36px 70px 40px 70px',
												'vertical-align' => 'top',
												'background-url' => '',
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
														'src' => $image_path . 'password.png',
													],
													'children' => [
													],
												],
												1 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'Forgot Your Password?',
														],
													],
													'attributes' => [
														'padding' => '40px 0px 10px 0px',
														'align' => 'center',
														'color' => '#0E1D3F',
														'font-size' => '34px',
														'line-height' => '1',
														'font-weight' => '700',
														'font-family' => 'Lato',
													],
													'children' => [
													],
												],
												2 => [
													'type' => 'text',
													'data' => [
														'value' => [
															'content' => 'Not to worry, Let’s you a new password',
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
												3 => [
													'type' => 'advanced_button',
													'data' => [
														'value' => [
															'content' => 'Reseat Password',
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
														'padding' => '38px 25px 0px 25px',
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
												'background-color' => '#ffffff',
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
													],
													'data' => [
														'value' => [
														],
													],
													'children' => [
														0 => [
															'type' => 'advanced_divider',
															'data' => [
																'value' => [
																],
															],
															'attributes' => [
																'align' => 'center',
																'border-width' => '1px',
																'border-style' => 'solid',
																'border-color' => '#E5E7F2',
																'padding' => '1px 0px 1px 0px',
															],
															'children' => [
															],
														],
														1 => [
															'type' => 'advanced_text',
															'data' => [
																'value' => [
																	'content' => 'If you ignore this message, your password won’t be changed',
																],
															],
															'attributes' => [
																'padding' => '20px 25px 20px 25px',
																'align' => 'center',
																'font-family' => 'Lato',
																'font-size' => '15px',
																'font-weight' => '400',
																'line-height' => '1.2',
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
										3 => [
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
										4 => [
											'type' => 'advanced_section',
											'data' => [
												'value' => [
													'noWrap' => false,
												],
											],
											'attributes' => [
												'background-color' => '#ffffff',
												'padding' => '30px 40px 30px 40px',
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
																'src' => $image_path . 'call-one.png',
																'width' => '100%',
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
																	'content' => 'Call',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 10px 25px',
																'align' => 'left',
																'font-family' => 'Lato',
																'font-size' => '24px',
																'font-weight' => '700',
																'line-height' => '1',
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
																	'content' => '(875) 778-89545',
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
										5 => [
											'type' => 'advanced_spacer',
											'data' => [
												'value' => [
												],
											],
											'attributes' => [
												'height' => '16px',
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
												'background-color' => '#ffffff',
												'padding' => '30px 40px 30px 40px',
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
																'src' => $image_path . 'reply-one.png',
																'width' => '100%',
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
																	'content' => 'Reply',
																],
															],
															'attributes' => [
																'padding' => '0px 25px 10px 25px',
																'align' => 'left',
																'font-family' => 'Lato',
																'font-size' => '24px',
																'font-weight' => '700',
																'line-height' => '1',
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
																	'content' => 'support@gmail.com',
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
												'border-color' => 'EBEBEB',
												'padding' => '0px 40px 0px 40px',
												'container-background-color' => '#fff',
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
												'border-color' => 'EBEBEB',
												'padding' => '1px 40px 0px 40px',
												'container-background-color' => '#fff',
											],
											'children' => [
											],
										],
										9 => [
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
										10 => [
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
										11 => [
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
										12 => [
											'type' => 'advanced_text',
											'data' => [
												'value' => [
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
					'thumbnail_image' => $image_path . '/thumbnails/password-reset.png',
				),
				array(
					'id'              => 4,
					'is_pro'          => true,
					'title'           => 'Coming Soon!',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/coming-soon.png',
				),
				array(
					'id'              => 5,
					'is_pro'          => false,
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
												'padding' => '48px 80px 48px 80px',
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
															'content' => 'Hi there, we noticed that you were browsing our site but that you haven’t checket out yet. Please feel to contact our Customer Service team if you have any questions',
														],
													],
													'attributes' => [
														'align' => 'center',
														'background-color' => '#414141',
														'color' => '#0E1D3F',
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
														'padding' => '25px 0px 0px ',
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
																'padding' => '0px 30px 0px 0px',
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
														'padding' => '40px 0px 40px 0px',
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
																	'content' => 'Multicoloured Shawl',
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
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
					'id'              => 6,
					'is_pro'          => true,
					'title'           => 'Congratulate!',
					'json_content'    => [],
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/congratulate.png',
				),
				array(
					'id'              => 7,
					'is_pro'          => false,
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
												'padding' => '80px 90px 80px 90px',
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
														'line-height' => '1',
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
												'padding' => '40px 40px 40px 40px',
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
																	'content' => 'Hi Aaron Mathieu,&nbsp;👋',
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
																'padding' => '6px 150px 0 0',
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
																	'content' => 'View your oder on speed.co',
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
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
					'thumbnail_image' => $image_path . '/thumbnails/order-received.png',
				),
				array(
					'id'              => 8,
					'is_pro'          => false,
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
												'padding' => '40px 70px 45px 70px',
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
																	'content' => 'Tips for getting Started',
																],
															],
															'attributes' => [
																'padding' => '10px 25px 10px 25px',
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
												'padding' => '0px 40px 40px 40px',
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
																'width' => '100%',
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
																	'content' => 'Boom is made for teams.<a href="#" target="_blank" style="text-decoration: underline;"><font color="#0064ff"> Invite people</font></a> for work and communicate with',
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
												'padding' => '40px 40px 40px 40px',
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
																'width' => '100%',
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
																	'content' => '<a href="#" target="_blank" style="color: inherit; text-decoration: underline;"><font color="#0064ff">Keep work in channels</font>.</a> space for everything related to project or team.',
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
												'padding' => '40px 60px 50px 40px',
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
																'width' => '100%',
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
																	'content' => 'For the best experience with Boom, <a href="#" target="_blank" style="text-decoration: underline;"><font color="#0064ff">download our apps</font></a> for desktop.',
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
																'padding' => '0px 25px 40px 25px',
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
																'padding' => '0px 45px 10px 45px',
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
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
					'id'              => 9,
					'is_pro'          => false,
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
												'padding' => '50px 100px 60px 100px',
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
														'font-size' => '60px',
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
															'content' => 'Something awesome in your future Which free prize could come with your first Mail Mint? There’s only one way to find out',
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
													'content' => '© 2022 {{business.name}}, {{business.address}}',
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
			)
		);
	}
}
