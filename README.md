# Simple photo album

## Description

## Description

**Simple Photo Album** is a lightweight, fast photo gallery plugin for WordPress. Create albums from your Media Library, drag photos into order, and show them as an **albums grid**, a **single album** or a **portfolio of photos from many albums**. Add **filter buttons**, a **masonry layout**, **Load More** and a built-in **touch-friendly lightbox**.

It has no jQuery on the front end, needs no external services, and loads its CSS and JavaScript only on pages that show a gallery. Everything is set up with a shortcode or the **Photo Album** block, and styled in the **Customizer** with a live preview. No coding needed.

### 📁 Albums

- Albums are their own content type (**Photo Albums** in the dashboard), separate from posts and pages.
- Each album has its own page with a clean URL, e.g. `yoursite.com/album/summer-trip/`.
- Add photos from the Media Library or upload new ones; select many at once. Photos already in the album are skipped automatically.
- **Drag & drop** photos into order. The order is used everywhere on the front end.
- **Set as cover** with one click (★), or choose a separate cover image. Without a cover, the first photo is used.
- **Edit details** (✎) opens the photo in the Media Library to set its caption (shown in the lightbox) and alt text (for screen readers and SEO).
- **Remove** one photo or **Remove all**. Images always stay in your Media Library.
- **Album description**, shown above the photos on the album's page.
- An **"All albums"** back link on every album page (choose your albums page in the Customizer).
- An **Order** field to arrange albums by hand.
- **Public, private or password-protected** albums. Protected albums show a lock icon in the grid, and their photos and cover stay hidden until the password is entered.
- Empty albums are hidden from the grid until they have photos.
- The albums list shows each album's cover, number of photos, categories and its shortcode with a **Copy** button.
- Quick Edit and bulk edit are safe and never touch an album's photos.

### 🏷️ Album categories

- Group albums into categories such as Weddings, Travel and Events, with **sub-categories** if you need them.
- An album can belong to several categories.
- Show one or more categories: `[simple_photo_album category="weddings,travel"]`. A parent category includes the albums of its sub-categories.
- Let visitors switch between categories with filter buttons.

### 🖼️ Three ways to show photos

| View | Shortcode | What visitors see |
|---|---|---|
| **Albums grid** | `[simple_photo_album]` | A card for each album with its cover, title and number of photos. Clicking a card opens the album. |
| **Single album** | `[simple_photo_album id="12"]` | All photos of one album, with the lightbox. |
| **Portfolio** | `[simple_photo_album view="photos"]` | Photos from all albums (or the ones you choose) in one gallery. |

Choose which albums appear (`ids="4,9,2"` or `category="travel"`), how they are ordered (`orderby="date|title|menu_order|modified|rand"`, `order="ASC|DESC"`) and how many (`limit="6"`).

### 🔍 Filterable galleries

- **Filter albums by category:** `[simple_photo_album filter="yes"]` adds an "All" button plus a button for each category, with counts. Use `filter="weddings,travel"` to choose the buttons and their order.
- **Filter photos by album:** `[simple_photo_album view="photos" filter="yes"]` adds a button for each album with its number of photos. Filtering fetches the album's photos from your site, so every photo is found, even ones not loaded yet.
- Instant filtering without reloading the page.
- **Shareable links:** the address changes to e.g. `/gallery/#weddings`, so a filtered view can be bookmarked, shared or linked from a menu.
- Accessible buttons (`aria-pressed`) that announce the number of results to screen readers.
- Without JavaScript, all items are shown.
- Change the active button colours with two CSS variables.

### 🧱 Grid and masonry layouts

- **Grid:** equal, cropped tiles in neat rows.
- **Masonry:** photos keep their natural shape in staggered columns, like Pinterest. It uses WordPress's built-in uncropped image size, so it works without regenerating thumbnails.
- Set the layout for all galleries in the Customizer, or per gallery with `layout="masonry"`.
- Separate **columns for desktop, tablet and mobile** (1–12), and adjustable spacing between items.

### ⏬ Load More

