<article <?php post_class( 'post-card reveal' ); ?>>
	<a href="<?php the_permalink(); ?>" class="post-card__link">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-card__img"><?php the_post_thumbnail( 'medium_large' ); ?></div>
		<?php endif; ?>
		<div class="post-card__body">
			<p class="post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
			<h3 class="post-card__title"><?php the_title(); ?></h3>
			<p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			<span class="soul-card__more">Lire &rarr;</span>
		</div>
	</a>
</article>
