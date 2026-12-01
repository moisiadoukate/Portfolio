<?php
/**
 * Αρχική σελίδα.
 */
get_header();

$shop_url = diamcoffee_shop_url();
$phone    = diamcoffee_opt( 'dc_phone' );
$email    = diamcoffee_opt( 'dc_email' );
$address  = diamcoffee_opt( 'dc_address' );
$has_wc   = class_exists( 'WooCommerce' );

// Εικόνα για κατηγορίες χωρίς δική τους εικόνα.
$default_image = get_template_directory_uri() . '/assets/img/category-default.jpg';

$categories = array();
if ( $has_wc ) {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'orderby'    => 'menu_order',
		'number'     => 6,
	) );
	if ( ! is_wp_error( $terms ) ) {
		$categories = $terms;
	}
}

$contact_status = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : '';
?>

<main class="front-page">

<!-- ══ HERO ════════════════════════════════════════════════ -->
<section class="hero" id="home">
	<div class="hero-bg" id="heroBg"></div>
	<div class="hero-overlay"></div>
	<div class="hero-content">
		<p class="hero-tagline">Γιαννιτσά, από το 1959</p>
		<h1 class="hero-title">Ο Καφές<br>που <em>αγαπάμε</em><br>πάνω από 65 χρόνια</h1>
		<p class="hero-subtitle">Φρεσκοκαβουρδισμένος καθημερινά, με άρωμα που σε ταξιδεύει<br>και γεύση που ξεχωρίζει — τώρα και με παράδοση στο σπίτι σου.</p>
		<div class="hero-buttons">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-primary-gold">Αγόρασε Online</a>
			<a href="#about" class="btn-outline-white">Η Ιστορία μας</a>
		</div>
	</div>
	<div class="hero-scroll">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
		scroll
	</div>
</section>

<!-- ══ STATS BAR ════════════════════════════════════════════ -->
<div class="stats-bar">
	<div class="stat-item"><span class="stat-number">1959</span><span class="stat-label">Έτος Ίδρυσης</span></div>
	<div class="stat-item"><span class="stat-number">65+</span><span class="stat-label">Χρόνια Εμπειρίας</span></div>
	<div class="stat-item"><span class="stat-number">100%</span><span class="stat-label">Φρέσκια Καβούρδιση</span></div>
	<div class="stat-item"><span class="stat-number">3ης</span><span class="stat-label">Γενιάς Επιχείρηση</span></div>
</div>

<!-- ══ PRODUCT CATEGORIES ═══════════════════════════════════ -->
<section class="products" id="products">
	<div class="products-inner">
		<div class="products-header reveal">
			<p class="section-label">Τα Προϊόντα μας</p>
			<h2 class="section-title">Εκλεκτά <em>αρώματα</em> &amp; γεύσεις</h2>
			<div class="section-line centered"></div>
		</div>
		<div class="products-grid">
			<?php if ( $categories ) : ?>
				<?php foreach ( $categories as $i => $cat ) :
					$thumb_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
					$img      = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : $default_image;
					// Οι γραφικές ετικέτες (cat-*.jpg) έχουν ήδη το όνομα πάνω τους: δείχνουμε μόνο το «Δες τα προϊόντα».
					$is_label = $thumb_id && 0 === strpos( basename( (string) get_attached_file( $thumb_id ) ), 'cat-' );
					?>
					<a class="product-card reveal<?php echo $is_label ? ' is-label' : ''; ?>" href="<?php echo esc_url( get_term_link( $cat ) ); ?>" style="transition-delay:<?php echo esc_attr( ( $i % 3 ) * 0.1 ); ?>s">
						<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>" loading="lazy"/>
						<?php if ( $is_label ) : ?>
							<span class="label-cta"><?php echo esc_html( sprintf( _n( '%d προϊόν', '%d προϊόντα', $cat->count, 'diamcoffee' ), $cat->count ) ); ?> · Δες τα προϊόντα →</span>
						</a>
						<?php continue; endif; ?>
						<div class="product-overlay"></div>
						<div class="product-info">
							<span class="product-category"><?php echo esc_html( sprintf( _n( '%d προϊόν', '%d προϊόντα', $cat->count, 'diamcoffee' ), $cat->count ) ); ?></span>
							<div class="product-name"><?php echo esc_html( $cat->name ); ?></div>
							<?php if ( $cat->description ) : ?>
								<p class="product-desc"><?php echo esc_html( wp_trim_words( $cat->description, 20 ) ); ?></p>
							<?php endif; ?>
							<span class="product-cta">Δες τα προϊόντα →</span>
						</div>
					</a>
				<?php endforeach; ?>
			<?php else : ?>
				<p style="grid-column:1/-1;text-align:center;color:var(--text-light)">
					Πρόσθεσε κατηγορίες προϊόντων από το WooCommerce (Προϊόντα → Κατηγορίες) για να εμφανιστούν εδώ.
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $has_wc ) : ?>
<!-- ══ FEATURED PRODUCTS ════════════════════════════════════ -->
<section class="featured" id="eshop">
	<div class="featured-inner">
		<div class="featured-header reveal">
			<p class="section-label">E-shop</p>
			<h2 class="section-title">Οι <em>αγαπημένοι</em> μας</h2>
			<div class="section-line centered"></div>
		</div>
		<?php echo do_shortcode( '[products limit="8" columns="4" orderby="popularity"]' ); ?>
		<div class="featured-more">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-primary-gold">Όλα τα προϊόντα</a>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- ══ ABOUT ════════════════════════════════════════════════ -->
