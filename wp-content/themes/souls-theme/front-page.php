<?php
/**
 * Page d'accueil.
 */
get_header();

$roster = souls_get_roster();
?>

<section class="hero">
	<div class="hero__sky" aria-hidden="true">
		<div class="hero__glow"></div>
		<svg class="hero__skyline" viewBox="0 0 1440 360" preserveAspectRatio="xMidYMax slice">
			<path d="M0 360V250h40v-40h30v60h20V180h50v-30h20v30h30v90h40V140l30-40 30 40v130h30V200h60v-50h10v-40h20v40h10v50h40v70h30V160h20V90l25-50 25 50v70h20v110h40V210h70v60h30V120h15V70h30v50h15v150h40V190h50v80h30V150l40-30 40 30v120h40V230h60v-60h20v60h40v40h30V170h20v-40h40v40h20v100h40V220h60v140Z" fill="currentColor"/>
		</svg>
		<div class="hero__fog"></div>
	</div>

	<div class="hero__content">
		<p class="kicker reveal"><span></span>Minuit éternel &middot; Depuis 1927<span></span></p>
		<h1 class="hero__title reveal">
			<span class="hero__title-small">Les rues ont faim.</span>
			Les âmes aussi.
		</h1>
		<p class="hero__lead reveal">Six âmes perdues. Deux maisons rivales. Une ville figée à minuit, où chaque victoire se paie en <strong>Souls</strong> et chaque défaite coûte un peu plus qu'une vie.</p>
		<div class="hero__cta reveal">
			<a class="btn" href="#ames">Découvrir les Âmes</a>
			<a class="btn btn--ghost" href="#codex">Lire le Codex</a>
		</div>
	</div>

	<dl class="hero__ticker reveal">
		<div><dt>Âmes</dt><dd><?php echo esc_html( str_pad( count( $roster ), 2, '0', STR_PAD_LEFT ) ); ?></dd></div>
		<div><dt>Factions</dt><dd>02</dd></div>
		<div><dt>Quartiers</dt><dd>04</dd></div>
		<div><dt>Heure</dt><dd>00:00</dd></div>
	</dl>
</section>

<div class="marquee" aria-hidden="true">
	<div class="marquee__track">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span>Réclamez vos Souls</span><b>◆</b>
			<span>Tenez la ligne</span><b>◆</b>
			<span>Brisez le Gardien</span><b>◆</b>
			<span>Le Patron vous observe</span><b>◆</b>
			<span>Minuit ne finit jamais</span><b>◆</b>
		<?php endfor; ?>
	</div>
</div>

<section class="section" id="ames">
	<?php souls_heading( 'Le Registre', 'Choisissez votre Âme' ); ?>
	<div class="soul-grid">
		<?php foreach ( $roster as $soul ) : ?>
			<?php souls_card( $soul ); ?>
		<?php endforeach; ?>
	</div>
	<p class="center reveal"><a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'soul' ) ); ?>">Tout le registre</a></p>
</section>

<section class="section section--panel" id="codex">
	<?php souls_heading( 'Le Codex', 'Les lois de la ville' ); ?>
	<div class="codex">
		<article class="codex__item reveal">
			<span class="codex__num">I</span>
			<h3>La Ville</h3>
			<p>Quand l'horloge de la gare centrale s'est arrêtée sur minuit, la ville a cessé de vieillir. Les réverbères ne s'éteignent plus, les trains n'arrivent jamais, et les rues se redessinent chaque nuit.</p>
		</article>
		<article class="codex__item reveal">
			<span class="codex__num">II</span>
			<h3>Les Souls</h3>
			<p>Tout ce qui tombe dans la ville laisse derrière lui une lueur bleue : une Soul. Récoltez-les sur vos adversaires, les sbires et les gardiens pour acheter reliques, talismans et améliorations.</p>
		</article>
		<article class="codex__item reveal">
			<span class="codex__num">III</span>
			<h3>Le Patron</h3>
			<p>Au cœur de chaque base veille un Patron, gigantesque et ancien. Abattez les Gardiens, franchissez les avenues, et réclamez son âme avant que l'autre maison ne réclame la vôtre.</p>
		</article>
	</div>
