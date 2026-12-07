<?php
/**
 * Template Name: Events
 * Upcoming community events and the two OAN signature event programs.
 * The upcoming cards come from oan_events() and the galleries from
 * oan_event_photos(). Dates, places and links fill in as Ana sends them.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
?>

<!-- PAGE HERO (compact, no video) -->
<section class="page-hero page-hero--compact">
    <div class="container narrow center">
        <span class="eyebrow reveal">Events</span>
        <h1 class="reveal">Where ocean champions <em>gather.</em></h1>
        <p class="lead reveal">Join us in person. Every event is an opportunity to connect, learn, and take action.</p>
    </div>
</section>

<!-- UPCOMING COMMUNITY EVENTS -->
<?php get_template_part('template-parts/events'); ?>

<!-- OAN SIGNATURE EVENTS -->
<?php get_template_part('template-parts/signature-events'); ?>

<!-- SPONSOR AN EVENT -->
<section id="sponsor-an-event" class="section sec-photo depth-twilight" style="background-image:url('<?php echo esc_url($uri); ?>/assets/img/events/luau-02-tile.webp');">
    <div class="container narrow center">
        <div class="reveal">
            <span class="eyebrow">Sponsorship</span>
            <h2 class="section-title">Sponsor an <em>Event.</em></h2>
            <p class="lead">Connect your brand with community events that celebrate culture, advance conservation, and create opportunities for young people. Opportunities include financial sponsorship, in-kind contributions, student prizes, mentorship, and event support.</p>
            <div class="hero-cta">
                <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--primary">Explore a Partnership</a>
                <a href="<?php echo esc_url(oan_page_url('contact')); ?>" class="btn btn--ghost">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
