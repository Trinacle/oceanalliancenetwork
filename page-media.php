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
<section id="students" class="section white-section">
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

<!-- PAST STUDENT & COMMUNITY INITIATIVES -->
<section id="past-initiatives" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our history</span>
            <h2 class="section-title">Past Student &amp; Community Initiatives</h2>
            <p class="lead">Explore moments from OAN&rsquo;s work and LEAF&rsquo;s history of student storytelling, from creative challenges and industry experiences to cultural celebrations and community gatherings.</p>
        </div>

        <?php
        // Four caption groups from the approved doc. Photos open in the lightbox.
        $img = $uri . '/assets/img';
        $groups = array(
            array(
                'title' => 'Student Voices',
                'text'  => 'Young filmmakers, artists, and storytellers sharing their work.',
                'photos' => array(
                    array($img . '/gallery/student-certificates.webp', 'Students holding certificates'),
                    array($img . '/oan-media-9.jpg',                  'Students at an OAN event'),
                    array($img . '/oan-media-7.jpg',                  'Student interview at an OAN event'),
                ),
            ),
            array(
                'title' => 'Learning Through Experience',
                'text'  => 'Mentorship, interviews, and opportunities to build creative skills.',
                'photos' => array(
                    array($img . '/gallery/roth-conference-2025.webp', 'Roth Capital Conference 2025'),
                    array($img . '/oan-media-15.jpg',                 'Camera crew filming at a skate ramp'),
                    array($img . '/oan-media-10.jpg',                 'Interview on the coast'),
                ),
            ),
            array(
                'title' => 'Culture &amp; Community',
                'text'  => 'Indigenous leadership, cultural celebrations, and collaboration.',
                'photos' => array(
                    array($img . '/gallery/adopt-a-class-award.webp', 'Adopt-A-Class presentation'),
                    array($img . '/gallery/awards-on-stage.webp',     'Awards on stage'),
                    array($img . '/oan-media-4.jpg',                  'Award presentation at an OAN event'),
                ),
            ),
            array(
                'title' => 'Local Legends',
                'text'  => 'Honoring people who inspire conservation and community impact.',
                'photos' => array(
                    array($img . '/oan-media-13.jpg',                 'Audience at an OAN event'),
                    array($img . '/oan-media-14.jpg',                 'Award presentation at an OAN event'),
                    array($img . '/oan-media-3.jpg',                  'Interview on stage at an OAN event'),
                ),
            ),
        );
        ?>
        <div class="gallery-groups">
            <?php foreach ($groups as $group) { ?>
                <div class="gallery-group reveal">
                    <h3><?php echo $group['title']; // one title carries a pre-escaped &amp; ?></h3>
                    <p><?php echo esc_html($group['text']); ?></p>
                    <?php foreach ($group['photos'] as $photo) { ?>
                        <button class="event-gallery-item" type="button" data-full="<?php echo esc_url($photo[0]); ?>" aria-label="<?php echo esc_attr($photo[1]); ?> (opens larger)">
                            <img src="<?php echo esc_url($photo[0]); ?>" alt="<?php echo esc_attr($photo[1]); ?>" loading="lazy"/>
                        </button>
                    <?php } ?>
                </div>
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
