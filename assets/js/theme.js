( function () {
	'use strict';

	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'primary-nav' );

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	// Alt menüler için (mobilde) açma düğmeleri.
	document.querySelectorAll( '.menu--primary .menu-item-has-children' ).forEach( function ( li ) {
		var link = li.querySelector( ':scope > a' );
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'submenu-toggle';
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.setAttribute( 'aria-label', ( link ? link.textContent.trim() : '' ) + ' alt menüsü' );
		btn.addEventListener( 'click', function () {
			var open = li.classList.toggle( 'is-open' );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
		if ( link ) {
			link.insertAdjacentElement( 'afterend', btn );
			// "#" bağlantılı başlıklar sadece alt menüyü açsın.
			if ( link.getAttribute( 'href' ) === '#' ) {
				link.addEventListener( 'click', function ( e ) {
					e.preventDefault();
					btn.click();
				} );
			}
		}
	} );

	// Escape: açık menüleri kapat.
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		document.querySelectorAll( '.menu--primary .is-open' ).forEach( function ( el ) {
			el.classList.remove( 'is-open' );
		} );
		if ( document.activeElement && document.activeElement.blur && nav && nav.contains( document.activeElement ) ) {
			document.activeElement.blur();
		}
	} );

	// Haber arşivi açılır listesi.
	document.querySelectorAll( '[data-nav-select]' ).forEach( function ( sel ) {
		sel.addEventListener( 'change', function () {
			if ( sel.value ) {
				window.location.href = sel.value;
			}
		} );
	} );
}() );
