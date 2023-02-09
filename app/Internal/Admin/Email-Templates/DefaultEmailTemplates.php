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
		$image_path = plugins_url( 'images', __FILE__ );
		$pinterest  = '/pinterest.png';
		$instagram  = '/instagram.png';
		$facebook   = '/facebook.png';
		$twitter    = '/twitter.png';

		return apply_filters(
			'mail_mint_email_templates',
			array(
				array(
					'id'              => 1,
					'is_pro'          => false,
					'title'           => 'Email Confirmation',
					'json_content'    => array(
						'subject'  => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content'  =>
							array(
								'type'       => 'page',
								'data'       =>
									array(
										'value' =>
											array(
												'breakpoint'     => '480px',
												'headAttributes' => '',
												'font-size'      => '14px',
												'line-height'    => '1.7',
												'headStyles'     =>
													array(),
												'fonts'          =>
													array(),
												'responsive'     => true,
												'font-family'    => 'lucida Grande,Verdana,Microsoft YaHei',
												'text-color'     => '#000000',
											),
									),
								'attributes' =>
									array(
										'background-color' => '#ececec',
										'width'            => '600px',
										'css-class'        => 'mjml-body',
									),
								'children'   =>
									array(
										0 =>
											array(
												'type'       => 'advanced_wrapper',
												'data'       =>
													array(
														'value' =>
															array(),
													),
												'attributes' =>
													array(
														'padding'          => '24px 24px 47px 24px',
														'border'           => 'none',
														'direction'        => 'ltr',
														'text-align'       => 'center',
														'background-color' => '#F4F5FB',
													),
												'children'   =>
													array(
														0 =>
															array(
																'type'       => 'advanced_image',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'   => 'center',
																		'height'  => 'auto',
																		'padding' => '0px 0px 24px 0px',
																		'src'     => $image_path . '/voice-logo.png',
																		'width'   => '100%',
																	),
																'children'   =>
																	array(),
															),
														1 =>
															array(
																'type'       => 'advanced_hero',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'background-color'    => '#ffffff',
																		'background-position' => 'center center',
																		'mode'                => 'fluid-height',
																		'padding'             => '24px 0px 50px 0px',
																		'vertical-align'      => 'top',
																		'background-url'      => '',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_image',
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'attributes' =>
																					array(
																						'align'   => 'center',
																						'height'  => 'auto',
																						'padding' => '0px 0px 0px 0px',
																						'src'     => $image_path . '/voice-hero-image.png',
																						'width'   => '252px',
																					),
																				'children'   =>
																					array(),
																			),
																		1 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Confirm your email',
																							),
																					),
																				'attributes' =>
																					array(
																						'padding'         => '0px 25px 0px 25px',
																						'align'           => 'center',
																						'color'           => '2C2A2A',
																						'font-size'       => '34px',
																						'line-height'     => '1.06',
																						'font-family'     => 'Arial',
																						'font-weight'     => '600',
																						'text-decoration' => '',
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														2 =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '24px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														3 =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '30px 0px 40px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#2C2A2A',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'   =>
																							array(
																								0 => '25%',
																								1 => '25%',
																								2 => '25%',
																								3 => '25%',
																							),
																						'padding' => '0px 0px 0px 0px',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Jack Shaw,',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '10px 5px 10px 5px',
																										'align'       => 'center',
																										'color'       => '#FFFFFF',
																										'font-weight' => '500',
																										'font-family' => 'Arial',
																										'font-size'   => '24px',
																										'line-height' => '1',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Thank you for signing up with Voice! Please confirm your email address by clicking on the button below.
																											',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 40px 0px 40px',
																										'align'       => 'center',
																										'color'       => 'rgba(255, 255, 255, 0.7);',
																										'font-weight' => '400',
																										'font-family' => 'Arial',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																									),
																								'children'   =>
																									array(),
																							),
																						2 =>
																							array(
																								'type'       => 'advanced_button',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Confirm Email Address',
																											),
																									),
																								'attributes' =>
																									array(
																										'align'            => 'center',
																										'background-color' => '#B370F4',
																										'color'            => '#ffffff',
																										'font-weight'      => '500',
																										'border-radius'    => '4px',
																										'padding'          => '40px 25px 12px 25px',
																										'inner-padding'    => '10px 25px 10px 25px',
																										'line-height'      => '1',
																										'target'           => '_blank',
																										'vertical-align'   => 'middle',
																										'border'           => 'none',
																										'text-align'       => 'center',
																										'href'             => '#',
																										'font-family'      => 'Arial',
																										'font-size'        => '15px',
																										'letter-spacing'   => '',
																									),
																								'children'   =>
																									array(),
																							),
																						3 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Thanks, The Voice Team ',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 40px 0px 40px',
																										'align'       => 'center',
																										'color'       => 'rgba(255, 255, 255, 0.7);',
																										'font-weight' => '400',
																										'font-family' => 'Arial',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														4 =>
															array(
																'type'       => 'advanced_social',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'elements' =>
																					array(
																						0 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $pinterest,
																								'content' => '',
																							),
																						1 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $facebook,
																								'content' => '',
																							),
																						2 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $instagram,
																								'content' => '',
																							),
																						3 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $twitter,
																								'content' => '',
																							),
																					),
																			),
																	),
																'attributes' =>
																	array(
																		'align'         => 'center',
																		'color'         => '#333333',
																		'mode'          => 'horizontal',
																		'font-size'     => '13px',
																		'font-weight'   => 'normal',
																		'border-radius' => '3px',
																		'padding'       => '36px 25px 36px 25px',
																		'inner-padding' => '4px 5px 4px 5px',
																		'line-height'   => '22px',
																		'text-padding'  => '4px 4px 4px 0px',
																		'icon-padding'  => '0px',
																		'icon-size'     => '40px',
																	),
																'children'   =>
																	array(),
															),
														5 =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E5E7F2',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														6 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'No longer want to be bosom friends? <b><a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;">Email Preference</a></b> . <b><a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;">Unsubscribe</a></b>',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '36px 25px 12px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'line-height' => '1.47',
																		'font-size'   => '15px',
																		'font-family' => 'Arial',
																		'font-weight' => '400',
																	),
																'children'   =>
																	array(),
															),
														7 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => '© 2022 EUGEN, 120 Market St #45689, New York, CA10010',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '0px 25px 0px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'font-family' => 'Arial',
																		'line-height' => '1.21',
																		'font-size'   => '14px',
																		'font-style'  => 'normal',
																	),
																'children'   =>
																	array(),
															),
													),
											),
									),
							),
					),
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/confirm-your-email.jpg',
				),
				array(
					'id'              => 2,
					'is_pro'          => false,
					'title'           => 'Password Reset',
					'json_content'    => array(
						'subject'  => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content'  =>
							array(
								'type'       => 'page',
								'data'       =>
									array(
										'value' =>
											array(
												'breakpoint'     => '480px',
												'headAttributes' => '',
												'font-size'      => '14px',
												'line-height'    => '1.7',
												'headStyles'     =>
													array(),
												'fonts'          =>
													array(),
												'responsive'     => true,
												'font-family'    => 'lucida Grande,Verdana,Microsoft YaHei',
												'text-color'     => '#000000',
											),
									),
								'attributes' =>
									array(
										'background-color' => '#ececec',
										'width'            => '600px',
										'css-class'        => 'mjml-body',
									),
								'children'   =>
									array(
										0 =>
											array(
												'type'       => 'advanced_wrapper',
												'data'       =>
													array(
														'value' =>
															array(),
													),
												'attributes' =>
													array(
														'padding'          => '22px 24px 47px 24px',
														'border'           => 'none',
														'direction'        => 'ltr',
														'text-align'       => 'center',
														'background-color' => '#F6F6F6',
													),
												'children'   =>
													array(
														0  =>
															array(
																'type'       => 'advanced_image',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'   => 'center',
																		'height'  => 'auto',
																		'padding' => '0px 0px 22px 0px',
																		'src'     => $image_path . '/innovate-logo.png',
																		'width'   => '100%',
																	),
																'children'   =>
																	array(),
															),
														1  =>
															array(
																'type'       => 'advanced_hero',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'background-color'    => '#ffffff',
																		'background-position' => 'center center',
																		'mode'                => 'fluid-height',
																		'padding'             => '36px 50px 0px 50px',
																		'vertical-align'      => 'top',
																		'background-url'      => '',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_image',
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'attributes' =>
																					array(
																						'align'   => 'center',
																						'height'  => 'auto',
																						'padding' => '0px 0px 0px 0px',
																						'src'     => $image_path . '/innovate-hero-bg.png',
																					),
																				'children'   =>
																					array(),
																			),
																		1 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Forgot Your Password?',
																							),
																					),
																				'attributes' =>
																					array(
																						'padding'                    => '40px 0px 16px 0px',
																						'align'                      => 'center',
																						'color'                      => '#2C2A2A',
																						'font-size'                  => '32px',
																						'line-height'                => '1.13',
																						'container-background-color' => 'FFFFFF',
																						'font-weight'                => '600',
																						'font-family'                => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																		2 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Not to worry, Let’s get you a new password.<br>',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#414141',
																						'color'            => '#9C9C9C',
																						'font-weight'      => 'normal',
																						'border-radius'    => '3px',
																						'padding'          => '0px 0px 0px 0px',
																						'inner-padding'    => '10px 25px 10px 25px',
																						'line-height'      => '1.5',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-size'        => '14px',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																		3 =>
																			array(
																				'type'       => 'button',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Reset Password',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#2C2A2A',
																						'color'            => '#ffffff',
																						'font-size'        => '15px',
																						'font-weight'      => '600',
																						'border-radius'    => '0px',
																						'padding'          => '25px 25px 40px 25px',
																						'inner-padding'    => '15px 20px 15px 20px',
																						'line-height'      => '1',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														2  =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E5E7F2',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														3  =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Ignore if you no longer want to reset your password.',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'                    => '20px 25px 20px 25px',
																		'align'                      => 'center',
																		'container-background-color' => '#ffffff',
																		'color'                      => '#9C9C9C',
																		'font-family'                => 'Arial',
																		'font-size'                  => '15px',
																		'line-height'                => '1.67',
																		'font-weight'                => '400',
																		'font-style'                 => 'normal',
																	),
																'children'   =>
																	array(),
															),
														4  =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '24px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														5  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '10px 40px 10px 40px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '20%',
																						'padding'        => '10px 0px 10px 0px',
																						'background-url' => '',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/innovate-call.png',
																										'width'   => '80px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																		1 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '80%',
																						'padding'        => '0px 20px 0px 20px',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Call Us',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 0px 10px 0px',
																										'align'       => 'left',
																										'color'       => '#2C2A2A',
																										'font-family' => 'Arial',
																										'font-weight' => '600',
																										'font-size'   => '20px',
																										'line-height' => '1.4',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => '(875) 778-89545',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 0px 10px 0px',
																										'align'       => 'left',
																										'color'       => '#9C9C9C',
																										'font-weight' => '400',
																										'font-family' => 'Arial',
																										'font-size'   => '16px',
																										'line-height' => '1',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														6  =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '16px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														7  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '10px 40px 10px 40px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '20%',
																						'padding'        => '10px 0px 10px 0px',
																						'background-url' => '',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/innovate-reply.png',
																										'width'   => '80px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																		1 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '80%',
																						'padding'        => '0px 20px 0px 20px',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Email Support',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 0px 10px 0px',
																										'align'       => 'left',
																										'color'       => '#2C2A2A',
																										'font-family' => 'Arial',
																										'font-weight' => '600',
																										'font-size'   => '20px',
																										'line-height' => '1.4',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'support@gmail.com',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 0px 10px 0px',
																										'align'       => 'left',
																										'color'       => '#9C9C9C',
																										'font-weight' => '400',
																										'font-family' => 'Arial',
																										'font-size'   => '16px',
																										'line-height' => '1',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														8  =>
															array(
																'type'       => 'advanced_social',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'elements' =>
																					array(
																						0 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $pinterest,
																								'content' => '',
																							),
																						1 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $facebook,
																								'content' => '',
																							),
																						2 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $instagram,
																								'content' => '',
																							),
																						3 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $twitter,
																								'content' => '',
																							),
																					),
																			),
																	),
																'attributes' =>
																	array(
																		'align'         => 'center',
																		'color'         => '#333333',
																		'mode'          => 'horizontal',
																		'font-size'     => '13px',
																		'font-weight'   => 'normal',
																		'border-radius' => '3px',
																		'padding'       => '36px 25px 36px 25px',
																		'inner-padding' => '4px 5px 4px 5px',
																		'line-height'   => '22px',
																		'text-padding'  => '4px 4px 4px 0px',
																		'icon-padding'  => '0px',
																		'icon-size'     => '40px',
																	),
																'children'   =>
																	array(),
															),
														9  =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E3E3E3',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														10 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Change <b><a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;">Email Preference</a></b> or <b><a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;">Unsubscribe</a></b> if you no longer want to receive emails from us.',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '36px 25px 12px 25px',
																		'align'       => 'center',
																		'color'       => '#9C9C9C',
																		'line-height' => '1.47',
																		'font-size'   => '15px',
																		'font-family' => 'Arial',
																		'font-weight' => '400',
																	),
																'children'   =>
																	array(),
															),
														11 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => '© 2022 EUGEN, 120 Market St #45689, New York, CA10010',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '0px 25px 0px 25px',
																		'align'       => 'center',
																		'color'       => '#9C9C9C',
																		'font-family' => 'Arial',
																		'line-height' => '1.21',
																		'font-size'   => '14px',
																		'font-style'  => 'normal',
																	),
																'children'   =>
																	array(),
															),
													),
											),
									),
							),
					),
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/forgot-your-password.jpg',
				),
				array(
					'id'              => 3,
					'is_pro'          => false,
					'title'           => 'Product Suggestion',
					'json_content'    => array(
						'subject'  => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content'  =>
							array(
								'type'       => 'page',
								'data'       =>
									array(
										'value' =>
											array(
												'breakpoint'     => '480px',
												'headAttributes' => '',
												'font-size'      => '14px',
												'line-height'    => '1.7',
												'headStyles'     =>
													array(),
												'fonts'          =>
													array(),
												'responsive'     => true,
												'font-family'    => 'lucida Grande,Verdana,Microsoft YaHei',
												'text-color'     => '#000000',
											),
									),
								'attributes' =>
									array(
										'background-color' => '#ececec',
										'width'            => '600px',
										'css-class'        => 'mjml-body',
									),
								'children'   =>
									array(
										0 =>
											array(
												'type'       => 'advanced_wrapper',
												'data'       =>
													array(
														'value' =>
															array(),
													),
												'attributes' =>
													array(
														'padding'          => '28px 24px 40px 24px',
														'border'           => 'none',
														'direction'        => 'ltr',
														'text-align'       => 'center',
														'background-color' => '#F4F5FB',
														'background-url'   => '',
													),
												'children'   =>
													array(
														0 =>
															array(
																'type'       => 'advanced_image',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'   => 'center',
																		'height'  => 'auto',
																		'padding' => '0px 0px 28px 0px',
																		'src'     => $image_path . '/eugen-logo-top.png',
																		'width'   => '100%',
																	),
																'children'   =>
																	array(),
															),
														1 =>
															array(
																'type'       => 'advanced_hero',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'background-color'    => '#74CAE3',
																		'background-position' => 'center center',
																		'mode'                => 'fluid-height',
																		'padding'             => '48px 0px 43px 0px',
																		'vertical-align'      => 'top',
																		'background-url'      => '',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'See Something you like?',
																							),
																					),
																				'attributes' =>
																					array(
																						'padding'     => '0px 25px 20px 25px',
																						'align'       => 'center',
																						'color'       => '##2C2A2A',
																						'font-size'   => '36px',
																						'line-height' => '1',
																						'font-family' => 'Arial',
																						'font-weight' => '500',
																					),
																				'children'   =>
																					array(),
																			),
																		1 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Hi there, we noticed that you were browsing our site but that you haven’t checket out yet. Please feel to contact our Customer Service team if you have any questions<br>',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#414141',
																						'color'            => '#2C2A2A',
																						'font-weight'      => 'normal',
																						'border-radius'    => '3px',
																						'padding'          => '0px 40px 24px 40px',
																						'inner-padding'    => '10px 25px 10px 25px',
																						'line-height'      => '1.75',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-size'        => '16px',
																						'font-style'       => 'normal',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																		2 =>
																			array(
																				'type'       => 'button',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Shop Now',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#2C2A2A',
																						'color'            => '#FFFFFF',
																						'font-size'        => '15px',
																						'font-weight'      => '500',
																						'border-radius'    => '0px',
																						'padding'          => '0px 25px 0px 25px',
																						'inner-padding'    => '16px 38px 16px 38px',
																						'line-height'      => '1',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-style'       => 'normal',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														2 =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '20px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														3 =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 0px 0px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'            => '50%',
																						'padding'          => '0px 0px 0px 0px',
																						'background-color' => '#FFFFFF',
																						'vertical-align'   => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'                      => 'center',
																										'height'                     => 'auto',
																										'padding'                    => '20px 20px 20px 20px',
																										'src'                        => $image_path . '/eugen-girl-img.png',
																										'container-background-color' => '#ffffff',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																		1 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'            => '50%',
																						'padding'          => '20px 0px 20px 0px',
																						'vertical-align'   => 'middle',
																						'background-color' => '#ffffff',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Multi-coloured Shawl',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '10px 20px 12px 20px',
																										'align'       => 'left',
																										'font-family' => 'Arial',
																										'font-size'   => '22px',
																										'line-height' => '1.45',
																										'font-weight' => '500',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => '$99.00',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'       => '0px 20px 22px 20px',
																										'align'         => 'left',
																										'font-family'   => 'Arial',
																										'font-size'     => '34px',
																										'line-height'   => '1',
																										'font-weight'   => '700',
																										'color'         => '#2C2A2A',
																										'inner-padding' => '   ',
																									),
																								'children'   =>
																									array(),
																							),
																						2 =>
																							array(
																								'type'       => 'advanced_button',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Shop Now',
																											),
																									),
																								'attributes' =>
																									array(
																										'align'            => 'left',
																										'background-color' => '#2C2A2A',
																										'color'            => '#ffffff',
																										'font-weight'      => '500',
																										'border-radius'    => '0px',
																										'padding'          => '0px 20px 10px 20px',
																										'inner-padding'    => '13px 28px 13px 28px',
																										'line-height'      => '1.07',
																										'target'           => '_blank',
																										'vertical-align'   => 'middle',
																										'border'           => 'none',
																										'text-align'       => 'center',
																										'href'             => '#',
																										'font-family'      => 'Arial',
																										'font-size'        => '14px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														4 =>
															array(
																'type'       => 'advanced_social',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'elements' =>
																					array(
																						0 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $pinterest,
																								'content' => '',
																							),
																						1 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $facebook,
																								'content' => '',
																							),
																						2 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $instagram,
																								'content' => '',
																							),
																						3 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $twitter,
																								'content' => '',
																							),
																					),
																			),
																	),
																'attributes' =>
																	array(
																		'align'         => 'center',
																		'color'         => '#333333',
																		'mode'          => 'horizontal',
																		'font-size'     => '13px',
																		'font-weight'   => 'normal',
																		'border-radius' => '3px',
																		'padding'       => '36px 25px 36px 25px',
																		'inner-padding' => '4px 5px 4px 5px',
																		'line-height'   => '22px',
																		'text-padding'  => '4px 4px 4px 0px',
																		'icon-padding'  => '0px',
																		'icon-size'     => '40px',
																	),
																'children'   =>
																	array(),
															),
														5 =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E5E7F2',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														6 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => '120 Market St #45689, New York, CA10010 <br>
																			<u><b>Visit Us</b></u> | <u><b>Contact Us</b></u> | <b><a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;">Email Preference</a></b>| <b><a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;">Unsubscribe</a></b>',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '36px 25px 12px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'line-height' => '1.47',
																		'font-size'   => '15px',
																		'font-family' => 'Arial',
																		'font-weight' => '400',
																	),
																'children'   =>
																	array(),
															),
													),
											),
									),
							),
					),
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/see-something-you-like.jpg',
				),
				array(
					'id'              => 4,
					'is_pro'          => false,
					'title'           => 'Order Received',
					'json_content'    => array(
						'subject'  => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content'  =>
							array(
								'type'       => 'page',
								'data'       =>
									array(
										'value' =>
											array(
												'breakpoint'     => '480px',
												'headAttributes' => '',
												'font-size'      => '14px',
												'line-height'    => '1.7',
												'headStyles'     =>
													array(),
												'fonts'          =>
													array(),
												'responsive'     => true,
												'font-family'    => 'lucida Grande,Verdana,Microsoft YaHei',
												'text-color'     => '#000000',
											),
									),
								'attributes' =>
									array(
										'background-color' => '#ececec',
										'width'            => '600px',
										'css-class'        => 'mjml-body',
									),
								'children'   =>
									array(
										0 =>
											array(
												'type'       => 'advanced_wrapper',
												'data'       =>
													array(
														'value' =>
															array(),
													),
												'attributes' =>
													array(
														'padding'          => '24px 24px 48px 24px',
														'border'           => 'none',
														'direction'        => 'ltr',
														'text-align'       => 'center',
														'background-color' => '#F4F5FB',
													),
												'children'   =>
													array(
														0 =>
															array(
																'type'       => 'advanced_hero',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'background-color'    => '#eb4c50',
																		'background-position' => 'center center',
																		'mode'                => 'fluid-height',
																		'padding'             => '73px 0px 73px 0px',
																		'vertical-align'      => 'top',
																		'background-url'      => '',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_image',
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'attributes' =>
																					array(
																						'align'   => 'center',
																						'height'  => 'auto',
																						'padding' => '0px 0px 0px 0px',
																						'src'     => $image_path . '/speed-hero-logo.png',
																						'width'   => '100%',
																					),
																				'children'   =>
																					array(),
																			),
																		1 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'That was Speed!',
																							),
																					),
																				'attributes' =>
																					array(
																						'padding'     => '30px 25px 18px 25px',
																						'align'       => 'center',
																						'color'       => '#ffffff',
																						'font-size'   => '36px',
																						'line-height' => '1',
																						'font-family' => 'Arial',
																						'font-weight' => '600',
																						'font-style'  => 'normal',
																					),
																				'children'   =>
																					array(),
																			),
																		2 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Thanks for using Speed Checkout to place your order with <b>Coffee House</b> on July 14, 2022!<br>',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#414141',
																						'color'            => '#ffffff',
																						'font-weight'      => 'normal',
																						'border-radius'    => '3px',
																						'padding'          => '0px 40px 0px 40px',
																						'inner-padding'    => '10px 25px 10px 25px',
																						'line-height'      => '1.63',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-size'        => '14px',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														1 =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '30px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														2 =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '40px 40px 16px 40px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '45%',
																						'padding'        => '0px 0px 0px 0px',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Hi Aaron Mathieu,',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '10px 0px 0px 0px',
																										'align'       => 'left',
																										'color'       => '#2C2A2A',
																										'font-family' => 'Arial',
																										'font-size'   => '24px',
																										'line-height' => '1',
																										'font-weight' => '500',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																		1 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'          => '55%',
																						'padding'        => '0px 0px 0px 0px',
																						'background-url' => '',
																						'vertical-align' => 'middle',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/hey-gesture.png',
																										'width'   => '20px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														3 =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 40px 0px 40px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'   => '70%',
																						'padding' => '0px 0px 0px 0px',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Thank you for using Speed. You\'ll get an order confirmation shortly with your receipt.',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 0px 0px 0px',
																										'align'       => 'left',
																										'font-weight' => '400',
																										'font-family' => 'Arial',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																										'color'       => '#8189A9',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																		1 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'   => '30%',
																						'padding' => '0px 0px 0px 0px',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => ' ',
																							),
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														4 =>
															array(
																'type'       => 'advanced_button',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'View Your Order',
																			),
																	),
																'attributes' =>
																	array(
																		'align'                      => 'center',
																		'background-color'           => ' linear-gradient(92.94deg, #EA4C4F 13.47%, #FFB864 110.32%);',
																		'color'                      => '#ffffff',
																		'font-weight'                => '600',
																		'border-radius'              => '100px',
																		'padding'                    => '30px 25px 40px 25px',
																		'inner-padding'              => '17px 35px 17px 35px',
																		'line-height'                => '1',
																		'target'                     => '_blank',
																		'vertical-align'             => 'middle',
																		'border'                     => 'none',
																		'text-align'                 => 'center',
																		'href'                       => '#',
																		'container-background-color' => '#ffffff',
																		'font-family'                => 'Arial',
																		'font-size'                  => '15px',
																		'letter-spacing'             => '',
																	),
																'children'   =>
																	array(),
															),
														5 =>
															array(
																'type'       => 'advanced_social',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'elements' =>
																					array(
																						0 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $pinterest,
																								'content' => '',
																							),
																						1 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $facebook,
																								'content' => '',
																							),
																						2 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $instagram,
																								'content' => '',
																							),
																						3 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $twitter,
																								'content' => '',
																							),
																					),
																			),
																	),
																'attributes' =>
																	array(
																		'align'         => 'center',
																		'color'         => '#333333',
																		'mode'          => 'horizontal',
																		'font-size'     => '13px',
																		'font-weight'   => 'normal',
																		'border-radius' => '3px',
																		'padding'       => '36px 25px 36px 25px',
																		'inner-padding' => '4px 5px 4px 5px',
																		'line-height'   => '22px',
																		'text-padding'  => '4px 4px 4px 0px',
																		'icon-padding'  => '0px',
																		'icon-size'     => '40px',
																	),
																'children'   =>
																	array(),
															),
														6 =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E5E7F2',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														7 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Speed, 120 Market St #45689, New York, CA10010',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '36px 25px 12px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'line-height' => '1.47',
																		'font-size'   => '15px',
																		'font-family' => 'Arial',
																		'font-weight' => '400',
																	),
																'children'   =>
																	array(),
															),
														8 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => '<u><b>Contact Us</b></u> | <b><a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;">Email Preference</a></b> | <b><a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;">Unsubscribe</a></b>',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '0px 25px 0px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'font-family' => 'Arial',
																		'line-height' => '1.21',
																		'font-size'   => '14px',
																		'font-style'  => 'normal',
																	),
																'children'   =>
																	array(),
															),
													),
											),
									),
							),
					),
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/that-was-speed.jpg',
				),
				array(
					'id'              => 5,
					'is_pro'          => false,
					'title'           => 'Welcome Email',
					'json_content'    => array(
						'subject'  => 'Welcome to MINT CRM email',
						'subTitle' => 'Nice to meet you!',
						'content'  =>
							array(
								'type'       => 'page',
								'data'       =>
									array(
										'value' =>
											array(
												'breakpoint'     => '480px',
												'headAttributes' => '',
												'font-size'      => '14px',
												'line-height'    => '1.7',
												'headStyles'     =>
													array(),
												'fonts'          =>
													array(),
												'responsive'     => true,
												'font-family'    => 'lucida Grande,Verdana,Microsoft YaHei',
												'text-color'     => '#000000',
											),
									),
								'attributes' =>
									array(
										'background-color' => '#ececec',
										'width'            => '600px',
										'css-class'        => 'mjml-body',
									),
								'children'   =>
									array(
										0 =>
											array(
												'type'       => 'advanced_wrapper',
												'data'       =>
													array(
														'value' =>
															array(),
													),
												'attributes' =>
													array(
														'padding'          => '20px 24px 48px 24px',
														'border'           => 'none',
														'direction'        => 'ltr',
														'text-align'       => 'center',
														'background-color' => '#F4F5FB',
														'background-url'   => '',
													),
												'children'   =>
													array(
														0  =>
															array(
																'type'       => 'advanced_image',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'   => 'center',
																		'height'  => 'auto',
																		'padding' => '0px 0px 20px 0px',
																		'src'     => $image_path . '/boom-logo.png',
																		'width'   => '46px',
																	),
																'children'   =>
																	array(),
															),
														1  =>
															array(
																'type'       => 'advanced_hero',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'background-color'    => '#ffffff',
																		'background-position' => 'center center',
																		'mode'                => 'fluid-height',
																		'padding'             => '40px 40px 45px 40px',
																		'vertical-align'      => 'top',
																		'background-url'      => '',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Welcome to Boom',
																							),
																					),
																				'attributes' =>
																					array(
																						'padding'     => '0px 5px 14px 5px',
																						'align'       => 'center',
																						'color'       => '#2C2A2A',
																						'font-size'   => '30px',
																						'line-height' => '1.2',
																						'font-family' => 'Arial',
																						'font-weight' => '600',
																					),
																				'children'   =>
																					array(),
																			),
																		1 =>
																			array(
																				'type'       => 'text',
																				'data'       =>
																					array(
																						'value' =>
																							array(
																								'content' => 'Here are the details to get started with your new Boom workspace, along with useful tips and instructions.<br>',
																							),
																					),
																				'attributes' =>
																					array(
																						'align'            => 'center',
																						'background-color' => '#414141',
																						'color'            => '#8189A9',
																						'font-weight'      => 'normal',
																						'border-radius'    => '3px',
																						'padding'          => '0px 0px 37px 0px',
																						'inner-padding'    => '10px 25px 10px 25px',
																						'line-height'      => '1.75',
																						'target'           => '_blank',
																						'vertical-align'   => 'middle',
																						'border'           => 'none',
																						'text-align'       => 'center',
																						'href'             => '#',
																						'font-size'        => '16px',
																						'font-family'      => 'Arial',
																					),
																				'children'   =>
																					array(),
																			),
																		2 =>
																			array(
																				'type'       => 'advanced_image',
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'attributes' =>
																					array(
																						'align'   => 'center',
																						'height'  => 'auto',
																						'padding' => '0px 0px 0px 0px',
																						'src'     => $image_path . '/boom-hero.png',
																					),
																				'children'   =>
																					array(),
																			),
																	),
															),
														2  =>
															array(
																'type'       => 'advanced_spacer',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'height'  => '24px',
																		'padding' => '   ',
																	),
																'children'   =>
																	array(),
															),
														3  =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Tips To Get Started',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'                    => '40px 25px 32px 25px',
																		'align'                      => 'center',
																		'container-background-color' => '#ffffff',
																		'font-family'                => 'Arial',
																		'font-size'                  => '26px',
																		'line-height'                => '1.38',
																		'font-style'                 => 'normal',
																		'color'                      => '#2C2A2A',
																		'font-weight'                => '600',
																	),
																'children'   =>
																	array(),
															),
														4  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 0px 0px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'            =>
																							array(
																								0 => '25%',
																								1 => '25%',
																								2 => '25%',
																								3 => '25%',
																							),
																						'padding'          => '0px 40px 0px 40px',
																						'background-color' => '#ffffff',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/invite-icon.png',
																										'width'   => '70px',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Invite Teammates',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '24px 0px 10px 0px',
																										'align'       => 'left',
																										'font-family' => 'Arial',
																										'font-size'   => '18px',
																										'line-height' => '1.11',
																										'font-weight' => '600',
																										'color'       => '#2C2A2A',
																									),
																								'children'   =>
																									array(),
																							),
																						2 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Invite everyone that\'s part of your team and organize your work in one place.',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 40px 40px 0px',
																										'align'       => 'left',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																										'font-family' => 'Arial',
																										'color'       => '#8189A9',
																										'font-weight' => '400',
																									),
																								'children'   =>
																									array(),
																							),
																						3 =>
																							array(
																								'type'       => 'advanced_divider',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'        => 'center',
																										'border-width' => '1px',
																										'border-style' => 'solid',
																										'border-color' => '#EBEBEB',
																										'padding'      => '0px 0px 40px 0px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														5  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 0px 0px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'            =>
																							array(
																								0 => '25%',
																								1 => '25%',
																								2 => '25%',
																								3 => '25%',
																							),
																						'padding'          => '0px 40px 0px 40px',
																						'background-color' => '#ffffff',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/create-channels-icon.png',
																										'width'   => '70px',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Create Channels',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '24px 0px 10px 0px',
																										'align'       => 'left',
																										'font-family' => 'Arial',
																										'font-size'   => '18px',
																										'line-height' => '1.11',
																										'font-weight' => '600',
																										'color'       => '#2C2A2A',
																									),
																								'children'   =>
																									array(),
																							),
																						2 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Distribute people into multiple channels to carry out tasks, for example, for each department or each project.',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 40px 40px 0px',
																										'align'       => 'left',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																										'font-family' => 'Arial',
																										'color'       => '#8189A9',
																										'font-weight' => '400',
																									),
																								'children'   =>
																									array(),
																							),
																						3 =>
																							array(
																								'type'       => 'advanced_divider',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'        => 'center',
																										'border-width' => '1px',
																										'border-style' => 'solid',
																										'border-color' => '#EBEBEB',
																										'padding'      => '0px 0px 40px 0px',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														6  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 0px 0px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'            =>
																							array(
																								0 => '25%',
																								1 => '25%',
																								2 => '25%',
																								3 => '25%',
																							),
																						'padding'          => '0px 40px 0px 40px',
																						'background-color' => '#ffffff',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_image',
																								'data'       =>
																									array(
																										'value' =>
																											array(),
																									),
																								'attributes' =>
																									array(
																										'align'   => 'left',
																										'height'  => 'auto',
																										'padding' => '0px 0px 0px 0px',
																										'src'     => $image_path . '/download-icon.png',
																										'width'   => '70px',
																									),
																								'children'   =>
																									array(),
																							),
																						1 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Use The Boom App',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '24px 0px 10px 0px',
																										'align'       => 'left',
																										'font-family' => 'Arial',
																										'font-size'   => '18px',
																										'line-height' => '1.11',
																										'font-weight' => '600',
																										'color'       => '#2C2A2A',
																									),
																								'children'   =>
																									array(),
																							),
																						2 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Download the Boom App on your desktop or mac for a better experience.',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'     => '0px 40px 50px 0px',
																										'align'       => 'left',
																										'font-size'   => '16px',
																										'line-height' => '1.63',
																										'font-family' => 'Arial',
																										'color'       => '#8189A9',
																										'font-weight' => '400',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														7  =>
															array(
																'type'       => 'advanced_button',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Boom Tutorials',
																			),
																	),
																'attributes' =>
																	array(
																		'align'                      => 'center',
																		'background-color'           => '#0064FF',
																		'color'                      => '#ffffff',
																		'font-weight'                => '600',
																		'border-radius'              => '6px',
																		'padding'                    => '0px 25px 30px 25px',
																		'inner-padding'              => '15px 36px 15px 36px',
																		'line-height'                => '1',
																		'target'                     => '_blank',
																		'vertical-align'             => 'middle',
																		'border'                     => 'none',
																		'text-align'                 => 'center',
																		'href'                       => '#',
																		'container-background-color' => '#ffffff',
																		'font-family'                => 'Arial',
																		'font-size'                  => '15px',
																		'letter-spacing'             => '',
																	),
																'children'   =>
																	array(),
															),
														8  =>
															array(
																'type'       => 'advanced_section',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'noWrap' => false,
																			),
																	),
																'attributes' =>
																	array(
																		'padding'             => '0px 0px 50px 0px',
																		'background-repeat'   => 'repeat',
																		'background-size'     => 'auto',
																		'background-position' => 'top center',
																		'border'              => 'none',
																		'direction'           => 'ltr',
																		'text-align'          => 'center',
																		'background-color'    => '#ffffff',
																	),
																'children'   =>
																	array(
																		0 =>
																			array(
																				'type'       => 'advanced_column',
																				'attributes' =>
																					array(
																						'width'   => '70%',
																						'padding' => '0px 0px 0px 0px',
																					),
																				'data'       =>
																					array(
																						'value' =>
																							array(),
																					),
																				'children'   =>
																					array(
																						0 =>
																							array(
																								'type'       => 'advanced_text',
																								'data'       =>
																									array(
																										'value' =>
																											array(
																												'content' => 'Have questions or need help? Reach us at <u><font color="#4a90e2">boom@gmail.com</font></u>.',
																											),
																									),
																								'attributes' =>
																									array(
																										'padding'                    => '0px 25px 1px 25px',
																										'align'                      => 'center',
																										'container-background-color' => '#ffffff',
																										'color'                      => '#8189A9',
																										'font-family'                => 'Arial',
																										'font-size'                  => '16px',
																										'line-height'                => '1.63',
																										'font-weight'                => '400',
																									),
																								'children'   =>
																									array(),
																							),
																					),
																			),
																	),
															),
														9  =>
															array(
																'type'       => 'advanced_social',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'elements' =>
																					array(
																						0 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $pinterest,
																								'content' => '',
																							),
																						1 =>
																							array(
																								'href'    => '#',
																								'target'  => '_blank',
																								'src'     => $image_path . $facebook,
																								'content' => '',
																							),
																						2 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $instagram,
																								'content' => '',
																							),
																						3 =>
																							array(
																								'href'    => '',
																								'target'  => '_blank',
																								'src'     => $image_path . $twitter,
																								'content' => '',
																							),
																					),
																			),
																	),
																'attributes' =>
																	array(
																		'align'         => 'center',
																		'color'         => '#333333',
																		'mode'          => 'horizontal',
																		'font-size'     => '13px',
																		'font-weight'   => 'normal',
																		'border-radius' => '3px',
																		'padding'       => '36px 25px 36px 25px',
																		'inner-padding' => '4px 5px 4px 5px',
																		'line-height'   => '22px',
																		'text-padding'  => '4px 4px 4px 0px',
																		'icon-padding'  => '0px',
																		'icon-size'     => '40px',
																	),
																'children'   =>
																	array(),
															),
														10 =>
															array(
																'type'       => 'advanced_divider',
																'data'       =>
																	array(
																		'value' =>
																			array(),
																	),
																'attributes' =>
																	array(
																		'align'        => 'center',
																		'border-width' => '1px',
																		'border-style' => 'solid',
																		'border-color' => '#E5E7F2',
																		'padding'      => '0px 0px 0px 0px',
																	),
																'children'   =>
																	array(),
															),
														11 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => 'Boom Inc., 120 Market St #45689, New York, CA10010',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '36px 25px 12px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'line-height' => '1.47',
																		'font-size'   => '15px',
																		'font-family' => 'Arial',
																		'font-weight' => '400',
																	),
																'children'   =>
																	array(),
															),
														12 =>
															array(
																'type'       => 'advanced_text',
																'data'       =>
																	array(
																		'value' =>
																			array(
																				'content' => '<u><b>Contact Us</b></u> | <b><a href="{{link.preference}}" target="_blank" style="color: inherit; text-decoration: underline;">Email Preference</a></b> | <b><a href="{{link.unsubscribe}}" target="_blank" style="color: inherit; text-decoration: underline;">Unsubscribe</a></b>',
																			),
																	),
																'attributes' =>
																	array(
																		'padding'     => '0px 25px 0px 25px',
																		'align'       => 'center',
																		'color'       => '#8189A9',
																		'font-family' => 'Arial',
																		'line-height' => '1.21',
																		'font-size'   => '14px',
																		'font-style'  => 'normal',
																	),
																'children'   =>
																	array(),
															),
													),
											),
									),
							),
					),
					'html_content'    => '',
					'thumbnail_image' => $image_path . '/thumbnails/welcome-to-boom.jpg',
				),
			)
		);
	}
}