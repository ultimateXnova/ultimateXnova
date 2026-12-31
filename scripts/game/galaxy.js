function doit(mission_id, galaxy, system, planet, planet_type) {
	var url = "game.php?page=fleetAjax&ajax=1&mission=" + mission_id;
	url += "&galaxy=" + galaxy; 
	url += "&system=" + system; 
	url += "&planet=" + planet; 
	url += "&planet_type=" + planet_type;
	
	$.getJSON(url, function(data)
	{
		$('#slots').text(data.slots);
		if(typeof data.ships !== "undefined")
		{
			$.each(data.ships, function(elementID, value) {
				$('#elementID'+elementID).text(number_format(value));
			});
		}

		var statustable	= $('#fleetstatusrow');
		var tbody = statustable.find('tbody');

		statustable.removeClass('hidden');
		var messages = tbody.find('tr');
		if(messages.length == MaxFleetSetting) {
			messages.last().remove();
		}

		var color = '';
		if (data.code === 600) {
			color = 'success';
		}
		else
		{
			color = 'fail';
		}

		var element = '<tr>' + '<td colspan="8" class="'+color+'">' + data.mess + '</td>' + '</tr>';
		tbody.prepend(element);

		// display incoming fleet icon for pictures of debris, moon or planet.
		if (data.code === 600) 
		{
			if (mission_id == 6) 
			{
				if (planet_type == 1) 
				{
					$('#iap_' + planet).addClass('show');
				}
				else if (planet_type == 3) 
				{
					$('#iam_' + planet).addClass('show');
				}
			}
			else if(mission_id == 8)
			{
				$('#ind_' + planet).addClass('show');
			}
		}
		setTimeout(function () {
    	
		tbody.find('tr').last().fadeOut(500, function () {
        $(this).remove();

        // hide table if no messages.
        if (tbody.find('tr').length === 0) {
            statustable.addClass('hidden');
        }
    	});
		}, 3000);

	});
}

// ---------- another system: only the planets are loaded, everything else stays where it is ----------
var ngGxSeq = 0, ngGxCtrl = null;

function ngGxFallback(fd) {
	// something other than a system came back (a message, an error): let the normal page change show it
	var form = document.getElementById('galaxy_form');
	if (!form) { location.href = 'game.php?page=galaxy'; return; }
	fd.forEach(function (v, k) { var i = form.querySelector('[name="' + k + '"]'); if (!i) { i = document.createElement('input'); i.type = 'hidden'; i.name = k; form.appendChild(i); } i.value = v; });
	form.setAttribute('data-gx-full', '1');
	if (form.requestSubmit) form.requestSubmit(); else form.submit();
}

function ngGxLoad(fd) {
	if (!window.fetch || !window.DOMParser || !document.querySelector('.ng-system, #ng-gx-list')) return ngGxFallback(fd);
	if (ngGxCtrl) try { ngGxCtrl.abort(); } catch (e) {}
	ngGxCtrl = window.AbortController ? new AbortController() : null;
	var my = ++ngGxSeq, sys = document.querySelector('.ng-system');
	if (sys) sys.classList.add('is-loading');
	fetch('game.php?page=galaxy', { method: 'POST', body: fd, credentials: 'same-origin', signal: ngGxCtrl ? ngGxCtrl.signal : undefined })
		.then(function (r) { return r.text(); })
		.then(function (html) {
			if (my !== ngGxSeq) return;
			var doc = new DOMParser().parseFromString(html, 'text/html');
			var form = doc.getElementById('galaxy_form');
			if (!form) return ngGxFallback(fd);
			ngGxApply(doc);
		})
		.catch(function (e) { if (!e || e.name !== 'AbortError') ngGxFallback(fd); })
		.then(function () { if (my === ngGxSeq && sys) sys.classList.remove('is-loading'); });
}

