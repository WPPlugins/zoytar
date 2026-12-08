/* Zoytar widgets: each frame grows to the height its widget reports, and only from the Zoytar site it was loaded from. */
( function () {
	window.addEventListener( 'message', function ( e ) {
		var d = e.data;
		if ( ! d || typeof d.zw !== 'string' || ! ( d.h > 0 ) ) {
			return;
		}
		var f = document.getElementById( d.zw );
		if ( ! f || ! f.classList.contains( 'zoytar-widget' ) || f.getAttribute( 'data-zoytar-origin' ) !== e.origin ) {
			return;
		}
		f.style.height = Math.min( 4000, Math.ceil( d.h ) ) + 'px';
	} );
} )();
