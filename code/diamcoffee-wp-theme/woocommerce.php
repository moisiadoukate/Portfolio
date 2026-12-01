<?php
/**
 * Wrapper για όλες τις σελίδες του WooCommerce (κατάστημα, κατηγορίες, προϊόν).
 */
get_header();
?>
<main class="site-main">
	<?php woocommerce_content(); ?>
</main>
<?php
get_footer();
