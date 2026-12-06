</main>

<footer class="site-footer">
	<div class="deco-rule deco-rule--wide" aria-hidden="true"><i></i><b></b><i></i></div>
	<div class="site-footer__inner">
		<div class="site-footer__brand">
			<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
			<p class="site-footer__desc"><?php echo esc_html( get_bloginfo( 'description' ) ?: 'Une ville. Minuit éternel. Des âmes à réclamer.' ); ?></p>
		</div>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-nav',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		?>
		<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> &middot; Œuvre de fiction. Toute ressemblance avec des âmes existantes serait fortuite.</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
