/* ultimateXnova: in-game pages without a full reload.
 * Links and forms inside game.php are fetched in the background; the top bar, the resource bar and the
 * content are swapped with a short animation, while the 3D space, the menu and the chat stay as they are.
 * Anything unexpected (other layout, login page, script error) falls back to a normal page load. */
(function () {
	'use strict';
	if (!window.fetch || !window.DOMParser || !window.history || !history.pushState || !window.Promise) return;
	if (window.__ngAjaxNav) return;
	window.__ngAjaxNav = true;

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var GLOBAL_JS = /\/scripts\/(base|l18n)\/|\/scripts\/game\/(base|ajaxnav|attackAlert|notify|overview|topnav|gate)\.js/;
	// the page's own scripts (buildlist.js, flotten.js, ...): they belong to the page like its inline scripts
	// and so do external scripts placed inside the swapped parts (top bar modules and the like)
	var REGIONS = '.top-bar, .menu-container, content.content-wrapper', regionJs = {};
	function noteRegionJs(root) { (root || document).querySelectorAll('script[src]').forEach(function (s) { if (!root && !s.closest(REGIONS)) return; regionJs[s.src.split(/[?#]/)[0]] = 1; }); }
	var noted = false;
	function isPageJs(u) {
		if (!noted) { noteRegionJs(null); if (document.readyState !== 'loading') noted = true; }
		return regionJs[u] === 1 || /\/scripts\/game\/[\w.-]+\.js$/.test(u) && !GLOBAL_JS.test(u);
	}

	// ---------- what a page leaves behind: timers and document/window listeners set up by its scripts ----------
	var timers = new Map(), listeners = [], jqHandlers = [];

	function fromPage() {
		var cs = document.currentScript;
		if (cs && cs.hasAttribute && cs.hasAttribute('data-ng-keep')) return false;
		var old = Error.stackTraceLimit; Error.stackTraceLimit = 40;
		var st = (new Error()).stack || ''; Error.stackTraceLimit = old;
		var re = /((?:https?|file):\/\/[^\s)'"@]+?):\d+:\d+/g, m;
		while ((m = re.exec(st))) { var u = m[1].split(/[?#]/)[0]; if (/\/game\.php$/.test(u) || isPageJs(u)) return true; }
		return false;
	}
	['setInterval', 'setTimeout'].forEach(function (name) {
		var orig = window[name];
		window[name] = function (fn) {
			var id = orig.apply(window, arguments);
			if (fromPage()) {
				timers.set(id, name);
				if (name === 'setTimeout') orig.call(window, function () { timers.delete(id); }, (+arguments[1] || 0) + 5);
			}
			return id;
		};
	});
	var clearI = window.clearInterval, clearT = window.clearTimeout;
	window.clearInterval = function (id) { timers.delete(id); return clearI.call(window, id); };
	window.clearTimeout = function (id) { timers.delete(id); return clearT.call(window, id); };

	var running = false; // while the scripts of a swapped page run: DOMContentLoaded and load fire at once
	function wrapListen(target) {
		var orig = target.addEventListener;
		target.addEventListener = function (type, fn, opts) {
			if (running && (type === 'DOMContentLoaded' || type === 'load') && typeof fn === 'function') {
				var self = this; setTimeout(function () { try { fn.call(self, new Event(type)); } catch (e) { setTimeout(function () { throw e; }); } }, 0);
				return;
			}
			if (fromPage()) listeners.push([this, type, fn, opts]);
			return orig.apply(this, arguments);
		};
	}
	wrapListen(document); wrapListen(window);

	if (window.jQuery && jQuery.fn && jQuery.fn.on) {
		var jqOn = jQuery.fn.on;
		jQuery.fn.on = function (types) {
			var ret = jqOn.apply(this, arguments);
			var hit = false;
			for (var i = 0; i < this.length; i++) { var el = this[i]; if (el === document || el === window || el === document.body || el === document.documentElement) hit = true; }
			if (hit && fromPage()) {
				var a = arguments, fn = null;
				for (var j = a.length - 1; j >= 0; j--) if (typeof a[j] === 'function') { fn = a[j]; break; }
				jqHandlers.push([this.toArray(), types, typeof a[1] === 'string' ? a[1] : null, fn]);
			}
			return ret;
		};
	}

	function cleanup() {
		timers.forEach(function (kind, id) { (kind === 'setInterval' ? clearI : clearT).call(window, id); });
		timers.clear();
		listeners.forEach(function (l) { try { l[0].removeEventListener(l[1], l[2], l[3]); } catch (e) {} });
		listeners = [];
		jqHandlers.forEach(function (h) {
			try {
				var $t = jQuery(h[0]);
				if (typeof h[1] === 'object') $t.off(h[1], h[2] || undefined);
				else if (h[2]) $t.off(h[1], h[2], h[3] || undefined);
				else $t.off(h[1], h[3] || undefined);
			} catch (e) {}
		});
		jqHandlers = [];
		// floating leftovers of the old page
		document.querySelectorAll('body > .tooltip, body > .popover, .tooltip.show, .popover.show').forEach(function (n) { n.remove(); });
		if (window.jQuery) {
			jQuery('.ui-dialog-content').each(function () { try { jQuery(this).dialog('destroy'); } catch (e) {} jQuery(this).remove(); });
		}
		document.querySelectorAll('.modal.show, .modal-backdrop').forEach(function (n) { n.remove(); });
		document.body.classList.remove('modal-open'); document.body.style.removeProperty('overflow'); document.body.style.removeProperty('padding-right');
		if (typeof window.ngMore === 'function') window.ngMore(false);
	}

	// ---------- which clicks and forms are handled here ----------
	// inside, every page has its long address (game.php?page=…); only the address bar shows the short one, see keep.js
	function here() { return ngPlain(location.href); }
	function gameUrl(href) {
		try {
			var u = new URL(ngPlain(href));
			if (u.origin !== location.origin || !/\/game\.php$/.test(u.pathname)) return null;
			var q = u.searchParams;
			if (q.get('ajax') || q.has('cp') || q.has('bot_control_end')) return null;
			// another universe is another game: menu, chat and 3D space all change, so the page loads anew
			if (q.get('page') === 'multiverse' && q.get('mode')) return null;
			if (/^(logout)$/i.test(q.get('page') || '')) return null;
			return u;
		} catch (e) { return null; }
	}

	window.addEventListener('click', function (ev) {
		if (ev.defaultPrevented || ev.button !== 0 || ev.metaKey || ev.ctrlKey || ev.shiftKey || ev.altKey) return;
		var a = ev.target.closest && ev.target.closest('a[href]');
		if (!a || a.target && a.target !== '_self' || a.hasAttribute('download') || a.hasAttribute('data-noajax')) return;
		var raw = a.getAttribute('href') || '';
		if (!raw || raw.charAt(0) === '#' || /^javascript:/i.test(raw)) return;
		var u = gameUrl(a.href); if (!u) return;
		if (a.closest('.ui-dialog, .modal, [data-noajax]')) return;
		ev.preventDefault();
		go(u.href, { push: true });
	});

	window.addEventListener('submit', function (ev) {
		if (ev.defaultPrevented) return;
		var form = ev.target;
		if (!form || form.nodeName !== 'FORM' || form.hasAttribute('data-noajax') || form.target && form.target !== '_self') return;
		var sub = ev.submitter || null;
		var action = sub && sub.hasAttribute('formaction') ? sub.formAction : (form.getAttribute('action') ? form.action : here());
		var u = gameUrl(action); if (!u) return;
		if (form.closest('.ui-dialog, .modal')) return;
		var method = ((sub && sub.getAttribute('formmethod')) || form.getAttribute('method') || 'get').toLowerCase();
		var data; try { data = new FormData(form, sub || undefined); } catch (e) { data = new FormData(form); if (sub && sub.name) data.append(sub.name, sub.value); }
		ev.preventDefault();
		if (method === 'post') go(u.href, { push: true, method: 'POST', body: data });
		else {
			data.forEach(function (v, k) { if (typeof v === 'string') u.searchParams.set(k, v); });
			go(u.href, { push: true });
		}
	});

	window.addEventListener('popstate', function (ev) {
		if (!ev.state || !ev.state.ngAjax) { if (ev.state === null && location.hash) return; }
		go(here(), { push: false, scroll: ev.state && ev.state.y });
	});
	try { history.replaceState({ ngAjax: 1, y: window.scrollY }, '', location.href); } catch (e) {}
	if ('scrollRestoration' in history) history.scrollRestoration = 'manual';

	// ---------- loading bar ----------
	var bar;
	function progress(p) {
		if (!bar) { bar = document.createElement('div'); bar.className = 'ng-ajax-bar'; document.body.appendChild(bar); }
		if (p === null) { bar.style.width = '100%'; setTimeout(function () { bar.classList.remove('is-on'); setTimeout(function () { if (!bar.classList.contains('is-on')) bar.style.width = '0'; }, 320); }, 140); return; }
		bar.classList.add('is-on'); bar.style.width = p + '%';
	}

	// ---------- 3D views outlive the page: the same view goes on in the next page, others wait out of sight ----------
	var park = null;
	function sceneStrip(n) { Array.prototype.slice.call(n.children).forEach(function (c) { if (c.nodeName !== 'CANVAS' && !c.classList.contains('ng-hangar-label') && !c.classList.contains('ng-base-tip')) c.remove(); }); }
	var scenes = window.ngScenes = {
		strip: sceneStrip,
		take: function (kind) { var hit = null; document.querySelectorAll('[data-scene]').forEach(function (n) { if (n.__scene && n.dataset.scene === kind) hit = n; }); return hit; },
		park: function (n) {
			if (navigator.deviceMemory < 4) { n.remove(); return; }
			if (!park) { park = document.createElement('div'); park.hidden = true; park.style.display = 'none'; document.body.appendChild(park); }
			n.removeAttribute('id'); sceneStrip(n); park.appendChild(n);
			while (park.children.length > 2) (Array.prototype.filter.call(park.children, function (c) { return c.dataset.scene !== 'base' && c !== n; })[0] || park.firstChild).remove(); // the view ends itself
		},
		put: function (n, host) {
			sceneStrip(n); n.id = host.id; n.className = host.className + ' is-ready';
			if (host.hasAttribute('aria-label')) n.setAttribute('aria-label', host.getAttribute('aria-label'));
			Array.prototype.slice.call(host.children).forEach(function (c) { if (!c.classList.contains('ng-base-tip')) n.appendChild(c); });
			host.parentNode.replaceChild(n, host); n.__scene.wake();
		}
	};
	function pageOf(url) { return (new URL(ngPlain(url)).searchParams.get('page') || 'overview').toLowerCase(); }
	/** loads a page of the game like a click on its link; for scripts, in place of location.reload() */
	window.ngReload = function (href) { var u = gameUrl(href || here()); if (u) go(u.href, { push: !!href }); else if (href) location.href = href; else location.reload(); };

	// ---------- the swap ----------
	var ctrl = null, seq = 0;

	function hardLoad(url, opts, html) {
		if (opts.method === 'POST' && html) { document.open(); document.write(html); document.close(); return; }
		location.href = url;
	}

	function go(url, opts) {
		opts = opts || {};
		if (ctrl) try { ctrl.abort(); } catch (e) {}
		ctrl = window.AbortController ? new AbortController() : null;
		var my = ++seq;
		var wrap = document.querySelector('content.content-wrapper');
		try { history.replaceState({ ngAjax: 1, y: window.scrollY }, '', location.href); } catch (e) {}
		progress(25);
		// the same page with its 3D view again (an order was given): nothing fades and nothing moves
		var family = function (u) { var p = pageOf(u); return p === 'buildings' || p === 'shipyard' && /[?&]mode=defense/.test(u) ? 'base' : p + (/[?&]mode=(\w+)/.exec(u) || ['', ''])[1]; };
		opts.soft = !!wrap && family(url) === 'base' && family(here()) === 'base' && pageOf(url) !== pageOf(here()); // buildings and defence share one view
		opts.same = !!(wrap && (opts.soft || pageOf(url) === pageOf(here())) && Array.prototype.some.call(wrap.querySelectorAll('[data-scene]'), function (n) { return n.__scene; }));
		if (opts.same) opts.scroll = window.scrollY;
		if (wrap && !reduce) { wrap.classList.remove('ng-ajax-in'); if (!opts.same) wrap.classList.add('ng-ajax-out'); }
		var t = setTimeout(function () { progress(60); }, 250);
		fetch(url, { method: opts.method || 'GET', body: opts.body, credentials: 'same-origin', signal: ctrl ? ctrl.signal : undefined, headers: { 'X-Requested-With': 'ngAjaxNav' } })
			.then(function (res) {
				return res.text().then(function (html) { return { res: res, html: html }; });
			})
			.then(function (r) {
				clearTimeout(t);
				if (my !== seq) return;
				progress(85);
				var finalUrl = r.res.url || url, mark = url.indexOf('#');
				if (mark > 0 && finalUrl.indexOf('#') < 0) finalUrl += url.slice(mark); // the answer's address knows no #part
				var ct = r.res.headers.get('content-type') || '';
				if (!/text\/html/.test(ct)) return hardLoad(finalUrl, opts, null);
				var doc = new DOMParser().parseFromString(r.html, 'text/html');
				var next = doc.querySelector('content.content-wrapper');
				// the universe was changed meanwhile (another tab, a notification)
				if ((doc.body.dataset.player || '') !== (document.body.dataset.player || '')) return hardLoad(finalUrl, {}, null);
				// the game was updated while this page (the installed app) stayed open: load it anew with the new files
				if (opts.method !== 'POST' && (doc.body.dataset.rev || '') !== (document.body.dataset.rev || '')) return hardLoad(finalUrl, {}, null);
				if (!next || !doc.body.classList.contains('full') || !gameUrl(finalUrl)) return hardLoad(finalUrl, opts, r.html);
				return swap(doc, finalUrl, opts);
			})
			.catch(function (e) {
				clearTimeout(t);
				if (e && e.name === 'AbortError') return;
				if (window.console) console.warn('ajaxnav: full load', e);
				hardLoad(url, opts, null);
			});
	}

	function loadScript(src) {
		return new Promise(function (ok) {
			var s = document.createElement('script'); s.src = src; s.async = false; s.setAttribute('data-ng-page', '');
			s.onload = s.onerror = function () { ok(); };
			document.head.appendChild(s);
		});
	}

	function headVars(doc) {
		var txt = '';
		doc.querySelectorAll('head script:not([src])').forEach(function (s) { if (/var queryString/.test(s.textContent)) txt = s.textContent; });
		if (!txt) return;
		function str(name) { var m = txt.match(new RegExp('var ' + name + '\\s*=\\s*"((?:[^"\\\\]|\\\\.)*)"')); if (!m) return null; try { return new Function('return "' + m[1] + '"')(); } catch (e) { return null; } }
		var q = str('queryString'); if (q !== null) window.queryString = q;
		var p = str('currentPage'); if (p !== null) window.currentPage = p;
		var d = txt.match(/var serverTime\s*=\s*new Date\(([-\d,\s]+)\)/);
		if (d) {
			var n = d[1].split(',').map(function (x) { return parseInt(x, 10); });
			var st = new Date(n[0], n[1], n[2], n[3], n[4], n[5]);
			window.serverTime = st; window.startTime = st.getTime(); window.localTime = st; window.localTS = window.startTime;
			window.relativeTime = Math.floor(Date.now() / 1000);
		}
		var al = txt.match(/var attackListenTime\s*=\s*(\d+)/); if (al) window.attackListenTime = +al[1];
	}

	function runScripts(list) {
		// one after the other, in page order; an external script waits until it is loaded
		var errors = 0;
		function onErr() { errors++; }
		window.addEventListener('error', onErr);
		running = true;
		var p = Promise.resolve();
		list.forEach(function (old) {
			p = p.then(function () {
				var type = (old.getAttribute('type') || '').toLowerCase();
				if (type && !/javascript|module/.test(type)) return;
				var src = old.getAttribute('src');
				if (src && type !== 'module') {
					var abs = new URL(src, document.baseURI);
					var known = Array.prototype.some.call(document.querySelectorAll('script[src]'), function (s) { return s !== old && s.src.split('?')[0] === abs.href.split('?')[0]; });
					if (known) { if (old.parentNode) old.remove(); return; }
				}
				return new Promise(function (ok) {
					var s = document.createElement('script');
					for (var i = 0; i < old.attributes.length; i++) s.setAttribute(old.attributes[i].name, old.attributes[i].value);
					if (src) { s.async = false; s.onload = s.onerror = function () { ok(); }; }
					else s.textContent = old.textContent;
					var parent = old.parentNode;
					if (parent) parent.replaceChild(s, old); else document.body.appendChild(s);
					if (!src) ok(); else setTimeout(ok, 4000);
				});
			});
		});
		return p.then(function () {
			running = false;
			window.removeEventListener('error', onErr);
			return errors;
		});
	}

	function swap(doc, url, opts) {
		// scripts of this page that are not loaded yet (from the page's own script list in the head)
		var need = [];
		doc.querySelectorAll('head script[src]').forEach(function (s) {
			var abs = new URL(s.getAttribute('src'), url).href;
			if (isPageJs(abs.split('?')[0])) need.push(abs);
		});

		return Promise.resolve().then(function () {
			cleanup();
			// scripts of the old page leave with it, those of the new page run again after the swap
			document.querySelectorAll('head script[data-ng-page]').forEach(function (s) { s.remove(); });
			if (opts.push) {
				var nice = ngNice(url); if (nice !== location.href || opts.method === 'POST') { try { history[nice === location.href ? 'replaceState' : 'pushState']({ ngAjax: 1, y: 0 }, '', nice); } catch (e) {} }
			}
			headVars(doc);
			document.title = doc.title; window.Gamename = doc.title;
			if (doc.body.id) document.body.id = doc.body.id;

			var scripts = [];
			function replace(sel) {
				var cur = document.querySelector(sel), nu = doc.querySelector(sel);
				if (!cur || !nu) return null;
				var imp = document.importNode(nu, true);
				cur.parentNode.replaceChild(imp, cur);
				imp.querySelectorAll('script').forEach(function (s) { scripts.push(s); if (s.getAttribute('src')) regionJs[new URL(s.getAttribute('src'), document.baseURI).href.split(/[?#]/)[0]] = 1; });
				return imp;
			}
			replace('.top-bar');
			replace('.menu-container');
			document.querySelectorAll('content.content-wrapper [data-scene]').forEach(function (n) { if (n.__scene) scenes.park(n); });
			var wrap = replace('content.content-wrapper');
			if (wrap) wrap.querySelectorAll('[data-scene]').forEach(function (n) { var live = scenes.take(n.dataset.scene); if (live) scenes.put(live, n); });

			// scripts outside those parts that belong to the page (resource ticker, page start script)
			doc.querySelectorAll('body script[data-ng-run]').forEach(function (s) { scripts.push(document.importNode(s, true)); });

			// menu: entries that were unlocked or got a badge, the current entry, then the phone bar
			var nuLi = doc.querySelectorAll('#main-navigation .main-menu > li'), li = document.querySelectorAll('#main-navigation .main-menu > li');
			if (nuLi.length === li.length) nuLi.forEach(function (n, i) {
				var a = li[i].querySelector('a'), b = n.querySelector('a');
				if (!a || !b || a.innerHTML === b.innerHTML && a.getAttribute('href') === b.getAttribute('href')) return;
				var tip = window.bootstrap && bootstrap.Tooltip && bootstrap.Tooltip.getInstance(a); if (tip) tip.dispose();
				// the element itself stays: the phone bar keeps it
				Array.prototype.slice.call(a.attributes).forEach(function (t) { a.removeAttribute(t.name); });
				Array.prototype.slice.call(b.attributes).forEach(function (t) { a.setAttribute(t.name, t.value); });
				a.innerHTML = b.innerHTML;
				if (a.dataset.bsToggle === 'tooltip' && window.jQuery && jQuery.fn.tooltip) jQuery(a).tooltip({ container: 'body', html: true, whiteList: window.myDefaultWhiteList });
			});
			var on = {};
			doc.querySelectorAll('#main-navigation a.menuActive').forEach(function (a) { on[a.getAttribute('href')] = 1; });
			document.querySelectorAll('#main-navigation a[href]').forEach(function (a) { a.classList.toggle('menuActive', !!on[a.getAttribute('href')]); });
			var mnNew = doc.querySelector('.ng-mnav'), mn = document.querySelector('.ng-mnav');
			if (mnNew && mn) { mn.dataset.fleets = mnNew.dataset.fleets || '0'; mn.dataset.msgs = mnNew.dataset.msgs || '0'; }
			if (typeof window.ngMnavRender === 'function') try { window.ngMnavRender(); } catch (e) {}

			if (wrap && !reduce && opts.same && opts.soft) wrap.classList.add('ng-ajax-soft');
			if (wrap && !reduce && !opts.same) {
				wrap.classList.add('ng-ajax-in');
				setTimeout(function () { wrap.classList.remove('ng-ajax-in'); }, 700);
			}
			var hash = new URL(url).hash;
			var target = hash && document.getElementById(hash.slice(1));
			if (target) target.scrollIntoView();
			else window.scrollTo(0, typeof opts.scroll === 'number' ? opts.scroll : 0);

			running = true;
			var chain = Promise.resolve();
			need.forEach(function (src) { chain = chain.then(function () { return loadScript(src); }); });
			return chain.then(function () { return runScripts(scripts); }).then(function (errors) {
				// tooltips of the new parts
				if (window.jQuery && jQuery.fn.tooltip) {
					try {
						var wl = window.myDefaultWhiteList;
						jQuery('.top-bar, .menu-container, content.content-wrapper').find('[data-bs-toggle="tooltip"]').tooltip({ container: 'body', html: true, whiteList: wl });
						jQuery('.top-bar, .menu-container, content.content-wrapper').find('[data-bs-toggle="popover"]').popover({ container: 'body', html: true, whiteList: wl });
					} catch (e) {}
				}
				progress(null);
				if (errors) { if (window.console) console.warn('ajaxnav: script error on swap, full load'); location.reload(); return; }
				document.dispatchEvent(new CustomEvent('ng:page', { detail: { url: url } }));
			});
		});
	}
})();
