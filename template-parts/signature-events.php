<?php
/**
 * The two OAN signature event programs: the Local Legends Luaus and the
 * VIP Tide to Table gatherings, each with its photo gallery. It sits
 * inside the Upcoming Community Events section, so it carries no section
 * wrapper of its own. Photos and captions come from oan_event_photos().
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;

$oan_img = get_template_directory_uri() . '/assets/img';
$oan_photos = oan_event_photos();
?>
        <div class="luau-banner reveal">
            <img class="luau-banner-bg" src="<?php echo esc_url($oan_photos['luau'][1]['tile']); ?>" alt="" aria-hidden="true" width="800" height="450"/>
            <img class="luau-banner-logo" src="<?php echo esc_url($oan_img); ?>/programs/local-legends-luau-logo.webp" alt="Local Legends Luau" width="700" height="700"/>
        </div>

        <div class="event-block">
            <div class="section-head reveal">
                <span class="eyebrow">Local Legends Luaus</span>
                <h3 class="event-title">Celebrating Ocean Champions in Every Community</h3>
                <p class="lead">Our Local Legends Luaus bring together students, educators, community leaders, and ocean advocates for a night of storytelling, music, and celebration. Each event honors the people doing the work: classroom teachers, Indigenous stewards, and youth activists.</p>
            </div>
            <div class="event-tiles reveal">
                <?php foreach ($oan_photos['luau'] as $photo) { ?>
                    <button class="event-gallery-item event-gallery-item--wide" type="button" data-full="<?php echo esc_url($photo['full']); ?>" data-caption="<?php echo esc_attr($photo['cap']); ?>" aria-label="<?php echo esc_attr($photo['cap']); ?> (opens larger)">
                        <img src="<?php echo esc_url($photo['tile']); ?>" alt="<?php echo esc_attr($photo['cap']); ?>" loading="lazy" width="800" height="450"/>
                    </button>
                <?php } ?>
            </div>
        </div>

        <div class="event-block">
            <div class="section-head reveal">
                <span class="eyebrow">VIP Curated Stakeholder Events</span>
                <h3 class="event-title">Intimate VIP Tide to Table Gatherings for Oceans</h3>
                <p class="lead">Our VIP Stakeholder Events bring together a curated group of business leaders, philanthropists, policymakers, and conservation experts for candid conversations about the future of our oceans. These evenings are designed to forge the partnerships that move the needle.</p>
            </div>
            <div class="event-tiles event-tiles--4 reveal">
                <?php foreach ($oan_photos['vip'] as $photo) { ?>
                    <button class="event-gallery-item event-gallery-item--wide" type="button" data-full="<?php echo esc_url($photo['full']); ?>" data-caption="<?php echo esc_attr($photo['cap']); ?>" aria-label="<?php echo esc_attr($photo['cap']); ?> (opens larger)">
                        <img src="<?php echo esc_url($photo['tile']); ?>" alt="<?php echo esc_attr($photo['cap']); ?>" loading="lazy" width="800" height="450"/>
                    </button>
                <?php } ?>
            </div>
        </div>
