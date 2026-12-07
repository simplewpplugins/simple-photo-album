/* "Photo Album" block. Plain JS, no build step. */
( function( wp ) {
	if ( ! wp || ! wp.blocks ) { return; }

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor || wp.editor;
	var c = wp.components;
	var SSR = wp.serverSideRender || c.ServerSideRender;
	var data = window.simpaBlockData || { categories: [], restPath: '/simple-photo-album/v1/albums', newAlbum: '' };
	var useState = wp.element.useState;
	var useEffect = wp.element.useEffect;
	var apiFetch = wp.apiFetch;
	var ALL = { value: '0', label: __( 'All albums (grid)', 'simple-photo-album' ) };

	function fetchAlbums( params ) {
		var q = Object.keys( params ).filter( function( k ) { return params[ k ] !== '' && params[ k ] != null; } )
			.map( function( k ) { return k + '=' + encodeURIComponent( params[ k ] ); } ).join( '&' );
		return apiFetch( { path: data.restPath + ( q ? '?' + q : '' ) } ).then( function( rows ) {
			return ( rows || [] ).map( function( r ) { return { value: String( r.value ), label: r.label }; } );
		} );
	}

	function mergeOptions( lists ) {
		var seen = {}, out = [ ALL ];
		seen[ ALL.value ] = true;
		lists.forEach( function( list ) {
			( list || [] ).forEach( function( o ) { if ( ! seen[ o.value ] ) { seen[ o.value ] = true; out.push( o ); } } );
		} );
		return out;
	}

	/*
	 * Searchable album picker. Albums are loaded from the server as you type, so
	 * sites with any number of albums work. Falls back to a plain dropdown of the
	 * first 100 albums on WordPress versions without ComboboxControl.
	 */
	function AlbumPicker( props ) {
		var st = useState( [] ), results = st[0], setResults = st[1];
		var sl = useState( null ), selected = sl[0], setSelected = sl[1];
		var lo = useState( true ), loading = lo[0], setLoading = lo[1];
		var em = useState( false ), empty = em[0], setEmpty = em[1];
		var se = useState( '' ), search = se[0], setSearch = se[1];

		// Label of the currently selected album (it may not be in the first page of results).
		useEffect( function() {
			if ( ! props.value ) { setSelected( null ); return; }
			fetchAlbums( { include: props.value } ).then( function( rows ) { setSelected( rows[0] || null ); } ).catch( function() {} );
		}, [ props.value ] );

		// Search, debounced.
		useEffect( function() {
			var alive = true;
			var t = setTimeout( function() {
				setLoading( true );
				fetchAlbums( { search: search, per_page: search ? 50 : 100 } ).then( function( rows ) {
					if ( ! alive ) { return; }
					setResults( rows );
					setLoading( false );
					if ( ! search ) { setEmpty( rows.length === 0 ); }
				} ).catch( function() { if ( alive ) { setLoading( false ); } } );
			}, search ? 250 : 0 );
			return function() { alive = false; clearTimeout( t ); };
		}, [ search ] );

		var options = mergeOptions( [ selected ? [ selected ] : [], results ] );
		var onChange = function( v ) { props.onChange( parseInt( v, 10 ) || 0 ); };

		var control = c.ComboboxControl ? el( c.ComboboxControl, {
			label: __( 'Show', 'simple-photo-album' ),
			help: __( 'Type to search your albums.', 'simple-photo-album' ),
			value: String( props.value || 0 ),
			options: options,
			onChange: function( v ) { onChange( v == null ? 0 : v ); },
			onFilterValueChange: function( v ) { setSearch( v || '' ); }
		} ) : el( c.SelectControl, {
			label: __( 'Show', 'simple-photo-album' ),
			value: String( props.value || 0 ),
			options: options,
			onChange: onChange
		} );

		return el( 'div', { className: 'simpa-album-picker' },
			control,
			loading && c.Spinner ? el( c.Spinner ) : null,
			props.onEmpty && empty && ! loading ? props.onEmpty() : null
		);
	}

	var icon = el( 'svg', { viewBox: '0 0 24 24', width: 24, height: 24 },
		el( 'path', { d: 'M4 5h12v10H4z', fill: 'none', stroke: 'currentColor', strokeWidth: 1.6 } ),
		el( 'path', { d: 'M8 19h12V9', fill: 'none', stroke: 'currentColor', strokeWidth: 1.6 } ),
		el( 'path', { d: 'M5 14l3.5-4 2.5 3 2-2 2.5 3', fill: 'none', stroke: 'currentColor', strokeWidth: 1.4 } )
	);

	wp.blocks.registerBlockType( 'simple-photo-album/album', {
		apiVersion: 2,
		title: __( 'Photo Album', 'simple-photo-album' ),
		description: __( 'Show one album, or a grid of all your albums.', 'simple-photo-album' ),
		icon: icon,
		category: 'media',
		keywords: [ __( 'gallery', 'simple-photo-album' ), __( 'photos', 'simple-photo-album' ), __( 'album', 'simple-photo-album' ) ],
		supports: { html: false, align: [ 'wide', 'full' ] },
		attributes: {
			albumId:  { type: 'number', default: 0 },
			category: { type: 'string', default: '' },
			columns:  { type: 'number', default: 0 },
			limit:    { type: 'number', default: 0 },
			orderby:  { type: 'string', default: 'date' },
			order:    { type: 'string', default: 'DESC' },
			filter:   { type: 'boolean', default: false },
			view:     { type: 'string', default: 'albums' },
			layout:   { type: 'string', default: '' },
			perPage:  { type: 'number', default: -1 },
			align:    { type: 'string' }
		},

		edit: function( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var isSingle = !! a.albumId;
			var isPhotos = ! isSingle && a.view === 'photos';

			var catOptions = [ { value: '', label: __( 'All categories', 'simple-photo-album' ) } ].concat( data.categories );

			var controls = [
				el( AlbumPicker, {
					key: 'album',
					value: a.albumId,
					onChange: function( v ) { set( { albumId: v } ); }
				} ),
				! isSingle ? el( c.SelectControl, {
					key: 'view',
					label: __( 'Display', 'simple-photo-album' ),
					value: a.view || 'albums',
					options: [
						{ value: 'albums', label: __( 'Albums grid (one card per album)', 'simple-photo-album' ) },
						{ value: 'photos', label: __( 'All photos (portfolio)', 'simple-photo-album' ) }
					],
					onChange: function( v ) { set( { view: v } ); }
				} ) : null,
				! isSingle && data.categories.length ? el( c.SelectControl, {
					key: 'cat',
					label: __( 'Category', 'simple-photo-album' ),
					value: a.category,
					options: catOptions,
					onChange: function( v ) { set( { category: v } ); }
				} ) : null,
				! isSingle ? el( c.SelectControl, {
					key: 'orderby',
					label: __( 'Order albums by', 'simple-photo-album' ),
					value: a.orderby + '|' + a.order,
					options: [
						{ value: 'date|DESC', label: __( 'Newest first', 'simple-photo-album' ) },
						{ value: 'date|ASC', label: __( 'Oldest first', 'simple-photo-album' ) },
						{ value: 'title|ASC', label: __( 'Title A to Z', 'simple-photo-album' ) },
						{ value: 'title|DESC', label: __( 'Title Z to A', 'simple-photo-album' ) },
						{ value: 'menu_order|ASC', label: __( 'Custom (album "Order" field)', 'simple-photo-album' ) },
						{ value: 'rand|DESC', label: __( 'Random', 'simple-photo-album' ) }
					],
					onChange: function( v ) { var p = v.split( '|' ); set( { orderby: p[0], order: p[1] } ); }
				} ) : null,
				! isSingle && c.ToggleControl ? el( c.ToggleControl, {
					key: 'filter',
					label: isPhotos ? __( 'Show album filter', 'simple-photo-album' ) : __( 'Show category filter', 'simple-photo-album' ),
					help: isPhotos ? __( 'Buttons above the photos that show one album at a time.', 'simple-photo-album' ) : __( 'Buttons above the grid that filter albums by category.', 'simple-photo-album' ),
					checked: !! a.filter,
					onChange: function( v ) { set( { filter: !! v } ); }
				} ) : null,
				isSingle || isPhotos ? el( c.SelectControl, {
					key: 'layout',
					label: __( 'Layout', 'simple-photo-album' ),
					value: a.layout || '',
					options: [
						{ value: '', label: __( 'Default (Customizer setting)', 'simple-photo-album' ) },
						{ value: 'grid', label: __( 'Grid (equal size, cropped)', 'simple-photo-album' ) },
						{ value: 'masonry', label: __( 'Masonry (natural shape)', 'simple-photo-album' ) }
					],
					onChange: function( v ) { set( { layout: v } ); }
				} ) : null,
				isSingle || isPhotos ? el( c.RangeControl, {
					key: 'perpage',
					label: __( 'Photos per page ("Load more")', 'simple-photo-album' ),
					help: __( '-1 uses the Customizer setting, 0 shows all photos.', 'simple-photo-album' ),
					value: typeof a.perPage === 'number' ? a.perPage : -1,
					min: -1, max: 100,
					onChange: function( v ) { set( { perPage: typeof v === 'number' ? v : -1 } ); }
				} ) : null,
				el( c.RangeControl, {
					key: 'cols',
					label: __( 'Columns (0 = use Customizer setting)', 'simple-photo-album' ),
					value: a.columns,
					min: 0, max: 8,
					onChange: function( v ) { set( { columns: v || 0 } ); }
				} ),
				el( c.RangeControl, {
					key: 'limit',
					label: isSingle || isPhotos ? __( 'Max photos (0 = all)', 'simple-photo-album' ) : __( 'Max albums (0 = all)', 'simple-photo-album' ),
					value: a.limit,
					min: 0, max: 100,
					onChange: function( v ) { set( { limit: v || 0 } ); }
				} )
			];

			var preview;
			if ( SSR ) {
				preview = el( c.Disabled || 'div', null, el( SSR, { block: 'simple-photo-album/album', attributes: {
					albumId: a.albumId, category: a.category, columns: a.columns, limit: a.limit, orderby: a.orderby, order: a.order, filter: !! a.filter, view: a.view || 'albums', layout: a.layout || '', perPage: typeof a.perPage === 'number' ? a.perPage : -1
				} } ) );
			}

			var blockProps = be.useBlockProps ? be.useBlockProps() : { className: props.className };

			return el( 'div', blockProps,
				el( be.InspectorControls, null, el( c.PanelBody, { title: __( 'Album settings', 'simple-photo-album' ), initialOpen: true }, controls ) ),
				preview
			);
		},

		save: function() { return null; }
	} );
} )( window.wp );
