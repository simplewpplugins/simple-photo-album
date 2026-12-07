=== Simple Photo Album – Albums Grid & Filterable Photo Gallery ===
Contributors: simplewpplugins, aswingiri
Tags: photo album, photo gallery, filterable gallery, masonry gallery, portfolio
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Photo albums with an albums grid, a filterable portfolio gallery, masonry layout, Load More and a lightbox. Styled in the Customizer.

== Description ==

**Simple Photo Album** is a lightweight photo album plugin with an **albums grid**, a **filterable photo gallery** in portfolio style, a **masonry layout** and a fast, touch-friendly **lightbox**, without a maze of settings.

Create as many albums as you like, add photos from the Media Library and drag them into order. Then show them on any page with a shortcode or the **Photo Album** block:

* **Albums grid** - one card per album, filterable by category ("All | Weddings | Travel").
* **Single album** - the photos of one album, with a "Load more" button for big albums.
* **Portfolio** - photos from many albums in one gallery, filterable by album name, loaded page by page.

Make it match your site in the **WordPress Customizer**: style, columns, spacing, corners, hover effect, grid or masonry layout and lightbox options, with a live preview before you publish. No coding needed.

[youtube https://youtu.be/slzJjPm0sdE]

= Features =

* **Albums grid** and album pages, responsive on desktop, tablet and mobile
* **Two filterable galleries:** filter the albums grid by category, or filter a portfolio of photos by album. Instant, no page reload, and filtered views get a shareable link
* **Portfolio view:** photos from all (or chosen) albums in one gallery
* **Masonry layout:** photos in their natural shape in staggered columns, or an even grid
* **Load More button** for big albums and portfolios, so pages stay fast with hundreds of photos
* **Customizer settings with live preview** (every setting is explained in the FAQ)
* Drag & drop photo ordering and one-click "Set as cover"
* Built-in lightbox: swipe, swipe down to close, keyboard, zoom, slideshow, fullscreen, thumbnails, captions and an optional download button
* **No double lightboxes:** other lightbox scripts are blocked on album photos (tested with Fancybox 3 and 5, Lightbox2, GLightbox and Magnific Popup)
* The phone's back button closes the lightbox instead of leaving the page
* Album categories, album descriptions and an "All albums" back link
* Photo Album block with a searchable album picker
* Lazy-loaded, responsive images; keyboard and screen reader friendly
* Template overrides in your (child) theme
* Password-protected and private albums are respected everywhere

= Customize the look in the Customizer =

Go to **Appearance > Customize > Simple Photo Album**:

* **Albums** - Modern or Classic style, where the album title appears, hover effect, photo count, corner radius, columns for desktop, tablet and mobile, spacing, and the page with all your albums.
* **Album Photos** - grid or masonry layout, photos per page ("Load more") for albums and the portfolio, photo order, whether the cover is added to the album, columns and spacing.
* **Lightbox** - built-in lightbox or your theme's, thumbnails, captions, slideshow, download button and right-click protection.
* **Advanced** - thumbnail sizes for album covers and photos.

Columns, spacing and corner radius update instantly in the preview; nothing changes for visitors until you click **Publish**. Shortcode options override these settings for a single gallery.

= Quick start =

1. Go to **Photo Albums > Add Album**, give it a title and click **Add Photos**.
2. Drag photos into order and (optionally) set a cover. Click **Publish**.
3. Add a shortcode to a page:
    * `[simple_photo_album]` - all albums
    * `[simple_photo_album id="12"]` - one album
    * `[simple_photo_album view="photos" filter="yes"]` - a filterable portfolio of all photos

Every option is listed in the **Shortcodes** section below. Every album also has its own page, e.g. `yoursite.com/album/summer-trip/`.

= Using categories =

Categories group **albums** (not individual photos).

1. Go to **Photo Albums > Categories** and add categories, e.g. Weddings, Travel, Events. Sub-categories work too.
2. In each album, tick its categories in the **Album Categories** box. An album can be in several categories.
3. Show one category with `category="weddings"`, or let visitors switch with `filter="yes"` (see Shortcodes).

The category **slug** is shown in the Slug column on the Categories screen. Choosing a parent category also includes albums from its sub-categories.

= Photo Album block =

In the block editor, click **+** and search for **Photo Album**. In the block settings:

* **Show** - search your albums and pick one, or choose **All albums**.
* **Display** - **Albums grid** or **All photos (portfolio)**.
* **Category**, **Order albums by**, and **Show category filter** / **Show album filter**.
* **Layout** - grid or masonry (album and portfolio).
* **Photos per page** - for "Load more": -1 uses the Customizer setting, 0 shows all.
* **Columns** and **Max albums / Max photos**.

The block shows a live preview and supports wide and full width. It requires WordPress 5.6 or later; shortcodes work everywhere.

== Shortcodes ==

All galleries use one shortcode, `[simple_photo_album]`, in three views. Options are added like `[simple_photo_album columns="3" filter="yes"]`. Values go in straight double quotes.

= 1. Albums grid (default) =

`[simple_photo_album]` shows one card per album. Clicking a card opens the album's page.

* `category="weddings"` - only albums in these categories (slugs, comma separated: `category="weddings,events"`).
* `ids="4,9,2"` - only these albums, in this order.
* `orderby="date"` - `date` (default), `title`, `menu_order` (the album's Order field), `modified` or `rand` (random).
* `order="DESC"` - `DESC` (newest first / Z to A, default) or `ASC`.
* `limit="8"` - show at most this many albums. Default: all.
* `filter="yes"` - **category filter**: "All" plus a button for each category in the grid, sorted by name. Or list the buttons yourself, in your order: `filter="weddings,travel,events"`.
* `columns`, `columns_tablet`, `columns_mobile`, `gap` - see "Options for every view".

= 2. Single album =

`[simple_photo_album id="12"]` shows the photos of one album. The ID is shown in the album editor's shortcode box and in the albums list.

* `layout="masonry"` - natural photo shapes in staggered columns. `layout="grid"` - equal, cropped tiles. Default: the Customizer setting (Grid).
* `per_page="20"` - show 20 photos with a **Load more** button below. `per_page="0"` shows all. Default: the Customizer setting (40 for new sites; all photos for sites updated from 1.2).
* `limit="10"` - show at most this many photos in total.
* `lightbox="no"` - open photos directly or with your theme's lightbox. `lightbox="yes"` turns the built-in lightbox on for one album when it's off in the Customizer.
* `columns`, `columns_tablet`, `columns_mobile`, `gap` - see "Options for every view".

= 3. Portfolio (all photos) =

`[simple_photo_album view="photos"]` shows photos from many albums in one gallery: albums in the chosen order, each album's photos in their arranged order. Photos of password-protected albums are never included.

* `filter="yes"` - **album filter**: "All" plus a button for each album, with its number of photos. Clicking a button shows that album's photos (fetched from the server, so every photo is found, even ones not loaded yet).
* `per_page="24"` - photos per page, with a **Load more** button. `per_page="0"` shows all (not recommended for hundreds of photos). Default: the Customizer setting (24).
* `layout`, `limit`, `lightbox` - as for a single album.
* `ids`, `category`, `orderby`, `order` - choose and order the albums, as for the albums grid.
* `columns`, `columns_tablet`, `columns_mobile`, `gap` - see below.

= Options for every view =

* `columns="3"` - columns on desktop. Without the next two options, tablets use up to 3 and phones up to 2.
* `columns_tablet="2"` - columns on tablets (768 to 1280 pixels wide).
* `columns_mobile="1"` - columns on phones (under 768 pixels wide).
* `gap="20"` - space between items, in pixels.

= Filterable galleries =

There are two filter styles:

* **Albums grid by category:** `[simple_photo_album filter="yes"]`. Assign categories to albums first. A parent category's button includes its sub-categories; albums without a category appear under **All** only.
* **Portfolio by album:** `[simple_photo_album view="photos" filter="yes"]`.

Both filter instantly without reloading the page, show counts on the buttons, and update the address (e.g. `yoursite.com/gallery/#weddings`) so a filtered view can be shared or linked from a menu. Without JavaScript, all items are shown. Active button colours can be changed with the CSS variables `--simpa-filter-active-bg` and `--simpa-filter-active-color`.

= Load More and masonry =

* **Load more** appears only when there are more photos than `per_page`. It adds the next page without reloading, shows "Showing 24 of 120 photos", and new photos join the lightbox. In a filtered portfolio it loads more of the chosen album.
* **Masonry** uses WordPress's uncropped 768 px image size, so it works without regenerating thumbnails. Photos fill down each column; each "Load more" adds a new block of columns, so photos already on screen never move.

= Examples =

* `[simple_photo_album columns="3" gap="24"]` - all albums in 3 columns
* `[simple_photo_album filter="yes" orderby="title" order="ASC"]` - albums A to Z with category buttons
* `[simple_photo_album category="travel" limit="6"]` - six travel albums
* `[simple_photo_album ids="15,8,23"]` - three hand-picked albums, in that order
* `[simple_photo_album id="12" layout="masonry" per_page="30"]` - one album in masonry, 30 photos at a time
* `[simple_photo_album view="photos" filter="yes"]` - portfolio of all photos, filterable by album
* `[simple_photo_album view="photos" category="weddings" layout="masonry" columns="3"]` - wedding photos in a 3-column masonry
* `[simple_photo_album view="photos" ids="15,8" per_page="12" filter="yes"]` - two albums, 12 photos at a time

Shortcodes work in posts, pages, widgets and page builders that support shortcodes. In theme files use `<?php echo do_shortcode( '[simple_photo_album]' ); ?>`.

== Installation ==

= Automatic installation =

1. In your dashboard go to **Plugins > Add New**.
2. Search for "Simple Photo Album".
3. Click **Install Now**, then **Activate**.

= Manual installation =

1. Download *simple-photo-album.zip*.
2. Go to **Plugins > Add New > Upload Plugin** and choose the file, or extract it and upload the `simple-photo-album` folder to `/wp-content/plugins/` by FTP.
3. Activate the plugin from the **Plugins** screen.

= After activating =

1. If you already had images in the Media Library, regenerate thumbnails so they get the plugin's image sizes.
2. Create your first album (see "Quick start" in the Description).
3. Optional: set your colours, columns and lightbox options in **Appearance > Customize > Simple Photo Album**.

= Creating and editing an album =

Go to **Photo Albums > Add Album** (or edit an existing album). The album editor has these boxes:

* **Title** - the album name, shown on the album card and the album page.
* **Photos** - click **Add Photos** to choose images from the Media Library (you can also upload new ones there). Select several at once with Ctrl/Cmd or Shift. Images already in the album are skipped.
    * **Reorder:** drag photos into the order you want.
    * **Set as cover:** the star icon on a photo.
    * **Edit details:** the pencil icon opens the image in the Media Library, where you set its **caption** (shown in the lightbox) and **alt text** (for screen readers and search engines).
    * **Remove:** the X icon removes a photo from the album. **Remove all** empties the album. Images always stay in your Media Library.
* **Album Cover** - optional. Click the preview or **Set Album Cover Photo**. Without a cover, the first photo is used. Click **Remove** to go back to the first photo.
* **Album Description** - optional text shown above the photos on the album's own page (not in embedded shortcodes).
* **Album Categories** - tick one or more categories, or add a new one. See "Using categories" in the Description.
* **Display this album** - the album's shortcode with a **Copy** button, plus a short list of options.
* **Page Attributes > Order** - a number used when albums are sorted with `orderby="menu_order"` (lowest first).
* **Publish > Visibility** - Public, Private (only logged-in editors and admins can see it) or Password protected.

Click **Publish** or **Update** to save. Albums with no photos are not shown in the albums grid until you add photos.

The **Photo Albums > All Albums** screen shows each album's cover, number of photos and shortcode (with a copy button). Quick Edit is safe to use and does not change the album's photos.

= Updating from version 1.2 =

Your albums, photos, covers, shortcodes, settings and theme template overrides keep working, and albums look the same as before. To use the new behaviour:

* **Photo order** - choose "As arranged in the album editor" to use your drag & drop order.
* **Add the cover photo to the album** - untick it to show only the album's photos.
* **Style** - choose "Classic" if you prefer the version 1.2 look.

All three are in **Appearance > Customize > Simple Photo Album**.

== Frequently Asked Questions ==

= Is Simple Photo Album free? =

Yes! Simple Photo Album is and always will be free.

= How do I display all albums on a page? =

Add `[simple_photo_album]` to the page, or use the Photo Album block.

= How do I show only some albums? =

Use a category, `[simple_photo_album category="weddings"]`, or pick albums by ID, `[simple_photo_album ids="4,9,2"]`. See "Using categories" in the Description.

= How do I show all photos of all albums together? =

Use the portfolio view: `[simple_photo_album view="photos"]`. Add `filter="yes"` for album buttons and `layout="masonry"` for a masonry layout. See "3. Portfolio" in the Shortcodes section.

= My album has hundreds of photos. Will the page be slow? =

No. Albums and the portfolio show a set number of photos with a **Load more** button below. Set the number in **Customize > Simple Photo Album > Album Photos**, or per gallery with `per_page="30"`. Sites updated from version 1.2 show all photos at once until you set a number.

= How do I make a filterable gallery? =

Assign categories to your albums, then use `[simple_photo_album filter="yes"]` or turn on **Show category filter** in the Photo Album block. See "Filterable galleries" in the Shortcodes section.

= How do I change the number of columns on mobile? =

Go to **Appearance > Customize > Simple Photo Album** and set columns for desktop, tablet and mobile. You can also set them per shortcode, e.g. `[simple_photo_album columns="3" columns_mobile="1"]`.

= Two lightboxes opened when clicking a photo. Is that fixed? =

Yes, since 1.3.0. The plugin uses its own lightbox and stops other lightbox scripts from reacting to clicks on album photos. This was tested with Fancybox 3 and 5, Lightbox2, GLightbox and Magnific Popup. If another script still opens on your site, please tell us in the support forum. If you prefer your theme's lightbox, choose **Lightbox > None** in the Customizer, or use `lightbox="no"` on a shortcode.

= My photos are not in the order I arranged them. =

Sites updated from 1.2 keep the old order (by upload date) so nothing changes unexpectedly. Go to **Customize > Simple Photo Album > Album Photos > Photo order** and choose "As arranged in the album editor".

= The cover photo shows up inside my album. =

Version 1.2 added the cover to the album's photos when it wasn't one of them, and sites updated from 1.2 keep that. To show only the album's photos, untick **Customize > Simple Photo Album > Album Photos > Add the cover photo to the album**.

= Why isn't my new album in the albums grid? =

Albums without photos are hidden until you add photos. Also check that the album is published (not a draft or private). Developers can list empty albums with a placeholder: `add_filter( 'simpa_show_empty_albums', '__return_true' );`

= Where do photo captions come from? =

From the Media Library. In the album editor, click the pencil icon on a photo to edit its caption and alt text.

= Can I password-protect an album? =

Yes. In the album editor, set **Publish > Visibility** to "Password protected". The album still appears in the albums grid with a lock icon, but its photos are only shown after the password is entered. Note that, as with all WordPress media, someone who has the direct link to an image file can still open it.

= Does it work with page builders? =

Yes. Use the builder's shortcode element (for example Elementor's Shortcode widget) with any of the shortcodes above. Styles load correctly wherever the gallery appears.

= How do I customise the HTML? =

Copy a file from the plugin's `templates` folder to `your-theme/simple-photo-album/` and edit it there (use a child theme so updates don't overwrite it). Templates copied from version 1.2 keep working. See "Developers: how do I override the templates?" below.

