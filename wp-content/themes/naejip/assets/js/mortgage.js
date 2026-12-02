/**
 * Mortgage calculator: P&I + tax + insurance + HOA + PMI, donut and amortization.
 */
(function () {
	'use strict';
	var root = document.querySelector('[data-mc]');
	if (!root) { return; }
	var form = root.querySelector('[data-mc-form]');
	var f = function (n) { return form.elements[n]; };
	var num = function (el) { return parseFloat(String(el.value).replace(/[^0-9.]/g, '')) || 0; };
	var money = function (v, d) {
		return '$' + (Math.round(v * (d ? 100 : 1)) / (d ? 100 : 1)).toLocaleString('en-US', { minimumFractionDigits: d ? 2 : 0, maximumFractionDigits: d ? 2 : 0 });
	};
	var fmt = function (el) {
		var v = num(el);
		el.value = v ? Math.round(v).toLocaleString('en-US') : '0';
	};

	// Colour tints derived from the single brand colour via CSS.
	var parts = [
		{ key: 'pi', label: '원금 + 이자', cls: 'c1' },
		{ key: 'tax', label: '재산세', cls: 'c2' },
		{ key: 'ins', label: '주택 보험', cls: 'c3' },
		{ key: 'pmi', label: 'PMI', cls: 'c4' },
		{ key: 'hoa', label: 'HOA', cls: 'c5' }
	];

	function sync(src) {
		var price = num(f('price'));
		if (src === 'down') { f('downpct').value = price ? (num(f('down')) / price * 100).toFixed(1).replace(/\.0$/, '') : 0; }
		if (src === 'downpct' || src === 'price') { f('down').value = Math.round(price * num(f('downpct')) / 100).toLocaleString('en-US'); }
		if (src === 'tax') { f('taxpct').value = price ? (num(f('tax')) / price * 100).toFixed(2) : 0; }
		if (src === 'taxpct' || src === 'price') { f('tax').value = Math.round(price * num(f('taxpct')) / 100).toLocaleString('en-US'); }
	}

	function calc() {
		var price = num(f('price'));
		var down = Math.min(num(f('down')), price);
		var loan = Math.max(0, price - down);
		var years = parseInt((form.querySelector('[name=term]:checked') || {}).value, 10) || 30;
		var n = years * 12;
		var r = num(f('rate')) / 100 / 12;
		var pi = loan ? (r ? loan * r / (1 - Math.pow(1 + r, -n)) : loan / n) : 0;
		var downPct = price ? down / price : 1;
		var vals = {
			pi: pi,
			tax: num(f('tax')) / 12,
			ins: num(f('ins')) / 12,
			pmi: downPct < 0.2 ? loan * num(f('pmi')) / 100 / 12 : 0,
			hoa: num(f('hoa'))
		};
		var total = vals.pi + vals.tax + vals.ins + vals.pmi + vals.hoa;

		root.querySelector('[data-mc-total]').textContent = money(total);
		root.querySelector('[data-mc-loan]').textContent = money(loan);
		root.querySelector('[data-mc-interest]').textContent = money(pi * n - loan);
		root.querySelector('[data-mc-paid]').textContent = money(pi * n);
		var end = new Date(); end.setMonth(end.getMonth() + n);
		root.querySelector('[data-mc-payoff]').textContent = end.getFullYear() + '.' + String(end.getMonth() + 1).padStart(2, '0');

		// Donut
		var svg = root.querySelector('[data-mc-donut]');
		var legend = root.querySelector('[data-mc-legend]');
		var off = 0;
		var html = '<circle cx="21" cy="21" r="15.915" fill="none" class="mc__ring" stroke-width="6"></circle>';
		var lh = '';
		parts.forEach(function (p) {
			var v = vals[p.key];
			if (v <= 0) { return; }
			var len = total ? (v / total) * 100 : 0;
			html += '<circle cx="21" cy="21" r="15.915" fill="none" class="mc__seg ' + p.cls + '" stroke-width="6" stroke-dasharray="' + len + ' ' + (100 - len) + '" stroke-dashoffset="' + (25 - off) + '"></circle>';
			off += len;
			lh += '<li><i class="' + p.cls + '"></i><span>' + p.label + '</span><b class="num">' + money(v) + '</b></li>';
		});
		svg.innerHTML = html;
		legend.innerHTML = lh;

		// Amortization by year
		var bal = loan, rows = '';
		for (var y = 1; y <= years; y++) {
			var pr = 0, it = 0;
			for (var m = 0; m < 12; m++) {
				var i = bal * r;
				var p2 = Math.min(bal, pi - i);
				it += i; pr += p2; bal -= p2;
			}
			rows += '<tr><td>' + y + '</td><td>' + money(pr) + '</td><td>' + money(it) + '</td><td>' + money(Math.max(0, bal)) + '</td></tr>';
		}
		root.querySelector('[data-mc-table]').innerHTML = rows;
	}

	form.addEventListener('input', function (e) {
		var n = e.target.name;
		if (['price', 'down', 'downpct', 'tax', 'taxpct'].indexOf(n) > -1) { sync(n); }
		calc();
	});
	form.addEventListener('change', calc);
	Array.prototype.forEach.call(form.querySelectorAll('[data-money]'), function (el) {
		el.addEventListener('blur', function () { fmt(el); calc(); });
	});
	sync('price');
	calc();
})();
