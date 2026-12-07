<?php
/**
 * Upcoming community events, one card per event.
 * Each item in oan_events() has 'id', 'tag', 'date', 'title', 'place',
 * 'text', 'img' and 'url'. An empty 'url' shows "Details coming soon".
 * Empty until events are added. Templates skip the section while it is empty.
 *
 * @package OceanAlliance
 */

if (!defined('ABSPATH')) exit;

$events = oan_events();
if (!$events) return;
?>
<section id="upcoming-events" class="section white-section white-section--pure" aria-label="Upcoming community events">
    <div class="container">
        <div class="events-head reveal">
            <div>
                <h2 class="section-title">Upcoming community events</h2>
                <p class="lead">Join us in person. Every event is an opportunity to connect, learn, and take action.</p>
            </div>
            <?php if (!is_page('events')) { ?>
                <a class="events-all" href="<?php echo esc_url(oan_page_url('events')); ?>">See all events</a>
            <?php } ?>
        </div>
        <div class="event-cards">
            <?php foreach ($events as $event) { ?>
                <article id="<?php echo esc_attr($event['id']); ?>" class="event-card reveal">
                    <div class="event-card-media">
                        <img src="<?php echo esc_url($event['img']); ?>" alt="<?php echo esc_attr($event['title']); ?>" loading="lazy" width="600" height="300"/>
                        <span class="event-tag"><?php echo esc_html($event['tag']); ?></span>
                    </div>
                    <div class="event-card-body">
                        <p class="event-date"><?php echo esc_html($event['date']); ?></p>
                        <h3><?php echo esc_html($event['title']); ?></h3>
                        <?php if ($event['place'] !== '') { ?>
                            <p class="event-place"><?php echo esc_html($event['place']); ?></p>
                        <?php } ?>
                        <?php if ($event['text'] !== '') { ?>
                            <p class="event-text"><?php echo esc_html($event['text']); ?></p>
                        <?php } ?>
                        <?php if ($event['url'] !== '') { ?>
                            <a class="event-rsvp" href="<?php echo esc_url($event['url']); ?>">RSVP</a>
                        <?php } else { ?>
                            <span class="event-soon">Details coming soon</span>
                        <?php } ?>
                    </div>
                </article>
            <?php } ?>
        </div>
    </div>
</section>
