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


	var LABEL = { pkg: 'Paket yönetimi', rel: 'Sürüm modeli', sys: 'Sistem yönetimi' };
	function optLabel( key, val ) {
		var inp = form.querySelector( 'input[name="' + key + '"][value="' + val + '"]' );
		return inp && inp.nextElementSibling ? inp.nextElementSibling.textContent : val;
	}

	function showNone( a ) {
		var box = el( 'div', 'finder__none' );
		box.appendChild( el( 'h3', 'finder__title', 'Bu seçimlere uygun dağıtım yok' ) );
		box.appendChild( el( 'p', '', 'Kılavuzdaki sınıflandırmaya göre paket yönetimi, sürüm modeli ve sistem yönetimi tercihlerinizin hepsini birlikte sağlayan bir dağıtım bulunmuyor. Seçimlerinizden birini değiştirmeyi deneyin:' ) );
		var list = el( 'ul', 'finder__alts' );
		[ 'sys', 'pkg', 'rel' ].forEach( function ( key ) {
			var vals = Array.prototype.map.call( form.querySelectorAll( 'input[name="' + key + '"]' ), function ( i ) { return i.value; } );
			vals.forEach( function ( v ) {
				if ( v === a[ key ] ) { return; }
				var o = { use: a.use, rel: a.rel, pkg: a.pkg, sys: a.sys };
				o[ key ] = v;
				var n = cfg.distros.filter( function ( d ) {
					return ( o.pkg === 'any' || d.pkg === o.pkg ) && ( o.rel === 'any' || has( d.rel, o.rel ) ) && has( d.sys, o.sys );
				} );
				if ( ! n.length ) { return; }
				var li = el( 'li' );
				var b = el( 'button', 'btn', LABEL[ key ] + ': ' + optLabel( key, v ) + ' (' + n.length + ' dağıtım)' );
				b.type = 'button';
				b.addEventListener( 'click', function () {
					form.querySelector( 'input[name="' + key + '"][value="' + v + '"]' ).checked = true;
					form.requestSubmit();
				} );
				li.appendChild( b );
				list.appendChild( li );
			} );
		} );
		box.appendChild( list );
		var chg = el( 'p', 'finder__more' );
		var link = el( 'a', '', 'Ya da seçimleri kendiniz değiştirin ↑' );
		link.href = '#finder-title';
		chg.appendChild( link );
		box.appendChild( chg );
		out.replaceChildren( box );
		out.focus();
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
		function fitsWith( d, o ) {
			return ( o.pkg === 'any' || d.pkg === o.pkg ) && ( o.rel === 'any' || has( d.rel, o.rel ) ) && has( d.sys, o.sys );
		}
		var all = cfg.distros.map( function ( d, i ) { return { d: d, s: score( d, a ), i: i }; } );
		var pool = all.filter( function ( x ) { return fitsWith( x.d, a ); } );

		if ( ! pool.length ) {
			showNone( a );
			return;
		}
		pool.sort( function ( x, y ) { return y.s - x.s || x.i - y.i; } );
		var ranked = pool.slice( 0, 3 );
		var others = pool.slice( 3 );
		var note = null;
		if ( ! matches( ranked[ 0 ].d, a ).use ) {
			note = 'Bu ölçütlere uyan dağıtımlar “' + NAMES.use[ a.use ] + '” için kılavuzda ayrıca listelenmiyor; yine de seçtiğiniz paket, sürüm ve yönetim ölçütlerine uyuyorlar:';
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
