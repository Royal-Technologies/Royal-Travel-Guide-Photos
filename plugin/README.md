# Royal Travel Guide Photo Sync (WordPress plugin)

Syncs photos from this library into WordPress place/hotel posts.

## Install

1. Download `royal-travel-guide-photo-sync.zip` from this folder
   (or zip the `royal-travel-guide-photo-sync` folder yourself).
2. WordPress admin -> Plugins -> Add New -> Upload Plugin -> activate.
3. Tools -> Travel Guide Photos -> **Sync photos now**.

It reads `places.json` and `hotels.json` from the main index repository,
matches posts by slug (duplicate aliases included), and stores only
repo + path + credit/license in post meta (`_rtg_photos`). Full URLs are
built by `rtgps_photo_url()`, so the CDN can change via the
`rtgps_photo_base_url` filter without touching the database.

## Use in templates

```php
$photos = rtgps_get_photos(get_the_ID());
foreach ($photos as $photo) {
    echo '<figure>' . rtgps_photo_img($photo, 'large', get_the_title());
    echo '<figcaption>' . rtgps_photo_credit($photo) . '</figcaption></figure>';
}
```

Or use the shortcode `[rtg_photos]` on a place/hotel page.

Photo credits: many photos are Wikimedia Commons CC-licensed; keep the
credit line when displaying them. Per-photo credit, license and source
are in the manifest.
