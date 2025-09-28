<?php
	
	$educator_education_custom_css = '';

	/*---------------------------First Theme color option-------------------*/
	$educator_education_theme_color_first = get_theme_mod('educator_education_theme_color_first', '#ecb101');

	$educator_education_custom_css .='.innerlightbox input[type="submit"], .read-moresec a, .main-menu, .social-icons i:hover, .topbar a.login-link, .primary-navigation ul ul a:hover, #slider .carousel-caption h1:before, #slider .carousel-caption .read-btn a, .box-content a.course-btn, #slider .carousel-control-prev i:hover, #slider .carousel-control-next i:hover, .box:hover span.course-price, #courses-section .owl-nav button:hover, .read-more-btn a, #footer input[type="submit"], .copyright, .woocommerce nav.woocommerce-pagination ul li a:focus, .woocommerce nav.woocommerce-pagination ul li a:hover, .woocommerce nav.woocommerce-pagination ul li span.current, .learnpress .learn-press-message.success::before, .learnpress .learn-press-message.success::before, .woocommerce span.onsale, .woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button,.woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce a.added_to_cart.wc-forward, #sidebar form.woocommerce-product-search button, #sidebar input[type="submit"], #sidebar .tagcloud a:hover, .post-categories li a, #sidebar #block-2 button[type="submit"], #sidebar .widget_block.widget_tag_cloud a:hover, .page-box-single .wp-block-tag-cloud a:hover, .wp-block-woocommerce-cart .wc-block-components-totals-coupon a, .wp-block-woocommerce-cart .wc-block-cart__submit-container a, .wp-block-woocommerce-checkout .wc-block-components-totals-coupon a, .wp-block-woocommerce-checkout .wc-block-checkout__actions_row a, #scroll-top{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_theme_color_first).';';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='a:hover, p.logged-in-as a, #slider .carousel-caption .read-btn a:hover, #footer .textwidget a, a.showcoupon,.woocommerce-message::before, h2.entry-title,h1.page-title, .pagination a:hover, .pagination .current, .page-links .post-page-numbers.current, .page-links a:hover, .page-box:hover .new-text h2 a, .page-box.grid-post:hover .new-text h2 a{';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_theme_color_first).';';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='.page-box:hover, .page-box.grid-post:hover{';
		$educator_education_custom_css .='box-shadow: 2px 2px 5px '.esc_attr($educator_education_theme_color_first).'!important;';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='#comments input[type="submit"].submit, nav.woocommerce-MyAccount-navigation ul li, .bradcrumbs a, .bradcrumbs span{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_theme_color_first).'!important;';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='#slider .carousel-control-prev i:hover, #slider .carousel-control-next i:hover, #courses-section .owl-nav button:hover, #sidebar ul li:before, #sidebar #block-2 button[type="submit"], #scroll-top{';
		$educator_education_custom_css .='border-color: '.esc_attr($educator_education_theme_color_first).';';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='.page-box .new-text h2:after, .related-box h4:after, .woocommerce-message, .learnpress .learn-press-message.success{';
		$educator_education_custom_css .='border-top-color: '.esc_attr($educator_education_theme_color_first).';';
	$educator_education_custom_css .='}';

