<?php 



add_action( 'wp_enqueue_scripts', 'salient_child_enqueue_styles', 100);



function salient_child_enqueue_styles() {

		

		$nectar_theme_version = nectar_get_theme_version();

		wp_enqueue_style( 'salient-child-style', get_stylesheet_directory_uri() . '/style.css', '', $nectar_theme_version );
        wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', '', $time, true);

		

    if ( is_rtl() ) {

   		wp_enqueue_style(  'salient-rtl',  get_template_directory_uri(). '/rtl.css', array(), '1', 'screen' );

		}

}
function salient_redux_custom_fonts()
{
    return array(
        'Custom Fonts' => array(
            'Beckett' => 'Beckett',
            'elza' => 'elza',
        )
    );
}
add_filter("redux/salient_redux/field/typography/custom_fonts", "salient_redux_custom_fonts");

function custom_page_footer_color_styles() {
    if (function_exists('get_field')) {

        $page_id = get_the_ID();
        $footer_color = get_field('footer_navigation_color', $page_id);

        if ($footer_color) {

            // Default values
            $bg_color = '#EA1F27';
            $text_color = '#F3F3EE';
            $filter = '';
            $hover_color = '#580A0D';
            // Map your ACF values
            switch ($footer_color) {

                case '#F3F3EE': // Pearl White
                    $bg_color = '#EA1F27';
                    $text_color = '#F3F3EE';
                    $hover_color = '#580A0D';
                    break;

                case '#F7BFC5': // Pale Pink
                    $bg_color = '#15263C';
                    $text_color = '#F7BFC5';
					$filter = 'brightness(0) saturate(100%) invert(80%) sepia(8%) saturate(1086%) hue-rotate(305deg) brightness(101%) contrast(94%)';
                    $hover_color = '#F3F3EE';
                    break;

                case '#15263C': // Steel Blue
                    $bg_color = '#FFDE71';
                    $text_color = '#15263C';
					$filter = 'brightness(0) saturate(100%) invert(12%) sepia(19%) saturate(1845%) hue-rotate(174deg) brightness(92%) contrast(93%)';
                    $hover_color = '#EA1F27';
                    break;

                case '#EA1F27': // Red
                    $bg_color = '#F7BFC5';
                    $text_color = '#EA1F27';
					$filter = 'brightness(0) saturate(100%) invert(21%) sepia(84%) saturate(3053%) hue-rotate(345deg) brightness(91%) contrast(102%)';
                    $hover_color = '#580A0D';
                    break;
            }

            // Output footer styles
            echo '<style>

             .nectar_hook_before_secondary_header{
					background-color: ' . esc_attr($bg_color) . ' !important;
                }
                .nectar_hook_global_section_footer,#slide-out-widget-area-bg {
                    background-color: ' . esc_attr($bg_color) . ' !important; 
                    color: ' . esc_attr($text_color) . ' !important;
                    opacity:1 !important;
                }

                .nectar_hook_global_section_footer a, .nectar_hook_global_section_footer p,.nectar_hook_global_section_footer h3 a:hover,#slide-out-widget-area a,.mega-menu-left-col a ,.mega-menu-right-col a {
                    color: ' . esc_attr($text_color) . ' !important;
                    opacity:1 !important;

                }
                .nectar_hook_global_section_footer a:hover,#slide-out-widget-area a:hover ,.mega-menu-left-col a:hover,.mega-menu-right-col a:hover{
                    color: ' . esc_attr($hover_color) . ' !important;
                }
                
                .footer-toggle-col .toggle{
                    border-color: '. esc_attr($text_color) . ' !important;
                }
				.footer-toggle-col .toggle  .toggle-title i:before,.footer-toggle-col .toggle  .toggle-title i:after,header#top::after,header#top .col.span_3::after,.lines-button .lines:before,.lines-button .lines:after,.slide-out-widget-area-toggle .lines-button:after, .close-line,body.material.mobile #header-outer.transparent:not([data-permanent-transparent="1"]) header .slide-out-widget-area-toggle a .close-line,#header-outer.transparent[data-permanent-transparent="false"] #top .slide-out-widget-area-toggle.mobile-icon i:before{
					background-color: ' . esc_attr($text_color) . ' !important;
				}
                header#top .row::after, #header-outer.transparent[data-permanent-transparent="false"] #top .slide-out-widget-area-toggle.mobile-icon i:after{
					background-color: ' . esc_attr($text_color) . ' !important;
                }
                #header-outer.small-nav,body #header-outer[data-transparent-header="true"].transparent,#header-outer, {
					background-color: ' . esc_attr($bg_color) . ' !important;
        
                }
              
				.footer-stelmain-logo img,#logo img,.footer-tontine-logo,.header-row img{
					filter: ' . esc_attr($filter) . ';
		        }
                 .transparent .left-aligned-ocm .lines-button i:before, .transparent .left-aligned-ocm .lines-button i:after, .transparent .left-aligned-ocm .lines-button:after, #header-outer.transparent > #top nav ul .slide-out-widget-area-toggle a .lines, #header-outer.transparent > #top nav ul .slide-out-widget-area-toggle a .lines:before, #header-outer.transparent > #top nav ul .slide-out-widget-area-toggle a .lines:after, body.material #header-outer.transparent .slide-out-widget-area-toggle a .close-line, #header-outer.transparent > #top nav ul .slide-out-widget-area-toggle .lines-button:after{
                    background-color: '. esc_attr($text_color) . ' !important;
                 }   
                .header-row .line{
                    stroke:'. esc_attr($text_color) . ' !important;
                }
                .header-wrapper{
                    border-bottom: 2px solid '. esc_attr($text_color) . ' !important;
                }
                .mega-menu-left-col{
                    border-right: 2px solid '. esc_attr($text_color) . ' !important;
                }


            </style>';
        }
    }
}
add_action('wp_head', 'custom_page_footer_color_styles');

add_action( 'wp_enqueue_scripts', 'theme_enqueue_scripts' );
function theme_enqueue_scripts() {

	// GSAP Core
	wp_enqueue_script(
		'gsap-js',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js',
		array(),
		'3.14.1',
		true
	);

	// GSAP ScrollTrigger (depends on GSAP)
	wp_enqueue_script(
		'gsap-scrolltrigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/ScrollTrigger.min.js',
		array('gsap-js'),
		'3.14.1',
		true
	);


}

function my_custom_login_logo() {
    ?>
    <style type="text/css">
        /* Change the logo on the login page */
        body.login h1 a {
         	background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/../../uploads/2026/05/cropped-site-logo.png) !important;
            background-size: contain !important;
            width: 100% !important;
            height: 80px !important; /* Adjust the height as per your logo */
        }

        /* Change the background color of the login page */
        body.login {
            background-color: #FFDE71; /* Set your preferred background color */
        }

        
    </style>
    <?php
}
add_action('login_head', 'my_custom_login_logo');

// 2. Change the login page logo URL (optional)
function my_custom_login_url() {
    return home_url(); // Change this URL if you want the logo to link elsewhere
}
add_filter('login_headerurl', 'my_custom_login_url');

?>