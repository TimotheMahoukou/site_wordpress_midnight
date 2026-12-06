<?php
/**
 * Gabarit par défaut (blog, archives, recherche, articles).
 */
get_header();
?>

<section class="page-hero">
	<p class="kicker"><span></span>La Gazette de Minuit<span></span></p>
	<h1 class="page-hero__title">
		<?php
		if ( is_singular() ) {
			single_post_title();
		} elseif ( is_search() ) {
			printf( 'Recherche : %s', esc_html( get_search_query() ) );
		} elseif ( is_archive() ) {
			the_archive_title();
		} else {
			echo 'Dernières nouvelles';
		}
		?>
	</h1>
	<?php if ( is_singular( 'post' ) ) : ?>
		<p class="page-hero__lead"><?php echo esc_html( get_the_date() ); ?></p>
	<?php endif; ?>
</section>

<section class="section section--tight">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_singular() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'prose reveal' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="prose__cover"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
					<?php the_content(); ?>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					echo '<div class="prose">';
					comments_template();
					echo '</div>';
				}
				?>
			<?php endwhile; ?>
		<?php else : ?>
			<div class="news-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'parts/post-card' );
				endwhile;
				?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php endif; ?>
	<?php else : ?>
		<p class="center">Rien ici. Seulement du brouillard.</p>
	<?php endif; ?>
</section>

<?php
get_footer();
