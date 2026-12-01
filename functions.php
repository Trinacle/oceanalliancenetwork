<?php
/**
 * Ocean Alliance Network theme functions.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;

// Bump to push an edited sample blog post to an install that already has it.
if (!defined('OAN_SAMPLE_POST_VERSION')) define('OAN_SAMPLE_POST_VERSION', '2');

/**
 * Theme setup: title-tag, featured images, custom logo, menus.
 */
function oan_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 48,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('automatic-feed-links');
    add_theme_support('customize-selective-refresh-widgets');

    // Register a menu location (mega menu is hand-coded for v1; this powers footer/nav if you migrate later).
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ocean-alliance'),
        'footer'  => __('Footer Menu', 'ocean-alliance'),
    ));
}
add_action('after_setup_theme', 'oan_setup');

/**
 * Set content width.
 */
function oan_content_width() {
    $GLOBALS['content_width'] = 1240;
}
add_action('after_setup_theme', 'oan_content_width', 0);

/**
 * Enqueue all styles and scripts.
 * Asset paths use get_template_directory_uri() so they resolve regardless of where WP lives.
 */
function oan_assets() {
    $uri = get_template_directory_uri();
    $path = get_template_directory();

    // Use file modification time as the cache-busting version, so the URL
    // changes automatically whenever the file is updated. This forces LiteSpeed
    // / CDN static-asset caches to fetch the new file after every deploy.
    wp_enqueue_style('oan-style', $uri . '/assets/css/style.css', array(), filemtime($path . '/assets/css/style.css'));

    // Page-specific stylesheet, not loaded on the homepage.
    if (!is_front_page()) {
        wp_enqueue_style('oan-pages', $uri . '/assets/css/pages.css', array('oan-style'), filemtime($path . '/assets/css/pages.css'));
    }

    // Main interactions: scroll depth, mega menu, reveal, counters, lightbox.
    wp_enqueue_script('oan-main', $uri . '/assets/js/main.js', array(), filemtime($path . '/assets/js/main.js'), true);

    // Animated ocean backdrop. The loader is small and the 3D scene is
    // fetched only once the page is idle. With no WebGL the photo stays.
    wp_enqueue_script_module('oan-ocean', $uri . '/assets/js/ocean/loader.js', array(), (string) filemtime($path . '/assets/js/ocean/loader.js'));

    // Donate page script, only on the Donate page template.
    if (is_page_template('page-donate.php')) {
        wp_enqueue_script('oan-donate', $uri . '/assets/js/donate.js', array(), filemtime($path . '/assets/js/donate.js'), true);
    }
}
add_action('wp_enqueue_scripts', 'oan_assets');

/**
 * Add useful body classes for the current section.
 */
function oan_body_classes($classes) {
    if (is_front_page()) $classes[] = 'oan-home';
    if (is_page('about'))      $classes[] = 'oan-about';
    if (is_page('media'))      $classes[] = 'oan-media';
    if (is_page('community'))  $classes[] = 'oan-community';
    if (is_page('donate'))     $classes[] = 'oan-donate';
    if (is_page('leaf-rocks'))  $classes[] = 'oan-leaf-rocks';
    if (is_page('sponsors'))    $classes[] = 'oan-sponsors';
    // which look of the animated ocean backdrop this page uses
    $classes[] = 'ocean-' . oan_ocean_variant();
    return $classes;
}
add_filter('body_class', 'oan_body_classes');

/**
 * Which look of the animated ocean backdrop a page uses.
 * Any page can be previewed with another look by adding
 * ?ocean=surface, ?ocean=reef or ?ocean=twilight to its URL.
 */
function oan_ocean_variant() {
    if (is_singular('post') || is_page(array('media', 'community'))) return 'twilight';
    if (is_page(array('about', 'contact'))) return 'reef';
    return 'surface';
}

/**
 * Helper: echo 'active' when the given page slug is the current page.
 * Used in header.php to mark the active nav link.
 */
function oan_active($slug) {
    if (is_front_page() && $slug === 'home') {
        echo 'active';
    } elseif (is_page($slug)) {
        echo 'active';
    }
}

