// Live preview of a key colour: the same shades ThemeColor.php computes on the server.
function ngThemePreview(hex) {
	var m = /^#?([0-9a-f]{6})$/i.exec(hex || '');
	if (!m) return;
	var n = parseInt(m[1], 16), c = [n >> 16 & 255, n >> 8 & 255, n & 255];
	var mix = function (a, b, t) {
		t = Math.max(0, Math.min(1, t));
		return a.map(function (v, i) { return Math.round(v + (b[i] - v) * t); });
	};
	var luma = 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
	if (luma < 90) c = mix(c, [255, 255, 255], (90 - luma) / 255 * 1.6);
	var vars = {
		'--ng-a': c,
		'--ng-a-l': mix(c, [255, 255, 255], 0.16),
		'--ng-a-s': mix(c, [255, 255, 255], 0.35),
		'--ng-a-d': mix(c, [0, 0, 0], 0.34),
		'--ng-a-dd': mix(c, [0, 0, 0], 0.76)
	};
	for (var k in vars) document.documentElement.style.setProperty(k, vars[k].join(','));
	var t = document.getElementById('themeColorText');
	if (t) t.textContent = '#' + m[1].toLowerCase();
}
