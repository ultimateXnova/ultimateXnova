/* Files of the game stay on the device (sw.js). data-v is the version of the files: a new one renews the store. */
(function () {
	'use strict';
	if (!('serviceWorker' in navigator)) return;
	var v = document.currentScript.getAttribute('data-v') || '0', app = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
	var sent = {};
	window.ngWorker = function () { return navigator.serviceWorker.register('/sw.js?v=' + encodeURIComponent(v)); };
	function keep() {
		if (navigator.connection && navigator.connection.saveData) return;
		navigator.serviceWorker.ready.then(function (reg) {
			var urls = performance.getEntriesByType('resource').map(function (r) { return r.name; }).filter(function (u) { return u.indexOf(location.origin) === 0 && !sent[u] && (sent[u] = 1); });
			if (urls.length && reg.active) reg.active.postMessage({ type: 'keep', urls: urls });
		});
	}
	window.addEventListener('load', function () {
		window.ngWorker().then(function () { setTimeout(keep, 4000); setTimeout(keep, 20000); }).catch(function () {});
		if (app && navigator.storage && navigator.storage.persist) navigator.storage.persist().catch(function () {});
	});
})();
