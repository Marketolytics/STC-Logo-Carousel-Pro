/**
 * STC Logo Carousel Pro — frontend Swiper initialiser.
 *
 * Registers an Elementor frontend handler for the widget so the carousel works
 * both on the live site and inside the Elementor editor preview.
 *
 * Swiper is provided by Elementor core (window.Swiper / elementor-frontend's
 * swiper handle), so no external dependency is loaded.
 */
( function ( $ ) {
	'use strict';

	/**
	 * Build the Swiper options object from the data-stc-config payload.
	 *
	 * @param {Object} cfg Parsed configuration from the widget markup.
	 * @return {Object} Swiper options.
	 */
	function buildOptions( cfg ) {
		cfg = cfg || {};

		var slidesShow = cfg.slidesToShow || { desktop: 5, tablet: 3, mobile: 2 };
		var slidesScroll = cfg.slidesToScroll || { desktop: 1, tablet: 1, mobile: 1 };
		var space = cfg.spaceBetween || { desktop: 30, tablet: 20, mobile: 15 };

		var options = {
			// Mobile-first base (matches the "mobile" breakpoint values).
			slidesPerView: parseInt( slidesShow.mobile, 10 ) || 2,
			slidesPerGroup: parseInt( slidesScroll.mobile, 10 ) || 1,
			spaceBetween: parseInt( space.mobile, 10 ) || 15,
			speed: parseInt( cfg.speed, 10 ) || 600,
			loop: !! cfg.loop,
			watchOverflow: true,
			grabCursor: true,
			a11y: {
				enabled: true
			},
			breakpoints: {
				// Tablet and up.
				768: {
					slidesPerView: parseInt( slidesShow.tablet, 10 ) || 3,
					slidesPerGroup: parseInt( slidesScroll.tablet, 10 ) || 1,
					spaceBetween: parseInt( space.tablet, 10 ) || 20
				},
				// Desktop and up.
				1025: {
					slidesPerView: parseInt( slidesShow.desktop, 10 ) || 5,
					slidesPerGroup: parseInt( slidesScroll.desktop, 10 ) || 1,
					spaceBetween: parseInt( space.desktop, 10 ) || 30
				}
			}
		};

		// Autoplay.
		if ( cfg.autoplay ) {
			options.autoplay = {
				delay: parseInt( cfg.autoplaySpeed, 10 ) || 3000,
				disableOnInteraction: !! cfg.pauseOnInteraction,
				pauseOnMouseEnter: !! cfg.pauseOnHover,
				reverseDirection: cfg.direction === 'right'
			};
		}

		return options;
	}

	/**
	 * Initialise a single carousel element.
	 *
	 * @param {HTMLElement} scope Widget wrapper (.elementor-widget) or .stc-lcp root context.
	 */
	function initCarousel( scope ) {
		var $scope = $( scope );
		var $wrapper = $scope.find( '.stc-lcp' ).addBack( '.stc-lcp' ).first();

		if ( ! $wrapper.length ) {
			return;
		}

		var $swiperEl = $wrapper.find( '.stc-lcp__swiper' ).first();

		if ( ! $swiperEl.length || typeof Swiper === 'undefined' ) {
			return;
		}

		// Avoid double init (e.g. on editor re-render).
		if ( $swiperEl[ 0 ].swiper ) {
			$swiperEl[ 0 ].swiper.destroy( true, true );
		}

		var cfg = {};
		try {
			cfg = JSON.parse( $wrapper.attr( 'data-stc-config' ) || '{}' );
		} catch ( e ) {
			cfg = {};
		}

		var options = buildOptions( cfg );

		// Navigation arrows.
		if ( cfg.arrows ) {
			options.navigation = {
				nextEl: $wrapper.find( '.stc-lcp__arrow--next' )[ 0 ],
				prevEl: $wrapper.find( '.stc-lcp__arrow--prev' )[ 0 ],
				disabledClass: 'swiper-button-disabled'
			};
		}

		// Pagination dots.
		if ( cfg.dots ) {
			options.pagination = {
				el: $wrapper.find( '.stc-lcp__dots' )[ 0 ],
				clickable: true
			};
		}

		// Keyboard navigation.
		if ( cfg.keyboard ) {
			options.keyboard = {
				enabled: true,
				onlyInViewport: true
			};
		}

		// Lazy loading (native attribute already set in markup; enable Swiper preload tuning).
		if ( cfg.lazyLoad ) {
			options.lazyPreloadPrevNext = 2;
		}

		/* eslint-disable no-new */
		new Swiper( $swiperEl[ 0 ], options );
		/* eslint-enable no-new */
	}

	/**
	 * Register with Elementor frontend when available, otherwise fall back to
	 * a plain DOM-ready initialisation.
	 */
	$( window ).on( 'elementor/frontend/init', function () {
		if ( typeof elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
			return;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/stc_logo_carousel.default',
			function ( $element ) {
				initCarousel( $element );
			}
		);
	} );

	// Standalone fallback (non-Elementor contexts / cached pages).
	$( function () {
		if ( typeof elementorFrontend !== 'undefined' ) {
			return; // Elementor handler takes over.
		}

		$( '.stc-lcp' ).each( function () {
			initCarousel( this );
		} );
	} );
} )( jQuery );
