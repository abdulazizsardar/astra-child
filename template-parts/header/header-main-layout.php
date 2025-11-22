<?php
/**
 * Template for Primary Header
 *
 * The header layout 2 for Astra Theme. ( No of sections - 1 [ Section 1 limit - 3 )
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @see https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package     Astra
 * @author      Astra
 * @copyright   Copyright (c) 2020, Astra
 * @link        https://wpastra.com/
 * @since       Astra 1.0.0
 */

?>

<div class="main-header-bar-wrap">
	<div <?php echo astra_attr( 'main-header-bar' ); ?>>
		<?php astra_main_header_bar_top(); ?>
		<div class="ast-container">

			<div class="ast-flex main-header-container">
				<?php astra_masthead_content(); ?>

				<div class="takeui-customar__menu_wrapper">
					<ul class="takeui-customar__menu">
						<?php
						$myaccount_page_id = get_option( 'woocommerce_myaccount_page_id' );
						if ( $myaccount_page_id  && !is_user_logged_in()) {
							$myaccount_page_url = get_permalink( $myaccount_page_id );
							?>
							<li class="sign-in takeui-sign-in">
								<a href="<?php echo $myaccount_page_url; ?>" title="Login to your account" class="takeui-sign-btn">
									<?php _e('Sign In', 'woocommerce'); ?>
								</a>
							</li>
							<?php
						}

						if ( $myaccount_page_id && is_user_logged_in()) {
							$logout_url = wp_logout_url( get_permalink( $myaccount_page_id ) );
							if ( get_option( 'woocommerce_force_ssl_checkout' ) == 'yes' )
								$logout_url = str_replace( 'http:', 'https:', $logout_url );
							?>
							<?php global $current_user; wp_get_current_user(); ?>
							<?php if ( is_user_logged_in() ) {
								?>

								<?php echo get_avatar( $current_user->ID, 42 ); ?>
								<svg width="13" height="8" xmlns="http://www.w3.org/2000/svg"><path d="M5.906 7.248l-5.16-5.28a.874.874 0 010-1.216.827.827 0 011.189 0L6.5 5.424 11.065.752a.827.827 0 011.189 0 .874.874 0 010 1.216l-5.16 5.28a.828.828 0 01-1.188 0z" fill="#676767" fill-rule="nonzero"/></svg>
								<?php
							}
							else { wp_loginout(); } ?>
							<div class="logout_droppdown_menu">
								<li><a href="/my-account">Dashboard</a></li>
								<li><a href="/my-account/orders">Orders</a></li>
								<li><a href="/my-account/downloads">Downloads</a></li>
								<li><a href="/my-account/edit-address">Addresses</a></li>
								<li><a href="/my-account/edit-account">Account details</a></li>
								<li><a href="<?php echo $logout_url; ?>" class="login-header"><?php _e('Logout', 'woocommerce'); ?></a></li>
							</div>
						<?php } ?>
					</ul>
				</div>
			</div><!-- Main Header Container -->
		</div><!-- ast-row -->
		<?php astra_main_header_bar_bottom(); ?>
	</div> <!-- Main Header Bar -->
</div> <!-- Main Header Bar Wrap -->
