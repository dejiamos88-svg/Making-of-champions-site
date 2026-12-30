/**
 * Making of Champions — Frontend JavaScript
 *
 * Plain vanilla JS loaded with defer. Powers the accessible Hero Image Slider
 * without external dependencies.
 */

(function () {
	'use strict';

	function initHeroSlider( slider ) {
		var track = slider.querySelector( '.moc-hero-slider__track' );
		if ( ! track ) {
			return;
		}

		var slides = Array.prototype.filter.call( track.children, function ( node ) {
			return node.nodeType === 1;
		} );

		if ( slides.length <= 1 ) {
			return;
		}

		var prevBtn = slider.querySelector( '.moc-hero-slider__arrow--prev' );
		var nextBtn = slider.querySelector( '.moc-hero-slider__arrow--next' );
		var currentLabel = slider.querySelector( '.moc-hero-slider__current' );
		var dots = Array.prototype.slice.call(
			slider.querySelectorAll( '.moc-hero-slider__dot' )
		);

		var currentIndex = 0;
		var autoplayEnabled = slider.getAttribute( 'data-autoplay' ) === 'true';
		var intervalMs = parseInt( slider.getAttribute( 'data-autoplay-interval' ), 10 ) || 6000;
		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var timerId = null;
		var touchStartX = null;

		function goToSlide( index ) {
			currentIndex = ( index + slides.length ) % slides.length;
			track.style.transform = 'translateX(-' + currentIndex * 100 + '%)';

			if ( currentLabel ) {
				currentLabel.textContent = String( currentIndex + 1 );
			}

			slides.forEach( function ( slide, i ) {
				var isCurrent = i === currentIndex;
				slide.setAttribute( 'aria-hidden', isCurrent ? 'false' : 'true' );
				slide.classList.remove( 'is-active-slide' );
				if ( isCurrent ) {
					void slide.offsetWidth;
					slide.classList.add( 'is-active-slide' );
				}
			} );

			dots.forEach( function ( dot, i ) {
				var active = i === currentIndex;
				dot.classList.toggle( 'is-active', active );
				dot.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			} );
		}

		function stopAutoplay() {
			if ( timerId ) {
				window.clearInterval( timerId );
				timerId = null;
			}
		}

		function startAutoplay() {
			if ( ! autoplayEnabled || prefersReducedMotion ) {
				return;
			}
			stopAutoplay();
			timerId = window.setInterval( function () {
				goToSlide( currentIndex + 1 );
			}, intervalMs );
		}

		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', function () {
				goToSlide( currentIndex - 1 );
				startAutoplay();
			} );
		}

		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', function () {
				goToSlide( currentIndex + 1 );
				startAutoplay();
			} );
		}

		dots.forEach( function ( dot ) {
			dot.addEventListener( 'click', function () {
				var idx = parseInt( dot.getAttribute( 'data-slide-index' ), 10 );
				if ( ! isNaN( idx ) ) {
					goToSlide( idx );
					startAutoplay();
				}
			} );
		} );

		slider.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' ) {
				goToSlide( currentIndex - 1 );
				startAutoplay();
			} else if ( event.key === 'ArrowRight' ) {
				goToSlide( currentIndex + 1 );
				startAutoplay();
			}
		} );

		slider.addEventListener( 'mouseenter', stopAutoplay );
		slider.addEventListener( 'mouseleave', startAutoplay );
		slider.addEventListener( 'focusin', stopAutoplay );
		slider.addEventListener( 'focusout', startAutoplay );

		slider.addEventListener(
			'touchstart',
			function ( event ) {
				if ( event.touches && event.touches.length === 1 ) {
					touchStartX = event.touches[ 0 ].clientX;
				}
			},
			{ passive: true }
		);

		slider.addEventListener(
			'touchend',
			function ( event ) {
				if ( touchStartX === null || ! event.changedTouches || ! event.changedTouches.length ) {
					return;
				}
				var deltaX = event.changedTouches[ 0 ].clientX - touchStartX;
				touchStartX = null;
				if ( Math.abs( deltaX ) > 45 ) {
					goToSlide( deltaX > 0 ? currentIndex - 1 : currentIndex + 1 );
					startAutoplay();
				}
			},
			{ passive: true }
		);

		goToSlide( 0 );
		startAutoplay();
	}

	function initStatCounters() {
		var stats = document.querySelectorAll( '.moc-stat-number' );
		if ( ! stats.length ) {
			return;
		}

		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		if ( prefersReducedMotion || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		function animateValue( el ) {
			if ( el.dataset.mocAnimated === 'true' ) {
				return;
			}

			var rawText = ( el.textContent || '' ).trim();
			var match = rawText.match( /^([^\d]*)(\d+(?:\.\d+)?)(.*)$/ );
			if ( ! match ) {
				return;
			}

			el.dataset.mocAnimated = 'true';

			var prefix = match[ 1 ];
			var target = parseFloat( match[ 2 ] );
			var suffix = match[ 3 ];
			var decimals = ( match[ 2 ].split( '.' )[ 1 ] || '' ).length;
			var duration = 1100;
			var startTime = null;

			function step( timestamp ) {
				if ( ! startTime ) {
					startTime = timestamp;
				}
				var progress = Math.min( ( timestamp - startTime ) / duration, 1 );
				var eased = 1 - Math.pow( 1 - progress, 3 );
				var current = target * eased;
				var formatted = decimals > 0 ? current.toFixed( decimals ) : String( Math.round( current ) );
				el.textContent = prefix + formatted + suffix;

				if ( progress < 1 ) {
					window.requestAnimationFrame( step );
				} else {
					el.textContent = rawText;
				}
			}

			window.requestAnimationFrame( step );
		}

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						animateValue( entry.target );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.25 }
		);

		Array.prototype.forEach.call( stats, function ( stat ) {
			observer.observe( stat );
		} );
	}

	function initNewsCarousel() {
		var sections = document.querySelectorAll( '.moc-latest-news' );
		if ( ! sections.length ) {
			return;
		}

		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		Array.prototype.forEach.call( sections, function ( section ) {
			var track = section.querySelector( '.moc-news-carousel__track' );
			if ( ! track ) {
				return;
			}

			var prevBtn = section.querySelector( '.moc-news-carousel__btn--prev' );
			var nextBtn = section.querySelector( '.moc-news-carousel__btn--next' );
			var isPointerDown = false;
			var hasDragged = false;
			var startX = 0;
			var startScrollLeft = 0;

			function getStepWidth() {
				var firstCard = track.querySelector( '.moc-news-slide, li' );
				if ( ! firstCard ) {
					return Math.max( 280, track.clientWidth * 0.8 );
				}
				var style = window.getComputedStyle( track );
				var gap = parseFloat( style.columnGap || style.gap ) || 24;
				return firstCard.getBoundingClientRect().width + gap;
			}

			function updateButtons() {
				var maxScroll = Math.max( 0, track.scrollWidth - track.clientWidth - 2 );
				if ( prevBtn ) {
					prevBtn.disabled = track.scrollLeft <= 2;
				}
				if ( nextBtn ) {
					nextBtn.disabled = track.scrollLeft >= maxScroll;
				}
			}

			function scrollByStep( direction ) {
				track.scrollBy( {
					left: direction * getStepWidth(),
					behavior: prefersReducedMotion ? 'auto' : 'smooth',
				} );
			}

			track.addEventListener( 'mousedown', function ( event ) {
				if ( event.button !== 0 ) {
					return;
				}
				isPointerDown = true;
				hasDragged = false;
				startX = event.pageX;
				startScrollLeft = track.scrollLeft;
				track.classList.add( 'is-dragging' );
			} );

			window.addEventListener( 'mousemove', function ( event ) {
				if ( ! isPointerDown ) {
					return;
				}
				var delta = event.pageX - startX;
				if ( Math.abs( delta ) > 6 ) {
					hasDragged = true;
				}
				if ( hasDragged ) {
					event.preventDefault();
					track.scrollLeft = startScrollLeft - delta;
				}
			} );

			function endDrag() {
				if ( ! isPointerDown ) {
					return;
				}
				isPointerDown = false;
				track.classList.remove( 'is-dragging' );
				window.setTimeout( function () {
					hasDragged = false;
				}, 50 );
			}

			window.addEventListener( 'mouseup', endDrag );
			track.addEventListener( 'mouseleave', endDrag );

			track.addEventListener(
				'click',
				function ( event ) {
					if ( hasDragged ) {
						event.preventDefault();
						event.stopPropagation();
					}
				},
				true
			);

			if ( prevBtn ) {
				prevBtn.addEventListener( 'click', function () {
					scrollByStep( -1 );
				} );
			}

			if ( nextBtn ) {
				nextBtn.addEventListener( 'click', function () {
					scrollByStep( 1 );
				} );
			}

			track.setAttribute( 'tabindex', '0' );
			track.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowLeft' ) {
					event.preventDefault();
					scrollByStep( -1 );
				} else if ( event.key === 'ArrowRight' ) {
					event.preventDefault();
					scrollByStep( 1 );
				}
			} );

			track.addEventListener( 'scroll', updateButtons, { passive: true } );
			window.addEventListener( 'resize', updateButtons );
			window.addEventListener( 'load', updateButtons );
			updateButtons();
		} );
	}

	function initHeaderNav() {
		var headerCta = document.querySelector( '.moc-site-header__cta a[href="#get-involved"]' );
		if ( headerCta ) {
			headerCta.setAttribute( 'href', '/get-involved/' );
		}

		var nav = document.querySelector( '.moc-site-header .wp-block-navigation' );
		if ( ! nav ) {
			return;
		}

		// Ensure the mobile hamburger drawer always includes a full-width gold "GET INVOLVED" CTA.
		var drawerContent = nav.querySelector( '.wp-block-navigation__responsive-container-content' );
		if ( drawerContent && ! drawerContent.querySelector( '.moc-mobile-drawer-cta-wrap' ) ) {
			var ctaWrap = document.createElement( 'div' );
			ctaWrap.className = 'moc-mobile-drawer-cta-wrap';
			var ctaLink = document.createElement( 'a' );
			ctaLink.className = 'moc-mobile-drawer-cta';
			ctaLink.href = '/get-involved/';
			ctaLink.textContent = 'GET INVOLVED';
			ctaWrap.appendChild( ctaLink );
			drawerContent.appendChild( ctaWrap );
		}

		var chevronTargets = [ 'about us', 'our programmes', 'athletes', 'news & media' ];
		var topItems = nav.querySelectorAll( '.wp-block-navigation__container > .wp-block-navigation-item' );
		var currentPath = window.location.pathname.replace( /\/+$/, '' ) || '/';

		Array.prototype.forEach.call( topItems, function ( item ) {
			var link = item.querySelector( ':scope > .wp-block-navigation-item__content' );
			if ( ! link ) {
				return;
			}

			var label = ( link.textContent || '' ).trim().toLowerCase();
			var hasNativeIcon = !! item.querySelector( ':scope > .wp-block-navigation__submenu-icon' );

			if ( ! hasNativeIcon && chevronTargets.indexOf( label ) !== -1 && ! link.querySelector( '.moc-nav-chevron' ) ) {
				var icon = document.createElement( 'span' );
				icon.className = 'moc-nav-chevron';
				icon.setAttribute( 'aria-hidden', 'true' );
				icon.innerHTML =
					'<svg viewBox="0 0 12 12" width="11" height="11" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2.25 4.25L6 8l3.75-3.75"/></svg>';
				link.appendChild( icon );
			}

			if ( link.tagName === 'A' && link.getAttribute( 'href' ) ) {
				try {
					var linkUrl = new URL( link.href, window.location.origin );
					var linkPath = linkUrl.pathname.replace( /\/+$/, '' ) || '/';
					if ( linkUrl.origin === window.location.origin && ! linkUrl.hash && linkPath === currentPath ) {
						item.classList.add( 'is-active-nav' );
					}
				} catch ( e ) {
					// Ignore malformed URLs.
				}
			}

			if ( item.classList.contains( 'has-child' ) ) {
				var toggleBtn = item.querySelector( ':scope > .wp-block-navigation__submenu-icon' );
				if ( toggleBtn ) {
					toggleBtn.addEventListener( 'click', function ( event ) {
						if ( window.innerWidth <= 781 ) {
							event.preventDefault();
							var isOpen = item.classList.toggle( 'is-submenu-open' );
							toggleBtn.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
						}
					} );
				}
			}
		} );
	}

	function initAthletesCarousel() {
		var sections = document.querySelectorAll( '.moc-athletes-section' );
		if ( ! sections.length ) {
			return;
		}

		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		Array.prototype.forEach.call( sections, function ( section ) {
			var track = section.querySelector( '.moc-athletes-track' );
			if ( ! track ) {
				return;
			}

			var prevBtn = section.querySelector( '.moc-athletes-nav__btn--prev' );
			var nextBtn = section.querySelector( '.moc-athletes-nav__btn--next' );
			var isPointerDown = false;
			var hasDragged = false;
			var startX = 0;
			var startScrollLeft = 0;

			function getStepWidth() {
				var firstCard = track.querySelector( '.moc-athlete-slide' );
				if ( ! firstCard ) {
					return 320;
				}
				var style = window.getComputedStyle( track );
				var gap = parseFloat( style.columnGap || style.gap ) || 20;
				return firstCard.getBoundingClientRect().width + gap;
			}

			function updateButtons() {
				var maxScroll = Math.max( 0, track.scrollWidth - track.clientWidth - 2 );
				if ( prevBtn ) {
					prevBtn.disabled = track.scrollLeft <= 2;
				}
				if ( nextBtn ) {
					nextBtn.disabled = track.scrollLeft >= maxScroll;
				}
			}

			function scrollByStep( direction ) {
				track.scrollBy( {
					left: direction * getStepWidth(),
					behavior: prefersReducedMotion ? 'auto' : 'smooth',
				} );
			}

			track.addEventListener( 'mousedown', function ( event ) {
				if ( event.button !== 0 ) {
					return;
				}
				isPointerDown = true;
				hasDragged = false;
				startX = event.pageX;
				startScrollLeft = track.scrollLeft;
				track.classList.add( 'is-dragging' );
			} );

			window.addEventListener( 'mousemove', function ( event ) {
				if ( ! isPointerDown ) {
					return;
				}
				var delta = event.pageX - startX;
				if ( Math.abs( delta ) > 6 ) {
					hasDragged = true;
				}
				if ( hasDragged ) {
					event.preventDefault();
					track.scrollLeft = startScrollLeft - delta;
				}
			} );

			function endDrag() {
				if ( ! isPointerDown ) {
					return;
				}
				isPointerDown = false;
				track.classList.remove( 'is-dragging' );
				window.setTimeout( function () {
					hasDragged = false;
				}, 50 );
			}

			window.addEventListener( 'mouseup', endDrag );
			track.addEventListener( 'mouseleave', endDrag );

			track.addEventListener(
				'click',
				function ( event ) {
					if ( hasDragged ) {
						event.preventDefault();
						event.stopPropagation();
					}
				},
				true
			);

			if ( prevBtn ) {
				prevBtn.addEventListener( 'click', function () {
					scrollByStep( -1 );
				} );
			}

			if ( nextBtn ) {
				nextBtn.addEventListener( 'click', function () {
					scrollByStep( 1 );
				} );
			}

			track.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowLeft' ) {
					event.preventDefault();
					scrollByStep( -1 );
				} else if ( event.key === 'ArrowRight' ) {
					event.preventDefault();
					scrollByStep( 1 );
				}
			} );

			track.addEventListener( 'scroll', updateButtons, { passive: true } );
			window.addEventListener( 'resize', updateButtons );
			window.addEventListener( 'load', updateButtons );
			updateButtons();
		} );
	}

	function initEventsCarousel() {
		var sections = document.querySelectorAll( '.moc-events-section' );
		if ( ! sections.length ) {
			return;
		}

		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function pad2( n ) {
			return n < 10 ? '0' + n : String( n );
		}

		function updateCountdowns() {
			var now = Date.now();
			var pills = document.querySelectorAll( '.moc-event-countdown[data-target-date]' );
			Array.prototype.forEach.call( pills, function ( pill ) {
				var targetStr = pill.getAttribute( 'data-target-date' );
				var targetTime = Date.parse( targetStr );
				if ( isNaN( targetTime ) ) {
					pill.textContent = 'UPCOMING';
					return;
				}
				var diffMs = targetTime - now;
				if ( diffMs <= 0 ) {
					pill.textContent = diffMs > -86400000 * 3 ? 'LIVE' : 'UPCOMING';
					return;
				}
				var totalMinutes = Math.floor( diffMs / 60000 );
				var days = Math.floor( totalMinutes / 1440 );
				var hours = Math.floor( ( totalMinutes % 1440 ) / 60 );
				var mins = totalMinutes % 60;
				pill.textContent = pad2( days ) + ' D : ' + pad2( hours ) + ' H : ' + pad2( mins ) + ' M';
			} );
		}

		updateCountdowns();
		window.setInterval( updateCountdowns, 60000 );

		Array.prototype.forEach.call( sections, function ( section ) {
			var track = section.querySelector( '.moc-events-track' );
			if ( ! track ) {
				return;
			}

			var prevBtn = section.querySelector( '.moc-events-nav__btn--prev' );
			var nextBtn = section.querySelector( '.moc-events-nav__btn--next' );
			var isPointerDown = false;
			var hasDragged = false;
			var startX = 0;
			var startScrollLeft = 0;

			function getStepWidth() {
				var firstCard = track.querySelector( '.moc-event-card' );
				if ( ! firstCard ) {
					return 290;
				}
				var style = window.getComputedStyle( track );
				var gap = parseFloat( style.columnGap || style.gap ) || 20;
				return firstCard.getBoundingClientRect().width + gap;
			}

			function updateButtons() {
				var maxScroll = Math.max( 0, track.scrollWidth - track.clientWidth - 2 );
				if ( prevBtn ) {
					prevBtn.disabled = track.scrollLeft <= 2;
				}
				if ( nextBtn ) {
					nextBtn.disabled = track.scrollLeft >= maxScroll;
				}
			}

			function scrollByStep( direction ) {
				track.scrollBy( {
					left: direction * getStepWidth(),
					behavior: prefersReducedMotion ? 'auto' : 'smooth',
				} );
			}

			track.addEventListener( 'mousedown', function ( event ) {
				if ( event.button !== 0 ) {
					return;
				}
				isPointerDown = true;
				hasDragged = false;
				startX = event.pageX;
				startScrollLeft = track.scrollLeft;
				track.classList.add( 'is-dragging' );
			} );

			window.addEventListener( 'mousemove', function ( event ) {
				if ( ! isPointerDown ) {
					return;
				}
				var delta = event.pageX - startX;
				if ( Math.abs( delta ) > 6 ) {
					hasDragged = true;
				}
				if ( hasDragged ) {
					event.preventDefault();
					track.scrollLeft = startScrollLeft - delta;
				}
			} );

			function endDrag() {
				if ( ! isPointerDown ) {
					return;
				}
				isPointerDown = false;
				track.classList.remove( 'is-dragging' );
				window.setTimeout( function () {
					hasDragged = false;
				}, 50 );
			}

			window.addEventListener( 'mouseup', endDrag );
			track.addEventListener( 'mouseleave', endDrag );

			track.addEventListener(
				'click',
				function ( event ) {
					if ( hasDragged ) {
						event.preventDefault();
						event.stopPropagation();
					}
				},
				true
			);

			if ( prevBtn ) {
				prevBtn.addEventListener( 'click', function () {
					scrollByStep( -1 );
				} );
			}

			if ( nextBtn ) {
				nextBtn.addEventListener( 'click', function () {
					scrollByStep( 1 );
				} );
			}

			track.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowLeft' ) {
					event.preventDefault();
					scrollByStep( -1 );
				} else if ( event.key === 'ArrowRight' ) {
					event.preventDefault();
					scrollByStep( 1 );
				}
			} );

			track.addEventListener( 'scroll', updateButtons, { passive: true } );
			window.addEventListener( 'resize', updateButtons );
			window.addEventListener( 'load', updateButtons );
			updateButtons();
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var sliders = document.querySelectorAll( '.moc-hero-slider' );
		Array.prototype.forEach.call( sliders, initHeroSlider );
		initStatCounters();
		initNewsCarousel();
		initAthletesCarousel();
		initEventsCarousel();
		initHeaderNav();
	} );
})();
