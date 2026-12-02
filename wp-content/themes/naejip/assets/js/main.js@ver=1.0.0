/**
 * Site-wide behaviour: header, drawer, in-site newspaper reader, reveal
 * animations, counters, reading progress, share, issue finder.
 */
(function () {
	'use strict';

	var $ = function (s, c) { return (c || document).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.documentElement.classList.add('js');

	/* Sticky header shadow */
	var hdr = $('[data-hdr]');
	if (hdr) {
		var onScroll = function () { hdr.classList.toggle('is-stuck', window.scrollY > 40); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* Mobile drawer */
	var drawer = $('[data-drawer]');
	var opener = $('[data-drawer-open]');
	function closeDrawer() {
		if (!drawer || drawer.hidden) { return; }
		drawer.classList.remove('is-open');
		document.body.classList.remove('no-scroll');
		opener.setAttribute('aria-expanded', 'false');
		setTimeout(function () { drawer.hidden = true; opener.focus(); }, 250);
	}
	if (drawer && opener) {
		opener.addEventListener('click', function () {
			drawer.hidden = false;
			requestAnimationFrame(function () { drawer.classList.add('is-open'); });
			document.body.classList.add('no-scroll');
			opener.setAttribute('aria-expanded', 'true');
			var first = $('a, button', drawer);
			if (first) { first.focus(); }
		});
		drawer.addEventListener('click', function (e) {
			if (e.target === drawer || e.target.closest('[data-drawer-close]')) { closeDrawer(); }
		});
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeDrawer(); } });
	}

	/* In-site newspaper reader (Issuu embed or PDF) */
	var dlg = $('[data-reader-dialog]');
	if (dlg && typeof dlg.showModal === 'function') {
		var frame = $('[data-reader-frame]', dlg);
		var nameEl = $('[data-reader-name]', dlg);
		var ext = $('[data-reader-ext]', dlg);
		var lastFocus = null;

		frame.addEventListener('load', function () { dlg.classList.add('is-loaded'); });

		document.addEventListener('click', function (e) {
			var a = e.target.closest('[data-reader]');
			if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) { return; }
			var src = a.getAttribute('data-reader');
			if (!src) { return; } // No embed available → follow the normal link.
			e.preventDefault();
			lastFocus = a;
			dlg.classList.remove('is-loaded');
			nameEl.textContent = '내집장만 ' + (a.getAttribute('data-reader-title') || '');
			ext.href = a.getAttribute('data-reader-link') || a.href;
			frame.src = src;
			dlg.showModal();
			document.body.classList.add('no-scroll');
		});

		var close = function () { dlg.close(); };
		$('[data-reader-close]', dlg).addEventListener('click', close);
		dlg.addEventListener('click', function (e) { if (e.target === dlg) { close(); } });
		dlg.addEventListener('close', function () {
			frame.src = 'about:blank';
			document.body.classList.remove('no-scroll');
			if (lastFocus) { lastFocus.focus(); }
		});
	}

	/* Tabs (columns hub on home, style studio on samples page) */
	$$('[role="tablist"]').forEach(function (list) {
		var root = list.parentElement;
		var tabs = $$('[data-tab]', list);
		var panels = $$('[data-panel]', root);
		if (!tabs.length || !panels.length) { return; }
		function select(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var panel = document.getElementById(t.getAttribute('aria-controls'));
				if (panel) { panel.hidden = !on; }
				if (on && panel && window.NJSlider) {
					$$('[data-isl]', panel).forEach(function (el) { window.NJSlider.init(el); });
				}
			});
			if (focus) { tab.focus(); }
		}
		var start = tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0];
		select(start, false);
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { select(t, false); });
			t.addEventListener('keydown', function (e) {
				var k = e.key, j = -1;
				if (k === 'ArrowRight' || k === 'ArrowDown') { j = (i + 1) % tabs.length; }
				if (k === 'ArrowLeft' || k === 'ArrowUp') { j = (i - 1 + tabs.length) % tabs.length; }
				if (k === 'Home') { j = 0; }
				if (k === 'End') { j = tabs.length - 1; }
				if (j > -1) { e.preventDefault(); select(tabs[j], true); }
			});
		});
	});

	/* Reveal on scroll */
	if ('IntersectionObserver' in window && !reduceMotion) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		$$('[data-reveal], .sechead, .card, .agent, .mag, .svc, .tile').forEach(function (el) {
			el.classList.add('reveal');
			io.observe(el);
		});

		/* Count-up stats */
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (!en.isIntersecting) { return; }
				cio.unobserve(en.target);
				var el = en.target, end = parseInt(el.getAttribute('data-count'), 10) || 0, t0 = null;
				var step = function (t) {
					if (!t0) { t0 = t; }
					var p = Math.min(1, (t - t0) / 1200);
					el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
					if (p < 1) { requestAnimationFrame(step); }
				};
				requestAnimationFrame(step);
			});
		}, { threshold: 0.6 });
		$$('[data-count]').forEach(function (el) { cio.observe(el); });
	}

	/* Reading progress */
	var bar = $('[data-progress]');
	var art = $('.art');
	if (bar && art) {
		var upd = function () {
			var r = art.getBoundingClientRect();
			var total = r.height - window.innerHeight;
			var p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 1;
			bar.style.transform = 'scaleX(' + p + ')';
		};
		window.addEventListener('scroll', upd, { passive: true });
		upd();
	}

	/* Share */
	var share = $('[data-share]');
	if (share) {
		var nat = $('[data-share-native]', share);
		if (navigator.share) {
			nat.addEventListener('click', function () {
				navigator.share({ title: document.title, url: location.href }).catch(function () {});
			});
		} else {
			nat.hidden = true;
		}
		var copy = $('[data-share-copy]', share);
		copy.addEventListener('click', function () {
			var lbl = $('[data-share-label]', copy);
			var done = function () { lbl.textContent = '복사됨!'; setTimeout(function () { lbl.textContent = '링크 복사'; }, 1800); };
			if (navigator.clipboard) {
				navigator.clipboard.writeText(copy.getAttribute('data-url')).then(done);
			} else {
				var t = document.createElement('textarea');
				t.value = copy.getAttribute('data-url');
				document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done();
			}
		});
	}

	/* Newspaper archive: find by VOL., range chips, sort */
	var issues = $('[data-issues]');
	if (issues) {
		var grid = $('[data-issue-grid]', issues);
		var items = $$('li', grid);
		var chips = $$('[data-range]', issues);
		var msg = $('[data-issue-msg]', issues);
		var sortBtn = $('[data-sort]', issues);
		var applyRange = function (range) {
			var lo = 0, hi = Infinity;
			if (range !== 'all') { var p = range.split('-'); lo = +p[0]; hi = +p[1]; }
			items.forEach(function (li) {
				var v = +li.getAttribute('data-vol');
				li.hidden = v < lo || v > hi;
			});
			chips.forEach(function (c) { c.setAttribute('aria-pressed', c.getAttribute('data-range') === range ? 'true' : 'false'); });
		};
		chips.forEach(function (c) {
			c.addEventListener('click', function () { applyRange(c.getAttribute('data-range')); });
		});
		if (sortBtn) {
			sortBtn.addEventListener('click', function () {
				var asc = sortBtn.getAttribute('aria-pressed') !== 'true';
				sortBtn.setAttribute('aria-pressed', asc ? 'true' : 'false');
				$('[data-sort-label]', sortBtn).textContent = asc ? '최신 호부터' : '오래된 호부터';
				items.slice().sort(function (a, b) {
					return asc ? a.getAttribute('data-vol') - b.getAttribute('data-vol') : b.getAttribute('data-vol') - a.getAttribute('data-vol');
				}).forEach(function (li) { grid.appendChild(li); });
			});
		}
		var findVol = function (v) {
			var li = document.getElementById('vol-' + v);
			if (!li) { msg.textContent = 'VOL. ' + v + '은(는) 아직 없는 호입니다.'; return; }
			applyRange('all');
			msg.textContent = '';
			li.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
			li.classList.remove('is-hit'); void li.offsetWidth; li.classList.add('is-hit');
			var a = $('a', li); if (a) { a.focus({ preventScroll: true }); }
		};
		$('[data-issue-find]', issues).addEventListener('submit', function (e) {
			e.preventDefault();
			var v = parseInt($('input', e.currentTarget).value, 10);
			if (v) { findVol(v); }
		});
		var m = location.hash.match(/^#vol-(\d+)$/);
		if (m) { setTimeout(function () { findVol(+m[1]); }, 300); }
	}
})();
