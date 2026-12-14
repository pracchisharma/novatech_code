<?php
/**
 * Plugin Name: Site Enhancements (Smooth Scroll, Fixed Header Offset & Dynamic Copyright Year)
 * Description: Adds dynamic fixed-header offset, smooth anchor scrolling, and automatic copyright year update.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_footer',
	function () {
		?>
		<script id="novatech-smooth-scroll-and-year">
		(function () {
			function syncHeaderHeight() {
				var hdr = document.querySelector('header#masthead, header[role="banner"], .elementor-location-header');
				if (hdr) {
					var h = Math.ceil(hdr.getBoundingClientRect().height);
					if (h > 0) {
						document.documentElement.style.setProperty('--site-header-h', h + 'px');
					}
				}
			}

			syncHeaderHeight();
			window.addEventListener('load', syncHeaderHeight);
			window.addEventListener('resize', syncHeaderHeight);

			var yearEl = document.querySelectorAll('.nt-copyright-year');
			var currentYear = String(new Date().getFullYear());
			for (var i = 0; i < yearEl.length; i++) {
				yearEl[i].textContent = currentYear;
			}

			document.addEventListener('click', function (e) {
				var link = e.target && e.target.closest ? e.target.closest('a[href^="#"]') : null;
				if (!link) return;
				var href = link.getAttribute('href');
				if (!href) return;

				if (href === '#') {
					e.preventDefault();
					window.scrollTo({ top: 0, behavior: 'smooth' });
				} else {
					var targetId = href.slice(1);
					var target = document.getElementById(targetId);
					if (target) {
						e.preventDefault();
						target.scrollIntoView({ behavior: 'smooth', block: 'start' });
					}
				}

				if (link.classList.contains('hfe-menu-item')) {
					var items = document.querySelectorAll('.hfe-nav-menu .hfe-menu-item');
					for (var j = 0; j < items.length; j++) {
						items[j].classList.remove('nt-nav-active');
					}
					link.classList.add('nt-nav-active');
				}
			});
		})();
		</script>
		<?php
	},
	99
);
