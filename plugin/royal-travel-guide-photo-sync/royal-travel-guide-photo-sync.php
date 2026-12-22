<?php
/**
 * Plugin Name: Royal Travel Guide Photo Sync
 * Description: Syncs place/hotel photos from the Royal Travel Guide Photos library (GitHub/jsDelivr) into post meta, with credit support.
 * Version: 1.0.0
 * Author: Royal Technologies
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Base URL for photo files. Change the CDN/domain later with this filter,
 * without touching the database.
 */
function rtgps_photo_base_url(): string {
    return apply_filters(
        'rtgps_photo_base_url',
        'https://cdn.jsdelivr.net/gh/Royal-Technologies/'
    );
}

function rtgps_photo_url(string $repo, string $path): string {
    return rtgps_photo_base_url() . $repo . '@main/' . ltrim($path, '/');
}

/**
 * Library JSON files (places.json / hotels.json) in the main index repo.
 */
function rtgps_library_url(string $file): string {
    return apply_filters(
        'rtgps_library_url',
        'https://cdn.jsdelivr.net/gh/Royal-Technologies/Royal-Travel-Guide-Photos@main/' . $file,
        $file
    );
}

/**
 * Photos stored for a post: array of
 * [repo, path_large, path_thumb, credit, credit_url, license, source_url, alt]
 */
function rtgps_get_photos(int $post_id): array {
    $photos = get_post_meta($post_id, '_rtg_photos', true);
    return is_array($photos) ? $photos : [];
}

function rtgps_photo_img(array $photo, string $size = 'thumb', string $alt = ''): string {
    $repo  = $photo['repo'] ?? '';
    $large = $photo['path_large'] ?? '';
    $thumb = $photo['path_thumb'] ?? $large;
    if ($repo === '' || $large === '') {
        return '';
    }
    $src    = rtgps_photo_url($repo, $size === 'large' ? $large : $thumb);
    $srcset = rtgps_photo_url($repo, $thumb) . ' 600w, '
            . rtgps_photo_url($repo, $large) . ' 1200w';
    if ($alt === '') {
        $alt = $photo['alt'] ?? '';
    }
    return sprintf(
        '<img src="%s" srcset="%s" sizes="(max-width: 700px) 100vw, 600px" alt="%s" loading="lazy" decoding="async">',
        esc_url($src),
        esc_attr($srcset),
        esc_attr($alt)
    );
}

/**
 * Credit line for a photo, e.g. "Photo by Roy Upam, via Wikimedia Commons, CC BY-SA 4.0".
 * Returns '' when no credit is recorded.
 */
function rtgps_photo_credit(array $photo): string {
    $credit  = trim((string) ($photo['credit'] ?? ''));
    $license = trim((string) ($photo['license'] ?? ''));
    if ($credit === '' && $license === '') {
        return '';
    }
    $text = $credit !== '' ? 'Photo by ' . $credit : 'Photo';
    if (!empty($photo['credit_url'])) {
        $text .= ', via Wikimedia Commons';
    }
    if ($license !== '') {
        $text .= ', ' . $license;
    }
    if (!empty($photo['credit_url'])) {
        return sprintf(
            '<a href="%s" target="_blank" rel="noopener">%s</a>',
            esc_url($photo['credit_url']),
            esc_html($text)
        );
    }
    return esc_html($text);
}

/**
 * Fetch one library JSON file and sync it into post meta.
 *
 * @param string $file      places.json or hotels.json
 * @param string $post_type rtg_place or rtg_hotel
 * @return array{matched:int,updated:int,unmatched:int,photos:int}|WP_Error
 */