= I updated the thumbnail sizes but nothing changed. =

Existing images keep their old sizes until you regenerate thumbnails, for example with the Regenerate Thumbnails plugin.

= Is the plugin translated? =

It is translation-ready. Translations are managed on translate.wordpress.org and installed automatically. Contributions are welcome!

= What happens to my albums if I deactivate or delete the plugin? =

Nothing is deleted. Albums, photos and settings stay in your database, and everything is back when you activate the plugin again. Your images always stay in the Media Library.

= What can visitors do in the lightbox? =

Click a photo to open it in the lightbox.

**Mouse and keyboard**

* Left / Right arrow keys or the arrow buttons - previous / next photo
* Home / End - first / last photo
* Esc - close (or zoom out when zoomed in)
* + / - / Z, or double-click the photo - zoom in and out; drag to look around when zoomed
* Click the thumbnails at the bottom to jump to a photo
* Click outside the photo to close
* Ctrl/Cmd-click a photo in the grid to open the image file in a new tab

**Touch screens**

* Swipe left / right - previous / next photo
* Swipe up or down - close
* Double-tap - zoom; drag to look around
* The phone's back button closes the lightbox

**Toolbar buttons:** zoom, slideshow (play / pause), fullscreen, download (if enabled) and close. Turn individual features on or off under **Customize > Simple Photo Album > Lightbox**.

