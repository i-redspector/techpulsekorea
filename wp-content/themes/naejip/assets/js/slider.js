/**
 * 내집장만 slideshow — four styles sharing one toolbar.
 * Styles: rack | flipbook | coverflow | cards
 * Public API: window.NJSlider.init(rootElement) (used by the samples page tabs).
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/**
	 * Wire the toolbar to a style "driver":
	 * { count, index(), go(i), next(), prev(), item(i), onChange(fn), play(ms), stop() }
	 */
	function bindTools(root, d) {
		var volEl = root.querySelector('[data-isl-vol]');
		var idxEl = root.querySelector('[data-isl-index]');
		var read = root.querySelector('[data-isl-read]');
		var readLabel = root.querySelector('[data-isl-readlabel]');
		var toggle = root.querySelector('[data-isl-toggle]');
		var toggleLabel = root.querySelector('[data-isl-toggle-label]');
		var jump = root.querySelector('[data-isl-jump]');
		var timer = root.querySelector('[data-isl-timer]');
		var ms = parseInt(root.getAttribute('data-autoplay'), 10) || 0;
		var playing = false;
		var userPaused = false;
		var hovering = false;

		function restartTimer() {
			if (!timer) { return; }
			timer.style.animation = 'none';
			void timer.offsetWidth;
			timer.style.animation = (playing && !hovering) ? 'isl-timer ' + ms + 'ms linear forwards' : 'none';
		}

		function update() {
			var i = d.index();
			var it = d.item(i);
			if (!it) { return; }
			if (volEl) { volEl.textContent = 'VOL. ' + it.vol; }
			if (idxEl) { idxEl.textContent = i + 1; }
			if (read) {
				read.setAttribute('href', it.href);
				read.setAttribute('data-reader', it.embed || '');
				read.setAttribute('data-reader-title', 'VOL. ' + it.vol);
				read.setAttribute('data-reader-link', it.ext || it.href);
			}
			if (read) { read.setAttribute('aria-label', 'VOL. ' + it.vol + ' 넘겨보기'); }
			restartTimer();
		}

		function setPlaying(on) {
			playing = on;
			if (on && !hovering) { d.play(ms); } else { d.stop(); }
			root.classList.toggle('is-paused', !on);
			if (toggle) {
				toggle.setAttribute('aria-pressed', on ? 'false' : 'true');
				if (toggleLabel) { toggleLabel.textContent = on ? '자동 넘김 멈춤' : '자동 넘김 시작'; }
			}
			restartTimer();
		}

		d.onChange(update);
		update();

		root.querySelector('[data-isl-prev]').addEventListener('click', function () { d.prev(); });
		root.querySelector('[data-isl-next]').addEventListener('click', function () { d.next(); });

		if (toggle) {
			toggle.addEventListener('click', function () {
				userPaused = playing;
				setPlaying(!playing);
			});
		}

		if (jump) {
			jump.addEventListener('submit', function (e) {
				e.preventDefault();
				var input = jump.querySelector('input');
				var v = parseInt(input.value, 10);
				for (var i = 0; i < d.count; i++) {
					if (d.item(i).vol === v) {
						d.go(i);
						input.value = '';
						input.classList.remove('is-bad');
						return;
					}
				}
				input.classList.remove('is-bad');
				void input.offsetWidth;
				input.classList.add('is-bad');
			});
		}

		if (ms > 0 && !reduceMotion) {
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (entries) {
					entries.forEach(function (en) {
						if (en.isIntersecting && !userPaused) { setPlaying(true); }
						if (!en.isIntersecting && playing) { setPlaying(false); }
					});
				}, { threshold: 0.35 }).observe(root);
			} else {
				setPlaying(true);
			}
			root.addEventListener('mouseenter', function () { hovering = true; if (playing) { d.stop(); restartTimer(); } });
			root.addEventListener('mouseleave', function () { hovering = false; if (playing) { d.play(ms); restartTimer(); } });
		} else {
			root.classList.add('is-paused');
			if (toggle) { toggle.hidden = true; }
		}
	}

	function itemFrom(el) {
		if (!el) { return null; }
		return {
			vol: parseInt(el.getAttribute('data-vol'), 10),
			href: el.getAttribute('data-link'),
			embed: el.getAttribute('data-embed'),
			ext: el.getAttribute('data-ext')
		};
	}

	function intervalPlayer(api) {
		var t = null;
		api.play = function (ms) { clearInterval(t); t = setInterval(function () { api.next(); }, ms); };
		api.stop = function () { clearInterval(t); };
		return api;
	}

	/* ---------- Swiper styles: rack, coverflow, cards ---------- */
	function swiperDriver(root, style) {
		var el = root.querySelector('[data-swiper]');
		var slides = el.querySelectorAll('.swiper-slide');
		var loop = style === 'coverflow' && slides.length > 6;
		var opts = {
			speed: reduceMotion ? 0 : 600,
			grabCursor: true,
			keyboard: { enabled: true, onlyInViewport: true },
			a11y: { enabled: true, prevSlideMessage: '이전 호', nextSlideMessage: '다음 호' },
			watchSlidesProgress: true
		};

		if (style === 'rack') {
			var railEl = root.querySelector('[data-rail]');
			var wide = window.matchMedia('(min-width: 900px)');
			var rail = new Swiper(railEl, {
				direction: wide.matches ? 'vertical' : 'horizontal',
				slidesPerView: 'auto',
				spaceBetween: 12,
				freeMode: true,
				mousewheel: { forceToAxis: true },
				watchSlidesProgress: true,
				slideToClickedSlide: true
			});
			var flip = function () { rail.changeDirection(wide.matches ? 'vertical' : 'horizontal'); rail.update(); };
			if (wide.addEventListener) { wide.addEventListener('change', flip); }
			Object.assign(opts, { effect: 'creative', creativeEffect: { prev: { translate: ['-12%', 0, -200], opacity: 0 }, next: { translate: ['12%', 0, -200], opacity: 0 } }, thumbs: { swiper: rail } });
		} else if (style === 'coverflow') {
			Object.assign(opts, {
				effect: 'coverflow',
				loop: loop,
				loopAdditionalSlides: 2,
				centeredSlides: true,
				slidesPerView: 'auto',
				slideToClickedSlide: true,
				coverflowEffect: { rotate: 32, stretch: 0, depth: 160, modifier: 1, scale: 0.92, slideShadows: false }
			});
		} else if (style === 'cards') {
			Object.assign(opts, {
				effect: 'cards',
				cardsEffect: { perSlideOffset: 9, perSlideRotate: 3, rotate: true, slideShadows: false }
			});
		}

		var sw = new Swiper(el, opts);
		function realIndexOf(slide) {
			var r = slide.getAttribute('data-swiper-slide-index');
			return r !== null ? parseInt(r, 10) : Array.prototype.indexOf.call(slides, slide);
		}
		function go(i) { if (loop) { sw.slideToLoop(i); } else { sw.slideTo(i); } }

		// A click on a side cover brings it forward; a click on the front cover opens the reader.
		el.addEventListener('click', function (e) {
			var slide = e.target.closest('.swiper-slide');
			if (slide && !slide.classList.contains('swiper-slide-active')) {
				e.preventDefault();
				e.stopPropagation();
				go(realIndexOf(slide));
			}
		}, true);

		return intervalPlayer({
			count: slides.length,
			index: function () { return loop ? sw.realIndex : sw.activeIndex; },
			go: go,
			next: function () { if (!loop && sw.isEnd) { sw.slideTo(0); } else { sw.slideNext(); } },
			prev: function () { if (!loop && sw.isBeginning) { sw.slideTo(slides.length - 1); } else { sw.slidePrev(); } },
			item: function (i) { return itemFrom(slides[i]); },
			onChange: function (fn) { sw.on('slideChange', fn); }
		});
	}

	/* ---------- Flipbook (StPageFlip) ---------- */
	function flipDriver(root) {
		var book = root.querySelector('[data-book]');
		var pages = book.querySelectorAll('.isl__page');
		var pf = new St.PageFlip(book, {
			width: 420,
			height: 456,
			size: 'stretch',
			minWidth: 160,
			maxWidth: 520,
			minHeight: 174,
			maxHeight: 565,
			showCover: false,
			usePortrait: true,
			maxShadowOpacity: 0.3,
			mobileScrollSupport: true,
			flippingTime: reduceMotion ? 1 : 850
		});
		pf.loadFromHTML(pages);
		var listeners = [];
		var fire = function () { listeners.forEach(function (fn) { fn(); }); };
		pf.on('flip', fire);
		return intervalPlayer({
			count: pages.length,
			index: function () { return pf.getCurrentPageIndex(); },
			go: function (i) { pf.flip(i); },
			next: function () {
				var last = pages.length - (pf.getOrientation() === 'portrait' ? 1 : 2);
				if (pf.getCurrentPageIndex() >= last) { pf.turnToPage(0); fire(); } else { pf.flipNext(); }
			},
			prev: function () { pf.flipPrev(); },
			item: function (i) { return itemFrom(pages[i]); },
			onChange: function (fn) { listeners.push(fn); }
		});
	}

	function init(root) {
		if (!root || root.classList.contains('is-ready') || root.closest('[hidden]')) { return; }
		var style = root.getAttribute('data-style');
		try {
			var driver;
			if (style === 'flipbook') {
				if (typeof St === 'undefined') { return; }
				driver = flipDriver(root);
			} else {
				if (typeof Swiper === 'undefined') { return; }
				driver = swiperDriver(root, style);
			}
			bindTools(root, driver);
			root.classList.add('is-ready');
		} catch (err) {
			root.classList.add('is-fallback');
			if (window.console) { console.error(err); }
		}
	}

	window.NJSlider = { init: init };

	function boot() {
		Array.prototype.forEach.call(document.querySelectorAll('[data-isl]'), init);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
