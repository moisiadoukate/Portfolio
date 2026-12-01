<?php
/**
 * Header: navbar + mobile menu.
 */
$is_front  = is_front_page();
$anchor    = $is_front ? '' : home_url( '/' );
$shop_url  = diamcoffee_shop_url();
$wholesale = diamcoffee_wholesale_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav id="navbar">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
		<?php if ( has_custom_logo() ) : ?>
			<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'style' => 'height:40px;width:auto' ) ); ?>
		<?php else : ?>
			<span class="nav-logo-icon">☕</span>
			ΔΙΑΜΑΝΤΟΠΟΥΛΟΣ
		<?php endif; ?>
	</a>

	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<ul class="nav-links">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'depth'          => 1,
			) );
			?>
			<li><?php echo diamcoffee_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
		</ul>
	<?php else : ?>
		<ul class="nav-links">
			<li><a href="<?php echo esc_url( $shop_url ); ?>">E-shop</a></li>
			<li><a href="<?php echo esc_url( $anchor . '#about' ); ?>">Η Ιστορία μας</a></li>
			<li><a href="<?php echo esc_url( $anchor . '#store' ); ?>">Κατάστημα</a></li>
			<li><a href="<?php echo esc_url( $wholesale ); ?>">Χονδρική</a></li>
			<li><a href="<?php echo esc_url( $anchor . '#contact' ); ?>" class="nav-order-btn">Επικοινωνία</a></li>
			<li><?php echo diamcoffee_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
		</ul>
	<?php endif; ?>

	<div class="nav-right-mobile">
		<?php echo diamcoffee_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="hamburger" id="hamburger" role="button" tabindex="0" aria-label="Μενού">
			<span></span><span></span><span></span>
		</div>
	</div>
</nav>

<div class="mobile-menu" id="mobileMenu">
	<button class="mobile-close" id="mobileClose" aria-label="Κλείσιμο">✕</button>
	<a href="<?php echo esc_url( $shop_url ); ?>">E-shop</a>
	<a href="<?php echo esc_url( $anchor . '#about' ); ?>">Η Ιστορία μας</a>
	<a href="<?php echo esc_url( $anchor . '#store' ); ?>">Κατάστημα</a>
	<a href="<?php echo esc_url( $wholesale ); ?>">Χονδρική</a>
	<a href="<?php echo esc_url( $anchor . '#contact' ); ?>">Επικοινωνία</a>
	<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Ο λογαριασμός μου</a>
	<?php endif; ?>
</div>
