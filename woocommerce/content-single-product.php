<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<h2 class="takeui-single__product_title"><?php echo $product->get_title(); ?></h2>
<?php echo wc_get_product_category_list( $product->get_id(), ', ', '<span class="takeui-single__posted_in">' . _n( '', '', count( $product->get_category_ids() ), 'woocommerce' ) . ' ', '</span>' ); ?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>

	<?php
	/**
	 * Hook: woocommerce_before_single_product_summary.
	 *
	 * @hooked woocommerce_show_product_sale_flash - 10
	 * @hooked woocommerce_show_product_images - 20
	 */
	do_action( 'woocommerce_before_single_product_summary' );
	?>
	<div class="takeui__single_product_sidebar_wrapper">
	<div class="summary entry-summary takeui-product__meta_infos">
		<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 * @hooked woocommerce_template_single_title - 5
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_price - 10
		 * @hooked woocommerce_template_single_excerpt - 20
		 * @hooked woocommerce_template_single_add_to_cart - 30
		 * @hooked woocommerce_template_single_meta - 40
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */
		do_action( 'woocommerce_single_product_summary' );
		?>
	</div>

	<div class="summary entry-summary takeui-product__extra_features">
		<?php 
		$get_cm_content = get_field( 'product_description' );
		$compatible_with = get_field('available_design_file');
		$file_size = get_field('file_size');
		?>
		<h3>Features</h3>
		<?php echo $get_cm_content; ?>

		<?php 
		if ( !empty($compatible_with) ) : ?>

			<div class="takeui-single__compability">
				<span>Compability:</span>
				<ul>
					<?php 
					foreach ($compatible_with as $value) {
						echo "<li><img src='". get_theme_file_uri() ."/assets/images/". $value .".svg' alt='". $value ."'/></li>";
					}
					?>
				</ul>
			</div>
		<?php endif; ?>

		<?php 
		if ( !empty($file_size) ) : ?>
			<div class="takeui-file__size">
				<span>File Size: </span>
				<?php echo $file_size . ' MB'; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="summary entry-summary takeui-product__share_btn">
		<h3>Share this product on</h3>
		<ul>
			<li class="fb_link">
				<?php $getLink = get_permalink( $product->get_id() ); ?>
				<a rel="nofollow noopener noreferrer" target="_blank" href='//www.facebook.com/sharer/sharer.php?<?php echo "caption={$product->get_title()}&u={$getLink}&share=facebook"; ?>'>
					<svg width="9" height="21" xmlns="http://www.w3.org/2000/svg"><path d="M8.637 10.476H5.98v9.736H1.954v-9.736H.039V7.055h1.915V4.84c0-1.584.752-4.063 4.062-4.063L8.998.79v3.322H6.834c-.355 0-.854.177-.854.932v2.014h3.01l-.353 3.418z" fill="#FFF" fill-rule="nonzero"/></svg>
				</a>
			</li>
			<li class="tw_link">
				<a href="#">
					<svg width="18" height="15" xmlns="http://www.w3.org/2000/svg"><path d="M18.016 1.703a7.103 7.103 0 01-2.045.56A3.57 3.57 0 0017.537.294a7.126 7.126 0 01-2.26.864A3.56 3.56 0 009.21 4.405 10.105 10.105 0 011.871.685a3.56 3.56 0 001.102 4.753 3.535 3.535 0 01-1.613-.446v.046a3.562 3.562 0 002.856 3.49 3.547 3.547 0 01-1.608.062 3.564 3.564 0 003.326 2.472 7.143 7.143 0 01-5.27 1.474 10.07 10.07 0 005.456 1.6c6.548 0 10.129-5.425 10.129-10.13 0-.154-.004-.308-.01-.46a7.22 7.22 0 001.776-1.843z" fill="#F1F2F2" fill-rule="nonzero"/></svg>
				</a>
			</li>
			<li class="in_link">
				<a rel="nofollow noopener noreferrer" href='//www.linkedin.com/shareArticle?mini=true&<?php echo "url={$getLink}&title={$product->get_title()}"; ?>&share=linkedin&amp;nb=1' target="_blank">
					<svg width="17" height="17" xmlns="http://www.w3.org/2000/svg"><path d="M16.792 10.357v6.14h-3.56v-5.729c0-1.438-.514-2.42-1.803-2.42-.984 0-1.568.661-1.826 1.301-.094.23-.118.547-.118.868v5.98h-3.56s.048-9.703 0-10.707h3.56v1.517c-.007.012-.017.024-.023.035h.023v-.035c.473-.728 1.317-1.768 3.209-1.768 2.342 0 4.098 1.53 4.098 4.818zM2.2.629c-1.218 0-2.015.8-2.015 1.85 0 1.028.774 1.85 1.968 1.85h.023c1.242 0 2.014-.822 2.014-1.85-.024-1.05-.772-1.85-1.99-1.85zM.398 16.497h3.559V5.79H.397v10.707z" fill="#F1F2F2" fill-rule="nonzero"/></svg>
				</a>
			</li>
			
			<li>
				<a href="<?php echo get_permalink( $product->get_id() ); ?>" class="cp-btn">
					<svg width="11" height="11" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><defs><filter x="-32.4%" y="-75%" width="164.9%" height="271.4%" filterUnits="objectBoundingBox" id="a"><feOffset dy="3" in="SourceAlpha" result="shadowOffsetOuter1"/><feGaussianBlur stdDeviation="7.5" in="shadowOffsetOuter1" result="shadowBlurOuter1"/><feColorMatrix values="0 0 0 0 0.924472397 0 0 0 0 0.899793548 0 0 0 0 0.937839674 0 0 0 1 0" in="shadowBlurOuter1"/></filter><rect id="b" x="0" y="0" width="74" height="28" rx="14"/></defs><g fill="none" fill-rule="evenodd"><g transform="translate(-14 -9)"><use fill="#000" filter="url(#a)" xlink:href="#b"/><use fill="#FFF" xlink:href="#b"/></g><path d="M4.889 3.457a2.54 2.54 0 011.811.76c.149.15.226.358.213.57a.745.745 0 01-.213.47.744.744 0 01-1.028 0 1.089 1.089 0 00-1.552 0L1.783 7.622a1.122 1.122 0 000 1.573 1.09 1.09 0 001.554 0l1.381-1.4a.181.181 0 01.2-.041c.372.153.77.23 1.171.23h.073c.101-.001.184.081.184.184 0 .05-.019.097-.054.132l-1.921 1.945A2.53 2.53 0 012.56 11C1.146 11-.001 9.837 0 8.405c0-.686.27-1.345.749-1.83l2.328-2.358a2.536 2.536 0 011.812-.76zM6.628.76a2.539 2.539 0 013.622 0c1 1.012 1 2.654 0 3.667L7.92 6.785a2.553 2.553 0 01-1.187.682h-.02l-.106.022-.059.011-.126.019h-.062c-.048 0-.09.009-.13.01l-.11.014h-.139a2.515 2.515 0 01-.272-.026 2.933 2.933 0 01-.222-.046l-.108-.03a1.44 1.44 0 01-.117-.039c-.038-.015-.078-.028-.117-.044-.038-.017-.077-.032-.115-.05a2.539 2.539 0 01-.732-.519.746.746 0 010-1.045.743.743 0 011.028 0 1.088 1.088 0 001.552 0l.6-.604.014-.016L9.21 3.388a1.122 1.122 0 000-1.573 1.088 1.088 0 00-1.553 0L6.279 3.208a.181.181 0 01-.2.041 3.04 3.04 0 00-1.169-.231h-.067a.187.187 0 01-.134-.317z" fill="#A1A4B2" fill-rule="nonzero"/></g></svg>
					copy
				</a>
			</li>
		</ul>
	</div>
		</div>

	<?php
		/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
		do_action( 'woocommerce_after_single_product_summary' );
		?>
	</div>

	<?php do_action( 'woocommerce_after_single_product' ); ?>
