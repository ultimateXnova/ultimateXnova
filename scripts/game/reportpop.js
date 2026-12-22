// battle reports and 3D replays open inside the game: a popup with the report page in a frame and a close button
(function () {
	if (window.self !== window.top || window.uxnReportPop) return;
	var css = '.ng-rp{position:fixed;inset:0;z-index:5000;display:flex;align-items:center;justify-content:center;padding:28px;background:rgba(2,4,8,.72);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);animation:ngRpIn .18s ease-out both}'
		+ '.ng-rp-box{position:relative;width:min(1240px,100%);height:min(900px,100%);background:#05070d;border:1px solid rgba(255,128,0,.45);box-shadow:0 20px 60px rgba(0,0,0,.6);clip-path:polygon(0 0,calc(100% - 18px) 0,100% 18px,100% 100%,18px 100%,0 calc(100% - 18px))}'
		+ '.ng-rp-box iframe{display:block;width:100%;height:100%;border:0;background:#05070d}'
		+ '.ng-rp-x{position:absolute;top:10px;right:14px;z-index:2;display:inline-flex;align-items:center;gap:6px;height:36px;padding:0 12px;color:#fff;font:inherit;font-weight:800;font-size:.8rem;letter-spacing:.08em;text-transform:uppercase;background:rgba(8,11,18,.85);border:1px solid rgba(255,255,255,.2);cursor:pointer}'
		+ '.ng-rp-x:hover{border-color:#ff8000}.ng-rp-x .bi{font-size:1.1rem}'
		+ '.ng-rp.is-replay .ng-rp-x{top:auto;bottom:22px;right:18px}'
		+ '@keyframes ngRpIn{from{opacity:0}}'
		+ '@media (max-width:760px){.ng-rp{padding:0}.ng-rp-box{width:100%;height:100%;clip-path:none;border:0}.ng-rp-x span{display:none}.ng-rp-x{padding:0 10px}.ng-rp.is-replay .ng-rp-x{bottom:auto;top:10px}}'
		+ 'html.ng-rp-open,html.ng-rp-open body{overflow:hidden}';
	var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);
	var pop = null, frame = null, last = null;
	var me = document.currentScript, closeText = (me && me.dataset.close) || 'Schließen';
	var label = function () { return closeText; };

	function close() {
		if (!pop) return;
		frame.src = 'about:blank'; // stops the 3D scene at once
		pop.remove(); pop = frame = null;
		document.documentElement.classList.remove('ng-rp-open');
		if (last && last.focus) last.focus();
	}
	function open(url) {
		url += (url.indexOf('?') < 0 ? '?' : '&') + 'embed=1';
		last = document.activeElement;
		if (!pop) {
			pop = document.createElement('div'); pop.className = 'ng-rp'; pop.setAttribute('role', 'dialog'); pop.setAttribute('aria-modal', 'true');
			pop.innerHTML = '<div class="ng-rp-box"><button type="button" class="ng-rp-x"><i class="bi bi-x-lg" aria-hidden="true"></i><span></span></button><iframe allow="fullscreen"></iframe></div>';
			pop.querySelector('.ng-rp-x span').textContent = label();
			pop.querySelector('.ng-rp-x').setAttribute('aria-label', label());
			pop.querySelector('.ng-rp-x').addEventListener('click', close);
			pop.addEventListener('click', function (e) { if (e.target === pop) close(); });
			frame = pop.querySelector('iframe');
			// the close button moves out of the replay's top bar; the frame may switch between report and replay
			frame.addEventListener('load', function () {
				var href = ''; try { href = frame.contentWindow.location.href; } catch (e) { }
				pop.classList.toggle('is-replay', /mode=replay/.test(href));
				try { frame.contentWindow.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); }); } catch (e) { }
			});
			document.body.appendChild(pop);
			document.documentElement.classList.add('ng-rp-open');
		}
		pop.classList.toggle('is-replay', /mode=replay/.test(url));
		frame.src = url;
		pop.querySelector('.ng-rp-x').focus();
	}
	document.addEventListener('click', function (e) {
		if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) return;
		var a = e.target.closest && e.target.closest('a[href*="report.php"]');
		if (!a || !/[?&]page=report\b/.test(a.getAttribute('href'))) return;
		e.preventDefault(); e.stopPropagation();
		open(a.getAttribute('href').replace(/&amp;/g, '&'));
	}, true);
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && pop) close(); });
	window.uxnReportPop = { open: open, close: close };
})();