/**
 * Helper: echo 'open' when the given page slug is the current page.
 * Used in header.php to expand the matching mobile drawer <details>.
 */
function oan_open($slug) {
    if (is_page($slug)) echo 'open';
}

/**
 * Helper: themed excerpt / fallback when a post has no excerpt.
 */
function oan_fallback_excerpt() {
    return __('Ocean Alliance Network: Collaboration. Conservation. Culture. Future.', 'ocean-alliance');
}

/**
 * Helper: localized URL to a page by slug, with home_url fallback.
 */
function oan_page_url($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page->ID) : home_url('/');
}

/**
 * Helper: localized URL to a page section by slug + anchor.
 */
function oan_anchor_url($slug, $anchor) {
    return oan_page_url($slug) . '#' . $anchor;
}

/**
 * On theme activation: create the four core Pages + set the static front page.
 * Idempotent: only creates pages that don't already exist.
 */
function oan_on_activate() {
    $pages = array(
        'about'     => __('About', 'ocean-alliance'),
        'media'     => __('Media', 'ocean-alliance'),
        'community' => __('Community', 'ocean-alliance'),
        'donate'    => __('Donate', 'ocean-alliance'),
        'contact'   => __('Contact', 'ocean-alliance'),
    );

    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
                // Force the matching page template.
                'page_template' => 'page-' . $slug . '.php',
            ));
        }
    }

    // Update the front page to show front-page.php (a "static" homepage).
    $home = get_page_by_path('home');
    if (!$home) {
        $home_id = wp_insert_post(array(
            'post_title'  => __('Home', 'ocean-alliance'),
            'post_name'   => 'home',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ));
    } else {
        $home_id = $home->ID;
    }

    update_option('show_on_front', 'page');
    update_option('page_on_front', $home_id);

    // Seed the sample blog post (idempotent, version-gated).
    if (get_option('oan_posts_seeded') !== '1') {
        if (!get_page_by_path('state-of-our-oceans-2026', OBJECT, 'post')) {
            wp_insert_post(oan_sample_post_args());
        }
        update_option('oan_posts_seeded', '1');
    }
}
add_action('after_switch_theme', 'oan_on_activate');

/**
 * The sample blog post, as post args. The seeder and the updater both
 * read it, so a fresh install and an older install end up identical.
 */
function oan_sample_post_args() {
    return array(
        'post_title'   => 'The State of Our Oceans: What 2026 Tells Us',
        'post_name'    => 'state-of-our-oceans-2026',
        'post_status'  => 'publish',
        'post_type'    => 'post',
        'post_excerpt' => 'Sea temperatures keep breaking records. But protected areas work, and the Ocean Alliance Network is accelerating recovery through storytelling, technology, and community action.',
        'post_content' => '<p>The ocean produces much of the oxygen we breathe, regulates our climate, and feeds people around the world. Yet it is changing faster than at any point in human history.</p>' . "\n\n" .
            '<blockquote>The ocean does not need us. We need the ocean.</blockquote>' . "\n\n" .
            '<h2>Where there is hope</h2>' . "\n" .
            '<p>Protected marine areas work. When we give ecosystems space to recover, they do. The Ocean Alliance Network exists to accelerate that recovery: through storytelling that moves people, technology that empowers science, and partnerships that turn commitment into action.</p>' . "\n\n" .
            '<h3>What OAN is doing</h3>' . "\n" .
            '<ul>' . "\n" .
            '<li><strong>Storytelling</strong>: Original films like Local Legends and Wave Maker bring the ocean to audiences who may never see it in person.</li>' . "\n" .
            '<li><strong>Technology</strong>: Data platforms and monitoring tools that turn research into real-time protection.</li>' . "\n" .
            '<li><strong>Community</strong>: A growing network of ambassadors leading cleanups, screenings, and education programs on coastlines around the world.</li>' .
            '</ul>' . "\n\n" .
            '<h2>What you can do</h2>' . "\n" .
            '<p>Protection starts with awareness. Share a film. Join a cleanup. Support the work. The ocean connects every one of us, and every one of us has a role in defending it.</p>',
    );
}

/**
 * Run the post seeder once on init (covers the case where the theme is
 * already active when this code first deploys). Idempotent and gated.
 */
