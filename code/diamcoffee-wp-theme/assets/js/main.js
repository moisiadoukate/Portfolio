( function () {
	/* ── Navbar scroll ── */
	const navbar = document.getElementById( 'navbar' );
	if ( navbar && document.body.classList.contains( 'home' ) ) {
		const onScroll = () => navbar.classList.toggle( 'scrolled', window.scrollY > 60 );
		window.addEventListener( 'scroll', onScroll );
		onScroll();
	}

	/* ── Hero bg animate ── */
	window.addEventListener( 'load', () => {
		const heroBg = document.getElementById( 'heroBg' );
		if ( heroBg ) heroBg.classList.add( 'loaded' );
	} );

	/* ── Mobile menu ── */
	const menu = document.getElementById( 'mobileMenu' );
	const openMenu = () => { menu.classList.add( 'open' ); document.body.style.overflow = 'hidden'; };
	const closeMenu = () => { menu.classList.remove( 'open' ); document.body.style.overflow = ''; };
	const hamburger = document.getElementById( 'hamburger' );
	if ( hamburger && menu ) {
		hamburger.addEventListener( 'click', openMenu );
		hamburger.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Enter' ) openMenu(); } );
		document.getElementById( 'mobileClose' ).addEventListener( 'click', closeMenu );
		menu.querySelectorAll( 'a' ).forEach( ( a ) => a.addEventListener( 'click', closeMenu ) );
	}

	/* ── Χάρτης μόνο μετά από κλικ ── */
	const mapLoad = document.getElementById( 'mapLoad' );
	if ( mapLoad ) {
		mapLoad.addEventListener( 'click', () => {
			const box = document.getElementById( 'mapConsent' );
			const iframe = document.createElement( 'iframe' );
			iframe.src = box.dataset.src;
			iframe.title = 'Χάρτης καταστήματος';
			iframe.allowFullscreen = true;
			box.replaceWith( iframe );
		} );
	}

	/* ── Scroll reveal ── */
	const revealEls = document.querySelectorAll( '.reveal, .reveal-left, .reveal-right' );
	if ( 'IntersectionObserver' in window ) {
		const observer = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( e ) => {
				if ( e.isIntersecting ) {
					e.target.classList.add( 'visible' );
					observer.unobserve( e.target );
				}
			} );
		}, { threshold: 0.12 } );
		revealEls.forEach( ( el ) => observer.observe( el ) );
	} else {
		revealEls.forEach( ( el ) => el.classList.add( 'visible' ) );
	}
} )();
