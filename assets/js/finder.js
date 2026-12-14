( function () {
	'use strict';
	var cfg = window.lkdFinder;
	var form = document.querySelector( '[data-finder]' );
	var out = document.querySelector( '[data-finder-result]' );
	if ( ! cfg || ! form || ! out ) {
		return;
	}

	var NAMES = {
		use: { desktop: 'masaüstü kullanımı', oldhw: 'eski donanım', server: 'sunucu ve bulut', advanced: 'ileri düzey özelleştirme' },
		rel: { numbered: 'numaralı sürümler', lts: 'uzun süreli destek', rolling: 'sürekli güncelleme' },
		pkg: { deb: 'DEB/APT', rpm: 'RPM', pacman: 'pacman', other: 'kendi paket yöneticisi' },
		sys: { prebuilt: 'hazır paketler', source: 'kaynak koddan derleme', declarative: 'bildirimsel yapılandırma', image: 'imaj tabanlı güncelleme' }
	};
	var SECTIONS = [ [ 'use', 'kullanim-amaci', 'Kullanım Amacı' ], [ 'rel', 'surum-modeli', 'Sürüm Modeli' ], [ 'pkg', 'paket-yonetimi', 'Paket Yönetimi' ], [ 'sys', 'sistem-yonetimi', 'Sistem Yönetimi' ] ];

	function has( list, v ) { return list.indexOf( v ) > -1; }

	function matches( d, a ) {
		return {
			use: has( d.use, a.use ),
			rel: a.rel !== 'any' && has( d.rel, a.rel ),
			pkg: a.pkg !== 'any' && d.pkg === a.pkg,
			sys: has( d.sys, a.sys )
		};
	}

	function score( d, a ) {
		var m = matches( d, a );
		var s = ( m.use ? 6 : 0 ) + ( m.rel ? 3 : 0 ) + ( m.pkg ? 4 : 0 ) + ( m.sys ? 4 : 0 );
		// İlk kez kullananlar için hafif bir kolaylık önceliği (masaüstü amacı).
		return s;
	}

	function el( tag, cls, text ) {
		var e = document.createElement( tag );
		if ( cls ) { e.className = cls; }
		if ( text ) { e.textContent = text; }
		return e;
	}

	form.addEventListener( 'submit', function ( ev ) {
		ev.preventDefault();
		var f = new FormData( form );
		var a = { use: f.get( 'use' ), rel: f.get( 'rel' ), pkg: f.get( 'pkg' ), sys: f.get( 'sys' ) };
		if ( ! a.use || ! a.rel || ! a.pkg || ! a.sys ) {
			out.replaceChildren( el( 'p', 'finder__warn', 'Lütfen dört soruyu da yanıtlayın.' ) );
			return;
		}
		// Paket yönetimi, sürüm modeli ve sistem yönetimi kesin ölçüt; kullanım amacı sıralamayı belirler.
		function fits( d ) {
			return ( a.pkg === 'any' || d.pkg === a.pkg ) && ( a.rel === 'any' || has( d.rel, a.rel ) ) && has( d.sys, a.sys );
		}
		var all = cfg.distros.map( function ( d, i ) { return { d: d, s: score( d, a ), i: i, ok: fits( d ) }; } );
		var pool = all.filter( function ( x ) { return x.ok; } );
		var exact = pool.length > 0;
		if ( ! exact ) {
			// Hiçbiri tüm ölçütlere uymuyor: sistem yönetimi > paket > sürüm > kullanım sırasıyla en yakınları bul.
			all.forEach( function ( x ) {
				var m = matches( x.d, a );
				x.s = ( m.sys ? 8 : 0 ) + ( a.pkg !== 'any' && x.d.pkg === a.pkg ? 4 : 0 ) + ( m.rel ? 2 : 0 ) + ( m.use ? 1 : 0 );
			} );
			pool = all;
		}
		pool.sort( function ( x, y ) { return y.s - x.s || x.i - y.i; } );
		var ranked = pool.slice( 0, 3 );
		var others = exact ? pool.slice( 3 ) : [];
		var note = null;
		if ( ! exact ) {
			note = 'Seçimlerinizin hepsine uyan dağıtım yok. Sistem yönetimi ve paket tercihinize öncelik vererek en yakın dağıtımları listeledik; her kartta neyin uymadığı yazıyor:';
		} else if ( ! matches( ranked[ 0 ].d, a ).use ) {
			note = 'Seçtiğiniz paket/sürüm/yönetim ölçütlerine uyan dağıtımlar “' + NAMES.use[ a.use ] + '” için kılavuzda ayrıca listelenmiyor; yine de bunlar ölçütlerinize uyuyor:';
		}

		var wrap = el( 'div', 'finder__cards' );
		ranked.forEach( function ( item, i ) {
			var d = item.d;
			var m = matches( d, a );
			var card = el( 'article', 'finder__card' + ( i === 0 ? ' is-top' : '' ) );
			if ( i === 0 ) { card.appendChild( el( 'span', 'finder__badge', 'En uygun' ) ); }
			var av = el( 'span', 'finder__avatar', d.n.charAt( 0 ) );
			av.style.setProperty( '--c', [ '#c8101e', '#e06400', '#111111', '#a87c00' ][ ( d.n.charCodeAt( 0 ) + d.n.length ) % 4 ] );
			av.setAttribute( 'aria-hidden', 'true' );
			card.appendChild( av );
			card.appendChild( el( 'h3', '', d.n ) );
			card.appendChild( el( 'p', '', d.d ) );
			var ok = [];
			SECTIONS.forEach( function ( s ) { if ( m[ s[ 0 ] ] ) { ok.push( NAMES[ s[ 0 ] ][ a[ s[ 0 ] ] ] ); } } );
			if ( ok.length ) { card.appendChild( el( 'p', 'finder__why', 'Uyum: ' + ok.join( ', ' ) + '.' ) ); }
			var miss = [];
			if ( ! m.use ) { miss.push( 'kullanım amacı' ); }
			if ( a.rel !== 'any' && ! m.rel ) { miss.push( 'sürüm modeli' ); }
			if ( a.pkg !== 'any' && ! m.pkg ) { miss.push( 'paket yönetimi (' + NAMES.pkg[ d.pkg ] + ')' ); }
			if ( ! m.sys ) { miss.push( 'sistem yönetimi' ); }
			if ( miss.length ) { card.appendChild( el( 'p', 'finder__miss', 'Uymayan: ' + miss.join( ', ' ) + '.' ) ); }
			var link = el( 'a', 'btn' + ( i === 0 ? ' btn--accent' : '' ), d.n + ' profilini aç →' );
			link.href = cfg.base + d.s + '/';
			card.appendChild( link );
			wrap.appendChild( card );
		} );

		var more = el( 'p', 'finder__more', 'Kılavuzda karşılaştırın: ' );
		SECTIONS.forEach( function ( s, i ) {
			var l = el( 'a', '', s[ 2 ] );
			l.href = cfg.base + s[ 1 ] + '/';
			more.appendChild( l );
			if ( i < SECTIONS.length - 1 ) { more.appendChild( document.createTextNode( ' · ' ) ); }
		} );
		var kids = [ el( 'h3', 'finder__title', 'Size önerdiklerimiz' ) ];
		if ( note ) { kids.push( el( 'p', 'finder__note', note ) ); }
		kids.push( wrap );
		if ( others.length ) {
			var ol = el( 'p', 'finder__others', 'Ölçütlerinize uyan diğer dağıtımlar: ' );
			others.forEach( function ( o, k ) {
				var l = el( 'a', '', o.d.n );
				l.href = cfg.base + o.d.s + '/';
				ol.appendChild( l );
				if ( k < others.length - 1 ) { ol.appendChild( document.createTextNode( ', ' ) ); }
			} );
			kids.push( ol );
		}
		kids.push( more );
		out.replaceChildren.apply( out, kids );
		out.focus();
	} );
}() );
