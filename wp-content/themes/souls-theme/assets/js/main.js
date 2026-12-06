(function () {
	'use strict';
	document.documentElement.classList.add('js');

	// Menu mobile
	var toggle = document.querySelector('.nav-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Apparition au défilement
	var items = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-in');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
		items.forEach(function (el, i) {
			el.style.transitionDelay = (i % 3) * 80 + 'ms';
			io.observe(el);
		});
	} else {
		items.forEach(function (el) { el.classList.add('is-in'); });
	}

	// Filtres du registre
	var filters = document.querySelectorAll('.filter');
	filters.forEach(function (btn) {
		btn.addEventListener('click', function () {
			var f = btn.getAttribute('data-filter');
			filters.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
			document.querySelectorAll('.soul-card').forEach(function (card) {
				var show = f === 'all' || card.getAttribute('data-role') === f;
				card.classList.toggle('is-hidden', !show);
				if (show) { card.classList.add('is-in'); }
			});
		});
	});

	// Légère inclinaison des cartes au survol
	if (window.matchMedia('(hover: hover) and (prefers-reduced-motion: no-preference)').matches) {
		document.querySelectorAll('.soul-card').forEach(function (card) {
			card.addEventListener('mousemove', function (e) {
				var r = card.getBoundingClientRect();
				var x = (e.clientX - r.left) / r.width - 0.5;
				var y = (e.clientY - r.top) / r.height - 0.5;
				card.style.transform = 'translateY(-6px) perspective(800px) rotateX(' + (-y * 5) + 'deg) rotateY(' + (x * 6) + 'deg)';
			});
			card.addEventListener('mouseleave', function () {
				card.style.transform = '';
			});
		});
	}
})();
