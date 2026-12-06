<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="grain" aria-hidden="true"></div>

<header class="site-header">
	<div class="site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'brand__logo' ) ); ?>
			<?php else : ?>
				<svg class="brand__mark" viewBox="0 0 40 40" aria-hidden="true">
					<path d="M20 2 38 20 20 38 2 20Z" fill="none" stroke="currentColor" stroke-width="1.5"/>
					<path d="M20 9 31 20 20 31 9 20Z" fill="currentColor" opacity=".18"/>
					<circle cx="20" cy="20" r="4" fill="currentColor"/>
				</svg>
			<?php endif; ?>
			<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
		</a>

		<button class="nav-toggle" aria-expanded="false" aria-controls="site-nav">
			<span></span><span></span><span></span>
			<span class="screen-reader-text">Menu</span>
		</button>

		<nav id="site-nav" class="nav" aria-label="Menu principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav__list',
					'fallback_cb'    => 'souls_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
			<a class="btn btn--small" href="<?php echo esc_url( home_url( '/#rejoindre' ) ); ?>">Rejoindre</a>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
