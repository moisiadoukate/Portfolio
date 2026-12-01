<?php
/**
 * Ταμείο: κουμπί «με υποχρέωση πληρωμής», Απόδειξη/Τιμολόγιο,
 * και νομικές πληροφορίες στα emails παραγγελίας.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Οδηγία 2011/83/ΕΕ άρθ. 8 παρ. 2: το κουμπί πρέπει να δηλώνει υποχρέωση πληρωμής. */
add_filter( 'woocommerce_order_button_text', function () {
	return 'Παραγγελία με υποχρέωση πληρωμής';
} );

/* ── Απόδειξη / Τιμολόγιο ── */
add_filter( 'woocommerce_billing_fields', function ( $fields ) {
	$fields['billing_invoice_type'] = array(
		'type'     => 'select',
		'label'    => 'Παραστατικό',
		'options'  => array(
			'receipt' => 'Απόδειξη',
			'invoice' => 'Τιμολόγιο',
		),
		'default'  => 'receipt',
		'required' => true,
		'class'    => array( 'form-row-wide' ),
		'priority' => 120,
	);
	$invoice_fields = array(
		'billing_invoice_company' => array( 'Επωνυμία εταιρείας', 'form-row-wide', 121 ),
		'billing_vat'             => array( 'ΑΦΜ', 'form-row-first', 122 ),
		'billing_tax_office'      => array( 'ΔΟΥ', 'form-row-last', 123 ),
		'billing_activity'        => array( 'Επάγγελμα', 'form-row-wide', 124 ),
	);
	foreach ( $invoice_fields as $key => list( $label, $class, $priority ) ) {
		$fields[ $key ] = array(
			'label'    => $label,
			'required' => false, // Ελέγχεται παρακάτω μόνο όταν ζητηθεί τιμολόγιο.
			'class'    => array( $class, 'dc-invoice-field' ),
			'priority' => $priority,
		);
	}
	$fields['billing_vat']['custom_attributes'] = array( 'inputmode' => 'numeric', 'maxlength' => '9' );
	return $fields;
} );

/** Έλεγχος εγκυρότητας ελληνικού ΑΦΜ (9 ψηφία + check digit). */
function diamcoffee_valid_afm( $afm ) {
	if ( ! preg_match( '/^\d{9}$/', $afm ) || '000000000' === $afm ) {
		return false;
	}
	$sum = 0;
	for ( $i = 0; $i < 8; $i++ ) {
		$sum += (int) $afm[ $i ] * ( 2 ** ( 8 - $i ) );
	}
	return ( $sum % 11 ) % 10 === (int) $afm[8];
}

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( 'invoice' !== ( $data['billing_invoice_type'] ?? '' ) ) {
		return;
	}
	$required = array(
		'billing_invoice_company' => 'Επωνυμία εταιρείας',
		'billing_vat'             => 'ΑΦΜ',
		'billing_tax_office'      => 'ΔΟΥ',
		'billing_activity'        => 'Επάγγελμα',
	);
	foreach ( $required as $key => $label ) {
		if ( '' === trim( (string) ( $data[ $key ] ?? '' ) ) ) {
			$errors->add( 'validation', sprintf( 'Για τιμολόγιο απαιτείται το πεδίο <strong>%s</strong>.', $label ) );
		}
	}
	$afm = preg_replace( '/\D/', '', (string) ( $data['billing_vat'] ?? '' ) );
	if ( $afm && ! diamcoffee_valid_afm( $afm ) ) {
		$errors->add( 'validation', 'Ο <strong>ΑΦΜ</strong> δεν είναι έγκυρος.' );
	}
}, 10, 2 );

// Εμφάνιση/απόκρυψη πεδίων τιμολογίου.
add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_checkout' ) || ! ( is_checkout() || is_account_page() ) ) {
		return;
	}
	wp_register_script( 'diamcoffee-invoice', '', array( 'jquery' ), DIAMCOFFEE_VERSION, true );
	wp_enqueue_script( 'diamcoffee-invoice' );
	wp_add_inline_script( 'diamcoffee-invoice', "jQuery(function($){function t(){var s=$('#billing_invoice_type');if(!s.length)return;$('.dc-invoice-field').toggle(s.val()==='invoice');}$(document.body).on('change','#billing_invoice_type',t);t();});" );
} );

