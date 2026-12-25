var v = new Date();

// shipyard queue: ring and countdown of the unit being built, the count left and the time for the whole queue
function ShipyardInit()
{
	shipyard = data.queue;
	amount = new DecimalNumber(shipyard[0][1], 0);
	// time between planet last update and page refresh
	hangar_id = data.b_hangar_id_plus;
	min_build_time = data.min_build_time;
	BuildlistShipyard();
	shipyard_interval = window.setInterval(BuildlistShipyard, 1000);
}

function ShipyardTotal(s)
{
	var t = s + Math.max(0, parseInt(amount.toString(), 10) - 1) * shipyard[0][2];
	for (var i = 1; i < shipyard.length; i++) t += shipyard[i][1] * shipyard[i][2];
	return t;
}

function BuildlistShipyard() {
	var n = new Date();
	// element build time - time elapsed
	var s = Math.round(shipyard[0][2] - hangar_id - Math.round((n.getTime() - v.getTime()) / 1000));

	if (s <= 0)
	{
		amount.sub('1');
		$('#val_' + shipyard[0][3]).text(function (i, old)
		{
			return ' (' + bd_available + NumberGetHumanReadable(parseInt(old.replace(/.* (.*)\)/, '$1').replace(/\./g, '')) + 1) + ')';
		});

		if (amount.toString() == '0')
		{
			shipyard.shift();
			window.clearInterval(shipyard_interval);
			if (window.ngReload) window.ngReload(); else document.location.reload();
			return;
		}

		hangar_id = 0;
		v = new Date();
		s = Math.max(0, shipyard[0][2]);
	}

	var left = Math.max(s, min_build_time), pct = Math.max(0, Math.min(100, (1 - left / Math.max(1, shipyard[0][2])) * 100));
	$('#bx').text(GetRestTimeFormat(left));
	$('#timeleft').text(GetRestTimeFormat(ShipyardTotal(left)));
	$('#syq-count').text(NumberGetHumanReadable(amount.toString()));
	$('#syq-pct').text(Math.floor(pct) + '%');
	var ring = document.getElementById('syq-ring'); if (ring) ring.style.setProperty('--p', pct.toFixed(1));
}
