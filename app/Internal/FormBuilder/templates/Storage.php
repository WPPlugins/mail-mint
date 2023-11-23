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
				'id'              => '1',
				'title'           => 'Coupon Discount - Burger Shop',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/ten-percent-discount.jpg',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","backgroundColor":"black"} -->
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
                <p class="has-text-align-center has-white-color has-text-color has-small-font-size" style="font-style:normal;font-weight:400">Subscribe to our valued customer\'s list and claim your coupon to get a 10% discount the next time you dine in.</p>
                <!-- /wp:paragraph -->

				<!-- wp:mrmformfield/email-field-block {"inputTextColor":"#9398a5","inputBgColor":"#000000","inputBorderRadius":8,"inputBorderColor":"#232323"} -->
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#000000;color:#9398a5;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#232323" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#d68743","buttonBorderRadius":8,"buttonText":"Subscribe Now","buttonWidth":100,"buttonFontSize":18,"paddingTopBottom":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#d68743;color:;border-radius:8px;padding:20px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:18px;border-width:0;border-color:;width:100%">Subscribe Now</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:52:52"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ----sofa (popup)------
			array(
				'id'              => '2',
				'title'           => 'First Order Discount - Furniture Shop',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/sofa.jpg',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","style":{"border":{"radius":"16px"}},"backgroundColor":"white"} -->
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
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#fff;color:#9398a5;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#FFFFFF","buttonBgColor":"#70a197","buttonBorderRadius":8,"buttonText":"Subscribe Now","buttonWidth":100,"typography":{"openTypography":true,"weight":600,"family":"Arial","type":"sans-serif"},"buttonFontSize":18,"paddingTopBottom":17} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#70a197;color:#FFFFFF;border-radius:8px;padding:17px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-family:Arial;font-size:18px;border-width:0;border-color:;width:100%">Subscribe Now</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:11:48"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------yoga (fixed on bottom)------
			array(
				'id'              => '3',
				'title'           => 'Ticket Discount - Yoga Summit',
				'form_position'   => 'fixed-on-bottom',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'featured_image'  => $image_path . '/yoga.jpg',
				'type'            => 'free',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","style":{"color":{"background":"#fd7e6d"}}} -->
                <div class="wp-block-columns are-vertically-aligned-center has-background" style="background-color:#fd7e6d"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"typography":{"fontSize":24,"fontStyle":"normal","fontWeight":"700"}},"textColor":"white"} -->
                <h2 class="has-white-color has-text-color" style="font-size:24px;font-style:normal;font-weight:700">Save 50% on Yoga Summit tickets until December 31.</h2>
                <!-- /wp:heading --></div>
                <!-- /wp:column -->

				<!-- wp:column {"verticalAlignment":"center"} -->
				<div class="wp-block-column is-vertically-aligned-center"><!-- wp:columns -->
				<div class="wp-block-columns"><!-- wp:column -->
				<div class="wp-block-column"><!-- wp:mrmformfield/email-field-block {"rowSpacing":0,"labelSpacing":0} -->
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:0px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:0px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:5px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block --></div>
				<!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:mrmformfield/mrm-button-block {"rowSpacing":0,"buttonTextColor":"#FFFFFF","buttonBgColor":"#000000","paddingTopBottom":13} -->
                <div class="mrm-form-group submit" style="margin-bottom:0px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#000000;color:#FFFFFF;border-radius:5px;padding:13px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:%">Submit</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"fixed-on-bottom","form_animation":"fade-in","close_button_color":"#333333","close_background_color":"#fd7e6d"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:55:58"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------don't miss out (flyins)------
			array(
				'id'              => '4',
				'title'           => 'Join The Deals\' List',
				'form_position'   => 'flyins',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/dont-miss-out.jpg',
				'content'         => '<!-- wp:group {"layout":{"type":"constrained","wideSize":"436px"}} -->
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
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e2e2e2" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#296763","buttonBorderRadius":8,"buttonText":"Subscribe","buttonAlign":"center","buttonWidth":100,"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:center"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#296763;color:#ffffff;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:20px;border-width:0;border-color:;width:100%">Subscribe</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group --></div>
                <!-- /wp:group --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:01:18"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// ------Newsletter (flyins)------
			array(
				'id'              => '5',
				'title'           => 'Newsletter Subscription',
				'form_position'   => 'flyins',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/newsletter.jpg',
				'content'         => '<!-- wp:group {"layout":{"type":"constrained","wideSize":"436px"}} -->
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
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e2e2e2" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#6e42d3","buttonBorderRadius":8,"buttonText":"Subscribe","buttonAlign":"center","buttonWidth":100,"typography":{"openTypography":true,"weight":600,"family":"Arial","type":"sans-serif"},"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:center"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#6e42d3;color:#ffffff;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-family:Arial;font-size:20px;border-width:0;border-color:;width:100%">Subscribe</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group --></div>
                <!-- /wp:group --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:group -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#ffffff","close_background_color":"#888d93"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2022-12-22","time":"11:39:39"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""}}}',
			),

			// It's pro
			// ------Black Friday Sale (popup)------!

			array(
				'id'              => '6',
				'title'           => 'Black Friday Sale',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/black_friday.jpg',
			),

			// ------Dive In (popup)------!
			array(
				'id'              => '7',
				'title'           => 'Dive In!',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/dive_in.jpg',
			),

			// ------Scared In (popup)------!
			array(
				'id'              => '8',
				'title'           => 'Boo! Don\'t Be Scared!',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/Boo.jpeg',
			),

			// It's free.
			// ------Get Free Shipping Fast (popup)------!

			array(
				'id'              => '9',
				'title'           => 'Get Free Shipping Fast',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/shipping.png',
				'content'         => ' <!-- wp:columns {"backgroundColor":"white"} -->
				<div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top","width":""} -->
				<div class="wp-block-column is-vertically-aligned-top"><!-- wp:cover {"url":"' . $image_path . '/content_image/Shipping-Fast.png","id":55,"dimRatio":0,"focalPoint":{"x":0.34,"y":0.43},"isDark":false,"style":{"color":{}}} -->
				<div class="wp-block-cover is-light"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-55" alt="" src="' . $image_path . '/content_image/Shipping-Fast.png" style="object-position:34% 43%" data-object-fit="cover" data-object-position="34% 43%"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","fontSize":"large"} -->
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
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:20px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Enter your email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:15px;padding-right:20px;padding-bottom:15px;padding-left:20px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#323232","buttonBgColor":"#ffc82c","buttonBorderRadius":8,"buttonText":"Get Free Shipping","buttonWidth":100,"typography":{"openTypography":true,"weight":600},"buttonFontSize":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#ffc82c;color:#323232;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-size:20px;border-width:0;border-color:;width:100%">Get Free Shipping</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#333333d1"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#333333d1;font-size:16px">We don’t spam! Read more in our<a href="#" style="color:#323232cc;"> privacy policy</a></p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-02-13","time":"11:08:35"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),
			// It's free.
			// ------Don’t Miss Out! (popup)------!

			array(
				'id'              => '10',
				'title'           => 'Don’t Miss Out!',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/miss_out.jpg',
				'content'         => '<!-- wp:columns {"backgroundColor":"white"} -->
				<div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top"} -->
				<div class="wp-block-column is-vertically-aligned-top"><!-- wp:cover {"url":"' . $image_path . '/content_image/Dont-Miss-Out-3.png","id":23,"dimRatio":0,"focalPoint":{"x":0.59,"y":0.52},"style":{"color":{}}} -->
				<div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-23" alt="" src="' . $image_path . '/content_image/Dont-Miss-Out-3.png" style="object-position:59% 52%" data-object-fit="cover" data-object-position="59% 52%"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","fontSize":"large"} -->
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
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:8px;padding-top:12px;padding-right:14px;padding-bottom:12px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#1f115e","buttonBorderRadius":8,"buttonText":"Join The Club","buttonWidth":100,"typography":{"openTypography":true,"weight":600},"buttonFontSize":18} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#1f115e;color:;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-weight:600;font-size:18px;border-width:0;border-color:;width:100%">Join The Club</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#9398a5"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#9398a5;font-size:16px">We don’t spam! Read more in our<a href="#" style="color:#9398a5;"> privacy policy</a></p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#a7a8b3","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-02-13","time":"11:08:35"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),

			array(
				'id'              => '11',
				'title'           => 'Fashion Store Newsletter',
				'form_position'   => 'default',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/fashionable-img.jpeg',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","backgroundColor":"black","fontSize":"large"} -->
                <div class="wp-block-columns are-vertically-aligned-center has-black-background-color has-background has-large-font-size"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":187,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image size-full"><img src="' . $image_path . '/content_image/first-order-image.png" alt="" class="wp-image-187"/></figure>
                <!-- /wp:image --></div>
                <!-- /wp:column -->

                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":36,"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px"}}},"textColor":"white"} -->
                <h1 class="wp-block-heading has-text-align-center has-white-color has-text-color" style="margin-top:0px;font-size:36px;font-style:normal;font-weight:600">Stay Fashionably Informed!</h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":16},"color":{"text":"#848484"},"spacing":{"margin":{"bottom":"25px","right":"30px","left":"30px","top":"16px"}}}} -->
                <p class="has-text-align-center has-text-color" style="color:#848484;margin-top:16px;margin-right:30px;margin-bottom:25px;margin-left:30px;font-size:16px;font-style:normal;font-weight:400">Sign up to receive the latest fashion trends & exclusive offers straight to your inbox.</p>
                <!-- /wp:paragraph -->

				<!-- wp:mrmformfield/email-field-block {"rowSpacing":14,"labelTypography":{"openTypography":false},"inputTypography":{"openTypography":false},"inputFontSize":16,"inputTextColor":"#e9e9e9","inputBgColor":"#060513","inputBorderRadius":8,"inputBorderColor":"#e9e9e9"} -->
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:14px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#060513;color:#e9e9e9;font-size:16px;border-radius:8px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#701c15","buttonBorderRadius":12,"buttonBorderWidth":0,"buttonText":"Subscribe","buttonWidth":100,"typography":{"openTypography":false},"buttonFontSize":18,"paddingTopBottom":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#701c15;color:#ffffff;border-radius:12px;padding:20px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:18px;border-width:0;border-color:;width:100%">Subscribe</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400"},"color":{"text":"#af9997"}},"fontSize":"small"} -->
                <p class="has-text-align-center has-text-color has-small-font-size" style="color:#af9997;font-style:normal;font-weight:400">We don’t spam! Read more in our privacy policy</p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"default","form_animation":"none","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-06-14","time":"11:24:43"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),

			array(
				'id'              => '12',
				'title'           => 'Basic Newsletter',
				'form_position'   => 'default',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/subscribe.png',
				'content'         => '<!-- wp:columns -->
                <div class="wp-block-columns"><!-- wp:column {"backgroundColor":"white"} -->
                <div class="wp-block-column has-white-background-color has-background"><!-- wp:columns {"style":{"border":{"radius":"20px"},"spacing":{"margin":{"top":"100px","bottom":"100px"}}},"backgroundColor":"white"} -->
                <div class="wp-block-columns has-white-background-color has-background" style="border-radius:20px;margin-top:100px;margin-bottom:100px"><!-- wp:column {"verticalAlignment":"center","width":"30%","backgroundColor":"white"} -->
                <div class="wp-block-column is-vertically-aligned-center has-white-background-color has-background" style="flex-basis:30%"><!-- wp:image {"align":"center","id":186,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/content_image/computer-image.png" alt="" class="wp-image-186"/></figure>
                <!-- /wp:image --></div>
                <!-- /wp:column -->

                <!-- wp:column -->
                <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","level":1,"style":{"color":{"text":"#333333"},"typography":{"fontSize":36,"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px","bottom":"0px","left":"0px","right":"0px"}}}} -->
                <h1 class="wp-block-heading has-text-align-left has-text-color" style="color:#333333;margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px;font-size:36px;font-style:normal;font-weight:600">Subscribe</h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"left","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":16},"spacing":{"margin":{"bottom":"24px","right":"30px","left":"10px","top":"10px"}}},"textColor":"black"} -->
                <p class="has-text-align-left has-black-color has-text-color" style="margin-top:10px;margin-right:30px;margin-bottom:24px;margin-left:10px;font-size:16px;font-style:normal;font-weight:400">Stay in the loop! Sign up for our newsletter today for getting regular updates.</p>
                <!-- /wp:paragraph -->

                <!-- wp:columns -->
				<div class="wp-block-columns"><!-- wp:column {"verticalAlignment":"center"} -->
				<div class="wp-block-column is-vertically-aligned-center"><!-- wp:mrmformfield/email-field-block {"inputBorderRadius":10,"inputPaddingTop":13,"align":"center"} -->
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:10px;padding-top:13px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block --></div>
				<!-- /wp:column -->

                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#5eacf7","buttonBorderRadius":10,"buttonBorderWidth":0,"buttonText":"Sign UP","buttonFontSize":16,"paddingTopBottom":13,"paddingLeftRight":40} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#5eacf7;color:;border-radius:10px;padding:13px 40px;line-height:1;letter-spacing:0;border-style:none;font-size:16px;border-width:0;border-color:;width:%">Sign UP</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"default","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-06-16","time":"07:03:03"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),

			array(
				'id'              => '13',
				'title'           => 'Free Shipping',
				'form_position'   => 'default',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/exclusive-savings.png',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","style":{"color":{"background":"#6a251a"}}} -->
                <div class="wp-block-columns are-vertically-aligned-center has-background" style="background-color:#6a251a"><!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":34,"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px"}}},"textColor":"white"} -->
                <h1 class="wp-block-heading has-text-align-center has-white-color has-text-color" style="margin-top:0px;font-size:34px;font-style:normal;font-weight:600">Exclusive Savings!</h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":16},"color":{"text":"#efcec8"},"spacing":{"margin":{"bottom":"25px","right":"30px","left":"30px"}}}} -->
                <p class="has-text-align-center has-text-color" style="color:#efcec8;margin-right:30px;margin-bottom:25px;margin-left:30px;font-size:16px;font-style:normal;font-weight:400">Sign Up For a Special Coupon Code To Get Free Shipping On Your First Order</p>
                <!-- /wp:paragraph -->

				<!-- wp:mrmformfield/email-field-block {"rowSpacing":14,"labelTypography":{"openTypography":false},"inputTypography":{"openTypography":false},"inputTextColor":"#e9e9e9","inputBgColor":"#6a251a","inputBorderRadius":6,"inputBorderColor":"#e9e9e9"} -->
				<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:14px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#6a251a;color:#e9e9e9;font-size:14px;border-radius:6px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
				<!-- /wp:mrmformfield/email-field-block -->

                <!-- wp:mrmformfield/mrm-button-block {"buttonTextColor":"#ffffff","buttonBgColor":"#fe533b","buttonBorderRadius":6,"buttonText":"Sign UP","buttonWidth":100,"typography":{"openTypography":false},"buttonFontSize":18,"paddingTopBottom":20} -->
                <div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#fe533b;color:#ffffff;border-radius:6px;padding:20px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:18px;border-width:0;border-color:;width:100%">Sign UP</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
                <!-- /wp:mrmformfield/mrm-button-block -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":15},"color":{"text":"#dbb5ae"}}} -->
                <p class="has-text-align-center has-text-color" style="color:#dbb5ae;font-size:15px;font-style:normal;font-weight:400">We don’t spam! Read more in our privacy policy</p>
                <!-- /wp:paragraph --></div>
                <!-- /wp:column -->

                <!-- wp:column {"verticalAlignment":"center"} -->
                <div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":183,"sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/content_image/etq-image.png" alt="" class="wp-image-183"/></figure>
                <!-- /wp:image --></div>
                <!-- /wp:column --></div>
                <!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"default","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-06-16","time":"06:51:53"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true}}}',
			),
            // phpcs:ignore
			// ------eBook Lead Magnet (fixed-on-bottom)------!
		array(
			'id'              => '14',
			'title'           => 'eBook Lead Magnet',
			'form_position'   => 'fixed-on-bottom',
			'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
			'type'            => 'is-pro',
			'featured_image'  => $image_path . '/eBook-lead-magnet.jpg',
		),
			array(
				'id'              => '15',
				'title'           => 'Join The Bunch',
				'form_position'   => 'flyins',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/join-the-bunch.jpg',
			),
			array(
				'id'              => '16',
				'title'           => 'Newsletter Subscription 2',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/newsletter-subscription-2.jpg',
			),
			array(
				'id'              => '17',
				'title'           => 'Offering Special Deal',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/offering-special-deal.png',
			),
			array(
				'id'              => '18',
				'title'           => 'Fashion Update Newsletter',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/fashion-update-newsletter.png',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","backgroundColor":"white"} -->
		<div class="wp-block-columns are-vertically-aligned-center has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":137,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="' . $image_path . '/updated-image.jpg" alt="" class="wp-image-137" style="object-fit:cover"/></figure>
		<!-- /wp:image --></div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"textAlign":"center","level":1,"style":{"color":{"text":"#333333"},"typography":{"fontStyle":"normal","fontWeight":"600"},"spacing":{"margin":{"top":"0px"}}},"fontSize":"large"} -->
		<h1 class="wp-block-heading has-text-align-center has-text-color has-large-font-size" style="color:#333333;margin-top:0px;font-style:normal;font-weight:600"><img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f31f.svg" alt="🌟"> Stay in Style! <img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f31f.svg" alt="🌟"></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":16},"color":{"text":"#848484"},"spacing":{"margin":{"bottom":"25px","right":"30px","left":"30px"}}}} -->
		<p class="has-text-align-center has-text-color" style="color:#848484;margin-right:30px;margin-bottom:25px;margin-left:30px;font-size:16px;font-style:normal;font-weight:400">Be the First to Know About Exclusive Fashion Deals And The Latest Trend Updates From Fashion Experts.</p>
		<!-- /wp:paragraph -->

		<!-- wp:mrmformfield/email-field-block {"emailPlaceholder":"Email Address","inputPaddingTop":15,"inputPaddingBottom":15} -->
		<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email Address" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:5px;padding-top:15px;padding-right:14px;padding-bottom:15px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
		<!-- /wp:mrmformfield/email-field-block -->

		<!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#e64d8e","buttonBorderRadius":6,"buttonText":"Count Me In!","buttonWidth":100,"typography":{"openTypography":false},"buttonFontSize":18,"paddingTopBottom":20} -->
		<div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#e64d8e;color:;border-radius:6px;padding:20px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:18px;border-width:0;border-color:;width:100%">Count Me In!</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
		<!-- /wp:mrmformfield/mrm-button-block -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":15},"color":{"text":"#848484"}}} -->
		<p class="has-text-align-center has-text-color" style="color:#848484;font-size:15px;font-style:normal;font-weight:400">Read our privacy policy for more details.</p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-08-31","time":"06:04:49"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true,"allow_automation_multiple":true},"button_render":{"enable":false,"button_text":"Click Here"},"admin_notification":{"enable":false,"admin_email":"dev-email@flywheel.local"}}}',
			),
			array(
				'id'              => '19',
				'title'           => 'Tech Newsletter',
				'form_position'   => 'flyins',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/tech-newsletter.jpg',
				'content'         => '<!-- wp:columns {"style":{"color":{"background":"#4896fa"}}} -->
		<div class="wp-block-columns has-background" style="background-color:#4896fa"><!-- wp:column -->
		<div class="wp-block-column"><!-- wp:image {"align":"center","id":172,"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/newsletter-image.png" alt="" class="wp-image-172"/></figure>
		<!-- /wp:image -->

		<!-- wp:heading {"textAlign":"center","level":1,"textColor":"white","fontSize":"large"} -->
		<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-large-font-size">Technically Trendy Insights!</h1>
		<!-- /wp:heading -->

		<!-- wp:group {"layout":{"type":"constrained"}} -->
		<div class="wp-block-group"><!-- wp:paragraph {"align":"center","textColor":"white","fontSize":"small"} -->
		<p class="has-text-align-center has-white-color has-text-color has-small-font-size">Keep in touch with the latest trends in the tech industry! Get the newest updates on <br>web development trends, cutting-edge technologies, and success stories that inspire.</p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:group --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->

		<!-- wp:columns {"style":{"color":{"background":"#297de8"}}} -->
		<div class="wp-block-columns has-background" style="background-color:#297de8"><!-- wp:column -->
		<div class="wp-block-column"><!-- wp:mrmformfield/first-name-block {"firstNamePlaceholder":"Your Name","labelSpacing":0} -->
		<div class="mrm-form-group mrm-input-group alignment-left first-name" style="margin-bottom:12px;width:% ;max-width:px "><label for="mrm-first-name" style="color:#363B4E;margin-bottom:0px"></label><div class="input-wrapper"><input type="text" name="first_name" id="mrm-first-name" placeholder="Your Name" style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:5px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8"/></div></div>
		<!-- /wp:mrmformfield/first-name-block -->

		<!-- wp:mrmformfield/email-field-block {"labelSpacing":0} -->
		<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:12px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:0px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#7A8B9A;font-size:14px;border-radius:5px;padding-top:11px;padding-right:14px;padding-bottom:11px;padding-left:14px;border-style:solid;border-width:1px;border-color:#DFE1E8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
		<!-- /wp:mrmformfield/email-field-block -->

		<!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#fd5f32","buttonText":"Sign Up Now","buttonWidth":100} -->
		<div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#fd5f32;color:;border-radius:5px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:100%">Sign Up Now</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
		<!-- /wp:mrmformfield/mrm-button-block -->

		<!-- wp:paragraph {"align":"center","textColor":"white"} -->
		<p class="has-text-align-center has-white-color has-text-color">We don’t spam! Read more in our privacy policy</p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#323232","close_background_color":"#ffffff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-08-31","time":"06:06:00"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true,"allow_automation_multiple":true},"button_render":{"enable":false,"button_text":"Click Here"},"admin_notification":{"enable":false,"admin_email":"dev-email@flywheel.local"}}}',
			),
			array(
				'id'              => '20',
				'title'           => 'Contact Us',
				'form_position'   => 'fixed-on-bottom',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'is-pro',
				'featured_image'  => $image_path . '/contact-us.jpg',
			),
			array(
				'id'              => '21',
				'title'           => 'Newsletter Subscription 3',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/newsletter-subscription-3.jpg',
				'content'         => '<!-- wp:columns {"backgroundColor":"white"} -->
		<div class="wp-block-columns has-white-background-color has-background"><!-- wp:column {"verticalAlignment":"top","width":""} -->
		<div class="wp-block-column is-vertically-aligned-top"><!-- wp:image {"align":"center","id":153,"sizeSlug":"full","linkDestination":"none","style":{"color":{}}} -->
		<figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/newsletter-3-image.jpg" alt="" class="wp-image-153"/></figure>
		<!-- /wp:image -->

		<!-- wp:columns -->
		<div class="wp-block-columns"><!-- wp:column -->
		<div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"color":{"text":"#573bff"},"spacing":{"margin":{"top":"20px","bottom":"10px"}}},"fontSize":"large"} -->
		<h1 class="wp-block-heading has-text-align-center has-text-color has-large-font-size" style="color:#573bff;margin-top:20px;margin-bottom:10px;font-style:normal;font-weight:700"><strong>Stay Informed About Our Latest Offers!</strong></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#9398a5"},"spacing":{"margin":{"bottom":"30px","top":"0px","right":"0px","left":"0px"}},"typography":{"fontSize":16,"fontStyle":"normal","fontWeight":"400"}}} -->
		<p class="has-text-align-center has-text-color" style="color:#9398a5;margin-top:0px;margin-right:0px;margin-bottom:30px;margin-left:0px;font-size:16px;font-style:normal;font-weight:400">Be the first to get the news of our hand-picked deals and exclusive campaigns.<br>Subscribe to our newsletter for instant updates.</p>
		<!-- /wp:paragraph -->

		<!-- wp:mrmformfield/email-field-block {"emailLabel":"Email","emailPlaceholder":"Email Address","rowSpacing":20,"inputTextColor":"#a4a4a4","inputBorderRadius":8,"inputPaddingTop":15,"inputPaddingRight":20,"inputPaddingBottom":15,"inputPaddingLeft":20,"inputBorderColor":"#e9e9e9"} -->
		<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:20px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px">Email<span class="required-mark">*</span></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email Address" required style="background-color:#ffffff;color:#a4a4a4;font-size:14px;border-radius:8px;padding-top:15px;padding-right:20px;padding-bottom:15px;padding-left:20px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
		<!-- /wp:mrmformfield/email-field-block -->

		<!-- wp:mrmformfield/mrm-button-block {"buttonBorderRadius":8,"buttonText":"Subscribe Now","buttonWidth":100} -->
		<div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#573bff;color:;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:100%">Subscribe Now</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
		<!-- /wp:mrmformfield/mrm-button-block --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16},"color":{"text":"#9398a5"}}} -->
		<p class="has-text-align-center has-text-color" style="color:#9398a5;font-size:16px">We don’t spam! Read more in our <a href="#">privacy policy</a></p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"popup","form_animation":"fade-in","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-08-31","time":"06:50:05"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true,"allow_automation_multiple":true},"button_render":{"enable":false,"button_text":"Click Here"},"admin_notification":{"enable":false,"admin_email":"dev-email@flywheel.local"}}}',
			),
			array(
				'id'              => '22',
				'title'           => 'Halloween Deal',
				'form_position'   => 'popup',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/halloween-deal.jpg',
				'content'         => '<!-- wp:columns {"style":{"color":{"background":"#08151b"}}} -->
		<div class="wp-block-columns has-background" style="background-color:#08151b"><!-- wp:column {"verticalAlignment":"top","width":""} -->
		<div class="wp-block-column is-vertically-aligned-top"><!-- wp:image {"align":"center","id":135,"sizeSlug":"full","linkDestination":"none","style":{"color":{}}} -->
		<figure class="wp-block-image aligncenter size-full"><img src="' . $image_path . '/halloween-image.jpg" alt="" class="wp-image-135"/></figure>
		<!-- /wp:image -->

		<!-- wp:columns -->
		<div class="wp-block-columns"><!-- wp:column -->
		<div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"spacing":{"margin":{"top":"20px","bottom":"10px"}}},"textColor":"white","fontSize":"large"} -->
		<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-large-font-size" style="margin-top:20px;margin-bottom:10px;font-style:normal;font-weight:700"><img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f383.svg" alt="🎃"> Join Us To Get Spooky Halloween Treats! <img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f383.svg" alt="🎃"></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#9398a5"},"spacing":{"margin":{"bottom":"30px","top":"0px","right":"0px","left":"0px"}},"typography":{"fontSize":16,"fontStyle":"normal","fontWeight":"400"}}} -->
		<p class="has-text-align-center has-text-color" style="color:#9398a5;margin-top:0px;margin-right:0px;margin-bottom:30px;margin-left:0px;font-size:16px;font-style:normal;font-weight:400">Get ready for a hauntingly good time! Be the first to know about eerie discounts, <br>spine-chilling events, and ghostly giveaways. <img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f577.svg" alt="🕷️"><img draggable="false" role="img" class="emoji" src="https://s.w.org/images/core/emoji/14.0.0/svg/1f36c.svg" alt="🍬"><br>Sign up now and get a 31% discount on all Halloween items!</p>
		<!-- /wp:paragraph -->

		<!-- wp:mrmformfield/email-field-block {"emailPlaceholder":"Email Address","rowSpacing":20,"inputTextColor":"#a4a4a4","inputBorderRadius":8,"inputPaddingTop":15,"inputPaddingRight":20,"inputPaddingBottom":15,"inputPaddingLeft":20,"inputBorderColor":"#e9e9e9"} -->
		<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:20px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:7px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email Address" required style="background-color:#ffffff;color:#a4a4a4;font-size:14px;border-radius:8px;padding-top:15px;padding-right:20px;padding-bottom:15px;padding-left:20px;border-style:solid;border-width:1px;border-color:#e9e9e9" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
		<!-- /wp:mrmformfield/email-field-block -->

		<!-- wp:mrmformfield/mrm-button-block {"buttonBgColor":"#eb5506","buttonBorderRadius":8,"buttonText":"Give Me My Treat","buttonWidth":100} -->
		<div class="mrm-form-group submit" style="margin-bottom:12px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#eb5506;color:;border-radius:8px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:100%">Give Me My Treat</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
		<!-- /wp:mrmformfield/mrm-button-block --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->

		<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":16}},"textColor":"white"} -->
		<p class="has-text-align-center has-white-color has-text-color" style="font-size:16px">We don’t spam! Read more in our privacy policy</p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"flyins","form_animation":"slide-in-up","close_button_color":"#000","close_background_color":"#fff"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-08-31","time":"06:38:29"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true,"allow_automation_multiple":true},"button_render":{"enable":false,"button_text":"Click Here"},"admin_notification":{"enable":false,"admin_email":"dev-email@flywheel.local"}}}',
			),
			array(
				'id'              => '23',
				'title'           => 'Newsletter Subscription 4',
				'form_position'   => 'fixed-on-bottom',
				'form_appearance' => '{"pages":{"all":false,"selected":[],"homepage":false},"post":{"all":false,"selected":[]},"product":{"all":false,"selected":[]},"categories":[],"tags":[],"category_archives":{"all":false,"selected":[]}}',
				'type'            => 'free',
				'featured_image'  => $image_path . '/newsletter-subscription-4.jpg',
				'content'         => '<!-- wp:columns {"verticalAlignment":"center","style":{"color":{"background":"#6c6db5"}}} -->
		<div class="wp-block-columns are-vertically-aligned-center has-background" style="background-color:#6c6db5"><!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"style":{"typography":{"fontSize":24,"fontStyle":"normal","fontWeight":"700"}},"textColor":"white"} -->
		<h2 class="wp-block-heading has-white-color has-text-color" style="font-size:24px;font-style:normal;font-weight:700"><strong>Embark on Your Path to Mindfulness</strong></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"textColor":"white","fontSize":"small"} -->
		<p class="has-white-color has-text-color has-small-font-size">Subscribe to Wellness Wisdom Newsletter for fitness tips, nutritional advice, and mental wellness strategies from our experienced coaches.</p>
		<!-- /wp:paragraph --></div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center"><!-- wp:columns -->
		<div class="wp-block-columns"><!-- wp:column -->
		<div class="wp-block-column"><!-- wp:mrmformfield/email-field-block {"rowSpacing":0,"labelSpacing":0,"inputTextColor":"#2d2c2b","inputPaddingTop":15,"inputPaddingBottom":15,"inputBorderColor":"#7071b8"} -->
		<div class="mrm-form-group mrm-input-group alignment-left email" style="margin-bottom:0px ;width:100% ;max-width:px "><label for="mrm-email" style="color:#363B4E;margin-bottom:0px"></label><div class="input-wrapper"><input type="email" name="email" id="mrm-email" placeholder="Email" required style="background-color:#ffffff;color:#2d2c2b;font-size:14px;border-radius:5px;padding-top:15px;padding-right:14px;padding-bottom:15px;padding-left:14px;border-style:solid;border-width:1px;border-color:#7071b8" pattern="[^@\s]+@[^@\s]+\.[^@\s]+"/></div></div>
		<!-- /wp:mrmformfield/email-field-block --></div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:mrmformfield/mrm-button-block {"rowSpacing":0,"buttonTextColor":"#6c6db5","buttonBgColor":"#ffffff","buttonText":"Subscribe Now"} -->
		<div class="mrm-form-group submit" style="margin-bottom:0px;text-align:left"><button class="mrm-submit-button mintmrm-btn" type="submit" style="background-color:#ffffff;color:#6c6db5;border-radius:5px;padding:15px 20px;line-height:1;letter-spacing:0;border-style:none;font-size:15px;border-width:0;border-color:;width:%">Subscribe Now</button><div id="mint-google-recaptcha" style="padding-top:10px;"></div><div class="response"></div></div>
		<!-- /wp:mrmformfield/mrm-button-block --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns --></div>
		<!-- /wp:column --></div>
		<!-- /wp:columns -->',
				'settings'        => '{"settings":{"confirmation_type":{"selected_confirmation_type":"same-page","same_page":{"message_to_show":"Form submitted successfully.","after_form_submission":"none"}},"form_layout":{"form_position":"fixed-on-bottom","form_animation":"fade-in","close_button_color":"#ffffff","close_background_color":"#6c6db5"},"schedule":{"form_scheduling":false,"submission_start":{"date":"2023-08-31","time":"06:42:11"}},"restriction":{"max_entries":false,"max_number":0,"max_type":""},"extras":{"cookies_timer":7,"show_always":true,"allow_automation_multiple":true},"button_render":{"enable":false,"button_text":"Click Here"},"admin_notification":{"enable":false,"admin_email":"dev-email@flywheel.local"}}}',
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