function oan_seed_post_now() {
    if (get_option('oan_posts_seeded') === '1') return;
    if (is_admin()) return;   // front-end only so it never blocks dashboard
    if (!get_page_by_path('state-of-our-oceans-2026', OBJECT, 'post')) {
        wp_insert_post(oan_sample_post_args());
    }
    update_option('oan_posts_seeded', '1');
}
add_action('init', 'oan_seed_post_now', 50);

/**
 * Bring an already-published sample post in step with the theme.
 * Runs once per content version, front-end only, so a copy edit made in
 * the theme shows on staging without a trip to wp-admin.
 * Bump OAN_SAMPLE_POST_VERSION to run it again.
 */
function oan_update_sample_post() {
    if (get_option('oan_sample_post_version') === OAN_SAMPLE_POST_VERSION) return;
    if (is_admin()) return;
    $post = get_page_by_path('state-of-our-oceans-2026', OBJECT, 'post');
    if ($post) {
        $args = oan_sample_post_args();
        unset($args['post_name'], $args['post_status'], $args['post_type']);
        $args['ID'] = $post->ID;
        wp_update_post($args);
    }
    update_option('oan_sample_post_version', OAN_SAMPLE_POST_VERSION);
}
add_action('init', 'oan_update_sample_post', 60);

/**
 * Ensure the Contact page exists (created once, idempotent).
 * Covers the case where the theme was activated before page-contact.php existed.
 */
function oan_ensure_contact_page() {
    if (get_option('oan_contact_page_created') === '1') return;
    if (is_admin()) return;
    if (!get_page_by_path('contact')) {
        wp_insert_post(array(
            'post_title'   => 'Contact',
            'post_name'    => 'contact',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
            'page_template' => 'page-contact.php',
        ));
    }
    update_option('oan_contact_page_created', '1');
}
add_action('init', 'oan_ensure_contact_page', 55);

/**
 * Optional: pingback header for older clients.
 */
function oan_pingback_header($headers) {
    if (is_singular() && pings_open()) {
        $headers['X-Pingback'] = get_bloginfo('pingback_url');
    }
    return $headers;
}
add_filter('wp_headers', 'oan_pingback_header');

/**
 * SEO meta tags + Open Graph + structured data (skill Phase 7).
 * Emits description, OG, Twitter card, and Organization JSON-LD.
 * Respects SEO plugins (Yoast/RankMath) if active. Those plugins run
 * later on wp_head and emit their own canonical/description tags.
 */
function oan_meta_tags() {
    $uri = get_template_directory_uri();
    $default_og = $uri . '/assets/img/oan-media-7.jpg';
    $site_name  = get_bloginfo('name');
    $desc       = 'Ocean Alliance Network brings people, ideas, and resources together to protect our waters, celebrate Indigenous cultures, and create opportunities for the next generation.';

    // Per-page description: excerpt on singular, default elsewhere.
    if (is_singular() && has_excerpt()) {
        $desc = wp_strip_all_tags(get_the_excerpt());
    }
    // Current page URL.
    $current_url = home_url(add_query_arg(array(), (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '')));

    // An SEO plugin owns the head when one is active. Printing a full set of
    // our tags next to it gave crawlers three og:title and canonical tags per
    // page. The theme only adds the meta description where the plugin leaves
    // it empty (the front page and pages without an excerpt).
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || class_exists('RankMath')) {
        if (oan_plugin_description() === '') {
            echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
        }
        return;
    }

    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular() ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($current_url) . '">' . "\n";

    // OG image: featured image on singular, default hero otherwise.
    if (is_singular() && has_post_thumbnail()) {
        $default_og = wp_get_attachment_image_url(get_post_thumbnail_id(), 'large');
    }
    echo '<meta property="og:image" content="' . esc_url($default_og) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($default_og) . '">' . "\n";

    // Organization structured data on the homepage.
    if (is_front_page()) {
        $schema = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'Organization',
            'name'        => 'Ocean Alliance Network',
            'url'         => home_url('/'),
            'logo'        => $uri . '/assets/img/oan-logo-wide-white.png',
            'description' => $desc,
            'sameAs'      => array('https://oceanalliancenetwork.org'),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }
}
add_action('wp_head', 'oan_meta_tags', 5);

