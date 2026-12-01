<?php
/**
 * Template Name: Media
 * The Media page template.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
?>

<section class="page-hero">
    <div class="page-hero-video" aria-hidden="true">
        <iframe src="https://www.youtube-nocookie.com/embed/tADnCEpbPI8?autoplay=1&mute=1&start=6195&loop=1&playlist=tADnCEpbPI8&controls=0&showinfo=0&modestbranding=1&rel=0&iv_load_policy=3&playsinline=1&disablekb=1" title="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
    <div class="page-hero-blocker" aria-hidden="true"></div>
    <div class="page-hero-overlay" aria-hidden="true"></div>
    <div class="container narrow center">
        <span class="eyebrow reveal">Media Division</span>
        <h1 class="reveal">Stories from the <em>deep blue</em>.</h1>
        <p class="lead reveal">Original films, commercials, and documentary series from the Ocean Alliance Network Media Division, bringing the ocean to audiences who may never see it.</p>
    </div>
</section>

<!-- STUDENT COMMERCIALS -->
<section id="students" class="section depth-sunlight">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Student Program</span>
            <h2 class="section-title">Student Video Commercials</h2>
            <p class="lead">A filmmaking program empowering the next generation of ocean storytellers. Students concept, shoot, and edit original commercials championing ocean conservation.</p>
        </div>
        <div class="video-grid">
            <article class="video-card reveal">
                <div class="video-thumb"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-2.jpg" alt="Student film still" loading="lazy"/><button class="film-play" aria-label="Play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></button><span class="video-duration">1:24</span></div>
                <div class="video-body"><span class="video-cat">Student Film</span><h3>Tide of Tomorrow</h3><p>A student-produced commercial on the future of our reefs.</p></div>
            </article>
            <article class="video-card reveal">
                <div class="video-thumb"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-3.jpg" alt="Student film still" loading="lazy"/><button class="film-play" aria-label="Play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></button><span class="video-duration">0:58</span></div>
                <div class="video-body"><span class="video-cat">Student Film</span><h3>Last Wave</h3><p>One surfer's call to protect the break that raised them.</p></div>
            </article>
            <article class="video-card reveal">
                <div class="video-thumb"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-5.jpg" alt="Student film still" loading="lazy"/><button class="film-play" aria-label="Play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></button><span class="video-duration">2:10</span></div>
                <div class="video-body"><span class="video-cat">Student Film</span><h3>Beneath the Surface</h3><p>A diver's perspective on a changing coastline.</p></div>
            </article>
        </div>

    </div>
</section>

<!-- GET INVOLVED AS A STUDENT: the LEAF Rocks path, in three steps -->
<section id="get-involved" class="section white-section">
    <div class="container">
        <div class="involve-grid">
            <div class="reveal">
                <span class="eyebrow">For students</span>
                <h2 class="section-title">Get involved as a student</h2>
                <p class="lead">Leaders of Environmental Action Films (LEAF) empowers young people to inspire environmental action through film, art, music, fashion, sports, and technology.</p>
                <ol class="involve-list">
                    <li class="involve-step reveal">
                        <span class="step-num">1</span>
                        <div>
                            <h4>Enter the I SEA Oceans challenge</h4>
                            <p>Make a 15 to 30 second video and post it on your own Instagram or TikTok. <a href="<?php echo esc_url(oan_page_url('leaf-rocks')); ?>#how-to-enter">How to enter</a></p>
                        </div>
                    </li>
                    <li class="involve-step reveal">
                        <span class="step-num">2</span>
                        <div>
                            <h4>Follow and tag</h4>
                            <p>Follow <a href="https://www.instagram.com/leafrocks/" target="_blank" rel="noopener">@leafrocks</a> and <a href="https://www.instagram.com/oceanalliancenetwork/" target="_blank" rel="noopener">@oceanalliancenetwork</a>.</p>
                        </div>
                    </li>
                    <li class="involve-step reveal">
                        <span class="step-num">3</span>
                        <div>
                            <h4>Send us your link</h4>
                            <p>Submit the link to your post through the entry form. <a href="<?php echo esc_url(oan_page_url('leaf-rocks')); ?>#entry-form">Go to the form</a></p>
                        </div>
                    </li>
                </ol>
            </div>
            <figure class="involve-art reveal">
                <img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-9.jpg" alt="Students at an OAN event" loading="lazy" width="640" height="480"/>
                <a href="<?php echo esc_url(oan_page_url('leaf-rocks')); ?>#entry-form" class="btn btn--primary">Enter the challenge</a>
            </figure>
        </div>
    </div>
</section>

<!-- WAVE MAKER -->
<section id="wavemaker" class="section depth-twilight">
    <div class="container wide">
        <div class="film-card reveal">
            <div class="film-body" style="order:1">
                <span class="eyebrow">Original Series</span>
                <h2 class="section-title">Wave Maker</h2>
                <p>The flagship series that started it all. Wave Maker follows the people and projects making real waves in ocean conservation, from coral restoration labs to deep-sea research vessels.</p>
                <a href="#" class="btn btn--ghost">Watch the series →</a>
            </div>
            <div class="film-media" style="order:2">
                <img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-7.jpg" alt="Wave Maker: OAN crew on the water" loading="lazy"/>
                <button class="film-play" aria-label="Play film"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z" fill="currentColor"/></svg></button>
                <div class="film-shimmer"></div>
            </div>
        </div>
    </div>
</section>

<!-- LOCAL LEGENDS -->
<section id="local-legends" class="section depth-twilight">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Featured Series</span>
            <h2 class="section-title">Local Legends</h2>
            <p class="lead">Profiles of the surfers, divers, fishers, and scientists who have made protecting the ocean their life's work.</p>
        </div>
        <div class="legends-grid">
            <article class="legend-card reveal">
                <div class="legend-img"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-11.jpg" alt="Local Legend portrait" loading="lazy"/></div>
                <h3>The Storyteller</h3><p>Documentary filmmaker, OAN Media Division</p>
            </article>
            <article class="legend-card reveal">
                <div class="legend-img"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-12.jpg" alt="Local Legend portrait" loading="lazy"/></div>
                <h3>The Host</h3><p>Local Legends Live, emcee &amp; advocate</p>
            </article>
            <article class="legend-card reveal">
                <div class="legend-img"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-13.jpg" alt="Local Legend portrait" loading="lazy"/></div>
                <h3>The Scientist</h3><p>Marine researcher &amp; field advisor</p>
            </article>
            <article class="legend-card reveal">
                <div class="legend-img"><img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-14.jpg" alt="Local Legend portrait" loading="lazy"/></div>
                <h3>The Captain</h3><p>Vessel captain &amp; ocean steward</p>
            </article>
        </div>
    </div>
</section>

<!-- CONFERENCES -->
<section id="conferences" class="section white-section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Convenings</span>
            <h2 class="section-title">Conferences &amp; Summits</h2>
            <p class="lead">Bringing scientists, policymakers, and storytellers together to align on the future of ocean protection.</p>
        </div>

        <div class="conf-banner reveal">
            <img src="<?php echo esc_url($uri); ?>/assets/img/oan-media-9.jpg" alt="Local Legends Live: OAN summit event" loading="lazy"/>
            <div class="conf-banner-overlay">
                <span class="video-cat">Recap</span>
                <h3>Local Legends Live</h3>
                <p>A flagship OAN convening that brings together advisors, ambassadors, filmmakers, and partners.</p>
            </div>
        </div>

        <div class="conf-list">
            <article class="conf-card reveal">
                <div class="conf-date"><span class="conf-year">2026</span><span class="conf-month">SPRING</span></div>
                <div class="conf-body"><span class="video-cat">Annual Summit</span><h3>Ocean Alliance Summit</h3><p>Our flagship convening of advisors, ambassadors, and partners. Keynotes, working groups, and a coastal cleanup.</p></div>
                <a href="<?php echo esc_url(oan_anchor_url('community', 'events')); ?>" class="conf-link">Highlights →</a>
            </article>
            <article class="conf-card reveal">
                <div class="conf-date"><span class="conf-year">2025</span><span class="conf-month">FALL</span></div>
                <div class="conf-body"><span class="video-cat">Conference</span><h3>Blue Economy Forum</h3><p>Bridging conservation and commerce in the maritime sector.</p></div>
                <a href="<?php echo esc_url(oan_anchor_url('community', 'events')); ?>" class="conf-link">Recap →</a>
            </article>
            <article class="conf-card reveal">
                <div class="conf-date"><span class="conf-year">2025</span><span class="conf-month">SUMMER</span></div>
                <div class="conf-body"><span class="video-cat">Summit</span><h3>Storytellers Convening</h3><p>A gathering of the Media Division's filmmakers and creators.</p></div>
                <a href="<?php echo esc_url(oan_anchor_url('community', 'events')); ?>" class="conf-link">Recap →</a>
            </article>
        </div>

        <!-- Conference photo gallery: real event photos, each opens in the lightbox -->
        <div class="section-head reveal" style="margin-top:72px;margin-bottom:32px">
            <h3 style="font-size:1.4rem;color:var(--sand-ink)">Summit &amp; Conference Gallery</h3>
        </div>
        <div class="event-gallery-grid">
            <?php
            // Event photos from the OAN media library.
            $event_photos = array('oan-media-2.jpg', 'oan-media-3.jpg', 'oan-media-5.jpg', 'oan-media-6.jpg', 'oan-media-7.jpg', 'oan-media-10.jpg', 'oan-media-11.jpg', 'oan-media-8.jpg');
            foreach ($event_photos as $event_photo) { ?>
                <button class="event-gallery-item" type="button" data-full="<?php echo esc_url($uri . '/assets/img/' . $event_photo); ?>" data-caption="OAN event" aria-label="OAN event photo (opens larger)">
                    <img src="<?php echo esc_url($uri . '/assets/img/' . $event_photo); ?>" alt="OAN event" loading="lazy"/>
                </button>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section depth-abyss">
    <div class="container narrow center">
        <div class="reveal">
            <h2 class="section-title">Fund the next story.</h2>
            <p class="lead" style="margin-bottom:32px">Your support makes original ocean filmmaking possible.</p>
            <a href="<?php echo esc_url(oan_page_url('donate')); ?>" class="btn btn--primary">Become a supporter</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
