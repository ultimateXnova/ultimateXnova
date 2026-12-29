//topnav.js
//RealTimeRessisanzeige for ultimateXnova
// @version 1.0
// @copyright 2010 by ShadoX

// one running ticker per resource: a page swapped by ajaxnav starts it again with fresh values
var ngResTicks = window.ngResTicks || (window.ngResTicks = {}), ngResConf = window.ngResConf || (window.ngResConf = {});
/* another production from now on, for example after the load of a mine was changed */
function ngResRate(name, production) {
	var c = ngResConf['current_' + name]; if (!c) return;
	var hours = (serverTime.getTime() - startTime) / 3600000;
	c.available = Math.min(parseFloat(c.available) + parseFloat(c.production) * hours, Math.max(c.limit[1], parseFloat(c.available))) - production * hours;
	c.production = production;
	$('#current_' + name).removeClass('res_current_max');
	resourceTicker(c);
}
function resourceTicker(config, init) {
	if(typeof init !== "undefined" && init === true) {
		ngResConf[config.valueElem] = config;
		if (ngResTicks[config.valueElem]) window.clearInterval(ngResTicks[config.valueElem]);
		ngResTicks[config.valueElem] = window.setInterval(function(){resourceTicker(config)}, 1000);
	}

	var element	= $('#'+config.valueElem);
	var element_tooltip = $('#' + config.valueTooltip);

	if(element.hasClass('res_current_max'))
	{
		return false;
	}

	var nrResource = Math.max(0, Math.floor(parseFloat(config.available) + parseFloat(config.production) / 3600 * (serverTime.getTime() - startTime) / 1000));
	nrResource = Math.min(nrResource, config.limit[1]);
	

	if (nrResource < config.limit[1])
	{
		if (!element.hasClass('res_current_warn') 
			&& nrResource >= config.limit[1] * 0.75)
		{
			element.addClass('res_current_warn');
		}
	} 
	else 
	{
		element.removeClass('res_current_warn');
		element.addClass('res_current_max');
	}

	if (view_shortly_number) {
		element.attr('data-tooltip-content', NumberGetHumanReadable(nrResource));
		element.html(shortly_number(nrResource));
		element_tooltip.html(shortly_number(nrResource));
	} 
	else 
	{
		element.html(NumberGetHumanReadable(nrResource));
		element_tooltip.html(NumberGetHumanReadable(nrResource));
	}
}

function getRessource(name) {
	return parseInt($('#current_'+name).data('real'));
}

/* A label in the menu or the bar at the bottom that is too long for its place gets narrower letters instead of three dots */
(function () {
	function fit() {
		document.querySelectorAll('.main-menu li > a > span:not([class]), .ng-mnav .ng-mnav-item > span:not([class]), .ng-mnav-more > span:not([class])').forEach(function (e) {
			e.style.fontSize = e.style.letterSpacing = '';
			if (!e.clientWidth || e.scrollWidth <= e.clientWidth) return;
			e.style.letterSpacing = '0'; var k = e.clientWidth / e.scrollWidth;
			if (k < 1) e.style.fontSize = Math.max(0.68, k * 0.985) + 'em';
		});
	}
	var t; function soon() { clearTimeout(t); t = setTimeout(fit, 60); }
	if (document.fonts && document.fonts.ready) document.fonts.ready.then(soon); else soon();
	addEventListener('load', soon); addEventListener('resize', soon); document.addEventListener('ng:page', soon); window.addEventListener('ng:page', soon);
	document.addEventListener('click', function (e) { if (e.target.closest('.ng-mnav, .ng-mnav-sheet')) soon(); });
})();
