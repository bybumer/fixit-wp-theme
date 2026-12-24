/**
 * FIXIT Pro — əsas skript.
 * Heç bir kitabxana (jQuery və s.) tələb etmir.
 */
(function () {
	'use strict';

	var doc = document;

	/* ---------------------------------------------
	   0. Köhnə lövbərlər: #qiymetler → #pricing və s.
	   Ünvanlar ingiliscəyə keçib (inc/url-map.php); köhnə linklər, məktublar
	   və demo saytındakı keçid (fixit.az/#elaqe) yenə lazımi yerə aparsın.
	   --------------------------------------------- */
	var legacyAnchors = { qiymetler: 'pricing', sinaq: 'trial', 'elaqe-form': 'contact-form', elaqe: 'contact', biznes: 'business', ferdi: 'personal' };
	var fixLegacyAnchor = function () {
		var h = '';
		try { h = decodeURIComponent((window.location.hash || '').slice(1)); } catch (e) { return; }
		var to = legacyAnchors[h] || (/^xidmet-\d+$/.test(h) ? 'service-' + h.slice(7) : '');
		var el = to ? doc.getElementById(to) : null;
		if (!el) return;
		try { window.history.replaceState(null, '', '#' + to); } catch (e) {}
		el.scrollIntoView();
	};
	fixLegacyAnchor();
	window.addEventListener('hashchange', fixLegacyAnchor);

	/* ---------------------------------------------
	   1. İşıqlı / qaranlıq rejim
	   --------------------------------------------- */
	var toggle = doc.querySelector('.theme-toggle');

	if (toggle) {
		toggle.addEventListener('click', function () {
			var current = doc.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
			var next = current === 'dark' ? 'light' : 'dark';

			doc.documentElement.setAttribute('data-theme', next);
			try {
				localStorage.setItem('fixit-theme', next);
			} catch (e) {}
		});
	}

	/* ---------------------------------------------
	   2. Mobil menyu
	   --------------------------------------------- */
	var burger = doc.querySelector('.burger');
	var menu = doc.getElementById('mobile-menu');
	var closeBtn = doc.querySelector('.mobile-close');

	function openMenu() {
		if (!menu) return;
		menu.classList.add('is-open');
		menu.setAttribute('aria-hidden', 'false');
		if (burger) burger.setAttribute('aria-expanded', 'true');
		doc.body.style.overflow = 'hidden';
	}

	function closeMenu() {
		if (!menu) return;
		menu.classList.remove('is-open');
		menu.setAttribute('aria-hidden', 'true');
		if (burger) burger.setAttribute('aria-expanded', 'false');
		doc.body.style.overflow = '';
	}

	if (burger) burger.addEventListener('click', openMenu);
	if (closeBtn) closeBtn.addEventListener('click', closeMenu);

	if (menu) {
		menu.addEventListener('click', function (e) {
			if (e.target.closest('a')) closeMenu();
		});
	}

	doc.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeMenu();
	});

	/* ---------------------------------------------
	   3. Başlığın "yapışma" effekti
	   --------------------------------------------- */
	var header = doc.getElementById('site-header');
	var toTop = doc.querySelector('.to-top');

	function onScroll() {
		var y = window.scrollY || window.pageYOffset;

		if (header) header.classList.toggle('is-stuck', y > 8);
		if (toTop) toTop.classList.toggle('is-visible', y > 500);
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	if (toTop) {
		toTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	/* ---------------------------------------------
	   4. Scroll ilə görünmə animasiyası
	   --------------------------------------------- */
	/*
	 * Sadə və etibarlı üsul: hər sürüşmədə elementin ekranda olub-olmadığını
	 * yoxlayırıq. IntersectionObserver-dən fərqli olaraq burada "işə düşmədi"
	 * vəziyyəti mümkün deyil — səhifə hansı vəziyyətdə açılsa da nəticə eynidir.
	 */
	var pending = Array.prototype.slice.call(doc.querySelectorAll('.reveal'));
	var ticking = false;

	pending.forEach(function (el, i) {
		el.style.transitionDelay = Math.min(i % 4, 3) * 70 + 'ms';
	});

	function revealVisible() {
		ticking = false;

		var limit = window.innerHeight * 0.94;

		pending = pending.filter(function (el) {
			var box = el.getBoundingClientRect();

			// Elementin yuxarı kənarı ekrana girib (və ya element ekranı əhatə edir).
			if (box.top < limit && box.bottom > 0) {
				el.classList.add('is-in');
				return false;
			}

			return true;
		});
	}

	function queueReveal() {
		if (ticking || !pending.length) return;
		ticking = true;
		window.requestAnimationFrame(revealVisible);
	}

	window.addEventListener('scroll', queueReveal, { passive: true });
	window.addEventListener('resize', queueReveal, { passive: true });
	window.addEventListener('load', revealVisible);
	revealVisible();

	// Son təhlükəsizlik qatı: şəkillər gec yüklənib düzülüş sürüşərsə.
	setTimeout(revealVisible, 800);

	/* ---------------------------------------------
	   5. Formdan sonra bildirişə sürüşmə
	   --------------------------------------------- */
	if (window.location.search.indexOf('fixit_msg=') !== -1) {
		var alertBox = doc.querySelector('.alert');
		if (alertBox) {
			setTimeout(function () {
				alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
			}, 200);
		}
	}

	/* ---------------------------------------------
	   6. Ekran görüntüləri — şəkil böyüdücü
	   --------------------------------------------- */
	var galleries = doc.querySelectorAll('[data-lightbox]');

	if (galleries.length) {
		var lb = doc.createElement('div');
		lb.className = 'lightbox';
		lb.setAttribute('role', 'dialog');
		lb.setAttribute('aria-modal', 'true');
		lb.innerHTML =
			'<button type="button" class="lightbox__close" aria-label="Bağla">&times;</button>' +
			'<button type="button" class="lightbox__prev" aria-label="Əvvəlki">&#8249;</button>' +
			'<img alt="">' +
			'<button type="button" class="lightbox__next" aria-label="Növbəti">&#8250;</button>' +
			'<div class="lightbox__cap"></div>';
		doc.body.appendChild(lb);

		var lbImg = lb.querySelector('img');
		var lbCap = lb.querySelector('.lightbox__cap');
		var items = [];
		var current = 0;

		function show(i) {
			current = (i + items.length) % items.length;
			lbImg.src = items[current].href;
			lbCap.textContent = items[current].getAttribute('data-caption') || '';
			lb.querySelector('.lightbox__prev').style.display = items.length > 1 ? '' : 'none';
			lb.querySelector('.lightbox__next').style.display = items.length > 1 ? '' : 'none';
		}

		function open(list, i) {
			items = list;
			show(i);
			lb.classList.add('is-open');
			doc.body.style.overflow = 'hidden';
		}

		function close() {
			lb.classList.remove('is-open');
			lbImg.src = '';
			doc.body.style.overflow = '';
		}

		Array.prototype.forEach.call(galleries, function (g) {
			var links = Array.prototype.slice.call(g.querySelectorAll('a[href]'));
			links.forEach(function (a, i) {
				a.addEventListener('click', function (e) {
					e.preventDefault();
					open(links, i);
				});
			});
		});

		lb.addEventListener('click', function (e) {
			if (e.target === lb || e.target.classList.contains('lightbox__close')) close();
			if (e.target.classList.contains('lightbox__prev')) show(current - 1);
			if (e.target.classList.contains('lightbox__next')) show(current + 1);
		});

		doc.addEventListener('keydown', function (e) {
			if (!lb.classList.contains('is-open')) return;
			if (e.key === 'Escape') close();
			if (e.key === 'ArrowLeft') show(current - 1);
			if (e.key === 'ArrowRight') show(current + 1);
		});
	}

	/* ---------------------------------------------
	   6a. Ana səhifənin slaydı (məhsullar)
	   --------------------------------------------- */
	var slider = doc.querySelector('[data-hero-slider]');

	if (slider) {
		var slides = slider.querySelectorAll('.hero-slide');
		var dots = slider.querySelectorAll('[data-slide-to]');
		var at = 0;
		var timer = null;
		var paused = false;
		var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var showSlide = function (i) {
			at = (i + slides.length) % slides.length;
			Array.prototype.forEach.call(slides, function (s, k) {
				var on = k === at;
				s.classList.toggle('is-active', on);
				// Gizli slaydın düymələrinə Tab ilə düşülməsin.
				if (on) {
					s.removeAttribute('inert');
					s.removeAttribute('aria-hidden');
				} else {
					s.setAttribute('inert', '');
					s.setAttribute('aria-hidden', 'true');
				}
			});
			Array.prototype.forEach.call(dots, function (d, k) {
				d.setAttribute('aria-current', k === at ? 'true' : 'false');
			});
		};

		// Avtomatik keçid: siçan üstündə və ya klaviatura içindədirsə dayanır.
		var schedule = function () {
			clearTimeout(timer);
			if (still || paused || doc.hidden || slides.length < 2) return;
			timer = setTimeout(function () {
				showSlide(at + 1);
				schedule();
			}, 7000);
		};

		var go = function (i) {
			showSlide(i);
			schedule();
		};

		slider.addEventListener('click', function (e) {
			var t = e.target.closest ? e.target.closest('[data-slide-to],[data-slide-prev],[data-slide-next]') : null;
			if (!t) return;
			if (t.hasAttribute('data-slide-prev')) go(at - 1);
			else if (t.hasAttribute('data-slide-next')) go(at + 1);
			else go(parseInt(t.getAttribute('data-slide-to'), 10) || 0);
		});

		slider.addEventListener('mouseenter', function () { paused = true; clearTimeout(timer); });
		slider.addEventListener('mouseleave', function () { paused = false; schedule(); });
		slider.addEventListener('focusin', function () { paused = true; clearTimeout(timer); });
		slider.addEventListener('focusout', function () { paused = false; schedule(); });
		doc.addEventListener('visibilitychange', schedule);

		// Telefonda barmaqla sürüşdürmək.
		var startX = null;
		slider.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
		slider.addEventListener('touchend', function (e) {
			if (startX === null) return;
			var dx = e.changedTouches[0].clientX - startX;
			startX = null;
			if (Math.abs(dx) > 45) go(at + (dx < 0 ? 1 : -1));
		});

		schedule();
	}

	/* ---------------------------------------------
	   6b. Fixit Remote yüklənməsi: sonra nə etməli
	   --------------------------------------------- */
	var dlHelp = doc.getElementById('dl-help');

	if (dlHelp) {
		var phone = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent) && !/Windows/i.test(navigator.userAgent);
		var lastFocus = null;

		var openHelp = function (view) {
			Array.prototype.forEach.call(dlHelp.querySelectorAll('[data-dl-view]'), function (v) {
				v.hidden = v.getAttribute('data-dl-view') !== view;
			});
			lastFocus = doc.activeElement;
			dlHelp.hidden = false;
			var close = dlHelp.querySelector('[data-dl-close]');
			if (close) close.focus();
		};

		var closeHelp = function () {
			dlHelp.hidden = true;
			if (lastFocus && lastFocus.focus) lastFocus.focus();
		};

		doc.addEventListener('click', function (e) {
			var a = e.target.closest ? e.target.closest('[data-remote-download]') : null;
			if (!a) return;

			// Telefonda yükləmənin mənası yoxdur: kompüterdə açılacaq ünvan.
			if (phone) {
				e.preventDefault();
				openHelp('mobile');
				return;
			}

			// Yükləmə öz yolu ilə gedir (səhifə yerində qalır), kömək üstə açılır.
			setTimeout(function () { openHelp('desktop'); }, 400);
		});

		dlHelp.addEventListener('click', function (e) {
			if (e.target === dlHelp || (e.target.closest && e.target.closest('[data-dl-close]'))) closeHelp();

			var copy = e.target.closest ? e.target.closest('[data-dl-copy]') : null;
			if (copy && navigator.clipboard) {
				navigator.clipboard.writeText(copy.getAttribute('data-dl-copy')).then(function () {
					copy.textContent = copy.getAttribute('data-copied');
				}).catch(function () {});
			}
		});

		doc.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !dlHelp.hidden) closeHelp();
		});
	}

	/* ---------------------------------------------
	   7. Dil: seçim yadda qalır, ilk ziyarətdə ölkəyə görə təklif
	   --------------------------------------------- */
	var L = window.fixitLang;

	if (L && L.cookie) {
		// İstifadəçi dili özü seçdi — seçimi bir il saxlayırıq.
		doc.addEventListener('click', function (e) {
			var a = e.target.closest ? e.target.closest('.lang-switch a') : null;
			if (!a || !a.dataset.lang) return;
			setLangCookie(a.dataset.lang);
		});

		/*
		 * İlk ziyarət: kuki yoxdursa və ünvanda dil göstərilməyibsə,
		 * ölkəyə görə uyğun dili soruşuruq. Yoxlama brauzerdə aparılır —
		 * səhifə keşi pozulmur. Axtarış robotları (Google JavaScript-i
		 * icra edir) yönləndirilmir: hər dili öz ünvanından indeksləyirlər.
		 */
		if (!hasLangCookie() && L.current === L.default && location.search.indexOf('nolang') === -1 && !isBot()) {
			try {
				fetch(L.api, { credentials: 'omit' })
					.then(function (r) { return r.json(); })
					.then(function (d) {
						var s = d && d.suggested;
						if (!s || !L.urls[s]) return;
						setLangCookie(s);
						if (s !== L.current) location.replace(L.urls[s]);
					})
					.catch(function () {});
			} catch (e) {}
		}
	}

	/* ---------------------------------------------
	   8. Fixit Remote: versiya yazısı həmişə ən sonuncu
	   Səhifə serverin keşində günlərlə qala bilər — yazı açılışda təzələnir.
	   --------------------------------------------- */
	var RV = window.fixitRemote;
	var rvEls = doc.querySelectorAll('[data-remote-version]');

	if (RV && RV.api && rvEls.length && window.fetch) {
		// 5 dəqiqəlik addım: ünvan dəyişir ki, aradakı keş köhnə cavab verməsin.
		var bucket = Math.floor(Date.now() / 300000);
		fetch(RV.api + (RV.api.indexOf('?') === -1 ? '?' : '&') + 't=' + bucket, { credentials: 'omit' })
			.then(function (r) { return r.ok ? r.json() : null; })
			.then(function (d) {
				if (!d || !d.version) return;
				var lang = doc.documentElement.lang || 'az';
				var size = '';
				if (d.size) {
					try {
						size = (d.size / 1048576).toLocaleString(lang, { maximumFractionDigits: 1 }) + ' MB';
					} catch (e) {
						size = (Math.round(d.size / 104857.6) / 10) + ' MB';
					}
				}
				Array.prototype.forEach.call(rvEls, function (el) {
					var text = (el.getAttribute('data-tpl') || '{v}').replace('{v}', d.version).replace('{s}', size);
					el.textContent = size ? text : text.replace(/\s*·\s*$/, '');
					el.hidden = false;
				});
			})
			.catch(function () {});
	}

	/* ---------------------------------------------
	   9. Fixit Remote: paket, aylıq / illik seçimi və qiymət kalkulyatoru
	   Seçilmiş paket bölmənin data-package atributundadır.
	   Hesab inc/remote-pricing.php → fixit_pricing_quote() ilə eynidir:
	   hər pillə üçün «pillə + 10-luq əlavələr» hesablanır, ən ucuzu seçilir.
	   Aylıq = cihaz × qiymət; illik = aylıq × data-months.
	   Valyuta: qiymətlər AZN-dədir ([data-azn]); USD / RUB seçiləndə
	   AMB məzənnəsi ilə (/wp-json/fixit/v1/rates) brauzerdə çevrilir.
	   --------------------------------------------- */
	var priceSection = doc.querySelector('.price-section');
	var billToggle = priceSection ? priceSection.querySelector('.bill-toggle') : null;
	var pkgToggle = priceSection ? priceSection.querySelector('.pkg-toggle') : null;
	var curToggle = priceSection ? priceSection.querySelector('.cur-toggle') : null;
	var fxNote = priceSection ? priceSection.querySelector('.price-fx') : null;
	var calc = doc.querySelector('[data-price-calc]');
	var renderCalc = null;
	var currency = 'AZN';
	var fx = null;

	// Ayırıcılar serverdən gəlir (fixit_pricing_separators): PHP ilə eyni format.
	var sep = ['.', ','];
	try { sep = JSON.parse((priceSection && priceSection.getAttribute('data-sep')) || '[".", ","]'); } catch (e) {}

	var fmtNum = function (v, decimals) {
		var parts = v.toFixed(decimals).split('.');
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, sep[1]);
		return parts.join(sep[0]);
	};

	// AZN məbləği seçilmiş valyutada. Çevrilmiş məbləğ «≈» ilə: təxminidir.
	var money = function (azn) {
		if (currency === 'AZN' || !fx || !fx.rates[currency]) {
			var whole = Math.abs(azn - Math.round(azn)) < 0.005;
			return fmtNum(whole ? Math.round(azn) : azn, whole ? 0 : 2) + '\u00a0AZN';
		}
		var v = azn / fx.rates[currency];
		var d = (currency === 'RUB' || v >= 1000) ? 0 : 2;
		return '\u2248\u00a0' + fmtNum(d ? v : Math.round(v), d) + '\u00a0' + currency;
	};

	var paintMoney = function () {
		priceSection.querySelectorAll('[data-azn]').forEach(function (el) {
			el.textContent = money(parseFloat(el.getAttribute('data-azn')) || 0);
		});
		if (fxNote) {
			if (currency === 'AZN' || !fx) {
				fxNote.hidden = true;
			} else {
				var r = fx.rates[currency];
				fxNote.textContent = (fxNote.getAttribute('data-tpl') || '')
					.split('{cur}').join(currency)
					.replace('{date}', fx.date)
					.replace('{rate}', fmtNum(r, r < 1 ? 4 : 2));
				fxNote.hidden = false;
			}
		}
		if (renderCalc) renderCalc();
	};

	var fxFailed = function () {
		if (!fxNote) return;
		fxNote.textContent = fxNote.getAttribute('data-fail') || '';
		fxNote.hidden = false;
	};

	var billing = function () {
		return priceSection && priceSection.getAttribute('data-billing') === 'year' ? 'year' : 'month';
	};

	// Düymələr bölmənin atributunu dəyişir, görünən qiyməti CSS seçir.
	var bindToggle = function (box, name, attribute) {
		if (!box) return;
		var buttons = box.querySelectorAll('[' + name + ']');
		box.hidden = false;
		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				priceSection.setAttribute(attribute, btn.getAttribute(name));
				buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
				if (renderCalc) renderCalc();
			});
		});
	};
	bindToggle(billToggle, 'data-bill-set', 'data-billing');
	bindToggle(pkgToggle, 'data-pkg-set', 'data-package');

	if (calc) {
		var tiers = [];
		var names = {};
		try {
			tiers = JSON.parse(calc.getAttribute('data-tiers') || '[]');
			names = JSON.parse(calc.getAttribute('data-names') || '{}');
		} catch (e) {}

		var step = parseInt(calc.getAttribute('data-step'), 10) || 10;
		var months = parseInt(calc.getAttribute('data-months'), 10) || 12;
		var range = calc.querySelector('input[type=range]');
		var num = calc.querySelector('input[type=number]');
		var outTier = calc.querySelector('[data-calc="tier"]');
		var outBig = calc.querySelector('[data-calc="big"]');
		var outAlt = calc.querySelector('[data-calc="alt"]');
		var attr = function (n) { return calc.getAttribute('data-' + n) || ''; };

		var quote = function (n, pkg) {
			var best = null;
			if (!tiers.length || n > tiers[tiers.length - 1].max) return null;
			tiers.forEach(function (t) {
				var extra = Math.max(0, Math.ceil((n - t.max) / step) * step);
				var month = Math.round((t.max + extra) * t.prices[pkg].price * 100) / 100;
				if (!best || month < best.month) best = { tier: t, extra: extra, month: month };
			});
			best.year = Math.round(best.month * months * 100) / 100;
			return best;
		};

		var current = function () {
			return Math.max(1, Math.min(100000, parseInt(num.value, 10) || 1));
		};

		renderCalc = function () {
			var n = current();
			var pkg = priceSection.getAttribute('data-package');
			var q = quote(n, pkg);
			if (!q) {
				outTier.textContent = attr('tpl-custom-title');
				outBig.textContent = '';
				outAlt.textContent = attr('tpl-custom').replace('{n}', n);
				return;
			}
			var extra = q.extra ? attr('tpl-extra').replace('{extra}', q.extra) : '';
			outTier.textContent = attr('tpl-tier').replace('{package}', names[pkg] || pkg).replace('{max}', q.tier.max).replace('{extra}', extra);

			var year = billing() === 'year';
			outBig.textContent = '';
			var b = doc.createElement('b');
			b.textContent = money(year ? q.year : q.month);
			var small = doc.createElement('small');
			small.textContent = attr(year ? 'per-year' : 'per-month');
			outBig.appendChild(b);
			outBig.appendChild(small);
			outAlt.textContent = year
				? attr('tpl-alt-month').replace('{v}', money(q.month))
				: attr('tpl-alt-year').replace('{v}', money(q.year));
		};

		if (range && num && outTier && outBig && outAlt) {
			range.addEventListener('input', function () { num.value = range.value; renderCalc(); });
			num.addEventListener('input', function () {
				if (parseInt(num.value, 10) <= parseInt(range.max, 10)) range.value = num.value;
				renderCalc();
			});
			renderCalc();
		} else {
			renderCalc = null;
		}
	}

	if (curToggle) {
		var curButtons = Array.prototype.slice.call(curToggle.querySelectorAll('[data-cur-set]'));
		var setCurrency = function (code) {
			var apply = function () {
				currency = code;
				curButtons.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-cur-set') === code ? 'true' : 'false'); });
				try { window.localStorage.setItem('fixit-cur', code); } catch (e) {}
				paintMoney();
			};
			if (code === 'AZN' || fx) { apply(); return; }
			var url = priceSection.getAttribute('data-rates');
			if (!url || !window.fetch) { fxFailed(); return; }
			fetch(url, { credentials: 'omit' })
				.then(function (r) { return r.ok ? r.json() : null; })
				.then(function (d) {
					if (d && d.rates && d.rates[code]) { fx = d; apply(); } else { fxFailed(); }
				})
				.catch(fxFailed);
		};

		curToggle.hidden = false;
		curButtons.forEach(function (btn) {
			btn.addEventListener('click', function () { setCurrency(btn.getAttribute('data-cur-set')); });
		});

		// Ziyarətçinin əvvəlki seçimi (yalnız bu brauzerdə).
		var savedCur = null;
		try { savedCur = window.localStorage.getItem('fixit-cur'); } catch (e) {}
		if (savedCur && savedCur !== 'AZN' && curButtons.some(function (b) { return b.getAttribute('data-cur-set') === savedCur; })) {
			setCurrency(savedCur);
		}
	}

	/* ---------------------------------------------
	   10. Xəritə: yalnız «Xəritəni göstər» basılanda yüklənir
	   --------------------------------------------- */
	doc.addEventListener('click', function (e) {
		var btn = e.target.closest ? e.target.closest('[data-map-load]') : null;
		if (!btn) return;
		var wrap = btn.closest('[data-map-src]');
		if (!wrap) return;

		var frame = doc.createElement('iframe');
		frame.src = wrap.getAttribute('data-map-src');
		frame.title = wrap.getAttribute('data-map-title') || '';
		frame.loading = 'lazy';
		frame.referrerPolicy = 'no-referrer-when-downgrade';
		frame.allowFullscreen = true;
		wrap.replaceChild(frame, btn);
	});

	function isBot() {
		try {
			return new RegExp(L.bots || 'bot', 'i').test(navigator.userAgent || '');
		} catch (e) {
			return false;
		}
	}

	function hasLangCookie() {
		return doc.cookie.indexOf(L.cookie + '=') !== -1;
	}

	function setLangCookie(code) {
		try {
			doc.cookie = L.cookie + '=' + code + ';path=/;max-age=31536000;samesite=lax';
		} catch (e) {}
	}
})();
