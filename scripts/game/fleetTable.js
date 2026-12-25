$(function() {
	window.setInterval(function() {
		$('.fleets').each(function() {
			var s		= $(this).data('fleet-time') - (serverTime.getTime() - startTime) / 1000;
			if(s <= 0) {
				$(this).text('-');
			} else {
				$(this).text(GetRestTimeFormat(s));
			}
		})
	}, 1000);
});

// ships chosen in the battle simulator
$(function () {
	var list = null;
	try { list = JSON.parse(sessionStorage.getItem('ng_sim_ships')); sessionStorage.removeItem('ng_sim_ships'); } catch (e) {}
	$.each(list || {}, function (id, n) {
		var i = document.getElementById('ship' + id + '_input'), v = document.getElementById('ship' + id + '_value');
		if (i && n > 0) i.value = Math.min(n, +String(v ? v.textContent : 0).replace(/[^\d]/g, '') || 0);
	});
});
