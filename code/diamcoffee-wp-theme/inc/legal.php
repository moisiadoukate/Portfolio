<?php
/**
 * Νομικά στοιχεία επιχείρησης και νομικές σελίδες.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Στοιχεία επιχείρησης ως [ετικέτα => τιμή]. Τα κενά πεδία παραλείπονται,
 * εκτός αν $placeholders = true (για τις νομικές σελίδες, ώστε να φαίνεται τι λείπει).
 */
function diamcoffee_business_info( $placeholders = false ) {
	$phone = diamcoffee_opt( 'dc_phone' );
	$rows  = array(
		'Επωνυμία'       => diamcoffee_opt( 'dc_legal_name' ),
		'Νομική μορφή'   => diamcoffee_opt( 'dc_legal_form' ),
		'Διεύθυνση'      => diamcoffee_opt( 'dc_address' ),
		'ΑΦΜ'            => diamcoffee_opt( 'dc_vat' ),
		'ΔΟΥ'            => diamcoffee_opt( 'dc_doy' ),
		'Αριθμός ΓΕΜΗ'   => diamcoffee_opt( 'dc_gemi' ),
		'Επιμελητήριο'   => diamcoffee_opt( 'dc_chamber' ),
		'Τηλέφωνο'       => $phone,
		'Email'          => diamcoffee_opt( 'dc_email' ),
	);
	foreach ( $rows as $label => $value ) {
		if ( '' === trim( (string) $value ) ) {
			if ( $placeholders ) {
				$rows[ $label ] = '[να συμπληρωθεί]';
			} else {
				unset( $rows[ $label ] );
			}
		}
	}
	return $rows;
}

/* [diamcoffee_business_info] — πίνακας στοιχείων για Όρους, Απόρρητο κ.λπ. */
add_shortcode( 'diamcoffee_business_info', function () {
	$html = '<ul class="business-info">';
	foreach ( diamcoffee_business_info( true ) as $label => $value ) {
		$html .= '<li><strong>' . esc_html( $label ) . ':</strong> ' . esc_html( $value ) . '</li>';
	}
	return $html . '</ul>';
} );

/* [diamcoffee_business_name] — η επωνυμία μέσα σε κείμενο. */
add_shortcode( 'diamcoffee_business_name', function () {
	$name = diamcoffee_opt( 'dc_legal_name' );
	return esc_html( $name ? $name : 'Καφεκοπτείο Διαμαντόπουλος' );
} );

/** Νομικές σελίδες (slug => τίτλος συνδέσμου). */
function diamcoffee_legal_pages() {
	return array(
		'oroi-xrisis'         => 'Όροι Χρήσης',
		'politiki-epistrofon' => 'Πολιτική Επιστροφών',
		'pliromi-apostoli'    => 'Πληρωμή & Αποστολή',
		'politiki-aporritou'  => 'Πολιτική Απορρήτου',
		'politiki-cookies'    => 'Πολιτική Cookies',
	);
}

function diamcoffee_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

/** Γραμμή στοιχείων επιχείρησης για το footer και τα emails. */
function diamcoffee_business_line() {
	$parts = array();
	foreach ( diamcoffee_business_info() as $label => $value ) {
		if ( in_array( $label, array( 'Τηλέφωνο', 'Email' ), true ) ) {
			continue;
		}
		$parts[] = in_array( $label, array( 'Επωνυμία', 'Νομική μορφή', 'Διεύθυνση' ), true ) ? $value : $label . ' ' . $value;
	}
	return implode( ' · ', $parts );
}
