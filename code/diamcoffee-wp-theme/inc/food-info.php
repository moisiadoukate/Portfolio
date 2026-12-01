<?php
/**
 * Υποχρεωτικές πληροφορίες τροφίμων (Καν. 1169/2011) και τιμή ανά κιλό.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function diamcoffee_food_fields() {
	return array(
		'_dc_ingredients' => array( 'Συστατικά', 'textarea', 'π.χ. 100% καφές Arabica (Βραζιλία, Κολομβία)' ),
		'_dc_allergens'   => array( 'Αλλεργιογόνα που περιέχει', 'text', 'π.χ. Αμύγδαλα — αφήστε κενό αν δεν περιέχει' ),
		'_dc_may_contain' => array( 'Μπορεί να περιέχει ίχνη', 'text', 'π.χ. ξηρών καρπών (αμύγδαλα, φουντούκια)' ),
		'_dc_storage'     => array( 'Συνθήκες αποθήκευσης', 'text', 'π.χ. Σε δροσερό και ξηρό μέρος, μακριά από το φως' ),
		'_dc_origin'      => array( 'Χώρα προέλευσης', 'text', 'π.χ. Ελλάδα / Κολομβία' ),
		'_dc_nutrition'   => array( 'Διατροφική δήλωση (ανά 100g)', 'textarea', "Ενέργεια: ... kJ / ... kcal\nΛιπαρά: ... g\n  εκ των οποίων κορεσμένα: ... g\nΥδατάνθρακες: ... g\n  εκ των οποίων σάκχαρα: ... g\nΠρωτεΐνες: ... g\nΑλάτι: ... g" ),
	);
}

/* ── Admin: καρτέλα «Πληροφορίες τροφίμου» στα Δεδομένα προϊόντος ── */
add_filter( 'woocommerce_product_data_tabs', function ( $tabs ) {
	$tabs['dc_food'] = array(
		'label'    => 'Πληροφορίες τροφίμου',
		'target'   => 'dc_food_data',
		'priority' => 15,
	);
	return $tabs;
} );

add_action( 'woocommerce_product_data_panels', function () {
	global $product_object;
	echo '<div id="dc_food_data" class="panel woocommerce_options_panel hidden">';
	echo '<p class="form-field" style="color:#646970">Εμφανίζονται στη σελίδα του προϊόντος πριν την αγορά (υποχρεωτικό για τρόφιμα). Η καθαρή ποσότητα προκύπτει από το <strong>Βάρος</strong> στην καρτέλα Αποστολή ή στις Παραλλαγές.</p>';
	foreach ( diamcoffee_food_fields() as $key => list( $label, $type, $placeholder ) ) {
		$args = array(
			'id'          => $key,
			'label'       => $label,
			'value'       => $product_object ? $product_object->get_meta( $key ) : '',
			'placeholder' => $placeholder,
		);
		if ( 'textarea' === $type ) {
			$args['custom_attributes'] = array( 'rows' => 'nutrition' === substr( $key, 4 ) ? 8 : 3 );
			woocommerce_wp_textarea_input( $args );
		} else {
			woocommerce_wp_text_input( $args );
		}
	}
	echo '</div>';
} );

add_action( 'woocommerce_admin_process_product_object', function ( $product ) {
	foreach ( diamcoffee_food_fields() as $key => list( , $type ) ) {
		if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce ελέγχει το nonce.
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore
		$value = 'textarea' === $type ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		$product->update_meta_data( $key, $value );
	}
} );

/* ── Frontend: καρτέλα στη σελίδα προϊόντος ── */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	$tabs['dc_food'] = array(
		'title'    => 'Πληροφορίες τροφίμου',
		'priority' => 5,
		'callback' => 'diamcoffee_food_tab',
	);
	return $tabs;
} );

