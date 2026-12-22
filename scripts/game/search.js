/* universe search: results come in as you type */
$(function () {
	var form = document.getElementById('ng-search-form');
	if (!form) return;
	var box = document.getElementById('ng-search-results'), load = document.getElementById('loading'), timer = 0, last = '';
	function run(force) {
		var q = $('#searchtext').val().trim(), key = $('#type').val() + '|' + q;
		if (!force && key === last) return;
		last = key;
		if (q === '') { box.innerHTML = ''; return; }
		load.hidden = false;
		$.get('game.php?page=search&mode=result&ajax=1', { type: $('#type').val(), search: q }, function (html) {
			if (key !== last) return;
			box.innerHTML = html;
			load.hidden = true;
		});
	}
	$('#searchtext').on('input', function () { clearTimeout(timer); timer = setTimeout(run, 300); });
	$('#type').on('change', function () { run(true); });
	form.addEventListener('submit', function (e) { e.preventDefault(); run(true); });
});
