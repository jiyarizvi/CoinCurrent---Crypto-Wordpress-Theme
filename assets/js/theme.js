(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		const menuButton = document.querySelector('[data-cc-menu-toggle]');
		const nav = document.getElementById('cc-primary-nav');

		if (menuButton && nav) {
			menuButton.addEventListener('click', function () {
				const open = menuButton.getAttribute('aria-expanded') === 'true';
				menuButton.setAttribute('aria-expanded', String(!open));
				menuButton.setAttribute('aria-label', open ? 'Open navigation menu' : 'Close navigation menu');
				nav.classList.toggle('is-open', !open);
			});

			document.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && nav.classList.contains('is-open')) {
					nav.classList.remove('is-open');
					menuButton.setAttribute('aria-expanded', 'false');
					menuButton.setAttribute('aria-label', 'Open navigation menu');
					menuButton.focus();
				}
			});
		}

		const toggle = document.querySelector('[data-cc-theme-toggle]');
		const savedTheme = window.localStorage.getItem('cc-theme');
		if (savedTheme !== 'light') document.body.classList.add('cc-dark');

		if (toggle) {
			toggle.setAttribute('aria-pressed', String(document.body.classList.contains('cc-dark')));
			toggle.addEventListener('click', function () {
				const enabled = document.body.classList.toggle('cc-dark');
				toggle.setAttribute('aria-pressed', String(enabled));
				window.localStorage.setItem('cc-theme', enabled ? 'dark' : 'light');
			});
		}

		function formatPrice(value) {
			const number = Number(value);
			const digits = number >= 1000 ? 2 : (number >= 1 ? 2 : 5);
			return '$' + number.toLocaleString(undefined, {
				minimumFractionDigits: 2,
				maximumFractionDigits: digits
			});
		}

		if (window.coinCurrent && window.coinCurrent.marketsUrl) {
			fetch(window.coinCurrent.marketsUrl, { credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Market data unavailable');
					return response.json();
				})
				.then(function (markets) {
					Object.keys(markets).forEach(function (symbol) {
						document.querySelectorAll('[data-market-price="' + symbol + '"]').forEach(function (node) {
							node.textContent = formatPrice(markets[symbol].price);
						});
						document.querySelectorAll('[data-market-change="' + symbol + '"]').forEach(function (node) {
							const change = Number(markets[symbol].change);
							node.textContent = (change >= 0 ? '+' : '') + change.toFixed(2) + '%';
							node.classList.toggle('cc-positive', change >= 0);
							node.classList.toggle('cc-negative', change < 0);
						});
					});
				})
				.catch(function () { /* Keep the neutral placeholder when the provider is unavailable. */ });
		}

		if (window.coinCurrent && window.coinCurrent.fngUrl) {
			fetch(window.coinCurrent.fngUrl, { credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Sentiment unavailable');
					return response.json();
				})
				.then(function (data) {
					document.querySelectorAll('[data-fng-value]').forEach(function (node) {
						node.textContent = data.value;
					});
					document.querySelectorAll('[data-fng-label]').forEach(function (node) {
						node.textContent = data.label;
					});
					document.querySelectorAll('[data-fng-meter]').forEach(function (node) {
						const value = Math.max(0, Math.min(100, Number(data.value)));
						node.style.width = value + '%';
						const meter = node.closest('[role="meter"]');
						if (meter) meter.setAttribute('aria-valuenow', String(value));
					});
				})
				.catch(function () {
					document.querySelectorAll('[data-fng-label]').forEach(function (node) {
						node.textContent = 'Sentiment data unavailable';
					});
				});
		}
	});
})();
