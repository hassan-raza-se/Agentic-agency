/**
 * HBH Pricing Widgets — Frontend JavaScript
 * Author: Hafiz Burhan Ul Haq | hafizburhanulhaq.com
 */
(function ($) {
	'use strict';

	function initHBHPricingToggles() {
		// Handle billing toggle clicks — supports any number of periods
		$(document).on('click', '.hbh-toggle-btn', function () {
			var $btn        = $(this);
			var periodIndex = $btn.data('period-index'); // 0-based index
			var target      = $btn.data('target');
			var $wrap       = $('#hbh-pricing-' + target);

			if (!$wrap.length) {
				// Fallback: find closest wrapper
				$wrap = $btn.closest('.hbh-pricing-wrap');
			}

			// Update active button state
			$btn.siblings('.hbh-toggle-btn').removeClass('active');
			$btn.addClass('active');

			// Hide all period grids, then show the selected one
			$wrap.find('.hbh-period-group').css('display', 'none');
			$wrap.find('.hbh-period-' + periodIndex).css('display', 'grid');
		});
	}

	// Standard DOM ready
	$(document).ready(function () {
		initHBHPricingToggles();
	});

	// Elementor Editor: re-init on widget render
	if (typeof elementorFrontend !== 'undefined') {
		$(window).on('elementor/frontend/init', function () {
			elementorFrontend.hooks.addAction(
				'frontend/element_ready/hbh_pricing_table.default',
				function ($scope) {
					// Toggles are handled via event delegation — no extra init needed
				}
			);
		});
	}

}(jQuery));