<section class="about" id="about">
	<div class="about-inner">
		<div class="about-text reveal-left">
			<p class="section-label">Η Ιστορία μας</p>
			<h2 class="section-title">Μια οικογένεια,<br>μια <em>αγάπη</em> για τον καφέ</h2>
			<div class="section-line"></div>
			<p>Στην πόλη των <strong>Γιαννιτσών</strong>, από το <strong>1959</strong>, το Καφεκοπτείο ΔΙΑΜΑΝΤΟΠΟΥΛΟΣ αποτελεί σημείο αναφοράς για τους λάτρεις του καλού καφέ. Μια γνήσια οικογενειακή επιχείρηση που περνά από γενιά σε γενιά, με αγάπη για το άρωμα, τη φρεσκάδα και την ποιότητα.</p>
			<p>Με σεβασμό στην παράδοση αλλά και με ματιά στο μέλλον, συνεχίζουμε να καβουρδίζουμε <strong>καθημερινά</strong> μοναδικό καφέ με το δικό του ξεχωριστό, εντυπωσιακό άρωμα, προσφέροντας σε κάθε πελάτη εμπειρία και αυθεντική γεύση.</p>
			<ul class="about-list">
				<li>Φρεσκοκαβουρδισμένος ελληνικός καφές — καθημερινά</li>
				<li>Ποικιλίες εσπρέσο και καφέ φίλτρου</li>
				<li>Αρωματικοί καφέδες φίλτρου σε πέντε γεύσεις</li>
				<li>Επιλογές χωρίς καφεΐνη</li>
				<li>Στιγμιαίος καφές και κακάο</li>
				<li>Αποστολή σε όλη την Ελλάδα</li>
			</ul>
			<a href="<?php echo esc_url( $shop_url ); ?>" class="btn-primary-gold" style="display:inline-block;text-decoration:none;">Δες το E-shop</a>
		</div>
		<div class="about-image-wrap reveal-right">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/about.jpg' ); ?>" alt="Καβούρδισμα καφέ Διαμαντόπουλος" loading="lazy"/>
			<div class="about-badge">
				<span class="year">1959</span>
				<span class="year-label">Από το έτος</span>
			</div>
		</div>
	</div>
</section>

