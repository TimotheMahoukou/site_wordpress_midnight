<?php
/**
 * Dossier d'une Âme.
 */
get_header();

while ( have_posts() ) :
	the_post();
	$soul = souls_get_soul();
	$keys = array( 'I', 'II', 'III', 'IV', 'V', 'VI' );
	?>

	<article class="dossier" style="--soul: <?php echo esc_attr( $soul['color'] ); ?>">
		<div class="dossier__hero">
			<div class="dossier__art reveal">
				<?php if ( $soul['thumb'] ) : ?>
					<img src="<?php echo esc_url( $soul['thumb'] ); ?>" alt="<?php echo esc_attr( $soul['name'] ); ?>">
				<?php else : ?>
					<?php echo souls_sigil( $soul['name'], 'sigil--large' ); // phpcs:ignore ?>
				<?php endif; ?>
			</div>

			<div class="dossier__id reveal">
				<p class="kicker kicker--left"><?php echo esc_html( $soul['faction'] ); ?> &middot; <?php echo esc_html( $soul['role'] ); ?></p>
				<h1 class="dossier__name"><?php the_title(); ?></h1>
				<p class="dossier__tagline">« <?php echo esc_html( $soul['tagline'] ); ?> »</p>

				<div class="dossier__stats">
					<?php
					echo souls_stat( 'Force', $soul['force'] ); // phpcs:ignore
					echo souls_stat( 'Mobilité', $soul['mobilite'] ); // phpcs:ignore
					echo souls_stat( 'Arcane', $soul['arcane'] ); // phpcs:ignore
					?>
					<div class="stat"><span class="stat__label">Difficulté</span><?php echo souls_difficulty( $soul['difficulte'] ); // phpcs:ignore ?></div>
				</div>
			</div>
		</div>

		<?php if ( $soul['abilities'] ) : ?>
			<section class="section section--tight">
				<?php souls_heading( 'Capacités', 'Arsenal occulte' ); ?>
				<div class="abilities">
					<?php foreach ( $soul['abilities'] as $i => $ab ) : ?>
						<div class="ability reveal<?php echo ( $i === count( $soul['abilities'] ) - 1 ) ? ' ability--ult' : ''; ?>">
							<span class="ability__key"><?php echo esc_html( $keys[ $i ] ?? (string) ( $i + 1 ) ); ?></span>
							<h3><?php echo esc_html( $ab[0] ); ?></h3>
							<p><?php echo esc_html( $ab[1] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<section class="section section--tight">
			<?php souls_heading( 'Dossier', 'Ce que l\'on sait' ); ?>
			<div class="prose reveal">
				<?php the_content(); ?>
			</div>
		</section>

		<nav class="dossier__nav">
			<?php previous_post_link( '<span class="dossier__prev">%link</span>', '&larr; %title' ); ?>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'soul' ) ); ?>">Registre</a>
			<?php next_post_link( '<span class="dossier__next">%link</span>', '%title &rarr;' ); ?>
		</nav>
	</article>

	<?php
endwhile;

get_footer();
