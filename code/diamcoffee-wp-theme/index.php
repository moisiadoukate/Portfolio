<?php
/**
 * Γενικό template (άρθρα, αρχεία, αναζήτηση).
 */
get_header();
?>
<main class="site-main">
	<?php if ( have_posts() ) : ?>
		<?php if ( ! is_singular() ) : ?>
			<h1 class="page-title"><?php echo is_search() ? esc_html__( 'Αποτελέσματα αναζήτησης', 'diamcoffee' ) : wp_kses_post( get_the_archive_title() ?: get_bloginfo( 'name' ) ); ?></h1>
		<?php endif; ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom:48px">
				<?php if ( is_singular() ) : ?>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<div class="entry-content"><?php the_content(); ?></div>
				<?php else : ?>
					<h2 class="section-title" style="font-size:28px"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none"><?php the_title(); ?></a></h2>
					<div class="entry-content"><?php the_excerpt(); ?></div>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1 class="page-title"><?php esc_html_e( 'Δεν βρέθηκε τίποτα', 'diamcoffee' ); ?></h1>
		<p class="entry-content"><a href="<?php echo esc_url( diamcoffee_shop_url() ); ?>"><?php esc_html_e( 'Επιστροφή στο κατάστημα', 'diamcoffee' ); ?></a></p>
	<?php endif; ?>
</main>
<?php
get_footer();
