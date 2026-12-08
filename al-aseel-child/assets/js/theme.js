/**
 * Al Aseel Child – front-end behaviour.
 * Sticky header, off-canvas menu, scroll reveals, stagger, parallax, tilt,
 * count-up numbers, scroll progress and back-to-top. No dependencies.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var cfg = window.AA_THEME || { sticky: true, hideOnScroll: false };
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var inEditor = function () {
		return doc.body && doc.body.classList.contains( 'elementor-editor-active' );
	};

	root.classList.add( 'aa-js' );

	// The <head> adds "aa-preload" so animated elements wait for Elementor; release it once
	// everything has loaded (Elementor has initialised its interactions by then).
	window.addEventListener( 'load', function () {
		window.setTimeout( function () {
			root.classList.remove( 'aa-preload' );
		}, 50 );
	} );

	/* ------------------------------------------------------------------
	 * Helpers
	 * ------------------------------------------------------------------ */
	function onReady( fn ) {
		if ( doc.readyState !== 'loading' ) {
			fn();
		} else {
			doc.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	var rafQueued = false;
	var scrollHandlers = [];
	function onScroll( fn ) {
		scrollHandlers.push( fn );
	}
	function runScroll() {
		rafQueued = false;
		for ( var i = 0; i < scrollHandlers.length; i++ ) {
			scrollHandlers[ i ]();
		}
	}
	window.addEventListener( 'scroll', function () {
		if ( ! rafQueued ) {
			rafQueued = true;
			window.requestAnimationFrame( runScroll );
		}
	}, { passive: true } );
	window.addEventListener( 'resize', function () {
		window.requestAnimationFrame( runScroll );
	} );

	/* ------------------------------------------------------------------
	 * Header: overlay offset + sticky + hide on scroll
	 * ------------------------------------------------------------------ */
	function initHeader() {
		var header = doc.getElementById( 'aa-site-header' );
		if ( ! header ) {
			return;
		}
		var spacer = doc.querySelector( '.aa-header-spacer' );
		var isOverlay = header.classList.contains( 'aa-site-header--overlay' );
		var lastY = window.pageYOffset;
		var headerH = 0;
		var firstSection = null;

		if ( isOverlay ) {
			// First top-level element of the page content: it gets extra top padding so its
			// content clears the see-through header while its background runs behind it.
			var pageDoc = spacer && spacer.parentNode.querySelector( '.aa-header-spacer ~ .elementor, .aa-header-spacer ~ * .elementor[data-elementor-type="wp-page"], .aa-header-spacer ~ * .elementor[data-elementor-type="wp-post"]' );
			if ( pageDoc ) {
				firstSection = pageDoc.firstElementChild;
			}
		}

		function measure() {
			if ( header.classList.contains( 'is-stuck' ) ) {
				return;
			}
			headerH = header.offsetHeight;
			root.style.setProperty( '--aa-header-h', headerH + 'px' );

			if ( firstSection ) {
				firstSection.style.paddingTop = '';
				var base = parseFloat( window.getComputedStyle( firstSection ).paddingTop ) || 0;
				firstSection.style.paddingTop = ( base + headerH ) + 'px';
			}
		}

		measure();
		window.addEventListener( 'load', measure );
		window.addEventListener( 'resize', measure );
		if ( doc.fonts && doc.fonts.ready ) {
			doc.fonts.ready.then( measure );
		}

		if ( ! cfg.sticky ) {
			return;
		}

		onScroll( function () {
			var y = window.pageYOffset;
			var threshold = Math.max( headerH, 120 );

			if ( y > threshold ) {
				if ( ! header.classList.contains( 'is-stuck' ) ) {
					if ( spacer && ! isOverlay ) {
						spacer.style.height = headerH + 'px';
					}
					header.classList.add( 'is-stuck' );
				}
				if ( cfg.hideOnScroll && ! doc.body.classList.contains( 'aa-menu-open' ) ) {
					header.classList.toggle( 'is-hidden', y > lastY && y > threshold + 200 );
				}
			} else if ( y < threshold - 40 || y <= 0 ) {
				if ( header.classList.contains( 'is-stuck' ) ) {
					header.classList.remove( 'is-stuck', 'is-hidden' );
					if ( spacer ) {
						spacer.style.height = '';
					}
				}
			}
			lastY = y;
		} );
	}

	/* ------------------------------------------------------------------
	 * Off-canvas menu (event delegation, so it also works after Elementor re-renders)
	 * ------------------------------------------------------------------ */
	var lastToggle = null;

	function panelFor( toggle ) {
		return doc.getElementById( toggle.getAttribute( 'aria-controls' ) );
	}

	function openPanel( toggle ) {
		var panel = panelFor( toggle );
		if ( ! panel ) {
			return;
		}
		prepareMobileMenu( panel );
		lastToggle = toggle;
		panel.classList.add( 'is-open' );
		panel.setAttribute( 'aria-hidden', 'false' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		doc.body.classList.add( 'aa-menu-open' );
		var close = panel.querySelector( '.aa-offcanvas__close' );
		if ( close ) {
			window.setTimeout( function () {
				close.focus();
			}, 50 );
		}
	}

	function closePanels() {
		var open = doc.querySelectorAll( '.aa-offcanvas.is-open' );
		for ( var i = 0; i < open.length; i++ ) {
			open[ i ].classList.remove( 'is-open' );
			open[ i ].setAttribute( 'aria-hidden', 'true' );
		}
		var toggles = doc.querySelectorAll( '.aa-nav__toggle[aria-expanded="true"]' );
		for ( var j = 0; j < toggles.length; j++ ) {
			toggles[ j ].setAttribute( 'aria-expanded', 'false' );
		}
		doc.body.classList.remove( 'aa-menu-open' );
		if ( lastToggle ) {
			lastToggle.focus();
			lastToggle = null;
		}
	}

	var chevron = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

	function prepareMobileMenu( panel ) {
		if ( panel.getAttribute( 'data-aa-ready' ) ) {
			return;
		}
		panel.setAttribute( 'data-aa-ready', '1' );

		var top = panel.querySelectorAll( '.aa-mobile-menu > li' );
		for ( var i = 0; i < top.length; i++ ) {
			top[ i ].style.setProperty( '--i', i );
		}

		var parents = panel.querySelectorAll( '.aa-mobile-menu .menu-item-has-children' );
		for ( var k = 0; k < parents.length; k++ ) {
			var li = parents[ k ];
			var sub = li.querySelector( ':scope > .sub-menu' );
			if ( ! sub ) {
				continue;
			}
			var id = 'aa-sub-' + Math.random().toString( 36 ).slice( 2, 8 );
			sub.id = id;
			var btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'aa-submenu-toggle';
			btn.setAttribute( 'aria-expanded', 'false' );
			btn.setAttribute( 'aria-controls', id );
			btn.setAttribute( 'aria-label', ( li.firstElementChild ? li.firstElementChild.textContent.trim() + ' – ' : '' ) + 'submenu' );
			btn.innerHTML = chevron;
			li.insertBefore( btn, sub );

			if ( li.classList.contains( 'current-menu-ancestor' ) || li.classList.contains( 'current-menu-parent' ) ) {
				li.classList.add( 'is-open' );
				btn.setAttribute( 'aria-expanded', 'true' );
				sub.style.maxHeight = 'none';
			}
		}
	}

	function toggleSubmenu( btn ) {
		var li = btn.parentNode;
		var sub = doc.getElementById( btn.getAttribute( 'aria-controls' ) );
		if ( ! sub ) {
			return;
		}
		var open = ! li.classList.contains( 'is-open' );
		li.classList.toggle( 'is-open', open );
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( open ) {
			sub.style.maxHeight = sub.scrollHeight + 'px';
		} else {
			sub.style.maxHeight = sub.scrollHeight + 'px';
			window.requestAnimationFrame( function () {
				sub.style.maxHeight = '0px';
			} );
		}
	}

	doc.addEventListener( 'click', function ( e ) {
		var t = e.target;
		var toggle = t.closest && t.closest( '.aa-nav__toggle' );
		if ( toggle ) {
			e.preventDefault();
			if ( toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				closePanels();
			} else {
				openPanel( toggle );
			}
			return;
		}
		if ( t.closest && t.closest( '[data-aa-close]' ) ) {
			e.preventDefault();
			closePanels();
			return;
		}
		var subBtn = t.closest && t.closest( '.aa-submenu-toggle' );
		if ( subBtn ) {
			e.preventDefault();
			toggleSubmenu( subBtn );
			return;
		}
		// Following an in-page link from the panel closes it.
		var link = t.closest && t.closest( '.aa-offcanvas a[href]' );
		if ( link && link.getAttribute( 'href' ).indexOf( '#' ) !== -1 ) {
			closePanels();
		}
		var top = t.closest && t.closest( '.aa-to-top' );
		if ( top ) {
			window.scrollTo( { top: 0, behavior: reduceMotion ? 'auto' : 'smooth' } );
		}
	} );

	doc.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && doc.body.classList.contains( 'aa-menu-open' ) ) {
			closePanels();
		}
		// Keep focus inside the open panel.
		if ( e.key === 'Tab' && doc.body.classList.contains( 'aa-menu-open' ) ) {
			var panel = doc.querySelector( '.aa-offcanvas.is-open .aa-offcanvas__panel' );
			if ( ! panel ) {
				return;
			}
			var items = panel.querySelectorAll( 'a[href], button:not([disabled])' );
			if ( ! items.length ) {
				return;
			}
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( e.shiftKey && doc.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && doc.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	// Close the panel when the screen grows past the menu breakpoint.
	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 1024 && doc.body.classList.contains( 'aa-menu-open' ) ) {
			closePanels();
		}
	} );

	/* ------------------------------------------------------------------
	 * Reveal on scroll: .aa-reveal*, stagger containers, count-up
	 * ------------------------------------------------------------------ */
	var io = null;

	function reveal( el ) {
		el.classList.add( 'aa-in' );
		if ( el.classList.contains( 'aa-count-yes' ) ) {
			countUp( el );
		}
	}

	function prepareStagger( el ) {
		var kids = el.querySelectorAll( ':scope > .elementor-element, :scope > .e-con-inner > .elementor-element' );
		for ( var i = 0; i < kids.length; i++ ) {
			kids[ i ].style.setProperty( '--aa-i', i );
		}
	}

	function observeAll( scope ) {
		var els = ( scope || doc ).querySelectorAll( '.aa-reveal, .aa-reveal-left, .aa-reveal-right, .aa-reveal-zoom, .aa-stagger-yes, .aa-count-yes' );
		for ( var i = 0; i < els.length; i++ ) {
			var el = els[ i ];
			if ( el.getAttribute( 'data-aa-observed' ) ) {
				continue;
			}
			el.setAttribute( 'data-aa-observed', '1' );
			if ( el.classList.contains( 'aa-stagger-yes' ) ) {
				prepareStagger( el );
			}
			if ( reduceMotion || inEditor() || ! io ) {
				el.classList.add( 'aa-in' );
				continue;
			}
			io.observe( el );
		}
	}

	if ( 'IntersectionObserver' in window ) {
		io = new IntersectionObserver( function ( entries ) {
			for ( var i = 0; i < entries.length; i++ ) {
				if ( entries[ i ].isIntersecting ) {
					reveal( entries[ i ].target );
					io.unobserve( entries[ i ].target );
				}
			}
		}, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 } );
	}

	/* Count-up: animates every number found in the element's text. */
	function countUp( el ) {
		if ( el.getAttribute( 'data-aa-counted' ) ) {
			return;
		}
		el.setAttribute( 'data-aa-counted', '1' );

		var walker = doc.createTreeWalker( el, NodeFilter.SHOW_TEXT, null );
		var nodes = [];
		while ( walker.nextNode() ) {
			if ( /\d/.test( walker.currentNode.nodeValue ) ) {
				nodes.push( walker.currentNode );
			}
		}
		nodes.forEach( function ( node ) {
			var original = node.nodeValue;
			var parts = [];
			original.replace( /(\d[\d,]*(?:\.\d+)?)/g, function ( m ) {
				parts.push( m );
			} );
			if ( ! parts.length ) {
				return;
			}
			var duration = 1600;
			var start = null;
			function frame( ts ) {
				if ( ! start ) {
					start = ts;
				}
				var p = Math.min( ( ts - start ) / duration, 1 );
				var eased = 1 - Math.pow( 1 - p, 3 );
				var idx = 0;
				node.nodeValue = original.replace( /(\d[\d,]*(?:\.\d+)?)/g, function ( m ) {
					var target = parseFloat( parts[ idx++ ].replace( /,/g, '' ) );
					var decimals = ( m.split( '.' )[ 1 ] || '' ).length;
					var val = ( target * eased ).toFixed( decimals );
					return m.indexOf( ',' ) !== -1 ? Number( val ).toLocaleString( 'en-US', { minimumFractionDigits: decimals } ) : val;
				} );
				if ( p < 1 ) {
					window.requestAnimationFrame( frame );
				} else {
					node.nodeValue = original;
				}
			}
			window.requestAnimationFrame( frame );
		} );
	}

	/* ------------------------------------------------------------------
	 * Parallax
	 * ------------------------------------------------------------------ */
	function initParallax() {
		if ( reduceMotion ) {
			return;
		}
		onScroll( function () {
			var els = doc.querySelectorAll( '[data-aa-parallax]' );
			var vh = window.innerHeight;
			for ( var i = 0; i < els.length; i++ ) {
				var el = els[ i ];
				var rect = el.getBoundingClientRect();
				if ( rect.bottom < -200 || rect.top > vh + 200 ) {
					continue;
				}
				var speed = parseFloat( el.getAttribute( 'data-aa-parallax' ) ) || 0;
				var center = rect.top + rect.height / 2 - vh / 2;
				el.style.setProperty( '--aa-py', ( -center * speed / 100 ).toFixed( 1 ) + 'px' );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * 3D tilt
	 * ------------------------------------------------------------------ */
	function initTilt() {
		if ( reduceMotion || ( window.matchMedia && window.matchMedia( '(hover: none)' ).matches ) ) {
			return;
		}
		doc.addEventListener( 'mousemove', function ( e ) {
			var el = e.target.closest && e.target.closest( '.aa-hover-tilt' );
			if ( ! el ) {
				return;
			}
			var r = el.getBoundingClientRect();
			var x = ( e.clientX - r.left ) / r.width - 0.5;
			var y = ( e.clientY - r.top ) / r.height - 0.5;
			el.style.setProperty( '--aa-rx', ( -y * 8 ).toFixed( 2 ) + 'deg' );
			el.style.setProperty( '--aa-ry', ( x * 8 ).toFixed( 2 ) + 'deg' );
		} );
		doc.addEventListener( 'mouseout', function ( e ) {
			var el = e.target.closest && e.target.closest( '.aa-hover-tilt' );
			if ( el && ! el.contains( e.relatedTarget ) ) {
				el.style.setProperty( '--aa-rx', '0deg' );
				el.style.setProperty( '--aa-ry', '0deg' );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Scroll progress + back to top
	 * ------------------------------------------------------------------ */
	function initProgress() {
		var bar = null;
		var toTop = doc.querySelector( '.aa-to-top' );
		if ( ! inEditor() && doc.querySelector( '#aa-site-header' ) ) {
			bar = doc.createElement( 'div' );
			bar.className = 'aa-progress';
			bar.setAttribute( 'aria-hidden', 'true' );
			doc.body.appendChild( bar );
		}
		onScroll( function () {
			var max = root.scrollHeight - window.innerHeight;
			var y = window.pageYOffset;
			if ( bar ) {
				var show = max > window.innerHeight; // only on long pages
				bar.style.setProperty( '--aa-progress', show && max > 0 ? Math.min( y / max, 1 ).toFixed( 4 ) : 0 );
			}
			if ( toTop ) {
				toTop.classList.toggle( 'is-visible', y > 700 );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Inspection form: "send it on WhatsApp" builds a message from the fields
	 * ------------------------------------------------------------------ */
	doc.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest && e.target.closest( '[data-aa-wa-send]' );
		if ( ! btn ) {
			return;
		}
		var form = btn.closest( 'form' );
		if ( ! form ) {
			return;
		}
		var val = function ( name ) {
			var f = form.querySelector( '[name="' + name + '"]' );
			return f ? f.value.trim() : '';
		};
		var lines = [ 'Hello Al Aseel, I would like a free inspection.' ];
		[ [ 'Name', 'aa_name' ], [ 'Phone', 'aa_phone' ], [ 'Service', 'aa_service' ], [ 'Location', 'aa_location' ], [ 'Details', 'aa_message' ] ].forEach( function ( p ) {
			var v = val( p[ 1 ] );
			if ( v ) {
				lines.push( p[ 0 ] + ': ' + v );
			}
		} );
		window.open( 'https://wa.me/' + form.getAttribute( 'data-wa' ) + '?text=' + encodeURIComponent( lines.join( '\n' ) ), '_blank', 'noopener' );
	} );

	/* Copy-link button on articles */
	doc.addEventListener( 'click', function ( e ) {
		var b = e.target.closest && e.target.closest( '[data-aa-copy]' );
		if ( ! b ) {
			return;
		}
		var done = function () {
			var old = b.textContent;
			b.textContent = 'Copied!';
			window.setTimeout( function () {
				b.textContent = old;
			}, 1800 );
		};
		if ( navigator.clipboard ) {
			navigator.clipboard.writeText( b.getAttribute( 'data-aa-copy' ) ).then( done );
		} else {
			window.prompt( 'Copy this link:', b.getAttribute( 'data-aa-copy' ) );
		}
	} );

	/* ------------------------------------------------------------------
	 * Media lightbox: links to a video (.mp4/.webm/.mov) or an image file
	 * (.jpg/.png/.webp…) open in a pop-up. Arrows, keys and swipes move
	 * between the media links visible on the page.
	 * ------------------------------------------------------------------ */
	var VIDEO_RE = /\.(mp4|webm|m4v|mov)(\?.*)?$/i;
	var IMAGE_RE = /\.(jpe?g|png|webp|gif|avif)(\?.*)?$/i;
	var lightbox = null;

	function mediaHref( a ) {
		var h = a && a.getAttribute( 'href' );
		return h && ( VIDEO_RE.test( h ) || IMAGE_RE.test( h ) ) ? h : '';
	}

	function mediaLinks() {
		return Array.prototype.filter.call( doc.querySelectorAll( 'a[href]' ), function ( a ) {
			// Skip links inside the WordPress admin bar, the lightbox itself and hidden tabs.
			return mediaHref( a ) && a.offsetParent !== null && ! a.closest( '#wpadminbar, .aa-lightbox' );
		} );
	}

	function thumbFor( link ) {
		var img = link.querySelector( 'img' );
		return img ? ( img.currentSrc || img.src ) : '';
	}

	function captionFor( link ) {
		var img = link.querySelector( 'img' );
		var label = link.getAttribute( 'aria-label' ) || link.getAttribute( 'title' ) || '';
		if ( ! label ) {
			var p = link.querySelectorAll( 'p' );
			label = p.length ? p[ p.length - 1 ].textContent : '';
		}
		label = ( label || ( img && img.alt ) || '' ).replace( /^\s*▶?\s*\d+:\d\d\s*$/, '' );
		return label.trim();
	}

	function buildLightbox() {
		var box = doc.createElement( 'div' );
		box.className = 'aa-lightbox aa-video-lightbox';
		box.setAttribute( 'role', 'dialog' );
		box.setAttribute( 'aria-modal', 'true' );
		box.setAttribute( 'aria-label', 'Media viewer' );
		box.hidden = true;
		box.innerHTML =
			'<div class="aa-video-lightbox__backdrop" data-aa-vclose></div>' +
			'<figure class="aa-video-lightbox__frame">' +
			'<video class="aa-video-lightbox__video" controls playsinline preload="auto"></video>' +
			'<img class="aa-lightbox__image" alt="" decoding="async">' +
			'<figcaption class="aa-lightbox__caption"></figcaption>' +
			'</figure>' +
			'<span class="aa-lightbox__count" aria-live="polite"></span>' +
			'<button type="button" class="aa-video-lightbox__btn aa-video-lightbox__close" data-aa-vclose aria-label="Close">&times;</button>' +
			'<button type="button" class="aa-video-lightbox__btn aa-video-lightbox__prev" aria-label="Previous">&#8249;</button>' +
			'<button type="button" class="aa-video-lightbox__btn aa-video-lightbox__next" aria-label="Next">&#8250;</button>';
		doc.body.appendChild( box );
		var state = {
			box: box,
			video: box.querySelector( 'video' ),
			image: box.querySelector( 'img' ),
			caption: box.querySelector( 'figcaption' ),
			count: box.querySelector( '.aa-lightbox__count' ),
			list: [],
			index: 0,
			opener: null
		};

		box.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '[data-aa-vclose]' ) ) {
				closeMedia();
			} else if ( e.target.closest( '.aa-video-lightbox__prev' ) ) {
				stepMedia( -1 );
			} else if ( e.target.closest( '.aa-video-lightbox__next' ) ) {
				stepMedia( 1 );
			} else if ( e.target === box || e.target.classList.contains( 'aa-video-lightbox__frame' ) ) {
				closeMedia();
			}
		} );
		doc.addEventListener( 'keydown', function ( e ) {
			if ( box.hidden ) {
				return;
			}
			if ( 'Escape' === e.key ) {
				closeMedia();
			} else if ( 'ArrowRight' === e.key ) {
				stepMedia( 1 );
			} else if ( 'ArrowLeft' === e.key ) {
				stepMedia( -1 );
			}
		} );
		// Swipe left/right on touch screens.
		var x0 = null;
		box.addEventListener( 'touchstart', function ( e ) {
			x0 = e.touches.length === 1 ? e.touches[ 0 ].clientX : null;
		}, { passive: true } );
		box.addEventListener( 'touchend', function ( e ) {
			if ( null === x0 || ! e.changedTouches.length ) {
				return;
			}
			var dx = e.changedTouches[ 0 ].clientX - x0;
			x0 = null;
			if ( Math.abs( dx ) > 50 && ! e.target.closest( 'video' ) ) {
				stepMedia( dx < 0 ? 1 : -1 );
			}
		}, { passive: true } );
		return state;
	}

	function loadMedia( i ) {
		var lb = lightbox;
		lb.index = ( i + lb.list.length ) % lb.list.length;
		var link = lb.list[ lb.index ];
		var href = mediaHref( link );
		var isVideo = VIDEO_RE.test( href );

		lb.video.pause();
		lb.box.classList.toggle( 'is-video', isVideo );
		lb.box.classList.toggle( 'is-image', ! isVideo );
		if ( isVideo ) {
			lb.image.removeAttribute( 'src' );
			lb.video.poster = thumbFor( link );
			lb.video.src = href;
			var play = lb.video.play();
			if ( play && play.catch ) {
				play.catch( function () {} ); // Autoplay refused: the controls are there.
			}
		} else {
			lb.video.removeAttribute( 'src' );
			lb.video.load();
			lb.image.classList.add( 'is-loading' );
			lb.image.onload = function () {
				lb.image.classList.remove( 'is-loading' );
			};
			lb.image.alt = captionFor( link );
			lb.image.src = href;
		}
		var cap = captionFor( link );
		lb.caption.textContent = cap;
		lb.caption.hidden = ! cap;
		lb.count.textContent = lb.list.length > 1 ? ( lb.index + 1 ) + ' / ' + lb.list.length : '';
		lb.box.classList.toggle( 'has-nav', lb.list.length > 1 );

		// Preload the neighbouring photos so arrows feel instant.
		[ 1, -1 ].forEach( function ( d ) {
			var n = lb.list[ ( lb.index + d + lb.list.length ) % lb.list.length ];
			var h = mediaHref( n );
			if ( h && IMAGE_RE.test( h ) ) {
				( new Image() ).src = h;
			}
		} );
	}

	function openMedia( link ) {
		lightbox = lightbox || buildLightbox();
		var seen = {};
		// One entry per file (the same photo can appear in several gallery tabs).
		lightbox.list = mediaLinks().filter( function ( a ) {
			var h = mediaHref( a );
			if ( seen[ h ] ) {
				return false;
			}
			seen[ h ] = true;
			return true;
		} );
		var at = lightbox.list.map( mediaHref ).indexOf( mediaHref( link ) );
		if ( at < 0 ) {
			lightbox.list.unshift( link );
			at = 0;
		}
		lightbox.opener = link;
		lightbox.box.hidden = false;
		doc.body.classList.add( 'aa-video-open' );
		requestAnimationFrame( function () {
			lightbox.box.classList.add( 'is-open' );
		} );
		loadMedia( at );
		lightbox.box.querySelector( '.aa-video-lightbox__close' ).focus( { preventScroll: true } );
	}

	function stepMedia( dir ) {
		if ( lightbox && lightbox.list.length > 1 ) {
			loadMedia( lightbox.index + dir );
		}
	}

	function closeMedia() {
		if ( ! lightbox ) {
			return;
		}
		lightbox.video.pause();
		lightbox.video.removeAttribute( 'src' );
		lightbox.video.load();
		lightbox.box.classList.remove( 'is-open' );
		lightbox.box.hidden = true;
		doc.body.classList.remove( 'aa-video-open' );
		if ( lightbox.opener ) {
			lightbox.opener.focus( { preventScroll: true } );
		}
	}

	// Capture phase, so Elementor's own image lightbox does not open as well.
	window.addEventListener( 'click', function ( e ) {
		if ( e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || inEditor() ) {
			return;
		}
		var link = e.target.closest && e.target.closest( 'a[href]' );
		if ( ! link || ! mediaHref( link ) || link.closest( '#wpadminbar, .aa-lightbox' ) || 'no' === link.getAttribute( 'data-aa-lightbox' ) ) {
			return;
		}
		e.preventDefault();
		e.stopPropagation();
		openMedia( link );
	}, true );

	/* ------------------------------------------------------------------
	 * Reviews slider arrows
	 * ------------------------------------------------------------------ */
	function initReviewSliders() {
		Array.prototype.forEach.call( doc.querySelectorAll( '[data-aa-reviews-slider]' ), function ( box ) {
			var track = box.querySelector( '.aa-reviews__grid' );
			var arrows = box.querySelectorAll( '.aa-reviews__arrow' );
			if ( ! track || ! arrows.length ) {
				return;
			}
			var sync = function () {
				var max = track.scrollWidth - track.clientWidth - 2;
				arrows[ 0 ].disabled = track.scrollLeft <= 2;
				arrows[ 1 ].disabled = track.scrollLeft >= max;
				box.querySelector( '.aa-reviews__nav' ).hidden = max <= 0;
			};
			Array.prototype.forEach.call( arrows, function ( btn ) {
				btn.addEventListener( 'click', function () {
					var card = track.querySelector( '.aa-review' );
					var step = card ? card.getBoundingClientRect().width + 20 : track.clientWidth;
					track.scrollBy( { left: step * parseInt( btn.getAttribute( 'data-dir' ), 10 ), behavior: reduceMotion ? 'auto' : 'smooth' } );
				} );
			} );
			track.addEventListener( 'scroll', sync, { passive: true } );
			window.addEventListener( 'resize', sync );
			sync();
		} );
	}

	/* ------------------------------------------------------------------
	 * Boot
	 * ------------------------------------------------------------------ */
	onReady( function () {
		initHeader();
		observeAll();
		initParallax();
		initTilt();
		initProgress();
		initReviewSliders();
		runScroll();
	} );

	// Elementor editor / popups: re-run on freshly rendered elements.
	window.addEventListener( 'elementor/frontend/init', function () {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function ( $scope ) {
			var el = $scope && $scope[ 0 ];
			if ( el ) {
				observeAll( el.parentNode || el );
			}
		} );
	} );
}() );
