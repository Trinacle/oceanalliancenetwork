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
    // Where the page script asks for fresh form nonces (see oan_fresh_nonces()).
    wp_localize_script('oan-main', 'OAN_FORMS', array('nonceUrl' => admin_url('admin-ajax.php')));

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
        'donate_general' => 'https://givebutter.com/general-donations-zztqav',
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
 * Create the Events page once. Idempotent, front-end only, gated by an option.
 */
function oan_ensure_events_page() {
    if (get_option('oan_events_page_created') === '1') return;
    if (is_admin()) return;
    if (!get_page_by_path('events')) {
        wp_insert_post(array(
            'post_title'    => 'Events',
            'post_name'     => 'events',
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_content'  => '',
            'page_template' => 'page-events.php',
        ));
    }
    update_option('oan_events_page_created', '1');
}
add_action('init', 'oan_ensure_events_page', 57);

/**
 * Influencer and advisor shoutout videos. Each item needs 'src' (an
 * embeddable video URL), 'title' and 'name'. Ana is sending them.
 * Add them here and the row appears on the homepage and the challenge page.
 */
function oan_promo_videos() {
    return array();
}

/* =====================================================================
   2026-12-04: homepage sections from the client's layout demo
   ===================================================================== */

/**
 * The three pillars with the tagline and text from the client's demo.
 */
function oan_pillars() {
    return array(
        array(
            'num'     => '1',
            'name'    => 'Sustainable Development',
            'tagline' => 'Connecting leaders, innovation, and resources to protect our planet.',
            'text'    => 'We build strategic partnerships that advance sustainable solutions, support conservation and research, protect waterways and oceans, and promote economic growth aligned with the United Nations Sustainable Development Goals.',
        ),
        array(
            'num'     => '2',
            'name'    => 'Career Pathways',
            'tagline' => 'Empowering the next generation to become storytellers, changemakers, and catalysts for impact.',
            'text'    => 'Through hands-on educational programs, student storytelling challenges, and mentorship, we connect young people with educators, expert researchers, and industry leaders. We provide a platform for students to find their voice, share what they learn, inspire positive change, and gain recognition for their creativity and achievements, opening doors to new opportunities and future career pathways.',
        ),
        array(
            'num'     => '3',
            'name'    => 'Community Impact',
            'tagline' => 'Uniting people and partnerships to create lasting change.',
            'text'    => 'We bring together business, nonprofit, Indigenous, education, and community leaders to honor cultures, strengthen communities, support local initiatives, and inspire collective action through education, storytelling, and meaningful engagement.',
        ),
    );
}

/**
 * The team. Titles and notes follow the client's demo. A photo goes in
 * assets/img/team/<slug>.webp; without one the card shows a monogram.
 */
function oan_team() {
    $dir = get_template_directory() . '/assets/img';
    $uri = get_template_directory_uri() . '/assets/img';
    $people = array(
        array('ana-rothwell', 'Ana Rothwell', 'Co-Founder & Executive Director', 'AR',
              'Ana brings decades of experience in ocean conservation, community organizing, and nonprofit leadership to OAN\'s mission.'),
        array('joel-romero', 'Joel Romero', 'Co-Founder', 'JR',
              'Joel leads OAN\'s student initiatives, LEAF challenges, and educational partnerships across the network.'),
        array('lily-konstanznig', 'Lily Konstanznig', 'Director of Community & Events', 'LK',
              'Lily oversees OAN\'s signature events, community partnerships, and the Local Legends Luau program.'),
    );
    $out = array();
    foreach ($people as $person) {
        $img = '';
        foreach (array('team', 'founders') as $folder) {
            if (file_exists($dir . '/' . $folder . '/' . $person[0] . '.webp')) {
                $img = $uri . '/' . $folder . '/' . $person[0] . '.webp';
                break;
            }
        }
        $out[] = array(
            'name'     => $person[1],
            'title'    => $person[2],
            'initials' => $person[3],
            'bio'      => $person[4],
            'img'      => $img,
        );
    }
    return $out;
}

/**
 * Event photos from the client's demo: the Local Legends Luaus and the
 * VIP Tide to Table gatherings. Captions are the client's. Each photo
 * has a wide tile for the grid and the full frame for the lightbox.
 */