= What does each Customizer setting do? =

All settings are in **Appearance > Customize > Simple Photo Album**. Changes to columns, spacing and corner radius preview instantly.

**Albums** (the albums grid)

* **Style** - *Modern* (rounded cards, shadow) or *Classic* (the version 1.2 look). Default: Modern. Applies to album cards and photos.
* **Album title** - *On the cover* (always visible), *Below the cover* or *Show on hover* (always visible on touch screens). Default: On the cover. Modern style only.
* **Hover effect** - *Zoom*, *Grayscale* or *None*. Default: Zoom. Modern style only.
* **Show number of photos** - Default: on.
* **Corner radius (px)** - Default: 8. Modern style only.
* **No. of album columns** - Desktop 4, Tablet 3, Mobile 2 by default.
* **Space between columns and rows (px)** - Default: 15.
* **Albums page** - the page that contains `[simple_photo_album]`. When set, every album page gets an "All albums" link back to it. Default: none.

**Album Photos** (single albums and the portfolio)

* **Photo layout** - *Grid* (equal, cropped tiles) or *Masonry* (natural shapes in staggered columns). Default: Grid. Override per gallery with `layout=""`.
* **Photos per page in an album** - albums with more photos get a "Load more" button; 0 shows all. Default: 40 (0 for sites updated from 1.2). Override with `per_page=""`.
* **Photos per page in the portfolio view** - Default: 24. Override with `per_page=""`.
* **Photo order** - *As arranged in the album editor* or *Upload order* (version 1.2 behaviour). Default: as arranged (sites updated from 1.2 start on upload order; see FAQ).
* **Add the cover photo to the album** - when the cover is not one of the album's photos, show it as the last photo (version 1.2 behaviour). Default: off (on for sites updated from 1.2).
* **No. of photo columns** - Desktop 4, Tablet 3, Mobile 2 by default.
* **Space between columns and rows (px)** - Default: 15.

