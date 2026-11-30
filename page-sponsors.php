<?php
/**
 * Template Name: Partners & Sponsors
 * Current partners, how to become a sponsor, and past event sponsors.
 * The "past work" list will grow when Ana sends it.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
?>

<!-- PAGE HERO (compact, no video) -->
<section class="page-hero page-hero--compact">
    <div class="container narrow center">
        <span class="eyebrow reveal">Partners &amp; Sponsors</span>
        <h1 class="reveal">Shared purpose. <em>Greater impact.</em></h1>
        <p class="lead reveal">Our partners bring knowledge, creativity, relationships, and resources to a common goal: healthier waters, thriving communities, and opportunities for future leaders.</p>
    </div>
</section>

<!-- OUR PARTNERS -->
<section id="partners" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our partners</span>
            <h2 class="section-title">In good company</h2>
        </div>
        <?php get_template_part('template-parts/partners'); ?>
    </div>
</section>

<!-- BECOME A SPONSOR -->
<section id="become-a-sponsor" class="section sec-photo depth-twilight" style="background-image:url('<?php echo esc_url($uri); ?>/assets/img/gallery/student-certificates.webp');">
    <div class="container narrow center">
        <div class="reveal">
            <span class="eyebrow">Sponsorship</span>
            <h2 class="section-title">Become a Brand <em>Sponsor.</em></h2>
            <p class="lead">Connect your brand with student education, creative challenges, conservation initiatives, or community events. Opportunities include financial sponsorship, in-kind contributions, student prizes, mentorship, and event support.</p>
            <p class="lead">Make a donation, contribute in-kind student prizes, or become a brand sponsor. Help young storytellers turn creativity into ocean action.</p>
            <p class="sponsor-contact">Lily Konstanznig · OAN Sponsorship Director<br/><a href="<?php echo esc_url(oan_link('sponsor')); ?>">lily@oceanalliancenetwork.org</a></p>
            <div class="hero-cta">
                <a href="<?php echo esc_url(oan_link('sponsor')); ?>" class="btn btn--primary">Explore a Partnership</a>
                <a href="<?php echo esc_url(oan_link('adopt')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Support Adopt-A-Class</a>
                <a href="<?php echo esc_url(oan_link('leaf')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Support LEAF</a>
            </div>
        </div>
    </div>
</section>

<!-- PAST WORK: event sponsors so far -->
<section id="past-work" class="section white-section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Past work</span>
            <h2 class="section-title">Local Legends Luau supporters</h2>
        </div>
        <div class="poster-grid">
            <figure class="poster-card reveal">
                <img src="<?php echo esc_url($uri); ?>/assets/img/gallery/local-legends-luau-2026.webp" alt="2026 Local Legends Luau poster: Mahalo to our supporters" loading="lazy" width="800" height="1067"/>
                <figcaption>2026 Local Legends Luau. Mahalo to our supporters.</figcaption>
            </figure>
            <figure class="poster-card reveal">
                <img src="<?php echo esc_url($uri); ?>/assets/img/gallery/local-legends-luau-mahalo.webp" alt="Local Legends Luau poster: Mahalo to our supporters" loading="lazy" width="800" height="1200"/>
                <figcaption>Local Legends Luau. Mahalo to our supporters.</figcaption>
            </figure>
            <figure class="poster-card reveal">
                <img src="<?php echo esc_url($uri); ?>/assets/img/gallery/local-legends-luau-2025-sponsors.webp" alt="Local Legends Luau poster: a big thank you to our 2025 sponsors" loading="lazy" width="800" height="1120"/>
                <figcaption>Local Legends Luau. A big thank you to our 2025 sponsors.</figcaption>
            </figure>
        </div>
    </div>
</section>

<?php get_footer();
