<?php
/**
 * Loop Add to Cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/add-to-cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

echo apply_filters(
	'woocommerce_loop_add_to_cart_link', // WPCS: XSS ok.
	sprintf(
		'<a href="%s" data-quantity="%s" class="%s %s" %s title="%s">%s</a>',
		esc_url( $product->add_to_cart_url() ),
		esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
		esc_attr( isset( $args['class'] ) ? $args['class'] : 'button' ),
		0 == $product->get_price() ? 'free-product' : 'premium-product',
		isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
		esc_html( $product->add_to_cart_text() ),
		0 == $product->get_price() ? 'Free' : '<svg width="24" height="19" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient x1="50%" y1="0%" x2="50%" y2="100%" id="a"><stop stop-color="#FF6CA3" offset="0%"/><stop stop-color="#FF317F" offset="100%"/></linearGradient></defs><path d="M98.095 12.407l2.837-8.3c.142-.398.035-.638-.08-.796-.294-.405-.9-.41-1.017-.41L83.801 2.9 83.373.915C83.257.447 82.916 0 82.228 0H77.72C77.254 0 77 .214 77 .64v1.146c0 .412.253.52.738.52h3.805l2.912 12.082c-.463.479-.715 1.177-.715 1.828 0 1.433 1.168 2.753 2.659 2.753 1.408 0 2.464-1.289 2.635-2.058h5.671c.172.77 1.027 2.089 2.635 2.089 1.465 0 2.657-1.24 2.657-2.671 0-1.423-.885-2.685-2.642-2.685-.731 0-1.598.385-2 .961h-6.97c-.505-.768-1.196-1.007-1.894-1.034l-.097-.503h10.603c.799 0 .956-.284 1.098-.661zm-.736 2.914c.552 0 1 .437 1 .976a.988.988 0 01-1 .976c-.551 0-1-.436-1-.976a.99.99 0 011-.976zm-9.972.976a1 1 0 01-1.01.989 1.002 1.002 0 01-1.01-.989c0-.545.453-.988 1.01-.988a1 1 0 011.01.988z" transform="translate(-77)" fill="url(#a)" fill-rule="nonzero"/></svg>'
	),
	$product,
	$args
);