/** Στοιχεία παραστατικού μιας παραγγελίας ως [ετικέτα => τιμή]. */
function diamcoffee_order_invoice_rows( $order ) {
	$type = $order->get_meta( '_billing_invoice_type' );
	if ( ! $type ) {
		return array();
	}
	$rows = array( 'Παραστατικό' => 'invoice' === $type ? 'Τιμολόγιο' : 'Απόδειξη' );
	if ( 'invoice' === $type ) {
		$rows += array(
			'Επωνυμία'  => $order->get_meta( '_billing_invoice_company' ),
			'ΑΦΜ'       => $order->get_meta( '_billing_vat' ),
			'ΔΟΥ'       => $order->get_meta( '_billing_tax_office' ),
			'Επάγγελμα' => $order->get_meta( '_billing_activity' ),
		);
	}
	return $rows;
}

function diamcoffee_print_invoice_rows( $order, $plain = false ) {
	$rows = diamcoffee_order_invoice_rows( $order );
	if ( ! $rows ) {
		return;
	}
	if ( $plain ) {
		echo "\n";
		foreach ( $rows as $label => $value ) {
			echo esc_html( $label . ': ' . $value ) . "\n";
		}
		return;
	}
	echo '<div class="dc-invoice-info" style="margin:12px 0 20px">';
	foreach ( $rows as $label => $value ) {
		echo '<p style="margin:0 0 4px"><strong>' . esc_html( $label ) . ':</strong> ' . esc_html( $value ) . '</p>';
	}
	echo '</div>';
}

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	diamcoffee_print_invoice_rows( $order );
} );

add_action( 'woocommerce_order_details_after_customer_details', function ( $order ) {
	diamcoffee_print_invoice_rows( $order );
} );

/* ── Emails: παραστατικό + νομικές πληροφορίες (επιβεβαίωση σε σταθερό μέσο) ── */
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin, $plain_text, $email ) {
	diamcoffee_print_invoice_rows( $order, $plain_text );

	$customer_emails = array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order' );
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, $customer_emails, true ) ) {
		return;
	}

	$withdrawal = diamcoffee_page_url( 'ypanaxorisi' );
	$links      = array();
	foreach ( diamcoffee_legal_pages() as $slug => $title ) {
		if ( $url = diamcoffee_page_url( $slug ) ) {
			$links[ $title ] = $url;
		}
	}
	$text = 'Δικαίωμα υπαναχώρησης: μπορείτε να υπαναχωρήσετε από την αγορά εντός 14 ημερών από την παραλαβή, χωρίς να δώσετε αιτιολογία. '
		. 'Εξαιρούνται τα τρόφιμα των οποίων η σφραγισμένη συσκευασία έχει ανοιχτεί μετά την παράδοση.';

	if ( $plain_text ) {
		echo "\n----------------------------------------\n" . esc_html( $text ) . "\n";
		if ( $withdrawal ) {
			echo 'Υπαναχώρηση: ' . esc_url( $withdrawal ) . "\n";
		}
		foreach ( $links as $title => $url ) {
			echo esc_html( $title ) . ': ' . esc_url( $url ) . "\n";
		}
		echo "\n" . esc_html( diamcoffee_business_line() ) . "\n";
		return;
	}

	echo '<div style="margin:24px 0;padding:16px;border:1px solid #e5e5e5;font-size:13px;line-height:1.6">';
	echo '<p style="margin:0 0 8px">' . esc_html( $text ) . '</p>';
	if ( $withdrawal ) {
		echo '<p style="margin:0 0 8px"><a href="' . esc_url( $withdrawal ) . '">Υπαναχώρηση από τη σύμβαση εδώ</a></p>';
	}
	if ( $links ) {
		$html = array();
		foreach ( $links as $title => $url ) {
			$html[] = '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>';
		}
		echo '<p style="margin:0 0 8px">' . implode( ' · ', $html ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<p style="margin:0;color:#777">' . esc_html( diamcoffee_business_line() ) . '</p>';
	echo '</div>';
}, 20, 4 );
