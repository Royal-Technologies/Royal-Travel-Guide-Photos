# Royal Travel Guide Photos

A curated photo asset library of tourist places and hotels across
Bangladesh, maintained by
[Royal Technologies](https://www.royaltechbd.com) for the
**Royal Travel Guide** plugin — and reusable by any website, app,
or service that needs place and hotel photos with stable URLs.

## Library summary

Last updated: 2027-01-01

- **Total photos:** 4939
- **Entries with photos:** 1326 of 4830
- **Places:** 1170 entries, 4512 photos
- **Hotels:** 156 entries, 427 photos
- **Photos per entry:** 0 photos: 3510 entries, 1 photos: 371 entries, 2 photos: 158 entries, 3 photos: 101 entries, 4 photos: 69 entries, 5 photos: 79 entries, 6 photos: 542 entries
- **Unique source photos:** 4932
- **Wikimedia Commons photos:** 4939 (author credit recorded for 4932 photos)

| Repository | Entries | Photos |
|---|---:|---:|
| [Royal-Travel-Guide-Photos-Barishal](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Barishal) | 68 | 228 |
| [Royal-Travel-Guide-Photos-Chattogram-Hotel](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Chattogram-Hotel) | 37 | 102 |
| [Royal-Travel-Guide-Photos-Chattogram-Place](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Chattogram-Place) | 299 | 1121 |
| [Royal-Travel-Guide-Photos-Dhaka-Hotel](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Dhaka-Hotel) | 44 | 133 |
| [Royal-Travel-Guide-Photos-Dhaka-Place](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Dhaka-Place) | 335 | 1303 |
| [Royal-Travel-Guide-Photos-Khulna](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Khulna) | 141 | 516 |
| [Royal-Travel-Guide-Photos-Mymensingh](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Mymensingh) | 56 | 194 |
| [Royal-Travel-Guide-Photos-Rajshahi](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Rajshahi) | 162 | 658 |
| [Royal-Travel-Guide-Photos-Rangpur](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Rangpur) | 92 | 345 |
| [Royal-Travel-Guide-Photos-Sylhet](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Sylhet) | 92 | 339 |

Machine-readable index files in this repository: `manifest.json` /
`manifest.csv` (every photo), `places.json` (place entries with their
photos and coordinates), `hotels.json` (hotel entries with their
photos and coordinates), `all-places.json` / `all-hotels.json`
(every place and hotel with name, district and coordinates, photo
or not) and `summary.json` (the numbers above).

## Place and hotel dataset (names, coordinates, photos)

`all-places.json` / `all-places.csv` and `all-hotels.json` /
`all-hotels.csv` list **every** entry in the library index — all
2031 tourist places and 2377 hotels,
including entries that have no photo yet. Each record carries the
English and Bengali name, slug, district, division, `latitude`,
`longitude`, `coords_source`, `photo_count` and duplicate `aliases`.

Coordinate coverage: places 1831/2031,
hotels 2058/2377.
Coordinates come from the Royal Travel Guide site data, with
OpenStreetMap/Wikidata used only where the site had none; entries
whose coordinates could not be verified have `null` latitude and
longitude rather than a guessed location. `places.json` and
`hotels.json` (entries with photos) carry the same `latitude`,
`longitude` and `coords_source` fields.

## How this library is organized

This repository is the **main index**. It holds no photos — only the
combined manifest (`manifest.json` / `manifest.csv`) and the rules
below. The photos themselves live in division repositories:

| Repository | Coverage |
| --- | --- |
| [Royal-Travel-Guide-Photos-Dhaka-Place](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Dhaka-Place) | Dhaka division — places |
| [Royal-Travel-Guide-Photos-Dhaka-Hotel](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Dhaka-Hotel) | Dhaka division — hotels |
| [Royal-Travel-Guide-Photos-Chattogram-Place](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Chattogram-Place) | Chattogram division — places |
| [Royal-Travel-Guide-Photos-Chattogram-Hotel](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Chattogram-Hotel) | Chattogram division — hotels |
| [Royal-Travel-Guide-Photos-Khulna](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Khulna) | Khulna division |
| [Royal-Travel-Guide-Photos-Rajshahi](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Rajshahi) | Rajshahi division |
| [Royal-Travel-Guide-Photos-Barishal](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Barishal) | Barishal division |
| [Royal-Travel-Guide-Photos-Sylhet](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Sylhet) | Sylhet division |
| [Royal-Travel-Guide-Photos-Rangpur](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Rangpur) | Rangpur division |
| [Royal-Travel-Guide-Photos-Mymensingh](https://github.com/Royal-Technologies/Royal-Travel-Guide-Photos-Mymensingh) | Mymensingh division |

If a division grows beyond ~500 entries, it splits into
`<Division>-Place` and `<Division>-Hotel` repositories, so existing
URLs never have to move.

## Folder structure

Inside each division repository, photos are grouped by type, then
district, then the place or hotel slug:

```
places/kishoreganj/nikli-haor-kishoreganj/01-1200.webp
places/kishoreganj/nikli-haor-kishoreganj/01-600.webp
hotels/barguna/hotel-sundarban-barguna-barguna/01-1200.webp
hotels/barguna/hotel-sundarban-barguna-barguna/01-600.webp
manifest.csv
manifest.json
```

- **Large** (`-1200.webp`): longest side at most 1200px, WebP —
  for detail pages and galleries. Larger originals are shrunk
  keeping aspect ratio; smaller ones are never upscaled.
- **Thumbnail** (`-600.webp`): longest side at most 600px, WebP —
  for listing cards and grids.
- Up to **6 photos per place/hotel**, numbered `01`–`06`.
- File names are simple and predictable: `01-1200.webp`,
  `01-600.webp`, `02-1200.webp`, and so on — URLs can be built
  from the slug alone.

## Using the photos

Serve any photo through the jsDelivr CDN using its repository name
and path:

```
https://cdn.jsdelivr.net/gh/Royal-Technologies/Royal-Travel-Guide-Photos-Dhaka-Place@main/places/kishoreganj/nikli-haor-kishoreganj/01-1200.webp
```

The URLs work anywhere: websites, the Royal Travel Guide plugin,
mobile apps, and social sharing (`og:image`).

### Integration tip

Don't store full URLs in your database. Store only the repository
and the relative path, and build URLs from one base-URL setting:

```
repo: Royal-Travel-Guide-Photos-Dhaka-Place
path: places/kishoreganj/nikli-haor-kishoreganj/01-1200.webp
```

That way the CDN or domain can change later without updating
thousands of stored URLs.

## The manifest

`manifest.json` in this repository is the single entry point. It
lists every division repository and every photo with:

- entry ID, type (`place` / `hotel`), slug, district, division
- repository, large and thumbnail paths, ready-made CDN URLs
- alt text, original source URL, and license

Each division repository also carries its own manifest covering
only its photos. Sync from the manifest instead of scraping folders.

## Rules of the library

- One division repository stays under ~500 entries; overflow splits
  into `-Place` / `-Hotel` repositories.
- Photos are added in batches of at most ~500 files per commit.
- No Git LFS — files are served directly.
- Every photo records its source and license in the manifest.
  Photos are only added when the place/hotel and district match the
  source — a missing photo is better than a wrong one.
- Originals are backed up outside GitHub.

## Photo credits

All photos in this library come from
[Wikimedia Commons](https://commons.wikimedia.org) under Creative
Commons, public-domain or GFDL licenses. The author, license and source
page for every photo are recorded per photo in the manifest
(`credit`, `license` and `credit_url` fields in `manifest.json` /
`manifest.csv`).

If you reuse a photo, keep its attribution: credit the author named
in the manifest, link to the source page (`credit_url`), and follow
the terms of its license. Example credit line:

> Photo by <author>, via Wikimedia Commons, CC BY-SA 4.0

## About

Maintained by **Royal Technologies**, Kushtia, Bangladesh —
[www.royaltechbd.com](https://www.royaltechbd.com).


## WordPress plugin

A ready-to-install sync plugin lives in
[`plugin/`](plugin/README.md): it reads `places.json` / `hotels.json`,
matches place/hotel posts by slug, and stores repo + path + credit in
post meta. Anyone can download the ZIP from that folder and use it.
