<?php
/**
 * Template Name: LEAF Rocks
 * The student challenges hub. The I-SEA Oceans High School and
 * Elementary Video Challenges are coming soon, so this page carries the
 * coming soon note, LEAF Impact Storytelling, the voices of supporters
 * and the photo gallery.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
$img = $uri . '/assets/img';

// Moments from OAN's work. Photos open in the lightbox.
$photos = array(
    array('gallery/student-certificates.webp', 'Students holding certificates at an OAN event'),
    array('gallery/roth-conference-2025.webp', 'Roth Capital Conference 2025'),
    array('gallery/awards-on-stage.webp',     'Awards on stage'),
    array('gallery/adopt-a-class-award.webp', 'Adopt-A-Class presentation'),
    array('oan-media-9.jpg',                  'Students at an OAN event'),
    array('oan-media-15.jpg',                 'Camera crew filming at a skate ramp'),
    array('oan-media-13.jpg',                 'Audience at an OAN event'),
    array('oan-media-4.jpg',                  'Award presentation at an OAN event'),
);
?>

<!-- PAGE HERO: the challenges are coming soon -->
<section class="page-hero page-hero--compact contest-hero">
    <div class="container">
        <div class="contest-hero-grid">
            <div class="contest-hero-copy reveal">
                <span class="eyebrow">LEAF Rocks · Student Challenges</span>
                <h1>Coming <em>soon</em></h1>
                <p class="lead">I-SEA Oceans High School and Elementary Video Challenges</p>
                <p class="contest-tagline">Surf. Skate. Dave &amp; Buster&rsquo;s. Cool prizes.</p>
            </div>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/promo-videos'); ?>

<!-- ============================================
     LEAF IMPACT STORYTELLING: students using film
     ============================================ -->
<section id="leaf-films" class="section leaf-film" aria-label="LEAF Impact Storytelling">
    <div class="leaf-film-bg" style="background-image:url('<?php echo esc_url($img); ?>/leaf-film/film-background.webp');" aria-hidden="true"></div>
    <div class="container">
        <div class="leaf-film-head reveal">
            <img class="leaf-film-logo" src="<?php echo esc_url($img); ?>/programs/leaf-logo.webp" alt="L.E.A.F.: Leaders of Environmental Action Films" loading="lazy" width="64" height="63"/>
            <span class="eyebrow">LEAF Impact Storytelling</span>
            <h2 class="section-title">Students using film to bring awareness</h2>
            <p class="lead">Leaders of Environmental Action Films (LEAF) empowers young people to inspire environmental action through film, art, music, fashion, sports, and technology.</p>
        </div>
        <div class="leaf-film-cta reveal">
            <a class="leaf-film-btn" href="https://youtu.be/lt-kQPcQzS0" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                What is LEAF &amp; Past Winners
            </a>
        </div>
        <div class="leaf-cards">
            <?php foreach (oan_leaf_references() as $tile) { ?>
                <a class="leaf-card reveal" href="<?php echo esc_url($tile['href']); ?>" style="--pos:<?php echo esc_attr($tile['pos']); ?>">
                    <img src="<?php echo esc_url($tile['img']); ?>" alt="" loading="lazy" width="800" height="533"/>
                    <span class="leaf-card-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                    <span class="leaf-card-body">
                        <span class="leaf-card-tag"><?php echo esc_html($tile['title']); ?></span>
                        <span class="leaf-card-title"><?php echo esc_html($tile['title']); ?></span>
                        <span class="leaf-card-text"><?php echo esc_html($tile['text']); ?></span>
                    </span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- LEAF VOICES OF SUPPORTERS -->
<?php get_template_part('template-parts/testimonials'); ?>

<!-- GALLERY: moments from OAN's work. Photos open in the lightbox. -->
<section id="gallery" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our work in action</span>
            <h2 class="section-title">The people. The partnerships. <em>The possibilities.</em></h2>
            <p class="lead">Explore moments from OAN&rsquo;s work and LEAF&rsquo;s history of student storytelling, from creative challenges and industry experiences to cultural celebrations and community gatherings.</p>
        </div>
        <div class="event-gallery-grid">
            <?php foreach ($photos as $photo) { ?>
                <button class="event-gallery-item" type="button" data-full="<?php echo esc_url($img . '/' . $photo[0]); ?>" data-caption="<?php echo esc_attr($photo[1]); ?>" aria-label="<?php echo esc_attr($photo[1]); ?> (opens larger)">
                    <img src="<?php echo esc_url($img . '/' . $photo[0]); ?>" alt="<?php echo esc_attr($photo[1]); ?>" loading="lazy"/>
                </button>
            <?php } ?>
        </div>
    </div>
</section>

<?php get_footer();