<!-- ══ PROCESS ══════════════════════════════════════════════ -->
<section class="process">
	<div class="process-inner">
		<div class="process-header reveal">
			<p class="section-label">Η Διαδικασία μας</p>
			<h2 class="section-title">Από τον κόκκο στο <em style="color:var(--gold-light)">φλιτζάνι</em></h2>
			<div class="section-line centered"></div>
		</div>
		<div class="process-steps">
			<div class="process-step reveal">
				<span class="step-number">01</span><span class="step-icon">🌍</span>
				<h3 class="step-title">Επιλογή Κόκκων</h3>
				<p class="step-text">Επιλέγουμε τους καλύτερους κόκκους από τις σπουδαιότερες καφεοπαραγωγικές περιοχές του κόσμου.</p>
			</div>
			<div class="process-step reveal" style="transition-delay:0.15s">
				<span class="step-number">02</span><span class="step-icon">🔥</span>
				<h3 class="step-title">Φρέσκια Καβούρδιση</h3>
				<p class="step-text">Καβουρδίζουμε καθημερινά σε μικρές ποσότητες για να εξασφαλίσουμε τέλεια φρεσκάδα και άρωμα.</p>
			</div>
			<div class="process-step reveal" style="transition-delay:0.3s">
				<span class="step-number">03</span><span class="step-icon">⚙️</span>
				<h3 class="step-title">Άλεσμα στην Ώρα</h3>
				<p class="step-text">Αλέθουμε τον καφέ φρέσκο για κάθε παραγγελία — η γεύση ξεκινά από εδώ.</p>
			</div>
			<div class="process-step reveal" style="transition-delay:0.45s">
				<span class="step-number">04</span><span class="step-icon">📦</span>
				<h3 class="step-title">Στην Πόρτα σας</h3>
				<p class="step-text">Συσκευάζουμε με επιμέλεια και το στέλνουμε σε όλη την Ελλάδα — ή περάστε να το παραλάβετε από το κατάστημα.</p>
			</div>
		</div>
	</div>
</section>

<!-- ══ STORE ════════════════════════════════════════════════ -->
<section class="store" id="store">
	<div class="store-inner">
		<div class="reveal-left">
			<p class="section-label">Το Κατάστημά μας</p>
			<h2 class="section-title">Ελάτε να μας<br><em>γνωρίσετε</em></h2>
			<div class="section-line"></div>
			<div class="store-info-items">
				<div class="store-info-item">
					<div class="store-icon-wrap">📍</div>
					<div><h4>Διεύθυνση</h4><p><?php echo esc_html( $address ); ?></p></div>
				</div>
				<div class="store-info-item">
					<div class="store-icon-wrap">⏰</div>
					<div>
						<h4>Ώρες Λειτουργίας</h4>
						<div class="store-hours-grid">
							<span class="day">Δευ – Παρ</span><span class="time"><?php echo esc_html( diamcoffee_opt( 'dc_hours_weekdays' ) ); ?></span>
							<span class="day">Σάββατο</span><span class="time"><?php echo esc_html( diamcoffee_opt( 'dc_hours_saturday' ) ); ?></span>
							<span class="day">Κυριακή</span><span class="time"><?php echo esc_html( diamcoffee_opt( 'dc_hours_sunday' ) ); ?></span>
						</div>
					</div>
				</div>
				<?php if ( $phone ) : ?>
				<div class="store-info-item">
					<div class="store-icon-wrap">📞</div>
					<div><h4>Τηλέφωνο</h4><p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" style="color:var(--text-light);text-decoration:none;"><?php echo esc_html( $phone ); ?></a></p></div>
				</div>
				<?php endif; ?>
				<?php if ( $email ) : ?>
				<div class="store-info-item">
					<div class="store-icon-wrap">📧</div>
					<div><h4>Email</h4><p><a href="mailto:<?php echo esc_attr( $email ); ?>" style="color:var(--text-light);text-decoration:none;"><?php echo esc_html( $email ); ?></a></p></div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<div class="store-map reveal-right">
			<?php // Ο χάρτης φορτώνει μόνο με κλικ: η Google Maps βάζει cookies, άρα χρειάζεται συγκατάθεση. ?>
			<div class="map-consent" id="mapConsent" data-src="https://maps.google.com/maps?q=<?php echo esc_attr( rawurlencode( $address ) ); ?>&amp;t=&amp;z=16&amp;ie=UTF8&amp;iwloc=&amp;output=embed">
				<div class="map-consent-inner">
					<p>Ο χάρτης παρέχεται από την Google, που μπορεί να αποθηκεύσει cookies και να λάβει τη διεύθυνση IP σας.<?php if ( $cookies_url = diamcoffee_page_url( 'politiki-cookies' ) ) : ?> <a href="<?php echo esc_url( $cookies_url ); ?>">Περισσότερα</a><?php endif; ?></p>
					<button type="button" class="btn-primary-gold" id="mapLoad">Εμφάνιση χάρτη</button>
				</div>
			</div>
			<a href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode( $address ); ?>" target="_blank" rel="noopener" class="store-map-link">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
				Άνοιγμα στο Google Maps
			</a>
		</div>
	</div>
</section>