</section>

<section class="section" id="factions">
	<?php souls_heading( 'La Rivalité', 'Deux maisons, une seule nuit' ); ?>
	<div class="factions">
		<article class="faction faction--dawn reveal">
			<div class="faction__emblem" aria-hidden="true">
				<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="56" fill="none" stroke="currentColor"/><path d="M60 20v80M20 60h80M32 32l56 56M88 32 32 88" stroke="currentColor" opacity=".5"/><circle cx="60" cy="60" r="22" fill="currentColor" opacity=".25"/><circle cx="60" cy="60" r="8" fill="currentColor"/></svg>
			</div>
			<p class="kicker kicker--left">Faction</p>
			<h3>Ordre de l'Aube</h3>
			<p>Héritiers d'une confrérie d'horlogers, ils veulent relancer l'horloge et rendre le matin à la ville, quel qu'en soit le prix.</p>
			<ul>
				<?php foreach ( $roster as $s ) : if ( false !== stripos( $s['faction'], 'aube' ) ) : ?>
					<li style="--soul: <?php echo esc_attr( $s['color'] ); ?>"><?php echo esc_html( $s['name'] ); ?></li>
				<?php endif; endforeach; ?>
			</ul>
		</article>
		<div class="factions__vs" aria-hidden="true">VS</div>
		<article class="faction faction--dusk reveal">
			<div class="faction__emblem" aria-hidden="true">
				<svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="56" fill="none" stroke="currentColor"/><path d="M78 30a34 34 0 1 0 0 60 28 28 0 1 1 0-60Z" fill="currentColor" opacity=".35"/><path d="M60 8v14M60 98v14" stroke="currentColor"/></svg>
			</div>
			<p class="kicker kicker--left">Faction</p>
			<h3>Maison du Crépuscule</h3>
			<p>Contrebandiers, aristocrates déchus et rôdeurs des docks : pour eux, minuit éternel est une aubaine. Qui voudrait d'un matin quand la nuit rapporte autant ?</p>
			<ul>
				<?php foreach ( $roster as $s ) : if ( false !== stripos( $s['faction'], 'crépuscule' ) || false !== stripos( $s['faction'], 'crepuscule' ) ) : ?>
					<li style="--soul: <?php echo esc_attr( $s['color'] ); ?>"><?php echo esc_html( $s['name'] ); ?></li>
				<?php endif; endforeach; ?>
			</ul>
		</article>
	</div>
</section>

<?php
$news = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $news->have_posts() ) :
	?>
		<section class="section section--panel">
			<?php souls_heading( 'La Gazette', 'Dernières nouvelles de la nuit' ); ?>
			<div class="news-grid">
				<?php
				while ( $news->have_posts() ) :
					$news->the_post();
					get_template_part( 'parts/post-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
<?php endif; ?>

<section class="section cta" id="rejoindre">
	<div class="cta__frame reveal">
		<p class="kicker"><span></span>Le pacte<span></span></p>
		<h2 class="section-title">Signez à l'encre bleue.</h2>
		<p>Recevez les nouvelles Âmes, les mises à jour du Codex et les invitations aux nuits d'essai avant tout le monde.</p>
		<form class="cta__form" action="#" onsubmit="this.classList.add('is-sent');return false;">
			<label class="screen-reader-text" for="cta-email">Adresse e-mail</label>
			<input id="cta-email" type="email" required placeholder="votre@adresse.fr">
			<button class="btn" type="submit">Sceller le pacte</button>
			<p class="cta__ok">Pacte scellé. Le Patron vous attend.</p>
		</form>
	</div>
</section>

<?php
get_footer();