function oan_event_photos() {
    $uri = get_template_directory_uri() . '/assets/img/events';
    $sets = array(
        'luau' => array(
            'Local Legends Luau awards ceremony',
            'Local Legends Luau performers in colorful costumes',
            'Local Legends Luau event photo',
            'David Chokachi and OAN founder at Local Legends Luau',
            'Mayor of San Clemente and Assemblywoman Laurie Davies at Local Legends Luau',
            'Peter Townend and Joshua Paskowitz at Local Legends Luau',
            'Colapinto family at Local Legends Luau',
            'Mayor of San Clemente with Bob McKnight at Local Legends Luau',
            'David Chokachi with influencer and OAN founder at Local Legends Luau',
        ),
        'vip' => array(
            'VIP guests enjoying drinks at outdoor Tide to Table event',
            'Gourmet dishes served at Tide to Table',
            'Seared scallops with sauce at Tide to Table',
            'Live music at Tide to Table gathering',
            'Group photo on boat at Tide to Table',
            'Friends at marina Tide to Table event',
            'Three guests on boat deck at Tide to Table',
            'Guests on boat tour at Tide to Table',
            'Group posing on boat at Tide to Table',
            'Guests with oysters on ice at Tide to Table',
            'Chefs plating dishes at Tide to Table',
            'Outdoor dinner under string lights at Tide to Table',
            'Chef presenting steamed mussels at Tide to Table',
            'Chefs cooking over open flame at Tide to Table',
            'Chef grilling vegetables over fire at Tide to Table',
            'Oysters with caviar and lime at Tide to Table',
            'Group photo under whale skeleton at Tide to Table',
            'Guests dining at long table at Tide to Table',
            'Grilled tuna over open fire at Tide to Table',
        ),
    );
    $out = array();
    foreach ($sets as $key => $captions) {
        $list = array();
        foreach ($captions as $i => $caption) {
            $base = $key . '-' . sprintf('%02d', $i + 1);
            $list[] = array(
                'tile' => $uri . '/' . $base . '-tile.webp',
                'full' => $uri . '/' . $base . '.webp',
                'cap'  => $caption,
            );
        }
        $out[$key] = $list;
    }
    return $out;
}

/**
 * The three innovation cards under "Innovation for a sustainable
 * development", from the client's demo, each with a photo.
 */
function oan_innovation_focus() {
    $img = get_template_directory_uri() . '/assets/img/innovation';
    return array(
        array(
            'title' => 'Reducing TMDL',
            'img'   => $img . '/innovation.webp',
            'alt'   => 'Navigation and whale detection screens on a boat',
            'lines' => array('Reducing Total Maximum Daily Load (TMDL) pollutants, including copper-based boat paint contamination containing Cuprous Oxide'),
        ),
        array(
            'title' => 'Reducing Whale Strikes and boater safety',
            'img'   => $img . '/lookout-whale.webp',
            'alt'   => 'The Lookout system detecting a whale blow from a boat',
            'lines' => array('Advancing AI and emerging technologies to help prevent whale strikes', 'Supporting clean marine transportation and sustainable ocean industries.'),
        ),
        array(
            'title' => 'Reducing Plastics and harmful toxins in waterways and drinking water',
            'img'   => $img . '/plastics.webp',
            'alt'   => 'Plastic bottles washed up on a beach',
            'lines' => array('Reducing plastic pollution and marine debris', 'Reducing impacts of DDT on Southern California coastline'),
        ),
    );
}

/**
 * Quotes for "Voices of Supporters". Each item needs 'quote', 'name' and
 * 'title'. These five are word for word from OAN's own Media Division
 * supporter flyer (LEAF Rockstar Supporters). Add more here as they arrive.
 */
function oan_testimonials() {
    return array(
        array(
            'quote' => 'I\'m so proud to be a part of LEAF in their efforts to inspire and engage young people to try to make a difference. By involving them in LEAF\'s ECommercial contest we can not only foster creativity in our youth, but also give them the tools to help tackle some of our larger environmental problems.',
            'name'  => 'Ed Begley, Jr.',
            'title' => 'Founding Celebrity LEAF Partner',
        ),
        array(
            'quote' => 'As a Mother, filmmaker, and activist, I support and applaud LEAF\'s efforts to empower our youth to become environmental leaders. It is vital that we listen to their concerns for their planet and do all we can to support their voice!',
            'name'  => 'Susan Cohn Rockefeller',
            'title' => 'Filmmaker and OCEANA Board Member',
        ),
        array(
            'quote' => 'Today\'s youth have the power to change our world! High school students can influence their parents, their community and local governments to take action. L.E.A.F. provides the tools to fuel change for a spectacular future. Let\'s all lighten our footprint together. Yes, we can do this!',
            'name'  => 'Pierre-André Senizergues',
            'title' => 'Former world champion skateboarder and CEO/owner of etnies, Executive Producer "11th Hour Climate Change" - Leonardo Di Caprio documentary',
        ),
        array(
            'quote' => 'It\'s an honor to be involved with LEAF and be able to help support their efforts. The wisdom and enthusiasm of young and inspired filmmakers given an opportunity can surely help shape a more positive future. With fresh eyes they can address issues forgotten or ignored by many older people who refuse to break environmentally bad habits - and won\'t have to live with the consequences.',
            'name'  => 'Charles Hambleton',
            'title' => 'Associate producer of Oscar Best Documentary "The Cove"',
        ),
        array(
            'quote' => 'If we can through LEAF convince kids to care about their environment through the creative use of film-making, then we\'ve done a good thing!',
            'name'  => 'Peter Townend (PT)',
            'title' => 'First World Champion Surfer',
        ),
    );
}

