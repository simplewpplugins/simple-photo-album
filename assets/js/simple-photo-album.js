/*!
 * Simple Photo Album - lightbox (1.3.0)
 * Dependency free. Replaces Fancybox 3 used up to 1.2.x.
 *
 * Why the "two lightboxes" bug happened in 1.2.x:
 * Fancybox binds a global handler to every [data-fancybox] link. When a theme or
 * another plugin loads its own copy of Fancybox (or any lightbox that grabs links
 * to image files, e.g. Elementor), both handlers fire and two viewers open.
 *
 * Fix: we listen on `window` in the CAPTURE phase, which runs before any handler
 * bound on document/body/the link itself, and stop the event there. Other scripts
 * never see clicks on album photos, so only this lightbox can open.
 */
( function( window, document ) {
	'use strict';

	/* Guard against the file being loaded twice (e.g. by optimisation plugins). */
	if ( window.SimpaLightbox ) { return; }

	var defaults = {
		thumbs: true,
		captions: true,
		download: false,
		protect: true,
		slideshow: true,
		slideshowSpeed: 4000,
		loop: true,
		selector: '[data-simpa-lightbox], .simpa-gallery-container a[data-fancybox]',
		i18n: {
			dialog: 'Image viewer', close: 'Close (Esc)', prev: 'Previous image', next: 'Next image',
			zoomIn: 'Zoom in', zoomOut: 'Zoom out', play: 'Start slideshow', pause: 'Pause slideshow',
			fullscreen: 'Toggle fullscreen', download: 'Download image', counter: '%1$s / %2$s',
			error: 'This image could not be loaded.', thumbs: 'Thumbnails'
		}
	};

	var S = extend( extend( {}, defaults ), window.simpaLightboxSettings || {} );
	S.i18n = extend( extend( {}, defaults.i18n ), ( window.simpaLightboxSettings || {} ).i18n || {} );

	var ICONS = {
		close: '<path d="M6 6l12 12M18 6L6 18"/>',
		prev: '<path d="M15 5l-7 7 7 7"/>',
		next: '<path d="M9 5l7 7-7 7"/>',
		zoomIn: '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2M11 8.5v5M8.5 11h5"/>',
		zoomOut: '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2M8.5 11h5"/>',
		play: '<path d="M8 5.5v13l10.5-6.5z"/>',
		pause: '<path d="M8.5 5.5v13M15.5 5.5v13"/>',
		fullscreen: '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
		download: '<path d="M12 4v11M7 10.5l5 5 5-5M5 20h14"/>'
	};

	var state = {
		open: false, items: [], index: 0, trigger: null, token: 0,
		zoomed: false, playing: false, timer: null, pushed: false, built: false
	};

	var ui = {};

	/* ------------------------------------------------------------------ utils */

	function extend( a, b ) { for ( var k in b ) { if ( Object.prototype.hasOwnProperty.call( b, k ) ) { a[ k ] = b[ k ]; } } return a; }

	function fmt( str ) {
		var args = Array.prototype.slice.call( arguments, 1 );
		return String( str ).replace( /%(\d+)\$s/g, function( m, n ) { return args[ n - 1 ]; } ).replace( /%s/, args[0] );
	}

	function svg( name ) {
		return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + ICONS[ name ] + '</svg>';
	}

	function cssEscape( v ) {
		return ( window.CSS && CSS.escape ) ? CSS.escape( v ) : String( v ).replace( /["\\]/g, '\\$&' );
	}

	function button( cls, label, icon ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'simpa-lb__btn ' + cls;
		b.setAttribute( 'aria-label', label );
		b.title = label;
		b.innerHTML = svg( icon );
		return b;
	}

	function setButton( b, label, icon ) {
		b.innerHTML = svg( icon );
		b.setAttribute( 'aria-label', label );
		b.title = label;
	}

	function fullscreenEl() { return document.fullscreenElement || document.webkitFullscreenElement || null; }

	function exitFullscreen() {
		var fn = document.exitFullscreen || document.webkitExitFullscreen;
		if ( fn ) { try { var p = fn.call( document ); if ( p && p.catch ) { p.catch( function() {} ); } } catch ( err ) {} }
	}

	function canFullscreen() {
		var d = document.documentElement;
		return !! ( d.requestFullscreen || d.webkitRequestFullscreen );
	}

	var reduceMotion = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );

	/* ------------------------------------------------------------------ build */

	function build() {
		if ( state.built ) { return; }
		state.built = true;

		var lb = ui.root = document.createElement( 'div' );
		lb.className = 'simpa-lb';
		lb.setAttribute( 'role', 'dialog' );
		lb.setAttribute( 'aria-modal', 'true' );
		lb.setAttribute( 'aria-label', S.i18n.dialog );
		lb.setAttribute( 'tabindex', '-1' );
		lb.hidden = true;

		lb.innerHTML =
			'<div class="simpa-lb__bg"></div>' +
			'<div class="simpa-lb__viewport">' +
				'<img class="simpa-lb__img" alt="" decoding="async" draggable="false">' +
				'<div class="simpa-lb__spinner" aria-hidden="true"></div>' +
				'<p class="simpa-lb__error" role="alert"></p>' +
			'</div>' +
			'<div class="simpa-lb__top">' +
				'<div class="simpa-lb__counter" aria-live="polite"></div>' +
				'<div class="simpa-lb__tools"></div>' +
			'</div>' +
			'<div class="simpa-lb__bottom">' +
				'<div class="simpa-lb__caption"></div>' +
				'<div class="simpa-lb__thumbs" role="group"></div>' +
			'</div>';

		ui.bg = lb.querySelector( '.simpa-lb__bg' );
		ui.counter = lb.querySelector( '.simpa-lb__counter' );
		ui.tools = lb.querySelector( '.simpa-lb__tools' );
		ui.viewport = lb.querySelector( '.simpa-lb__viewport' );
		ui.img = lb.querySelector( '.simpa-lb__img' );
		ui.error = lb.querySelector( '.simpa-lb__error' );
		ui.caption = lb.querySelector( '.simpa-lb__caption' );
		ui.thumbs = lb.querySelector( '.simpa-lb__thumbs' );
		ui.thumbs.setAttribute( 'aria-label', S.i18n.thumbs );
		ui.error.textContent = S.i18n.error;

		ui.zoom = button( 'simpa-lb__zoom', S.i18n.zoomIn, 'zoomIn' );
		ui.play = button( 'simpa-lb__play', S.i18n.play, 'play' );
		ui.fs = button( 'simpa-lb__fs', S.i18n.fullscreen, 'fullscreen' );
		ui.close = button( 'simpa-lb__close', S.i18n.close, 'close' );
		ui.prev = button( 'simpa-lb__nav simpa-lb__prev', S.i18n.prev, 'prev' );
		ui.next = button( 'simpa-lb__nav simpa-lb__next', S.i18n.next, 'next' );

		ui.download = document.createElement( 'a' );
		ui.download.className = 'simpa-lb__btn simpa-lb__download';
		ui.download.setAttribute( 'download', '' );
		ui.download.setAttribute( 'aria-label', S.i18n.download );
		ui.download.title = S.i18n.download;
		ui.download.target = '_blank';
		ui.download.rel = 'noopener';
		ui.download.innerHTML = svg( 'download' );

		ui.tools.appendChild( ui.zoom );
		if ( S.slideshow ) { ui.tools.appendChild( ui.play ); }
		if ( canFullscreen() ) { ui.tools.appendChild( ui.fs ); }
		if ( S.download ) { ui.tools.appendChild( ui.download ); }
		ui.tools.appendChild( ui.close );
		lb.appendChild( ui.prev );
		lb.appendChild( ui.next );

		if ( reduceMotion ) { lb.classList.add( 'is-reduced-motion' ); }

		document.body.appendChild( lb );

		ui.close.addEventListener( 'click', function() { close(); } );
		ui.prev.addEventListener( 'click', function() { go( -1, true ); } );
		ui.next.addEventListener( 'click', function() { go( 1, true ); } );
		ui.zoom.addEventListener( 'click', function() { toggleZoom(); } );
		ui.play.addEventListener( 'click', function() { if ( state.playing ) { stopSlideshow(); } else { startSlideshow(); } } );
		ui.fs.addEventListener( 'click', toggleFullscreen );
		ui.thumbs.addEventListener( 'click', function( e ) {
			var t = e.target.closest( '.simpa-lb__thumb' );
			if ( t ) { var i = parseInt( t.getAttribute( 'data-index' ), 10 ); show( i, i > state.index ? 1 : -1 ); }
		} );

		if ( S.protect ) {
			ui.img.addEventListener( 'contextmenu', function( e ) { e.preventDefault(); } );
		}
		ui.img.addEventListener( 'dragstart', function( e ) { e.preventDefault(); } );

		bindGestures();

		document.addEventListener( 'keydown', onKey );
		window.addEventListener( 'popstate', function() { if ( state.open ) { state.pushed = false; close(); } } );
		window.addEventListener( 'resize', function() { if ( state.open ) { updateZoomAvailability(); } } );
		document.addEventListener( 'fullscreenchange', syncFullscreen );
		document.addEventListener( 'webkitfullscreenchange', syncFullscreen );
	}

	/* ------------------------------------------------------------------ items */

	function itemFromLink( a ) {
		var img = a.querySelector( 'img' );
		return {
			src: a.getAttribute( 'href' ),
			srcset: a.getAttribute( 'data-srcset' ) || '',
			w: parseInt( a.getAttribute( 'data-width' ), 10 ) || 0,
			h: parseInt( a.getAttribute( 'data-height' ), 10 ) || 0,
			caption: a.getAttribute( 'data-caption' ) || '',
			alt: a.getAttribute( 'data-alt' ) || ( img ? img.getAttribute( 'alt' ) : '' ) || a.getAttribute( 'data-title' ) || '',
			thumb: img ? ( img.currentSrc || img.getAttribute( 'src' ) ) : a.getAttribute( 'href' ),
			el: a
		};
	}

	function collect( link ) {
		var group = link.getAttribute( 'data-simpa-lightbox' );
		var nodes;

		if ( group ) {
			nodes = document.querySelectorAll( '[data-simpa-lightbox="' + cssEscape( group ) + '"]' );
		} else {
			/* Theme templates copied from 1.2.x still use data-fancybox. */
			var scope = link.closest( '.simpa-gallery-container' ) || document;
			var fb = link.getAttribute( 'data-fancybox' );
			nodes = fb ? scope.querySelectorAll( 'a[data-fancybox="' + cssEscape( fb ) + '"]' ) : [ link ];
		}

		/* Skip photos hidden by the category filter. */
		nodes = Array.prototype.slice.call( nodes ).filter( function( n ) { return n === link || ! n.closest( '[hidden]' ); } );
		return { items: nodes.map( itemFromLink ), index: Math.max( 0, nodes.indexOf( link ) ) };
	}

	/* ------------------------------------------------------------------ open / close */

	function open( items, index, trigger ) {
		if ( ! items || ! items.length ) { return; }
		build();

		state.items = items;
		state.trigger = trigger || document.activeElement;

		var many = items.length > 1;
		ui.root.classList.toggle( 'is-single', ! many );
		ui.root.classList.toggle( 'has-thumbs', !! ( S.thumbs && many ) );
		renderThumbs();

		if ( ! state.open ) {
			state.open = true;
			lockScroll( true );
			ui.root.hidden = false;
			void ui.root.offsetWidth; // start CSS transition
			ui.root.classList.add( 'is-open' );
			try { ui.root.focus( { preventScroll: true } ); } catch ( err ) { ui.root.focus(); }

			try {
				if ( window.history && history.pushState ) {
					history.pushState( { simpaLightbox: true }, '' );
					state.pushed = true;
				}
			} catch ( err ) { state.pushed = false; }
		}

		show( index || 0, 0 );
		emit( 'simpa:lightbox:open' );
	}

	function close() {
		if ( ! state.open ) { return; }
		state.open = false;
		state.token++;
		stopSlideshow();
		resetZoom();
		if ( fullscreenEl() ) { exitFullscreen(); }

		ui.root.classList.remove( 'is-open', 'is-loading' );
		setTimeout( function() {
			if ( state.open ) { return; }
			ui.root.hidden = true;
			ui.img.removeAttribute( 'srcset' );
			ui.img.removeAttribute( 'src' );
			ui.img.classList.remove( 'is-visible', 'from-next', 'from-prev' );
			lockScroll( false );
		}, reduceMotion ? 0 : 220 );

		if ( state.pushed ) {
			state.pushed = false;
			try { history.back(); } catch ( err ) {}
		}

		if ( state.trigger && state.trigger.focus ) {
			try { state.trigger.focus( { preventScroll: true } ); } catch ( err ) { state.trigger.focus(); }
		}
		emit( 'simpa:lightbox:close' );
	}

	var savedPadding = '';
	function lockScroll( on ) {
		var html = document.documentElement;
		if ( on ) {
			var sb = window.innerWidth - html.clientWidth;
			savedPadding = document.body.style.paddingRight;
			if ( sb > 0 ) { document.body.style.paddingRight = sb + 'px'; }
			html.classList.add( 'simpa-lb-open' );
		} else {
			html.classList.remove( 'simpa-lb-open' );
			document.body.style.paddingRight = savedPadding;
		}
	}

	function emit( name ) {
		try {
			ui.root.dispatchEvent( new CustomEvent( name, { bubbles: true, detail: { index: state.index, item: state.items[ state.index ] } } ) );
		} catch ( err ) {}
	}

	/* ------------------------------------------------------------------ navigation */

	function go( step, manual ) {
		if ( manual && state.playing ) { restartSlideshowTimer(); }
		show( state.index + step, step );
	}

	function show( i, dir ) {
		var n = state.items.length;
		if ( ! n ) { return; }

		if ( S.loop ) {
			i = ( i % n + n ) % n;
		} else if ( i < 0 || i >= n ) {
			return;
		}

		var item = state.items[ i ];
		var token = ++state.token;
		var root = ui.root;
		state.index = i;

		resetZoom();
		updateChrome();

		root.classList.remove( 'is-error' );
		var spinnerTimer = setTimeout( function() { if ( token === state.token ) { root.classList.add( 'is-loading' ); } }, 120 );

		ui.img.classList.remove( 'is-visible', 'from-next', 'from-prev' );

		var pre = new Image();
		if ( item.srcset ) { pre.sizes = '100vw'; pre.srcset = item.srcset; }

		pre.onload = function() {
			if ( token !== state.token ) { return; }
			clearTimeout( spinnerTimer );
			root.classList.remove( 'is-loading' );
			ui.img.alt = item.alt;
			if ( item.srcset ) { ui.img.sizes = '100vw'; ui.img.srcset = item.srcset; } else { ui.img.removeAttribute( 'srcset' ); }
			ui.img.src = item.src;
			void ui.img.offsetWidth;
			ui.img.classList.add( 'is-visible' );
			if ( dir > 0 ) { ui.img.classList.add( 'from-next' ); } else if ( dir < 0 ) { ui.img.classList.add( 'from-prev' ); }
			updateZoomAvailability();
			preloadNeighbours();
			if ( state.playing ) { restartSlideshowTimer(); }
			emit( 'simpa:lightbox:change' );
		};

		pre.onerror = function() {
			if ( token !== state.token ) { return; }
			clearTimeout( spinnerTimer );
			root.classList.remove( 'is-loading' );
			root.classList.add( 'is-error' );
			ui.img.removeAttribute( 'srcset' );
			ui.img.removeAttribute( 'src' );
			ui.zoom.disabled = true;
			if ( state.playing ) { restartSlideshowTimer(); }
		};

		pre.src = item.src;
	}

	function preloadNeighbours() {
		var n = state.items.length;
		if ( n < 2 ) { return; }
		[ 1, -1 ].forEach( function( d ) {
			var it = state.items[ ( ( state.index + d ) % n + n ) % n ];
			var p = new Image();
			if ( it.srcset ) { p.sizes = '100vw'; p.srcset = it.srcset; }
			p.src = it.src;
		} );
	}

	function updateChrome() {
		var n = state.items.length, i = state.index, item = state.items[ i ];

		ui.counter.textContent = n > 1 ? fmt( S.i18n.counter, i + 1, n ) : '';

		var cap = S.captions ? item.caption : '';
		ui.caption.textContent = cap;
		ui.root.classList.toggle( 'has-caption', !! cap );

		ui.download.href = item.src;

		if ( ! S.loop ) {
			ui.prev.disabled = i === 0;
			ui.next.disabled = i === n - 1;
		}

		if ( ui.root.classList.contains( 'has-thumbs' ) ) {
			var thumbs = ui.thumbs.children, active = thumbs[ i ];
			for ( var t = 0; t < thumbs.length; t++ ) {
				thumbs[ t ].classList.toggle( 'is-active', t === i );
				thumbs[ t ].setAttribute( 'aria-current', t === i ? 'true' : 'false' );
			}
			if ( active ) {
				var left = active.offsetLeft - ( ui.thumbs.clientWidth - active.offsetWidth ) / 2;
				if ( ui.thumbs.scrollTo ) {
					ui.thumbs.scrollTo( { left: left, behavior: reduceMotion ? 'auto' : 'smooth' } );
				} else {
					ui.thumbs.scrollLeft = left;
				}
			}
		}
	}

	function renderThumbs() {
		ui.thumbs.innerHTML = '';
		if ( ! ui.root.classList.contains( 'has-thumbs' ) ) { return; }
		var frag = document.createDocumentFragment();
		state.items.forEach( function( it, i ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.className = 'simpa-lb__thumb';
			b.setAttribute( 'data-index', i );
			b.setAttribute( 'aria-label', fmt( S.i18n.counter, i + 1, state.items.length ) + ( it.alt ? ': ' + it.alt : '' ) );
			var im = document.createElement( 'img' );
			im.src = it.thumb;
			im.alt = '';
			im.loading = 'lazy';
			im.draggable = false;
			b.appendChild( im );
			frag.appendChild( b );
		} );
		ui.thumbs.appendChild( frag );
	}

	/* ------------------------------------------------------------------ slideshow */

	function startSlideshow() {
		if ( state.items.length < 2 ) { return; }
		state.playing = true;
		resetZoom();
		ui.root.classList.add( 'is-playing' );
		setButton( ui.play, S.i18n.pause, 'pause' );
		restartSlideshowTimer();
	}

	function stopSlideshow() {
		state.playing = false;
		clearTimeout( state.timer );
		if ( ! ui.play ) { return; }
		ui.root.classList.remove( 'is-playing' );
		setButton( ui.play, S.i18n.play, 'play' );
	}

	function restartSlideshowTimer() {
		clearTimeout( state.timer );
		state.timer = setTimeout( function() { if ( state.playing && state.open ) { show( state.index + 1, 1 ); } }, S.slideshowSpeed );
	}

	/* ------------------------------------------------------------------ fullscreen */

	function toggleFullscreen() {
		if ( fullscreenEl() ) {
			exitFullscreen();
		} else {
			var r = ui.root.requestFullscreen || ui.root.webkitRequestFullscreen;
			if ( r ) { try { var p = r.call( ui.root ); if ( p && p.catch ) { p.catch( function() {} ); } } catch ( err ) {} }
		}
	}

	function syncFullscreen() {
		if ( ui.root ) { ui.root.classList.toggle( 'is-fullscreen', fullscreenEl() === ui.root ); }
	}

	/* ------------------------------------------------------------------ zoom */

	function fullWidth() {
		var it = state.items[ state.index ];
		return ( it && it.w ) || ui.img.naturalWidth || 0;
	}

	function canZoom() {
		if ( ! ui.img.getAttribute( 'src' ) ) { return false; }
		var r = ui.img.getBoundingClientRect();
		return r.width > 0 && fullWidth() > r.width * 1.15;
	}

	function updateZoomAvailability() {
		if ( state.zoomed ) { return; }
		var ok = canZoom();
		ui.zoom.disabled = ! ok;
		ui.root.classList.toggle( 'can-zoom', ok );
	}

	function toggleZoom( clientX, clientY ) {
		if ( state.zoomed ) { resetZoom(); updateZoomAvailability(); return; }
		if ( ! canZoom() ) { return; }

		var item = state.items[ state.index ];
		var rect = ui.img.getBoundingClientRect();
		var rx = clientX == null ? 0.5 : Math.min( 1, Math.max( 0, ( clientX - rect.left ) / rect.width ) );
		var ry = clientY == null ? 0.5 : Math.min( 1, Math.max( 0, ( clientY - rect.top ) / rect.height ) );

		if ( state.playing ) { stopSlideshow(); }

		state.zoomed = true;
		ui.root.classList.add( 'is-zoomed' );
		setButton( ui.zoom, S.i18n.zoomOut, 'zoomOut' );

		/* Load the original file for full detail. */
		ui.img.removeAttribute( 'srcset' );
		ui.img.src = item.src;
		ui.img.style.width = fullWidth() + 'px';

		var vp = ui.viewport;
		vp.scrollLeft = rx * ui.img.offsetWidth - vp.clientWidth / 2;
		vp.scrollTop = ry * ui.img.offsetHeight - vp.clientHeight / 2;
	}

	function resetZoom() {
		if ( ! state.zoomed ) { return; }
		state.zoomed = false;
		ui.root.classList.remove( 'is-zoomed' );
		ui.img.style.width = '';
		ui.viewport.scrollLeft = 0;
		ui.viewport.scrollTop = 0;
		setButton( ui.zoom, S.i18n.zoomIn, 'zoomIn' );
	}

	/* ------------------------------------------------------------------ gestures */

	function bindGestures() {
		var vp = ui.viewport;
		var g = null;
		var lastTap = 0;

		vp.addEventListener( 'pointerdown', function( e ) {
			if ( e.button !== 0 ) { return; }
			if ( state.zoomed && e.pointerType === 'touch' ) { return; } // native scroll pans
			g = { id: e.pointerId, x: e.clientX, y: e.clientY, t: Date.now(), axis: null, moved: false,
				sl: vp.scrollLeft, st: vp.scrollTop, target: e.target };
			try { vp.setPointerCapture( e.pointerId ); } catch ( err ) {}
		} );

		vp.addEventListener( 'pointermove', function( e ) {
			if ( ! g || e.pointerId !== g.id ) { return; }
			var dx = e.clientX - g.x, dy = e.clientY - g.y;
			if ( ! g.moved && Math.abs( dx ) < 8 && Math.abs( dy ) < 8 ) { return; }
			g.moved = true;

			if ( state.zoomed ) { // mouse drag to pan
				vp.scrollLeft = g.sl - dx;
				vp.scrollTop = g.st - dy;
				ui.root.classList.add( 'is-panning' );
				return;
			}

			if ( ! g.axis ) { g.axis = Math.abs( dx ) > Math.abs( dy ) ? 'x' : 'y'; }
			ui.root.classList.add( 'is-dragging' );

			if ( g.axis === 'x' && state.items.length > 1 ) {
				ui.img.style.transform = 'translate3d(' + dx + 'px,0,0)';
			} else if ( g.axis === 'y' ) {
				ui.img.style.transform = 'translate3d(0,' + dy + 'px,0)';
				ui.bg.style.opacity = String( Math.max( 0.2, 1 - Math.abs( dy ) / 400 ) );
			}
		} );

		function end( e ) {
			if ( ! g || e.pointerId !== g.id ) { return; }
			var dx = e.clientX - g.x, dy = e.clientY - g.y, dt = Math.max( 1, Date.now() - g.t );
			var cur = g;
			g = null;
			ui.root.classList.remove( 'is-dragging', 'is-panning' );
			ui.img.style.transform = '';
			ui.bg.style.opacity = '';

			if ( e.type === 'pointercancel' ) { return; }

			if ( ! cur.moved ) {
				var now = Date.now();
				var onImg = cur.target === ui.img;
				if ( onImg && now - lastTap < 300 ) { // double tap / double click zooms
					lastTap = 0;
					toggleZoom( e.clientX, e.clientY );
					return;
				}
				lastTap = onImg ? now : 0;
				if ( ! onImg && ! state.zoomed ) { close(); } // click on the empty area closes
				return;
			}

			if ( state.zoomed ) { return; }

			var fast = Math.abs( dx ) / dt > 0.5;
			if ( cur.axis === 'x' && state.items.length > 1 && ( Math.abs( dx ) > 60 || fast ) ) {
				go( dx < 0 ? 1 : -1, true );
			} else if ( cur.axis === 'y' && ( Math.abs( dy ) > 110 || Math.abs( dy ) / dt > 0.6 ) ) {
				close(); // swipe up/down to close
			}
		}

		vp.addEventListener( 'pointerup', end );
		vp.addEventListener( 'pointercancel', end );
	}

	/* ------------------------------------------------------------------ keyboard */

	function onKey( e ) {
		if ( ! state.open ) { return; }

		switch ( e.key ) {
			case 'Escape': case 'Esc':
				if ( fullscreenEl() ) { return; } // browser exits fullscreen first
				e.preventDefault();
				if ( state.zoomed ) { resetZoom(); updateZoomAvailability(); } else { close(); }
				return;
			case 'ArrowRight': case 'Right':
				if ( state.zoomed ) { return; }
				e.preventDefault(); go( 1, true ); return;
			case 'ArrowLeft': case 'Left':
				if ( state.zoomed ) { return; }
				e.preventDefault(); go( -1, true ); return;
			case 'Home':
				e.preventDefault(); show( 0, -1 ); return;
			case 'End':
				e.preventDefault(); show( state.items.length - 1, 1 ); return;
			case '+': case '=': case '-': case 'z':
				if ( e.ctrlKey || e.metaKey || e.altKey ) { return; }
				e.preventDefault(); toggleZoom(); return;
			case 'Tab':
				trapFocus( e ); return;
		}
	}

	function trapFocus( e ) {
		var f = Array.prototype.filter.call(
			ui.root.querySelectorAll( 'button, a[href]' ),
			function( el ) { return ! el.disabled && el.offsetParent !== null; }
		);
		if ( ! f.length ) { e.preventDefault(); return; }
		var first = f[0], last = f[ f.length - 1 ];
		if ( e.shiftKey && ( document.activeElement === first || document.activeElement === ui.root ) ) {
			e.preventDefault(); last.focus();
		} else if ( ! e.shiftKey && document.activeElement === last ) {
			e.preventDefault(); first.focus();
		}
	}

	/* ------------------------------------------------------------------ click interception */

	function matchLink( target ) {
		return target && target.closest ? target.closest( S.selector ) : null;
	}

	function onClick( e ) {
		var link = matchLink( e.target );
		if ( ! link ) { return; }

		/*
		 * Capture phase on window: nothing else on the page sees this click.
		 * That is what stops a second (theme / plugin) lightbox from opening.
		 */
		e.stopPropagation();
		if ( e.stopImmediatePropagation ) { e.stopImmediatePropagation(); }

		/* Ctrl/Cmd/Shift/middle click: let the browser open the image in a new tab. */
		if ( e.button > 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) { return; }

		e.preventDefault();
		var c = collect( link );
		open( c.items, c.index, link );
	}

	window.addEventListener( 'click', onClick, true );

	/* A few lightbox scripts open on mousedown / touchend instead of click. */
	[ 'mousedown', 'touchend' ].forEach( function( type ) {
		window.addEventListener( type, function( e ) {
			if ( ! state.open && matchLink( e.target ) ) { e.stopPropagation(); }
		}, true );
	} );

	if ( S.protect ) {
		document.addEventListener( 'contextmenu', function( e ) {
			if ( e.target && e.target.closest && e.target.closest( '.simpa-gallery-container img' ) ) { e.preventDefault(); }
		} );
	}

	/* Public API: SimpaLightbox.open( [ 'a.jpg', { src: 'b.jpg', caption: 'Hi' } ], 0 ) */
	window.SimpaLightbox = {
		open: function( items, index ) {
			open( ( items || [] ).map( function( it ) {
				if ( typeof it === 'string' ) { it = { src: it }; }
				return extend( { srcset: '', caption: '', alt: '', w: 0, h: 0, thumb: it.src }, it );
			} ), index || 0 );
		},
		close: close,
		settings: S
	};

} )( window, document );

/*!
 * Simple Photo Album - filters and "Load More" (1.3.0)
 *
 * 1. Albums grid filtered by category: [simple_photo_album filter="yes"].
 *    Filters instantly in the browser; works with albums.php copied from 1.2.x
 *    (albums are matched by the data-id attribute those templates already have).
 * 2. Portfolio filtered by album: [simple_photo_album view="photos" filter="yes"].
 *    With "Load More", each album's photos come from the server, so the filter
 *    finds every photo, not only the ones loaded so far.
 * The chosen filter is kept in the address (#album-or-category) for sharing.
 */
( function( window, document ) {
	'use strict';

	if ( window.SimpaFilter ) { return; }

	var i18n = ( window.simpaLightboxSettings || {} ).i18n || {};
	var reduceMotion = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );

	function countText( n, noun ) {
		var tpl = noun === 'photos' ?
			( n === 1 ? ( i18n.photoOne || '%s photo' ) : ( i18n.photoMany || '%s photos' ) ) :
			( n === 1 ? ( i18n.filterOne || '%s album' ) : ( i18n.filterMany || '%s albums' ) );
		return tpl.replace( '%s', String( n ) );
	}

	function num( n ) {
		try { return Number( n ).toLocaleString( document.documentElement.lang || undefined ); } catch ( err ) { return String( n ); }
	}

	function emit( el, name, detail ) {
		try { el.dispatchEvent( new CustomEvent( name, { bubbles: true, detail: detail } ) ); } catch ( err ) {}
	}

	/* ------------------------------------------------------------------ Load More */

	function initPaged( wrap ) {
		if ( wrap.simpaPaged ) { return wrap.simpaPaged; }

		var cfg;
		try { cfg = JSON.parse( wrap.getAttribute( 'data-simpa-paged' ) || '' ); } catch ( err ) { return null; }
		if ( ! cfg || ! cfg.url ) { return null; }

		var grid = wrap.querySelector( '.simpa-gallery-container' );
		var box = wrap.querySelector( '.simpa-load-more' );
		if ( ! grid || ! box ) { return null; }

		var btn = box.querySelector( '.simpa-load-more__btn' );
		var label = box.querySelector( '.simpa-load-more__label' );
		var shownEl = box.querySelector( '.simpa-load-more__shown' );
		var totalEl = box.querySelector( '.simpa-load-more__total' );
		var defaultLabel = label ? label.textContent : '';

		var st = { key: '', page: cfg.page || 1, total: cfg.total || 0, shown: grid.querySelectorAll( '.item' ).length, busy: false };
		var cache = {};
		var token = 0;

		function update() {
			if ( btn ) { btn.hidden = st.shown >= st.total; }
			if ( shownEl ) { shownEl.textContent = num( st.shown ); }
			if ( totalEl ) { totalEl.textContent = num( st.total ); }
		}

		function request( key, page ) {
			var q = {};
			for ( var k in cfg.query ) { if ( Object.prototype.hasOwnProperty.call( cfg.query, k ) ) { q[ k ] = cfg.query[ k ]; } }
			q.page = page;
			if ( key ) { q.key = key; }
			var qs = Object.keys( q ).map( function( k ) { return encodeURIComponent( k ) + '=' + encodeURIComponent( q[ k ] ); } ).join( '&' );
			var headers = { Accept: 'application/json' };
			if ( cfg.nonce ) { headers[ 'X-WP-Nonce' ] = cfg.nonce; }
			return window.fetch( cfg.url + ( cfg.url.indexOf( '?' ) === -1 ? '?' : '&' ) + qs, { credentials: 'same-origin', headers: headers } )
				.then( function( r ) { if ( ! r.ok ) { throw new Error( 'HTTP ' + r.status ); } return r.json(); } );
		}

		function setBusy( on, text ) {
			st.busy = on;
			wrap.classList.toggle( 'is-loading', on );
			grid.setAttribute( 'aria-busy', on ? 'true' : 'false' );
			if ( btn ) { btn.disabled = on; }
			if ( label ) { label.textContent = text || defaultLabel; }
		}

		function loadMore() {
			if ( st.busy || st.shown >= st.total ) { return Promise.resolve(); }
			var my = ++token;
			setBusy( true, i18n.loading || 'Loading…' );
			return request( st.key, st.page + 1 ).then( function( r ) {
				if ( my !== token ) { return; }
				var before = grid.querySelectorAll( '.item' ).length;
				grid.insertAdjacentHTML( 'beforeend', r.html );
				st.page = r.page; st.total = r.total; st.shown = grid.querySelectorAll( '.item' ).length;
				setBusy( false );
				update();
				var first = grid.querySelectorAll( '.item' )[ before ];
				var link = first && first.querySelector( 'a' );
				if ( link ) { try { link.focus( { preventScroll: true } ); } catch ( err ) { link.focus(); } }
				emit( wrap, 'simpa:loadmore', { page: st.page, shown: st.shown, total: st.total } );
			} ).catch( function() {
				if ( my !== token ) { return; }
				setBusy( false, i18n.loadError || 'Couldn’t load more photos. Try again.' );
			} );
		}

		/* Show one album ('' = all) in the portfolio, from cache or the server. */
		function setKey( key ) {
			if ( key === st.key ) { return Promise.resolve( st.total ); }
			cache[ st.key ] = { html: grid.innerHTML, page: st.page, total: st.total, shown: st.shown };
			var my = ++token;
			if ( cache[ key ] ) {
				var c = cache[ key ];
				grid.innerHTML = c.html;
				st.key = key; st.page = c.page; st.total = c.total; st.shown = c.shown;
				setBusy( false );
				update();
				return Promise.resolve( st.total );
			}
			setBusy( true );
			return request( key, 1 ).then( function( r ) {
				if ( my !== token ) { return st.total; }
				grid.innerHTML = r.html;
				st.key = key; st.page = r.page; st.total = r.total; st.shown = grid.querySelectorAll( '.item' ).length;
				setBusy( false );
				update();
				return st.total;
			}, function( err ) {
				if ( my === token ) { setBusy( false, i18n.loadError || 'Couldn’t load more photos. Try again.' ); }
				throw err;
			} );
		}

		if ( btn ) { btn.addEventListener( 'click', loadMore ); }
		update();

		wrap.simpaPaged = { loadMore: loadMore, setKey: setKey, state: st };
		return wrap.simpaPaged;
	}

	/* ------------------------------------------------------------------ filters */

	function init( wrap ) {
		if ( ! wrap || wrap.simpaFilter ) { return wrap && wrap.simpaFilter; }

		var bar = wrap.querySelector( '.simpa-filter' );
		if ( ! bar ) { return null; }

		var map = {};
		try { map = JSON.parse( bar.getAttribute( 'data-simpa-filter' ) || '{}' ) || {}; } catch ( err ) { map = {}; }

		var noun = bar.getAttribute( 'data-simpa-noun' ) || 'albums';
		var paged = wrap.classList.contains( 'simpa-paged' ) ? initPaged( wrap ) : null;
		var buttons = Array.prototype.slice.call( bar.querySelectorAll( '.simpa-filter__btn' ) );
		var status = wrap.querySelector( '.simpa-filter__status' );
		var empty = wrap.querySelector( '.simpa-filter__empty' );

		function items() {
			/* Albums grid: album blocks (matched by data-id). Portfolio: photos with data-simpa-keys. */
			return Array.prototype.slice.call( wrap.querySelectorAll( '.simpa-album-block, [data-simpa-keys]' ) ).map( function( el ) {
				if ( el.hasAttribute( 'data-simpa-keys' ) ) {
					return { el: el, terms: ( el.getAttribute( 'data-simpa-keys' ) || '' ).split( /\s+/ ).filter( Boolean ) };
				}
				var link = el.querySelector( '[data-id]' );
				return { el: el, terms: map[ link ? link.getAttribute( 'data-id' ) : '' ] || [] };
			} );
		}

		function has( slug ) {
			return slug === '*' || buttons.some( function( b ) { return b.getAttribute( 'data-filter' ) === slug; } );
		}

		function setButtons( slug ) {
			buttons.forEach( function( b ) {
				var on = b.getAttribute( 'data-filter' ) === slug;
				b.classList.toggle( 'is-active', on );
				b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
		}

		function done( slug, shown, updateAddress ) {
			if ( empty ) { empty.hidden = shown > 0; }
			if ( status ) { status.textContent = countText( shown, noun ); }
			if ( updateAddress && window.history && history.replaceState ) {
				var base = window.location.pathname + window.location.search;
				try { history.replaceState( history.state, '', slug === '*' ? base : base + '#' + encodeURIComponent( slug ) ); } catch ( err ) {}
			}
			wrap.setAttribute( 'data-simpa-active', slug );
			emit( wrap, 'simpa:filter:change', { category: slug, shown: shown } );
			return shown;
		}

		function apply( slug, updateAddress ) {
			if ( ! has( slug ) ) { slug = '*'; }
			setButtons( slug );

			/* Portfolio with "Load More": ask the server for that album's photos. */
			if ( paged ) {
				return paged.setKey( slug === '*' ? '' : slug ).then( function( total ) {
					return done( slug, total, updateAddress );
				}, function() { return 0; } );
			}

			var shown = 0;
			items().forEach( function( a ) {
				var match = slug === '*' || a.terms.indexOf( slug ) !== -1;
				var wasHidden = a.el.hidden;
				a.el.hidden = ! match;
				if ( match ) {
					shown++;
					if ( wasHidden && ! reduceMotion ) {
						a.el.classList.remove( 'simpa-filter-in' );
						void a.el.offsetWidth;
						a.el.classList.add( 'simpa-filter-in' );
					}
				}
			} );
			return done( slug, shown, updateAddress );
		}

		bar.addEventListener( 'click', function( e ) {
			var b = e.target.closest ? e.target.closest( '.simpa-filter__btn' ) : null;
			if ( b ) { apply( b.getAttribute( 'data-filter' ), true ); }
		} );

		bar.hidden = false;

		var api = { apply: apply, has: has };
		wrap.simpaFilter = api;
		return api;
	}

	function fromHash() {
		var slug = '';
		try { slug = decodeURIComponent( ( window.location.hash || '' ).replace( /^#/, '' ) ); } catch ( err ) {}
		return slug;
	}

	function initAll() {
		Array.prototype.forEach.call( document.querySelectorAll( '.simpa-paged' ), initPaged );
		var slug = fromHash();
		Array.prototype.forEach.call( document.querySelectorAll( '.simpa-filterable' ), function( wrap ) {
			var api = init( wrap );
			if ( api && slug && api.has( slug ) ) { api.apply( slug, false ); }
		} );
	}

	window.addEventListener( 'hashchange', function() {
		var slug = fromHash();
		Array.prototype.forEach.call( document.querySelectorAll( '.simpa-filterable' ), function( wrap ) {
			if ( wrap.simpaFilter ) { wrap.simpaFilter.apply( slug && wrap.simpaFilter.has( slug ) ? slug : '*', false ); }
		} );
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}

	window.SimpaFilter = { init: init, initAll: initAll, initPaged: initPaged };

} )( window, document );