function ngGxApply(doc) {
	var nf = doc.getElementById('galaxy_form'), cf = document.getElementById('galaxy_form');
	var g = nf.querySelector('[name=galaxy]').value, s = nf.querySelector('[name=system]').value;
	cf.querySelector('[name=galaxy]').value = g;
	cf.querySelector('[name=system]').value = s;
	if (typeof ngCloseCard === 'function') try { ngCloseCard(); } catch (e) {}

	var sys = document.querySelector('.ng-system'), nsys = doc.querySelector('.ng-system');
	if (sys && nsys) {
		sys.setAttribute('aria-label', nsys.getAttribute('aria-label') || '');
		var t = sys.querySelector('.ng-system-title span'), nt = nsys.querySelector('.ng-system-title span');
		if (t && nt) t.textContent = nt.textContent;
		var b = sys.querySelectorAll('.ng-sc b'), nb = nsys.querySelectorAll('.ng-sc b');
		for (var i = 0; i < b.length && i < nb.length; i++) b[i].textContent = nb[i].textContent;
		// the orbits with their planets; the flight lines are drawn again by the system script below
		var plane = sys.querySelector('.ng-plane'), nplane = nsys.querySelector('.ng-plane');
		if (plane && nplane) {
			Array.prototype.slice.call(plane.children).forEach(function (c) { if (c.classList.contains('ng-orbit') || c.classList.contains('ng-flight')) c.remove(); });
			Array.prototype.forEach.call(nplane.children, function (c) { if (c.classList.contains('ng-orbit')) plane.appendChild(document.importNode(c, true)); });
		}
		// the system data (coordinates, expedition, relocation, flights) of the new system
		Array.prototype.some.call(doc.querySelectorAll('script:not([src]):not([type])'), function (sc) {
			if (sc.textContent.indexOf('var ngGx =') === -1) return false;
			try { (0, eval)(sc.textContent); } catch (e) { if (window.console) console.warn('galaxy: system script', e); }
			return true;
		});
		if (sys._sys3d) sys._sys3d.rebuild();
		if (typeof window.ngZoomSync === 'function') window.ngZoomSync();
	}

	var extra = document.getElementById('ng-gx-extra'), nextra = doc.getElementById('ng-gx-extra');
	if (extra && nextra) extra.innerHTML = nextra.innerHTML;
	var list = document.getElementById('ng-gx-list'), nlist = doc.getElementById('ng-gx-list');
	if (list && nlist) {
		list.innerHTML = nlist.innerHTML;
		if (window.jQuery && jQuery.fn.tooltip) try {
			jQuery(list).find('[data-bs-toggle="tooltip"]').tooltip({ container: 'body', html: true, whiteList: window.myDefaultWhiteList });
			jQuery(list).find('[data-bs-toggle="popover"]').popover({ container: 'body', html: true, whiteList: window.myDefaultWhiteList });
		} catch (e) {}
		if (typeof window.ngPaintGlobes === 'function') window.ngPaintGlobes();
	}
	try { history.replaceState({ ngAjax: 1, y: window.scrollY }, '', ngNice('game.php?page=galaxy&galaxy=' + encodeURIComponent(g) + '&system=' + encodeURIComponent(s))); } catch (e) {}
}

function galaxy_submit(value) {
	var form = document.getElementById('galaxy_form');
	if (!form) return;
	var fd = new FormData(form);
	fd.append(value, 'dr');
	ngGxLoad(fd);
}

// typed coordinates and the show button take the same way
$(document).on('submit', '#galaxy_form', function (ev) {
	if (this.hasAttribute('data-gx-full')) { this.removeAttribute('data-gx-full'); return; }
	ev.preventDefault();
	ngGxLoad(new FormData(this));
});


// on keyboard click <> change page
$(document).on('keydown', function(event){
if ($(event.target).is('input, textarea, select')) {
      return;
   }
if (event.keyCode === 27 && typeof ngCloseCard === 'function') {
      ngCloseCard();
      return;
   }

if  (event.keyCode === 39) {
      $("[name=systemRight]").trigger('click');
   } else if (event.keyCode === 37) {
       $('[name=systemLeft]').trigger('click');
   }

});

//on F5 refresh the current page
$(document).on('keydown', function(event){
if ($(event.target).is('input, textarea, select')) {
      return;
   }
if (event.keyCode === 27 && typeof ngCloseCard === 'function') {
      ngCloseCard();
      return;
   }

if  (event.keyCode === 116) {

		$('#galaxySubmit').trigger('click');
 }
});

// ---------- the star: a planet becomes a favourite, it stands in the quick launch of the command centre and on the fleet page ----------
if (!window.ngFavReady) {
	window.ngFavReady = true;
	var ngFavToggle = function (star) {
		if (star.classList.contains('is-busy')) return;
		var at = star.dataset.fav, id = +star.dataset.id, a = at.split(':');
		var all = function (run) { document.querySelectorAll('[data-fav="' + at + '"]').forEach(run); };
		all(function (e) { e.classList.add('is-busy'); });
		fetch('game.php?page=fleetTable&mode=' + (id ? 'deleteShortCut' : 'addShortCut') + '&ajax=1', { method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' },
			body: new URLSearchParams(id ? { id: id } : { name: Array.from(star.dataset.name).slice(0, 32).join(''), galaxy: a[0], system: a[1], planet: a[2], type: 1 }) })
			.then(function (r) { return r.json(); })
			.then(function (r) {
				if (r.why) { NotifyBox(r.why); return; }
				all(function (e) {
					e.dataset.id = id ? 0 : r.id;
					e.classList.toggle('is-on', !id);
					e.title = id ? e.dataset.add : e.dataset.drop;
					e.firstElementChild.className = 'bi ' + (id ? 'bi-star' : 'bi-star-fill') + ' ng-ico';
				});
			})
			.catch(function () { NotifyBox('Error'); })
			.then(function () { all(function (e) { e.classList.remove('is-busy'); }); });
	};
	document.addEventListener('click', function (e) { var star = e.target.closest && e.target.closest('[data-fav]'); if (star) { e.preventDefault(); ngFavToggle(star); } });
	document.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target.matches && e.target.matches('[data-fav]')) ngFavToggle(e.target); });
}
