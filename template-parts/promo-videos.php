<?php
/**
 * Influencer and advisor shoutout videos, shown in a row.
 * Each item needs 'src' (an embeddable video URL), 'title' and 'name'.
 * Empty until Ana's files arrive. Templates skip the row while it is empty.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;

$promo_videos = oan_promo_videos();
if (!$promo_videos) return;
?>
<section id="promo-videos" class="section section--tight depth-sunlight" aria-label="Videos from influencers and advisors">
    <div class="container">
        <div class="promo-grid">
            <?php foreach ($promo_videos as $video) { ?>
                <figure class="promo-card reveal">
                    <div class="promo-frame">
                        <iframe src="<?php echo esc_url($video['src']); ?>" title="<?php echo esc_attr($video['title']); ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    <figcaption>
                        <strong><?php echo esc_html($video['name']); ?></strong>
                        <span><?php echo esc_html($video['title']); ?></span>
                    </figcaption>
                </figure>
            <?php } ?>
        </div>
    </div>
</section>