/**
 * Embed URL of the supporters' video for "Voices of Supporters".
 * Empty until a video arrives, so the player stays hidden.
 */
function oan_supporter_video() {
    return '';
}

/**
 * Cards for "Upcoming community events": the events the client named.
 * Each item has 'id' (anchor), 'tag' (the short label on the photo),
 * 'date', 'title', 'place', 'text', 'img' and 'url'. An empty 'url'
 * shows "Details coming soon". Dates, places and links wait for the client.
 */
function oan_events() {
    $img = get_template_directory_uri() . '/assets/img';
    return array(
        array(
            'id'    => 'event-trestles',
            'tag'   => 'Surf',
            'date'  => 'Date to be announced',
            'title' => 'I-SEA Trestles Pro',
            'place' => '',
            'text'  => '',
            'img'   => $img . '/oan-media-13.jpg',
            'url'   => '',
        ),
        array(
            'id'    => 'event-local-legends-2027',
            'tag'   => 'Celebration',
            'date'  => '2027',
            'title' => 'Local Legends 2027',
            'place' => '',
            'text'  => 'Celebrating the people whose contributions to ocean conservation, Indigenous culture, surf and skate communities, and local leadership inspire others to act.',
            'img'   => $img . '/events/luau-02-tile.webp',
            'url'   => '',
        ),
        array(
            'id'    => 'event-isea-skate',
            'tag'   => 'Skate',
            'date'  => 'Date to be announced',
            'title' => 'I-SEA Skate',
            'place' => '',
            'text'  => 'Celebrating Indigenous students\' original artwork, cultural storytelling, and creative expression through skateboarding, film, and design.',
            'img'   => $img . '/oan-media-15.jpg',
            'url'   => '',
        ),
    );
}

/**
 * The three reference tiles in the LEAF card: past winners, celebrity
 * voices and LEAF projects. Each one links to a real page: 'title',
 * 'text', 'img', 'pos' (where the photo sits in the tile) and 'href'.
 */
function oan_leaf_references() {
    $img = get_template_directory_uri() . '/assets/img/leaf-film';
    return array(
        array(
            'title' => 'Past LEAF Winners',
            'text'  => 'Students recognized for their films, art, and storytelling at LEAF challenges and celebrations.',
            'img'   => $img . '/film-1.webp',
            'pos'   => '50% 50%',
            'href'  => oan_anchor_url('leaf-rocks', 'gallery'),
        ),
        array(
            'title' => 'Celebrity Voices',
            'text'  => 'Watch videos from our strategic advisors.',
            'img'   => $img . '/film-2.webp',
            'pos'   => '50% 50%',
            'href'  => oan_anchor_url('about', 'advisor-reels'),
        ),
        array(
            'title' => 'LEAF Projects',
            'text'  => 'Original student commercials and documentary work from the LEAF filmmaking program.',
            'img'   => $img . '/film-3.webp',
            'pos'   => '50% 50%',
            'href'  => oan_anchor_url('media', 'students'),
        ),
    );
}

/**
 * Messages of support from advisors, partners and champions. Each one is
 * a private post of this type, listed in wp-admin under "Supporter Videos".
 */
function oan_message_cpt() {
    register_post_type('oan_message', array(
        'labels'          => array(
            'name'          => 'Supporter Videos',
            'singular_name' => 'Supporter Video',
            'menu_name'     => 'Supporter Videos',
            'all_items'     => 'All videos',
        ),
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-format-video',
        'supports'        => array('title'),
        'capability_type' => 'post',
        'map_meta_cap'    => true,
        'show_in_rest'    => false,
    ));
}
add_action('init', 'oan_message_cpt', 20);

