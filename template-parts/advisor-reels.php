<?php
/**
 * Advisor reels: a still frame from each reel that links to the post.
 * No Instagram embed, so like and view counts never show.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;
?>
<div class="reels-grid">
    <?php foreach (oan_reels() as $reel) { ?>
        <a class="reel-card reveal" href="https://www.instagram.com/oceanalliancenetwork/reel/<?php echo esc_attr($reel['id']); ?>/" target="_blank" rel="noopener">
            <div class="reel-thumb">
                <img src="<?php echo esc_url($reel['img']); ?>" alt="<?php echo esc_attr($reel['name']); ?> in an Ocean Alliance Network reel" loading="lazy" width="540" height="960"/>
                <span class="reel-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></span>
                <span class="reel-ig" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></span>
            </div>
            <div class="reel-body">
                <span class="reel-label">Watch on Instagram</span>
                <h3 class="reel-name"><?php echo esc_html($reel['name']); ?></h3>
                <p class="reel-note"><?php echo esc_html($reel['note']); ?></p>
            </div>
        </a>
    <?php } ?>
</div>
