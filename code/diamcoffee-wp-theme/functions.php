<?php
/**
 * Diamcoffee — λειτουργίες θέματος.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIAMCOFFEE_VERSION', '1.2.0' );

require_once __DIR__ . '/inc/legal.php';
require_once __DIR__ . '/inc/food-info.php';
require_once __DIR__ . '/inc/price-history.php';
require_once __DIR__ . '/inc/checkout.php';
require_once __DIR__ . '/inc/withdrawal.php';

/* ── Βασική υποστήριξη θέματος ─────────────────────────── */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'diamcoffee', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 800,
		'product_grid'          => array(
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Κύριο μενού', 'diamcoffee' ),
		'footer'  => __( 'Μενού footer', 'diamcoffee' ),
	) );
} );

/* ── Styles & scripts ──────────────────────────────────── */
add_action( 'wp_enqueue_scripts', function () {
	// Γραμματοσειρές τοπικά (όχι από Google) ώστε να μη στέλνεται η IP του επισκέπτη σε τρίτους.
	wp_enqueue_style( 'diamcoffee-fonts', get_template_directory_uri() . '/assets/fonts/fonts.css', array(), DIAMCOFFEE_VERSION );
	wp_enqueue_style( 'diamcoffee-style', get_stylesheet_uri(), array( 'diamcoffee-fonts' ), DIAMCOFFEE_VERSION );
	wp_enqueue_script( 'diamcoffee-main', get_template_directory_uri() . '/assets/js/main.js', array(), DIAMCOFFEE_VERSION, true );
} );

/* ── Στοιχεία καταστήματος (Εμφάνιση → Προσαρμογή) ────── */
function diamcoffee_defaults() {
	return array(
		'dc_phone'   => '',
		'dc_email'   => 'info@diamantopoulos-coffee.gr',
		'dc_address' => 'Μητροπόλεως 65, Γιαννιτσά, 58100',
		'dc_hours_weekdays' => '08:00 – 20:00',
		'dc_hours_saturday' => '09:00 – 16:00',
		'dc_hours_sunday'   => 'Κλειστά',
		'dc_legal_name'     => '',
		'dc_legal_form'     => '',
		'dc_vat'            => '',
		'dc_doy'            => '',
		'dc_gemi'           => '',
		'dc_chamber'        => '',
	);
}

function diamcoffee_opt( $key ) {
	$defaults = diamcoffee_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'diamcoffee_store', array(
		'title'    => __( 'Στοιχεία Καταστήματος', 'diamcoffee' ),
		'priority' => 30,
	) );

	$fields = array(
		'dc_phone'          => __( 'Τηλέφωνο', 'diamcoffee' ),
		'dc_email'          => __( 'Email', 'diamcoffee' ),
		'dc_address'        => __( 'Διεύθυνση', 'diamcoffee' ),
		'dc_hours_weekdays' => __( 'Ωράριο Δευ–Παρ', 'diamcoffee' ),
		'dc_hours_saturday' => __( 'Ωράριο Σαββάτου', 'diamcoffee' ),
		'dc_hours_sunday'   => __( 'Ωράριο Κυριακής', 'diamcoffee' ),
		'dc_legal_name'     => __( 'Επωνυμία (όπως στο ΓΕΜΗ)', 'diamcoffee' ),
		'dc_legal_form'     => __( 'Νομική μορφή (π.χ. Ατομική επιχείρηση, Ο.Ε., Ι.Κ.Ε.)', 'diamcoffee' ),
		'dc_vat'            => __( 'ΑΦΜ', 'diamcoffee' ),
		'dc_doy'            => __( 'ΔΟΥ', 'diamcoffee' ),
		'dc_gemi'           => __( 'Αριθμός ΓΕΜΗ', 'diamcoffee' ),
		'dc_chamber'        => __( 'Επιμελητήριο (π.χ. Επιμελητήριο Πέλλας)', 'diamcoffee' ),
	);
	$defaults = diamcoffee_defaults();

	foreach ( $fields as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $defaults[ $id ],
			'sanitize_callback' => 'dc_email' === $id ? 'sanitize_email' : 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'diamcoffee_store',
			'type'    => 'text',
		) );
	}
} );

/* ── Καλάθι στο μενού ──────────────────────────────────── */
function diamcoffee_cart_link() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	ob_start();
	?>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="nav-cart" aria-label="<?php esc_attr_e( 'Καλάθι', 'diamcoffee' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 01-8 0"/></svg>
		<span class="cart-count<?php echo $count ? '' : ' empty'; ?>"><?php echo esc_html( $count ); ?></span>
	</a>
	<?php
	return ob_get_clean();
}

// Ενημέρωση του αριθμού στο καλάθι χωρίς ανανέωση σελίδας.
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$count = WC()->cart->get_cart_contents_count();
	$fragments['span.cart-count'] = '<span class="cart-count' . ( $count ? '' : ' empty' ) . '">' . esc_html( $count ) . '</span>';
	return $fragments;
} );

/* ── Χρήσιμα URLs ──────────────────────────────────────── */
function diamcoffee_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

function diamcoffee_wholesale_url() {
	$page = get_page_by_path( 'xondriki' );
	return $page ? get_permalink( $page ) : home_url( '/#contact' );
}

/* ── WooCommerce wrappers ──────────────────────────────── */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_filter( 'loop_shop_columns', function () {
	return 4;
} );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/* ── Φόρμα επικοινωνίας αρχικής ────────────────────────── */
function diamcoffee_handle_contact() {
	$redirect = home_url( '/#contact' );

	if ( ! isset( $_POST['dc_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dc_contact_nonce'] ), 'dc_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	// Honeypot κατά των spam bots.
	if ( ! empty( $_POST['dc_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['dc_name'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['dc_phone'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['dc_email'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['dc_subject'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['dc_message'] ?? '' ) );

	if ( ! $name || ! is_email( $email ) || ! $subject || ! $message ) {
		wp_safe_redirect( add_query_arg( 'contact', 'missing', $redirect ) );
		exit;
	}

	$to   = diamcoffee_opt( 'dc_email' ) ?: get_option( 'admin_email' );
	$body = "Όνομα: {$name}\nΤηλέφωνο: {$phone}\nEmail: {$email}\nΘέμα: {$subject}\n\n{$message}";
	$sent = wp_mail( $to, '[Ιστοσελίδα] ' . $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'sent' : 'error', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_dc_contact', 'diamcoffee_handle_contact' );
add_action( 'admin_post_dc_contact', 'diamcoffee_handle_contact' );
