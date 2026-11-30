<?php
/**
 * Partner logos with their role. Logo tiles are light so every logo
 * keeps its own colors.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;
?>
<div class="logo-grid">
    <?php foreach (oan_partners() as $partner) { ?>
        <div class="logo-tile reveal">
            <img src="<?php echo esc_url($partner['img']); ?>" alt="<?php echo esc_attr($partner['name']); ?>" loading="lazy" width="300" height="120"/>
            <span class="logo-name"><?php echo esc_html($partner['name']); ?></span>
            <?php if ($partner['role'] !== '') { ?>
                <span class="logo-role"><?php echo esc_html($partner['role']); ?></span>
            <?php } ?>
        </div>
    <?php } ?>
</div>