**Lightbox**

* **Lightbox** - *Built-in lightbox* or *None* (photos link to the image file, or your theme's lightbox handles them). Default: built-in.
* **Show thumbnail strip** - Default: on. Hidden automatically on very short screens.
* **Show captions** - the caption from the Media Library. Default: on.
* **Show slideshow button** - Default: on.
* **Show download button** - Default: off.
* **Discourage saving images** - disables right-click and dragging on photos. Default: on. This only deters casual copying; it cannot stop determined users.

**Advanced** (thumbnail sizes)

* **Cover image width / height** - size of album covers in the grid. Default: 300 x 350 px.
* **Album photo width / height** - size of photo thumbnails in an album. Default: 300 x 350 px.

Thumbnails are cropped to these sizes. After changing them, regenerate thumbnails (for example with the Regenerate Thumbnails plugin), otherwise existing images keep their old size. The lightbox always shows the full image.

= Developers: how do I override the templates? =

Copy any of these files from `wp-content/plugins/simple-photo-album/templates/` to `wp-content/themes/your-theme/simple-photo-album/` (child theme first, then parent theme are checked):

* `albums.php` - the albums grid. Variables: `$data` (array of albums: `id`, `title`, `cover`, `cover_id`, `images_count`, `protected`), `$classes`, `$style`, `$show_count`.
* `album.php` - photos of one album. Variables: `$id` (album ID), `$photos` (attachment IDs), `$classes`, `$style`, `$lightbox`, `$group`, `$image_size`, `$sizes`, `$batch`.
* `photos.php` - the portfolio view. Variables: `$items` (each: `image_id`, `album_id`, `keys`), plus the same as `album.php`.
* `photo-item.php` - one photo. Used by `album.php`, `photos.php` and "Load more", so override it to change how every photo looks. Keep `data-simpa-keys` on the `.item` element (the album filter uses it).
* `album-filter.php` - the filter buttons. Variables: `$buttons` (each: `slug`, `name`, `count`), `$map` (album ID => category slugs, albums grid only), `$total`, `$noun` (`albums` or `photos`), `$hidden`. Keep the `simpa-filter`, `simpa-filter__btn` and `data-filter` attributes.
* `load-more.php` - the "Load more" button and "Showing X of Y photos". Keep the `simpa-load-more` classes.
* `album-header.php` - description and "All albums" link on an album's own page. Variables: `$album` (WP_Post), `$albums_page` (page ID).
* `empty-album.php`, `invalid-album.php`, `no-album.php` - messages for an empty album, an invalid or hidden album, and no albums.

To use the built-in lightbox in your own `album.php`, give each photo link `data-simpa-lightbox="any-group-name"` (links with the same name form one gallery) and `href` pointing to the full image. Optional: `data-caption`, `data-srcset`, `data-width`, `data-height`. Links copied from version 1.2 (`data-fancybox`) also work.

= Developers: how do I change the album URL? =

`add_filter( 'simpa_album_slug', function ( $rewrite ) {
    $rewrite['slug'] = 'gallery';
    return $rewrite;
} );`

Then go to **Settings > Permalinks** and click **Save Changes**.

= Developers: which filters are available? =

* `simpa_album_photos( $ids, $album_id )` - photo IDs shown in an album.
* `simpa_albums_query_args( $args, $atts )` - WP_Query arguments for the albums grid.
* `simpa_photo_link_attributes( $attributes, $image_id, $album_id )` - attributes of each photo link.
* `simpa_lightbox_settings( $settings )` - lightbox options and texts passed to JavaScript (e.g. `slideshowSpeed` in milliseconds, default 4000).
* `simpa_show_empty_albums( $show, $album_id )` - list albums without photos (default false).
* `simpa_filter_buttons( $buttons, $filter, $noun )` - the filter buttons (slug, name, count); `$noun` is `albums` or `photos`.
* `simpa_portfolio_items( $items, $atts )` - photos of the portfolio view, in order.
* `simpa_photo_image_size( $size, $layout )` - thumbnail size (`simpa_gallery_photo` for grid, `medium_large` for masonry).
* `simpa_load_more_text( $text )` - text of the "Load more" button.
* `simpa_filter_all_text( $text )` - text of the "All" filter button.
* `simpa_css_variables( $vars )` - CSS variables added to the plugin stylesheet.
* `simpa_container_classes( $classes, $base )` - classes of the grid containers.
* `simpa_load_assets( $load )` - force loading the plugin's CSS and JavaScript on the current page.
* `simpa_default_options( $defaults )` - default values of all settings.
* `simpa_album_post_type_args( $args )` and `simpa_album_category_args( $args )` - post type and taxonomy registration.
* `simpa_back_link_text( $text )` - text of the "All albums" link.
* From version 1.2: `simple_photo_album_template( $path, $template )`, `simpa_album_slug( $rewrite )`, `album_cover_id( $id, $post )`, `has_album_cover( $has, $post, $id )`.

Example, slower slideshow:

`add_filter( 'simpa_lightbox_settings', function ( $settings ) {
    $settings['slideshowSpeed'] = 6000;
    return $settings;
} );`

= Developers: which actions are available? =

* `simpa_album_saved( $post_id )` - after an album's photos and cover are saved.
* `simpa_upgraded( $old_version, $new_version )` - after the plugin updates its settings to a new version.
* `simpa_activation` and `simpa_deactivation` - on plugin activation and deactivation.

= Developers: how do I style the plugin with CSS? =

Style the plugin from your theme with these classes: `.simpa-albums-container`, `.simpa-album-block`, `.simpa-album-cover`, `.simpa-album-title`, `.simpa-album-photo-count`, `.simpa-gallery-container`, `.simpa-gallery-container .item`, and `.simpa-lb` for the lightbox. Filter buttons: `.simpa-filter`, `.simpa-filter__btn`, `.simpa-filter__btn.is-active`, `.simpa-filter__count`; active colours via `--simpa-filter-active-bg` and `--simpa-filter-active-color`, e.g. `.simpa-filter { --simpa-filter-active-bg: #c0392b; }`. Columns, gaps and corner radius are CSS variables (`--album_columns_desktop`, `--photo_columns_gutter`, `--simpa-radius` and so on), so you can also override them per page.

= Developers: is there a JavaScript API? =

* `SimpaLightbox.open( [ 'a.jpg', { src: 'b.jpg', caption: 'Hello' } ], 0 )` - open the lightbox with your own images.
* `SimpaLightbox.close()` - close it.
* DOM events `simpa:lightbox:open`, `simpa:lightbox:change` and `simpa:lightbox:close` (the photo index is in `event.detail.index`).
* `simpa:filter:change` - fired on the filterable grid when a category is chosen (`event.detail.category`, `event.detail.shown`).
* `simpa:loadmore` - fired after "Load more" added photos (`event.detail.page`, `shown`, `total`).
* `SimpaFilter.initAll()` - set up filters and "Load more" in content loaded later (e.g. by AJAX).

"Load more" and the portfolio album filter use the public REST route `GET /wp-json/simple-photo-album/v1/photos`. It only returns photos of albums the visitor may see (never password-protected or unpublished albums).

== Screenshots ==

1. Albums grid with a category filter: `[simple_photo_album filter="yes"]`.
2. All photos in one gallery, filtered by album, with "Load more" and the lightbox: `[simple_photo_album view="photos" filter="yes"]`.
3. Masonry layout with the album filter and "Load more": `layout="masonry"`.
4. An album page and the lightbox with zoom, thumbnails, slideshow and fullscreen.
5. On phones: filter by tapping, open an album and swipe between photos.
6. Album categories (Photo Albums > Categories).
7. All albums, with cover, number of photos, shortcode and categories.
8. The album editor: add photos, drag to reorder, set the cover, description and categories.
9. The Photo Album block and its settings.
10. Customizer: albums grid style, title, hover effect and columns.
11. Customizer: photo layout, "Load more" and photo order.
12. Customizer: lightbox options.

== Changelog ==

= 1.3.0 =
* New: built-in lightbox (replaces Fancybox, about 80 KB less JavaScript, no jQuery on the front end) with swipe, swipe down to close, keyboard, zoom, slideshow, fullscreen, thumbnails, captions and an optional download button.
* Fix: a second lightbox opened on sites where the theme or another plugin also loads a lightbox.
* New: drag & drop order is now used on the front end (updated sites keep the 1.2 order until switched in the Customizer).
* New: filterable albums grid - category buttons above the albums grid (`filter="yes"`), with shareable links.
* New: portfolio view - photos from many albums in one gallery (`view="photos"`), filterable by album.
* New: masonry layout for albums and the portfolio (`layout="masonry"` or the Customizer).
* New: "Load more" button for big albums and the portfolio (`per_page=""` or the Customizer). Sites updated from 1.2 keep showing all photos until a number is set.
* New: Photo Album block.
* New: album categories, album descriptions, "All albums" back link and album "Order" field.
* New: shortcode options view, layout, per_page, filter, columns, columns_tablet, columns_mobile, gap, limit, ids, category, orderby, order and lightbox.
* New: Modern style (Classic 1.2 style still available), title position, hover effect, corner radius and show/hide photo count.
* New: redesigned album editor with photo grid, set as cover, edit details, remove all, duplicate protection and copy-shortcode buttons.
* New: live preview of column and spacing settings in the Customizer.
* Improved: lazy-loaded responsive images with width and height to prevent layout shift.
* Improved: styles load correctly for galleries in widgets and page builders, without loading CSS on every page.
* Improved: the albums grid needs far fewer database queries on sites with many albums.
* New: the cover can be kept out of the album's photos (Customizer); sites updated from 1.2 keep the old behaviour.
* Improved: the Photo Album block has a searchable album picker, with no limit on the number of albums.
* Security: password-protected albums no longer show their photos or cover without the password.
* Security: draft and private albums are no longer visible to visitors through the shortcode.
* Security: album saving checks a nonce and user permissions and only accepts images; settings are sanitized; all output is escaped.
* Fix: Quick Edit and bulk edit deleted all photos of an album.
* Fix: PHP warnings when an image was deleted from the Media Library.
* Fix: themes that add inline sizes to images (e.g. Twenty Twenty-One) no longer shrink photos inside their tiles.
* Fix: JavaScript error when adding small images that have no generated sizes.
* Fix: album pages in block themes (e.g. Twenty Twenty-Five) no longer show an empty "Written by" line (WordPress 6.7+).
* Fix: Customizer checkboxes that are off no longer appear ticked.
* Improved: the CSS variables load with the plugin stylesheet instead of on every page.
* Dev: code follows the WordPress Coding Standards.

= 1.2.1 =
* Previous release.

== Upgrade Notice ==

= 1.3.0 =
New portfolio view, filterable galleries, masonry and Load More. Fixes the double lightbox, a Quick Edit bug that removed photos, and several security issues. Backward compatible: shortcodes, settings and theme templates keep working.
