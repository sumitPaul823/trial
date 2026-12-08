/**
 * Gourav — header behaviour, mobile menu, search, scroll reveal and light parallax.
 * Vanilla JS, no dependencies.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var body = doc.body;
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Header: transparent at the top, solid once scrolled. */
	var header = doc.querySelector( '[data-header]' );
	function onScroll() {
		if ( header ) {
			header.classList.toggle( 'is-scrolled', window.pageYOffset > 24 );
		}
	}
	onScroll();
	window.addEventListener( 'scroll', onScroll, { passive: true } );

	/* Mobile menu. */
	var menuBtn = doc.querySelector( '[data-menu-toggle]' );
	var menuPanel = doc.getElementById( 'g-mobile' );
	var searchBtn = doc.querySelector( '[data-search-toggle]' );
	var searchPanel = doc.getElementById( 'g-search' );

	function setSearch( open ) {
		if ( ! searchBtn || ! searchPanel ) {
			return;
		}
		searchPanel.classList.toggle( 'is-open', open );
		searchPanel.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		searchBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( open ) {
			var input = searchPanel.querySelector( 'input[type="search"]' );
			if ( input ) {
				window.setTimeout( function () {
					input.focus();
				}, 120 );
			}
		}
	}

	function setMenu( open ) {
		if ( ! menuBtn || ! menuPanel ) {
			return;
		}
		menuPanel.classList.toggle( 'is-open', open );
		menuPanel.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
		menuBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		body.classList.toggle( 'g-menu-open', open );
		if ( open ) {
			setSearch( false );
		}
	}

	if ( menuBtn && menuPanel ) {
		menuBtn.addEventListener( 'click', function () {
			setMenu( ! menuPanel.classList.contains( 'is-open' ) );
		} );
		menuPanel.addEventListener( 'click', function ( e ) {
			if ( e.target.closest && e.target.closest( 'a' ) ) {
				setMenu( false );
			}
		} );
	}

	if ( searchBtn && searchPanel ) {
		searchBtn.addEventListener( 'click', function () {
			var open = ! searchPanel.classList.contains( 'is-open' );
			setSearch( open );
			if ( open ) {
				setMenu( false );
			}
		} );
	}

	doc.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key ) {
			setMenu( false );
			setSearch( false );
		}
	} );

	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 900 ) {
			setMenu( false );
		}
	} );

	/* Scroll reveal. */
	var revealEls = doc.querySelectorAll( '[data-reveal]' );
	var mediaEls = doc.querySelectorAll( '.g-media' );

	if ( 'IntersectionObserver' in window && ! reduceMotion ) {
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
		);
		revealEls.forEach( function ( el ) {
			io.observe( el );
		} );
		mediaEls.forEach( function ( el ) {
			io.observe( el );
		} );
	} else {
		revealEls.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
		mediaEls.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
	}

	/* Light parallax on full-width background images. */
	var parallaxEls = doc.querySelectorAll( '[data-parallax]' );
	if ( parallaxEls.length && ! reduceMotion ) {
		var ticking = false;
		var update = function () {
			var vh = window.innerHeight;
			parallaxEls.forEach( function ( el ) {
				var rect = el.parentNode.getBoundingClientRect();
				if ( rect.bottom < 0 || rect.top > vh ) {
					return;
				}
				var progress = ( rect.top + rect.height / 2 - vh / 2 ) / vh;
				el.style.transform = 'translate3d(0,' + ( progress * -40 ).toFixed( 1 ) + 'px,0)';
			} );
			ticking = false;
		};
		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					ticking = true;
					window.requestAnimationFrame( update );
				}
			},
			{ passive: true }
		);
		update();
	}

	root.classList.add( 'g-ready' );
} )();
