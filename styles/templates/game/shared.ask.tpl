{* offers: hidden until the browser knows that the player has not said "not now"; one at a time *}
{foreach $ng_ask as $a}
{if $a.key == 'ally'}
<section class="ng-moment is-ally" data-ask="ally" data-days="14" hidden>
	<i class="bi bi-people ng-moment-ico" aria-hidden="true"></i>
	<div class="ng-moment-text"><strong>{$LNG.ask_ally}</strong><span>{$LNG.ask_ally_t}</span></div>
	<div class="ng-moment-acts"><a class="ng-moment-yes" href="game.php?page=alliance">{$LNG.ask_ally_all}</a><button type="button" class="ng-moment-no">{$LNG.ask_no}</button></div>
	<div class="ng-moment-list">{foreach $a.list as $r}{include file="page.alliance.row.tpl" a=$r stat=$r.avg statIcon="bi-person"}{/foreach}</div>
</section>
{else}
<section class="ng-moment" data-ask="push" data-days="30" hidden>
	<i class="bi bi-bell ng-moment-ico" aria-hidden="true"></i>
	<div class="ng-moment-text"><strong>{if $a.key == 'push-attack'}{$LNG.ask_push_attack}{else}{$LNG.ask_push_build}{/if}</strong><span data-ask-note>{$LNG.ask_push_t}</span></div>
	<div class="ng-moment-acts"><button type="button" class="ng-moment-yes" data-push>{$LNG.ask_yes}</button><button type="button" class="ng-moment-no">{$LNG.ask_no}</button></div>
</section>
{/if}
{/foreach}
<script data-ng-run>(function () {
	var store = {
		get: function (k) { try { return +localStorage.getItem('ngAsk.' + k) || 0; } catch (e) { return 0; } },
		set: function (k, days) {
			try { localStorage.setItem('ngAsk.' + k, Date.now() + days * 864e5); } catch (e) { }
			document.cookie = 'ngAsk_' + k + '=1; max-age=' + days * 86400 + '; path=/; samesite=lax'; // the server does not look for it again
		}
	};
	var list = [].slice.call(document.querySelectorAll('.ng-moment[data-ask]'));
	function wanted(el) {
		if (store.get(el.dataset.ask) > Date.now()) return Promise.resolve(false);
		if (el.dataset.ask !== 'push') return Promise.resolve(true);
		return window.ngPush ? window.ngPush.possible() : Promise.resolve(false);
	}
	(function next() {
		var el = list.shift(); if (!el) return;
		wanted(el).then(function (yes) {
			if (!yes || !el.isConnected) return next();
			el.hidden = false;
			el.querySelector('.ng-moment-no').addEventListener('click', function () { store.set(el.dataset.ask, +el.dataset.days); el.remove(); });
			var push = el.querySelector('[data-push]');
			if (push) push.addEventListener('click', function () {
				push.disabled = true;
				window.ngPush.on().then(function (state) {
					el.querySelector('[data-ask-note]').textContent = { on: '{$LNG.ask_push_on|escape:'javascript'}', denied: window.ngPush.app ? '{$LNG.push_denied_app|escape:'javascript'}' : '{$LNG.push_denied|escape:'javascript'}' }[state] || '{$LNG.push_server|escape:'javascript'}';
					el.querySelector('.ng-moment-acts').remove();
					if (state === 'on') el.classList.add('is-on');
				});
			});
		});
	})();
})();</script>
