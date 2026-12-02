/**
 * 내집장만 slideshow — five styles sharing one control bar.
 * Styles: coverflow | cards | reader | filmstrip | flipbook
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function pad(n) { return n < 10 ? '0' + n : String(n); }

	/**
	 * Wire the shared control bar to a style "driver".
	 * driver: { count, index(), go(i), next(), prev(), item(i) -> {vol, href, embed, ext}, onChange(fn), play(), stop() }
	 */
	function bindBar(root, d) {
		var volEl = root.querySelector('[data-isl-vol]');
		var idxEl = root.querySelector('[data-isl-index]');
		var prog = root.querySelector('[data-isl-progress]');
		var read = root.querySelector('[data-isl-read]');
		var toggle = root.querySelector('[data-isl-toggle]');
		var toggleLabel = root.querySelector('[data-isl-toggle-label]');
		var jump = root.querySelector('[data-isl-jump]');
		var playing = false;
		var userPaused = false;

		function update() {
			var i = d.index();
			var it = d.item(i);
			if (!it) { return; }
			if (volEl) { volEl.textContent = 'VOL. ' + it.vol; }
			if (idxEl) { idxEl.textContent = pad(i + 1); }
			if (prog) { prog.style.width = (((i + 1) / d.count) * 100) + '%'; }
			if (read) {
				read.setAttribute('href', it.href);
				read.setAttribute('data-reader', it.embed || '');
				read.setAttribute('data-reader-title', 'VOL. ' + it.vol);
				read.setAttribute('data-reader-link', it.ext || it.href);
			}
		}

		function setPlaying(on) {
			playing = on;
			if (on) { d.play(); } else { d.stop(); }
			root.classList.toggle('is-paused', !on);
			if (toggle) {
				toggle.setAttribute('aria-pressed', on ? 'false' : 'true');
				if (toggleLabel) { toggleLabel.textContent = on ? '자동 넘김 일시정지' : '자동 넘김 재생'; }
			}
		}

		d.onChange(update);
		update();

		var prev = root.querySelector('[data-isl-prev]');
		var next = root.querySelector('[data-isl-next]');
		if (prev) { prev.addEventListener('click', function () { d.prev(); }); }
		if (next) { next.addEventListener('click', function () { d.next(); }); }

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

		// Autoplay only while visible, never with reduced motion.
		var ms = parseInt(root.getAttribute('data-autoplay'), 10) || 0;
		if (ms > 0 && !reduceMotion) {
			if ('IntersectionObserver' in window) {
				new IntersectionObserver(function (entries) {
					entries.forEach(function (en) {
						if (en.isIntersecting && !userPaused) { setPlaying(true); }
						if (!en.isIntersecting && playing) { d.stop(); playing = false; }
					});
				}, { threshold: 0.35 }).observe(root);
			} else {
				setPlaying(true);
			}
			root.addEventListener('mouseenter', function () { if (playing) { d.stop(); } });
			root.addEventListener('mouseleave', function () { if (playing) { d.play(); } });
		} else {
			root.classList.add('is-paused');
			if (toggle) { toggle.hidden = true; }
		}
	}

	/* ---------- Swiper-based styles ---------- */
	function swiperDriver(root, style) {
		var el = root.querySelector('[data-swiper]');
		var slides = el.querySelectorAll('.swiper-slide');
		var ms = parseInt(root.getAttribute('data-autoplay'), 10) || 4000;
		var opts = {
			speed: reduceMotion ? 0 : 650,
			grabCursor: true,
			keyboard: { enabled: true, onlyInViewport: true },
			a11y: { enabled: true, prevSlideMessage: '이전 호', nextSlideMessage: '다음 호' },
			watchSlidesProgress: true,
			autoplay: false
		};
		var loop = style === 'coverflow' && slides.length > 6;
		if (style === 'coverflow') {
			Object.assign(opts, {
				effect: 'coverflow',
				loop: loop,
				loopAdditionalSlides: 2,
				centeredSlides: true,
				slidesPerView: 'auto',
				slideToClickedSlide: true,
				coverflowEffect: { rotate: 0, stretch: 0, depth: 220, modifier: 1, scale: 0.84, slideShadows: false }
			});
		} else if (style === 'cards') {
			Object.assign(opts, {
				effect: 'cards',
				cardsEffect: { perSlideOffset: 7, perSlideRotate: 2.2, rotate: true, slideShadows: false }
			});
		} else if (style === 'reader') {
			var thumbsEl = root.querySelector('[data-thumbs]');
			var thumbs = new Swiper(thumbsEl, {
				slidesPerView: 'auto',
				spaceBetween: 10,
				freeMode: true,
				watchSlidesProgress: true,
				slideToClickedSlide: true
			});
			Object.assign(opts, {
				effect: 'fade',
				fadeEffect: { crossFade: true },
				thumbs: { swiper: thumbs }
			});
		}

		var sw = new Swiper(el, opts);
		function realIndexOf(slide) {
			var r = slide.getAttribute('data-swiper-slide-index');
			return r !== null ? parseInt(r, 10) : Array.prototype.indexOf.call(slides, slide);
		}
		function go(i) { if (loop) { sw.slideToLoop(i); } else { sw.slideTo(i); } }

		// First click on a side cover just brings it to the centre.
		el.addEventListener('click', function (e) {
			var slide = e.target.closest('.swiper-slide');
			if (slide && !slide.classList.contains('swiper-slide-active')) {
				e.preventDefault();
				e.stopPropagation();
				go(realIndexOf(slide));
			}
		}, true);

		var timer = null;
		return {
			count: slides.length,
			index: function () { return loop ? sw.realIndex : sw.activeIndex; },
			go: go,
			next: function () { if (!loop && sw.isEnd) { sw.slideTo(0); } else { sw.slideNext(); } },
			prev: function () { if (!loop && sw.isBeginning) { sw.slideTo(slides.length - 1); } else { sw.slidePrev(); } },
			item: function (i) {
				var s = slides[i];
				if (!s) { return null; }
				var a = s.querySelector('.isl__cover');
				return {
					vol: parseInt(s.getAttribute('data-vol'), 10),
					href: a ? a.getAttribute('href') : '#',
					embed: s.getAttribute('data-embed'),
					ext: s.getAttribute('data-ext')
				};
			},
			onChange: function (fn) { sw.on('slideChange', fn); },
			play: function () {
				clearInterval(timer);
				var self = this;
				timer = setInterval(function () { self.next(); }, ms);
			},
			stop: function () { clearInterval(timer); }
		};
	}

	/* ---------- Flipbook (StPageFlip) ---------- */
	function flipDriver(root) {
		var book = root.querySelector('[data-book]');
		var pages = book.querySelectorAll('.isl__page');
		var ms = parseInt(root.getAttribute('data-autoplay'), 10) || 4000;
		var pf = new St.PageFlip(book, {
			width: 420,
			height: 456,
			size: 'stretch',
			minWidth: 180,
			maxWidth: 520,
			minHeight: 196,
			maxHeight: 565,
			showCover: true,
			usePortrait: true,
			maxShadowOpacity: 0.35,
			mobileScrollSupport: true,
			flippingTime: reduceMotion ? 1 : 900
		});
		pf.loadFromHTML(pages);
		var listeners = [];
		pf.on('flip', function () { listeners.forEach(function (fn) { fn(); }); });
		var timer = null;
		return {
			count: pages.length,
			index: function () { return pf.getCurrentPageIndex(); },
			go: function (i) { pf.flip(i); },
			next: function () {
				if (pf.getCurrentPageIndex() >= pages.length - (pf.getOrientation() === 'portrait' ? 1 : 2)) { pf.turnToPage(0); listeners.forEach(function (fn) { fn(); }); } else { pf.flipNext(); }
			},
			prev: function () { pf.flipPrev(); },
			item: function (i) {
				var p = pages[i];
				return p ? {
					vol: parseInt(p.getAttribute('data-vol'), 10),
					href: p.getAttribute('data-link'),
					embed: p.getAttribute('data-embed'),
					ext: p.getAttribute('data-ext')
				} : null;
			},
			onChange: function (fn) { listeners.push(fn); },
			play: function () {
				clearInterval(timer);
				var self = this;
				timer = setInterval(function () { self.next(); }, ms + 600);
			},
			stop: function () { clearInterval(timer); }
		};
	}

	/* ---------- Filmstrip (pure CSS marquee) ---------- */
	function initFilm(root) {
		var track = root.querySelector('[data-film-track]');
		var btn = root.querySelector('[data-film-toggle]');
		var label = root.querySelector('[data-film-label]');
		function setDuration() {
			var w = track.scrollWidth / 2;
			track.style.setProperty('--film-duration', Math.max(30, Math.round(w / 45)) + 's');
		}
		setDuration();
		window.addEventListener('resize', setDuration);
		if (reduceMotion) { root.classList.add('is-paused'); }
		if (btn) {
			if (reduceMotion) { btn.setAttribute('aria-pressed', 'true'); label.textContent = '재생'; }
			btn.addEventListener('click', function () {
				var paused = root.classList.toggle('is-paused');
				btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
				label.textContent = paused ? '재생' : '일시정지';
				btn.querySelector('svg').outerHTML = paused
					? '<svg class="ico" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>'
					: '<svg class="ico" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>';
			});
		}
	}

	function init(root) {
		var style = root.getAttribute('data-style');
		try {
			if (style === 'filmstrip') { initFilm(root); return; }
			var driver = null;
			if (style === 'flipbook') {
				if (typeof St === 'undefined') { return; }
				driver = flipDriver(root);
			} else {
				if (typeof Swiper === 'undefined') { return; }
				driver = swiperDriver(root, style);
			}
			bindBar(root, driver);
			root.classList.add('is-ready');
		} catch (err) {
			root.classList.add('is-fallback');
			if (window.console) { console.error(err); }
		}
	}

	function boot() {
		Array.prototype.forEach.call(document.querySelectorAll('[data-isl]'), init);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