/**
 * The meta description the active SEO plugin is going to print, or an
 * empty string when it has none. Checked through each plugin's own API.
 */
function oan_plugin_description() {
    // Both plugins build a description from the excerpt of a post or page.
    if (is_singular() && has_excerpt()) return 'excerpt';
    try {
        if (function_exists('YoastSEO')) {
            $found = YoastSEO()->meta->for_current_page()->description;
            if (is_string($found) && $found !== '') return $found;
        }
        if (function_exists('rank_math_get_value')) {
            $found = rank_math_get_value('description', is_singular() ? get_queried_object_id() : 0);
            if (is_string($found) && $found !== '') return $found;
        }
    } catch (Throwable $e) {
        // Better one extra description tag than a broken page.
    }
    return '';
}

/* =====================================================================
   2026 REBUILD: shared links, people, partners, contest entries, pages
   ===================================================================== */

/**
 * Links the templates share. One place to change when a URL moves.
 */
function oan_links() {
    return array(
        'adopt'      => 'https://givebutter.com/adopt-a-class-waterways-to-ocean-xjkj0y',
        'leaf'       => 'https://givebutter.com/c/leaders-of-environmental-action-films-leaf-hoijre',
        'leaf_video' => 'https://www.youtube.com/watch?v=lt-kQPcQzS0',
        'instagram'  => 'https://www.instagram.com/oceanalliancenetwork/',
        'isea'       => 'https://iseasunglasses.com',
        'sponsor'    => 'mailto:lily@oceanalliancenetwork.org',
    );
}

/**
 * Helper: one named link from oan_links(), with a safe fallback.
 */
function oan_link($key) {
    $links = oan_links();
    return isset($links[$key]) ? $links[$key] : home_url('/');
}

/**
 * Strategic Advisors. Order and titles follow the old flyer; Nathan
 * Banda's title follows the approved homepage doc. Replace the titles
 * with Ana's Canva sheet when it arrives.
 */
function oan_advisors() {
    $people = array(
        array('jimmy-thomas',             'Jimmy Thomas',            'Media Producer'),
        array('alex-avant',               'Alex Avant',              'Creative Artist Agency'),
        array('david-chokachi',           'David Chokachi',          'Baywatch'),
        array('david-electric',           'David Electric',          'Steel Pulse'),
        array('metta-world-peace',        'Metta World Peace',       'Lakers NBA Champion'),
        array('nathan-banda',             'Nathan Banda',            'Tribal Chairman, Juaneño Band of Mission Indians, Acjachemen Nation'),
        array('kevin-legrett',            'Kevin Legrett',           'iHeart Media President'),
        array('myguymars',                'MyGuyMars',               'Grammy Producer, 1500 or Nothin’'),
        array('ed-begley-jr',             'Ed Begley, Jr.',          'Founding Celebrity LEAF Partner'),
        array('charles-hambleton',        'Charles Hambleton',       'Associate Producer of Oscar Best Documentary “The Cove”'),
        array('pierre-andre-senizergues', 'Pierre-André Senizergues', 'Former World Champion Skateboarder and CEO/Owner of etnies'),
    );
    $uri = get_template_directory_uri() . '/assets/img/advisors';
    $out = array();
    foreach ($people as $person) {
        $out[] = array(
            'slug'  => $person[0],
            'name'  => $person[1],
            'title' => $person[2],
            'img'   => $uri . '/' . $person[0] . '.webp',
        );
    }
    return $out;
}

/**
 * The founders. Drop ana-rothwell.webp into assets/img/founders and her
 * card shows the photo instead of the monogram.
 */
function oan_founders() {
    $dir = get_template_directory() . '/assets/img/founders';
    $uri = get_template_directory_uri() . '/assets/img/founders';
    return array(
        array(
            'name'     => 'Ana Rothwell',
            'title'    => 'Founder',
            'initials' => 'AR',
            'img'      => file_exists($dir . '/ana-rothwell.webp') ? $uri . '/ana-rothwell.webp' : '',
        ),
        array(
            'name'     => 'Joel Romero',
            'title'    => 'Co-Founder',
            'initials' => 'JR',
            'img'      => $uri . '/joel-romero.webp',
        ),
    );
}