function rtgps_sync_file(string $file, string $post_type) {
    $response = wp_remote_get(rtgps_library_url($file), ['timeout' => 60]);
    if (is_wp_error($response)) {
        return $response;
    }
    if (wp_remote_retrieve_response_code($response) !== 200) {
        return new WP_Error('rtgps_http', 'Library file not reachable: ' . $file);
    }
    $entries = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($entries)) {
        return new WP_Error('rtgps_json', 'Invalid JSON in ' . $file);
    }

    // Map slug (and duplicate aliases) to post ID.
    $posts = get_posts([
        'post_type'      => $post_type,
        'post_status'    => 'any',
        'posts_per_page' => -1,
        'fields'         => 'ids',
    ]);
    $by_slug = [];
    foreach ($posts as $post_id) {
        $by_slug[get_post_field('post_name', $post_id)] = $post_id;
    }

    $matched = 0;
    $updated = 0;
    $unmatched = 0;
    $photo_count = 0;

    foreach ($entries as $entry) {
        if (empty($entry['slug']) || empty($entry['photos']) || !is_array($entry['photos'])) {
            continue;
        }
        $slugs = array_merge([$entry['slug']], $entry['aliases'] ?? []);
        $post_ids = [];
        foreach ($slugs as $slug) {
            if (isset($by_slug[$slug])) {
                $post_ids[] = $by_slug[$slug];
            }
        }
        if (!$post_ids) {
            $unmatched++;
            continue;
        }
        $matched++;

        $photos = [];
        foreach ($entry['photos'] as $photo) {
            if (empty($photo['path_large'])) {
                continue;
            }
            $photos[] = [
                'repo'       => sanitize_text_field($entry['repo'] ?? ''),
                'path_large' => sanitize_text_field($photo['path_large']),
                'path_thumb' => sanitize_text_field($photo['path_thumb'] ?? $photo['path_large']),
                'credit'     => sanitize_text_field($photo['credit'] ?? ''),
                'credit_url' => esc_url_raw($photo['credit_url'] ?? ''),
                'license'    => sanitize_text_field($photo['license'] ?? ''),
                'source_url' => esc_url_raw($photo['source_url'] ?? ''),
                'alt'        => sanitize_text_field($photo['alt'] ?? ''),
            ];
        }
        if (!$photos) {
            continue;
        }
        $photo_count += count($photos);

        foreach (array_unique($post_ids) as $post_id) {
            $old = get_post_meta($post_id, '_rtg_photos', true);
            if ($old !== $photos) {
                update_post_meta($post_id, '_rtg_photos', $photos);
                $updated++;
            }
        }
    }

    return [
        'matched'   => $matched,
        'updated'   => $updated,
        'unmatched' => $unmatched,
        'photos'    => $photo_count,
    ];
}

function rtgps_sync_all(): array {
    $results = [];
    foreach (['places.json' => 'rtg_place', 'hotels.json' => 'rtg_hotel'] as $file => $type) {
        $results[$file] = rtgps_sync_file($file, $type);
    }
    update_option('rtgps_last_sync', current_time('mysql'));
    return $results;
}

/* Admin page: Tools > Travel Guide Photos */
add_action('admin_menu', function () {
    add_management_page(
        'Travel Guide Photos',
        'Travel Guide Photos',
        'manage_options',
        'rtgps-sync',
        'rtgps_admin_page'
    );
});

function rtgps_admin_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $results = null;
    if (isset($_POST['rtgps_sync']) && check_admin_referer('rtgps_sync')) {
        $results = rtgps_sync_all();
    }
    ?>
    <div class="wrap">
        <h1>Royal Travel Guide Photo Sync</h1>
        <p>Syncs photos from the Royal Travel Guide Photos library
           (<code>places.json</code> / <code>hotels.json</code>) into
           place and hotel post meta (<code>_rtg_photos</code>).
           Only repo + path are stored; URLs are built by
           <code>rtgps_photo_url()</code>.</p>
        <?php $last = get_option('rtgps_last_sync'); ?>
        <?php if ($last) : ?>
            <p>Last sync: <?php echo esc_html($last); ?></p>
        <?php endif; ?>
        <?php if (is_array($results)) : ?>
            <?php foreach ($results as $file => $result) : ?>
                <?php if (is_wp_error($result)) : ?>
                    <div class="notice notice-error"><p>
                        <?php echo esc_html($file . ': ' . $result->get_error_message()); ?>
                    </p></div>
                <?php else : ?>
                    <div class="notice notice-success"><p>
                        <?php echo esc_html(sprintf(
                            '%s: %d entries matched, %d posts updated, %d photos, %d unmatched.',
                            $file,
                            $result['matched'],
                            $result['updated'],
                            $result['photos'],
                            $result['unmatched']
                        )); ?>
                    </p></div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
        <form method="post">
            <?php wp_nonce_field('rtgps_sync'); ?>
            <p><button type="submit" name="rtgps_sync" class="button button-primary">
                Sync photos now
            </button></p>
        </form>
    </div>
    <?php
}

/* Shortcode: [rtg_photos] gallery for the current place/hotel, with credits. */
add_shortcode('rtg_photos', function ($atts) {
    $post_id = get_the_ID();
    if (!$post_id) {
        return '';
    }
    $photos = rtgps_get_photos($post_id);
    if (!$photos) {
        return '';
    }
    $title = get_the_title($post_id);
    $html = '<div class="rtg-photos">';
    foreach ($photos as $photo) {
        $html .= '<figure>' . rtgps_photo_img($photo, 'large', $title);
        $credit = rtgps_photo_credit($photo);
        if ($credit !== '') {
            $html .= '<figcaption>' . $credit . '</figcaption>';
        }
        $html .= '</figure>';
    }
    return $html . '</div>';
});
