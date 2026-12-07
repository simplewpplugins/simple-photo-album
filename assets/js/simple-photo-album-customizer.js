/* Live preview for Simple Photo Album column / spacing settings. */
( function( api ) {
	var root = document.documentElement;
	var map = {
		album_columns_desktop: [ '--album_columns_desktop', 'cols' ],
		album_columns_tablet:  [ '--album_columns_tablet', 'cols' ],
		album_columns_mobile:  [ '--album_columns_mobile', 'cols' ],
		album_columns_gap:     [ '--album_columns_gutter', 'px' ],
		photo_columns_desktop: [ '--photo_columns_desktop', 'cols', '--photo_cols_desktop' ],
		photo_columns_tablet:  [ '--photo_columns_tablet', 'cols', '--photo_cols_tablet' ],
		photo_columns_mobile:  [ '--photo_columns_mobile', 'cols', '--photo_cols_mobile' ],
		photo_columns_gap:     [ '--photo_columns_gutter', 'px' ],
		simpa_border_radius:   [ '--simpa-radius', 'px' ]
	};
	Object.keys( map ).forEach( function( id ) {
		api( id, function( setting ) {
			setting.bind( function( value ) {
				var n = Math.max( 0, parseInt( value, 10 ) || 0 );
				var v = map[ id ][1] === 'cols' ? 'repeat(' + Math.max( 1, n ) + ',1fr)' : n + 'px';
				root.style.setProperty( map[ id ][0], v );
				if ( map[ id ][2] ) { root.style.setProperty( map[ id ][2], String( Math.max( 1, n ) ) ); } // masonry column count
			} );
		} );
	} );
} )( wp.customize );
