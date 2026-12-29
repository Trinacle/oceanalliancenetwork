<?php
/**
 * Voices of Supporters: a video and three quotes.
 * Each quote in oan_testimonials() needs 'quote', 'name' and 'title'.
 * The video player shows when oan_supporter_video() returns an embed URL.
 * Empty until real quotes are added. Templates skip the section while it is empty.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;

$quotes = oan_testimonials();
if (!$quotes) return;
$video = oan_supporter_video();
?>
<section id="supporters" class="section white-section" aria-label="Voices of supporters">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">LEAF Voices of Supporters</span>
            <h2 class="section-title">Hear from the people making it happen</h2>
            <p class="lead">Leaders, educators, students, and community champions share why they believe in the Ocean Alliance Network mission.</p>
        </div>
        <?php if ($video) { ?>
            <div class="story-video reveal">
                <iframe src="<?php echo esc_url($video); ?>" title="Watch our story" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        <?php } ?>
        <div class="quote-grid">
            <?php foreach ($quotes as $quote) { ?>
                <figure class="quote-card reveal">
                    <blockquote><?php echo esc_html($quote['quote']); ?></blockquote>
                    <figcaption>
                        <strong><?php echo esc_html($quote['name']); ?></strong>
                        <span><?php echo esc_html($quote['title']); ?></span>
                    </figcaption>
                </figure>
            <?php } ?>
        </div>
    </div>
</section>
