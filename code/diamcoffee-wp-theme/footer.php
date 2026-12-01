<?php
/**
 * Footer.
 */
$anchor = is_front_page() ? '' : home_url( '/' );
$phone  = diamcoffee_opt( 'dc_phone' );
$email  = diamcoffee_opt( 'dc_email' );
?>
<footer>
	<div class="footer-inner">
		<div class="footer-brand">
			<span class="logo">☕ ΔΙΑΜΑΝΤΟΠΟΥΛΟΣ</span>
			<p>Καφεκοπτείο στα Γιαννιτσά από το 1959. Τρεις γενιές αγάπης για τον φρεσκοκαβουρδισμένο καφέ.</p>
		</div>
		<div class="footer-col">
			<h5>Πλοήγηση</h5>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?>
			<?php else : ?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Αρχική</a></li>
					<li><a href="<?php echo esc_url( diamcoffee_shop_url() ); ?>">E-shop</a></li>
					<li><a href="<?php echo esc_url( $anchor . '#about' ); ?>">Η Ιστορία μας</a></li>
					<li><a href="<?php echo esc_url( diamcoffee_wholesale_url() ); ?>">Χονδρική</a></li>
					<li><a href="<?php echo esc_url( $anchor . '#contact' ); ?>">Επικοινωνία</a></li>
					<?php if ( get_privacy_policy_url() ) : ?>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Πολιτική Απορρήτου</a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="footer-col">
			<h5>Στοιχεία</h5>
			<ul>
				<li><a href="<?php echo esc_url( $anchor . '#store' ); ?>">📍 <?php echo esc_html( diamcoffee_opt( 'dc_address' ) ); ?></a></li>
				<?php if ( $phone ) : ?>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">📞 <?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>">📧 <?php echo esc_html( $email ); ?></a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( $anchor . '#store' ); ?>">⏰ Δευ–Παρ: <?php echo esc_html( diamcoffee_opt( 'dc_hours_weekdays' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( $anchor . '#store' ); ?>">⏰ Σάββατο: <?php echo esc_html( diamcoffee_opt( 'dc_hours_saturday' ) ); ?></a></li>
			</ul>
		</div>
	</div>
	<div class="footer-legal">
		<?php foreach ( diamcoffee_legal_pages() as $slug => $title ) : ?>
			<?php if ( $url = diamcoffee_page_url( $slug ) ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
		<?php if ( $withdrawal = diamcoffee_page_url( 'ypanaxorisi' ) ) : ?>
			<a href="<?php echo esc_url( $withdrawal ); ?>" class="footer-withdrawal">Υπαναχώρηση από τη σύμβαση εδώ</a>
		<?php endif; ?>
	</div>
	<?php if ( $business = diamcoffee_business_line() ) : ?>
		<p class="footer-business"><?php echo esc_html( $business ); ?></p>
	<?php endif; ?>
	<div class="footer-bottom">
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <span>Καφεκοπτείο Διαμαντόπουλος</span> — Γιαννιτσά. Όλα τα δικαιώματα κατοχυρωμένα.</p>
		<p>Με ❤️ από το 1959</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
