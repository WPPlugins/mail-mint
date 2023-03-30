<?php
/**
 * Storage for Form Template Controller
 *
 * Core base controller for managing and interacting with REST API items.
 *
 * @author   MRM Team
 * @category API
 * @package  MRM
 * @since    1.0.0
 */

namespace MailMint\App\Internal\FormBuilder;

use Mint\Mrm\Internal\Traits\Singleton;
/**
 * This is the Class for Form template
 *
 * @package MailMint\App\Internal\FormBuilder
 */
class Storage {

	use Singleton;

	/**
	 * Set All Template In array.
	 *
	 * @return \string[][]
	 */
	public static function get_form_templates() {
		$image_path = plugins_url( 'img', __FILE__ );
		$forms      = array(
			// ----10% discount on burger (popup)------
			array(
				'id'             => '1',
				'title'          => 'Coupon Discount - Burger Shop',
				'form_position'  => 'popup',
				'type'           => 'free',
				'featured_image' => $image_path . '/ten-percent-discount.jpg',
				'content'        => '<!-- wp:columns {"verticalAlignment":"center","backgroundColor":"black"} -->
                <div class="wp-block-columns are-vertically-aligned-center has-black-background-color has-background"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":236,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image size-full"><img src="' . $image_path . '/content_image/10-percent-off-on-burger.png" alt="" class="wp-image-236"/></figure>
                <!-- /wp:image --></div>
                <!-- /wp:column -->
                
                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":50}},"textColor":"white"} -->
                <h1 class="has-text-align-center has-white-color has-text-color" style="font-size:50px">10% Off Your Next <mark style="background-color:rgba(0, 0, 0, 0);color:#d68743" class="has-inline-color">Order</mark></h1>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"textColor":"white","fontSize":"small"} -->
                <p class="has-text-align-center has-white-color has-text-color has-small-font-size" style="font-style:normal;font-weight:400">Subscribe to our valued customers\' list and claim your coupon to get a 10% discount the next time you dine in.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"inputTextColor":"#9398a5","inputBgColor":"#000000","inputBorderRadius":8,"inputBorderColor":"#232323"} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:12px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#000000;color:#9398a5;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#232323" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#d68743","buttonBorderRadius":8,"buttonText":"Subscribe Now","buttonWidth":100,"buttonFontSize":18,"paddingTopBottom":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#d68743;color:;border-radius:8px;padding:20px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:18px;border-width:0;border-color:;width:100%">Subscribe Now</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:52:52"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ----sofa (popup)------
			array(
				'id'             => '2',
				'title'          => 'First Order Discount - Furniture Shop',
				'form_position'  => 'popup',
				'type'           => 'free',
				'featured_image' => $image_path . '/sofa.jpg',
				'content'        => '<!-- wp:columns {"verticalAlignment":"center","style":{"border":{"radius":"16px"}},"backgroundColor":"white"} -->
                <div class="wp-block-columns are-vertically-aligned-center has-white-background-color has-background" style="border-radius:16px"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":254,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image size-full"><img src="' . $image_path . '/content_image/sofa.png" alt="" class="wp-image-254"/></figure>
                <!-- /wp:image --></div>
                <!-- /wp:column -->
                
                                  
                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":50}},"textColor":"primary"} -->
                <h1 class="has-text-align-center has-primary-color has-text-color" style="font-size:50px">Get 10% OFF</h1>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"},"color":{"text":"#9398a5"}},"fontSize":"small"} -->
                <p class="has-text-align-center has-text-color has-small-font-size" style="color:#9398a5;font-style:normal;font-weight:500">Sign up for a 10% discount on your first order!</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"inputTextColor":"#9398a5","inputBgColor":"#fff","inputBorderRadius":8,"inputBorderColor":"#e9e9e9"} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:12px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#fff;color:#9398a5;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#FFFFFF","buttonBgColor":"#70a197","buttonBorderRadius":8,"buttonText":"Subscribe Now","buttonWidth":100,"typography":{"openTypography":true,"weight":600,"family":"Arial","type":"sans-serif"},"buttonFontSize":18,"paddingTopBottom":17} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#70a197;color:#FFFFFF;border-radius:8px;padding:17px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-family:Arial;font-size:18px;border-width:0;border-color:;width:100%">Subscribe Now</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:11:48"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------yoga (fixed on bottom)------
			array(
				'id'             => '3',
				'title'          => 'Ticket Discount - Yoga Summit',
				'form_position'  => 'fixed-on-bottom',
				'featured_image' => $image_path . '/yoga.jpg',
				'type'           => 'free',
				'content'        => '<!-- wp:columns {"verticalAlignment":"center","style":{"color":{"background":"#fd7e6d"}}} -->
                <div class="wp-block-columns are-vertically-aligned-center has-background" style="background-color:#fd7e6d"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"typography":{"fontSize":24,"fontStyle":"normal","fontWeight":"700"}},"textColor":"white"} -->
                <h2 class="has-white-color has-text-color" style="font-size:24px;font-style:normal;font-weight:700">Save 50% on Yoga Summit tickets until December 31.</h2>
                <!-- /wp:heading --></div>
                <!-- /wp:column -->
                
                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:mrmformfield/email-field-block {"rowSpacing":0,"labelSpacing":0} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:0px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:0px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:5px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block --></div>
                <!-- /wp:column -->
                
                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:mrmformfield/mrm-button-block {"rowSpacing":0,"buttonTextColor":"#FFFFFF","buttonBgColor":"#000000","paddingTopBottom":13} -->
                <div class="mrm-form-group submit" style="margin-bottom:0px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#000000;color:#FFFFFF;border-radius:5px;padding:13px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:%">Submit</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"fixed-on-bottom","form_animation":"fade-in","close_button_color":"#333333","close_background_color":"#fd7e6d"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:55:58"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------don't miss out (flyins)------
			array(
				'id'             => '4',
				'title'          => 'Join The Deals\' List',
				'form_position'  => 'flyins',
				'type'           => 'free',
				'featured_image' => $image_path . '/dont-miss-out.jpg',
				'content'        => '<!-- wp:group {"layout":{"type":"constrained","wideSize":"436px"}} -->
                <div class="wp-block-group"><!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column {"width":"100%"} -->
                <div class="wp-block-column" style="flex-basis:100%"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:columns {"backgroundColor":"white"} -->
                <div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top"} -->
                <div class="wp-block-column is-vertically-aligned-top"><!-- wp:image {"align":"center","id":256,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/content_image/envelope.png" alt="" class="wp-image-256"/></figure>
                <!-- /wp:image -->
                
                <!-- wp:heading {"textAlign":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"color":{"text":"#2d3149"}},"fontSize":"larger"} -->
                <h2 class="has-text-align-center has-text-color has-larger-font-size" style="color:#2d3149;font-style:normal;font-weight:700">Don\'t Miss Out</h2>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#9398a5"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#9398a5;font-size:16px">Subscribe to get exclusive deals sent directly to your email.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"inputBorderRadius":8,"inputBorderColor":"#e2e2e2"} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:12px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e2e2e2" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#296763","buttonBorderRadius":8,"buttonText":"Subscribe","buttonAlign":"center","buttonWidth":100,"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:center"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#296763;color:#ffffff;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:20px;border-width:0;border-color:;width:100%">Subscribe</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group --></div>
                <!-- /wp:group --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:01:18"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------Newsletter (flyins)------
			array(
				'id'             => '5',
				'title'          => 'Newsletter Subscription',
				'form_position'  => 'flyins',
				'type'           => 'free',
				'featured_image' => $image_path . '/newsletter.jpg',
				'content'        => '<!-- wp:group {"layout":{"type":"constrained","wideSize":"436px"}} -->
                <div class="wp-block-group"><!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column {"width":"100%"} -->
                <div class="wp-block-column" style="flex-basis:100%"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:group {"layout":{"type":"constrained"}} -->
                <div class="wp-block-group"><!-- wp:columns {"backgroundColor":"white"} -->
                <div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top"} -->
                <div class="wp-block-column is-vertically-aligned-top"><!-- wp:image {"align":"center","id":259,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/content_image/envelope2.png" alt="" class="wp-image-259"/></figure>
                <!-- /wp:image -->
                
                <!-- wp:heading {"textAlign":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"32px"},"color":{"text":"#2d3149"}}} -->
                <h2 class="has-text-align-center has-text-color" style="color:#2d3149;font-size:32px;font-style:normal;font-weight:700">Subscribe To Our Newsletter</h2>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#9398a5"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#9398a5;font-size:16px">Join our mailing list to receive the latest news and updates from our team.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"inputBorderRadius":8,"inputBorderColor":"#e2e2e2"} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:12px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e2e2e2" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#6e42d3","buttonBorderRadius":8,"buttonText":"Subscribe","buttonAlign":"center","buttonWidth":100,"typography":{"openTypography":true,"weight":600,"family":"Arial","type":"sans-serif"},"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:center"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#6e42d3;color:#ffffff;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-family:Arial;font-size:20px;border-width:0;border-color:;width:100%">Subscribe</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group --></div>
                <!-- /wp:group --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#ffffff","close_background_color":"#888d93"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:39:39"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// It's pro
			// ------Black Friday Sale (popup)------!

			array(
				'id'             => '6',
				'title'          => 'Black Friday Sale',
				'form_position'  => 'popup',
				'type'           => 'is-pro',
				'featured_image' => $image_path . '/black_friday.jpg',
			),

			// ------Dive In (popup)------!
			array(
				'id'             => '7',
				'title'          => 'Dive In!',
				'form_position'  => 'popup',
				'type'           => 'is-pro',
				'featured_image' => $image_path . '/dive_in.jpg',
			),

			// ------Scared In (popup)------!
			array(
				'id'             => '8',
				'title'          => 'Boo! Don\'t Be Scared!',
				'form_position'  => 'popup',
				'type'           => 'is-pro',
				'featured_image' => $image_path . '/Boo.jpeg',
			),

			// It's free.
			// ------Get Free Shipping Fast (popup)------!

			array(
				'id'             => '9',
				'title'          => 'Get Free Shipping Fast',
				'form_position'  => 'popup',
				'type'           => 'free',
				'featured_image' => $image_path . '/shipping.png',
				'content'        => '<!-- wp:columns {"backgroundColor":"white"} -->
                <div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top","width":""} -->
                <div class="wp-block-column is-vertically-aligned-top"><!-- wp:cover {"url":"' . $image_path . '/content_image/Shipping-Fast.png","id":55,"dimRatio":0,"focalPoint":{"x":0.34,"y":0.43},"isDark":false,"style":{"color":{}}} -->
                <div class="wp-block-cover is-light"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-55" alt="" src="http://localhost:10018/wp-content/plugins/mail-mint/app/Internal/FormBuilder/templates/img/content_image/Shipping-Fast.png" style="object-position:34% 43%" data-object-fit="cover" data-object-position="34% 43%"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","fontSize":"large"} -->
                <p class="has-text-align-center has-large-font-size"></p>
                <!-- /wp:paragraph --></div></div>
                <!-- /wp:cover -->
                
                <!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":56,"fontStyle":"normal","fontWeight":"700"},"color":{"text":"#323232"},"spacing":{"margin":{"top":"20px"}}}} -->
                <h1 class="has-text-align-center has-text-color" style="color:#323232;margin-top:20px;font-size:56px;font-style:normal;font-weight:700">Get Free Shipping Fast</h1>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"color":{"text":"#9398a5"},"spacing":{"margin":{"top":"10px","right":"0px","bottom":"30px","left":"0px"}},"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"medium"} -->
                <p class="has-text-align-center has-text-color has-medium-font-size" style="color:#9398a5;margin-top:10px;margin-right:0px;margin-bottom:30px;margin-left:0px;font-style:normal;font-weight:400">And there’s more to that—be the first to hear about<br> exclusive deals and new arrivals.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"emailPlaceholder":"Enter your email","rowSpacing":20,"inputBorderRadius":8,"inputPaddingTop":15,"inputPaddingRight":20,"inputPaddingBottom":15,"inputPaddingLeft":20} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:20px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Enter your email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:15px;padding-right:20px;padding-bottom:15px;padding-left:20px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#323232","buttonBgColor":"#ffc82c","buttonBorderRadius":8,"buttonText":"Get Free Shipping","buttonWidth":100,"typography":{"openTypography":true,"weight":600},"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#ffc82c;color:#323232;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-size:20px;border-width:0;border-color:;width:100%">Get Free Shipping</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#333333d1"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#333333d1;font-size:16px">We don’t spam! Read more in our<a href="#" style="color:#323232cc;"> privacy policy</a></p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-02-13","time":"11:08:35"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),
			// It's free.
			// ------Don’t Miss Out! (popup)------!

			array(
				'id'             => '10',
				'title'          => 'Don’t Miss Out!',
				'form_position'  => 'popup',
				'type'           => 'free',
				'featured_image' => $image_path . '/miss_out.jpg',
				'content'        => '<!-- wp:columns {"backgroundColor":"white"} -->
                <div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top"} -->
                <div class="wp-block-column is-vertically-aligned-top"><!-- wp:cover {"url":"' . $image_path . '/content_image/Dont-Miss-Out-3.png","id":23,"dimRatio":0,"focalPoint":{"x":0.59,"y":0.52},"style":{"color":{}}} -->
                <div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-23" alt="" src="http://localhost:10018/wp-content/plugins/mail-mint/app/Internal/FormBuilder/templates/img/content_image/Dont-Miss-Out-3.png" style="object-position:59% 52%" data-object-fit="cover" data-object-position="59% 52%"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","fontSize":"large"} -->
                <p class="has-text-align-center has-large-font-size"></p>
                <!-- /wp:paragraph --></div></div>
                <!-- /wp:cover -->
                
                <!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":56},"color":{"text":"#232b69"},"spacing":{"margin":{"top":"30px","bottom":"0px"}}}} -->
                <h1 class="has-text-align-center has-text-color" style="color:#232b69;margin-top:30px;margin-bottom:0px;font-size:56px;font-style:normal;font-weight:700">Don\'t Miss Out</h1>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"align":"center","style":{"color":{"text":"#9398a5"},"spacing":{"margin":{"bottom":"25px","top":"10px"}}},"fontSize":"medium"} -->
                <p class="has-text-align-center has-text-color has-medium-font-size" style="color:#9398a5;margin-top:10px;margin-bottom:25px">Subscribe to our email newsletter today to receive updates on<br> the latest news, tutorials, and amazing offers!</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:mrmformfield/email-field-block {"inputBorderRadius":8,"inputPaddingTop":12,"inputPaddingBottom":12} -->
                <div class="mrm-form-group email alignment-left" style="margin-bottom:12px ;width:% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:12px;padding-right:14px;padding-bottom:12px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"/></div></div>
                <!-- /wp:mrmformfield/email-field-block -->
                
                <!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#1f115e","buttonBorderRadius":8,"buttonText":"Join The Club","buttonWidth":100,"typography":{"openTypography":true,"weight":600},"buttonFontSize":18} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#1f115e;color:;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-size:18px;border-width:0;border-color:;width:100%">Join The Club</button><div id="mint-google-recaptcha"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->
                
                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#9398a5"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#9398a5;font-size:16px">We don’t spam! Read more in our<a href="#" style="color:#9398a5;"> privacy policy</a></p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'       => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-02-13","time":"11:08:35"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),

		);
		return apply_filters( 'mailmint_form_template', $forms );
	}

	/**
	 * Get Form By id.
	 *
	 * @param string $id Pass Form ID for get Details.
	 * @return array|string[]
	 */
	public static function get_form( $id ) {
		$forms           = self::get_form_templates();
		$get_single_form = array();
		foreach ( $forms as $key => $value ) {
			if ( $value['id'] === $id ) {
				$get_single_form = $value;
			}
		}
		return $get_single_form;
	}

}
