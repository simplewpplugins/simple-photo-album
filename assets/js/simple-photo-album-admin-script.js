/* Simple Photo Album admin 1.3.0 */
jQuery( function( $ ) {
	'use strict';

	var L = window.simpaAdmin || {};
	var $list = $( '#gallery-metabox-list' );
	var $box = $( '.simpa-photos-metabox' );
	var $coverBox = $( '#simpa-album-cover-metabox-container' );
	var $coverInput = $( '#_album_cover' );

	/* ---------------------------------------------------------- copy shortcode (list + metabox) */

	$( document ).on( 'click', '.simpa-copy', function( e ) {
		e.preventDefault();
		var $b = $( this ), text = $b.data( 'copy' );
		var done = function() {
			$b.addClass( 'is-copied' );
			var old = $b.is( '.button' ) ? $b.text() : null;
			if ( old !== null ) { $b.text( L.copied || 'Copied!' ); }
			setTimeout( function() { $b.removeClass( 'is-copied' ); if ( old !== null ) { $b.text( old ); } }, 1500 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( text ).then( done, fallback );
		} else {
			fallback();
		}
		function fallback() {
			var $t = $( '<textarea readonly>' ).val( text ).css( { position: 'fixed', top: '-1000px' } ).appendTo( 'body' );
			$t[0].select();
			try { document.execCommand( 'copy' ); done(); } catch ( err ) {}
			$t.remove();
		}
	} );

	if ( ! window.wp || ! wp.media ) { return; } // list screen: nothing else to do

	/* ---------------------------------------------------------- helpers */

	function sizeUrl( att, prefer ) {
		var s = att.sizes || {};
		for ( var i = 0; i < prefer.length; i++ ) {
			if ( s[ prefer[ i ] ] && s[ prefer[ i ] ].url ) { return s[ prefer[ i ] ].url; }
		}
		return att.url; // small images may have no generated sizes (1.2.x threw an error here)
	}

	function ids() {
		return $list.find( 'input[name="_simpa_photos[]"]' ).map( function() { return parseInt( this.value, 10 ); } ).get();
	}

	function refresh() {
		var n = $list.children( '.simpa-photo' ).length;
		var tpl = n === 1 ? ( L.countSingular || '%s photo' ) : ( L.countPlural || '%s photos' );
		$box.find( '.simpa-photo-count' ).text( tpl.replace( '%s', n.toLocaleString() ) );
		$box.toggleClass( 'is-empty', n === 0 );

		var cover = parseInt( $coverInput.val(), 10 ) || 0;
		$list.children( '.simpa-photo' ).each( function() {
			$( this ).toggleClass( 'is-cover', cover && parseInt( $( this ).data( 'id' ), 10 ) === cover );
		} );
	}

	function iconButton( cls, label, icon, tag ) {
		var $el = $( '<' + ( tag || 'button' ) + '>' ).addClass( cls ).attr( { title: label, 'aria-label': label } );
		if ( ! tag ) { $el.attr( 'type', 'button' ); }
		return $el.append( $( '<span class="dashicons" aria-hidden="true">' ).addClass( 'dashicons-' + icon ) );
	}

	function photoItem( att ) {
		var $li = $( '<li class="simpa-photo">' ).attr( 'data-id', att.id );
		$li.append( $( '<input type="hidden" name="_simpa_photos[]">' ).val( att.id ) );
		$li.append( $( '<img class="image-preview" alt="" draggable="false">' ).attr( 'src', sizeUrl( att, [ 'thumbnail', 'medium', 'full' ] ) ) );
		$li.append( $( '<span class="simpa-cover-badge">' ).text( L.isCover || 'Cover' ) );
		var $c = $( '<span class="controls">' );
		$c.append( iconButton( 'simpa-set-cover', L.setCover || 'Set as cover', 'star-filled' ) );
		$c.append( iconButton( 'simpa-edit-image', L.edit || 'Edit details', 'edit', 'a' ).attr( { href: ( L.editUrl || '' ) + att.id, target: '_blank', rel: 'noopener' } ) );
		$c.append( iconButton( 'remove-image', L.remove || 'Remove', 'no-alt' ) );
		return $li.append( $c );
	}

	function setCover( id, url ) {
		id = parseInt( id, 10 ) || 0;
		$coverInput.val( id || '' );
		var $prev = $coverBox.find( '.simpa-cover-preview' );
		$prev.find( 'img' ).remove();
		var $trigger = $( '#simpa-album-cover-trigger' );
		if ( id && url ) {
			$prev.prepend( $( '<img alt="">' ).attr( 'src', url ) );
			$coverBox.removeClass( 'no-cover' ).addClass( 'has-cover' );
			$trigger.text( $trigger.data( 'change-text' ) );
		} else {
			$coverBox.removeClass( 'has-cover' ).addClass( 'no-cover' );
			$trigger.text( $trigger.data( 'set-text' ) );
		}
		refresh();
	}

	/* ---------------------------------------------------------- album cover */

	var coverFrame;

	$( document ).on( 'click', '#simpa-album-cover-trigger, #simpa-album-cover-preview', function( e ) {
		e.preventDefault();
		var $t = $( this );
		if ( ! coverFrame ) {
			coverFrame = wp.media( {
				title: $t.data( 'uploader-title' ),
				button: { text: $t.data( 'uploader-button-text' ) },
				library: { type: 'image' },
				multiple: false
			} );
			coverFrame.on( 'open', function() {
				var sel = coverFrame.state().get( 'selection' ), id = parseInt( $coverInput.val(), 10 );
				sel.reset( id ? [ wp.media.attachment( id ) ] : [] );
			} );
			coverFrame.on( 'select', function() {
				var att = coverFrame.state().get( 'selection' ).first().toJSON();
				setCover( att.id, sizeUrl( att, [ 'medium', 'large', 'full' ] ) );
			} );
		}
		coverFrame.open();
	} );

	$( document ).on( 'click', '#simpa-album-cover-remove', function( e ) {
		e.preventDefault();
		setCover( 0 );
	} );

	/* ---------------------------------------------------------- photos */

	var photoFrame;

	$( document ).on( 'click', 'a.photo-add', function( e ) {
		e.preventDefault();
		var $t = $( this );
		if ( ! photoFrame ) {
			photoFrame = wp.media( {
				title: $t.data( 'uploader-title' ),
				button: { text: $t.data( 'uploader-button-text' ) },
				library: { type: 'image' },
				multiple: 'add'
			} );
			photoFrame.on( 'open', function() { photoFrame.state().get( 'selection' ).reset(); } );
			photoFrame.on( 'select', function() {
				var existing = ids(), skipped = false;
				photoFrame.state().get( 'selection' ).each( function( model ) {
					var att = model.toJSON();
					if ( existing.indexOf( att.id ) !== -1 ) { skipped = true; return; }
					existing.push( att.id );
					$list.append( photoItem( att ) );
				} );
				refresh();
				$list.sortable( 'refresh' );
				if ( skipped && L.duplicates && wp.a11y ) { wp.a11y.speak( L.duplicates ); }
			} );
		}
		photoFrame.open();
	} );

	$( document ).on( 'click', '#gallery-metabox-list .remove-image', function( e ) {
		e.preventDefault();
		var $li = $( this ).closest( 'li' );
		$li.fadeOut( 150, function() { $li.remove(); refresh(); } );
	} );

	$( document ).on( 'click', '.simpa-remove-all', function( e ) {
		e.preventDefault();
		if ( window.confirm( L.confirmRemoveAll || 'Remove all photos?' ) ) {
			$list.empty();
			refresh();
		}
	} );

	$( document ).on( 'click', '#gallery-metabox-list .simpa-set-cover', function( e ) {
		e.preventDefault();
		var $li = $( this ).closest( 'li' );
		var id = $li.data( 'id' );
		var url = $li.find( 'img' ).attr( 'src' );
		/* Use a bigger size for the preview if the attachment is loaded. */
		var model = wp.media.attachment( id );
		var apply = function() { setCover( id, model.get( 'sizes' ) ? sizeUrl( model.toJSON(), [ 'medium', 'large', 'full' ] ) : url ); };
		if ( model.get( 'url' ) ) { apply(); } else { setCover( id, url ); model.fetch().done( apply ); }
	} );

	$list.sortable( {
		items: '> li',
		cursor: 'grabbing',
		tolerance: 'pointer',
		placeholder: 'simpa-photo-placeholder',
		forcePlaceholderSize: true
	} );

	refresh();
} );