/** Καθαρές ποσότητες του προϊόντος (π.χ. "100 g / 200 g / 500 g / 1 kg"). */
function diamcoffee_net_quantities( $product ) {
	$products = $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_children() ) ) : array( $product );
	$out      = array();
	foreach ( $products as $p ) {
		$grams = wc_get_weight( (float) $p->get_weight(), 'g' );
		if ( $grams > 0 ) {
			$out[ (string) $grams ] = $grams >= 1000 ? wc_format_localized_decimal( $grams / 1000 ) . ' kg' : $grams . ' g';
		}
	}
	ksort( $out, SORT_NUMERIC );
	return implode( ' / ', $out );
}

function diamcoffee_food_tab() {
	global $product;
	$rows = array(
		'Ονομασία'          => $product->get_name(),
		'Καθαρή ποσότητα'   => diamcoffee_net_quantities( $product ),
		'Συστατικά'         => $product->get_meta( '_dc_ingredients' ),
		'Αλλεργιογόνα'      => $product->get_meta( '_dc_allergens' ),
		'Μπορεί να περιέχει ίχνη' => $product->get_meta( '_dc_may_contain' ),
		'Συνθήκες αποθήκευσης'    => $product->get_meta( '_dc_storage' ),
		'Χώρα προέλευσης'         => $product->get_meta( '_dc_origin' ),
		'Διατροφική δήλωση (ανά 100g)' => $product->get_meta( '_dc_nutrition' ),
		'Υπεύθυνος επιχείρησης τροφίμων' => trim( ( diamcoffee_opt( 'dc_legal_name' ) ?: 'Καφεκοπτείο Διαμαντόπουλος' ) . ', ' . diamcoffee_opt( 'dc_address' ), ', ' ),
	);
	echo '<h2>Πληροφορίες τροφίμου</h2><table class="food-info shop_attributes"><tbody>';
	foreach ( $rows as $label => $value ) {
		if ( '' === trim( (string) $value ) ) {
			continue;
		}
		$value = nl2br( esc_html( $value ) );
		if ( 'Αλλεργιογόνα' === $label ) {
			$value = '<strong>' . $value . '</strong>';
		}
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $value . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput -- ήδη escaped.
	}
	echo '</tbody></table>';
}

/* Σύντομη ένδειξη αλλεργιογόνων δίπλα στο κουμπί αγοράς. */
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	$allergens = $product->get_meta( '_dc_allergens' );
	$traces    = $product->get_meta( '_dc_may_contain' );
	if ( ! $allergens && ! $traces ) {
		return;
	}
	echo '<p class="allergen-note">⚠️ ';
	if ( $allergens ) {
		echo 'Περιέχει: <strong>' . esc_html( $allergens ) . '</strong>. ';
	}
	if ( $traces ) {
		echo 'Μπορεί να περιέχει ίχνη ' . esc_html( $traces ) . '.';
	}
	echo '</p>';
}, 25 );

/* ── Τιμή ανά κιλό δίπλα σε κάθε τιμή ── */
function diamcoffee_price_per_kg( $product ) {
	$kg    = wc_get_weight( (float) $product->get_weight(), 'kg' );
	$price = (float) wc_get_price_to_display( $product );
	return ( $kg > 0 && $price > 0 ) ? $price / $kg : 0;
}

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	if ( '' === $html || $product->is_type( 'grouped' ) ) {
		return $html;
	}
	if ( $product->is_type( 'variable' ) ) {
		$per = array();
		foreach ( $product->get_visible_children() as $id ) {
			$v = wc_get_product( $id );
			if ( $v && ( $p = diamcoffee_price_per_kg( $v ) ) ) {
				$per[] = $p;
			}
		}
		if ( ! $per ) {
			return $html;
		}
		$min   = min( $per );
		$max   = max( $per );
		$label = ( round( $min, 2 ) === round( $max, 2 ) ) ? wc_price( $min ) : wc_price( $min ) . ' – ' . wc_price( $max );
		return $html . ' <small class="unit-price">(' . $label . ' / kg)</small>';
	}
	$per = diamcoffee_price_per_kg( $product );
	return $per ? $html . ' <small class="unit-price">(' . wc_price( $per ) . ' / kg)</small>' : $html;
}, 20, 2 );