- Albums and portfolios with many photos show a set number at a time, with a **Load more** button and "Showing 24 of 120 photos".
- New photos are added without reloading the page and join the lightbox.
- In a filtered portfolio, Load More loads more photos of the chosen album.
- In masonry, photos already on screen never move when more are loaded.
- Set the number in the Customizer (separately for albums and the portfolio), per gallery with `per_page="30"`, or show all with `per_page="0"`.

### 🔦 Built-in lightbox

A fast, modern lightbox written for this plugin. It replaces Fancybox and is about 80 KB lighter.

- **Touch:** swipe left or right to change photo, swipe up or down to close, double-tap to zoom and drag to look around.
- **Keyboard:** arrow keys, Home/End, + / − / Z to zoom, Esc to close.
- **Mouse:** arrow buttons, click outside to close, double-click to zoom.
- **Toolbar:** zoom, slideshow (play/pause), fullscreen, an optional download button and close.
- **Thumbnail strip**, hidden automatically on very short screens.
- **Captions** from the Media Library.
- **Responsive images:** loads the right size for the screen (`srcset`).
- The **phone's back button** closes the lightbox instead of leaving the page.
- **No double lightboxes:** other lightbox scripts are blocked on album photos (tested with Fancybox 3 and 5, Lightbox2, GLightbox and Magnific Popup).
- **Discourage saving images:** disables right-click and dragging on photos. This deters casual copying only.
- Turn the lightbox off for all galleries, or per gallery with `lightbox="no"`, to link straight to the image or use your theme's lightbox.
- Respects the visitor's "reduce motion" setting.

### 🧩 Photo Album block

- Add galleries in the block editor: click **+** and search for **Photo Album**.
- **Searchable album picker**, or choose **All albums**.
- Settings for display (albums grid or portfolio), category, order, filter buttons, layout, photos per page, columns and maximum items.
- Live preview in the editor; wide and full width supported.

### 🎨 Customizer settings with live preview

All under **Appearance → Customize → Simple Photo Album**. Columns, spacing and corner radius update instantly in the preview.

- **Albums:**
  - Style: Modern (rounded cards with a shadow) or Classic (the 1.2 look).
  - Title position: on the cover, below it, or on hover.
  - Hover effect: zoom, grayscale or none.
  - Show or hide the number of photos, and set the corner radius.
  - Columns for desktop, tablet and mobile, the spacing between items, and your albums page.
- **Album photos:** photo order, grid or masonry, photos per page (albums and portfolio), whether to add the cover photo to the album, and columns and spacing.
- **Lightbox:** built-in or none, plus thumbnails, captions, the slideshow button, the download button and discouraging image saving.
- **Advanced:** the cover and photo thumbnail sizes.

Shortcode and block options override these settings for a single gallery.

### 🌐 Works everywhere

- **Classic and block themes.** On block themes with WordPress 6.7+, album pages use a clean "Single Album" template, without a blog-post byline.
- **Page builders:** Elementor, Beaver Builder, Divi and others, via their shortcode element.
- **Widgets** and theme files (`do_shortcode`).
- **Translation-ready**, including the JavaScript texts. Translations come automatically from translate.wordpress.org.
- WordPress 5.0+ (the block needs 5.6+), tested up to 7.1, PHP 7.2+.

### ⚡ Performance

- CSS and JavaScript load **only on pages with a gallery**, and there's no jQuery on the front end.
- **Lazy-loaded** images with `srcset`/`sizes`, and width and height to prevent layout shift.
- Two dedicated thumbnail sizes, so the grid never loads full-size images.
- Load More keeps pages fast with hundreds of photos.
- The albums grid loads all album data in a few database queries, however many albums you have.

### 🔒 Security and privacy

- Password-protected, private and draft albums are respected everywhere: in the shortcode, the block, Load More and the REST API.
- Album saving checks a nonce and user permissions and only accepts images. All settings are sanitized and all output is escaped.
- **No tracking, no cookies, no external requests.** Images are served from your own Media Library.

### ♿ Accessibility

