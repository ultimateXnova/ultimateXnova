/**
 * Page switching on the public pages without a reload: only #content is swapped,
 * the 3D scene in the background keeps running.
 *
 * Other scripts can follow a switch: before the swap 'ng-nav' fires on document with
 * { from, to, url } in detail; detail.wait(promise) delays the swap (e.g. for a camera move).
 * After the swap 'ng-nav-done' fires with the same detail.
 */
(function () {
	'use strict';
	if (!window.fetch || !window.history || !history.pushState || !window.DOMParser) return;

	var PAGES = ['', 'index', 'register', 'news', 'rules', 'disclaimer', 'privacy', 'banList', 'battleHall', 'screens', 'lostPassword'];
	var busy = null;
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	// the registration sits on the side wall: the camera turns right to it and back
	function side(page) { return page === 'register' ? 1 : 0; }
	var inTimer = 0;
	var loadedExternal = {};

	function pageOf(url) {
		return url.searchParams.get('page') || 'index';
	}

	// only links to our own public pages, never language switches, downloads or new tabs
	function target(a, e) {
		if (!a || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return null;
		if (a.target && a.target !== '_self') return null;
		if (a.hasAttribute('download') || a.hasAttribute('data-cat') || a.closest('[data-nav-skip]')) return null;
		var url;
		try { url = new URL(a.getAttribute('href'), location.href); } catch (err) { return null; }
		if (url.origin !== location.origin) return null;
		if (!/(^|\/)(index\.php)?$/.test(url.pathname)) return null;
		if (url.searchParams.has('lang') || url.searchParams.has('mode') || url.searchParams.has('ajax')) return null;
		if (PAGES.indexOf(url.searchParams.get('page') || '') === -1) return null;
		// a jump inside the same page stays with the browser
		if (url.hash && url.pathname === location.pathname && url.search === location.search) return null;
		return url;
	}

	// scripts put in with innerHTML do not run: rebuild them
	function runScript(old, parent, before) {
		var s = document.createElement('script');
		for (var i = 0; i < old.attributes.length; i++) s.setAttribute(old.attributes[i].name, old.attributes[i].value);
		if (!old.src) s.textContent = old.textContent;
		else s.async = false;
		(parent || old.parentNode).insertBefore(s, before || null);
		if (!parent) old.remove();
	}

	// head assets of the page (everything after <meta name="ng-page-assets">)
	function pageAssets(doc) {
		var out = [], mark = doc.head.querySelector('meta[name="ng-page-assets"]');
		for (var n = mark ? mark.nextElementSibling : null; n; n = n.nextElementSibling) out.push(n);
		return out;
	}

	function swapAssets(doc) {
		pageAssets(document).forEach(function (n) {
			if (n.tagName === 'SCRIPT' && /^https?:/.test(n.getAttribute('src') || '')) loadedExternal[n.src] = true;
			n.remove();
		});
		pageAssets(doc).forEach(function (n) {
			if (n.tagName === 'SCRIPT') {
				// external libraries (e.g. reCAPTCHA) load only once
				if (n.src && /^https?:/.test(n.getAttribute('src') || '') && (loadedExternal[n.src] || document.querySelector('script[src="' + n.getAttribute('src') + '"]'))) return;
				if (n.src && /^https?:/.test(n.getAttribute('src') || '')) loadedExternal[n.src] = true;
				runScript(n, document.head);
			} else {
				document.head.appendChild(document.importNode(n, true));
			}
		});
	}

	function markNav(page) {
		document.querySelectorAll('header a[href]').forEach(function (a) {
			var url;
			try { url = new URL(a.getAttribute('href'), location.href); } catch (err) { return; }
			if (url.origin !== location.origin) return;
			if (url.searchParams.has('lang')) {
				url.searchParams.set('page', page === 'index' ? 'index' : page);
				a.setAttribute('href', '?' + url.searchParams.toString());
				return;
			}
			if (a.classList.contains('logo-link')) return;
			var on = pageOf(url) === page;
			if (a.classList.contains('uk-preserve-width')) a.classList.toggle('uk-active', on);
			else a.classList.toggle('active', on);
			if (on) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
		});
		// close the phone menu
		var menu = document.querySelector('.offcanvas.show');
		if (menu && window.bootstrap && bootstrap.Offcanvas) {
			var inst = bootstrap.Offcanvas.getInstance(menu);
			if (inst) inst.hide();
		}
	}

	// bindings that scripts/login/main.js makes once on load
	function rebind() {
		if (!window.jQuery) return;
		var $ = window.jQuery;
		if ($.fn.fancybox) $('#content .fancybox').fancybox({ type: 'iframe', padding: 1 });
		if (window.LoginConfig && LoginConfig.isMultiUniverse && typeof window.updateUrls === 'function') {
			$('#content .changeAction').each(function () { updateUrls($(this)); }).on('change', function () { updateUrls($(this)); });
		}
	}

	function go(url, push) {
		var from = pageOf(new URL(location.href)), to = pageOf(url);
		if (busy) busy.abort();
		var ctl = window.AbortController ? new AbortController() : null;
		busy = ctl || { abort: function () {} };
		var root = document.documentElement;
		root.classList.add('ng-nav-busy');

		var waits = [];
		var detail = { from: from, to: to, url: url.href, wait: function (p) { waits.push(p); } };
		document.dispatchEvent(new CustomEvent('ng-nav', { detail: detail }));

		// turning: the windows slide out against the turn, the new ones come in with it
		var turnDir = side(from) !== side(to) ? (side(to) ? 'right' : 'left') : '';
		if (turnDir) {
			var scene = window.uxnLogin3d;
			if (scene && scene.turnTo) scene.turnTo(side(to), 1700);
			if (!reduced) {
				clearTimeout(inTimer);
				root.classList.remove('ng-turn-in-left', 'ng-turn-in-right');
				root.classList.add('ng-turn-out-' + turnDir);
				waits.push(new Promise(function (r) { setTimeout(r, 430); }));
			}
		}

		var load = fetch(url.href, { credentials: 'same-origin', signal: ctl ? ctl.signal : undefined })
			.then(function (res) {
				var final = new URL(res.url || url.href);
				// sent somewhere else (e.g. into the game): load it the normal way
				if (!res.ok || final.origin !== location.origin || !/(^|\/)(index\.php)?$/.test(final.pathname)) throw new Error('leave');
				return res.text();
			});

		Promise.all([load].concat(waits)).then(function (r) {
			var doc = new DOMParser().parseFromString(r[0], 'text/html');
			var next = doc.getElementById('content'), cur = document.getElementById('content');
			if (!next || !cur) throw new Error('leave');

			if (push) history.pushState({ ngnav: 1 }, '', url.href);
			document.title = doc.title;
			document.body.id = doc.body.id;
			document.body.className = doc.body.className;
			swapAssets(doc);
			cur.className = next.className;
			cur.innerHTML = next.innerHTML;
			cur.querySelectorAll('script').forEach(function (s) { runScript(s); });
			markNav(to);
			rebind();
			if (push) window.scrollTo(0, 0);
			root.classList.remove('ng-nav-busy', 'ng-turn-out-left', 'ng-turn-out-right');
			if (turnDir && !reduced) {
				root.classList.add('ng-turn-in-' + turnDir);
				inTimer = setTimeout(function () { root.classList.remove('ng-turn-in-' + turnDir); }, 1200);
			}
			busy = null;
			var h = cur.querySelector('h1');
			if (h) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
			document.dispatchEvent(new CustomEvent('ng-nav-done', { detail: detail }));
		}).catch(function (err) {
			if (err && err.name === 'AbortError') return;
			root.classList.remove('ng-turn-out-left', 'ng-turn-out-right');
			if (err && err.message !== 'leave' && window.console) console.error('ngnav', err);
			location.href = url.href;
		});
	}

	document.addEventListener('click', function (e) {
		var url = target(e.target.closest && e.target.closest('a[href]'), e);
		if (!url) return;
		e.preventDefault();
		if (url.href === location.href) return;
		go(url, true);
	});

	history.replaceState({ ngnav: 1 }, '', location.href);
	window.addEventListener('popstate', function (e) {
		if (!e.state || !e.state.ngnav) return;
		go(new URL(location.href), false);
	});

	window.ngNav = { go: function (href) { go(new URL(href, location.href), true); } };
})();