<!-- ══ CONTACT ══════════════════════════════════════════════ -->
<section class="contact" id="contact">
	<div class="contact-inner">
		<div class="reveal-left">
			<p class="section-label">Επικοινωνία</p>
			<h2 class="section-title">Μιλήστε μας<br>για <em>παραγγελίες</em></h2>
			<div class="section-line"></div>
			<div class="contact-info-items">
				<div class="contact-info-item">
					<div class="contact-icon">🛒</div>
					<div>
						<h4>Online Παραγγελίες</h4>
						<p>Παραγγείλτε από το <a href="<?php echo esc_url( $shop_url ); ?>" style="display:inline;color:var(--gold)">e-shop</a> με κάρτα, PayPal, τραπεζική κατάθεση ή αντικαταβολή.</p>
					</div>
				</div>
				<div class="contact-info-item">
					<div class="contact-icon">☕</div>
					<div>
						<h4>Λιανική Πώληση</h4>
						<p>Επισκεφθείτε μας στο κατάστημα για προσωπική εξυπηρέτηση<?php echo $phone ? ' ή καλέστε μας στο ' . esc_html( $phone ) : ''; ?>.</p>
					</div>
				</div>
			</div>
			<div class="wholesale-banner">
				<h4>🏭 Χονδρική Πώληση</h4>
				<p>Εξυπηρετούμε καφέ, εστιατόρια, ξενοδοχεία και επαγγελματίες της εστίασης με σταθερή ποιότητα, ανταγωνιστικές τιμές και αξιόπιστη συνεργασία.</p>
			</div>
		</div>
		<form class="contact-form reveal-right" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<h3>Στείλτε μας μήνυμα</h3>
			<input type="hidden" name="action" value="dc_contact"/>
			<?php wp_nonce_field( 'dc_contact', 'dc_contact_nonce' ); ?>
			<input type="text" name="dc_website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true"/>
			<div class="form-row">
				<div class="form-group">
					<label for="c-name">Όνομα</label>
					<input type="text" id="c-name" name="dc_name" placeholder="Όνομα Επώνυμο" required/>
				</div>
				<div class="form-group">
					<label for="c-phone">Τηλέφωνο</label>
					<input type="tel" id="c-phone" name="dc_phone" placeholder="π.χ. 6912345678"/>
				</div>
			</div>
			<div class="form-group">
				<label for="c-email">Email</label>
				<input type="email" id="c-email" name="dc_email" placeholder="email@example.com" required/>
			</div>
			<div class="form-group">
				<label for="c-subject">Θέμα</label>
				<select id="c-subject" name="dc_subject" required>
					<option value="">Επίλεξε θέμα...</option>
					<option value="Παραγγελία καφέ">Παραγγελία καφέ</option>
					<option value="Χονδρική">Χονδρική συνεργασία</option>
					<option value="Γενική Ερώτηση">Γενική Ερώτηση</option>
				</select>
			</div>
			<div class="form-group">
				<label for="c-message">Μήνυμα</label>
				<textarea id="c-message" name="dc_message" placeholder="Γράψτε το μήνυμά σας..." required></textarea>
			</div>
			<p style="font-size:12px;color:var(--text-light);margin-bottom:12px;line-height:1.6">Τα στοιχεία σας χρησιμοποιούνται μόνο για να απαντήσουμε στο μήνυμά σας.<?php if ( $privacy = diamcoffee_page_url( 'politiki-aporritou' ) ) : ?> <a href="<?php echo esc_url( $privacy ); ?>" style="color:var(--gold)">Πολιτική Απορρήτου</a><?php endif; ?></p>
			<button type="submit" class="btn-submit">Αποστολή Μηνύματος</button>
			<?php if ( 'sent' === $contact_status ) : ?>
				<div class="contact-success" style="display:block">✅ Το μήνυμά σας στάλθηκε! Θα επικοινωνήσουμε σύντομα.</div>
			<?php elseif ( 'missing' === $contact_status ) : ?>
				<div class="contact-error">Παρακαλώ συμπλήρωσε όλα τα υποχρεωτικά πεδία.</div>
			<?php elseif ( 'error' === $contact_status ) : ?>
				<div class="contact-error">Κάτι πήγε στραβά. Δοκίμασε ξανά ή στείλε μας email.</div>
			<?php endif; ?>
		</form>
	</div>
</section>

</main>

<?php
get_footer();