/**
 * Advisor reels. A still frame plus the link to the post, so no
 * Instagram embed and no like or view counts. Name and note are the
 * captions on the reels themselves.
 */
function oan_reels() {
    $uri = get_template_directory_uri() . '/assets/img/reels';
    return array(
        array('id' => 'DZVLvIzBXKI', 'name' => 'David Chokachi', 'note' => 'Strategic Advisor', 'img' => $uri . '/DZVLvIzBXKI.webp'),
        array('id' => 'DXaGLv0SPm2', 'name' => 'Chad Penry',    'note' => 'OAN Board of Directors, Altamont Family', 'img' => $uri . '/DXaGLv0SPm2.webp'),
        array('id' => 'DXXnyqVhHbm', 'name' => 'Jimmy Thomas',   'note' => 'Streamer', 'img' => $uri . '/DXXnyqVhHbm.webp'),
    );
}

/**
 * Partners named in the approved homepage doc. The role line is shown
 * only where the doc gives one.
 */
function oan_partners() {
    $uri = get_template_directory_uri() . '/assets/img/partners';
    return array(
        array('img' => $uri . '/usc-sea-grant.webp',               'name' => 'USC Sea Grant', 'role' => 'Adopt-A-Class'),
        array('img' => $uri . '/metropolitan-water-district.webp', 'name' => 'Metropolitan Water District of Southern California', 'role' => 'Adopt-A-Class'),
        array('img' => $uri . '/juaneno-band.webp',                'name' => 'Juaneño Band of Mission Indians, Acjachemen Nation', 'role' => 'Adopt-A-Class'),
        array('img' => $uri . '/i-sea.webp',                       'name' => 'I-SEA Sunglasses', 'role' => 'I-SEA Oceans'),
        array('img' => $uri . '/sustain-socal.webp',               'name' => 'Sustain SoCal', 'role' => ''),
        array('img' => $uri . '/sustain-oc-foundation.webp',       'name' => 'Sustain OC Foundation', 'role' => 'Fiscal Sponsor'),
    );
}

/**
 * Contest entries. Each submission is one private post of this type, so
 * every entry is listed in wp-admin under "Contest Entries".
 */