/**
 * Supporter video list table: email and video link next to the name.
 * The cells are shared with the contest entry list.
 */
function oan_message_columns($columns) {
    return array(
        'cb'        => isset($columns['cb']) ? $columns['cb'] : '',
        'title'     => 'From',
        'oan_email' => 'Email',
        'oan_link'  => 'Video link',
        'date'      => 'Submitted',
    );
}
add_filter('manage_oan_message_posts_columns', 'oan_message_columns');
add_action('manage_oan_message_posts_custom_column', 'oan_entry_column', 10, 2);

/**
 * True when the URL is an http(s) link with a host.
 */
function oan_is_web_link($url) {
    $scheme = strtolower((string) wp_parse_url($url, PHP_URL_SCHEME));
    $host   = strtolower((string) wp_parse_url($url, PHP_URL_HOST));
    // A real domain name with a dot. esc_url() puts http:// in front of any
    // text without a colon, so a bare word must never count as a link.
    $is_host = (bool) preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/', $host);
    return in_array($scheme, array('http', 'https'), true) && $is_host;
}

/**
 * Save a message of support, then send the visitor back to the form.
 * The result travels in the query string, so the page can show the
 * thank-you even when the cache hands back an older copy of itself.
 */
function oan_handle_message() {
    $back = wp_get_referer();
    if (!$back) $back = home_url('/');
    $back = remove_query_arg(array('shared', 'share_error'), $back);

    $fail = function ($code) use ($back) {
        wp_safe_redirect(add_query_arg('share_error', $code, $back) . '#advisor-form');
        exit;
    };

    if (!isset($_POST['oan_message_nonce']) || !wp_verify_nonce($_POST['oan_message_nonce'], 'oan_message_form')) {
        $fail('security');
    }
    // Honeypot: people never see this field, bots fill it in.
    if (!empty($_POST['oan_website'])) {
        wp_safe_redirect(add_query_arg('shared', '1', $back) . '#advisor-form');
        exit;
    }

    $name  = sanitize_text_field(wp_unslash($_POST['msg_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['msg_email'] ?? ''));
    $typed = sanitize_text_field(wp_unslash($_POST['msg_link'] ?? ''));
    $link  = esc_url_raw($typed);

    if ($name === '') $fail('name');
    if (!is_email($email)) $fail('email');
    if ($link === '' || !oan_is_web_link($typed)) $fail('link');

    // One message per address every two minutes.
    $ip   = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '';
    $gate = 'oan_message_gate_' . md5($ip);
    if (get_transient($gate)) $fail('wait');
    set_transient($gate, 1, 120);

    $id = wp_insert_post(array(
        'post_type'   => 'oan_message',
        'post_status' => 'private',
        'post_title'  => $name,
    ), true);
    if (is_wp_error($id) || !$id) $fail('save');

    update_post_meta($id, 'oan_email', $email);
    update_post_meta($id, 'oan_link', $link);

    // Share Your Voice goes to Ana. The entry is also saved under
    // "Supporter Videos" in wp-admin, so nothing is lost if the mail fails.
    wp_mail(
        'ana@oceanalliancenetwork.com',
        '[OAN] New message of support from ' . $name,
        "Name: $name\nEmail: $email\n\nLink to the video:\n$link\n",
        array('Reply-To: ' . $name . ' <' . $email . '>', 'Content-Type: text/plain; charset=UTF-8')
    );

    wp_safe_redirect(add_query_arg('shared', '1', $back) . '#advisor-form');
    exit;
}
add_action('admin_post_nopriv_oan_message', 'oan_handle_message');
add_action('admin_post_oan_message', 'oan_handle_message');

/**
 * Fresh nonces for the three forms, for a page the cache has kept a while.
 * A WordPress nonce lives 12 to 24 hours, and a cached page can be older than
 * that, so every form on it was turned away as expired. The page script asks
 * here right before a form goes out. The answer is never cached, and it holds
 * nothing a visitor could not read on any fresh page.
 */
function oan_fresh_nonces() {
    nocache_headers();
    wp_send_json(array(
        'oan_entry_nonce'   => wp_create_nonce('oan_entry_form'),
        'oan_message_nonce' => wp_create_nonce('oan_message_form'),
        'oan_contact_nonce' => wp_create_nonce('oan_contact_form'),
    ));
}
add_action('wp_ajax_nopriv_oan_nonce', 'oan_fresh_nonces');
add_action('wp_ajax_oan_nonce', 'oan_fresh_nonces');
