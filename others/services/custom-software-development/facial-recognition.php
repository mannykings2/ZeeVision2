<!doctype html>
<html lang="en-US">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<title>Custom Software Development &#8211; TechXen</title>
	<meta name='robots' content='max-image-preview:large'>
	<style>
		img:is([sizes="auto" i], [sizes^="auto," i]) {
			contain-intrinsic-size: 3000px 1500px
		}
	</style>
	<link rel='dns-prefetch' href='//fonts.googleapis.com'>
	<link rel="alternate" type="application/rss+xml" title="TechXen &raquo; Feed" href="../../feed/index.htm">
	<link rel="alternate" type="application/rss+xml" title="TechXen &raquo; Comments Feed" href="../../comments/feed/index.htm">
	<script type="text/javascript">
		/* <![CDATA[ */
		window._wpemojiSettings = {
			"baseUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/72x72\/",
			"ext": ".png",
			"svgUrl": "https:\/\/s.w.org\/images\/core\/emoji\/16.0.1\/svg\/",
			"svgExt": ".svg",
			"source": {
				"concatemoji": "https:\/\/techxen.fleexstudio.com\/wp-includes\/js\/wp-emoji-release.min.js?ver=6.8.2"
			}
		};
		/*! This file is auto-generated */
		! function(s, n) {
			var o, i, e;

			function c(e) {
				try {
					var t = {
						supportTests: e,
						timestamp: (new Date).valueOf()
					};
					sessionStorage.setItem(o, JSON.stringify(t))
				} catch (e) {}
			}

			function p(e, t, n) {
				e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0);
				var t = new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data),
					a = (e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(n, 0, 0), new Uint32Array(e.getImageData(0, 0, e.canvas.width, e.canvas.height).data));
				return t.every(function(e, t) {
					return e === a[t]
				})
			}

			function u(e, t) {
				e.clearRect(0, 0, e.canvas.width, e.canvas.height), e.fillText(t, 0, 0);
				for (var n = e.getImageData(16, 16, 1, 1), a = 0; a < n.data.length; a++)
					if (0 !== n.data[a]) return !1;
				return !0
			}

			function f(e, t, n, a) {
				switch (t) {
					case "flag":
						return n(e, "\ud83c\udff3\ufe0f\u200d\u26a7\ufe0f", "\ud83c\udff3\ufe0f\u200b\u26a7\ufe0f") ? !1 : !n(e, "\ud83c\udde8\ud83c\uddf6", "\ud83c\udde8\u200b\ud83c\uddf6") && !n(e, "\ud83c\udff4\udb40\udc67\udb40\udc62\udb40\udc65\udb40\udc6e\udb40\udc67\udb40\udc7f", "\ud83c\udff4\u200b\udb40\udc67\u200b\udb40\udc62\u200b\udb40\udc65\u200b\udb40\udc6e\u200b\udb40\udc67\u200b\udb40\udc7f");
					case "emoji":
						return !a(e, "\ud83e\udedf")
				}
				return !1
			}

			function g(e, t, n, a) {
				var r = "undefined" != typeof WorkerGlobalScope && self instanceof WorkerGlobalScope ? new OffscreenCanvas(300, 150) : s.createElement("canvas"),
					o = r.getContext("2d", {
						willReadFrequently: !0
					}),
					i = (o.textBaseline = "top", o.font = "600 32px Arial", {});
				return e.forEach(function(e) {
					i[e] = t(o, e, n, a)
				}), i
			}

			function t(e) {
				var t = s.createElement("script");
				t.src = e, t.defer = !0, s.head.appendChild(t)
			}
			"undefined" != typeof Promise && (o = "wpEmojiSettingsSupports", i = ["flag", "emoji"], n.supports = {
				everything: !0,
				everythingExceptFlag: !0
			}, e = new Promise(function(e) {
				s.addEventListener("DOMContentLoaded", e, {
					once: !0
				})
			}), new Promise(function(t) {
				var n = function() {
					try {
						var e = JSON.parse(sessionStorage.getItem(o));
						if ("object" == typeof e && "number" == typeof e.timestamp && (new Date).valueOf() < e.timestamp + 604800 && "object" == typeof e.supportTests) return e.supportTests
					} catch (e) {}
					return null
				}();
				if (!n) {
					if ("undefined" != typeof Worker && "undefined" != typeof OffscreenCanvas && "undefined" != typeof URL && URL.createObjectURL && "undefined" != typeof Blob) try {
						var e = "postMessage(" + g.toString() + "(" + [JSON.stringify(i), f.toString(), p.toString(), u.toString()].join(",") + "));",
							a = new Blob([e], {
								type: "text/javascript"
							}),
							r = new Worker(URL.createObjectURL(a), {
								name: "wpTestEmojiSupports"
							});
						return void(r.onmessage = function(e) {
							c(n = e.data), r.terminate(), t(n)
						})
					} catch (e) {}
					c(n = g(i, f, p, u))
				}
				t(n)
			}).then(function(e) {
				for (var t in e) n.supports[t] = e[t], n.supports.everything = n.supports.everything && n.supports[t], "flag" !== t && (n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && n.supports[t]);
				n.supports.everythingExceptFlag = n.supports.everythingExceptFlag && !n.supports.flag, n.DOMReady = !1, n.readyCallback = function() {
					n.DOMReady = !0
				}
			}).then(function() {
				return e
			}).then(function() {
				var e;
				n.supports.everything || (n.readyCallback(), (e = n.source || {}).concatemoji ? t(e.concatemoji) : e.wpemoji && e.twemoji && (t(e.twemoji), t(e.wpemoji)))
			}))
		}((window, document), window._wpemojiSettings);
		/* ]]> */
	</script>
	<link rel='stylesheet' id='vl-core-plugin-css-css' href='https://techxen.fleexstudio.com/wp-content/plugins/vl-core/assets/css/vl-plugin-core.css?ver=1.0' type='text/css' media='all'>
	<style id='wp-emoji-styles-inline-css' type='text/css'>
		img.wp-smiley,
		img.emoji {
			display: inline !important;
			border: none !important;
			box-shadow: none !important;
			height: 1em !important;
			width: 1em !important;
			margin: 0 0.07em !important;
			vertical-align: -0.1em !important;
			background: none !important;
			padding: 0 !important;
		}
	</style>
	<style id='classic-theme-styles-inline-css' type='text/css'>
		/*! This file is auto-generated */
		.wp-block-button__link {
			color: #fff;
			background-color: #32373c;
			border-radius: 9999px;
			box-shadow: none;
			text-decoration: none;
			padding: calc(.667em + 2px) calc(1.333em + 2px);
			font-size: 1.125em
		}

		.wp-block-file__button {
			background: #32373c;
			color: #fff;
			text-decoration: none
		}
	</style>
	<style id='global-styles-inline-css' type='text/css'>
		:root {
			--wp--preset--aspect-ratio--square: 1;
			--wp--preset--aspect-ratio--4-3: 4/3;
			--wp--preset--aspect-ratio--3-4: 3/4;
			--wp--preset--aspect-ratio--3-2: 3/2;
			--wp--preset--aspect-ratio--2-3: 2/3;
			--wp--preset--aspect-ratio--16-9: 16/9;
			--wp--preset--aspect-ratio--9-16: 9/16;
			--wp--preset--color--black: #000000;
			--wp--preset--color--cyan-bluish-gray: #abb8c3;
			--wp--preset--color--white: #ffffff;
			--wp--preset--color--pale-pink: #f78da7;
			--wp--preset--color--vivid-red: #cf2e2e;
			--wp--preset--color--luminous-vivid-orange: #ff6900;
			--wp--preset--color--luminous-vivid-amber: #fcb900;
			--wp--preset--color--light-green-cyan: #7bdcb5;
			--wp--preset--color--vivid-green-cyan: #00d084;
			--wp--preset--color--pale-cyan-blue: #8ed1fc;
			--wp--preset--color--vivid-cyan-blue: #0693e3;
			--wp--preset--color--vivid-purple: #9b51e0;
			--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgba(6, 147, 227, 1) 0%, rgb(155, 81, 224) 100%);
			--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
			--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgba(252, 185, 0, 1) 0%, rgba(255, 105, 0, 1) 100%);
			--wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgba(255, 105, 0, 1) 0%, rgb(207, 46, 46) 100%);
			--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
			--wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
			--wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
			--wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
			--wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
			--wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
			--wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
			--wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
			--wp--preset--font-size--small: 13px;
			--wp--preset--font-size--medium: 20px;
			--wp--preset--font-size--large: 36px;
			--wp--preset--font-size--x-large: 42px;
			--wp--preset--spacing--20: 0.44rem;
			--wp--preset--spacing--30: 0.67rem;
			--wp--preset--spacing--40: 1rem;
			--wp--preset--spacing--50: 1.5rem;
			--wp--preset--spacing--60: 2.25rem;
			--wp--preset--spacing--70: 3.38rem;
			--wp--preset--spacing--80: 5.06rem;
			--wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
			--wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
			--wp--preset--shadow--outlined: 6px 6px 0px -3px rgba(255, 255, 255, 1), 6px 6px rgba(0, 0, 0, 1);
			--wp--preset--shadow--crisp: 6px 6px 0px rgba(0, 0, 0, 1);
		}

		:where(.is-layout-flex) {
			gap: 0.5em;
		}

		:where(.is-layout-grid) {
			gap: 0.5em;
		}

		body .is-layout-flex {
			display: flex;
		}

		.is-layout-flex {
			flex-wrap: wrap;
			align-items: center;
		}

		.is-layout-flex> :is(*, div) {
			margin: 0;
		}

		body .is-layout-grid {
			display: grid;
		}

		.is-layout-grid> :is(*, div) {
			margin: 0;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		.has-black-color {
			color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-color {
			color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-color {
			color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-color {
			color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-color {
			color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-color {
			color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-color {
			color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-color {
			color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-color {
			color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-color {
			color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-color {
			color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-color {
			color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-background-color {
			background-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-background-color {
			background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-background-color {
			background-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-background-color {
			background-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-background-color {
			background-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-background-color {
			background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-background-color {
			background-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-background-color {
			background-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-background-color {
			background-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-background-color {
			background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-background-color {
			background-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-black-border-color {
			border-color: var(--wp--preset--color--black) !important;
		}

		.has-cyan-bluish-gray-border-color {
			border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
		}

		.has-white-border-color {
			border-color: var(--wp--preset--color--white) !important;
		}

		.has-pale-pink-border-color {
			border-color: var(--wp--preset--color--pale-pink) !important;
		}

		.has-vivid-red-border-color {
			border-color: var(--wp--preset--color--vivid-red) !important;
		}

		.has-luminous-vivid-orange-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-amber-border-color {
			border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
		}

		.has-light-green-cyan-border-color {
			border-color: var(--wp--preset--color--light-green-cyan) !important;
		}

		.has-vivid-green-cyan-border-color {
			border-color: var(--wp--preset--color--vivid-green-cyan) !important;
		}

		.has-pale-cyan-blue-border-color {
			border-color: var(--wp--preset--color--pale-cyan-blue) !important;
		}

		.has-vivid-cyan-blue-border-color {
			border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
		}

		.has-vivid-purple-border-color {
			border-color: var(--wp--preset--color--vivid-purple) !important;
		}

		.has-vivid-cyan-blue-to-vivid-purple-gradient-background {
			background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
		}

		.has-light-green-cyan-to-vivid-green-cyan-gradient-background {
			background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
		}

		.has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
		}

		.has-luminous-vivid-orange-to-vivid-red-gradient-background {
			background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
		}

		.has-very-light-gray-to-cyan-bluish-gray-gradient-background {
			background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
		}

		.has-cool-to-warm-spectrum-gradient-background {
			background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
		}

		.has-blush-light-purple-gradient-background {
			background: var(--wp--preset--gradient--blush-light-purple) !important;
		}

		.has-blush-bordeaux-gradient-background {
			background: var(--wp--preset--gradient--blush-bordeaux) !important;
		}

		.has-luminous-dusk-gradient-background {
			background: var(--wp--preset--gradient--luminous-dusk) !important;
		}

		.has-pale-ocean-gradient-background {
			background: var(--wp--preset--gradient--pale-ocean) !important;
		}

		.has-electric-grass-gradient-background {
			background: var(--wp--preset--gradient--electric-grass) !important;
		}

		.has-midnight-gradient-background {
			background: var(--wp--preset--gradient--midnight) !important;
		}

		.has-small-font-size {
			font-size: var(--wp--preset--font-size--small) !important;
		}

		.has-medium-font-size {
			font-size: var(--wp--preset--font-size--medium) !important;
		}

		.has-large-font-size {
			font-size: var(--wp--preset--font-size--large) !important;
		}

		.has-x-large-font-size {
			font-size: var(--wp--preset--font-size--x-large) !important;
		}

		:where(.wp-block-post-template.is-layout-flex) {
			gap: 1.25em;
		}

		:where(.wp-block-post-template.is-layout-grid) {
			gap: 1.25em;
		}

		:where(.wp-block-columns.is-layout-flex) {
			gap: 2em;
		}

		:where(.wp-block-columns.is-layout-grid) {
			gap: 2em;
		}

		:root :where(.wp-block-pullquote) {
			font-size: 1.5em;
			line-height: 1.6;
		}
	</style>
	<link rel='stylesheet' id='contact-form-7-css' href='https://techxen.fleexstudio.com/wp-content/plugins/contact-form-7/includes/css/styles.css?ver=6.1' type='text/css' media='all'>
	<link rel='stylesheet' id='techxen-custom-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/techxen-custom.css?ver=6.8.2' type='text/css' media='all'>
	<style id='techxen-custom-inline-css' type='text/css'>
		html:root {
			--vl-core-body-color-1: #676879;
			--vl-core-color-1: #0D0E10;
			--vl-core-color-2: #0e38b1;
			--vl-core-color-3: #95999D;
			--vl-core-white-color-1: #ffffff;
			--vl-core-bg-color-1: #0e38b1;
			--vl-core-bg-color-2: #e7eaf3;
			--vl-core-bg-color-3: #f8f9fa;
			--vl-core-bg-color-4: #f8f9fa;
			--vl-core-white-bg: #ffffff;
			--vl-core-bg-black-color: #0D0E10;
			--vl-core-border-1: #d6d6d6;
			--vl-core-border-2: #949494;
			--vl-core-border-3: #E0E2E3;
			--vl-core-border-4: #d1d1d1;
			--vl-core-border-5: #0e38b1;
			--vl-core-input-bg-1: #f8f9fa;
			--vl-core-preloader-bg: #000000;
			--vl-core-preloader-line-1: #ffffff;
			--vl-core-preloader-line-2: #0D0E10;
			--vl-core-back-btn-color-1: #0e38b1;
			--vl-core-back-btn-color-2: #0e38b1;
		}
	</style>
	<link rel='stylesheet' id='techxen-fonts-css' href='../../css2?family=Figtree%3Aital%2Cwght%400%2C400%3B0%2C500%3B0%2C600%3B0%2C700%3B1%2C400&#038;display=swap&#038;ver=1.0.0' type='text/css' media='all'>
	<link rel='stylesheet' id='bootstrap-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/bootstrap.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='aos-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css//theme-css/aos.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='magnific-popup-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/magnific-popup.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='font-awesome-pro-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/font-awesome-pro.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='slick-slider-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css//theme-css/slick-slider.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='owl-carousel-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/owl.carousel.min.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='swipercss-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css//theme-css/swiper-bundle.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='mobile-menu-css-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/mobile-menu.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='nice-select-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/nice-select.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='spacing-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/spacing.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='techxen-unit-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css/techxen-unit.css?ver=1754598419' type='text/css' media='all'>
	<link rel='stylesheet' id='techxen-core-css' href='../../wp-content/themes/techxen/assets/css/techxen-core-11.css?ver=1754598419' type='text/css' media='all'>
	<link rel='stylesheet' id='techxen-theme-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/css//theme-css/techxen-theme.css?ver=1754598419' type='text/css' media='all'>
	<link rel='stylesheet' id='techxen-style-css' href='https://techxen.fleexstudio.com/wp-content/themes/techxen/style.css?ver=6.8.2' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-frontend-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/frontend.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-post-11-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/css/post-11.css?ver=1753338558' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-image-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-image.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-heading-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-heading.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-icon-list-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-icon-list.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-icon-box-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-icon-box.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-nested-accordion-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-nested-accordion.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-post-128-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/css/post-128.css?ver=1753351553' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-gf-local-roboto-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/google-fonts/css/roboto.css?ver=1742873378' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-gf-local-robotoslab-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/google-fonts/css/robotoslab.css?ver=1742873401' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-gf-local-figtree-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/google-fonts/css/figtree.css?ver=1742873428' type='text/css' media='all'>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-includes/js/jquery/jquery.min.js?ver=3.7.1" id="jquery-core-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1" id="jquery-migrate-js"></script>
	<link rel="https://api.w.org/" href="../../wp-json/index.htm">
	<link rel="EditURI" type="application/rsd+xml" title="RSD" href="https://techxen.fleexstudio.com/xmlrpc.php?rsd">
	<meta name="generator" content="WordPress 6.8.2">
	<link rel="canonical" href="index.htm">
	<link rel='shortlink' href='https://techxen.fleexstudio.com/?p=128'>
	<link rel="alternate" title="oEmbed (JSON)" type="application/json+oembed" href="https://techxen.fleexstudio.com/wp-json/oembed/1.0/embed?url=https%3A%2F%2Ftechxen.fleexstudio.com%2Fservices%2Fcustom-software-development%2F">
	<link rel="alternate" title="oEmbed (XML)" type="text/xml+oembed" href="https://techxen.fleexstudio.com/wp-json/oembed/1.0/embed?url=https%3A%2F%2Ftechxen.fleexstudio.com%2Fservices%2Fcustom-software-development%2F&format=xml">
	<meta name="generator" content="Elementor 3.30.3; features: e_font_icon_svg, additional_custom_breakpoints, e_element_cache; settings: css_print_method-external, google_font-enabled, font_display-swap">
	<style>
		.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
		.e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
			background-image: none !important;
		}

		@media screen and (max-height: 1024px) {

			.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
			.e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
				background-image: none !important;
			}
		}

		@media screen and (max-height: 640px) {

			.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
			.e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
				background-image: none !important;
			}
		}
	</style>
	<style id="kirki-inline-styles"></style>
</head>

<body class="wp-singular vl-services-template vl-services-template-elementor_theme single single-vl-services postid-128 wp-embed-responsive wp-theme-techxen no-sidebar elementor-default elementor-kit-11 elementor-page elementor-page-128">





	<!-- Preloader -->
	<section>
		<div id="preloader">
			<div id="ctn-preloader" class="ctn-preloader ctn-preloader1">
				<div class="animation-preloader">
					<div class="spinner"></div>

				</div>
				<div class="loader-section-left loader-section section-left"></div>
				<div class="loader-section-right loader-section section-right"></div>
			</div>
		</div>
	</section>




	<div class="paginacontainer">
		<div class="progress-wrap">
			<svg class="progress-circle svg-content" width="100%" height="100%" viewbox="-1 -1 102 102">
				<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
			</svg>
		</div>
	</div>


	<!-- header start -->
	<div data-elementor-type="wp-post" data-elementor-id="194" class="elementor elementor-194">
		<div class="elementor-element elementor-element-a10d3bb e-con-full e-flex e-con e-parent" data-id="a10d3bb" data-element_type="container">
			<div class="elementor-element elementor-element-9d9b55d e-con-full elementor-hidden-mobile e-flex e-con e-child" data-id="9d9b55d" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
				<div class="elementor-element elementor-element-f2fa176 elementor-align-center elementor-mobile-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="f2fa176" data-element_type="widget" data-widget_type="icon-list.default">
					<div class="elementor-widget-container">
						<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
								<span class="elementor-icon-list-icon">
									<svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewbox="0 0 18 16" fill="none">
										<path d="M11.1787 2.09114C11.2012 2.31543 11.1524 2.5045 10.9649 2.6083C10.8261 2.68615 10.6892 2.62128 10.5616 2.5323C10.4697 2.46928 10.3778 2.40626 10.2803 2.35065C9.38942 1.84091 8.49478 1.28853 7.60578 0.778786C7.17816 0.534109 7.20442 0.54523 7.57765 0.265335C8.08779 -0.120217 8.48728 -0.0534866 9.0537 0.259774C9.60885 0.567474 10.0233 0.799176 10.5222 1.09575C10.9386 1.30336 11.1562 1.53877 11.1787 2.09114ZM15.1004 7.21082C14.9147 7.34243 14.7234 7.39433 14.5396 7.28497C14.4027 7.20341 14.3915 7.05327 14.4046 6.90127C14.414 6.79005 14.4234 6.68069 14.4234 6.56947C14.4271 5.55184 14.4665 4.51011 14.4721 3.49618C14.474 3.00868 14.4777 3.03649 14.9091 3.21629C15.5018 3.46282 15.6425 3.83725 15.6481 4.4786C15.6556 5.10697 15.6593 5.57779 15.6443 6.15241C15.6725 6.61396 15.5749 6.9161 15.1004 7.21082ZM12.561 13.122C12.3546 13.0275 12.214 12.8903 12.2177 12.679C12.2215 12.5214 12.3471 12.4362 12.4859 12.3731C12.5872 12.3268 12.6885 12.2786 12.786 12.2248C13.6806 11.7207 14.6147 11.2369 15.5074 10.7364C15.9369 10.4954 15.9144 10.5121 15.9707 10.97C16.0494 11.6002 15.7906 11.906 15.2317 12.2323C14.6841 12.5511 14.2714 12.7883 13.7613 13.0627C13.3693 13.3148 13.0542 13.3815 12.561 13.122ZM6.1091 13.8875C6.08847 13.6633 6.13911 13.4742 6.32666 13.3722C6.46733 13.2962 6.60237 13.3611 6.7299 13.4501C6.82181 13.515 6.91371 13.5761 7.00936 13.6336C7.89649 14.1489 8.78737 14.7087 9.67075 15.2258C10.0965 15.4742 10.0702 15.4631 9.69513 15.7393C9.18123 16.1211 8.78362 16.0526 8.21908 15.7337C7.6658 15.4223 7.25318 15.1888 6.75804 14.8866C6.34354 14.6772 6.12786 14.4399 6.1091 13.8875ZM2.22486 8.7382C2.41054 8.60845 2.60185 8.5584 2.78565 8.66776C2.92256 8.74932 2.93194 8.89947 2.91694 9.05146C2.90568 9.16268 2.89631 9.27204 2.89631 9.38326C2.88505 10.4009 2.83816 11.4426 2.82504 12.4565C2.81941 12.944 2.81566 12.9162 2.38616 12.7346C1.79537 12.4844 1.65845 12.1081 1.65658 11.4667C1.6547 10.8383 1.6547 10.3675 1.67158 9.79291C1.64907 9.33321 1.75035 9.02922 2.22486 8.7382ZM4.81123 2.84742C5.01754 2.94195 5.15633 3.08097 5.1507 3.29414C5.14695 3.4517 5.01941 3.53511 4.87875 3.59813C4.77747 3.64447 4.67619 3.69081 4.57866 3.74457C3.68028 4.24134 2.74251 4.71957 1.84601 5.21263C1.41463 5.44989 1.43901 5.43321 1.38462 4.97537C1.31148 4.34514 1.57218 4.03929 2.13296 3.71862C2.68437 3.4035 3.09699 3.16995 3.61089 2.89932C4.00287 2.64908 4.31984 2.58421 4.81123 2.84742ZM12.9811 0.793615C12.2309 0.793615 11.6213 1.39604 11.6213 2.13748C11.6213 2.64167 11.9045 3.08283 12.3209 3.31268C12.3134 4.49899 12.3096 5.68345 12.3153 6.86976C12.3171 7.19414 12.1821 7.34243 11.9176 7.55004C11.7638 7.67237 11.6401 7.77988 11.5425 7.88369C11.4544 7.97637 11.3212 8.01529 11.1956 7.98563L10.3197 7.78544C10.4303 8.16358 10.3347 8.57694 10.0702 8.87166L11.1956 9.12931C11.2368 9.13858 11.2762 9.13858 11.3156 9.13302C11.3681 9.15341 11.4413 9.12561 11.5313 9.07556C11.807 8.918 12.711 8.41938 12.891 8.31002C13.2905 8.06905 13.4687 7.84847 13.4575 7.37765C13.4293 6.05232 13.4237 4.72328 13.4631 3.39794C13.977 3.20517 14.3408 2.71396 14.3408 2.14119C14.3427 1.39604 13.7313 0.793615 12.9811 0.793615ZM13.4668 2.87708C13.328 2.96605 13.1611 3.0198 12.9811 3.0198C12.7204 3.0198 12.4878 2.91044 12.3246 2.73435C12.1783 2.57679 12.0902 2.36733 12.0902 2.13934C12.0902 1.65184 12.4897 1.25887 12.9811 1.25887C13.4743 1.25887 13.872 1.65369 13.872 2.13934C13.8738 2.44704 13.7125 2.71952 13.4668 2.87708ZM9.65762 8.52504L9.5057 8.68445L9.47006 8.72337L9.28063 8.92171C9.12872 9.08297 8.8999 9.15156 8.68421 9.10151L8.4629 9.05146L8.42539 9.04219L8.14031 8.97732C7.92087 8.92727 7.74645 8.76415 7.68268 8.55099L7.62266 8.3508L7.61141 8.31002L7.52701 8.02641C7.46699 7.81696 7.51951 7.59081 7.66955 7.4314L7.82147 7.27199L7.8571 7.23492L8.04841 7.03288C8.16657 6.90683 8.33349 6.83825 8.50416 6.83825C8.55105 6.83825 8.59794 6.84196 8.64295 6.85308L8.86239 6.90312L8.90365 6.91239L9.18498 6.97727C9.40442 7.02732 9.58072 7.19043 9.64261 7.4036L9.70263 7.6075L9.71388 7.64828L9.79828 7.93188C9.86205 8.13948 9.80766 8.36748 9.65762 8.52504Z" fill="white"></path>
										<path d="M15.9658 7.50781C15.2362 7.50781 14.6379 8.07873 14.606 8.79422C13.5595 9.37996 12.5148 9.96756 11.4739 10.5644C11.1907 10.7275 10.9938 10.6849 10.6805 10.5607C10.4836 10.4829 10.3186 10.4291 10.1723 10.3976C10.0391 10.3698 9.93408 10.2734 9.89657 10.1455L9.649 9.31323C9.42956 9.53196 9.13135 9.65059 8.82564 9.65059C8.73937 9.65059 8.64934 9.64132 8.56494 9.62093L8.89128 10.722C8.91192 10.7906 8.95693 10.8462 9.01319 10.8814C9.03945 10.9185 9.08822 10.9518 9.15198 10.9889C9.42769 11.1483 10.3148 11.6729 10.5005 11.773C10.9112 11.9954 11.1926 12.038 11.6014 11.7952C12.7343 11.1187 13.8821 10.4625 15.0487 9.84336C15.2906 10.0621 15.6132 10.1956 15.9658 10.1956C16.716 10.1956 17.3256 9.59313 17.3256 8.85168C17.3256 8.11024 16.716 7.50781 15.9658 7.50781ZM15.9658 9.734C15.7933 9.734 15.632 9.68581 15.4951 9.60054C15.2419 9.44484 15.0731 9.16865 15.0731 8.85168C15.0731 8.72193 15.1012 8.59774 15.1537 8.48652C15.2944 8.18253 15.6057 7.96936 15.9658 7.96936C16.4591 7.96936 16.8567 8.36418 16.8567 8.84983C16.8586 9.33918 16.4591 9.734 15.9658 9.734Z" fill="white"></path>
										<path d="M11.6323 13.2826C11.3716 13.2826 11.1277 13.3548 10.9195 13.4827C9.888 12.8785 8.8527 12.2779 7.81366 11.6847C7.53045 11.5235 7.47043 11.3326 7.42167 11.0008C7.39166 10.7969 7.35603 10.63 7.31289 10.491C7.2735 10.365 7.30351 10.2278 7.39354 10.1314L8.00121 9.49191C7.61297 9.39553 7.29976 9.10822 7.17785 8.73193L6.39012 9.56421C6.34511 9.61055 6.31885 9.66801 6.3151 9.72732V9.72918C6.29447 9.76996 6.28884 9.82927 6.28884 9.90156C6.28697 10.2167 6.26634 11.2399 6.27197 11.4493C6.28322 11.9127 6.3845 12.1759 6.80087 12.4039C7.9787 13.0527 9.14716 13.72 10.2912 14.4262C10.2819 14.493 10.2762 14.5597 10.2762 14.6283C10.2762 15.3697 10.8877 15.9721 11.636 15.9721C12.3862 15.9721 12.9958 15.3697 12.9958 14.6283C12.9958 13.8868 12.3825 13.2826 11.6323 13.2826ZM11.6323 15.5069C11.1615 15.5069 10.7751 15.1454 10.7432 14.6876C10.7414 14.6672 10.7414 14.6468 10.7414 14.6264C10.7414 14.2131 11.0283 13.8664 11.4166 13.7719C11.486 13.7552 11.5572 13.746 11.6323 13.746C12.1255 13.746 12.5231 14.1408 12.5231 14.6264C12.525 15.1139 12.1255 15.5069 11.6323 15.5069Z" fill="white"></path>
										<path d="M7.25959 7.08433L6.13239 6.82483C6.06299 6.81 5.9936 6.81927 5.93546 6.84892C5.89982 6.85819 5.85669 6.87858 5.8098 6.90453C5.53222 7.06024 4.62446 7.55144 4.44253 7.66081C4.04304 7.89992 3.86299 8.11865 3.86862 8.58947C3.88737 9.9426 3.88174 11.2976 3.82923 12.6507C3.3641 12.8639 3.0415 13.331 3.0415 13.8704C3.0415 14.6119 3.65105 15.2143 4.40127 15.2143C5.15148 15.2143 5.76103 14.6119 5.76103 13.8704C5.76103 13.331 5.43657 12.8639 4.97143 12.6507C4.98831 11.4681 5.00144 10.2855 5.00332 9.10292C5.00519 8.77854 5.14211 8.6321 5.40656 8.42635C5.56973 8.3003 5.70102 8.18723 5.80042 8.07787C5.88857 7.98519 6.02173 7.94626 6.14739 7.97407L7.00076 8.1687C6.89761 7.79056 6.99326 7.3772 7.25959 7.08433ZM5.2959 13.8686C5.2959 14.3561 4.89641 14.749 4.40502 14.749C3.91175 14.749 3.51414 14.3542 3.51414 13.8686C3.51414 13.5942 3.64168 13.3477 3.84048 13.1864C3.99428 13.0622 4.19121 12.9862 4.40502 12.9862C4.61883 12.9862 4.81576 13.0604 4.96956 13.1846C5.16836 13.3477 5.2959 13.5942 5.2959 13.8686Z" fill="white"></path>
										<path d="M8.43804 5.23279C8.41366 5.14938 8.35177 5.0845 8.27862 5.05114H8.27675C8.25612 5.03631 8.23361 5.02148 8.20735 5.00665C7.93352 4.84539 7.05015 4.3134 6.86447 4.21145C6.45372 3.98717 6.17427 3.94083 5.76353 4.18179C4.56131 4.88617 3.34221 5.57015 2.10248 6.20965C1.88867 6.07063 1.63359 5.99092 1.35976 5.99092C0.60955 5.99092 0 6.59335 0 7.33479C0 8.07624 0.60955 8.67866 1.35976 8.67866C2.10998 8.67866 2.71953 8.07624 2.71953 7.33479C2.71953 7.27918 2.71578 7.22543 2.71015 7.17167C3.76983 6.58964 4.82576 6.00575 5.87981 5.41259C6.16489 5.25133 6.36182 5.29582 6.67316 5.42186C6.86822 5.49971 7.03139 5.55347 7.17581 5.58683C7.30522 5.61649 7.40462 5.71288 7.44213 5.83707L7.67845 6.63969C7.96166 6.35979 8.37052 6.24301 8.76251 6.33013L8.43804 5.23279ZM1.36164 8.21711C0.868374 8.21711 0.47076 7.82229 0.47076 7.33664C0.47076 6.851 0.870249 6.45618 1.36164 6.45618C1.46104 6.45618 1.55857 6.47286 1.6486 6.50252C2.0012 6.62115 2.2544 6.94924 2.2544 7.33664C2.2544 7.36816 2.25252 7.39781 2.24877 7.42933C2.20188 7.87234 1.82115 8.21711 1.36164 8.21711Z" fill="white"></path>
										<path d="M11.0427 4.53189C11.0295 4.06848 10.9245 3.80713 10.5063 3.58098C9.27965 2.91924 8.06055 2.23341 6.87146 1.50679C6.87334 1.48455 6.87334 1.4623 6.87334 1.44006C6.87334 0.698616 6.26191 0.0961914 5.51357 0.0961914C4.76336 0.0961914 4.15381 0.698616 4.15381 1.44006C4.15381 2.18151 4.76336 2.78393 5.51357 2.78393C5.82304 2.78393 6.10812 2.68198 6.33506 2.5096C7.38536 3.11387 8.43754 3.7163 9.49534 4.30945C9.78042 4.46886 9.84231 4.65979 9.89483 4.98973C9.92671 5.18992 9.96047 5.35118 10.0036 5.49021C10.043 5.6144 10.0111 5.74786 9.91921 5.84239L9.33217 6.4615C9.7204 6.55789 10.0336 6.84705 10.1537 7.22333L10.9433 6.39106C10.9864 6.34472 11.0108 6.29282 11.0183 6.23536V6.2335C11.0314 6.19273 11.037 6.14082 11.037 6.07965C11.0352 5.76454 11.0483 4.74135 11.0427 4.53189ZM5.87368 2.24453C5.76302 2.29272 5.64111 2.32053 5.5117 2.32053C5.01843 2.32053 4.62082 1.92571 4.62082 1.44006C4.62082 0.952561 5.02031 0.559595 5.5117 0.559595C5.94495 0.559595 6.30693 0.865441 6.3857 1.26953C6.39695 1.32514 6.40258 1.3826 6.40258 1.44006C6.40258 1.79781 6.18502 2.10736 5.87368 2.24453Z" fill="white"></path>
									</svg> </span>
								<span class="elementor-icon-list-text">A Professional Technology & It Solution Company Based On World</span>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-f239da1 elementor-hidden-tablet elementor-hidden-mobile e-flex e-con-boxed e-con e-child" data-id="f239da1" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-0b74805 e-con-full e-flex e-con e-child" data-id="0b74805" data-element_type="container">
						<div class="elementor-element elementor-element-a6f0f9a e-con-full e-flex e-con e-child" data-id="a6f0f9a" data-element_type="container">
							<div class="elementor-element elementor-element-1f8e669 elementor-widget elementor-widget-vl-site-logo" data-id="1f8e669" data-element_type="widget" data-widget_type="vl-site-logo.default">
								<div class="elementor-widget-container">

									<div class="vl-site-logo">
										<a href="../../index.htm"><img src="https://techxen.fleexstudio.com/wp-content/uploads/2025/01/Frame-1171276142.png" alt="site logo"></a>
									</div>
								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-6d2da5a e-con-full e-flex e-con e-child" data-id="6d2da5a" data-element_type="container">
							<div class="elementor-element elementor-element-2c7b535 elementor-widget elementor-widget-vl-nav-menu" data-id="2c7b535" data-element_type="widget" data-widget_type="vl-nav-menu.default">
								<div class="elementor-widget-container">


									<div class="vlcore-nav-menu">
										<div class="vlcore-nav-menu-nav vlcore-desktop-menu vlcore-menu-horizontal">
											<nav>
												<ul id="menu-1-2c7b535" class="vl-nav-menu ">
													<li id="menu-item-46" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-has-children menu-item-46"><a href="../../index.htm">Home</a>
														<ul class="sub-menu">
															<li id="menu-item-50" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-50"><a href="../../index.htm">Home Style 01</a></li>
															<li id="menu-item-52" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-52"><a href="../../home-2/index.htm">Home Style 02</a></li>
															<li id="menu-item-53" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-53"><a href="../../home-3/index.htm">Home Style 03</a></li>
															<li id="menu-item-54" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-54"><a href="../../home-4/index.htm">Home Style 04</a></li>
															<li id="menu-item-55" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-55"><a href="../../home-5/index.htm">Home Style 05</a></li>
															<li id="menu-item-56" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="../../home-6/index.htm">Home Style 06</a></li>
															<li id="menu-item-57" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-57"><a href="../../home-7/index.htm">Home Style 07</a></li>
															<li id="menu-item-58" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-58"><a href="../../home-8/index.htm">Home Style 08</a></li>
															<li id="menu-item-59" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-59"><a href="../../home-9/index.htm">Home Style 09</a></li>
															<li id="menu-item-51" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-51"><a href="../../home-10/index.htm">Home Style 10</a></li>
														</ul>
													</li>
													<li id="menu-item-47" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-47"><a href="../../about/index.htm">About</a></li>
													<li id="menu-item-61" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-61"><a href="../../our-services/index.htm">Services</a></li>
													<li id="menu-item-60" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-60"><a href="../../our-projects/index.htm">Projects</a></li>
													<li id="menu-item-64" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-64"><a href="#">Pages</a>
														<ul class="sub-menu">
															<li id="menu-item-62" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-62"><a href="../../team/index.htm">Team</a></li>
															<li id="menu-item-63" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-63"><a href="../../testimonials/index.htm">Testimonials</a></li>
														</ul>
													</li>
													<li id="menu-item-48" class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-has-children menu-item-48"><a href="../../blog/index.htm">Blog</a>
														<ul class="sub-menu">
															<li id="menu-item-4134" class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-4134"><a href="../../blog/index.htm">Blog Posts</a></li>
															<li id="menu-item-4135" class="menu-item menu-item-type-post_type menu-item-object-post menu-item-4135"><a href="../../maintaining-regulatory-compliance/index.htm">Single Post</a></li>
														</ul>
													</li>
													<li id="menu-item-49" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-49"><a href="../../contact-us/index.htm">Contact Us</a></li>
												</ul>
											</nav>
										</div>

										<div class="vlcore-mobile-menu vlcore-nav-menu-nav vlcore-menu-horizontal" id="vlcore-mobile-menu">
											<div class="mobile-menu-top">
												<div class="mobile-menu-logo">

													<a href=""><img src="https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/images/placeholder.png" alt=""></a>

												</div>
												<div class="mobile-menu-close-btn">
													<span class="menu_humber_icon menu_close_btn" id="mobile_menu_close_btn"><svg aria-hidden="true" class="e-font-icon-svg e-fas-times" viewbox="0 0 352 512" xmlns="http://www.w3.org/2000/svg">
															<path d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"></path>
														</svg></span>
												</div>
											</div>
											<nav>
												<ul id="menu-1-2c7b535" class="vl-nav-menu ">
													<li id="menu-item-46" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-has-children menu-item-46"><a href="../../index.htm">Home</a>
														<ul class="sub-menu">
															<li id="menu-item-50" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-50"><a href="../../index.htm">Home Style 01</a></li>
															<li id="menu-item-52" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-52"><a href="../../home-2/index.htm">Home Style 02</a></li>
															<li id="menu-item-53" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-53"><a href="../../home-3/index.htm">Home Style 03</a></li>
															<li id="menu-item-54" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-54"><a href="../../home-4/index.htm">Home Style 04</a></li>
															<li id="menu-item-55" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-55"><a href="../../home-5/index.htm">Home Style 05</a></li>
															<li id="menu-item-56" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="../../home-6/index.htm">Home Style 06</a></li>
															<li id="menu-item-57" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-57"><a href="../../home-7/index.htm">Home Style 07</a></li>
															<li id="menu-item-58" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-58"><a href="../../home-8/index.htm">Home Style 08</a></li>
															<li id="menu-item-59" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-59"><a href="../../home-9/index.htm">Home Style 09</a></li>
															<li id="menu-item-51" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-51"><a href="../../home-10/index.htm">Home Style 10</a></li>
														</ul>
													</li>
													<li id="menu-item-47" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-47"><a href="../../about/index.htm">About</a></li>
													<li id="menu-item-61" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-61"><a href="../../our-services/index.htm">Services</a></li>
													<li id="menu-item-60" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-60"><a href="../../our-projects/index.htm">Projects</a></li>
													<li id="menu-item-64" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-64"><a href="#">Pages</a>
														<ul class="sub-menu">
															<li id="menu-item-62" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-62"><a href="../../team/index.htm">Team</a></li>
															<li id="menu-item-63" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-63"><a href="../../testimonials/index.htm">Testimonials</a></li>
														</ul>
													</li>
													<li id="menu-item-48" class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-has-children menu-item-48"><a href="../../blog/index.htm">Blog</a>
														<ul class="sub-menu">
															<li id="menu-item-4134" class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-4134"><a href="../../blog/index.htm">Blog Posts</a></li>
															<li id="menu-item-4135" class="menu-item menu-item-type-post_type menu-item-object-post menu-item-4135"><a href="../../maintaining-regulatory-compliance/index.htm">Single Post</a></li>
														</ul>
													</li>
													<li id="menu-item-49" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-49"><a href="../../contact-us/index.htm">Contact Us</a></li>
												</ul>
											</nav>

											<div class="offcanvas-info-wrap">
												<div class="vl-offcanvas-info">
													<div class="single-footer-items">
														<h3>Contact Us</h3>

														<div class="contact-box">
															<div class="icon">
																<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
																	<path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path>
																</svg>
															</div>
															<div class="pera">
																<a href="">Title #1</a>
															</div>
														</div>
														<div class="contact-box">
															<div class="icon">
																<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
																	<path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path>
																</svg>
															</div>
															<div class="pera">
																<a href="">Title #2</a>
															</div>
														</div>

													</div>
												</div>

												<div class="space20"></div>
												<div class="vl-offcanvas-social">

													<h3>Follow Us</h3>

													<div class="vl-copyright-social text-start mt-20">
														<ul>
															<li><a href=""><i aria-hidden="true" class="fab fa-facebook-f"></i></a></li>
															<li><a href=""><i aria-hidden="true" class="fab fa-facebook-f"></i></a></li>
														</ul>
													</div>


												</div>
											</div>
										</div>

										<div class="vlcore-nav-menu-mobile-humberger mobile-trigger mobile-trigger-active d-lg-none">
											<div class="vlcore-mobile-open">
												<div class="vlcore-humberger-wrap" id="vlcore-mobile-open">
													<span class="menu_humber_icon menu_open_btn"><svg aria-hidden="true" class="e-font-icon-svg e-fa-solid-bars" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
															<path d="M16 132h416c8.837 0 16-7.163 16-16V76c0-8.837-7.163-16-16-16H16C7.163 60 0 67.163 0 76v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16z"></path>
														</svg></span>
												</div>
											</div>
										</div>
									</div>





								</div>
							</div>
						</div>
						<div class="elementor-element elementor-element-75b85e7 e-con-full e-flex e-con e-child" data-id="75b85e7" data-element_type="container">
							<div class="elementor-element elementor-element-5c8b08c elementor-view-stacked elementor-position-left elementor-vertical-align-middle elementor-shape-circle elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="5c8b08c" data-element_type="widget" data-widget_type="icon-box.default">
								<div class="elementor-widget-container">
									<div class="elementor-icon-box-wrapper">

										<div class="elementor-icon-box-icon">
											<a href="tel:124%20(555)%206565" class="elementor-icon" tabindex="-1" aria-label="Make a Call">
												<i aria-hidden="true" class="fal fa-phone"></i> </a>
										</div>

										<div class="elementor-icon-box-content">

											<h3 class="elementor-icon-box-title">
												<a href="tel:124%20(555)%206565">
													Make a Call </a>
											</h3>

											<p class="elementor-icon-box-description">
												124 (555) 6565 </p>

										</div>

									</div>
								</div>
							</div>
							<div class="elementor-element elementor-element-ff468a9 elementor-widget elementor-widget-vl-button" data-id="ff468a9" data-element_type="widget" data-widget_type="vl-button.default">
								<div class="elementor-widget-container">

									<a class="vl-btn vl-btn1 vl-translatey " href="#" target="_blank" rel="nofollow" class="vl-el-btn">Get A Quote
										<span class="vl-btn-icon"><svg aria-hidden="true" class="e-font-icon-svg e-fa-solid-arrow-right" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
												<path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path>
											</svg></span>
									</a>



								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-0270a32 e-grid elementor-hidden-desktop e-con-boxed e-con e-child" data-id="0270a32" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-497df26 e-con-full e-flex e-con e-child" data-id="497df26" data-element_type="container">
						<div class="elementor-element elementor-element-8cd19f8 elementor-widget elementor-widget-vl-site-logo" data-id="8cd19f8" data-element_type="widget" data-widget_type="vl-site-logo.default">
							<div class="elementor-widget-container">

								<div class="vl-site-logo">
									<a href="../../index.htm"><img src="https://techxen.fleexstudio.com/wp-content/uploads/2025/01/header-logo1.png" alt="site logo"></a>
								</div>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-22cfe5c e-con-full e-flex e-con e-child" data-id="22cfe5c" data-element_type="container">
						<div class="elementor-element elementor-element-0414362 elementor-widget elementor-widget-vl-nav-menu" data-id="0414362" data-element_type="widget" data-widget_type="vl-nav-menu.default">
							<div class="elementor-widget-container">


								<div class="vlcore-nav-menu">
									<div class="vlcore-nav-menu-nav vlcore-desktop-menu vlcore-menu-horizontal">
										<nav>
											<ul id="menu-1-0414362" class="vl-nav-menu ">
												<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-has-children menu-item-46"><a href="../../index.htm">Home</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-50"><a href="../../index.htm">Home Style 01</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-52"><a href="../../home-2/index.htm">Home Style 02</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-53"><a href="../../home-3/index.htm">Home Style 03</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-54"><a href="../../home-4/index.htm">Home Style 04</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-55"><a href="../../home-5/index.htm">Home Style 05</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="../../home-6/index.htm">Home Style 06</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-57"><a href="../../home-7/index.htm">Home Style 07</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-58"><a href="../../home-8/index.htm">Home Style 08</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-59"><a href="../../home-9/index.htm">Home Style 09</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-51"><a href="../../home-10/index.htm">Home Style 10</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-47"><a href="../../about/index.htm">About</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-61"><a href="../../our-services/index.htm">Services</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-60"><a href="../../our-projects/index.htm">Projects</a></li>
												<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-64"><a href="#">Pages</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-62"><a href="../../team/index.htm">Team</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-63"><a href="../../testimonials/index.htm">Testimonials</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-has-children menu-item-48"><a href="../../blog/index.htm">Blog</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-4134"><a href="../../blog/index.htm">Blog Posts</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-4135"><a href="../../maintaining-regulatory-compliance/index.htm">Single Post</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-49"><a href="../../contact-us/index.htm">Contact Us</a></li>
											</ul>
										</nav>
									</div>

									<div class="vlcore-mobile-menu vlcore-nav-menu-nav vlcore-menu-horizontal" id="vlcore-mobile-menu">
										<div class="mobile-menu-top">
											<div class="mobile-menu-logo">

												<a href=""><img src="https://techxen.fleexstudio.com/wp-content/uploads/2025/01/logo1.png" alt=""></a>

											</div>
											<div class="mobile-menu-close-btn">
												<span class="menu_humber_icon menu_close_btn" id="mobile_menu_close_btn"><i aria-hidden="true" class="fal fa-arrow-left"></i></span>
											</div>
										</div>
										<nav>
											<ul id="menu-1-0414362" class="vl-nav-menu ">
												<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-has-children menu-item-46"><a href="../../index.htm">Home</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-50"><a href="../../index.htm">Home Style 01</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-52"><a href="../../home-2/index.htm">Home Style 02</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-53"><a href="../../home-3/index.htm">Home Style 03</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-54"><a href="../../home-4/index.htm">Home Style 04</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-55"><a href="../../home-5/index.htm">Home Style 05</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="../../home-6/index.htm">Home Style 06</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-57"><a href="../../home-7/index.htm">Home Style 07</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-58"><a href="../../home-8/index.htm">Home Style 08</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-59"><a href="../../home-9/index.htm">Home Style 09</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-51"><a href="../../home-10/index.htm">Home Style 10</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-47"><a href="../../about/index.htm">About</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-61"><a href="../../our-services/index.htm">Services</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-60"><a href="../../our-projects/index.htm">Projects</a></li>
												<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children menu-item-64"><a href="#">Pages</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-62"><a href="../../team/index.htm">Team</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-63"><a href="../../testimonials/index.htm">Testimonials</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-has-children menu-item-48"><a href="../../blog/index.htm">Blog</a>
													<ul class="sub-menu">
														<li class="menu-item menu-item-type-post_type menu-item-object-page current_page_parent menu-item-4134"><a href="../../blog/index.htm">Blog Posts</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-post menu-item-4135"><a href="../../maintaining-regulatory-compliance/index.htm">Single Post</a></li>
													</ul>
												</li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-49"><a href="../../contact-us/index.htm">Contact Us</a></li>
											</ul>
										</nav>

										<div class="offcanvas-info-wrap">
											<div class="vl-offcanvas-info">
												<div class="single-footer-items">
													<h3>Contact Us</h3>

													<div class="contact-box">
														<div class="icon">
															<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path>
															</svg>
														</div>
														<div class="pera">
															<a href="">0500 222 333</a>
														</div>
													</div>
													<div class="contact-box">
														<div class="icon">
															<svg aria-hidden="true" class="e-font-icon-svg e-far-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M464 64H48C21.49 64 0 85.49 0 112v288c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm0 48v40.805c-22.422 18.259-58.168 46.651-134.587 106.49-16.841 13.247-50.201 45.072-73.413 44.701-23.208.375-56.579-31.459-73.413-44.701C106.18 199.465 70.425 171.067 48 152.805V112h416zM48 400V214.398c22.914 18.251 55.409 43.862 104.938 82.646 21.857 17.205 60.134 55.186 103.062 54.955 42.717.231 80.509-37.199 103.053-54.947 49.528-38.783 82.032-64.401 104.947-82.653V400H48z"></path>
															</svg>
														</div>
														<div class="pera">
															<a href="">admin@techxen.org</a>
														</div>
													</div>
													<div class="contact-box">
														<div class="icon">
															<svg aria-hidden="true" class="e-font-icon-svg e-fas-globe" viewbox="0 0 496 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M336.5 160C322 70.7 287.8 8 248 8s-74 62.7-88.5 152h177zM152 256c0 22.2 1.2 43.5 3.3 64h185.3c2.1-20.5 3.3-41.8 3.3-64s-1.2-43.5-3.3-64H155.3c-2.1 20.5-3.3 41.8-3.3 64zm324.7-96c-28.6-67.9-86.5-120.4-158-141.6 24.4 33.8 41.2 84.7 50 141.6h108zM177.2 18.4C105.8 39.6 47.8 92.1 19.3 160h108c8.7-56.9 25.5-107.8 49.9-141.6zM487.4 192H372.7c2.1 21 3.3 42.5 3.3 64s-1.2 43-3.3 64h114.6c5.5-20.5 8.6-41.8 8.6-64s-3.1-43.5-8.5-64zM120 256c0-21.5 1.2-43 3.3-64H8.6C3.2 212.5 0 233.8 0 256s3.2 43.5 8.6 64h114.6c-2-21-3.2-42.5-3.2-64zm39.5 96c14.5 89.3 48.7 152 88.5 152s74-62.7 88.5-152h-177zm159.3 141.6c71.4-21.2 129.4-73.7 158-141.6h-108c-8.8 56.9-25.6 107.8-50 141.6zM19.3 352c28.6 67.9 86.5 120.4 158 141.6-24.4-33.8-41.2-84.7-50-141.6h-108z"></path>
															</svg>
														</div>
														<div class="pera">
															<a href="">www.techxen.org</a>
														</div>
													</div>
													<div class="contact-box">
														<div class="icon">
															<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path>
															</svg>
														</div>
														<div class="pera">
															<a href="">8502 Preston Rd. Inglewoo Maine 98380</a>
														</div>
													</div>

												</div>
											</div>

											<div class="space20"></div>
											<div class="vl-offcanvas-social">

												<h3>Follow Us</h3>

												<div class="vl-copyright-social text-start mt-20">
													<ul>
														<li><a href=""><i aria-hidden="true" class="fab fa-facebook-f"></i></a></li>
														<li><a href=""><svg aria-hidden="true" class="e-font-icon-svg e-fab-instagram" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																	<path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path>
																</svg></a></li>
														<li><a href=""><svg aria-hidden="true" class="e-font-icon-svg e-fab-linkedin-in" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																	<path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
																</svg></a></li>
														<li><a href=""><svg aria-hidden="true" class="e-font-icon-svg e-fab-x-twitter" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
																	<path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path>
																</svg></a></li>
													</ul>
												</div>


											</div>
										</div>
									</div>

									<div class="vlcore-nav-menu-mobile-humberger mobile-trigger mobile-trigger-active d-lg-none">
										<div class="vlcore-mobile-open">
											<div class="vlcore-humberger-wrap" id="vlcore-mobile-open">
												<span class="menu_humber_icon menu_open_btn"><svg aria-hidden="true" class="e-font-icon-svg e-fa-solid-bars" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
														<path d="M16 132h416c8.837 0 16-7.163 16-16V76c0-8.837-7.163-16-16-16H16C7.163 60 0 67.163 0 76v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16z"></path>
													</svg></span>
											</div>
										</div>
									</div>
								</div>





							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- header end -->

	<!-- wrapper-box start -->

	<!-- about breadcrumb area start -->

	<div class="vl_default_breadcrumb bg-cover" style="padding-bottom: 100px; padding-top: 100px;background-color:#e7eaf3; background-image: url(https://techxen.fleexstudio.com/wp-content/uploads/2025/03/Header-Bg.jpg)">
		<div class="container">
			<div class="row align-items-center text-center">
				<div class="col-lg-8 m-auto">
					<div class="main-heading">

						<h1 style="color: #181713">Custom Software Development</h1>

						<div style="color: #676879" class="pages-intro">
							<!-- Breadcrumb NavXT 7.4.1 -->
							<span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to TechXen." href="../../index.htm" class="home"><span property="name">TechXen</span></a>
								<meta property="position" content="1">
							</span> &gt; <span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Services." href="../index.htm" class="archive post-vl-services-archive"><span property="name">Services</span></a>
								<meta property="position" content="2">
							</span> &gt; <span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to the Core Service Categories archives." href="../../services-cat/core/index.htm" class="taxonomy services-cat"><span property="name">Core</span></a>
								<meta property="position" content="3">
							</span> &gt; <span property="itemListElement" typeof="ListItem"><span property="name" class="post post-vl-services current-item">Custom Software Development</span>
								<meta property="url" content="https://techxen.fleexstudio.com/services/custom-software-development/">
								<meta property="position" content="4">
							</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	<!-- about breadcrumb area end -->


	<section class="vl-postbox-area pt-100 pb-100">
		<div class="container">
			<div class="row">
				<div class="col-xxl-8 col-xl-8 col-lg-8">
					<div class="vl-postbox-wrapper">
						<div class="postbox__wrapper blog__wrapper postbox__details mb-50">

							<div data-elementor-type="wp-post" data-elementor-id="128" class="elementor elementor-128">
								<div class="elementor-element elementor-element-ec6d421 e-flex e-con-boxed e-con e-parent" data-id="ec6d421" data-element_type="container">
									<div class="e-con-inner">
										<div class="elementor-element elementor-element-d1bf17b e-con-full e-flex e-con e-child" data-id="d1bf17b" data-element_type="container">
											<div class="elementor-element elementor-element-6409c4a elementor-widget elementor-widget-image" data-id="6409c4a" data-element_type="widget" data-widget_type="image.default">
												<div class="elementor-widget-container">
													<img fetchpriority="high" decoding="async" width="750" height="450" src="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/Image-2.jpg" class="attachment-full size-full wp-image-2392" alt="" srcset="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/Image-2.jpg,https://techxen.fleexstudio.com/wp-content/uploads/2025/04/Image-2-300x180.jpg" sizes="(max-width: 750px) 100vw, 750px">
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-a97df92 e-con-full e-flex e-con e-child" data-id="a97df92" data-element_type="container">
											<div class="elementor-element elementor-element-8614580 elementor-widget elementor-widget-heading" data-id="8614580" data-element_type="widget" data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h2 class="elementor-heading-title elementor-size-default">Custom Software Development</h2>
												</div>
											</div>
											<div class="elementor-element elementor-element-62cd669 elementor-widget elementor-widget-text-editor" data-id="62cd669" data-element_type="widget" data-widget_type="text-editor.default">
												<div class="elementor-widget-container">
													Welcome to TechXen IT Solutions, your premier destination for comprehensive software development services tailored to meet your business needs. Our team of experienced developers is dedicated to delivering high-quality, scalable, and innovative software solutions that drive business growth success. </div>
											</div>
											<div class="elementor-element elementor-element-b5773aa elementor-widget elementor-widget-heading" data-id="b5773aa" data-element_type="widget" data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h3 class="elementor-heading-title elementor-size-default">Our Approach</h3>
												</div>
											</div>
											<div class="elementor-element elementor-element-a753c4e elementor-widget elementor-widget-text-editor" data-id="a753c4e" data-element_type="widget" data-widget_type="text-editor.default">
												<div class="elementor-widget-container">
													At TechXen IT Solutions, we take a client-centric approach to software development, prioritizing your unique requirements and objectives. Our process begins with a thorough understanding of your business goals, target audience, and technical specifications. We then collaborate closely with you at every stage of the development cycle to ensure that the final product exceeds your expectations. </div>
											</div>
											<div class="elementor-element elementor-element-7d7e2ae elementor-widget elementor-widget-text-editor" data-id="7d7e2ae" data-element_type="widget" data-widget_type="text-editor.default">
												<div class="elementor-widget-container">
													<p>At TechXen IT Solutions, we take a client-centric approach to software development, prioritizing your unique requirements and objectives. Our process begins with a thorough understanding of your business goals, target audience, and technical specifications. We then collaborate closely with you at every stage of the development cycle to ensure that the final product exceeds your expectations.</p>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-9a32da9 e-con-full e-flex e-con e-child" data-id="9a32da9" data-element_type="container">
											<div class="elementor-element elementor-element-2fa6f58 e-con-full e-flex e-con e-child" data-id="2fa6f58" data-element_type="container">
												<div class="elementor-element elementor-element-f61a308 elementor-widget elementor-widget-heading" data-id="f61a308" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h3 class="elementor-heading-title elementor-size-default">Custom Development</h3>
													</div>
												</div>
												<div class="elementor-element elementor-element-0458dfb elementor-widget elementor-widget-text-editor" data-id="0458dfb" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														Our team specializes in developing custom software solutions tailored to address your specific business challenges. Whether you need a web application, mobile app, or enterprise </div>
												</div>
											</div>
											<div class="elementor-element elementor-element-136e39c e-con-full e-flex e-con e-child" data-id="136e39c" data-element_type="container">
												<div class="elementor-element elementor-element-7e914ad elementor-widget elementor-widget-heading" data-id="7e914ad" data-element_type="widget" data-widget_type="heading.default">
													<div class="elementor-widget-container">
														<h3 class="elementor-heading-title elementor-size-default">Development Services</h3>
													</div>
												</div>
												<div class="elementor-element elementor-element-6f85580 elementor-widget elementor-widget-text-editor" data-id="6f85580" data-element_type="widget" data-widget_type="text-editor.default">
													<div class="elementor-widget-container">
														From initial concept and design to development, testing, and deployment, we offer comprehensive full-cycle development services to ensure a seamless and efficient development process. </div>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-88335f9 e-con-full e-flex e-con e-child" data-id="88335f9" data-element_type="container">
											<div class="elementor-element elementor-element-1f39cc6 elementor-widget elementor-widget-heading" data-id="1f39cc6" data-element_type="widget" data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h3 class="elementor-heading-title elementor-size-default">Hare To Know About This Project</h3>
												</div>
											</div>
											<div class="elementor-element elementor-element-c3e7fbc elementor-widget elementor-widget-text-editor" data-id="c3e7fbc" data-element_type="widget" data-widget_type="text-editor.default">
												<div class="elementor-widget-container">
													<p>At TechXen IT Solutions, we take a client-centric approach to software development, prioritizing your unique requirements and objectives. Our process begins with a thorough understanding of your business goals, target audience, and technical specifications. We then collaborate closely with you at every stage of the development cycle to ensure that the final product exceeds your expectations.</p>
												</div>
											</div>
											<div class="elementor-element elementor-element-810d6af e-con-full e-flex e-con e-child" data-id="810d6af" data-element_type="container">
												<div class="elementor-element elementor-element-799e6af e-con-full e-flex e-con e-child" data-id="799e6af" data-element_type="container">
													<div class="elementor-element elementor-element-2120e46 elementor-widget elementor-widget-image" data-id="2120e46" data-element_type="widget" data-widget_type="image.default">
														<div class="elementor-widget-container">
															<img decoding="async" width="370" height="250" src="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img3.png" class="attachment-large size-large wp-image-3364" alt="" srcset="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img3.png,https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img3-300x203.png" sizes="(max-width: 370px) 100vw, 370px">
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-9c9288c e-con-full e-flex e-con e-child" data-id="9c9288c" data-element_type="container">
													<div class="elementor-element elementor-element-c2f8058 elementor-widget elementor-widget-image" data-id="c2f8058" data-element_type="widget" data-widget_type="image.default">
														<div class="elementor-widget-container">
															<img decoding="async" width="370" height="250" src="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img1.png" class="attachment-large size-large wp-image-3358" alt="" srcset="https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img1.png,https://techxen.fleexstudio.com/wp-content/uploads/2025/04/service7-img1-300x203.png" sizes="(max-width: 370px) 100vw, 370px">
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-114760c e-con-full e-flex e-con e-child" data-id="114760c" data-element_type="container">
											<div class="elementor-element elementor-element-202f8e5 elementor-widget elementor-widget-heading" data-id="202f8e5" data-element_type="widget" data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h3 class="elementor-heading-title elementor-size-default">TechXen Technology Expert</h3>
												</div>
											</div>
											<div class="elementor-element elementor-element-3b13e61 elementor-widget elementor-widget-text-editor" data-id="3b13e61" data-element_type="widget" data-widget_type="text-editor.default">
												<div class="elementor-widget-container">
													developers are proficient in a wide range of technologies and programming languages, including but not limited to: </div>
											</div>
											<div class="elementor-element elementor-element-45818cb elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="45818cb" data-element_type="widget" data-widget_type="icon-list.default">
												<div class="elementor-widget-container">
													<ul class="elementor-icon-list-items">
														<li class="elementor-icon-list-item">
															<span class="elementor-icon-list-icon">
																<svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
																	<rect width="20.0432" height="20.0003" rx="10.0002" fill="#0E38B1"></rect>
																	<g clip-path="url(#clip0_11712_37957)">
																		<path d="M13.1567 7.66602L8.87026 11.9449L6.92188 9.99993" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
																	</g>
																	<defs>
																		<clippath id="clip0_11712_37957">
																			<rect width="9.35349" height="9.3344" fill="white" transform="translate(5.35938 5.33203)"></rect>
																		</clippath>
																	</defs>
																</svg> </span>
															<span class="elementor-icon-list-text">Frontend: (HTML, CSS, JavaScript, React, Angular, Vue.js)</span>
														</li>
														<li class="elementor-icon-list-item">
															<span class="elementor-icon-list-icon">
																<svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
																	<rect width="20.0432" height="20.0003" rx="10.0002" fill="#0E38B1"></rect>
																	<g clip-path="url(#clip0_11712_37957)">
																		<path d="M13.1567 7.66602L8.87026 11.9449L6.92188 9.99993" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
																	</g>
																	<defs>
																		<clippath id="clip0_11712_37957">
																			<rect width="9.35349" height="9.3344" fill="white" transform="translate(5.35938 5.33203)"></rect>
																		</clippath>
																	</defs>
																</svg> </span>
															<span class="elementor-icon-list-text">Backend: (Node.js, Python, Ruby on Rails, PHP, .NET)</span>
														</li>
														<li class="elementor-icon-list-item">
															<span class="elementor-icon-list-icon">
																<svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
																	<rect width="20.0432" height="20.0003" rx="10.0002" fill="#0E38B1"></rect>
																	<g clip-path="url(#clip0_11712_37957)">
																		<path d="M13.1567 7.66602L8.87026 11.9449L6.92188 9.99993" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
																	</g>
																	<defs>
																		<clippath id="clip0_11712_37957">
																			<rect width="9.35349" height="9.3344" fill="white" transform="translate(5.35938 5.33203)"></rect>
																		</clippath>
																	</defs>
																</svg> </span>
															<span class="elementor-icon-list-text">Database: (MySQL, MongoDB, PostgreSQL, Oracle)</span>
														</li>
														<li class="elementor-icon-list-item">
															<span class="elementor-icon-list-icon">
																<svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
																	<rect width="20.0432" height="20.0003" rx="10.0002" fill="#0E38B1"></rect>
																	<g clip-path="url(#clip0_11712_37957)">
																		<path d="M13.1567 7.66602L8.87026 11.9449L6.92188 9.99993" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
																	</g>
																	<defs>
																		<clippath id="clip0_11712_37957">
																			<rect width="9.35349" height="9.3344" fill="white" transform="translate(5.35938 5.33203)"></rect>
																		</clippath>
																	</defs>
																</svg> </span>
															<span class="elementor-icon-list-text">Mobile: (iOS (Swift), Android (Java, Kotlin), React Native)</span>
														</li>
														<li class="elementor-icon-list-item">
															<span class="elementor-icon-list-icon">
																<svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none">
																	<rect width="20.0432" height="20.0003" rx="10.0002" fill="#0E38B1"></rect>
																	<g clip-path="url(#clip0_11712_37957)">
																		<path d="M13.1567 7.66602L8.87026 11.9449L6.92188 9.99993" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
																	</g>
																	<defs>
																		<clippath id="clip0_11712_37957">
																			<rect width="9.35349" height="9.3344" fill="white" transform="translate(5.35938 5.33203)"></rect>
																		</clippath>
																	</defs>
																</svg> </span>
															<span class="elementor-icon-list-text">Cloud Platform: (AWS, Azure, Google Cloud Platform)</span>
														</li>
													</ul>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-e5fa1f5 e-con-full e-flex e-con e-child" data-id="e5fa1f5" data-element_type="container">
											<div class="elementor-element elementor-element-b38b294 e-grid e-con-full e-con e-child" data-id="b38b294" data-element_type="container">
												<div class="elementor-element elementor-element-46e63c2 e-con-full e-flex e-con e-child" data-id="46e63c2" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
													<div class="elementor-element elementor-element-6e8db73 elementor-view-stacked elementor-shape-circle elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="6e8db73" data-element_type="widget" data-widget_type="icon-box.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-box-wrapper">

																<div class="elementor-icon-box-icon">
																	<span class="elementor-icon">
																		<svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewbox="0 0 24 25" fill="none">
																			<path d="M21.4436 24.3154L22.9609 11.3372H17.4499V12.815H5.98911V11.3372H3.99249H1.47702H0.478516L1.99588 24.3154H21.4436Z" fill="white"></path>
																			<path d="M17.0504 1.35409H3.99219V11.3372H5.9888V12.8149H17.4496V11.2972H19.4463V8.82131V3.74996C18.5281 2.79146 17.9689 2.27259 17.0504 1.35409Z" fill="#0E38B1" fill-opacity="0.5"></path>
																			<path d="M13.2579 9.02115C13.1779 9.10076 13.0983 9.14077 13.0183 9.14077H12.9783C12.8187 9.10076 12.6991 8.98116 12.6991 8.82114L12.6191 7.6234C10.7821 7.78302 8.18659 8.74153 8.62584 11.0178C8.66584 11.2174 8.54583 11.2174 8.46582 11.0574C6.94846 8.02265 9.42433 5.18714 12.6191 4.90791L12.6591 3.70978C12.6591 3.63017 12.6991 3.55016 12.7387 3.51016C12.7787 3.47015 12.8587 3.43015 12.9383 3.39054C13.0583 3.39054 13.1383 3.43016 13.2179 3.47016L15.6938 5.94602C15.7338 5.98602 15.7738 6.02604 15.8138 6.10565C15.8538 6.14565 15.8538 6.22566 15.8538 6.26566C15.8538 6.38528 15.8138 6.50529 15.7338 6.5849L13.2579 9.02115Z" fill="white"></path>
																			<path d="M11.9806 21.7996L12.4599 24.3154H10.4629L10.9821 21.7996H11.9806Z" fill="white"></path>
																			<path d="M3.99399 8.82104V11.3369H1.47852L1.99738 8.82104H3.99399Z" fill="#0E38B1" fill-opacity="0.5"></path>
																			<path d="M21.4443 8.82104L21.9635 11.3369H19.4473V8.82104H21.4443Z" fill="#0E38B1" fill-opacity="0.5"></path>
																			<path d="M11.4609 19.8023H12.9783V20.8008H11.4609V19.8023Z" fill="#0E38B1"></path>
																			<path d="M11.4609 17.8062H12.9783V18.8047H11.4609V17.8062Z" fill="#0E38B1"></path>
																			<path d="M11.4609 15.8096H12.9783V16.8081H11.4609V15.8096Z" fill="#0E38B1"></path>
																			<path d="M11.4609 13.8125H12.9783V14.811H11.4609V13.8125Z" fill="#0E38B1"></path>
																			<path d="M9.98242 18.8046H11.4998V19.8027H9.98242V18.8046Z" fill="#0E38B1"></path>
																			<path d="M9.98242 16.8081H11.4998V17.8062H9.98242V16.8081Z" fill="#0E38B1"></path>
																			<path d="M9.98242 14.8115H11.4998V15.8096H9.98242V14.8115Z" fill="#0E38B1"></path>
																			<path d="M21.4437 24.7944H12.4587C12.1791 24.7944 11.9395 24.5548 11.9395 24.2752C11.9395 23.9959 12.1791 23.7563 12.4587 23.7563H21.0044L22.4018 11.7762H19.4467C19.1674 11.7762 18.9278 11.5366 18.9278 11.2574C18.9278 10.9777 19.1674 10.7381 19.4467 10.7381H22.961C23.1207 10.7381 23.2407 10.8177 23.3203 10.8977C23.4003 11.0177 23.4403 11.1373 23.4403 11.297L21.9225 24.2752C21.9225 24.5948 21.6829 24.7944 21.4437 24.7944Z" fill="#0E38B1"></path>
																			<path d="M10.4623 24.7944H1.99662C1.757 24.7944 1.51737 24.5948 1.51737 24.3552L0 11.377C0 11.2174 0.0400048 11.0973 0.120012 10.9777C0.199623 10.8577 0.35964 10.8177 0.479255 10.8177H3.99323C4.27286 10.8177 4.51248 11.0574 4.51248 11.337C4.51248 11.6166 4.27286 11.8562 3.99323 11.8562H1.07851L2.47587 23.8359H10.5027C10.782 23.8359 11.0216 24.0755 11.0216 24.3552C10.9816 24.5548 10.742 24.7944 10.4623 24.7944Z" fill="#0E38B1"></path>
																			<path d="M6.46833 12.3354H16.9711V11.3369C16.9711 11.0573 17.2103 10.8176 17.4899 10.8176H19.0077V3.9493L16.891 1.83306H4.51171V10.8176H6.02947C6.30871 10.8176 6.54834 11.0573 6.54834 11.3369V12.3354H6.46833ZM17.4499 13.3335H5.98907C5.70984 13.3335 5.47022 13.0939 5.47022 12.8147V11.8161H3.95285C3.67322 11.8161 3.43359 11.5765 3.43359 11.2969V1.31381C3.43359 1.03418 3.67322 0.794539 3.95285 0.794539H17.0507C17.1707 0.794539 17.2903 0.834554 17.4103 0.954168L19.8062 3.35042C19.8858 3.43004 19.9658 3.59004 19.9658 3.70966V11.2969C19.9658 11.5765 19.7262 11.8161 19.4465 11.8161H17.9292V12.8147C17.9692 13.0939 17.7295 13.3335 17.4499 13.3335Z" fill="#0E38B1"></path>
																			<path d="M21.9225 11.8164C21.6828 11.8164 21.4836 11.6568 21.4436 11.4172L21.0444 9.34055H19.4466C19.1674 9.34055 18.9277 9.10093 18.9277 8.8213C18.9277 8.54207 19.1674 8.30244 19.4466 8.30244H21.4436C21.6828 8.30244 21.8828 8.46206 21.9225 8.70168L22.4417 11.2176C22.4817 11.4972 22.3221 11.7368 22.0425 11.8164C22.0025 11.8164 21.9629 11.8164 21.9225 11.8164Z" fill="#0E38B1"></path>
																			<path d="M1.47754 11.8164C1.43753 11.8164 1.39753 11.8164 1.39753 11.8164C1.1179 11.7764 0.958279 11.4972 0.998282 11.2176L1.51714 8.70168C1.55754 8.46206 1.75677 8.30244 1.9964 8.30244H3.99301C4.27264 8.30244 4.51226 8.54207 4.51226 8.8213C4.51226 9.10093 4.27264 9.34055 3.99301 9.34055H2.39603L1.9964 11.4172C1.91679 11.6568 1.71677 11.8164 1.47754 11.8164Z" fill="#0E38B1"></path>
																			<path d="M11.0615 23.7963H11.86L11.5407 22.2786H11.3411L11.0615 23.7963ZM12.4592 24.7944H10.4622C10.303 24.7944 10.183 24.7148 10.0634 24.5948C9.98336 24.4752 9.94336 24.3152 9.94336 24.1956L10.4622 21.6797C10.5026 21.4401 10.7018 21.2804 10.9415 21.2804H11.94C12.1796 21.2804 12.3792 21.4401 12.4192 21.6797L12.8985 24.1555C12.8985 24.1956 12.8985 24.2356 12.8985 24.2752C12.9781 24.5548 12.7385 24.7944 12.4592 24.7944Z" fill="#0E38B1"></path>
																			<path d="M21.9641 17.3267H17.9704C17.6908 17.3267 17.4512 17.087 17.4512 16.8078C17.4512 16.5282 17.6908 16.2885 17.9704 16.2885H21.9641C22.2433 16.2885 22.4829 16.5282 22.4829 16.8078C22.4829 17.087 22.2037 17.3267 21.9641 17.3267Z" fill="#0E38B1"></path>
																			<path d="M3.99372 17.3267H1.47824C1.19861 17.3267 0.958984 17.087 0.958984 16.8078C0.958984 16.5282 1.19861 16.2885 1.47824 16.2885H3.99372C4.27335 16.2885 4.51297 16.5282 4.51297 16.8078C4.51297 17.087 4.23334 17.3267 3.99372 17.3267Z" fill="#0E38B1"></path>
																			<path d="M7.46836 22.7979H1.99738C1.71775 22.7979 1.47852 22.5582 1.47852 22.2786C1.47852 21.9994 1.71775 21.7597 1.99738 21.7597H7.46836C7.74799 21.7597 7.98722 21.9994 7.98722 22.2786C7.98722 22.5582 7.74799 22.7979 7.46836 22.7979Z" fill="#0E38B1"></path>
																			<path d="M13.1381 4.02948L13.0981 4.86797C13.0981 5.10759 12.8985 5.30722 12.6588 5.34722C11.0215 5.50684 9.5841 6.34532 8.90523 7.54345C8.70521 7.90269 8.50559 8.42194 8.46558 9.02121C8.50559 8.9412 8.54559 8.90119 8.5856 8.86119C9.46409 7.70346 11.2211 7.18421 12.5392 7.10421C12.6588 7.10421 12.8185 7.1442 12.8985 7.22421C13.0181 7.30382 13.0581 7.42345 13.0581 7.58346L13.0981 8.42195L15.2943 6.2257L13.1381 4.02948ZM8.54559 11.6167C8.42598 11.6167 8.14635 11.5767 7.98634 11.2175C7.30786 9.8197 7.30786 8.34193 8.02674 7.06419C8.82523 5.66644 10.3426 4.66834 12.1396 4.38871L12.1796 3.59022C12.1796 3.39059 12.2596 3.19058 12.3792 3.07097C12.4992 2.91135 12.6988 2.83134 12.8985 2.79134C12.9381 2.79134 12.9781 2.79134 13.0181 2.79134C13.2577 2.79134 13.4573 2.87135 13.6173 3.03097L16.0928 5.50683C16.1728 5.58684 16.2528 5.70645 16.2928 5.82646C16.3328 5.94607 16.3724 6.06609 16.3724 6.18571C16.3724 6.42533 16.2928 6.70495 16.0928 6.86457L13.6173 9.34045C13.4573 9.50046 13.2577 9.58006 13.0181 9.58006C12.9781 9.58006 12.9381 9.58006 12.8985 9.58006C12.4992 9.54006 12.1796 9.18083 12.1796 8.78159L12.1396 8.14232C11.1415 8.30233 9.98334 8.70157 9.42408 9.46045C9.10485 9.85969 8.98484 10.3389 9.10486 10.8978C9.14446 11.1774 9.06485 11.3371 8.98484 11.4571C8.82522 11.5367 8.70521 11.6167 8.54559 11.6167Z" fill="#0E38B1"></path>
																			<path d="M21.4453 20.8008H17.931C17.6513 20.8008 17.4121 20.5612 17.4121 20.2815C17.4121 20.0023 17.6513 19.7627 17.931 19.7627H21.4453C21.725 19.7627 21.9646 20.0023 21.9646 20.2815C21.9646 20.5612 21.725 20.8008 21.4453 20.8008Z" fill="#0E38B1"></path>
																		</svg> </span>
																</div>

																<div class="elementor-icon-box-content">

																	<h3 class="elementor-icon-box-title">
																		<span>
																			Agile Methodology </span>
																	</h3>

																	<p class="elementor-icon-box-description">
																		We follow agile development practices to ensure flexibility, transparency, and continuous improvement throughout the project lifecycle. </p>

																</div>

															</div>
														</div>
													</div>
												</div>
												<div class="elementor-element elementor-element-3fbe9e2 e-con-full e-flex e-con e-child" data-id="3fbe9e2" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
													<div class="elementor-element elementor-element-4118e82 elementor-view-stacked elementor-shape-circle elementor-position-top elementor-mobile-position-top elementor-widget elementor-widget-icon-box" data-id="4118e82" data-element_type="widget" data-widget_type="icon-box.default">
														<div class="elementor-widget-container">
															<div class="elementor-icon-box-wrapper">

																<div class="elementor-icon-box-icon">
																	<span class="elementor-icon">
																		<svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewbox="0 0 23 24" fill="none">
																			<path d="M4.31328 14.5371C4.27367 14.5371 4.27366 14.5371 4.23365 14.5371C2.23701 14.5371 0.599609 12.8997 0.599609 10.9031C0.599609 9.18609 1.83737 7.70831 3.43476 7.34907C3.43476 7.30906 3.43476 7.30906 3.43476 7.26906C3.43476 5.27241 5.07216 3.63542 7.0688 3.63542C7.50806 3.63542 7.90731 3.71503 8.30656 3.83505C8.86582 1.91801 10.6632 0.520246 12.7791 0.520246C15.335 0.520246 17.4517 2.47728 17.4517 5.0728C20.0072 5.0728 22.1238 7.26907 22.1238 9.82498C22.1238 12.3809 19.9676 14.6968 17.4117 14.6968L4.31328 14.5371Z" fill="#0E38B1" fill-opacity="0.4"></path>
																			<path d="M13.2984 16.6135C13.2984 15.3357 12.2599 14.2972 10.9817 14.2972C9.70435 14.2972 8.66583 15.3357 8.66583 16.6135C8.66583 17.8912 9.70435 18.9294 10.9817 18.9294C12.2599 18.9294 13.2984 17.8912 13.2984 16.6135ZM13.6977 12.3406L15.4147 11.262L16.3332 12.1809L15.2546 13.898C15.295 13.9776 15.3346 14.0176 15.3747 14.0976C15.4147 14.1376 15.4547 14.2172 15.4547 14.2572C15.4547 14.2972 15.4947 14.3372 15.4947 14.3372C15.5343 14.4172 15.5743 14.5368 15.6143 14.6564C15.7339 14.9361 15.8139 15.1757 15.8539 15.4553L17.8106 15.8946V17.2124L15.9335 17.6916C15.8139 18.2505 15.5743 18.8097 15.2546 19.289L16.3332 21.006L15.4147 21.9245L13.6977 20.8464C13.2184 21.1656 12.6595 21.3657 12.0999 21.5253L11.661 23.4819H10.3432L9.90359 21.5253C9.34472 21.4053 8.78545 21.1656 8.30619 20.8464L6.58917 21.9245L5.67067 21.006L6.74919 19.289C6.42956 18.8097 6.22993 18.2505 6.0703 17.6916L4.11328 17.2524V15.9346L6.0703 15.4953C6.14992 15.1757 6.22993 14.8565 6.38955 14.5368C6.46956 14.3772 6.50956 14.2572 6.58917 14.1376C6.62918 14.0576 6.66918 13.9776 6.74919 13.898L5.67067 12.1809L6.58917 11.262L8.30619 12.3406C8.78545 12.0209 9.34472 11.8213 9.90359 11.6617L10.3432 9.70464H11.661L12.0999 11.6617C12.6595 11.8213 13.2184 12.0209 13.6977 12.3406Z" fill="white"></path>
																			<path d="M10.9816 14.7765C9.98389 14.7765 9.1446 15.615 9.1446 16.6136C9.1446 17.6117 9.98389 18.4502 10.9816 18.4502C11.9805 18.4502 12.819 17.6517 12.819 16.6136C12.819 15.615 11.9805 14.7765 10.9816 14.7765ZM10.9816 19.4087C9.42462 19.4087 8.14648 18.131 8.14648 16.5736C8.14648 15.0162 9.42462 13.738 10.9816 13.738C12.5394 13.738 13.8172 15.0162 13.8172 16.5736C13.8172 18.171 12.5394 19.4087 10.9816 19.4087Z" fill="#0E38B1"></path>
																			<path d="M13.8162 7.26855C13.6966 7.26855 13.5766 7.22855 13.497 7.14894C13.2974 6.98932 13.257 6.66968 13.417 6.43005C14.3751 5.27191 15.8129 4.59303 17.2906 4.59303C17.5699 4.59303 17.8095 4.83266 17.8095 5.11229C17.8095 5.39192 17.5699 5.63157 17.2906 5.63157C16.0921 5.63157 14.9344 6.15082 14.1759 7.10894C14.1359 7.18895 13.9762 7.26855 13.8162 7.26855Z" fill="#0E38B1"></path>
																			<path d="M6.23005 8.6665C6.11003 8.6665 5.99042 8.6265 5.91042 8.54689C5.27154 7.98762 4.39303 7.74799 3.55453 7.828C3.27489 7.86801 3.03566 7.66839 2.99526 7.38876C2.95565 7.10912 3.15487 6.86949 3.4345 6.82948C4.55304 6.66986 5.67077 7.02911 6.54968 7.74799C6.7493 7.90801 6.78891 8.22725 6.58928 8.46688C6.50967 8.6265 6.38967 8.6665 6.23005 8.6665Z" fill="#0E38B1"></path>
																			<path d="M15.7737 15.2154C15.5736 15.2154 15.414 15.0957 15.334 14.9357C15.2144 14.6961 15.334 14.3769 15.5737 14.2968C15.5737 14.2968 15.5737 14.2968 15.6137 14.2968C17.1711 13.658 18.1296 12.6994 18.4492 11.4617C18.6884 10.5832 18.4888 9.8643 18.4888 9.8643C18.4092 9.58466 18.5684 9.30504 18.848 9.26503C19.1281 9.18542 19.4073 9.34504 19.4473 9.62468C19.4473 9.66468 19.7266 10.6232 19.4073 11.7809C19.1281 12.8595 18.2892 14.2969 15.9733 15.2554C15.9733 15.2554 15.9733 15.2554 15.9329 15.2554C15.8933 15.1754 15.8133 15.2154 15.7737 15.2154Z" fill="#0E38B1"></path>
																			<path d="M17.4109 15.2158H16.5324H15.6539C15.4543 15.2158 15.2947 15.0962 15.2147 14.8962C15.1747 14.8166 15.1351 14.6966 15.0947 14.6169C15.0947 14.5769 15.0547 14.5769 15.0547 14.5369C14.935 14.2973 15.0151 13.9777 15.2543 13.8581C15.4943 13.7381 15.8135 13.8181 15.9332 14.0577C15.9332 14.0977 15.9736 14.1377 15.9736 14.1777C15.9736 14.1777 15.9736 14.1777 15.9736 14.2173H16.4924H17.3709C19.6072 14.2173 21.5239 12.2207 21.5239 9.90478C21.5239 7.58849 19.6072 5.63186 17.3709 5.63186C17.0913 5.63186 16.8517 5.39221 16.8517 5.11258C16.8517 2.8363 15.0151 1.07928 12.6988 1.07928C10.8617 1.07928 9.22473 2.27744 8.70547 4.03446C8.66546 4.15408 8.58546 4.27408 8.46585 4.35409C8.34623 4.4337 8.18661 4.4337 8.06659 4.3937C7.74696 4.27408 7.38771 4.19407 6.98807 4.19407C5.27105 4.19407 3.87368 5.59185 3.87368 7.30886V7.34885V7.38887C3.87368 7.6285 3.71367 7.82813 3.47405 7.86813C2.03627 8.18737 1.03815 9.46551 1.03815 10.9029C1.03815 12.6203 2.4359 14.0177 4.15291 14.0177H4.23292H4.63218H5.98995C6.02996 13.9777 6.02994 13.8981 6.06994 13.8581C6.18996 13.6184 6.5092 13.5384 6.74883 13.6584C6.98806 13.7781 7.06807 14.0977 6.94846 14.3373C6.86845 14.4569 6.82844 14.5769 6.74883 14.6966C6.66882 14.8962 6.46919 14.9762 6.26957 14.9762L4.59218 14.9362H4.11292C1.83664 14.9362 0 13.0996 0 10.8233C0 9.86477 0.319258 8.94626 0.918529 8.22737C1.4374 7.62849 2.11626 7.14923 2.83515 6.90961C2.99477 4.79295 4.7918 3.07594 6.94846 3.07594C7.2677 3.07594 7.54733 3.11595 7.86697 3.19596C8.22621 2.35706 8.7851 1.59816 9.54399 1.03929C10.4625 0.360407 11.501 0.00116348 12.6592 0.00116348C14.0565 0.00116348 15.3343 0.520021 16.2928 1.43893C17.1713 2.27743 17.6906 3.35556 17.7706 4.55331C18.9683 4.67332 20.0865 5.19259 20.9254 6.1111C21.8839 7.10922 22.4428 8.42699 22.4428 9.78475C22.5624 12.7399 20.2061 15.2158 17.4109 15.2158Z" fill="#0E38B1"></path>
																			<path d="M15.4551 14.7764C15.2955 14.7764 15.0954 14.6964 15.0158 14.4967C14.9758 14.4567 14.9758 14.3771 14.9358 14.3371C14.8162 14.0975 14.8958 13.7778 15.1358 13.6582C15.3751 13.5382 15.6947 13.6182 15.8143 13.8579C15.8543 13.8979 15.8943 13.9775 15.8943 14.0175C16.0139 14.2571 15.934 14.5767 15.6947 14.6964C15.6147 14.7364 15.5347 14.7764 15.4551 14.7764Z" fill="#0E38B1"></path>
																			<path d="M10.7418 23.0029H11.2607L11.6199 21.4055C11.6603 21.2059 11.82 21.0863 11.98 21.0463C12.4988 20.9263 12.9781 20.7267 13.4174 20.447C13.577 20.3274 13.777 20.3274 13.9362 20.447L15.2944 21.3259L15.6536 20.9663L14.7747 19.6085C14.6555 19.4489 14.6555 19.2493 14.7747 19.0897C15.0544 18.6504 15.254 18.1711 15.374 17.6519C15.414 17.4523 15.5736 17.3327 15.7332 17.2926L17.3306 16.933V16.4141L15.7332 16.0545C15.5336 16.0145 15.414 15.8549 15.374 15.6952C15.334 15.4556 15.254 15.216 15.1348 14.9764C15.0944 14.8964 15.0544 14.8167 15.0148 14.6967C15.0148 14.6567 14.9747 14.6567 14.9747 14.6171C14.9347 14.5771 14.9347 14.5371 14.8947 14.4571C14.8547 14.3775 14.8151 14.3375 14.7747 14.2575C14.6555 14.0978 14.6555 13.8982 14.7747 13.7382L15.6536 12.3808L15.2944 12.0212L13.9766 12.7801C13.8166 12.8997 13.617 12.8997 13.4573 12.7801C13.0181 12.5005 12.5388 12.3008 12.0196 12.1812C11.82 12.1412 11.7003 11.9812 11.6603 11.8216L11.3007 10.2242H10.7814L10.4222 11.8216C10.3822 12.0212 10.2226 12.1412 10.0629 12.1812C9.54368 12.3008 9.06441 12.5005 8.62516 12.7801C8.46554 12.8997 8.26592 12.8997 8.1059 12.7801L6.74853 11.9016L6.38889 12.2608L7.2674 13.6186C7.38741 13.7782 7.38741 13.9778 7.2674 14.1379C7.22779 14.2175 7.1878 14.2575 7.1474 14.3375C7.06779 14.4571 7.02817 14.5771 6.94816 14.6967C6.82815 14.9764 6.74853 15.256 6.66852 15.5352C6.62852 15.7349 6.46889 15.8549 6.30888 15.8949L4.71189 16.2541V16.7734L6.30888 17.1326C6.5089 17.1726 6.62852 17.3327 6.66852 17.4923C6.78814 18.0111 6.98777 18.4904 7.2674 18.9297C7.38741 19.0897 7.38741 19.2893 7.2674 19.4489L6.38889 20.8067L6.74853 21.1659L8.1059 20.2878C8.26592 20.1678 8.46554 20.1678 8.62516 20.2878C9.06441 20.567 9.54368 20.7667 10.0629 20.8867C10.2626 20.9263 10.3822 21.0863 10.4222 21.2459L10.7418 23.0029ZM11.6603 24.0015H10.3426C10.1026 24.0015 9.90293 23.8418 9.86332 23.6022L9.50408 21.9248C9.10443 21.8052 8.70518 21.6452 8.34593 21.4456L6.90816 22.3641C6.70854 22.4837 6.46889 22.4441 6.26927 22.2844L5.35037 21.3659C5.19075 21.2059 5.15074 20.9263 5.27075 20.7267L6.18967 19.2893C5.98965 18.9296 5.82963 18.5304 5.71041 18.1311L3.993 17.7319C3.75337 17.6919 3.59375 17.4923 3.59375 17.2526V15.9349C3.59375 15.6952 3.75337 15.4956 3.993 15.4556L5.67 15.0964C5.75001 14.8567 5.82963 14.6171 5.94964 14.3775C6.02965 14.2175 6.06965 14.0979 6.18967 13.9382L5.27075 12.5005C5.15074 12.3008 5.19075 12.0612 5.35037 11.8616L6.26927 10.9431C6.42889 10.7834 6.70854 10.7434 6.90816 10.8631L8.34593 11.7816C8.70518 11.5819 9.10443 11.4223 9.50408 11.3023L9.86332 9.62531C9.90293 9.38568 10.1026 9.22605 10.3426 9.22605H11.6603C11.9 9.22605 12.0992 9.38568 12.1392 9.62531L12.4988 11.3023C12.8981 11.4223 13.2977 11.5819 13.657 11.7816L15.0944 10.8631C15.2944 10.7434 15.5336 10.7834 15.7332 10.9431L16.6521 11.8616C16.8118 12.0212 16.8514 12.3008 16.7318 12.5005L15.8132 13.9382C15.8532 13.9778 15.8532 14.0179 15.8932 14.0579C15.8932 14.0579 15.8932 14.0578 15.8932 14.0979C15.8932 14.1379 15.9329 14.1779 15.9329 14.2175C15.9733 14.3375 16.0529 14.4571 16.0925 14.5371C16.1729 14.7367 16.2525 14.9364 16.2925 15.136L17.9699 15.4956C18.2091 15.5352 18.3692 15.7348 18.3692 15.9745V17.2926C18.3692 17.5323 18.2091 17.7319 17.9699 17.7715L16.2925 18.1311C16.1729 18.5304 16.0129 18.9296 15.8132 19.2893L16.7318 20.7267C16.8514 20.9263 16.8118 21.1659 16.6521 21.3659L15.7332 22.2844C15.5736 22.4441 15.2944 22.4837 15.0944 22.3641L13.657 21.4456C13.2977 21.6452 12.8981 21.8052 12.4988 21.9248L12.1392 23.6022C12.0992 23.8418 11.9 24.0015 11.6603 24.0015Z" fill="#0E38B1"></path>
																		</svg> </span>
																</div>

																<div class="elementor-icon-box-content">

																	<h3 class="elementor-icon-box-title">
																		<span>
																			Quality Assurance </span>
																	</h3>

																	<p class="elementor-icon-box-description">
																		We employ rigorous testing procedures to identify and address any bugs or issues before deployment, ensuring that your software functions flawlessly experience </p>

																</div>

															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="elementor-element elementor-element-1868479 e-con-full e-flex e-con e-child" data-id="1868479" data-element_type="container">
											<div class="elementor-element elementor-element-d0a2c2b elementor-widget elementor-widget-heading" data-id="d0a2c2b" data-element_type="widget" data-widget_type="heading.default">
												<div class="elementor-widget-container">
													<h3 class="elementor-heading-title elementor-size-default">Frequently Asked Question</h3>
												</div>
											</div>
											<div class="elementor-element elementor-element-1f31e3a elementor-widget elementor-widget-n-accordion" data-id="1f31e3a" data-element_type="widget" data-settings="{&quot;default_state&quot;:&quot;expanded&quot;,&quot;max_items_expended&quot;:&quot;one&quot;,&quot;n_accordion_animation_duration&quot;:{&quot;unit&quot;:&quot;ms&quot;,&quot;size&quot;:400,&quot;sizes&quot;:[]}}" data-widget_type="nested-accordion.default">
												<div class="elementor-widget-container">
													<div class="e-n-accordion" aria-label="Accordion. Open links with Enter or Space, close with Escape, and navigate with Arrow Keys">
														<details id="e-n-accordion-item-3270" class="e-n-accordion-item" open="">
															<summary class="e-n-accordion-item-title" data-accordion-index="1" tabindex="0" aria-expanded="true" aria-controls="e-n-accordion-item-3270">
																<span class='e-n-accordion-item-title-header'>
																	<div class="e-n-accordion-item-title-text"> What does TechXen do? </div>
																</span>
																<span class='e-n-accordion-item-title-icon'>
																	<span class='e-opened'><svg aria-hidden="true" class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																	<span class='e-closed'><svg aria-hidden="true" class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																</span>

															</summary>
															<div role="region" aria-labelledby="e-n-accordion-item-3270" class="elementor-element elementor-element-9404a2b e-con-full e-flex e-con e-child" data-id="9404a2b" data-element_type="container">
																<div role="region" aria-labelledby="e-n-accordion-item-3270" class="elementor-element elementor-element-4078df9 e-flex e-con-boxed e-con e-child" data-id="4078df9" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
																	<div class="e-con-inner">
																		<div class="elementor-element elementor-element-f035b04 elementor-widget elementor-widget-text-editor" data-id="f035b04" data-element_type="widget" data-widget_type="text-editor.default">
																			<div class="elementor-widget-container">
																				The timeline for developing a custom software solution depends on various factors, including the complexity of the project, the scope of work, and any specific requirements. We&#8217;ll work closely with you to establish a timeline that aligns with your goals and expectations. </div>
																		</div>
																	</div>
																</div>
															</div>
														</details>
														<details id="e-n-accordion-item-3271" class="e-n-accordion-item">
															<summary class="e-n-accordion-item-title" data-accordion-index="2" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-3271">
																<span class='e-n-accordion-item-title-header'>
																	<div class="e-n-accordion-item-title-text"> How can TechXen help my business? </div>
																</span>
																<span class='e-n-accordion-item-title-icon'>
																	<span class='e-opened'><svg aria-hidden="true" class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																	<span class='e-closed'><svg aria-hidden="true" class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																</span>

															</summary>
															<div role="region" aria-labelledby="e-n-accordion-item-3271" class="elementor-element elementor-element-fe3c0c9 e-con-full e-flex e-con e-child" data-id="fe3c0c9" data-element_type="container">
																<div role="region" aria-labelledby="e-n-accordion-item-3271" class="elementor-element elementor-element-db889da e-flex e-con-boxed e-con e-child" data-id="db889da" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
																	<div class="e-con-inner">
																		<div class="elementor-element elementor-element-f4f5bba elementor-widget elementor-widget-text-editor" data-id="f4f5bba" data-element_type="widget" data-widget_type="text-editor.default">
																			<div class="elementor-widget-container">
																				The timeline for developing a custom software solution depends on various factors, including the complexity of the project, the scope of work, and any specific requirements. We&#8217;ll work closely with you to establish a timeline that aligns with your goals and expectations. </div>
																		</div>
																	</div>
																</div>
															</div>
														</details>
														<details id="e-n-accordion-item-3272" class="e-n-accordion-item">
															<summary class="e-n-accordion-item-title" data-accordion-index="3" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-3272">
																<span class='e-n-accordion-item-title-header'>
																	<div class="e-n-accordion-item-title-text"> What industries does TechXen serve? </div>
																</span>
																<span class='e-n-accordion-item-title-icon'>
																	<span class='e-opened'><svg aria-hidden="true" class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																	<span class='e-closed'><svg aria-hidden="true" class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																</span>

															</summary>
															<div role="region" aria-labelledby="e-n-accordion-item-3272" class="elementor-element elementor-element-0a053a4 e-con-full e-flex e-con e-child" data-id="0a053a4" data-element_type="container">
																<div role="region" aria-labelledby="e-n-accordion-item-3272" class="elementor-element elementor-element-9e1fcec e-flex e-con-boxed e-con e-child" data-id="9e1fcec" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
																	<div class="e-con-inner">
																		<div class="elementor-element elementor-element-dfe5549 elementor-widget elementor-widget-text-editor" data-id="dfe5549" data-element_type="widget" data-widget_type="text-editor.default">
																			<div class="elementor-widget-container">
																				The timeline for developing a custom software solution depends on various factors, including the complexity of the project, the scope of work, and any specific requirements. We&#8217;ll work closely with you to establish a timeline that aligns with your goals and expectations. </div>
																		</div>
																	</div>
																</div>
															</div>
														</details>
														<details id="e-n-accordion-item-3273" class="e-n-accordion-item">
															<summary class="e-n-accordion-item-title" data-accordion-index="4" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-3273">
																<span class='e-n-accordion-item-title-header'>
																	<div class="e-n-accordion-item-title-text"> How experienced is the team at TechXen? </div>
																</span>
																<span class='e-n-accordion-item-title-icon'>
																	<span class='e-opened'><svg aria-hidden="true" class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																	<span class='e-closed'><svg aria-hidden="true" class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																</span>

															</summary>
															<div role="region" aria-labelledby="e-n-accordion-item-3273" class="elementor-element elementor-element-e4dfed4 e-con-full e-flex e-con e-child" data-id="e4dfed4" data-element_type="container">
																<div role="region" aria-labelledby="e-n-accordion-item-3273" class="elementor-element elementor-element-1902fa4 e-flex e-con-boxed e-con e-child" data-id="1902fa4" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
																	<div class="e-con-inner">
																		<div class="elementor-element elementor-element-868106f elementor-widget elementor-widget-text-editor" data-id="868106f" data-element_type="widget" data-widget_type="text-editor.default">
																			<div class="elementor-widget-container">
																				The timeline for developing a custom software solution depends on various factors, including the complexity of the project, the scope of work, and any specific requirements. We&#8217;ll work closely with you to establish a timeline that aligns with your goals and expectations. </div>
																		</div>
																	</div>
																</div>
															</div>
														</details>
														<details id="e-n-accordion-item-3274" class="e-n-accordion-item">
															<summary class="e-n-accordion-item-title" data-accordion-index="5" tabindex="-1" aria-expanded="false" aria-controls="e-n-accordion-item-3274">
																<span class='e-n-accordion-item-title-header'>
																	<div class="e-n-accordion-item-title-text"> How long does it take to develop a custom software solution? </div>
																</span>
																<span class='e-n-accordion-item-title-icon'>
																	<span class='e-opened'><svg aria-hidden="true" class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																	<span class='e-closed'><svg aria-hidden="true" class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																			<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
																		</svg></span>
																</span>

															</summary>
															<div role="region" aria-labelledby="e-n-accordion-item-3274" class="elementor-element elementor-element-996af60 e-con-full e-flex e-con e-child" data-id="996af60" data-element_type="container">
																<div role="region" aria-labelledby="e-n-accordion-item-3274" class="elementor-element elementor-element-d534019 e-flex e-con-boxed e-con e-child" data-id="d534019" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
																	<div class="e-con-inner">
																		<div class="elementor-element elementor-element-2c3e4ac elementor-widget elementor-widget-text-editor" data-id="2c3e4ac" data-element_type="widget" data-widget_type="text-editor.default">
																			<div class="elementor-widget-container">
																				The timeline for developing a custom software solution depends on various factors, including the complexity of the project, the scope of work, and any specific requirements. We&#8217;ll work closely with you to establish a timeline that aligns with your goals and expectations. </div>
																		</div>
																	</div>
																</div>
															</div>
														</details>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="vl-sidebar-wrapper ">
						<div id="search-3" class="vl-sidebar-widget mb-40 widget_search">
							<div class="vl-sidebar-widget-content">
								<h3 class="vl-sidebar-widget-title">Search</h3>
								<div class="blog-sidebar__search p-relative">
									<div class="search-px">
										<form action="https://techxen.fleexstudio.com/" method="get">
											<input type="text" value="" required="" name="s" placeholder="Search">
											<button type="submit"> <i class="fa-light fa-magnifying-glass"></i> </button>
										</form>
									</div>
								</div>
							</div>
						</div>
						<div id="vl-services-list-2" class="vl-sidebar-widget mb-40 widget_vl-services-list">
							<div class="vl-sidebar-widget-content">
								<h3 class="vl-sidebar-widget-title">Services</h3>
								<div class="service-sidebar__widget-content">
									<ul class="menu-active-list">
										<li>
											<a href="../data-backup-recovery/index.htm">
												Data Backup Recovery
											</a>
										</li>
										<li>
											<a href="../efax-services/index.htm">
												eFax Services
											</a>
										</li>
										<li>
											<a href="../cyber-security-4/index.htm">
												Cyber Security
											</a>
										</li>
										<li>
											<a href="../voip-phone-services/index.htm">
												VoIP Phone Services
											</a>
										</li>
									</ul>
								</div>

							</div>
						</div>
						<div id="vl_contact_form_widget-2" class="vl-sidebar-widget mb-40 widget_vl_contact_form_widget">
							<div class="vl-sidebar-widget-content">

								<div class="vlform__widget-item-2 mb-30">
									<div class="vl_form__contact">
										<h3 class="vl-sidebar-widget-title">Get in toch</h3>


										<div class="wpcf7 no-js" id="wpcf7-f3424-o1" lang="en-US" dir="ltr" data-wpcf7-id="3424">
											<div class="screen-reader-response">
												<p role="status" aria-live="polite" aria-atomic="true"></p>
												<ul></ul>
											</div>
											<form action="/services/custom-software-development/#wpcf7-f3424-o1" method="post" class="wpcf7-form init" aria-label="Contact form" novalidate="novalidate" data-status="init">
												<fieldset class="hidden-fields-container"><input type="hidden" name="_wpcf7" value="3424"><input type="hidden" name="_wpcf7_version" value="6.1"><input type="hidden" name="_wpcf7_locale" value="en_US"><input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f3424-o1"><input type="hidden" name="_wpcf7_container_post" value="0"><input type="hidden" name="_wpcf7_posted_data_hash" value="">
												</fieldset>
												<div class="contact-form-details vl-contact-form">

													<div class="row">
														<div class="col-lg-12">
															<div class="single-input">
																<span class="wpcf7-form-control-wrap" data-name="text-374"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Full Name" value="" type="text" name="text-374"></span>
															</div>
														</div>


														<div class="col-lg-12">
															<div class="single-input">
																<span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" autocomplete="email" aria-required="true" aria-invalid="false" placeholder="Your Email" value="" type="email" name="your-email"></span>
															</div>
														</div>

														<div class="col-lg-12">
															<div class="single-input">
																<span class="wpcf7-form-control-wrap" data-name="tel-225"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel" aria-invalid="false" placeholder="Phone Number" value="" type="tel" name="tel-225"></span>
															</div>
														</div>
														<div class="col-lg-12">
															<div class="single-input">
																<span class="wpcf7-form-control-wrap" data-name="text-106"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text" aria-invalid="false" placeholder="Subject" value="" type="text" name="text-106"></span>
															</div>
														</div>

														<div class="col-lg-12">
															<div class="single-input">
																<span class="wpcf7-form-control-wrap" data-name="your-message"><textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Send Your Message" name="your-message"></textarea></span>
															</div>
														</div>

														<div class="col-lg-12">
															<button type="submit" class="theme-btn1 vl-submit">Submit <span><i class="fa-solid fa-arrow-right"></i></span></button>
														</div>

													</div>

												</div>
											</form>
										</div>
										<div class="wpcf7-response-output" aria-hidden="true"></div>
										</form>
									</div>
								</div>
							</div>

						</div>
					</div>

				</div>
			</div>
		</div>

	</section>

	<div data-elementor-type="wp-post" data-elementor-id="214" class="elementor elementor-214">
		<div class="elementor-element elementor-element-05dd8a8 e-flex e-con-boxed e-con e-parent" data-id="05dd8a8" data-element_type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
			<div class="e-con-inner">
				<div class="elementor-element elementor-element-3cf476e e-con-full e-flex e-con e-child" data-id="3cf476e" data-element_type="container">
					<div class="elementor-element elementor-element-f4ff9b4 e-con-full e-flex e-con e-child" data-id="f4ff9b4" data-element_type="container">
						<div class="elementor-element elementor-element-0272cf1 elementor-widget elementor-widget-heading" data-id="0272cf1" data-element_type="widget" data-widget_type="heading.default">
							<div class="elementor-widget-container">
								<h2 class="elementor-heading-title elementor-size-default">At TechXen IT Solutions, We're Committed to Businesses</h2>
							</div>
						</div>
						<div class="elementor-element elementor-element-c0b7691 elementor-widget elementor-widget-text-editor" data-id="c0b7691" data-element_type="widget" data-widget_type="text-editor.default">
							<div class="elementor-widget-container">
								<p>Take the first step towards achieving your business goals by contacting us today. Schedule a consultation with one of our IT specialists to discuss your objectives and explore how our innovative solutions can propel.</p>
							</div>
						</div>
					</div>
					<div class="elementor-element elementor-element-aed73e7 e-con-full e-flex e-con e-child" data-id="aed73e7" data-element_type="container">
						<div class="elementor-element elementor-element-0f89cc1 elementor-widget elementor-widget-vl-button" data-id="0f89cc1" data-element_type="widget" data-widget_type="vl-button.default">
							<div class="elementor-widget-container">

								<a class="vl-btn vl-btn1 vl-translatey " href="#" target="_blank" rel="nofollow" class="vl-el-btn">Explore Solution
									<span class="vl-btn-icon"><svg aria-hidden="true" class="e-font-icon-svg e-fa-solid-arrow-right" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
											<path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path>
										</svg></span>
								</a>



							</div>
						</div>
						<div class="elementor-element elementor-element-bd977a7 elementor-widget elementor-widget-vl-button" data-id="bd977a7" data-element_type="widget" data-widget_type="vl-button.default">
							<div class="elementor-widget-container">

								<a class="vl-btn vl-btn1 vl-translatey " href="#" target="_blank" rel="nofollow" class="vl-el-btn">Explore Solution
									<span class="vl-btn-icon"><svg aria-hidden="true" class="e-font-icon-svg e-fa-solid-arrow-right" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
											<path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path>
										</svg></span>
								</a>



							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="elementor-element elementor-element-c035bda e-con-full e-flex e-con e-parent" data-id="c035bda" data-element_type="container">
			<div class="elementor-element elementor-element-43f8272 e-flex e-con-boxed e-con e-child" data-id="43f8272" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-bb7f139 e-con-full e-flex e-con e-child" data-id="bb7f139" data-element_type="container">
						<div class="elementor-element elementor-element-6d28b27 e-grid e-con-full e-con e-child" data-id="6d28b27" data-element_type="container">
							<div class="elementor-element elementor-element-56bd6c7 e-con-full e-flex e-con e-child" data-id="56bd6c7" data-element_type="container">
								<div class="elementor-element elementor-element-bdf8ea2 elementor-widget elementor-widget-vl-site-logo" data-id="bdf8ea2" data-element_type="widget" data-widget_type="vl-site-logo.default">
									<div class="elementor-widget-container">

										<div class="vl-site-logo">
											<a href="../../index.htm"><img src="https://techxen.fleexstudio.com/wp-content/uploads/2025/01/logo1.png" alt="site logo"></a>
										</div>
									</div>
								</div>
								<div class="elementor-element elementor-element-a488dab elementor-widget elementor-widget-text-editor" data-id="a488dab" data-element_type="widget" data-widget_type="text-editor.default">
									<div class="elementor-widget-container">
										<p>At TechXen IT Solutions, we&#8217;re dedicated to delivering innovative technology solutions tailored to meet the unique needs of businesses like yours.</p>
									</div>
								</div>
								<div class="elementor-element elementor-element-6a54acd elementor-shape-circle e-grid-align-left elementor-grid-0 elementor-widget elementor-widget-social-icons" data-id="6a54acd" data-element_type="widget" data-widget_type="social-icons.default">
									<div class="elementor-widget-container">
										<div class="elementor-social-icons-wrapper elementor-grid" role="list">
											<span class="elementor-grid-item" role="listitem">
												<a class="elementor-icon elementor-social-icon elementor-social-icon-facebook-f elementor-repeater-item-7e1b86a" target="_blank">
													<span class="elementor-screen-only">Facebook-f</span>
													<i class="fab fa-facebook-f"></i> </a>
											</span>
											<span class="elementor-grid-item" role="listitem">
												<a class="elementor-icon elementor-social-icon elementor-social-icon-twitter elementor-repeater-item-1d87781" target="_blank">
													<span class="elementor-screen-only">Twitter</span>
													<svg class="e-font-icon-svg e-fab-twitter" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
														<path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"></path>
													</svg> </a>
											</span>
											<span class="elementor-grid-item" role="listitem">
												<a class="elementor-icon elementor-social-icon elementor-social-icon-youtube elementor-repeater-item-220d168" target="_blank">
													<span class="elementor-screen-only">Youtube</span>
													<svg class="e-font-icon-svg e-fab-youtube" viewbox="0 0 576 512" xmlns="http://www.w3.org/2000/svg">
														<path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"></path>
													</svg> </a>
											</span>
											<span class="elementor-grid-item" role="listitem">
												<a class="elementor-icon elementor-social-icon elementor-social-icon-linkedin-in elementor-repeater-item-3703bef" target="_blank">
													<span class="elementor-screen-only">Linkedin-in</span>
													<svg class="e-font-icon-svg e-fab-linkedin-in" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
														<path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
													</svg> </a>
											</span>
										</div>
									</div>
								</div>
							</div>
							<div class="elementor-element elementor-element-0d0e75c e-con-full e-flex e-con e-child" data-id="0d0e75c" data-element_type="container">
								<div class="elementor-element elementor-element-43b2c0e elementor-widget elementor-widget-heading" data-id="43b2c0e" data-element_type="widget" data-widget_type="heading.default">
									<div class="elementor-widget-container">
										<h2 class="elementor-heading-title elementor-size-default">Service We Offer</h2>
									</div>
								</div>
								<div class="elementor-element elementor-element-18f5c3f elementor-widget elementor-widget-vl-nav-menu" data-id="18f5c3f" data-element_type="widget" data-widget_type="vl-nav-menu.default">
									<div class="elementor-widget-container">


										<div class="vlcore-nav-menu">
											<div class="vlcore-nav-menu-nav vlcore-desktop-menu vlcore-menu-vertical">
												<nav>
													<ul id="menu-1-18f5c3f" class="vl-nav-menu ">
														<li id="menu-item-576" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-576"><a href="../../team/index.htm">Team</a></li>
														<li id="menu-item-577" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-577"><a href="../../testimonials/index.htm">Testimonials</a></li>
														<li id="menu-item-578" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-578"><a href="../../contact-us/index.htm">Contact Us</a></li>
														<li id="menu-item-579" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-579"><a href="../../our-projects/index.htm">Projects</a></li>
														<li id="menu-item-580" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-580"><a href="../../our-services/index.htm">Services</a></li>
													</ul>
												</nav>
											</div>

										</div>





									</div>
								</div>
							</div>
							<div class="elementor-element elementor-element-1a47768 e-con-full e-flex e-con e-child" data-id="1a47768" data-element_type="container">
								<div class="elementor-element elementor-element-37cb839 elementor-widget elementor-widget-heading" data-id="37cb839" data-element_type="widget" data-widget_type="heading.default">
									<div class="elementor-widget-container">
										<h2 class="elementor-heading-title elementor-size-default">Useful Links</h2>
									</div>
								</div>
								<div class="elementor-element elementor-element-c7f11fd elementor-widget elementor-widget-vl-nav-menu" data-id="c7f11fd" data-element_type="widget" data-widget_type="vl-nav-menu.default">
									<div class="elementor-widget-container">


										<div class="vlcore-nav-menu">
											<div class="vlcore-nav-menu-nav vlcore-desktop-menu vlcore-menu-vertical">
												<nav>
													<ul id="menu-1-c7f11fd" class="vl-nav-menu ">
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-576"><a href="../../team/index.htm">Team</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-577"><a href="../../testimonials/index.htm">Testimonials</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-578"><a href="../../contact-us/index.htm">Contact Us</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-579"><a href="../../our-projects/index.htm">Projects</a></li>
														<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-580"><a href="../../our-services/index.htm">Services</a></li>
													</ul>
												</nav>
											</div>

										</div>





									</div>
								</div>
							</div>
							<div class="elementor-element elementor-element-3088743 e-con-full e-flex e-con e-child" data-id="3088743" data-element_type="container">
								<div class="elementor-element elementor-element-4497013 elementor-widget elementor-widget-heading" data-id="4497013" data-element_type="widget" data-widget_type="heading.default">
									<div class="elementor-widget-container">
										<h2 class="elementor-heading-title elementor-size-default">Contact Us</h2>
									</div>
								</div>
								<div class="elementor-element elementor-element-b57c8e7 elementor-position-left elementor-mobile-position-left elementor-vertical-align-middle elementor-view-default elementor-widget elementor-widget-icon-box" data-id="b57c8e7" data-element_type="widget" data-widget_type="icon-box.default">
									<div class="elementor-widget-container">
										<div class="elementor-icon-box-wrapper">

											<div class="elementor-icon-box-icon">
												<span class="elementor-icon">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
														<path d="M20.9992 21.9955H3L3.0008 15L9 12V10H15V12L20.9992 15V21.9955Z" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M14 17C14 18.1046 13.1046 19 12 19C10.8954 19 10 18.1046 10 17C10 15.8954 10.8954 15 12 15C13.1046 15 14 15.8954 14 17Z" stroke="#0D0E10" stroke-width="1.5"></path>
														<path d="M16.8338 8H16.0838V8.51097L16.5593 8.69797L16.8338 8ZM21.9196 10L21.6451 10.698C21.8633 10.7837 22.1089 10.7626 22.3092 10.6409C22.5095 10.5191 22.6413 10.3108 22.6656 10.0776L21.9196 10ZM7.16754 8L7.44199 8.69798L7.91754 8.51099V8H7.16754ZM2.08173 9.99979L1.33576 10.0774C1.36002 10.3105 1.49186 10.5189 1.69213 10.6407C1.89239 10.7624 2.13806 10.7835 2.35618 10.6978L2.08173 9.99979ZM20.774 4.52212C19.7496 3.85465 18.6221 3.31114 17.0264 2.88708L16.6412 4.33677C18.0799 4.71909 19.0612 5.19637 19.9548 5.77872L20.774 4.52212ZM16.0838 3.61193V8H17.5838V3.61193H16.0838ZM16.5593 8.69797L21.6451 10.698L22.1941 9.30203L17.1083 7.30203L16.5593 8.69797ZM22.6656 10.0776C22.8284 8.51312 22.9951 5.97054 20.774 4.52212L19.9548 5.77872C21.3369 6.67993 21.3454 8.27175 21.1737 9.92237L22.6656 10.0776ZM17.0264 2.88708C15.4223 2.46079 13.7093 2.24938 12.0004 2.25V3.75C13.5882 3.74943 15.1715 3.94619 16.6412 4.33677L17.0264 2.88708ZM4.04651 5.77851C4.9402 5.19616 5.92149 4.71888 7.36016 4.33656L6.97491 2.88687C5.37923 3.31092 4.25194 3.8543 3.2276 4.52177L4.04651 5.77851ZM6.41754 3.61171V8H7.91754V3.61171H6.41754ZM6.89309 7.30202L1.80728 9.30181L2.35618 10.6978L7.44199 8.69798L6.89309 7.30202ZM2.8277 9.92216C2.65592 8.27154 2.66449 6.67972 4.04651 5.77851L3.2276 4.52177C1.00643 5.97019 1.17294 8.51291 1.33576 10.0774L2.8277 9.92216ZM7.36016 4.33656C8.82985 3.94599 10.4125 3.74942 12.0004 3.75V2.25C10.2916 2.24938 8.5791 2.46056 6.97491 2.88687L7.36016 4.33656Z" fill="#0D0E10"></path>
													</svg> </span>
											</div>

											<div class="elementor-icon-box-content">

												<h3 class="elementor-icon-box-title">
													<span>
														0500 222 333 </span>
												</h3>


											</div>

										</div>
									</div>
								</div>
								<div class="elementor-element elementor-element-eb05770 elementor-position-left elementor-mobile-position-left elementor-vertical-align-middle elementor-view-default elementor-widget elementor-widget-icon-box" data-id="eb05770" data-element_type="widget" data-widget_type="icon-box.default">
									<div class="elementor-widget-container">
										<div class="elementor-icon-box-wrapper">

											<div class="elementor-icon-box-icon">
												<span class="elementor-icon">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
														<path d="M14.05 6C15.0268 6.19057 15.9244 6.66826 16.6281 7.37194C17.3318 8.07561 17.8095 8.97326 18 9.95M14.05 2C16.0793 2.22544 17.9716 3.13417 19.4163 4.57701C20.8609 6.01984 21.7721 7.91101 22 9.94M18.5 21C9.93959 21 3 14.0604 3 5.5C3 5.11378 3.01413 4.73086 3.04189 4.35173C3.07375 3.91662 3.08968 3.69907 3.2037 3.50103C3.29814 3.33701 3.4655 3.18146 3.63598 3.09925C3.84181 3 4.08188 3 4.56201 3H7.37932C7.78308 3 7.98496 3 8.15802 3.06645C8.31089 3.12515 8.44701 3.22049 8.55442 3.3441C8.67601 3.48403 8.745 3.67376 8.88299 4.05321L10.0491 7.26005C10.2096 7.70153 10.2899 7.92227 10.2763 8.1317C10.2643 8.31637 10.2012 8.49408 10.0942 8.64506C9.97286 8.81628 9.77145 8.93713 9.36863 9.17882L8 10C9.2019 12.6489 11.3501 14.7999 14 16L14.8212 14.6314C15.0629 14.2285 15.1837 14.0271 15.3549 13.9058C15.5059 13.7988 15.6836 13.7357 15.8683 13.7237C16.0777 13.7101 16.2985 13.7904 16.74 13.9509L19.9468 15.117C20.3262 15.255 20.516 15.324 20.6559 15.4456C20.7795 15.553 20.8749 15.6891 20.9335 15.842C21 16.015 21 16.2169 21 16.6207V19.438C21 19.9181 21 20.1582 20.9007 20.364C20.8185 20.5345 20.663 20.7019 20.499 20.7963C20.3009 20.9103 20.0834 20.9262 19.6483 20.9581C19.2691 20.9859 18.8862 21 18.5 21Z" stroke="#0D0E10" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"></path>
													</svg> </span>
											</div>

											<div class="elementor-icon-box-content">

												<h3 class="elementor-icon-box-title">
													<span>
														03 5658 8547 </span>
												</h3>


											</div>

										</div>
									</div>
								</div>
								<div class="elementor-element elementor-element-b225fc5 elementor-position-left elementor-mobile-position-left elementor-vertical-align-middle elementor-view-default elementor-widget elementor-widget-icon-box" data-id="b225fc5" data-element_type="widget" data-widget_type="icon-box.default">
									<div class="elementor-widget-container">
										<div class="elementor-icon-box-wrapper">

											<div class="elementor-icon-box-icon">
												<span class="elementor-icon">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
														<g clip-path="url(#clip0_10758_13178)">
															<path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6ZM20 6L12 10.99L4 6H20ZM20 18H4V8L12 13L20 8V18Z" fill="#0D0E10"></path>
														</g>
														<defs>
															<clippath id="clip0_10758_13178">
																<rect width="24" height="24" fill="white"></rect>
															</clippath>
														</defs>
													</svg> </span>
											</div>

											<div class="elementor-icon-box-content">

												<h3 class="elementor-icon-box-title">
													<span>
														admin@techxen.org </span>
												</h3>


											</div>

										</div>
									</div>
								</div>
								<div class="elementor-element elementor-element-df89fa0 elementor-position-left elementor-mobile-position-left elementor-vertical-align-middle elementor-view-default elementor-widget elementor-widget-icon-box" data-id="df89fa0" data-element_type="widget" data-widget_type="icon-box.default">
									<div class="elementor-widget-container">
										<div class="elementor-icon-box-wrapper">

											<div class="elementor-icon-box-icon">
												<span class="elementor-icon">
													<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
														<path d="M12.5 19V22" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M10 22H15" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M13.5 16C9.63401 16 6.5 12.866 6.5 9C6.5 5.13401 9.63401 2 13.5 2C17.366 2 20.5 5.13401 20.5 9C20.5 12.866 17.366 16 13.5 16Z" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M8.5 4C9.15431 4.0385 9.49236 4.35899 10.0735 4.97301C11.1231 6.08206 12.1727 6.1746 12.8724 5.80492C13.922 5.2504 13.04 4.35221 14.2719 3.86409C15.0748 3.54595 15.1868 2.68026 14.7399 2" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M20 10C18.5 10 18.2338 11.2468 17 11C14.5 10.5 13.7916 11.0589 13.7916 12.2511C13.7916 13.4432 13.7916 13.4432 13.2717 14.3373C12.9335 14.9189 12.8153 15.5004 13.4894 16" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
														<path d="M6.5 2C4.64864 3.79995 3.5 6.3082 3.5 9.08251C3.5 14.5598 7.97715 19 13.5 19C16.2255 19 18.6962 17.9187 20.5 16.165" stroke="#0D0E10" stroke-width="1.5" stroke-linejoin="round"></path>
													</svg> </span>
											</div>

											<div class="elementor-icon-box-content">

												<h3 class="elementor-icon-box-title">
													<span>
														www.techxen.org </span>
												</h3>


											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="elementor-element elementor-element-02b5d49 e-flex e-con-boxed e-con e-child" data-id="02b5d49" data-element_type="container">
				<div class="e-con-inner">
					<div class="elementor-element elementor-element-793409a e-con-full e-flex e-con e-child" data-id="793409a" data-element_type="container">
						<div class="elementor-element elementor-element-8b3001a e-con-full e-flex e-con e-child" data-id="8b3001a" data-element_type="container">
							<div class="elementor-element elementor-element-ea4ceb7 elementor-widget elementor-widget-text-editor" data-id="ea4ceb7" data-element_type="widget" data-widget_type="text-editor.default">
								<div class="elementor-widget-container">
									Copyright @2025 TechXen.All Rights Reserved </div>
							</div>
						</div>
						<div class="elementor-element elementor-element-31d7839 e-con-full e-flex e-con e-child" data-id="31d7839" data-element_type="container">
							<div class="elementor-element elementor-element-64fe566 elementor-widget elementor-widget-vl-nav-menu" data-id="64fe566" data-element_type="widget" data-widget_type="vl-nav-menu.default">
								<div class="elementor-widget-container">


									<div class="vlcore-simple-menu">
										<nav>
											<ul id="menu-1-64fe566" class="vl-nav-menu ">
												<li id="menu-item-68" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-68"><a href="#">Privacy &#038; Policy</a></li>
												<li id="menu-item-69" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-69"><a href="#">Terms &#038; Conditions</a></li>
											</ul>
										</nav>
									</div>






								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script type="speculationrules">
		{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"\/*"},{"not":{"href_matches":["\/wp-*.php","\/wp-admin\/*","\/wp-content\/uploads\/*","\/wp-content\/*","\/wp-content\/plugins\/*","\/wp-content\/themes\/techxen\/*","\/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>
	<script>
		const lazyloadRunObserver = () => {
			const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
			const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						let lazyloadBackground = entry.target;
						if (lazyloadBackground) {
							lazyloadBackground.classList.add('e-lazyloaded');
						}
						lazyloadBackgroundObserver.unobserve(entry.target);
					}
				});
			}, {
				rootMargin: '200px 0px 200px 0px'
			});
			lazyloadBackgrounds.forEach((lazyloadBackground) => {
				lazyloadBackgroundObserver.observe(lazyloadBackground);
			});
		};
		const events = [
			'DOMContentLoaded',
			'elementor/lazyload/observe',
		];
		events.forEach((event) => {
			document.addEventListener(event, lazyloadRunObserver);
		});
	</script>
	<link rel='stylesheet' id='elementor-post-194-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/css/post-194.css?ver=1753338558' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-post-214-css' href='https://techxen.fleexstudio.com/wp-content/uploads/elementor/css/post-214.css?ver=1753338558' type='text/css' media='all'>
	<link rel='stylesheet' id='widget-social-icons-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/widget-social-icons.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='e-apple-webkit-css' href='https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/css/conditionals/apple-webkit.min.css?ver=3.30.3' type='text/css' media='all'>
	<link rel='stylesheet' id='elementor-icons-tp-fontawesome-icons-css' href='https://techxen.fleexstudio.com/wp-content/plugins/vl-core/assets/css/fontawesome-all.min.css?ver=1.0.0' type='text/css' media='all'>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-includes/js/dist/hooks.min.js?ver=4d63a3d491d11ffd8ac6" id="wp-hooks-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-includes/js/dist/i18n.min.js?ver=5e580eb46a90c2b997e6" id="wp-i18n-js"></script>
	<script type="text/javascript" id="wp-i18n-js-after">
		/* <![CDATA[ */
		wp.i18n.setLocaleData({
			'text direction\u0004ltr': ['ltr']
		});
		/* ]]> */
	</script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/contact-form-7/includes/swv/js/index.js?ver=6.1" id="swv-js"></script>
	<script type="text/javascript" id="contact-form-7-js-before">
		/* <![CDATA[ */
		var wpcf7 = {
			"api": {
				"root": "https:\/\/techxen.fleexstudio.com\/wp-json\/",
				"namespace": "contact-form-7\/v1"
			},
			"cached": 1
		};
		/* ]]> */
	</script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/contact-form-7/includes/js/index.js?ver=6.1" id="contact-form-7-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/waypoints.js?ver=6.8.2" id="waypoints-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/bootstrap-bundle.js?ver=6.8.2" id="bootstrap-bundle-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/magnific-popup.js?ver=6.8.2" id="magnific-popup-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/owl.carousel.min.js?ver=6.8.2" id="owl-carousel-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/swiper-bundle.js?ver=6.8.2" id="swiperjs-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/slick-slider.js?ver=6.8.2" id="slick-slider-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/nice-select.js?ver=6.8.2" id="nice-select-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/jquery.countup.js?ver=6.8.2" id="j-counterup-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/aos.js?ver=6.8.2" id="aos-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/gsap.min.js?ver=6.8.2" id="gsap-main-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/ScrollTrigger.min.js?ver=6.8.2" id="scrolltriger-js-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/Splitetext.js?ver=6.8.2" id="splitetext-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/SmoothScroll.js?ver=6.8.2" id="smoothscroll-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/text-animation.js?ver=6.8.2" id="text-animation-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/ripple-btn.js?ver=6.8.2" id="ripple-btn-js-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/mobile-menu.js?ver=6.8.2" id="mobile-menu-js-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js/theme-core.js?ver=6.8.2" id="techxen-core-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/themes/techxen/assets/js//theme-js/main.js?ver=6.8.2" id="techxen-main-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/js/webpack.runtime.min.js?ver=3.30.3" id="elementor-webpack-runtime-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/js/frontend-modules.min.js?ver=3.30.3" id="elementor-frontend-modules-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-includes/js/jquery/ui/core.min.js?ver=1.13.3" id="jquery-ui-core-js"></script>
	<script type="text/javascript" id="elementor-frontend-js-before">
		/* <![CDATA[ */
		var elementorFrontendConfig = {
			"environmentMode": {
				"edit": false,
				"wpPreview": false,
				"isScriptDebug": false
			},
			"i18n": {
				"shareOnFacebook": "Share on Facebook",
				"shareOnTwitter": "Share on Twitter",
				"pinIt": "Pin it",
				"download": "Download",
				"downloadImage": "Download image",
				"fullscreen": "Fullscreen",
				"zoom": "Zoom",
				"share": "Share",
				"playVideo": "Play Video",
				"previous": "Previous",
				"next": "Next",
				"close": "Close",
				"a11yCarouselPrevSlideMessage": "Previous slide",
				"a11yCarouselNextSlideMessage": "Next slide",
				"a11yCarouselFirstSlideMessage": "This is the first slide",
				"a11yCarouselLastSlideMessage": "This is the last slide",
				"a11yCarouselPaginationBulletMessage": "Go to slide"
			},
			"is_rtl": false,
			"breakpoints": {
				"xs": 0,
				"sm": 480,
				"md": 768,
				"lg": 1025,
				"xl": 1440,
				"xxl": 1600
			},
			"responsive": {
				"breakpoints": {
					"mobile": {
						"label": "Mobile Portrait",
						"value": 767,
						"default_value": 767,
						"direction": "max",
						"is_enabled": true
					},
					"mobile_extra": {
						"label": "Mobile Landscape",
						"value": 880,
						"default_value": 880,
						"direction": "max",
						"is_enabled": false
					},
					"tablet": {
						"label": "Tablet Portrait",
						"value": 1024,
						"default_value": 1024,
						"direction": "max",
						"is_enabled": true
					},
					"tablet_extra": {
						"label": "Tablet Landscape",
						"value": 1200,
						"default_value": 1200,
						"direction": "max",
						"is_enabled": false
					},
					"laptop": {
						"label": "Laptop",
						"value": 1366,
						"default_value": 1366,
						"direction": "max",
						"is_enabled": false
					},
					"widescreen": {
						"label": "Widescreen",
						"value": 2400,
						"default_value": 2400,
						"direction": "min",
						"is_enabled": false
					}
				},
				"hasCustomBreakpoints": false
			},
			"version": "3.30.3",
			"is_static": false,
			"experimentalFeatures": {
				"e_font_icon_svg": true,
				"additional_custom_breakpoints": true,
				"container": true,
				"nested-elements": true,
				"e_element_cache": true,
				"home_screen": true,
				"global_classes_should_enforce_capabilities": true,
				"cloud-library": true,
				"e_opt_in_v4_page": true
			},
			"urls": {
				"assets": "https:\/\/techxen.fleexstudio.com\/wp-content\/plugins\/elementor\/assets\/",
				"ajaxurl": "https:\/\/techxen.fleexstudio.com\/wp-admin\/admin-ajax.php",
				"uploadUrl": "https:\/\/techxen.fleexstudio.com\/wp-content\/uploads"
			},
			"nonces": {
				"floatingButtonsClickTracking": "fb5183a4b8"
			},
			"swiperClass": "swiper",
			"settings": {
				"page": [],
				"editorPreferences": []
			},
			"kit": {
				"active_breakpoints": ["viewport_mobile", "viewport_tablet"],
				"global_image_lightbox": "yes",
				"lightbox_enable_counter": "yes",
				"lightbox_enable_fullscreen": "yes",
				"lightbox_enable_zoom": "yes",
				"lightbox_enable_share": "yes",
				"lightbox_title_src": "title",
				"lightbox_description_src": "description"
			},
			"post": {
				"id": 128,
				"title": "Custom%20Software%20Development%20%E2%80%93%20TechXen",
				"excerpt": "",
				"featuredImage": "https:\/\/techxen.fleexstudio.com\/wp-content\/uploads\/2025\/03\/solution-img2.png"
			}
		};
		/* ]]> */
	</script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/elementor/assets/js/frontend.min.js?ver=3.30.3" id="elementor-frontend-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/vl-core/assets/js/hello-world.js?ver=6.8.2" id="vlcore-js"></script>
	<script type="text/javascript" src="https://techxen.fleexstudio.com/wp-content/plugins/vl-core/assets/js/vl-nav-menu.js?ver=6.8.2" id="vl_nav_menu-js"></script>
</body>

</html>


<!-- Page cached by LiteSpeed Cache 7.2 on 2025-08-07 20:26:59 -->