- Galleries, filters and the lightbox work fully with a keyboard.
- Alt text from the Media Library, labelled buttons, live announcements of filter results, and focus returns to the photo when the lightbox closes.
- The lightbox is a proper modal dialog.

### 🛠️ Developer friendly

- **Template overrides:** copy any template to `your-theme/simple-photo-album/`. Templates from version 1.2 keep working.
- **More than 20 filters and actions**, for example the photos in an album, query arguments, portfolio items, lightbox settings, filter buttons, button texts, CSS variables, the album URL and image sizes.
- **CSS variables** for columns, gaps, radius, aspect ratios and filter colours.
- **JavaScript API:** `SimpaLightbox.open()` / `.close()` and `SimpaFilter.initAll()` for content loaded later, plus DOM events for the lightbox, filters and Load More.
- **REST API** for loading photos (`simple-photo-album/v1/photos`).
- Code follows the WordPress Coding Standards.

### ⬆️ Updating from 1.2

Albums, photos, covers, shortcodes, settings and template overrides keep working, and albums look the same as before. Turn on the new behaviour in the Customizer whenever you're ready (see [Updating from version 1.2](#updating-from-version-12)).

## Installation

## Installation

### Requirements

- WordPress 5.0 or later (the Photo Album block needs 5.6+), tested up to 7.1
- PHP 7.2 or later

### From the WordPress dashboard (recommended)

1. Go to **Plugins → Add New Plugin**.
2. Search for **Simple Photo Album**.
3. Click **Install Now**, then **Activate**.

### From a ZIP file

