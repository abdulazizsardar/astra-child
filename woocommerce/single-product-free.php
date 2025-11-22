<?php
/**
 * The template for displaying all pages.
 * Template Name: Free Product
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) && empty( $_GET[ 'product_id' ] ) ) {
	exit; // Exit if accessed directly.
}


function handle_custom_page_title() {
	$getId = $_GET['product_id'];
	$product = wc_get_product( (int) $getId  );

	if ( !empty($getId) ) {
		return $product->get_title() . ' - ' . get_bloginfo( 'name' );
	} else {
		return get_bloginfo( 'name' );
	}
}
add_action( 'pre_get_document_title', 'handle_custom_page_title' );

$getId = $_GET['product_id'];
$product = wc_get_product( (int) $getId );


get_header(); ?>

<div id="primary" <?php astra_primary_class(); ?>>
	<main id="main" class="site-main">
		<article class="post-<?php echo $getId; ?> page type-page status-publish ast-article-single" id="post-<?php echo $getId; ?>">
			<!-- .entry-header -->
			<div class="entry-content clear" itemprop="text">
				<section class="wp-block-uagb-section uagb-section__wrap free-product__single_template">
					<div class="uagb-section__overlay"></div>
					<div class="uagb-section__inner-wrap free-product__inner_wrap">
						<div class="free-product__details">
							<h2>Thanks for your <br>interest in our freebie!</h2>
							<p>We hope you will find it useful in your nest project. <br>Follow us on 
								<a href="https://dribbble.com/Takeui" target="_blank" rel="noreferrer noopener" class="dribbble-link">Dribbble</a> and 
								<a href="https://www.behance.net/Takeui" target="_blank" rel="noreferrer noopener" class="behance-link">Behance</a>
							</p>

							<?php 
							$get_download_link = get_field( 'download_file', $getId );
							$shopPage = home_url('/shop');
							?>
							<span class="re__download">Your download will begin in a moment. If it doesn't, <a class="download_freebie" href="<?php echo $get_download_link ? $get_download_link : $shopPage; ?>">restart the download.</a></span>
							
						</div>
						<div class="free-product__random_show">
							<?php echo do_shortcode('[free-single-products]');?>
						</div>
					</div>
				</section>
			</div>
			<!-- .entry-content .clear -->
		</article>
		<!-- #post-## -->
	</main>
</div><!-- #primary -->

<?php get_footer(); ?>
