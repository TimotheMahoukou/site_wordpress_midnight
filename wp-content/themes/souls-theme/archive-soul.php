<?php
/**
 * Registre complet des Âmes.
 */
get_header();

$roster = souls_get_roster();
$roles  = array();
foreach ( $roster as $s ) {
	if ( $s['role'] ) {
		$roles[ sanitize_title( $s['role'] ) ] = $s['role'];
	}
}
?>

<section class="page-hero">
	<p class="kicker"><span></span>Archives de la préfecture<span></span></p>
	<h1 class="page-hero__title">Le Registre des Âmes</h1>
	<p class="page-hero__lead">Chaque dossier a été retrouvé dans les décombres du commissariat de la 3<sup>e</sup> avenue. Certains sont encore tachés de lueur bleue.</p>
</section>

<section class="section section--tight">
	<div class="filters reveal" role="group" aria-label="Filtrer par rôle">
		<button class="filter is-active" data-filter="all">Toutes</button>
		<?php foreach ( $roles as $slug => $label ) : ?>
			<button class="filter" data-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
		<?php endforeach; ?>
	</div>

	<div class="soul-grid">
		<?php foreach ( $roster as $soul ) : ?>
			<?php souls_card( $soul ); ?>
		<?php endforeach; ?>
	</div>
</section>

<?php
get_footer();
