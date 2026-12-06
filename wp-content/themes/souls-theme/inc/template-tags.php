<?php
/**
 * Fonctions d'affichage du thème.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalise une Âme (post WP) en tableau.
 */
function souls_get_soul( $post = null ) {
	$post = get_post( $post );
	$id   = $post->ID;

	$abilities = array();
	$raw       = (string) get_post_meta( $id, '_soul_abilities', true );
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts       = array_map( 'trim', explode( '|', $line, 2 ) );
		$abilities[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}

	$color = get_post_meta( $id, '_soul_color', true );

	return array(
		'id'         => $id,
		'name'       => get_the_title( $id ),
		'url'        => get_permalink( $id ),
		'role'       => get_post_meta( $id, '_soul_role', true ),
		'faction'    => get_post_meta( $id, '_soul_faction', true ),
		'tagline'    => get_post_meta( $id, '_soul_tagline', true ) ?: get_the_excerpt( $id ),
		'color'      => $color ? $color : '#6fe3d0',
		'force'      => (int) get_post_meta( $id, '_soul_force', true ),
		'mobilite'   => (int) get_post_meta( $id, '_soul_mobilite', true ),
		'arcane'     => (int) get_post_meta( $id, '_soul_arcane', true ),
		'difficulte' => max( 1, min( 3, (int) get_post_meta( $id, '_soul_difficulte', true ) ) ),
		'abilities'  => $abilities,
		'thumb'      => get_the_post_thumbnail_url( $id, 'large' ),
	);
}

/**
 * Liste des Âmes : depuis la base, ou démo si aucune n'existe encore.
 */
function souls_get_roster( $limit = -1 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'soul',
			'posts_per_page' => $limit,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);

	if ( $posts ) {
		return array_map( 'souls_get_soul', $posts );
	}

	$demo = souls_demo_data();
	foreach ( $demo as &$soul ) {
		$soul['url']   = '#';
		$soul['thumb'] = '';
	}
	return $limit > 0 ? array_slice( $demo, 0, $limit ) : $demo;
}

/**
 * Sceau art déco généré à partir du nom (aucune image nécessaire).
 */
function souls_sigil( $name, $class = '' ) {
	$hash  = crc32( $name );
	$rays  = 12 + ( $hash % 4 ) * 4;
	$inner = 3 + ( $hash % 3 );
	$letter = function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1 ) : substr( $name, 0, 1 );

	$svg  = '<svg class="sigil ' . esc_attr( $class ) . '" viewBox="0 0 200 200" aria-hidden="true">';
	$svg .= '<circle cx="100" cy="100" r="92" fill="none" stroke="currentColor" stroke-width="1" opacity=".5"/>';
	$svg .= '<circle cx="100" cy="100" r="86" fill="none" stroke="currentColor" stroke-width="2"/>';

	for ( $i = 0; $i < $rays; $i++ ) {
		$a  = deg2rad( 360 / $rays * $i );
		$r1 = ( 0 === $i % 2 ) ? 58 : 66;
		$svg .= sprintf(
			'<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f" stroke="currentColor" stroke-width="%s" opacity="%s"/>',
			100 + cos( $a ) * $r1,
			100 + sin( $a ) * $r1,
			100 + cos( $a ) * 80,
			100 + sin( $a ) * 80,
			( 0 === $i % 2 ) ? '2' : '1',
			( 0 === $i % 2 ) ? '1' : '.6'
		);
	}

	// Polygone intérieur.
	$pts = array();
	$n   = $inner + 2;
	for ( $i = 0; $i < $n; $i++ ) {
		$a     = deg2rad( 360 / $n * $i - 90 );
		$pts[] = sprintf( '%.1f,%.1f', 100 + cos( $a ) * 50, 100 + sin( $a ) * 50 );
	}
	$svg .= '<polygon points="' . implode( ' ', $pts ) . '" fill="currentColor" fill-opacity=".08" stroke="currentColor" stroke-width="1.5"/>';
	$svg .= '<circle cx="100" cy="100" r="34" fill="none" stroke="currentColor" stroke-width="1" stroke-dasharray="2 4"/>';
	$svg .= '<text x="100" y="114" text-anchor="middle" font-family="Cinzel, serif" font-weight="900" font-size="44" fill="currentColor">' . esc_html( $letter ) . '</text>';
	$svg .= '</svg>';

	return $svg;
}

/**
 * Barre de statistique.
 */
function souls_stat( $label, $value ) {
	$value = max( 0, min( 10, (int) $value ) );
	return sprintf(
		'<div class="stat"><span class="stat__label">%s</span><span class="stat__bar"><span style="--v:%d"></span></span><span class="stat__val">%02d</span></div>',
		esc_html( $label ),
		$value * 10,
		$value
	);
}

/**
 * Losanges de difficulté.
 */
function souls_difficulty( $level ) {
	$out = '<span class="diff" title="Difficulté ' . (int) $level . '/3">';
	for ( $i = 1; $i <= 3; $i++ ) {
		$out .= '<i class="' . ( $i <= $level ? 'on' : '' ) . '"></i>';
	}
	return $out . '</span>';
}

/**
 * Carte d'Âme (grille).
 */
function souls_card( $soul ) {
	?>
	<article class="soul-card reveal" data-role="<?php echo esc_attr( sanitize_title( $soul['role'] ) ); ?>" style="--soul: <?php echo esc_attr( $soul['color'] ); ?>">
		<a class="soul-card__link" href="<?php echo esc_url( $soul['url'] ); ?>">
			<div class="soul-card__art">
				<?php if ( ! empty( $soul['thumb'] ) ) : ?>
					<img src="<?php echo esc_url( $soul['thumb'] ); ?>" alt="<?php echo esc_attr( $soul['name'] ); ?>" loading="lazy">
				<?php else : ?>
					<?php echo souls_sigil( $soul['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php endif; ?>
				<span class="soul-card__role"><?php echo esc_html( $soul['role'] ); ?></span>
			</div>
			<div class="soul-card__body">
				<p class="soul-card__faction"><?php echo esc_html( $soul['faction'] ); ?></p>
				<h3 class="soul-card__name"><?php echo esc_html( $soul['name'] ); ?></h3>
				<p class="soul-card__tagline"><?php echo esc_html( $soul['tagline'] ); ?></p>
				<div class="soul-card__stats">
					<?php
					echo souls_stat( 'FOR', $soul['force'] ); // phpcs:ignore
					echo souls_stat( 'MOB', $soul['mobilite'] ); // phpcs:ignore
					echo souls_stat( 'ARC', $soul['arcane'] ); // phpcs:ignore
					?>
				</div>
				<div class="soul-card__foot">
					<?php echo souls_difficulty( $soul['difficulte'] ); // phpcs:ignore ?>
					<span class="soul-card__more">Dossier &rarr;</span>
				</div>
			</div>
		</a>
	</article>
	<?php
}

/**
 * Ornement de titre art déco.
 */
function souls_heading( $kicker, $title, $id = '' ) {
	?>
	<header class="section-head reveal"<?php echo $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?>>
		<p class="kicker"><span></span><?php echo esc_html( $kicker ); ?><span></span></p>
		<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
		<div class="deco-rule" aria-hidden="true"><i></i><b></b><i></i></div>
	</header>
	<?php
}
