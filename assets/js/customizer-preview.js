(function (api) {
	'use strict';

	api('cc_primary_color', function (value) {
		value.bind(function (color) {
			document.documentElement.style.setProperty('--cc-primary', color);
		});
	});

	api('cc_accent_color', function (value) {
		value.bind(function (color) {
			document.documentElement.style.setProperty('--cc-accent', color);
		});
	});
})(wp.customize);
