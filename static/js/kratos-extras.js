/**
 * Kratos: behaviour that used to be inline <script> blocks in templates.
 * Settings come from the localized `kratosExtras` object (inc/assets.php).
 */
(function ($) {
	'use strict';
	var cfg = window.kratosExtras || {};

	function init() {
		// WeChat-style audio players created by the [wxmusic] shortcode.
		if ($ && $.fn && $.fn.weixinAudio) {
			$('.weixinAudio').weixinAudio({});
		}
		// Scroll-in animations (only loaded when enabled in settings).
		if (typeof window.WOW === 'function') {
			new window.WOW().init();
		}
		if (window.Prism && typeof window.Prism.highlightAll === 'function') {
			window.Prism.highlightAll();
		}
	}

	// Floating table of contents on posts: close button and drag to move.
	function initToc() {
		var toc = document.getElementById('article-index');
		if (!toc) {
			return;
		}
		var close = document.getElementById('category-close');
		if (close) {
			close.addEventListener('click', function (e) {
				e.preventDefault();
				toc.parentNode.removeChild(toc);
			});
		}
		var handle = document.getElementById('article-index-move');
		if (!handle) {
			return;
		}
		var dragging = false;
		handle.addEventListener('mousedown', function () {
			dragging = true;
		});
		document.addEventListener('mousemove', function (e) {
			if (!dragging) {
				return;
			}
			var left = e.clientX - toc.offsetWidth / 2;
			var top = e.clientY;
			if (top >= 0 && top < window.innerHeight - toc.offsetHeight) {
				toc.style.top = top + 'px';
			}
			if (left >= 0 && left < window.innerWidth - toc.offsetWidth) {
				toc.style.left = left + 'px';
			}
			e.preventDefault();
		});
		document.addEventListener('mouseup', function () {
			dragging = false;
		});
	}

	// Change the tab title while the visitor is on another tab.
	function initTitleSwap() {
		if (!cfg.titleAway && !cfg.titleBack) {
			return;
		}
		var original = document.title;
		var timer;
		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				if (cfg.titleAway) {
					clearTimeout(timer);
					document.title = cfg.titleAway;
				}
			} else if (cfg.titleBack) {
				document.title = cfg.titleBack;
				timer = setTimeout(function () {
					document.title = original;
				}, 3000);
			} else {
				document.title = original;
			}
		});
	}

	// Floating words on click.
	function initClickWords() {
		var words = cfg.clickWords || [];
		if (!words.length || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
			return;
		}
		var index = 0;
		document.body.addEventListener('click', function (e) {
			var span = document.createElement('span');
			span.className = 'kratos-click-word';
			span.textContent = words[index];
			index = (index + 1) % words.length;
			span.style.cssText = 'z-index:2147483647;position:absolute;font-weight:bold;color:#ff7bb0;pointer-events:none;' +
				'transition:transform 1.5s ease-out,opacity 1.5s ease-out;left:' + e.pageX + 'px;top:' + (e.pageY - 20) + 'px';
			document.body.appendChild(span);
			window.requestAnimationFrame(function () {
				span.style.transform = 'translateY(-160px)';
				span.style.opacity = '0';
			});
			setTimeout(function () {
				if (span.parentNode) {
					span.parentNode.removeChild(span);
				}
			}, 1600);
		});
	}

	function ready(fn) {
		if (document.readyState !== 'loading') {
			fn();
		} else {
			document.addEventListener('DOMContentLoaded', fn);
		}
	}

	ready(function () {
		init();
		initToc();
		initTitleSwap();
		initClickWords();
	});

	// Re-run per-page setup after PJAX navigation.
	document.addEventListener('pjax:complete', function () {
		init();
		initToc();
	});
	window.kratosInitPage = function () {
		init();
		initToc();
	};
}(window.jQuery));