1. Download `simple-photo-album.zip` from [WordPress.org](https://wordpress.org/plugins/simple-photo-album/) or from the [latest release](https://github.com/simplewpplugins/simple-photo-album/releases/latest) (use the attached zip, not "Source code").
2. Go to **Plugins → Add New Plugin → Upload Plugin**.
3. Choose the file, click **Install Now**, then **Activate**.

### Via FTP

1. Unzip the file.
2. Upload the `simple-photo-album` folder to `wp-content/plugins/`.
3. Activate **Simple Photo Album** on the **Plugins** screen.

### From GitHub

```bash
cd wp-content/plugins
git clone https://github.com/simplewpplugins/simple-photo-album.git
```

Then activate the plugin on the **Plugins** screen.

### After activating

1. **Refresh permalinks:** go to **Settings → Permalinks** and click **Save Changes**. You don't need to change anything. This makes album pages (`/album/…/`) work.
2. **Regenerate thumbnails** (only if you already have images): use a plugin such as Regenerate Thumbnails, so existing images get the plugin's thumbnail sizes. New uploads get them automatically.
3. **Optional:** set columns, style and lightbox options in **Appearance → Customize → Simple Photo Album**.

### Updating from version 1.2

Update as usual from **Plugins**. Your albums, photos, covers, shortcodes, settings and template overrides keep working, and albums look the same as before. To use the new features, go to **Appearance → Customize → Simple Photo Album** and:

- Set **Album Photos → Photo order** to "As arranged in the album editor".
- Untick **Add the cover photo to the album**.
- Set **Photos per page** to use Load More.

## Usage

## Usage

### 1. Create album categories (optional)

Go to **Photo Albums → Categories** and add categories such as Weddings, Travel and Events. Sub-categories are supported. The **slug** shown on this screen is what you use in shortcodes.

### 2. Create an album

1. Go to **Photo Albums → Add Album** and enter a title.
2. Click **Add Photos**, then select or upload images. Hold Ctrl/Cmd or Shift to select several.
3. **Drag** photos into order.
4. On any photo:
   - ★ sets it as the cover.
   - ✎ edits its caption and alt text.
   - ✕ removes it from the album.
5. Optional: add an **Album Description**, tick **Album Categories**, set a separate **Album Cover**, or set **Page Attributes → Order**.
6. Click **Publish**. Use **Visibility** to make the album private or password-protected.

Every album has its own page, e.g. `yoursite.com/album/summer-trip/`.

### 3. Show albums on a page

Add a **Shortcode** block (or your page builder's shortcode element) with one of these:

| Shortcode | Shows |
|---|---|
| `[simple_photo_album]` | All albums as a grid |
| `[simple_photo_album id="12"]` | The photos of one album |
| `[simple_photo_album view="photos"]` | Photos from all albums in one gallery (portfolio) |
| `[simple_photo_album filter="yes"]` | Albums grid with category filter buttons |
| `[simple_photo_album view="photos" filter="yes"]` | Portfolio with album filter buttons |

The album's ID and ready-made shortcode are shown in the album editor (**Display this album** box, with a **Copy** button) and in **Photo Albums → All Albums**.

### Or use the block

In the block editor, click **+**, search for **Photo Album** and pick an album (or **All albums**) from the searchable list. Use the sidebar to choose the display, category, order, filter buttons, layout, photos per page, columns and the maximum number of items.

### Shortcode options

| Option | Example | What it does |
|---|---|---|
| `id` | `id="12"` | Show one album |
| `view` | `view="photos"` | Portfolio of photos from many albums |
| `ids` | `ids="4,9,2"` | Only these albums, in this order |
| `category` | `category="weddings,travel"` | Only albums in these categories |
| `orderby` | `orderby="title"` | `date`, `title`, `menu_order`, `modified` or `rand` |
| `order` | `order="ASC"` | `DESC` (default) or `ASC` |
| `limit` | `limit="6"` | Maximum albums (grid) or photos (album, portfolio) |
| `filter` | `filter="yes"` | Filter buttons; or list category slugs to choose the buttons |
| `layout` | `layout="masonry"` | `grid` or `masonry` |
| `per_page` | `per_page="30"` | Photos per Load More page; `0` shows all |
| `lightbox` | `lightbox="no"` | Turn off the built-in lightbox for this gallery |
| `columns` | `columns="3"` | Desktop columns (1–12) |
| `columns_tablet` | `columns_tablet="2"` | Tablet columns (768–1280 px) |
| `columns_mobile` | `columns_mobile="1"` | Phone columns (under 768 px) |
| `gap` | `gap="24"` | Space between items in pixels |

### Examples

```text
[simple_photo_album columns="3" gap="24"]
[simple_photo_album filter="yes" orderby="title" order="ASC"]
[simple_photo_album category="travel" limit="6"]
[simple_photo_album ids="15,8,23"]
[simple_photo_album id="12" layout="masonry" per_page="30"]
[simple_photo_album view="photos" filter="yes"]
[simple_photo_album view="photos" category="weddings" layout="masonry" columns="3"]
[simple_photo_album view="photos" ids="15,8" per_page="12" filter="yes"]
```

In theme files:

```php
<?php echo do_shortcode( '[simple_photo_album]' ); ?>
```

### 4. Customize the look

Go to **Appearance → Customize → Simple Photo Album**:

- **Albums:** style (Modern/Classic), title position, hover effect, photo count, corner radius, columns, spacing and the albums page (adds an "All albums" link on album pages).
- **Album Photos:** photo order, grid or masonry, photos per page, cover in album, columns and spacing.
- **Lightbox:** built-in or none, thumbnails, captions, slideshow, download button and discouraging image saving.
- **Advanced:** cover and photo thumbnail sizes. Regenerate thumbnails after changing them.

Changes preview live. Click **Publish** to apply them. Shortcode and block options override these settings for a single gallery.

### Using the lightbox

| Action | Desktop | Touch |
|---|---|---|
| Next / previous | ← / → or the arrow buttons | Swipe left / right |
| Zoom | Double-click, + / − / Z | Double-tap, then drag |
| Close | Esc or click outside | Swipe up / down, or the back button |
| First / last photo | Home / End | — |

The toolbar has zoom, slideshow, fullscreen, download (if enabled) and close.

## Changelog

### 1.3.0 — 2026-12-07

The biggest update to Simple Photo Album yet: a new built-in lightbox, filterable galleries, a portfolio view, masonry, Load More and a Photo Album block, plus important security fixes. **Updating is recommended for all users.**

Your albums, photos, covers, shortcodes, settings and template overrides keep working, and albums look the same as before until you change the new settings.

## ✨ Highlights

- **Built-in lightbox** replaces Fancybox. It's about 80 KB lighter, with no jQuery on the front end. It supports swipe, swipe down to close, keyboard, zoom, slideshow, fullscreen, thumbnails, captions and an optional download button. The phone's back button closes it.
- **Filterable albums grid:** category buttons with `[simple_photo_album filter="yes"]` and shareable links (`#slug`).
- **Portfolio view:** photos from many albums in one gallery, filterable by album, with `[simple_photo_album view="photos" filter="yes"]`.
- **Masonry layout:** `layout="masonry"` or in the Customizer.
- **Load More** for big albums and portfolios: `per_page="30"` or in the Customizer.
- **Photo Album block** with a searchable album picker and live preview.
- **Drag & drop photo order** is now used on the front end.
- **Modern style** with title position, hover effect, corner radius and show/hide photo count. The Classic (1.2) style is still available.

## 🆕 Also new

- Album categories (with sub-categories), album descriptions, an "All albums" back link and an album "Order" field.
- New shortcode options: `view`, `layout`, `per_page`, `filter`, `columns`, `columns_tablet`, `columns_mobile`, `gap`, `limit`, `ids`, `category`, `orderby`, `order` and `lightbox`.
- Redesigned album editor: photo grid, set as cover, edit details, remove all, duplicate protection and copy-shortcode buttons.
- Live preview of column and spacing settings in the Customizer.
- The cover can be kept out of the album's photos.
- A clean "Single Album" template for block themes (WordPress 6.7+).

## 🔒 Security

- Password-protected albums no longer show their photos or cover without the password.
- Draft and private albums are no longer visible to visitors through the shortcode.
- Album saving checks a nonce and user permissions and only accepts images. Settings are sanitized and all output is escaped.

## 🐛 Fixes

- A second lightbox opened when the theme or another plugin also loads one (tested with Fancybox 3 and 5, Lightbox2, GLightbox and Magnific Popup).
- Quick Edit and bulk edit deleted all photos of an album.
- PHP warnings when an image was deleted from the Media Library.
- Themes that add inline image sizes (e.g. Twenty Twenty-One) shrank photos inside their tiles.
- JavaScript error when adding small images without generated sizes.
- Album pages in block themes showed an empty "Written by" line.
- Customizer checkboxes that were off appeared ticked.

## ⚡ Performance

- Lazy-loaded responsive images with width and height, to prevent layout shift.
- CSS and JavaScript load only on pages with a gallery, including in widgets and page builders.
- The albums grid needs far fewer database queries on sites with many albums.

## ⬆️ Updating from 1.2

Sites updated from 1.2 keep the old behaviour. To use the new features, go to **Appearance → Customize → Simple Photo Album** and:

- Set **Photo order** to "As arranged in the album editor".
- Untick **Add the cover photo to the album**.
- Set **Photos per page** to use Load More.

After updating, go to **Settings → Permalinks → Save Changes** once.

## 📋 Requirements

WordPress 5.0+ (the block needs 5.6+), tested up to 7.1 · PHP 7.2+

**Full documentation:** [README](https://github.com/simplewpplugins/simple-photo-album#readme) · **Download:** [WordPress.org](https://wordpress.org/plugins/simple-photo-album/)

### 1.2.1

- Photo albums as their own content type, each with its own page (`/album/…/`).
- Album cover image, with the first photo as a fallback.
- `[simple_photo_album]` shortcode for the albums grid, and `[simple_photo_album id="…"]` for a single album.
- Fancybox lightbox.
- Customizer settings: album and photo columns for desktop, tablet and mobile, the spacing between items, and cover and photo thumbnail sizes.
- Dedicated image sizes for album covers and photos.
- Template overrides in the theme's `simple-photo-album/` folder.
- Filters: `simple_photo_album_template`, `simpa_album_slug`, `album_cover_id` and `has_album_cover`.
- Requires WordPress 5.0 and PHP 7.2; tested up to WordPress 6.3.1.

### 1.2.0, 1.1.0, 1.0.0

- Earlier releases. 1.0 was the first public release.
