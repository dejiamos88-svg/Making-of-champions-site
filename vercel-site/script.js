/**
 * Making of Champions — Standalone Static Frontend Script (Vercel Ready)
 *
 * All content sections below are driven by clean, editable data arrays at the top
 * of this file. Update any image path, title, stat, date, or link here and refresh.
 */

(function () {
	'use strict';

	/* ==========================================================================
	   EDITABLE CONTENT ARRAYS
	   ========================================================================== */

	var latestStories = [
		{
			id: 'story-1',
			image: './assets/images/moc-relay-champions.jpg',
			alt: 'Nigerian women relay sprinters celebrating on an international stadium track',
			date: '29 Dec 2026',
			tags: [ 'Athletes', 'Competitions' ],
			title: 'Nigeria’s Sprint Relays Set Sights on Global Podium Consistency',
			excerpt: 'Inside the technical baton-exchange camps and structured relay build-up preparing Nigeria’s top sprinters for major championships.',
			href: '#news',
		},
		{
			id: 'story-2',
			image: './assets/images/moc-top-sprinter.jpg',
			alt: 'Young Nigerian athletes warming up during Top Sprinter track trials',
			date: '21 Dec 2026',
			tags: [ 'Programmes', 'Stories' ],
			title: 'From Grassroots Trials to the Academy: Discovering Nigeria’s Next Wave',
			excerpt: 'How nationwide talent hunts and school track circuits continue to uncover raw sprinting potential across Nigerian states.',
			href: '#news',
		},
		{
			id: 'story-3',
			image: './assets/images/hero-slide-1.jpg',
			alt: 'Sprinters exploding out of starting blocks under stadium floodlights',
			date: '14 Dec 2026',
			tags: [ 'Competitions' ],
			title: 'MoC Grand Prix Season Preview: Raising the Bar for Domestic Meets',
			excerpt: 'Electronic timing, World Athletics standards, and head-to-head sprint fields return as athletes open their new outdoor campaign.',
			href: '#news',
		},
		{
			id: 'story-4',
			image: './assets/images/moc-archival-story.jpg',
			alt: 'Making of Champions athletes and leadership together on the stadium track',
			date: '05 Dec 2026',
			tags: [ 'Stories', 'Athletes' ],
			title: 'Behind the Lens: Telling Authentic Stories of African Athletics',
			excerpt: 'Following athletes through early-morning sessions, championship pressure, and the milestones shaping Making of Champions.',
			href: '#news',
		},
	];

	var spotlightAthletes = [
		{
			id: 'athlete-1',
			image: './assets/images/athlete-spotlight-1.jpg',
			event: '100 metres',
			mark: '10.12',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 01',
			accentColor: '#EBF5EF',
			badgeTheme: 'green',
			href: '#athletes',
		},
		{
			id: 'athlete-2',
			image: './assets/images/athlete-spotlight-2.jpg',
			event: '200 metres',
			mark: '20.48',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 02',
			accentColor: '#FDF8E7',
			badgeTheme: 'gold',
			href: '#athletes',
		},
		{
			id: 'athlete-3',
			image: './assets/images/athlete-spotlight-3.jpg',
			event: '400 metres',
			mark: '45.32',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 03',
			accentColor: '#F0F4F2',
			badgeTheme: 'green',
			href: '#athletes',
		},
		{
			id: 'athlete-4',
			image: './assets/images/athlete-spotlight-4.jpg',
			event: '100 metres',
			mark: '10.25',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 04',
			accentColor: '#EBF5EF',
			badgeTheme: 'gold',
			href: '#athletes',
		},
		{
			id: 'athlete-5',
			image: './assets/images/athlete-spotlight-5.jpg',
			event: '200 metres',
			mark: '22.84',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 05',
			accentColor: '#FDF8E7',
			badgeTheme: 'green',
			href: '#athletes',
		},
		{
			id: 'athlete-6',
			image: './assets/images/athlete-spotlight-6.jpg',
			event: '400 metres',
			mark: '45.88',
			firstName: 'Athlete',
			lastName: 'SPOTLIGHT 06',
			accentColor: '#F0F4F2',
			badgeTheme: 'gold',
			href: '#athletes',
		},
	];

	var programmes = [
		{
			id: 'programme-academy',
			image: './assets/images/hero-slide-1.jpg',
			alt: 'Sprinters exploding out of starting blocks at MoC Athletics Academy',
			category: 'TALENT DEVELOPMENT',
			title: 'MoC Athletics Academy',
			description: 'High-performance coaching, sports science, nutrition, and academic support preparing Nigeria’s top sprint and field prospects for global competition.',
			ctaText: 'Explore Academy',
			href: './get-involved.html',
		},
		{
			id: 'programme-grand-prix',
			image: './assets/images/hero-slide-2.jpg',
			alt: 'Athletes competing at MoC Grand Prix track meet',
			category: 'COMPETITIONS & TRIALS',
			title: 'MoC Grand Prix & Relays',
			description: 'Sanctioned, electronically timed track and field meets creating competitive international-standard stages for Nigerian and African athletes.',
			ctaText: 'View Competitions',
			href: '#events',
		},
		{
			id: 'programme-media',
			image: './assets/images/hero-slide-3.jpg',
			alt: 'Track athlete celebrating under stadium floodlights',
			category: 'MEDIA & MANAGEMENT',
			title: 'Athlete Management & Film',
			description: 'Global athlete representation, brand partnerships, and original sports documentaries elevating the stories of African athletics.',
			ctaText: 'Explore Media',
			href: '#news',
		},
	];

	var impactStats = [
		{
			id: 'stat-athletes',
			value: '150+',
			label: 'ATHLETES DEVELOPED',
			description: 'Sprinters, hurdlers, and field talents nurtured through structured coaching and scholarships.',
		},
		{
			id: 'stat-medals',
			value: '40+',
			label: 'INTERNATIONAL MEDALS',
			description: 'Podium finishes across African, Commonwealth, World Relays, and continental championships.',
		},
		{
			id: 'stat-years',
			value: '10+',
			label: 'YEARS OF EXCELLENCE',
			description: 'Established in Nigeria to transform talent identification, athlete management, and sports media.',
		},
		{
			id: 'stat-reach',
			value: '10M+',
			label: 'CONTINENTAL REACH',
			description: 'Viewers reached through documentaries, Grand Prix broadcasts, and digital athletics coverage.',
		},
	];

	var latestNews = [
		{
			id: 'news-1',
			image: './assets/images/moc-relay-champions.jpg',
			date: 'December 24, 2026',
			title: 'Making of Champions Athletes Gear Up for 2027 Outdoor Season',
			excerpt: 'Sprinters and relay squads intensify technical preparations across Lagos ahead of the new championship calendar.',
			href: '#news',
		},
		{
			id: 'news-2',
			image: './assets/images/moc-top-sprinter.jpg',
			date: 'December 18, 2026',
			title: 'Grassroots Sprint Trials Draw Emerging Talent Across Nigeria',
			excerpt: 'Hundreds of junior athletes competed in timed heats as coaches scouted prospects for the MoC Athletics Academy.',
			href: '#news',
		},
		{
			id: 'news-3',
			image: './assets/images/hero-slide-1.jpg',
			date: 'December 11, 2026',
			title: 'MoC Grand Prix Announces Expanded Electronic Timing Standards',
			excerpt: 'Domestic meets continue to align with World Athletics benchmarks to give home-based athletes qualifying opportunities.',
			href: '#news',
		},
		{
			id: 'news-4',
			image: './assets/images/moc-archival-story.jpg',
			date: 'December 04, 2026',
			title: 'Inside the MoC Documentary Series Celebrating African Track Legends',
			excerpt: 'New behind-the-scenes episodes spotlight the coaches, families, and athletes driving Nigeria’s athletics resurgence.',
			href: '#news',
		},
	];

	var upcomingEvents = [
		{
			id: 'event-moc-grand-prix',
			image: './assets/images/hero-slide-1.jpg',
			title: 'MoC Grand Prix & Relays',
			dateRange: '15 Feb 2027 - 17 Feb 2027',
			targetDate: '2027-02-15T09:00:00',
			location: 'Lagos, NGR',
			href: './get-involved.html',
		},
		{
			id: 'event-mtn-champs',
			image: './assets/images/moc-top-sprinter.jpg',
			title: 'MTN CHAMPS Season Opener',
			dateRange: '04 Mar 2027 - 06 Mar 2027',
			targetDate: '2027-03-04T09:00:00',
			location: 'Benin City, NGR',
			href: './get-involved.html',
		},
		{
			id: 'event-afn-u18-u20',
			image: './assets/images/athlete-spotlight-5.jpg',
			title: 'AFN National U18 & U20 Trials',
			dateRange: '18 Apr 2027 - 20 Apr 2027',
			targetDate: '2027-04-18T09:00:00',
			location: 'Abeokuta, NGR',
			href: './get-involved.html',
		},
		{
			id: 'event-nigerian-champs',
			image: './assets/images/moc-relay-champions.jpg',
			title: 'Nigerian Athletics Championships',
			dateRange: '22 May 2027 - 25 May 2027',
			targetDate: '2027-05-22T09:00:00',
			location: 'Asaba, NGR',
			href: './get-involved.html',
		},
		{
			id: 'event-lagos-classic',
			image: './assets/images/hero-slide-2.jpg',
			title: 'Lagos City Athletics Classic',
			dateRange: '14 Jun 2027',
			targetDate: '2027-06-14T09:00:00',
			location: 'Lagos, NGR',
			href: './get-involved.html',
		},
		{
			id: 'event-youth-clinic',
			image: './assets/images/moc-archival-story.jpg',
			title: 'MoC Youth Athletics Clinic',
			dateRange: '10 Jul 2027 - 12 Jul 2027',
			targetDate: '2027-07-10T09:00:00',
			location: 'Abuja, NGR',
			href: './get-involved.html',
		},
	];

	var partnerRows = [
		{
			id: 'row-primary-partners',
			groups: [
				{
					id: 'group-official-partners',
					title: 'Official Partners',
					partners: [
						{ id: 'partner-mtn', name: 'MTN', logo: './assets/images/partners/partner-mtn.png', href: '', rounded: false },
						{ id: 'partner-mtn-champs', name: 'MTN CHAMPS', logo: './assets/images/partners/partner-mtn-champs.png', href: '', rounded: false },
						{ id: 'partner-shell', name: 'Shell', logo: './assets/images/partners/partner-shell.jpg', href: '', rounded: false },
						{ id: 'partner-beacon', name: 'Beacon Power Services', logo: './assets/images/partners/partner-beacon.png', href: '', rounded: false },
					],
				},
				{
					id: 'group-institutional',
					title: 'Institutional Partner',
					partners: [
						{ id: 'partner-nsc', name: 'National Sports Commission', logo: './assets/images/partners/partner-nsc.png', href: '', rounded: true },
					],
				},
			],
		},
		{
			id: 'row-suppliers-supporters',
			groups: [
				{
					id: 'group-suppliers-timing',
					title: 'Official Suppliers & Timing',
					partners: [
						{ id: 'partner-roster', name: 'Roster Athletics', logo: './assets/images/partners/partner-roster-athletics.png', href: '', rounded: false },
					],
				},
				{
					id: 'group-supporters',
					title: 'Programme Supporters',
					partners: [
						{ id: 'partner-emblem', name: 'Partner Emblem', logo: './assets/images/partners/partner-emblem.png', href: '', rounded: true },
						{ id: 'partner-eroton', name: 'Eroton Exploration and Production', logo: './assets/images/partners/partner-eroton.jpg', href: '', rounded: false },
						{ id: 'partner-nd-western', name: 'ND Western', logo: './assets/images/partners/partner-nd-western.jpg', href: '', rounded: false },
					],
				},
			],
		},
	];

	var opportunities = [
		{
			id: 'opp-partnerships',
			icon: './assets/icons/icon-partnership.svg',
			title: 'CORPORATE PARTNERSHIPS',
			description: 'Align your brand with championship meets, academy cohorts, and flagship athletics documentaries.',
			href: 'mailto:info@makingofchamps.com?subject=Corporate%20Partnership%20Enquiry',
		},
		{
			id: 'opp-donations',
			icon: './assets/icons/icon-scholarship.svg',
			title: 'DONATIONS & SCHOLARSHIPS',
			description: 'Directly fund training camps, sports medicine, competition travel, and education for rising athletes.',
			href: 'mailto:info@makingofchamps.com?subject=Athlete%20Scholarship%20Support',
		},
		{
			id: 'opp-volunteering',
			icon: './assets/icons/icon-coaching.svg',
			title: 'VOLUNTEERING & COACHING',
			description: 'Support MoC Grand Prix meets, grassroots talent trials, and community youth athletics clinics.',
			href: 'mailto:info@makingofchamps.com?subject=Volunteering%20%26%20Coaching%20Application',
		},
	];

	/* ==========================================================================
	   HELPERS & RENDERERS
	   ========================================================================== */

	function escapeHtml( value ) {
		return String( value )
			.replace( /&/g, '&amp;' )
			.replace( /</g, '&lt;' )
			.replace( />/g, '&gt;' )
			.replace( /"/g, '&quot;' )
			.replace( /'/g, '&#39;' );
	}

	function renderSections() {
		var storiesEl = document.getElementById( 'moc-stories-grid' );
		if ( storiesEl ) {
			storiesEl.innerHTML = latestStories
				.map( function ( story ) {
					var tagsHtml = ( story.tags || [] )
						.map( function ( tag ) {
							return '<span class="moc-story-tile__tag">' + escapeHtml( tag ) + '</span>';
						} )
						.join( '' );
					return (
						'<article class="moc-story-tile" id="' + escapeHtml( story.id ) + '">' +
							'<a class="moc-story-tile__link" href="' + escapeHtml( story.href ) + '">' +
								'<div class="moc-story-tile__media">' +
									'<img src="' + escapeHtml( story.image ) + '" alt="' + escapeHtml( story.alt ) + '" loading="lazy" decoding="async" />' +
								'</div>' +
								'<div class="moc-story-tile__content">' +
									'<time class="moc-story-tile__date">' + escapeHtml( story.date ) + '</time>' +
									( tagsHtml ? '<div class="moc-story-tile__tags">' + tagsHtml + '</div>' : '' ) +
									'<h3 class="moc-story-tile__title">' + escapeHtml( story.title ) + '</h3>' +
									'<p class="moc-story-tile__excerpt">' + escapeHtml( story.excerpt ) + '</p>' +
								'</div>' +
							'</a>' +
						'</article>'
					);
				} )
				.join( '' );
		}

		var athletesEl = document.getElementById( 'moc-athletes-track' );
		if ( athletesEl ) {
			athletesEl.innerHTML = spotlightAthletes
				.map( function ( athlete ) {
					var badgeClass =
						athlete.badgeTheme === 'gold'
							? 'moc-athlete-slide__badge moc-athlete-slide__badge--gold'
							: 'moc-athlete-slide__badge moc-athlete-slide__badge--green';
					var alt = athlete.firstName + ' ' + athlete.lastName + ' — ' + athlete.event;
					return (
						'<article class="moc-athlete-slide" id="' + escapeHtml( athlete.id ) + '">' +
							'<a class="moc-athlete-slide__link" href="' + escapeHtml( athlete.href ) + '" draggable="false">' +
								'<div class="moc-athlete-slide__media" style="background-color:' + escapeHtml( athlete.accentColor ) + ';">' +
									'<img src="' + escapeHtml( athlete.image ) + '" alt="' + escapeHtml( alt ) + '" draggable="false" loading="lazy" decoding="async" />' +
								'</div>' +
								'<div class="moc-athlete-slide__body">' +
									'<div class="moc-athlete-slide__top-row">' +
										'<span class="' + badgeClass + '">' + escapeHtml( athlete.event ) + '</span>' +
										'<div class="moc-athlete-slide__mark-wrap">' +
											'<span class="moc-athlete-slide__mark-label">Personal Best</span>' +
											'<span class="moc-athlete-slide__mark-value">' + escapeHtml( athlete.mark ) + '</span>' +
										'</div>' +
									'</div>' +
									'<div class="moc-athlete-slide__name">' +
										'<span class="moc-athlete-slide__first">' + escapeHtml( athlete.firstName ) + '</span>' +
										'<span class="moc-athlete-slide__last">' + escapeHtml( athlete.lastName ) + '</span>' +
									'</div>' +
								'</div>' +
							'</a>' +
						'</article>'
					);
				} )
				.join( '' );
		}

		var programmesEl = document.getElementById( 'moc-programmes-grid' );
		if ( programmesEl ) {
			programmesEl.innerHTML = programmes
				.map( function ( prog ) {
					return (
						'<article class="moc-programme-item" id="' + escapeHtml( prog.id ) + '">' +
							'<a class="moc-programme-item__link" href="' + escapeHtml( prog.href ) + '">' +
								'<div class="moc-programme-item__media">' +
									'<img src="' + escapeHtml( prog.image ) + '" alt="' + escapeHtml( prog.alt ) + '" loading="lazy" decoding="async" />' +
								'</div>' +
								'<div class="moc-programme-item__body">' +
									'<span class="moc-programme-item__category">' + escapeHtml( prog.category ) + '</span>' +
									'<h3 class="moc-programme-item__title">' + escapeHtml( prog.title ) + '</h3>' +
									'<p class="moc-programme-item__desc">' + escapeHtml( prog.description ) + '</p>' +
									'<span class="moc-programme-item__cta">' + escapeHtml( prog.ctaText ) + ' <span class="moc-programme-item__arrow" aria-hidden="true">→</span></span>' +
								'</div>' +
							'</a>' +
						'</article>'
					);
				} )
				.join( '' );
		}

		var impactEl = document.getElementById( 'moc-impact-grid' );
		if ( impactEl ) {
			impactEl.innerHTML = impactStats
				.map( function ( stat ) {
					return (
						'<div class="moc-impact-exec__item" id="' + escapeHtml( stat.id ) + '">' +
							'<div class="moc-impact-exec__bar" aria-hidden="true"></div>' +
							'<p class="moc-stat-number moc-impact-exec__number">' + escapeHtml( stat.value ) + '</p>' +
							'<h3 class="moc-impact-exec__label">' + escapeHtml( stat.label ) + '</h3>' +
							'<p class="moc-impact-exec__desc">' + escapeHtml( stat.description ) + '</p>' +
						'</div>'
					);
				} )
				.join( '' );
		}

		var newsEl = document.getElementById( 'moc-news-track' );
		if ( newsEl ) {
			newsEl.innerHTML = latestNews
				.map( function ( item ) {
					return (
						'<article class="moc-news-slide" id="' + escapeHtml( item.id ) + '">' +
							'<a class="moc-news-slide__link" href="' + escapeHtml( item.href ) + '" draggable="false">' +
								'<div class="moc-news-slide__media">' +
									'<img src="' + escapeHtml( item.image ) + '" alt="' + escapeHtml( item.title ) + '" draggable="false" loading="lazy" decoding="async" />' +
								'</div>' +
								'<div class="moc-news-slide__body">' +
									'<time class="moc-news-slide__date">' + escapeHtml( item.date ) + '</time>' +
									'<h3 class="moc-news-slide__title">' + escapeHtml( item.title ) + '</h3>' +
									'<p class="moc-news-slide__excerpt">' + escapeHtml( item.excerpt ) + '</p>' +
									'<span class="moc-news-slide__more">Read more <span class="moc-news-slide__arrow" aria-hidden="true">→</span></span>' +
								'</div>' +
							'</a>' +
						'</article>'
					);
				} )
				.join( '' );
		}

		var eventsEl = document.getElementById( 'moc-events-track' );
		if ( eventsEl ) {
			eventsEl.innerHTML = upcomingEvents
				.map( function ( ev ) {
					var alt = ev.title + ' — ' + ev.location;
					return (
						'<article class="moc-event-card" id="' + escapeHtml( ev.id ) + '">' +
							'<a class="moc-event-card__link" href="' + escapeHtml( ev.href ) + '" draggable="false">' +
								'<div class="moc-event-card__media">' +
									'<img src="' + escapeHtml( ev.image ) + '" alt="' + escapeHtml( alt ) + '" draggable="false" loading="lazy" decoding="async" />' +
									'<span class="moc-event-countdown" data-target-date="' + escapeHtml( ev.targetDate ) + '">UPCOMING</span>' +
									'<span class="moc-event-cal" aria-hidden="true">' +
										'<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
									'</span>' +
								'</div>' +
								'<div class="moc-event-card__body">' +
									'<h3 class="moc-event-card__title">' + escapeHtml( ev.title ) + '</h3>' +
									'<p class="moc-event-card__date">' + escapeHtml( ev.dateRange ) + '</p>' +
									'<p class="moc-event-card__location">' + escapeHtml( ev.location ) + '</p>' +
								'</div>' +
							'</a>' +
						'</article>'
					);
				} )
				.join( '' );
		}

		var partnersEl = document.getElementById( 'moc-partners-rows' );
		if ( partnersEl ) {
			partnersEl.innerHTML = partnerRows
				.map( function ( row ) {
					var groupsHtml = row.groups
						.map( function ( group ) {
							var logosHtml = group.partners
								.map( function ( p ) {
									var imgClass = p.rounded
										? 'moc-partner-logo__img moc-partner-logo__img--round'
										: 'moc-partner-logo__img';
									var imgTag =
										'<img class="' + imgClass + '" src="' + escapeHtml( p.logo ) + '" alt="' + escapeHtml( p.name ) + '" loading="lazy" decoding="async" />';
									if ( p.href ) {
										return (
											'<a class="moc-partner-logo" id="' + escapeHtml( p.id ) + '" href="' + escapeHtml( p.href ) + '" target="_blank" rel="noopener noreferrer" aria-label="' + escapeHtml( p.name ) + '">' +
												imgTag +
											'</a>'
										);
									}
									return '<span class="moc-partner-logo" id="' + escapeHtml( p.id ) + '">' + imgTag + '</span>';
								} )
								.join( '' );
							return (
								'<div class="moc-partner-group" id="' + escapeHtml( group.id ) + '">' +
									'<h3 class="moc-partner-group__title">' + escapeHtml( group.title ) + '</h3>' +
									'<div class="moc-partner-group__logos">' + logosHtml + '</div>' +
								'</div>'
							);
						} )
						.join( '' );
					return '<div class="moc-partner-row" id="' + escapeHtml( row.id ) + '">' + groupsHtml + '</div>';
				} )
				.join( '' );
		}

		var oppEl = document.getElementById( 'moc-opp-list' );
		if ( oppEl ) {
			oppEl.innerHTML = opportunities
				.map( function ( opp ) {
					return (
						'<a class="moc-opp-card" id="' + escapeHtml( opp.id ) + '" href="' + escapeHtml( opp.href ) + '">' +
							'<div class="moc-opp-card__icon" aria-hidden="true">' +
								'<img src="' + escapeHtml( opp.icon ) + '" alt="" width="20" height="20" />' +
							'</div>' +
							'<div class="moc-opp-card__text">' +
								'<h2 class="moc-opp-card__title">' + escapeHtml( opp.title ) + '</h2>' +
								'<p class="moc-opp-card__desc">' + escapeHtml( opp.description ) + '</p>' +
							'</div>' +
						'</a>'
					);
				} )
				.join( '' );
		}
	}

	/* ==========================================================================
	   INTERACTIVE CONTROLLERS
	   ========================================================================== */

	function initMobileDrawer() {
		var openBtn = document.querySelector( '.moc-menu-toggle' );
		var closeBtn = document.querySelector( '.moc-mobile-drawer__close' );
		var drawer = document.getElementById( 'moc-mobile-drawer' );
		if ( ! openBtn || ! drawer ) {
			return;
		}

		function setOpen( open ) {
			drawer.classList.toggle( 'is-open', open );
			drawer.setAttribute( 'aria-hidden', open ? 'false' : 'true' );
			openBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.classList.toggle( 'moc-drawer-open', open );
		}

		openBtn.addEventListener( 'click', function () {
			setOpen( true );
		} );

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () {
				setOpen( false );
			} );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && drawer.classList.contains( 'is-open' ) ) {
				setOpen( false );
			}
		} );

		Array.prototype.forEach.call( drawer.querySelectorAll( 'a' ), function ( link ) {
			link.addEventListener( 'click', function () {
				setOpen( false );
			} );
		} );

		Array.prototype.forEach.call( drawer.querySelectorAll( '.moc-mobile-nav__toggle' ), function ( btn ) {
			btn.addEventListener( 'click', function () {
				var item = btn.closest( '.moc-mobile-nav__item' );
				if ( ! item ) {
					return;
				}
				var expanded = item.classList.toggle( 'is-submenu-open' );
				btn.setAttribute( 'aria-expanded', expanded ? 'true' : 'false' );
			} );
		} );
	}

	function initHeroSlider() {
		var slider = document.querySelector( '.moc-hero-slider' );
		if ( ! slider ) {
			return;
		}

		var track = slider.querySelector( '.moc-hero-slider__track' );
		var slides = track ? Array.prototype.slice.call( track.querySelectorAll( '.moc-hero-slide' ) ) : [];
		if ( slides.length <= 1 ) {
			return;
		}

		var prevBtn = slider.querySelector( '.moc-hero-slider__arrow--prev' );
		var nextBtn = slider.querySelector( '.moc-hero-slider__arrow--next' );
		var currentLabel = slider.querySelector( '.moc-hero-slider__current' );
		var currentIndex = 0;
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
		}

		function stopAutoplay() {
			if ( timerId ) {
				window.clearInterval( timerId );
				timerId = null;
			}
		}

		function startAutoplay() {
			if ( prefersReducedMotion ) {
				return;
			}
			stopAutoplay();
			timerId = window.setInterval( function () {
				goToSlide( currentIndex + 1 );
			}, 6000 );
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

		slider.addEventListener( 'mouseenter', stopAutoplay );
		slider.addEventListener( 'mouseleave', startAutoplay );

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

	function initDragCarousel( trackSelector, prevSelector, nextSelector, cardSelector ) {
		var track = document.querySelector( trackSelector );
		if ( ! track ) {
			return;
		}

		var prevBtn = prevSelector ? document.querySelector( prevSelector ) : null;
		var nextBtn = nextSelector ? document.querySelector( nextSelector ) : null;
		var prefersReducedMotion =
			window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var isPointerDown = false;
		var hasDragged = false;
		var startX = 0;
		var startScrollLeft = 0;

		function getStepWidth() {
			var card = track.querySelector( cardSelector );
			if ( ! card ) {
				return 300;
			}
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap ) || 20;
			return card.getBoundingClientRect().width + gap;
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
	}

	function initEventCountdowns() {
		var pills = document.querySelectorAll( '.moc-event-countdown[data-target-date]' );
		if ( ! pills.length ) {
			return;
		}

		function pad2( n ) {
			return n < 10 ? '0' + n : String( n );
		}

		function update() {
			var now = Date.now();
			Array.prototype.forEach.call( pills, function ( pill ) {
				var targetTime = Date.parse( pill.getAttribute( 'data-target-date' ) );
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

		update();
		window.setInterval( update, 60000 );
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
				el.textContent = prefix + ( decimals > 0 ? current.toFixed( decimals ) : String( Math.round( current ) ) ) + suffix;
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

	document.addEventListener( 'DOMContentLoaded', function () {
		renderSections();
		initMobileDrawer();
		initHeroSlider();
		initDragCarousel( '#moc-athletes-track', '.moc-athletes-nav__btn--prev', '.moc-athletes-nav__btn--next', '.moc-athlete-slide' );
		initDragCarousel( '#moc-news-track', '.moc-news-carousel__btn--prev', '.moc-news-carousel__btn--next', '.moc-news-slide' );
		initDragCarousel( '#moc-events-track', '.moc-events-nav__btn--prev', '.moc-events-nav__btn--next', '.moc-event-card' );
		initEventCountdowns();
		initStatCounters();
	} );
})();
