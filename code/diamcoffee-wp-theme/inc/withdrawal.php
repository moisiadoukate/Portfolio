<?php
/**
 * Λειτουργία υπαναχώρησης online (Οδηγία 2011/83/ΕΕ άρθ. 11α, όπως προστέθηκε με την 2023/2673).
 * Σελίδα με το shortcode [diamcoffee_withdrawal]: ο πελάτης συμπληρώνει τα στοιχεία,
 * πατά «Επιβεβαίωση υπαναχώρησης» και λαμβάνει αμέσως αποδεικτικό με email.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'diamcoffee_withdrawal', function () {
	$status = isset( $_GET['withdrawal'] ) ? sanitize_key( $_GET['withdrawal'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	ob_start();

	if ( 'sent' === $status ) {
		echo '<div class="contact-success" style="display:block;text-align:left">✅ Η δήλωση υπαναχώρησής σας καταχωρήθηκε. Σας στείλαμε αποδεικτικό παραλαβής στο email σας, με την ημερομηνία και ώρα της δήλωσης.</div>';
		return ob_get_clean();
	}
	if ( 'missing' === $status ) {
		echo '<div class="contact-error">Συμπληρώστε αριθμό παραγγελίας, ονοματεπώνυμο και έγκυρο email.</div>';
	} elseif ( 'error' === $status ) {
		echo '<div class="contact-error">Η αποστολή απέτυχε. Δοκιμάστε ξανά ή στείλτε μας email.</div>';
	}
	?>
	<form class="contact-form withdrawal-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="dc_withdrawal"/>
		<?php wp_nonce_field( 'dc_withdrawal', 'dc_withdrawal_nonce' ); ?>
		<input type="text" name="dc_website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true"/>
		<div class="form-row">
			<div class="form-group">
				<label for="w-order">Αριθμός παραγγελίας *</label>
				<input type="text" id="w-order" name="w_order" required placeholder="π.χ. 1234"/>
			</div>
			<div class="form-group">
				<label for="w-received">Ημερομηνία παραλαβής</label>
				<input type="date" id="w-received" name="w_received"/>
			</div>
		</div>
		<div class="form-row">
			<div class="form-group">
				<label for="w-name">Ονοματεπώνυμο *</label>
				<input type="text" id="w-name" name="w_name" required/>
			</div>
			<div class="form-group">
				<label for="w-email">Email παραγγελίας *</label>
				<input type="email" id="w-email" name="w_email" required/>
			</div>
		</div>
		<div class="form-group">
			<label for="w-items">Προϊόντα για υπαναχώρηση</label>
			<textarea id="w-items" name="w_items" placeholder="Αφήστε κενό για ολόκληρη την παραγγελία"></textarea>
		</div>
		<p style="font-size:14px;color:var(--text-light);margin-bottom:16px">Με την υποβολή δηλώνω ότι υπαναχωρώ από τη σύμβαση πώλησης των παραπάνω προϊόντων.</p>
		<button type="submit" class="btn-submit">Επιβεβαίωση υπαναχώρησης</button>
	</form>
	<?php
	return ob_get_clean();
} );

function diamcoffee_handle_withdrawal() {
	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( 'withdrawal', $back );

	if ( ! isset( $_POST['dc_withdrawal_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dc_withdrawal_nonce'] ), 'dc_withdrawal' ) ) {
		wp_safe_redirect( add_query_arg( 'withdrawal', 'error', $back ) );
		exit;
	}
	if ( ! empty( $_POST['dc_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'withdrawal', 'sent', $back ) );
		exit;
	}

	$order_no = sanitize_text_field( wp_unslash( $_POST['w_order'] ?? '' ) );
	$name     = sanitize_text_field( wp_unslash( $_POST['w_name'] ?? '' ) );
	$email    = sanitize_email( wp_unslash( $_POST['w_email'] ?? '' ) );
	$received = sanitize_text_field( wp_unslash( $_POST['w_received'] ?? '' ) );
	$items    = sanitize_textarea_field( wp_unslash( $_POST['w_items'] ?? '' ) );

	if ( ! $order_no || ! $name || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'withdrawal', 'missing', $back ) );
		exit;
	}

	$when = wp_date( 'd/m/Y H:i' );
	$body = "Δήλωση υπαναχώρησης\n\n"
		. "Ημερομηνία & ώρα δήλωσης: {$when}\n"
		. "Αριθμός παραγγελίας: {$order_no}\n"
		. "Ονοματεπώνυμο: {$name}\n"
		. "Email: {$email}\n"
		. 'Ημερομηνία παραλαβής: ' . ( $received ?: '—' ) . "\n"
		. 'Προϊόντα: ' . ( $items ?: 'Ολόκληρη η παραγγελία' ) . "\n";

	// Σημείωση στην παραγγελία, αν ταιριάζει αριθμός και email.
	$order = function_exists( 'wc_get_order' ) ? wc_get_order( absint( $order_no ) ) : false;
	if ( $order && 0 === strcasecmp( $order->get_billing_email(), $email ) ) {
		$order->add_order_note( $body );
	}

	$store = diamcoffee_opt( 'dc_email' ) ?: get_option( 'admin_email' );
	$sent  = wp_mail( $store, "[Υπαναχώρηση] Παραγγελία #{$order_no}", $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	// Αποδεικτικό παραλαβής στον πελάτη (υποχρεωτικό, σε σταθερό μέσο).
	wp_mail(
		$email,
		"Αποδεικτικό παραλαβής δήλωσης υπαναχώρησης — Παραγγελία #{$order_no}",
		"Αγαπητέ/ή {$name},\n\nΛάβαμε τη δήλωση υπαναχώρησής σας. Ακολουθούν τα στοιχεία της:\n\n{$body}\n"
		. "Θα επικοινωνήσουμε μαζί σας για την επιστροφή των προϊόντων και των χρημάτων σας.\n\n"
		. diamcoffee_business_line(),
		array( 'Reply-To: ' . $store )
	);

	wp_safe_redirect( add_query_arg( 'withdrawal', $sent ? 'sent' : 'error', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_dc_withdrawal', 'diamcoffee_handle_withdrawal' );
add_action( 'admin_post_dc_withdrawal', 'diamcoffee_handle_withdrawal' );

/* Σύνδεσμος υπαναχώρησης στον λογαριασμό πελάτη. */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( diamcoffee_page_url( 'ypanaxorisi' ) ) {
		$logout = isset( $items['customer-logout'] ) ? array( 'customer-logout' => $items['customer-logout'] ) : array();
		unset( $items['customer-logout'] );
		$items['dc-withdrawal'] = 'Υπαναχώρηση';
		$items += $logout;
	}
	return $items;
} );

add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	return 'dc-withdrawal' === $endpoint ? diamcoffee_page_url( 'ypanaxorisi' ) : $url;
}, 10, 2 );
