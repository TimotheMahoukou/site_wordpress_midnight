<?php get_header(); ?>

<section class="page-hero page-hero--full">
	<p class="kicker"><span></span>Erreur 404<span></span></p>
	<h1 class="page-hero__title">Cette rue n'existe plus.</h1>
	<p class="page-hero__lead">La ville s'est redessinée pendant la nuit. Revenez sur vos pas avant que le brouillard ne vous réclame.</p>
	<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à la gare centrale</a></p>
</section>

<?php
get_footer();
