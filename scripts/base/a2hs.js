/* ultimateXnova: once, on iPhone/iPad Safari, show how to put the game on the home screen as an app.
 * Nothing on other browsers, in the installed app, or after it was closed once. */
(function () {
	'use strict';
	var KEY = 'uxnA2hsSeen';
	var ua = navigator.userAgent || '';
	var ios = /iPhone|iPad|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
	var safari = /Safari/.test(ua) && !/CriOS|FxiOS|EdgiOS|OPiOS|GSA|Instagram|FBAN|FBAV/.test(ua);
	var standalone = navigator.standalone || (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches);
	if (!ios || !safari || standalone) return;
	try { if (localStorage.getItem(KEY)) return; } catch (e) { return; }

	// Safari 26 (iOS 26) hides Share behind the page menu at the bottom left of the address bar
	var ver = parseInt((ua.match(/Version\/(\d+)/) || [0, 0])[1], 10);
	var menuFirst = ver >= 26;
	var TEXTS = {
		de: {"title": "Als App installieren", "lead": "Spiele ultimateXnova im Vollbild direkt vom Home-Bildschirm, mit Push-Benachrichtigungen.", "s0": "Tippe unten links auf das <b>Menü-Symbol</b>", "s1m": "Tippe auf <b>Teilen</b>", "s1": "Tippe unten auf <b>Teilen</b>", "s2": "Wähle <b>Zum Home-Bildschirm</b>", "s3": "Tippe oben rechts auf <b>Hinzufügen</b>", "ok": "Verstanden", "close": "Schließen"},
		en: {"title": "Install as an app", "lead": "Play ultimateXnova full screen from your home screen, with push notifications.", "s0": "Tap the <b>menu icon</b> at the bottom left", "s1m": "Tap <b>Share</b>", "s1": "Tap <b>Share</b> below", "s2": "Choose <b>Add to Home Screen</b>", "s3": "Tap <b>Add</b> in the top right", "ok": "Got it", "close": "Close"},
		bar: {"title": "Ois App installiern", "lead": "Spui ultimateXnova mit Voibuidl direkt vom Home-Bildschirm, mit Push-Nachrichtn.", "s0": "Tipp untn links aufs <b>Menü-Zeichn</b>", "s1m": "Tipp auf <b>Teilen</b>", "s1": "Tipp untn auf <b>Teilen</b>", "s2": "Nimm <b>Zum Home-Bildschirm</b>", "s3": "Tipp obn rechts auf <b>Hinzufügen</b>", "ok": "Passt", "close": "Zuamacha"},
		es: {"close": "Cerrar", "title": "Instalar como app", "lead": "Juega a ultimateXnova a pantalla completa desde tu pantalla de inicio, con notificaciones push.", "s0": "Toca el <b>icono de menú</b> abajo a la izquierda", "s1m": "Toca <b>Compartir</b>", "s1": "Toca <b>Compartir</b> abajo", "s2": "Elige <b>Añadir a pantalla de inicio</b>", "s3": "Toca <b>Añadir</b> arriba a la derecha", "ok": "Entendido"},
		fr: {"close": "Fermer", "title": "Installer l’application", "lead": "Joue à ultimateXnova en plein écran depuis ton écran d’accueil, avec les notifications push.", "s0": "Touche l’<b>icône du menu</b> en bas à gauche", "s1m": "Touche <b>Partager</b>", "s1": "Touche <b>Partager</b> en bas", "s2": "Choisis <b>Sur l’écran d’accueil</b>", "s3": "Touche <b>Ajouter</b> en haut à droite", "ok": "Compris"},
		it: {"close": "Chiudi", "title": "Installa come app", "lead": "Gioca a ultimateXnova a schermo intero dalla schermata Home, con notifiche push.", "s0": "Tocca l’<b>icona del menu</b> in basso a sinistra", "s1m": "Tocca <b>Condividi</b>", "s1": "Tocca <b>Condividi</b> in basso", "s2": "Scegli <b>Aggiungi alla schermata Home</b>", "s3": "Tocca <b>Aggiungi</b> in alto a destra", "ok": "Capito"},
		pl: {"close": "Zamknij", "title": "Zainstaluj jako aplikację", "lead": "Graj w ultimateXnova na pełnym ekranie prosto z ekranu głównego, z powiadomieniami push.", "s0": "Stuknij <b>ikonę menu</b> w lewym dolnym rogu", "s1m": "Stuknij <b>Udostępnij</b>", "s1": "Stuknij <b>Udostępnij</b> na dole", "s2": "Wybierz <b>Do ekranu początkowego</b>", "s3": "Stuknij <b>Dodaj</b> w prawym górnym rogu", "ok": "Jasne"},
		pt: {"close": "Fechar", "title": "Instalar como app", "lead": "Joga ultimateXnova em ecrã inteiro a partir do ecrã principal, com notificações push.", "s0": "Toca no <b>ícone de menu</b> em baixo à esquerda", "s1m": "Toca em <b>Partilhar</b>", "s1": "Toca em <b>Partilhar</b> em baixo", "s2": "Escolhe <b>Adicionar ao ecrã principal</b>", "s3": "Toca em <b>Adicionar</b> em cima à direita", "ok": "Percebi"},
		ru: {"close": "Закрыть", "title": "Установить как приложение", "lead": "Играй в ultimateXnova на весь экран прямо с главного экрана, с push-уведомлениями.", "s0": "Нажми <b>значок меню</b> внизу слева", "s1m": "Нажми <b>Поделиться</b>", "s1": "Нажми <b>Поделиться</b> внизу", "s2": "Выбери <b>На экран «Домой»</b>", "s3": "Нажми <b>Добавить</b> вверху справа", "ok": "Понятно"},
		tr: {"close": "Kapat", "title": "Uygulama olarak yükle", "lead": "ultimateXnova’yı ana ekranından tam ekran ve anlık bildirimlerle oyna.", "s0": "Sol alttaki <b>menü simgesine</b> dokun", "s1m": "<b>Paylaş</b> düğmesine dokun", "s1": "Aşağıdaki <b>Paylaş</b> düğmesine dokun", "s2": "<b>Ana Ekrana Ekle</b> seç", "s3": "Sağ üstteki <b>Ekle</b> düğmesine dokun", "ok": "Anladım"},
		zh: {"title": "安装为应用", "lead": "从主屏幕全屏畅玩 ultimateXnova，并接收推送通知。", "s0": "点击左下角的<b>菜单图标</b>", "s1m": "点击<b>分享</b>", "s1": "点击下方的<b>分享</b>", "s2": "选择<b>添加到主屏幕</b>", "s3": "点击右上角的<b>添加</b>", "ok": "知道了", "close": "关闭"},
		ar: {"title": "تثبيت كتطبيق", "lead": "العب ultimateXnova بملء الشاشة من شاشتك الرئيسية مع الإشعارات.", "s0": "اضغط <b>أيقونة القائمة</b> أسفل اليسار", "s1m": "اضغط <b>مشاركة</b>", "s1": "اضغط <b>مشاركة</b> بالأسفل", "s2": "اختر <b>إضافة إلى الشاشة الرئيسية</b>", "s3": "اضغط <b>إضافة</b> أعلى اليمين", "ok": "فهمت", "close": "إغلاق"}
	};
	var T = TEXTS[(document.documentElement.lang || navigator.language || 'en').toLowerCase().split('-')[0]] || TEXTS.en;
	var own = document.querySelector('meta[name=application-name]');
	if (own && own.content) T.lead = T.lead.replace('ultimateXnova', function () { return own.content; });

	function show() {
		if (document.getElementById('ng-a2hs')) return;
		var css = document.createElement('style');
		css.textContent = '#ng-a2hs{position:fixed;inset:0;z-index:100001;display:flex;align-items:flex-end;justify-content:center;background:rgba(2,3,6,.55);'
			+ '-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px);animation:ngA2fade .3s ease both;font-family:inherit}'
			+ '#ng-a2hs .box{position:relative;width:min(440px,calc(100% - 20px));margin:0 0 calc(14px + env(safe-area-inset-bottom));padding:22px 20px 18px;color:#e9edf5;'
			+ 'background:linear-gradient(180deg,rgba(18,22,32,.98),rgba(8,10,16,.98));border:1px solid rgba(255,128,0,.45);'
			+ 'clip-path:polygon(0 0,calc(100% - 16px) 0,100% 16px,100% 100%,16px 100%,0 calc(100% - 16px));animation:ngA2up .45s cubic-bezier(.2,.8,.2,1) both}'
			+ '#ng-a2hs .head{display:flex;align-items:center;gap:12px;margin-bottom:8px}'
			+ '#ng-a2hs .head img{width:48px;height:48px;border-radius:11px}'
			+ '#ng-a2hs h2{margin:0;font-size:1.05rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#fff}'
			+ '#ng-a2hs p{margin:0 0 14px;font-size:.92rem;line-height:1.45;color:rgba(233,237,245,.75)}'
			+ '#ng-a2hs ol{list-style:none;margin:0 0 16px;padding:0;display:grid;gap:8px}'
			+ '#ng-a2hs li{display:flex;align-items:center;gap:12px;padding:9px 12px;font-size:.95rem;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)}'
			+ '#ng-a2hs li .n{flex:0 0 26px;height:26px;display:grid;place-items:center;font-weight:800;color:#ff8000;border:1px solid rgba(255,128,0,.5)}'
			+ '#ng-a2hs li svg{flex:0 0 22px;margin-left:auto;color:#5aa9ff}'
			+ '#ng-a2hs li b{color:#fff}'
			+ '#ng-a2hs .ok{width:100%;padding:12px;font:inherit;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#fff;background:rgba(255,128,0,.2);border:1px solid #ff8000}'
			+ '#ng-a2hs .x{position:absolute;top:8px;right:10px;width:34px;height:34px;font-size:22px;line-height:1;color:rgba(255,255,255,.6);background:none;border:0}'
			+ '#ng-a2hs .arrow{position:absolute;left:50%;bottom:-2px;transform:translateX(-50%);width:0;height:0}'
			+ '@keyframes ngA2fade{from{opacity:0}}@keyframes ngA2up{from{opacity:0;transform:translateY(40px)}}';
		document.head.appendChild(css);
		var share = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12M7.5 7.5 12 3l4.5 4.5"/><path d="M8 11H6a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8a1 1 0 0 0-1-1h-2"/></svg>';
		var add = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M12 8.5v7M8.5 12h7"/></svg>';
		var menu = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>';
		var steps = (menuFirst ? [[T.s0, menu]] : []).concat([[menuFirst ? T.s1m : T.s1, share], [T.s2, add], [T.s3, '']]);
		var list = steps.map(function (st, i) { return '<li><span class="n">' + (i + 1) + '</span><span>' + st[0] + '</span>' + st[1] + '</li>'; }).join('');
		var el = document.createElement('div');
		el.id = 'ng-a2hs'; el.setAttribute('role', 'dialog'); el.setAttribute('aria-modal', 'true'); el.setAttribute('aria-label', T.title);
		el.innerHTML = '<div class="box"><button type="button" class="x" aria-label="' + T.close + '">×</button>'
			+ '<div class="head"><img src="/styles/resource/pwa/apple-touch-icon.png" alt=""><h2>' + T.title + '</h2></div>'
			+ '<p>' + T.lead + '</p><ol>'
			+ list
			+ '</ol><button type="button" class="ok">' + T.ok + '</button></div>';
		function close() { try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {} el.remove(); }
		el.addEventListener('click', function (e) { if (e.target === el || e.target.closest('.ok, .x')) close(); });
		document.body.appendChild(el);
	}
	function later() { setTimeout(show, 3500); }
	if (document.readyState === 'complete') later(); else window.addEventListener('load', later);
})();