/*---------------------------Second Theme color option-------------------*/
	$educator_education_theme_color_second = get_theme_mod('educator_education_theme_color_second', '#242c5e');

	$educator_education_custom_css .='.read-moresec a:hover, .bradcrumbs a:hover, .post-categories li a:hover, .middle-header, .primary-navigation ul li a:before, .primary-navigation ul ul a, #courses-section h3:before, .box-image span.course-price, .box-content a.course-btn:hover, .read-more-btn a:hover, .woocommerce #respond input#submit:hover, .woocommerce a.button:hover, .woocommerce button.button:hover, .woocommerce input.button:hover,.woocommerce #respond input#submit.alt:hover, .woocommerce a.button.alt:hover, .woocommerce button.button.alt:hover, .woocommerce input.button.alt:hover, .woocommerce a.added_to_cart.wc-forward:hover, .toggle-menu i{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_theme_color_second).';';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='a, .primary-navigation li a:hover, #courses-section h3{';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_theme_color_second).';';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='.lp-archive-courses .course-summary .course-summary-content .course-detail-info, .bradcrumbs a:hover, .post-categories li a:hover{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_theme_color_second).'!important;';
	$educator_education_custom_css .='}';

	$educator_education_custom_css .='.primary-navigation ul ul, #courses-section .owl-nav button{';
		$educator_education_custom_css .='border-color: '.esc_attr($educator_education_theme_color_second).';';
	$educator_education_custom_css .='}';

	/*---------------------------Width Layout -------------------*/
	$educator_education_theme_lay = get_theme_mod( 'educator_education_theme_options','Default');
    if($educator_education_theme_lay == 'Default'){
		$educator_education_custom_css .='body{';
			$educator_education_custom_css .='max-width: 100%;';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Container'){
		$educator_education_custom_css .='body{';
			$educator_education_custom_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.serach_outer{';
			$educator_education_custom_css .='width: 97.7%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Box Container'){
		$educator_education_custom_css .='body{';
			$educator_education_custom_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.serach_outer{';
			$educator_education_custom_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto; right:0';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.page-template-custom-front-page #header{';
			$educator_education_custom_css .='right:0;';
		$educator_education_custom_css .='}';
	}

	/*--------------------------- Slider Opacity -------------------*/
	$educator_education_theme_lay = get_theme_mod( 'educator_education_slider_image_opacity','0.7');
	if($educator_education_theme_lay == '0'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.1'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.1';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.2'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.2';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.3'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.3';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.4'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.4';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.5'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.5';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.6'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.6';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.7'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.7';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.8'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.8';
		$educator_education_custom_css .='}';
		}else if($educator_education_theme_lay == '0.9'){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:0.9';
		$educator_education_custom_css .='}';
	}

	$educator_education_slider_hide = get_theme_mod('educator_education_slider_hide', false);
	if($educator_education_slider_hide == false){
		$educator_education_custom_css .='.page-template-custom-front-page #header{';
			$educator_education_custom_css .='position: static; background: #242c5e; padding: 10px 0;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='#home-services{';
			$educator_education_custom_css .='position: static; margin: 30px 0 0 0';
		$educator_education_custom_css .='}';
	}

	/*------------- Button Settings option-------------------*/
	$educator_education_button_padding_top_bottom = get_theme_mod('educator_education_button_padding_top_bottom');
	$educator_education_button_padding_left_right = get_theme_mod('educator_education_button_padding_left_right');
	$educator_education_custom_css .='.new-text .read-more-btn a, #slider .inner_carousel .read-btn a, #comments .form-submit input[type="submit"],#category .explore-btn a{';
		$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_button_padding_top_bottom).'px !important; padding-bottom: '.esc_attr($educator_education_button_padding_top_bottom).'px !important; padding-left: '.esc_attr($educator_education_button_padding_left_right).'px !important; padding-right: '.esc_attr($educator_education_button_padding_left_right).'px !important; display:inline-block;';
	$educator_education_custom_css .='}';

	$educator_education_button_border_radius = get_theme_mod('educator_education_button_border_radius');
	$educator_education_custom_css .='.new-text .read-more-btn a, #slider .inner_carousel .read-btn a, #comments .form-submit input[type="submit"], #category .explore-btn a{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_button_border_radius).'px;';
	$educator_education_custom_css .='}';

	/*------------------ Skin Option  -------------------*/
	$educator_education_theme_lay = get_theme_mod( 'educator_education_background_skin_mode','With Background');
    if($educator_education_theme_lay == 'With Background'){
		$educator_education_custom_css .='.page-box-single, #sidebar .widget,.woocommerce ul.products li.product, .woocommerce-page ul.products li.product,.front-page-content,.background-img-skin, .noresult-content{';
			$educator_education_custom_css .='background-color: #fff;';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Transparent Background'){
		$educator_education_custom_css .='#sidebar .widget,.woocommerce ul.products li.product, .woocommerce-page ul.products li.product,.front-page-content,.background-img-skin, .noresult-content{';
			$educator_education_custom_css .='background-color: transparent;';
		$educator_education_custom_css .='}';
	}

	/*------------ Woocommerce Settings  --------------*/
	$educator_education_top_bottom_product_button_padding = get_theme_mod('educator_education_top_bottom_product_button_padding', 10);
	$educator_education_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled], .woocommerce a.added_to_cart.wc-forward{';
		$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_top_bottom_product_button_padding).'px; padding-bottom: '.esc_attr($educator_education_top_bottom_product_button_padding).'px;';
	$educator_education_custom_css .='}';

	$educator_education_left_right_product_button_padding = get_theme_mod('educator_education_left_right_product_button_padding', 16);
	$educator_education_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled], .woocommerce a.added_to_cart.wc-forward{';
		$educator_education_custom_css .='padding-left: '.esc_attr($educator_education_left_right_product_button_padding).'px; padding-right: '.esc_attr($educator_education_left_right_product_button_padding).'px;';
	$educator_education_custom_css .='}';

	$educator_education_product_button_border_radius = get_theme_mod('educator_education_product_button_border_radius', 8);
	$educator_education_custom_css .='.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .woocommerce button.button:disabled, .woocommerce button.button:disabled[disabled], .woocommerce a.added_to_cart.wc-forward{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_product_button_border_radius).'px;';
	$educator_education_custom_css .='}';

	$educator_education_show_related_products = get_theme_mod('educator_education_show_related_products',true);
	if($educator_education_show_related_products == false){
		$educator_education_custom_css .='.related.products{';
			$educator_education_custom_css .='display: none;';
		$educator_education_custom_css .='}';
	}

	$educator_education_show_wooproducts_border = get_theme_mod('educator_education_show_wooproducts_border', false);
	if($educator_education_show_wooproducts_border == true){
		$educator_education_custom_css .='.products li{';
			$educator_education_custom_css .='border: 1px solid #767676;';
		$educator_education_custom_css .='}';
	}

	$educator_education_top_bottom_wooproducts_padding = get_theme_mod('educator_education_top_bottom_wooproducts_padding');
	$educator_education_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_top_bottom_wooproducts_padding).'px !important; padding-bottom: '.esc_attr($educator_education_top_bottom_wooproducts_padding).'px !important;';
	$educator_education_custom_css .='}';

	$educator_education_left_right_wooproducts_padding = get_theme_mod('educator_education_left_right_wooproducts_padding');
	$educator_education_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$educator_education_custom_css .='padding-left: '.esc_attr($educator_education_left_right_wooproducts_padding).'px !important; padding-right: '.esc_attr($educator_education_left_right_wooproducts_padding).'px !important;';
	$educator_education_custom_css .='}';

	$educator_education_wooproducts_border_radius = get_theme_mod('educator_education_wooproducts_border_radius',0);
	$educator_education_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_wooproducts_border_radius).'px;';
	$educator_education_custom_css .='}';

	$educator_education_wooproducts_box_shadow = get_theme_mod('educator_education_wooproducts_box_shadow',0);
	$educator_education_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
		$educator_education_custom_css .='box-shadow: '.esc_attr($educator_education_wooproducts_box_shadow).'px '.esc_attr($educator_education_wooproducts_box_shadow).'px '.esc_attr($educator_education_wooproducts_box_shadow).'px #e4e4e4;';
	$educator_education_custom_css .='}';

	/*-------------- Footer Text -------------------*/

	$educator_education_footer_heading = get_theme_mod( 'educator_education_footer_heading','Left');
    if($educator_education_footer_heading == 'Left'){
		$educator_education_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
		$educator_education_custom_css .='text-align: left !important;';
		$educator_education_custom_css .='}';
	}else if($educator_education_footer_heading == 'Center'){
		$educator_education_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$educator_education_custom_css .='text-align: center !important;';
		$educator_education_custom_css .='}';
	}else if($educator_education_footer_heading == 'Right'){
		$educator_education_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$educator_education_custom_css .='text-align: right !important;';
		$educator_education_custom_css .='}';
	}

	$educator_education_footer_content = get_theme_mod( 'educator_education_footer_content','Left');
    if($educator_education_footer_content == 'Left'){
		$educator_education_custom_css .='#footer .widget{';
		$educator_education_custom_css .='text-align: left;';
		$educator_education_custom_css .='}';
	}else if($educator_education_footer_content == 'Center'){
		$educator_education_custom_css .='#footer .widget{';
			$educator_education_custom_css .='text-align: center;';
		$educator_education_custom_css .='}';
	}else if($educator_education_footer_content == 'Right'){
		$educator_education_custom_css .='#footer .widget{';
			$educator_education_custom_css .='text-align: right;';
		$educator_education_custom_css .='}';
	}

	// Footer Icon Font Size
	$educator_education_footer_icon_font_size = get_theme_mod('educator_education_footer_icon_font_size');
	$educator_education_custom_css .='.footer-social-icon a{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_footer_icon_font_size).'px;';
	$educator_education_custom_css .='}';

	//footer icon color
	$educator_education_footer_icon_color = get_theme_mod('educator_education_footer_icon_color', '#fff');
	$educator_education_custom_css .='.footer-social-icon a{';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_footer_icon_color).'!important;';
	$educator_education_custom_css .='}';

	// Footer Heading Font Size
	$educator_education_footer_font_size = get_theme_mod('educator_education_footer_font_size',24);
	$educator_education_custom_css .='#footer h3{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_footer_font_size).'px;';
	$educator_education_custom_css .='}';

	// Footer Heading Text Transform
	$educator_education_theme_lay = get_theme_mod( 'educator_education_footer_text_tranform','Capitalize');
    if($educator_education_theme_lay == 'Uppercase'){
		$educator_education_custom_css .='#footer h3{';
			$educator_education_custom_css .='text-transform: uppercase;';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Lowercase'){
		$educator_education_custom_css .='#footer h3{';
			$educator_education_custom_css .='text-transform: lowercase;';
		$educator_education_custom_css .='}';
	}
	else if($educator_education_theme_lay == 'Capitalize'){
		$educator_education_custom_css .='#footer h3{';
			$educator_education_custom_css .='text-transform: capitalize;';
		$educator_education_custom_css .='}';
	}

	$educator_education_copyright_content_align = get_theme_mod('educator_education_copyright_content_align');
	if($educator_education_copyright_content_align != false){
		$educator_education_custom_css .='.copyright{';
			$educator_education_custom_css .='text-align: '.esc_attr($educator_education_copyright_content_align).'!important;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='
		@media screen and (max-width:575px) {
			.copyright{';
			$educator_education_custom_css .='text-align: center !important;} }';
	}

	$educator_education_align_footer_social_icon = get_theme_mod('educator_education_align_footer_social_icon');
	if($educator_education_align_footer_social_icon != false){
		$educator_education_custom_css .='.footer-social-icon{';
			$educator_education_custom_css .='text-align: '.esc_attr($educator_education_align_footer_social_icon).';';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='
		@media screen and (max-width:575px) {
			.footer-social-icon{';
			$educator_education_custom_css .='text-align: center;} }';
	}

	$educator_education_footer_content_font_size = get_theme_mod('educator_education_footer_content_font_size', 16);
	$educator_education_custom_css .='.copyright p{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_footer_content_font_size).'px;';
	$educator_education_custom_css .='}';

	$educator_education_copyright_padding = get_theme_mod('educator_education_copyright_padding', 15);
	$educator_education_custom_css .='.copyright{';
		$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_copyright_padding).'px; padding-bottom: '.esc_attr($educator_education_copyright_padding).'px;';
	$educator_education_custom_css .='}';

	/*------ copyright text color -------*/
	$educator_education_footer_text_color = get_theme_mod('educator_education_footer_text_color');
	if($educator_education_footer_text_color != false){
		$educator_education_custom_css .='.copyright p, .copyright p a{';
			$educator_education_custom_css .='color: '.esc_attr($educator_education_footer_text_color).'!important;';
		$educator_education_custom_css .='}';
	}

	/*------ copyright background css -------*/
	$educator_education_footer_text_bg_color = get_theme_mod('educator_education_footer_text_bg_color');
	if($educator_education_footer_text_bg_color != false){
		$educator_education_custom_css .='.copyright{';
			$educator_education_custom_css .='background-color: '.esc_attr($educator_education_footer_text_bg_color).';';
		$educator_education_custom_css .='}';
	}

	$educator_education_footer_widget_bg_color = get_theme_mod('educator_education_footer_widget_bg_color');
	$educator_education_custom_css .='#footer{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_footer_widget_bg_color).';';
	$educator_education_custom_css .='}';

	$educator_education_footer_widget_bg_image = get_theme_mod('educator_education_footer_widget_bg_image');
	if($educator_education_footer_widget_bg_image != false){
		$educator_education_custom_css .='#footer{';
			$educator_education_custom_css .='background: url('.esc_attr($educator_education_footer_widget_bg_image).'); background-size: cover;';
		$educator_education_custom_css .='}';
	}

	// scroll to top bg color
	$educator_education_back_to_top_bg_color = get_theme_mod('educator_education_back_to_top_bg_color');
	$educator_education_custom_css .='#scroll-top{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_back_to_top_bg_color).';';
		$educator_education_custom_css .='border-color: '.esc_attr($educator_education_back_to_top_bg_color).';';
	$educator_education_custom_css .='}';

	// scroll to top bg hover color
	$educator_education_back_to_top_bg_hover_color = get_theme_mod('educator_education_back_to_top_bg_hover_color');
	$educator_education_custom_css .='#scroll-top:hover{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_back_to_top_bg_hover_color).';';
		$educator_education_custom_css .='border-color: '.esc_attr($educator_education_back_to_top_bg_hover_color).';';
	$educator_education_custom_css .='}';

	// scroll to top
	$educator_education_scroll_font_size_icon = get_theme_mod('educator_education_scroll_font_size_icon', 22);
	$educator_education_custom_css .='#scroll-top .fas{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_scroll_font_size_icon).'px;';
	$educator_education_custom_css .='}';

	//slider button bg color
	$educator_education_slider_btn_bg_color = get_theme_mod('educator_education_slider_btn_bg_color');
	$educator_education_custom_css .='#slider .carousel-caption .read-btn a{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_slider_btn_bg_color).';';
	$educator_education_custom_css .='}';

	// Slider Height 
	$educator_education_slider_image_height = get_theme_mod('educator_education_slider_image_height');
	$educator_education_custom_css .='#slider img{';
		$educator_education_custom_css .='height: '.esc_attr($educator_education_slider_image_height).'px;';
	$educator_education_custom_css .='}';

	// button font size
	$educator_education_button_font_size = get_theme_mod('educator_education_button_font_size');
	$educator_education_custom_css .='.page-box .new-text .read-more-btn a{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_button_font_size).'px;';
	$educator_education_custom_css .='}';

	// font weight
	$educator_education_btn_font_weight = get_theme_mod('educator_education_btn_font_weight');{
	$educator_education_custom_css .='.page-box .new-text .read-more-btn a{';
	$educator_education_custom_css .='font-weight: '.esc_attr($educator_education_btn_font_weight).';';
	$educator_education_custom_css .='}';
	}

	// Button Text Transform
	$educator_education_theme_lay = get_theme_mod( 'educator_education_button_text_transform','Uppercase');
    if($educator_education_theme_lay == 'Uppercase'){
		$educator_education_custom_css .='.page-box .new-text .read-more-btn a{';
			$educator_education_custom_css .='text-transform: uppercase;';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Lowercase'){
		$educator_education_custom_css .='.page-box .new-text .read-more-btn a{';
			$educator_education_custom_css .='text-transform: lowercase;';
		$educator_education_custom_css .='}';
	}
	else if($educator_education_theme_lay == 'Capitalize'){
		$educator_education_custom_css .='.page-box .new-text .read-more-btn a{';
			$educator_education_custom_css .='text-transform: capitalize;';
		$educator_education_custom_css .='}';
	}

	// Display Blog Post 
	$educator_education_display_blog_page_post = get_theme_mod( 'educator_education_display_blog_page_post','In Box');
    if($educator_education_display_blog_page_post == 'Without Box'){
		$educator_education_custom_css .='.page-box{';
			$educator_education_custom_css .='background-color:transparent;';
		$educator_education_custom_css .='}';
	}

	// Display Grid Post 
	$educator_education_display_grid_page_post = get_theme_mod( 'educator_education_display_grid_page_post','In Box');
    if($educator_education_display_grid_page_post == 'Without Box'){
		$educator_education_custom_css .='.page-box.grid-post{';
			$educator_education_custom_css .='background-color:transparent;';
		$educator_education_custom_css .='}';
	}

	// Blog Post Alignment
	$educator_education_blog_post_alignment = get_theme_mod( 'educator_education_blog_post_alignment','Left');
    if($educator_education_blog_post_alignment == 'Left'){
		$educator_education_custom_css .='.our-services .page-box .new-text, .page-box .new-text h2:after{';
		$educator_education_custom_css .='text-align: left;';
		$educator_education_custom_css .='}';
	}else if($educator_education_blog_post_alignment == 'Center'){
		$educator_education_custom_css .='.our-services .page-box .new-text, .page-box .new-text h2:after{';
			$educator_education_custom_css .='text-align: center; margin: 10px auto 0;';
		$educator_education_custom_css .='}';
	}else if($educator_education_blog_post_alignment == 'Right'){
		$educator_education_custom_css .='.our-services .page-box .new-text, .page-box .new-text h2:after{';
			$educator_education_custom_css .='text-align: right;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.page-box .new-text h2{';
			$educator_education_custom_css .='position: relative;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.page-box .new-text h2:after{';
			$educator_education_custom_css .='position: absolute; right: 0; margin-top: 8px;';
		$educator_education_custom_css .='}';
	}

	$educator_education_grid_post_alignment = get_theme_mod( 'educator_education_grid_post_alignment','left');
    if($educator_education_grid_post_alignment == 'Left'){
		$educator_education_custom_css .='.grid-post .new-text{';
		$educator_education_custom_css .='text-align: left!important;';
		$educator_education_custom_css .='}';
	}else if($educator_education_grid_post_alignment == 'Center'){
		$educator_education_custom_css .='.grid-post .new-text{';
			$educator_education_custom_css .='text-align: center!important;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.grid-post h2:after{';
			$educator_education_custom_css .='margin: 20px auto 0;';
		$educator_education_custom_css .='}';
	}else if($educator_education_grid_post_alignment == 'Right'){
		$educator_education_custom_css .='.grid-post .new-text{';
			$educator_education_custom_css .='text-align: right!important;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.grid-post .new-text h2{';
			$educator_education_custom_css .='position: relative;';
		$educator_education_custom_css .='}';
		$educator_education_custom_css .='.grid-post .new-text h2:after{';
			$educator_education_custom_css .='position: absolute; right: 0;';
		$educator_education_custom_css .='}';
	}

	// Pagination Alignment
	$educator_education_pagination_alignment = get_theme_mod( 'educator_education_pagination_alignment','Left');
    if($educator_education_pagination_alignment == 'Left'){
		$educator_education_custom_css .='.pagination, .nav-links{';
		$educator_education_custom_css .='float: left;';
		$educator_education_custom_css .='}';
	}else if($educator_education_pagination_alignment == 'Center'){
		$educator_education_custom_css .='.pagination, .nav-links{';
			$educator_education_custom_css .='justify-content: center; float: none;';
		$educator_education_custom_css .='}';
	}else if($educator_education_pagination_alignment == 'Right'){
		$educator_education_custom_css .='.pagination, .nav-links{';
			$educator_education_custom_css .='float: right;';
		$educator_education_custom_css .='}';
	}

	// slider overlay
	$educator_education_slider_overlay = get_theme_mod('educator_education_slider_overlay', true);
	if($educator_education_slider_overlay == false){
		$educator_education_custom_css .='#slider img{';
			$educator_education_custom_css .='opacity:1;';
		$educator_education_custom_css .='}';
	} 
	$educator_education_slider_image_overlay_color = get_theme_mod('educator_education_slider_image_overlay_color', true);
	if($educator_education_slider_overlay != false){
		$educator_education_custom_css .='#slider{';
			$educator_education_custom_css .='background-color: '.esc_attr($educator_education_slider_image_overlay_color).';';
		$educator_education_custom_css .='}';
	}

	// site title and tagline font size option
	$educator_education_site_title_size_option = get_theme_mod('educator_education_site_title_size_option', 30);{
	$educator_education_custom_css .='.logo h1 a, .logo p a{';
	$educator_education_custom_css .='font-size: '.esc_attr($educator_education_site_title_size_option).'px;';
		$educator_education_custom_css .='}';
	}

	$educator_education_site_tagline_size_option = get_theme_mod('educator_education_site_tagline_size_option', 13);{
	$educator_education_custom_css .='.logo p{';
	$educator_education_custom_css .='font-size: '.esc_attr($educator_education_site_tagline_size_option).'px !important;';
		$educator_education_custom_css .='}';
	}

	// woocommerce product sale settings
	$educator_education_border_radius_product_sale = get_theme_mod('educator_education_border_radius_product_sale',0);
	$educator_education_custom_css .='.woocommerce span.onsale {';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_border_radius_product_sale).'px;';
	$educator_education_custom_css .='}';

	$educator_education_align_product_sale = get_theme_mod('educator_education_align_product_sale', 'Right');
	if($educator_education_align_product_sale == 'Right' ){
		$educator_education_custom_css .='.woocommerce ul.products li.product .onsale{';
			$educator_education_custom_css .=' left:auto; right:0;';
		$educator_education_custom_css .='}';
	}elseif($educator_education_align_product_sale == 'Left' ){
		$educator_education_custom_css .='.woocommerce ul.products li.product .onsale{';
			$educator_education_custom_css .=' left:0; right:auto;';
		$educator_education_custom_css .='}';
	}

	$educator_education_product_sale_font_size = get_theme_mod('educator_education_product_sale_font_size',14);
	$educator_education_custom_css .='.woocommerce span.onsale{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_product_sale_font_size).'px;';
	$educator_education_custom_css .='}';

	// product sale padding top /bottom
	$educator_education_sale_padding_top = get_theme_mod('educator_education_sale_padding_top', '');
	$educator_education_custom_css .='.woocommerce ul.products li.product .onsale{';
	$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_sale_padding_top).'px; padding-bottom: '.esc_attr($educator_education_sale_padding_top).'px !important;';
	$educator_education_custom_css .='}';

	// product sale padding left/right
	$educator_education_sale_padding_left = get_theme_mod('educator_education_sale_padding_left', '');
	$educator_education_custom_css .='.woocommerce ul.products li.product .onsale{';
	$educator_education_custom_css .='padding-left: '.esc_attr($educator_education_sale_padding_left).'px; padding-right: '.esc_attr($educator_education_sale_padding_left).'px;';
	$educator_education_custom_css .='}';

	// Show / Hide Preloader
	$educator_education_loader = get_theme_mod( 'educator_education_responsive_preloader', true);
	if($educator_education_loader == true && get_theme_mod( 'educator_education_preloader_option', true) == false){
    	$educator_education_custom_css .='#loader-wrapper{';
			$educator_education_custom_css .='display:none;';
		$educator_education_custom_css .='} ';
	}
    if($educator_education_loader == true){
    	$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#loader-wrapper{';
			$educator_education_custom_css .='display:block;';
		$educator_education_custom_css .='} }';
	}else if($educator_education_loader == false){
		$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#loader-wrapper{';
			$educator_education_custom_css .='display:none;';
		$educator_education_custom_css .='} }';
	}

	// preloader background image
	$educator_education_preloader_bg_image = get_theme_mod('educator_education_preloader_bg_image');
	if($educator_education_preloader_bg_image != false){
		$educator_education_custom_css .='#loader-wrapper .loader-section, #loader-wrapper{';
			$educator_education_custom_css .='background: url('.esc_attr($educator_education_preloader_bg_image).'); background-size: cover;';
		$educator_education_custom_css .='}';
	}

	// preloader background option 1
	$educator_education_loader_background_color_first = get_theme_mod('educator_education_loader_background_color_first');
	$educator_education_custom_css .='#loader-wrapper .loader-section, #loader-wrapper{';
		$educator_education_custom_css .='background-color: '.esc_attr($educator_education_loader_background_color_first).';';
	$educator_education_custom_css .='} ';

	// breadcrumb color
	$educator_education_breadcrumb_color = get_theme_mod('educator_education_breadcrumb_color');
	$educator_education_custom_css .='.bradcrumbs a, .bradcrumbs span{';
	$educator_education_custom_css .='color: '.esc_attr($educator_education_breadcrumb_color).';';
	$educator_education_custom_css .='} ';

	// breadcrumb bg color
	$educator_education_breadcrumb_bg_color = get_theme_mod('educator_education_breadcrumb_bg_color');
	$educator_education_custom_css .='.bradcrumbs a, .bradcrumbs span{';
	$educator_education_custom_css .='background-color: '.esc_attr($educator_education_breadcrumb_bg_color).';';
	$educator_education_custom_css .='} ';

	// woocommerce Product Navigation
	$educator_education_products_navigation = get_theme_mod('educator_education_products_navigation', 'Yes');
	if($educator_education_products_navigation == 'No'){
		$educator_education_custom_css .='.woocommerce nav.woocommerce-pagination{';
			$educator_education_custom_css .='display: none;';
		$educator_education_custom_css .='}';
	}

	// featured image setting
	$educator_education_featured_img_border_radius = get_theme_mod('educator_education_featured_img_border_radius', 0);
	$educator_education_custom_css .='.our-services .page-box img{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_featured_img_border_radius).'px;';
	$educator_education_custom_css .='}';

	// Grid featured image setting
	$educator_education_img_border_radius_grid_post = get_theme_mod('educator_education_img_border_radius_grid_post', 0);
	$educator_education_custom_css .='.our-services .grid-post img{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_img_border_radius_grid_post).'px;';
	$educator_education_custom_css .='}';

	$educator_education_featured_img_box_shadow = get_theme_mod('educator_education_featured_img_box_shadow',0);
	$educator_education_custom_css .='.our-services img{';
		$educator_education_custom_css .='box-shadow: '.esc_attr($educator_education_featured_img_box_shadow).'px '.esc_attr($educator_education_featured_img_box_shadow).'px '.esc_attr($educator_education_featured_img_box_shadow).'px #ccc;';
	$educator_education_custom_css .='}';

	//First Cap (Blog Page)
	$educator_education_show_first_caps = get_theme_mod('educator_education_show_first_caps', 'false');
	if($educator_education_show_first_caps == 'true' ){
	$educator_education_custom_css .='.page-box .entry-content p:nth-of-type(1)::first-letter{';
	$educator_education_custom_css .=' font-size: 55px; font-weight: 600;';
	$educator_education_custom_css .=' margin-right: 6px;';
	$educator_education_custom_css .=' line-height: 1;';
	$educator_education_custom_css .='}';
	}elseif($educator_education_show_first_caps == 'false' ){
	$educator_education_custom_css .='.page-box .entry-content p:nth-of-type(1)::first-letter {';
	$educator_education_custom_css .='display: none;';
	$educator_education_custom_css .='}';
	}

	//First Cap (Single Post)
	$educator_education_single_post_first_caps = get_theme_mod('educator_education_single_post_first_caps', 'false');
	if($educator_education_single_post_first_caps == 'true' ){
	$educator_education_custom_css .='.page-box-single .new-text .entry-content p:nth-of-type(1)::first-letter{';
	$educator_education_custom_css .=' font-size: 55px; font-weight: 600;';
	$educator_education_custom_css .=' margin-right: 6px;';
	$educator_education_custom_css .=' line-height: 1;';
	$educator_education_custom_css .='}';
	}elseif($educator_education_single_post_first_caps == 'false' ){
	$educator_education_custom_css .='.page-box-single .new-text .entry-content p:nth-of-type(1)::first-letter {';
	$educator_education_custom_css .='display: none;';
	$educator_education_custom_css .='}';
	}

	// slider top and bottom padding
	$educator_education_top_bottom_slider_content_space = get_theme_mod('educator_education_top_bottom_slider_content_space');
	$educator_education_left_right_slider_content_space = get_theme_mod('educator_education_left_right_slider_content_space');
	$educator_education_custom_css .='#slider .carousel-caption, #slider .inner_carousel, #slider .inner_carousel h1, #slider .inner_carousel p, #slider .read-btn{';
		$educator_education_custom_css .='top: '.esc_attr($educator_education_top_bottom_slider_content_space).'%; bottom: '.esc_attr($educator_education_top_bottom_slider_content_space).'%;left: '.esc_attr($educator_education_left_right_slider_content_space).'%;right: '.esc_attr($educator_education_left_right_slider_content_space).'%;';
	$educator_education_custom_css .='}';

	// responsive menu button 
	$educator_education_button_alignment = get_theme_mod('educator_education_button_alignment');
	if($educator_education_button_alignment != false){
		$educator_education_custom_css .='.toggle-menu.mobile-menu{';
			$educator_education_custom_css .='text-align: '.esc_attr($educator_education_button_alignment).'!important;';
		$educator_education_custom_css .='}';
	} 

	// responsive settings
	$educator_education_slider = get_theme_mod( 'educator_education_responsive_slider',true);
	if($educator_education_slider == true && get_theme_mod( 'educator_education_slider_hide', false) == false){
    	$educator_education_custom_css .='#slider{';
			$educator_education_custom_css .='display:none;';
		$educator_education_custom_css .='} ';
	}
    if($educator_education_slider == true){
    	$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#slider{';
			$educator_education_custom_css .='display:block;';
		$educator_education_custom_css .='} }';
	}else if($educator_education_slider == false){
		$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#slider{';
			$educator_education_custom_css .='display:none;';
		$educator_education_custom_css .='} }';
	}

	$educator_education_scroll = get_theme_mod( 'educator_education_responsive_scroll',true);
	if($educator_education_scroll == true && get_theme_mod( 'educator_education_enable_disable_scroll', true) == false){
    	$educator_education_custom_css .='#scroll-top{';
			$educator_education_custom_css .='visibility: hidden !important;';
		$educator_education_custom_css .='} ';
	}
    if($educator_education_scroll == true){
    	$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#scroll-top{';
			$educator_education_custom_css .='visibility: visible !important;';
		$educator_education_custom_css .='} }';
	}else if($educator_education_scroll == false){
		$educator_education_custom_css .='@media screen and (max-width:575px) {';
		$educator_education_custom_css .='#scroll-top{';
			$educator_education_custom_css .='visibility: hidden !important;';
		$educator_education_custom_css .='} }';
	}

	// Menu Text Transform
	$educator_education_theme_lay = get_theme_mod( 'educator_education_text_tranform_menu','Uppercase');
    if($educator_education_theme_lay == 'Uppercase'){
		$educator_education_custom_css .='.primary-navigation a{';
			$educator_education_custom_css .='text-transform: uppercase;';
		$educator_education_custom_css .='}';
	}else if($educator_education_theme_lay == 'Lowercase'){
		$educator_education_custom_css .='.primary-navigation a{';
			$educator_education_custom_css .='text-transform: lowercase;';
		$educator_education_custom_css .='}';
	}
	else if($educator_education_theme_lay == 'Capitalize'){
		$educator_education_custom_css .='.primary-navigation a{';
			$educator_education_custom_css .='text-transform: capitalize;';
		$educator_education_custom_css .='}';
	}

	// menu font size
	$educator_education_menus_font_size = get_theme_mod('educator_education_menus_font_size',12);
	$educator_education_custom_css .='.primary-navigation a, .primary-navigation ul ul a, .sf-arrows .sf-with-ul:after, #menu-sidebar .primary-navigation a{';
		$educator_education_custom_css .='font-size: '.esc_attr($educator_education_menus_font_size).'px;';
	$educator_education_custom_css .='}';

	// font weight
	$educator_education_menu_weight = get_theme_mod('educator_education_menu_weight');{
		$educator_education_custom_css .='.primary-navigation a, .primary-navigation ul ul a, .sf-arrows .sf-with-ul:after, #menu-sidebar .primary-navigation a{';
			$educator_education_custom_css .='font-weight: '.esc_attr($educator_education_menu_weight).';';
		$educator_education_custom_css .='}';
	}

	// menu padding
	$educator_education_menus_padding = get_theme_mod('educator_education_menus_padding');
	$educator_education_custom_css .='.primary-navigation ul li{';
		$educator_education_custom_css .='padding: '.esc_attr($educator_education_menus_padding).'px;';
	$educator_education_custom_css .='}';

	// Menu hover effect
	$educator_education_menus_item = get_theme_mod( 'educator_education_menus_item_style','None');
    if($educator_education_menus_item == 'None'){
		$educator_education_custom_css .='.primary-navigation ul a{';
			$educator_education_custom_css .='';
		$educator_education_custom_css .='}';
	}else if($educator_education_menus_item == 'Zoom In'){
		$educator_education_custom_css .='.primary-navigation ul a:hover{';
			$educator_education_custom_css .='transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important;';
		$educator_education_custom_css .='}';
	}

	// Menu Color Option
	$educator_education_menu_color_settings = get_theme_mod('educator_education_menu_color_settings');
	$educator_education_custom_css .='.primary-navigation ul li a{';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_menu_color_settings).';';
	$educator_education_custom_css .='} ';

	// Menu Hover Color Option
	$educator_education_menu_hover_color_settings = get_theme_mod('educator_education_menu_hover_color_settings');
	$educator_education_custom_css .='.primary-navigation ul li a:hover {';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_menu_hover_color_settings).';';
	$educator_education_custom_css .='} ';

	// Submenu Color Option
	$educator_education_submenu_color_settings = get_theme_mod('educator_education_submenu_color_settings');
	$educator_education_custom_css .='.primary-navigation ul.sub-menu li a, .primary-navigation ul.children li a {';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_submenu_color_settings).';';
	$educator_education_custom_css .='} ';

	// Submenu Hover Color Option
	$educator_education_submenu_hover_color_settings = get_theme_mod('educator_education_submenu_hover_color_settings');
	$educator_education_custom_css .='.primary-navigation ul.sub-menu li a:hover, .primary-navigation ul.children li a:hover {';
	$educator_education_custom_css .='color: '.esc_attr($educator_education_submenu_hover_color_settings).';';
	$educator_education_custom_css .='} ';

	//Toggle Button Color Option
	$educator_education_toggle_button_color_settings = get_theme_mod('educator_education_toggle_button_color_settings');
	$educator_education_custom_css .='.toggle-menu i  {';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_toggle_button_color_settings).';';
	$educator_education_custom_css .='} ';

	// site tagline color
	$educator_education_site_tagline_color = get_theme_mod('educator_education_site_tagline_color');
	$educator_education_custom_css .='.logo p {';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_site_tagline_color).' !important;';
	$educator_education_custom_css .='}';

	// site title color
	$educator_education_site_title_color = get_theme_mod('educator_education_site_title_color');
	$educator_education_custom_css .='.site-title a{';
		$educator_education_custom_css .='color: '.esc_attr($educator_education_site_title_color).' !important;';
	$educator_education_custom_css .='}';

	// site top-bottom logo padding 
	$educator_education_logo_padding_top = get_theme_mod('educator_education_logo_padding_top', '');
	$educator_education_custom_css .='.logo{';
	$educator_education_custom_css .='padding-top: '.esc_attr($educator_education_logo_padding_top).'px; padding-bottom: '.esc_attr($educator_education_logo_padding_top).'px;';
	$educator_education_custom_css .='}';

	// site left-right logo padding 
	$educator_education_logo_padding_left = get_theme_mod('educator_education_logo_padding_left', '');
	$educator_education_custom_css .='.logo{';
	$educator_education_custom_css .='padding-left: '.esc_attr($educator_education_logo_padding_left).'px; padding-right: '.esc_attr($educator_education_logo_padding_left).'px;';
	$educator_education_custom_css .='}';

	// site top-bottom logo margin 
	$educator_education_logo_margin_top = get_theme_mod('educator_education_logo_margin_top', '');
	$educator_education_custom_css .='.logo{';
	$educator_education_custom_css .='margin-top: '.esc_attr($educator_education_logo_margin_top).'px; margin-bottom: '.esc_attr($educator_education_logo_margin_top).'px;';
	$educator_education_custom_css .='}';

	// site left-right logo margin
	$educator_education_logo_margin_left = get_theme_mod('educator_education_logo_margin_left', '');
	$educator_education_custom_css .='.logo{';
	$educator_education_custom_css .='margin-left: '.esc_attr($educator_education_logo_margin_left).'px; margin-right: '.esc_attr($educator_education_logo_margin_left).'px;';
	$educator_education_custom_css .='}';

	/*----Comment title text----*/
	$educator_education_title_comment_form = get_theme_mod('
		educator_education_title_comment_form', 'Leave a Reply');
	if($educator_education_title_comment_form == ''){
	$educator_education_custom_css .='#comments h2#reply-title {';
	$educator_education_custom_css .='display: none;';
	$educator_education_custom_css .='}';
	}

	/*----Comment button text----*/
	$educator_education_comment_form_button_content = get_theme_mod('educator_education_comment_form_button_content', 'Post Comment');
	if($educator_education_comment_form_button_content == ''){
	$educator_education_custom_css .='#comments p.form-submit {';
	$educator_education_custom_css .='display: none;';
	$educator_education_custom_css .='}';
	}

	/*---- Comment form ----*/
	$educator_education_comment_width = get_theme_mod('educator_education_comment_width', '100');
	$educator_education_custom_css .='#comments textarea{';
	$educator_education_custom_css .=' width:'.esc_attr($educator_education_comment_width).'%;';
	$educator_education_custom_css .='}';

	// single post image setting
	$educator_education_single_img_border_radius = get_theme_mod('educator_education_single_img_border_radius', 0);
	$educator_education_custom_css .='.page-box-single .box-img img{';
		$educator_education_custom_css .='border-radius: '.esc_attr($educator_education_single_img_border_radius).'px;';
	$educator_education_custom_css .='}';

	$educator_education_single_img_box_shadow = get_theme_mod('educator_education_single_img_box_shadow',0);
	$educator_education_custom_css .='.page-box-single .box-img img{';
		$educator_education_custom_css .='box-shadow: '.esc_attr($educator_education_single_img_box_shadow).'px '.esc_attr($educator_education_single_img_box_shadow).'px '.esc_attr($educator_education_single_img_box_shadow).'px #ccc;';
	$educator_education_custom_css .='}';