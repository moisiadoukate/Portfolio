<?php
/**
 * Οδηγία Omnibus: σε κάθε έκπτωση εμφανίζεται η χαμηλότερη τιμή
 * των 30 ημερών πριν την έναρξη της έκπτωσης.
 *
 * Κάθε φορά που αλλάζει η τελική τιμή ενός προϊόντος/παραλλαγής καταγράφεται
 * στο meta `_dc_price_history` ως [[timestamp, τιμή], ...].
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DIAMCOFFEE_PRICE_WINDOW = 30 * DAY_IN_SECONDS;

add_action( 'woocommerce_after_product_object_save', function ( $product ) {
	if ( $product->is_type( array( 'variable', 'grouped' ) ) ) {
		return;
	}
	$price = $product->get_price( 'edit' );
	if ( '' === $price ) {
		return;
	}
	$history = (array) get_post_meta( $product->get_id(), '_dc_price_history', true );
	$history = array_values( array_filter( $history, 'is_array' ) );
	$last    = end( $history );
	if ( $last && (float) $last[1] === (float) $price ) {
		return;
	}
	$history[] = array( time(), (float) $price );

	// Κρατάμε 90 ημέρες + την τελευταία εγγραφή πριν από αυτές (την τιμή που ίσχυε τότε).
	$cutoff = time() - 3 * DIAMCOFFEE_PRICE_WINDOW;
	$keep   = array();
	foreach ( $history as $i => $row ) {
		if ( $row[0] >= $cutoff || ( isset( $history[ $i + 1 ] ) && $history[ $i + 1 ][0] >= $cutoff ) ) {
			$keep[] = $row;
		}
	}
	update_post_meta( $product->get_id(), '_dc_price_history', $keep );
} );

/** Χαμηλότερη τιμή στις 30 ημέρες πριν την έναρξη της τρέχουσας έκπτωσης. */
function diamcoffee_prior_lowest_price( $product ) {
	if ( ! $product->is_on_sale() ) {
		return null;
	}
	$history    = array_values( array_filter( (array) get_post_meta( $product->get_id(), '_dc_price_history', true ), 'is_array' ) );
	$sale_price = (float) $product->get_sale_price();

	// Έναρξη έκπτωσης: η προγραμματισμένη ημερομηνία ή η στιγμή που μπήκε η τρέχουσα τιμή.
	$from  = $product->get_date_on_sale_from();
	$start = $from ? $from->getTimestamp() : 0;
	if ( ! $start ) {
		for ( $i = count( $history ) - 1; $i >= 0 && (float) $history[ $i ][1] === $sale_price; $i-- ) {
			$start = $history[ $i ][0];
		}
	}
	if ( ! $start ) {
		return (float) $product->get_regular_price();
	}

	$window_start = $start - DIAMCOFFEE_PRICE_WINDOW;
	$prices       = array();
	foreach ( $history as $i => $row ) {
		$next = isset( $history[ $i + 1 ] ) ? $history[ $i + 1 ][0] : PHP_INT_MAX;
		// Η τιμή ίσχυε από $row[0] μέχρι $next· μετράει αν επικαλύπτει το [window_start, start).
		if ( $row[0] < $start && $next > $window_start ) {
			$prices[] = (float) $row[1];
		}
	}
	return $prices ? min( $prices ) : (float) $product->get_regular_price();
}

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	if ( '' === $html || $product->is_type( array( 'variable', 'grouped' ) ) ) {
		return $html;
	}
	$lowest = diamcoffee_prior_lowest_price( $product );
	if ( null === $lowest ) {
		return $html;
	}
	$lowest = wc_get_price_to_display( $product, array( 'price' => $lowest ) );
	return $html . '<small class="prior-price">Χαμηλότερη τιμή 30 ημερών πριν την έκπτωση: ' . wc_price( $lowest ) . '</small>';
}, 30, 2 );
