<?php
function takeui_register_styles() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'takeui-style', get_stylesheet_uri(), array(), $theme_version );
	wp_enqueue_script( 'takeui-scripts', get_theme_file_uri('/assets/js/custom.js'), array('jquery'), '', true );
}

add_action( 'wp_enqueue_scripts', 'takeui_register_styles' );


/****************************************
	WooCommerce Modification
	****************************************/
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	
	add_filter('woocommerce_sale_flash', 'lw_hide_sale_flash');
	function lw_hide_sale_flash() {
		return false;
	}

	function custom_remove_all_quantity_fields( $return, $product ) {return true;}
	add_filter( 'woocommerce_is_sold_individually','custom_remove_all_quantity_fields', 10, 2 );


	// To change add to cart text on product archives(Collection) page
	// add_filter( 'woocommerce_product_add_to_cart_text', 'woocommerce_custom_product_add_to_cart_text' );  
	// function woocommerce_custom_product_add_to_cart_text() {
	// 	$product = wc_get_product( get_the_ID() );

	// 	if ( 0 == $product->get_price() ) {
	// 		return __( 'Free', 'woocommerce' );
	// 	} else {
	// 		return __( 'Buy Now', 'woocommerce' );
	// 	}
	// }

	// To change add to cart text on single product page
	add_filter( 'woocommerce_product_single_add_to_cart_text', 'woocommerce_custom_single_add_to_cart_text' ); 
	function woocommerce_custom_single_add_to_cart_text() {
		$product = wc_get_product( get_the_ID() );

		if ( 0 == $product->get_price() ) {
			return __( 'Download', 'woocommerce' );
		} else {
			return __( 'Add to Cart', 'woocommerce' );
		}
	}

	/**
 	 * @snippet       WooCommerce Change Number of Related Products
 	 */
	add_filter( 'woocommerce_output_related_products_args', 'bbloomer_change_number_related_products', 9999 );

	function bbloomer_change_number_related_products( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns'] = 3;
		return $args;
	}

	function woo_products_shortcode() {
		ob_start();
		?>

		<div class="takeui-home__products_list takeui-home__feature_products">
			<ul class="takeui-products__column-3">
				<?php
				$args = array(
					'post_type' => 'product',
					'posts_per_page' => 12
				);
				$query = new WP_Query($args);


				if ( $query->have_posts() ) {
					while ( $query->have_posts() ) {
						$query->the_post();

						/**
						 * Hook: woocommerce_shop_loop.
						 */
						do_action( 'woocommerce_shop_loop' );

						wc_get_template_part( 'content', 'product' );
					}
				}
				wp_reset_postdata();
				?>
			</ul>
		</div>

		<?php
		return ob_get_clean();
	}
	add_shortcode('woo-products', 'woo_products_shortcode');


	// Free single page
	function free_single_products_shortcode() {
		ob_start();
		?>

		<div class="takeui-home__products_list takeui-home__feature_products">
			<ul class="takeui-products__column-3">
				<?php
				$args = array(
					'post_type' => 'product',
					'posts_per_page' => 3,
					'orderby' => 'rand'
				);
				$query = new WP_Query($args);


				if ( $query->have_posts() ) {
					while ( $query->have_posts() ) {
						$query->the_post();

						/**
						 * Hook: woocommerce_shop_loop.
						 */
						do_action( 'woocommerce_shop_loop' );

						wc_get_template_part( 'content', 'product' );
					}
				}
				wp_reset_postdata();
				?>
			</ul>
		</div>

		<?php
		return ob_get_clean();
	}
	add_shortcode('free-single-products', 'free_single_products_shortcode');

	// define the woocommerce_login_redirect callback 
	function custom_woocommerce_user_login_redirect() { 
		$getID = $_GET['product_id'];
		$redirectURL = '/free-product/?product_id='.$getID;

		if ( !empty( $getID) ) {
			return home_url( $redirectURL );
		} else {
			return home_url( '/my-account' );
		}
	}; 
	add_filter( 'woocommerce_login_redirect', 'custom_woocommerce_user_login_redirect', 10, 2 ); 

	// define the woocommerce_register_redirect callback 
	function custom_woocommerce_user_registration_redirect() {
		$getID = $_GET['product_id'];
		$redirectURL = '/free-product/?product_id='.$getID;
		
		if ( !empty( $getID) ) {
			return home_url( $redirectURL );
		} else {
			return home_url( '/my-account' );
		}
	}
	add_action('woocommerce_registration_redirect', 'custom_woocommerce_user_registration_redirect', 2);


	// define the logout_redirect callback 
	function custom_logout_redirect(){
		wp_safe_redirect( home_url() );
		exit;
	}
	add_action('wp_logout','custom_logout_redirect');

	// for arrow on single product page slide
	add_filter( 'woocommerce_single_product_carousel_options', 'sf_update_woo_flexslider_options' );
		/** 
		 * Filer WooCommerce Flexslider options - Add Navigation Arrows
		 */
		function sf_update_woo_flexslider_options( $options ) {

		    $options['startAt'] = 1;
		    $options['controlNav'] = false;
		    $options['keyboard'] = false;
		    $options['touch'] = false;

		    return $options;
	}

	/**
	 * Add the code below to your theme's functions.php file
	 * to add a confirm password field on the register form under My Accounts.
	 */ 
	function woocommerce_registration_errors_validation($reg_errors, $sanitized_user_login, $user_email) {
		global $woocommerce;
		extract( $_POST );
		if ( strcmp( $password, $password2 ) !== 0 ) {
			return new WP_Error( 'registration-error', __( 'Passwords do not match.', 'woocommerce' ) );
		}
		return $reg_errors;
	}
	add_filter('woocommerce_registration_errors', 'woocommerce_registration_errors_validation', 10, 3);

	function woocommerce_register_form_password_repeat() {
		?>
		<p class="form-row form-row-wide">
			<input type="password" class="input-text" name="password2" id="reg_password2" value="<?php if ( ! empty( $_POST['password2'] ) ) echo esc_attr( $_POST['password2'] ); ?>" placeholder="<?php echo esc_attr( 'Confirm password', 'woocommerce' ); ?>" />
		</p>
		<?php
	}
	add_action( 'woocommerce_register_form', 'woocommerce_register_form_password_repeat' );