function oan_entry_cpt() {
    register_post_type('oan_entry', array(
        'labels'          => array(
            'name'          => 'Contest Entries',
            'singular_name' => 'Contest Entry',
            'menu_name'     => 'Contest Entries',
            'all_items'     => 'All entries',
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-awards',
        'supports'        => array('title'),
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'show_in_rest'    => false,
    ));
}
add_action('init', 'oan_entry_cpt', 20);

/**
 * Contest entry list table: email and video link next to the name.
 */
function oan_entry_columns($columns) {
    return array(
        'cb'        => isset($columns['cb']) ? $columns['cb'] : '',
        'title'     => 'Entrant',
        'oan_email' => 'Email',
        'oan_link'  => 'Video link',
        'date'      => 'Submitted',
    );
}
add_filter('manage_oan_entry_posts_columns', 'oan_entry_columns');

function oan_entry_column($column, $post_id) {
    if ($column === 'oan_email') {
        echo esc_html(get_post_meta($post_id, 'oan_email', true));
    } elseif ($column === 'oan_link') {
        $link = get_post_meta($post_id, 'oan_link', true);
        if ($link) {
            printf('<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url($link), esc_html(wp_parse_url($link, PHP_URL_HOST)));
        }
    }
}
add_action('manage_oan_entry_posts_custom_column', 'oan_entry_column', 10, 2);

/**
 * True when the URL is an http(s) link on Instagram or TikTok.
 */
function oan_is_social_link($url) {
    $scheme = strtolower((string) wp_parse_url($url, PHP_URL_SCHEME));
    $host   = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
    if ($scheme !== 'http' && $scheme !== 'https') return false;
    return (bool) preg_match('/(^|\.)(instagram\.com|tiktok\.com)$/', $host);
}

/**
 * Save a contest entry, then send the visitor back to the form.
 * The result travels in the query string, so the page can show the
 * thank-you even when the cache hands back an older copy of itself.
 */
function oan_handle_entry() {
    $back = wp_get_referer();
    if (!$back) $back = oan_page_url('leaf-rocks');
    $back = remove_query_arg(array('entered', 'entry_error'), $back);

    $fail = function ($code) use ($back) {
        wp_safe_redirect(add_query_arg('entry_error', $code, $back) . '#entry-form');
        exit;
    };

    if (!isset($_POST['oan_entry_nonce']) || !wp_verify_nonce($_POST['oan_entry_nonce'], 'oan_entry_form')) {
        $fail('security');
    }
    // Honeypot: people never see this field, bots fill it in.
    if (!empty($_POST['oan_website'])) {
        wp_safe_redirect(add_query_arg('entered', '1', $back) . '#entry-form');
        exit;
    }

    $first = sanitize_text_field(wp_unslash($_POST['entry_first'] ?? ''));
    $last  = sanitize_text_field(wp_unslash($_POST['entry_last'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['entry_email'] ?? ''));
    $about = sanitize_textarea_field(wp_unslash($_POST['entry_about'] ?? ''));
    $link  = esc_url_raw(wp_unslash($_POST['entry_link'] ?? ''));

    if ($first === '' || $last === '')              $fail('name');
    if (!is_email($email))                          $fail('email');
    if ($about === '')                              $fail('about');
    if ($link === '' || !oan_is_social_link($link)) $fail('link');
    if (empty($_POST['entry_permission']))          $fail('permission');

    // One entry per address every two minutes.
    $ip   = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '';
    $gate = 'oan_entry_gate_' . md5($ip);
    if (get_transient($gate)) $fail('wait');
    set_transient($gate, 1, 120);

    $name = $first . ' ' . $last;
    $id = wp_insert_post(array(
        'post_type'   => 'oan_entry',
        'post_status' => 'private',
        'post_title'  => $name,
    ), true);
    if (is_wp_error($id) || !$id) $fail('save');

    update_post_meta($id, 'oan_first', $first);
    update_post_meta($id, 'oan_last', $last);
    update_post_meta($id, 'oan_email', $email);
    update_post_meta($id, 'oan_about', $about);
    update_post_meta($id, 'oan_link', $link);
    update_post_meta($id, 'oan_contest', 'I-SEA Oceans');

    wp_mail(
        'ana@oceanalliancenetwork.org',
        '[OAN] New I-SEA Oceans entry from ' . $name,
        "Name: $name\nEmail: $email\n\nWhat the video is about:\n$about\n\nLink to the post:\n$link\n",
        array('Reply-To: ' . $name . ' <' . $email . '>', 'Content-Type: text/plain; charset=UTF-8')
    );

    wp_safe_redirect(add_query_arg('entered', '1', $back) . '#entry-form');
    exit;
}
add_action('admin_post_nopriv_oan_entry', 'oan_handle_entry');
add_action('admin_post_oan_entry', 'oan_handle_entry');

/**
 * Create the 2026 pages once: the LEAF Rocks challenge and the sponsors page.
 * Idempotent, front-end only, gated by an option.
 */
function oan_ensure_rebuild_pages() {
    if (get_option('oan_rebuild_pages') === '1') return;
    if (is_admin()) return;
    $pages = array(
        'leaf-rocks' => array('title' => 'LEAF Rocks', 'template' => 'page-leaf-rocks.php'),
        'sponsors'   => array('title' => 'Partners & Sponsors', 'template' => 'page-sponsors.php'),
    );
    foreach ($pages as $slug => $page) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(array(
                'post_title'    => $page['title'],
                'post_name'     => $slug,
                'post_status'   => 'publish',
                'post_type'     => 'page',
                'post_content'  => '',
                'page_template' => $page['template'],
            ));
        }
    }
    update_option('oan_rebuild_pages', '1');
}
add_action('init', 'oan_ensure_rebuild_pages', 56);

/**
 * Influencer and advisor shoutout videos. Each item needs 'src' (an
 * embeddable video URL), 'title' and 'name'. Ana is sending them.
 * Add them here and the row appears on the homepage and the challenge page.
 */
function oan_promo_videos() {
    return array();
}
