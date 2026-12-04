<?php
/**
 * The homepage, built from the approved homepage doc and laid out with
 * the sections from the client's demo (2026-12-04).
 * Order: hero, promo videos, Our Mission with the pillars and the
 * innovation banner, Our Priorities, Road Map to 2028, Honor the Wisdom,
 * OAN Signature Events, Voices of Supporters, LEAF Impact Storytelling,
 * Upcoming events, Our Work in Action, the join block, Our Partners,
 * Our Team, Our Advisors, the donate block. The footer follows.
 *
 * @package OceanAlliance
 */

get_header();

$uri = get_template_directory_uri();
$img = $uri . '/assets/img';
$challenge = oan_page_url('leaf-rocks') . '#entry-form';
$leaf_page = oan_page_url('leaf-rocks');
$photos = oan_event_photos();
?>

<!-- ============================================
     HERO: the contest is the first thing people see
     ============================================ -->
<section id="hero">
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-yt-wrapper">
            <iframe
                src="https://www.youtube-nocookie.com/embed/tADnCEpbPI8?autoplay=1&mute=1&start=3319&loop=1&playlist=tADnCEpbPI8&controls=0&showinfo=0&modestbranding=1&rel=0&iv_load_policy=3&playsinline=1&disablekb=1"
                title=""
                frameborder="0"
                allow="autoplay; encrypted-media"
                allowfullscreen></iframe>
        </div>
        <div class="hero-yt-blocker"></div>
    </div>

    <div class="hero-content reveal">
        <span class="eyebrow">Ocean Alliance Network</span>
        <h1 class="hero-title">Our Oceans. Our Planet.<br/><em>Our Future!</em></h1>
        <p class="hero-sub">Ocean Alliance Network unites leaders to build sustainable communities, protect waterways and oceans, and empower future leaders.</p>
        <div class="hero-cta">
            <a href="<?php echo esc_url(oan_link('donate_general')); ?>" target="_blank" rel="noopener" class="btn btn--primary">Donate Today!</a>
            <a href="<?php echo esc_url($leaf_page); ?>" class="hero-enter">
                <img src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-poster.webp" alt="" width="96" height="124"/>
                <span class="hero-enter-kicker">Enter to Win</span>
                <span class="hero-enter-name">I SEA Oceans</span>
            </a>
            <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--ghost">Become a Brand Sponsor</a>
        </div>
    </div>

    <a href="#mission" class="scroll-cue" aria-label="<?php esc_attr_e('Scroll down', 'ocean-alliance'); ?>">
        <span class="mouse"><span class="wheel"></span></span>
        <span class="scroll-cue-text">SCROLL TO EXPLORE</span>
    </a>
</section>

<!-- Influencer shoutout videos, in a row right under the hero. Hidden until Ana's videos are added. -->
<?php get_template_part('template-parts/promo-videos'); ?>

<!-- ============================================
     OUR MISSION, the three pillars, and the innovation banner
     ============================================ -->
<section id="mission" class="section white-section">
    <div class="container">
        <div class="container narrow center" style="padding:0;margin-bottom:64px">
            <span class="eyebrow reveal">Our mission</span>
            <h2 class="mission-statement reveal">To unite leaders to advance sustainable economic growth, protect water and oceans, honor Indigenous ancestors and living cultures, and empower future leaders through collaboration, education, innovation, and storytelling.</h2>
        </div>
        <div class="pillar-grid">
            <?php foreach (oan_pillars() as $pillar) { ?>
                <article class="pillar reveal">
                    <div class="pillar-head">
                        <span class="card-num"><?php echo esc_html($pillar['num']); ?></span>
                        <h3><?php echo esc_html($pillar['name']); ?></h3>
                    </div>
                    <p class="pillar-tag"><?php echo esc_html($pillar['tagline']); ?></p>
                    <p class="pillar-text"><?php echo esc_html($pillar['text']); ?></p>
                </article>
            <?php } ?>
        </div>

        <!-- INNOVATION FOR A SUSTAINABLE DEVELOPMENT -->
        <div class="innovation reveal">
            <div class="innovation-bg" style="background-image:url('<?php echo esc_url($img); ?>/focus-ocean-innovation.jpg');" aria-hidden="true"></div>
            <span class="eyebrow">Sustainable Development</span>
            <h3 class="innovation-title">Innovation for a sustainable development</h3>
            <p class="innovation-lead">We don&rsquo;t just study the problem. We build the solutions. Our network connects innovation solutions to meet the needs for sustainable development.</p>
            <div class="innovation-grid">
                <?php foreach (oan_innovation_focus() as $focus) { ?>
                    <article class="innovation-card">
                        <h4><?php echo esc_html($focus['title']); ?></h4>
                        <?php foreach ($focus['lines'] as $line) { ?>
                            <p><?php echo esc_html($line); ?></p>
                        <?php } ?>
                    </article>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     OUR PRIORITIES
     ============================================ -->
<section id="priorities" class="section depth-sunlight">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Our priorities</span>
        </div>
        <div class="card-grid card-grid--2">
            <article class="glass-card reveal">
                <h3>Build partnerships that create lasting impact.</h3>
                <p>Bring together business, education, nonprofit, Indigenous, and community leaders to develop conservation initiatives, expand opportunities for young people, and strengthen communities.</p>
            </article>
            <article class="glass-card reveal">
                <h3>Connect innovation with the needs of our communities and planet.</h3>
                <p>Connect practical solutions, expertise, and resources with sustainable development needs, from local waterways to global ocean challenges. Support nonprofit partners, research, and initiatives that advance conservation and the United Nations Sustainable Development Goals.</p>
            </article>
        </div>
    </div>
</section>

<!-- ============================================
     OUR INITIATIVES: Road Map to 2028
     ============================================ -->
<section id="initiatives" class="section white-section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Our initiatives</span>
            <h2 class="section-title">Road Map to 2028</h2>
            <p class="lead">Choose where you want to make a difference.</p>
            <p class="lead">Help a classroom discover its connection to the ocean. Give a young storyteller an opportunity to be heard. Bring a community together to turn shared purpose into action.</p>
        </div>

        <!-- ADOPT-A-CLASS -->
        <article class="initiative-card reveal">
            <div class="initiative-card-media initiative-card-media--contain">
                <img src="<?php echo esc_url($img); ?>/programs/adopt-a-class-card.webp" alt="Adopt a Class: Waterways to Ocean Program" loading="lazy" width="1400" height="788"/>
            </div>
            <div class="initiative-card-body">
                <span class="eyebrow">Current Initiative</span>
                <h3>Adopt a Class: Waterways to Ocean Program</h3>
                <p class="initiative-tag">Protecting our waterways, ocean, and future generations.</p>
                <p>Sponsor a classroom and connect students directly to ocean conservation. Your support funds field trips, hands-on equipment, and curriculum that brings the ocean into their education, in partnership with Ocean Alliance Network, the USC Wrigley Institute for Environment and Sustainability, the Juaneño Band of Mission Indians, Acjachemen Nation, and the Metropolitan Water District of Southern California.</p>
                <a href="<?php echo esc_url(oan_link('adopt')); ?>" target="_blank" rel="noopener" class="btn btn--primary">Sponsor a Class</a>
            </div>
        </article>

        <!-- LEAF and the current challenge -->
        <article class="initiative-card initiative-card--navy reveal">
            <div class="initiative-card-body">
                <img class="initiative-float" src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-poster.webp" alt="I-SEA Oceans! Student Contest postcard. Make Waves. Win Big." loading="lazy" width="150" height="194"/>
                <div class="initiative-brand">
                    <img src="<?php echo esc_url($img); ?>/programs/leaf-logo.webp" alt="L.E.A.F.: Leaders of Environmental Action Films" loading="lazy" width="44" height="44"/>
                    <div>
                        <span class="eyebrow">LEAF Impact Storytelling</span>
                        <p class="initiative-brand-name">L.E.A.F.: Leaders of Environmental Action Films</p>
                    </div>
                </div>
                <p class="initiative-intro">LEAF empowers students to become environmental storytellers. They use film, photography, and social media to document the ocean&rsquo;s challenges and inspire real-world action.</p>

                <span class="initiative-label">Current Challenge</span>
                <div class="challenge-row">
                    <a class="challenge-badge" href="<?php echo esc_url($challenge); ?>" aria-label="Enter the I SEA Oceans challenge"><img src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-poster.webp" alt="" loading="lazy" width="64" height="64"/></a>
                    <div>
                        <span class="challenge-pill">Student Contest &middot; February 2027</span>
                        <h4>I-SEA Oceans Student Contest</h4>
                        <p class="challenge-slogan">Make Waves. Win Big.</p>
                    </div>
                </div>
                <p class="challenge-line">Surf &amp; Social Media Challenge</p>
                <p class="challenge-text">Create a fun 15 to 30 second video inspired by surf culture, ocean protection and why the ocean matters to you. Enter to win I-SEA sunglasses, YETI prizes, recognition and more!</p>
                <ul class="tag-row">
                    <li>For students</li>
                    <li>Surf culture</li>
                    <li>Ocean protection</li>
                    <li>Creativity</li>
                </ul>
                <div class="btn-row">
                    <a href="<?php echo esc_url($challenge); ?>" class="btn btn--primary">Enter to Win</a>
                    <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--ghost">Sponsor the Challenge</a>
                </div>
                <a class="btn-mini" href="<?php echo esc_url($leaf_page); ?>">See full challenge details</a>
            </div>
        </article>

        <!-- COMMUNITY EVENTS -->
        <article class="initiative-card reveal">
            <div class="initiative-card-media initiative-card-media--logos">
                <img src="<?php echo esc_url($img); ?>/programs/local-legends-luau-logo.webp" alt="Local Legends Luau" loading="lazy" width="700" height="700"/>
                <img src="<?php echo esc_url($img); ?>/programs/ocean-vibes-luau-logo.webp" alt="Ocean Vibes Luau" loading="lazy" width="700" height="700"/>
            </div>
            <div class="initiative-card-body">
                <span class="eyebrow">Community Events</span>
                <h3>Community Events: Road Map to 2028</h3>
                <p class="initiative-tag">Bring people together. Turn connections into action.</p>
                <p>OAN connects community leaders, brands, educators, artists, athletes, and supporters through gatherings that celebrate culture, advance conservation, and create opportunities for young people.</p>
                <p>Our Road Map to 2028 brings these efforts together in the lead-up to the 2028 Olympic Games and beyond.</p>
                <ul class="dot-list">
                    <li><strong>Local Legends Luau</strong><br/>Celebrating the people whose contributions to ocean conservation, Indigenous culture, surf and skate communities, and local leadership inspire others to act.</li>
                    <li><strong>Community Gatherings &amp; Student Showcases</strong><br/>Creating opportunities to share student work, recognize changemakers, connect potential partners, and build support for education and conservation.</li>
                </ul>
                <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--primary">Sponsor an Event</a>
            </div>
        </article>
    </div>
</section>

<!-- ============================================
     HONOR THE WISDOM. EMPOWER THE FUTURE.
     ============================================ -->
<section id="honor" class="section sec-photo" style="background-image:url('<?php echo esc_url($img); ?>/ocean-turtle.webp');">
    <div class="container narrow center">
        <h2 class="section-title reveal">Honor the Wisdom. <em>Empower the Future.</em></h2>
        <p class="lead reveal">Protecting our land, water, and oceans means honoring the Indigenous ancestors who cared for them for generations, and respecting the knowledge and leadership of Indigenous communities today.</p>
        <p class="lead reveal">It also means giving young people opportunities to learn, create, and lead.</p>
        <p class="lead reveal">OAN brings these commitments together through education, cultural storytelling, community partnerships, and experiences that help future leaders understand their connection to the world around them.</p>
        <a href="<?php echo esc_url(oan_link('leaf')); ?>" target="_blank" rel="noopener" class="btn btn--primary reveal">Help Support Future Leaders</a>
    </div>
</section>

<!-- ============================================
     OAN SIGNATURE EVENTS: the luaus and the VIP gatherings
     ============================================ -->
<section id="signature-events" class="section white-section white-section--pure">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">OAN Signature Events</span>
            <h2 class="section-title">Local Legends Luaus &amp; VIP Curated Stakeholder Events</h2>
            <p class="lead">Where ocean champions gather: beachside celebrations honoring local heroes, and intimate VIP evenings connecting the leaders shaping ocean policy and conservation.</p>
        </div>

        <div class="luau-banner reveal">
            <img class="luau-banner-bg" src="<?php echo esc_url($photos['luau'][1]['tile']); ?>" alt="" aria-hidden="true" width="800" height="450"/>
            <img class="luau-banner-logo" src="<?php echo esc_url($img); ?>/programs/local-legends-luau-logo.webp" alt="Local Legends Luau" width="700" height="700"/>
        </div>

        <div class="event-block">
            <div class="section-head reveal">
                <span class="eyebrow">Local Legends Luaus</span>
                <h3 class="event-title">Celebrating Ocean Champions in Every Community</h3>
                <p class="lead">Our Local Legends Luaus bring together students, educators, community leaders, and ocean advocates for a night of storytelling, music, and celebration. Each event honors the people doing the work: classroom teachers, Indigenous stewards, and youth activists.</p>
            </div>
            <div class="event-tiles reveal">
                <?php foreach ($photos['luau'] as $photo) { ?>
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
                <?php foreach ($photos['vip'] as $photo) { ?>
                    <button class="event-gallery-item event-gallery-item--wide" type="button" data-full="<?php echo esc_url($photo['full']); ?>" data-caption="<?php echo esc_attr($photo['cap']); ?>" aria-label="<?php echo esc_attr($photo['cap']); ?> (opens larger)">
                        <img src="<?php echo esc_url($photo['tile']); ?>" alt="<?php echo esc_attr($photo['cap']); ?>" loading="lazy" width="800" height="450"/>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<!-- Quotes from supporters. Hidden until real quotes are added. -->
<?php get_template_part('template-parts/testimonials'); ?>

<!-- ============================================
     LEAF IMPACT STORYTELLING
     ============================================ -->
<section id="leaf-films" class="section sec-photo" style="background-image:url('<?php echo esc_url($img); ?>/oan-media-15.jpg');">
    <div class="container">
        <div class="leaf-head">
            <div class="reveal">
                <img class="leaf-logo" src="<?php echo esc_url($img); ?>/programs/leaf-logo.webp" alt="L.E.A.F.: Leaders of Environmental Action Films" loading="lazy" width="64" height="63"/>
                <span class="eyebrow">LEAF Impact Storytelling</span>
                <h2 class="section-title">Students using film to bring awareness</h2>
                <p class="lead">Leaders of Environmental Action Films (LEAF) empowers young people to inspire environmental action through film, art, music, fashion, sports, and technology.</p>
                <p class="lead">Through creative challenges, mentorship, screenings, and recognition, students develop their talents, share their perspectives, and connect with opportunities in creative industries.</p>
            </div>
            <div class="leaf-video reveal">
                <iframe src="https://www.youtube-nocookie.com/embed/lt-kQPcQzS0?rel=0" title="What Is LEAF?" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
        <div class="leaf-cards">
            <?php foreach (oan_leaf_cards() as $card) { ?>
                <a class="leaf-card reveal" href="<?php echo esc_url($card['href']); ?>">
                    <img src="<?php echo esc_url($card['img']); ?>" alt="" loading="lazy" width="800" height="533"/>
                    <span class="leaf-card-body">
                        <span class="leaf-card-tag"><?php echo esc_html($card['tag']); ?></span>
                        <span class="leaf-card-title"><?php echo esc_html($card['title']); ?></span>
                        <span class="leaf-card-text"><?php echo esc_html($card['text']); ?></span>
                    </span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Upcoming community events. Hidden until real events are added. -->
<?php get_template_part('template-parts/events'); ?>

<!-- ============================================
     OUR WORK IN ACTION
     ============================================ -->
<section id="work-in-action" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our work in action</span>
            <h2 class="section-title">The people. The partnerships. <em>The possibilities.</em></h2>
            <p class="lead">Explore moments from OAN&rsquo;s work and LEAF&rsquo;s history of student storytelling, from creative challenges and industry experiences to cultural celebrations and community gatherings.</p>
        </div>

        <?php
        // Four caption groups from the approved doc. Photos open in the lightbox.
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

<!-- ============================================
     READY TO JOIN THE ALLIANCE?
     ============================================ -->
<section id="join" class="section white-section white-section--pure">
    <div class="container">
        <div class="join-grid">
            <div class="reveal">
                <h2 class="section-title">Ready to join the alliance?</h2>
                <p class="lead">Whether you&rsquo;re a student, researcher, community organizer, or partner organization, there&rsquo;s a place for you in this network.</p>
                <a href="<?php echo esc_url(oan_page_url('contact')); ?>" class="btn btn--primary">Join the Network</a>
            </div>
            <div class="join-media reveal">
                <img src="<?php echo esc_url($img); ?>/oan-media-6.jpg" alt="Students with a camera at an OAN event" loading="lazy" width="1200" height="800"/>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     OUR PARTNERS
     ============================================ -->
<section id="partners" class="section depth-sunlight">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our partners</span>
            <h2 class="section-title">Shared purpose. <em>Greater impact.</em></h2>
            <p class="lead">Our partners bring knowledge, creativity, relationships, and resources to a common goal: healthier waters, thriving communities, and opportunities for future leaders.</p>
        </div>
        <?php get_template_part('template-parts/partners'); ?>
        <p class="center" style="margin-top:48px"><a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--ghost reveal">Explore a Partnership</a></p>
    </div>
</section>

<!-- ============================================
     OUR TEAM
     ============================================ -->
<section id="team" class="section white-section white-section--pure">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our Team</span>
            <h2 class="section-title">The people behind the mission</h2>
            <p class="lead">Passionate leaders dedicated to protecting our oceans and empowering the next generation.</p>
        </div>
        <div class="team-grid">
            <?php foreach (oan_team() as $member) { ?>
                <article class="team-card reveal">
                    <?php if ($member['img']) { ?>
                        <div class="team-photo"><img src="<?php echo esc_url($member['img']); ?>" alt="<?php echo esc_attr($member['name']); ?>" loading="lazy" width="256" height="256"/></div>
                    <?php } else { ?>
                        <div class="team-photo team-photo--monogram" role="img" aria-label="<?php echo esc_attr($member['name']); ?>"><span aria-hidden="true"><?php echo esc_html($member['initials']); ?></span></div>
                    <?php } ?>
                    <h3><?php echo esc_html($member['name']); ?></h3>
                    <p class="team-title"><?php echo esc_html($member['title']); ?></p>
                    <p class="team-bio"><?php echo esc_html($member['bio']); ?></p>
                </article>
            <?php } ?>
        </div>
    </div>
</section>

<!-- ============================================
     OUR ADVISORS, and the form to share a message of support
     ============================================ -->
<section id="advisors" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our advisors</span>
            <h2 class="section-title">Our Advisors</h2>
            <p class="lead">Experience and relationships that help move our mission forward.</p>
            <p class="lead">Our advisors share their expertise, creativity, and connections to strengthen OAN&rsquo;s programs, expand opportunities for students, and bring new collaborators into the work.</p>
        </div>
        <div class="advisor-grid advisor-grid--home">
            <?php foreach (oan_advisors() as $advisor) { ?>
                <article class="advisor-card reveal">
                    <div class="advisor-photo"><img src="<?php echo esc_url($advisor['img']); ?>" alt="<?php echo esc_attr($advisor['name']); ?>" loading="lazy" width="400" height="500"/></div>
                    <h3><?php echo esc_html($advisor['name']); ?></h3>
                    <p><?php echo esc_html($advisor['title']); ?></p>
                </article>
            <?php } ?>
        </div>

        <?php
        // Result of the share form. Read here for a fresh page, and by the
        // script below when the cache serves an older copy.
        $messages = array(
            'security' => 'The form expired. Please reload the page and try again.',
            'name'     => 'Please add your name and title.',
            'email'    => 'Please enter a valid email address.',
            'link'     => 'Please paste a link to your video (YouTube, Vimeo, Google Drive or similar).',
            'wait'     => 'Please wait a moment before sending another message.',
            'save'     => 'Sorry, the message could not be saved. Please email ana@oceanalliancenetwork.org.',
        );
        $shared = isset($_GET['shared']) ? '1' : '';
        $error  = ($shared === '' && isset($_GET['share_error'])) ? sanitize_key(wp_unslash($_GET['share_error'])) : '';
        ?>
        <div id="advisor-form" class="share-card reveal">
            <div class="share-intro">
                <span class="eyebrow">Share Your Voice</span>
                <h3>Share your message of support</h3>
                <p>Are you an advisor, partner, or champion of OAN? Submit a short video message and we&rsquo;ll feature it here.</p>
            </div>
            <div class="share-form-wrap">
                <?php if ($shared || $error !== '') { ?>
                    <div id="share-status" class="share-status <?php echo $shared ? 'is-ok' : 'is-error'; ?>" data-shown="1" role="status"><?php echo esc_html($shared ? 'Thank you. Your video is in. We will be in touch.' : (isset($messages[$error]) ? $messages[$error] : $messages['save'])); ?></div>
                <?php } else { ?>
                    <div id="share-status" class="share-status" role="status"></div>
                <?php } ?>

                <?php if (!$shared) { ?>
                <form id="share-form-tag" class="share-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('oan_message_form', 'oan_message_nonce'); ?>
                    <input type="hidden" name="action" value="oan_message" />
                    <!-- Honeypot: hidden off-screen, skipped by keyboards, filled in by bots -->
                    <div class="hp-wrap" aria-hidden="true">
                        <label for="oan-share-site">Website</label>
                        <input type="text" id="oan-share-site" name="oan_website" tabindex="-1" autocomplete="off" />
                    </div>
                    <div class="share-field">
                        <label for="share-name">Your name and title *</label>
                        <input type="text" id="share-name" name="msg_name" required autocomplete="name" />
                    </div>
                    <div class="share-field">
                        <label for="share-email">Your email address *</label>
                        <input type="email" id="share-email" name="msg_email" required autocomplete="email" />
                    </div>
                    <div class="share-field">
                        <label for="share-link">Link to your video *</label>
                        <input type="url" id="share-link" name="msg_link" required placeholder="YouTube, Vimeo, Google Drive or similar" inputmode="url" />
                    </div>
                    <button type="submit" class="btn btn--primary">Submit Your Video</button>
                </form>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
  // The thank-you also has to show when the cache serves an older copy
  // of this page, so the result is read from the address bar as well.
  var q = new URLSearchParams(window.location.search);
  var ok = q.get('shared'), err = q.get('share_error');
  if (!ok && !err) return;
  var box = document.getElementById('share-status');
  if (!box || box.getAttribute('data-shown')) return;
  var MSG = <?php echo wp_json_encode($messages); ?>;
  var form = document.getElementById('share-form-tag');
  box.className = 'share-status ' + (ok ? 'is-ok' : 'is-error');
  box.textContent = ok ? 'Thank you. Your video is in. We will be in touch.' : (MSG[err] || MSG.save);
  if (ok && form) form.hidden = true;
  box.setAttribute('data-shown', '1');
  box.scrollIntoView({ block: 'center' });
  if (window.history && history.replaceState) history.replaceState(null, '', window.location.pathname + '#advisor-form');
})();
</script>

<!-- ============================================
     DONATE BLOCK
     ============================================ -->
<section id="donate" class="section sec-photo" style="background-image:url('<?php echo esc_url($img); ?>/ocean-deep.webp');">
    <div class="container">
        <div class="section-head center reveal">
            <h2 class="section-title">Help Make the Next Chapter <em>Possible.</em></h2>
            <p class="lead">A healthier ocean. An inspired student. A stronger community.</p>
            <p class="lead">Your support helps OAN develop educational experiences, amplify student voices, honor Indigenous culture, and build partnerships that advance conservation.</p>
        </div>
        <div class="card-grid card-grid--2">
            <article class="glass-card glass-card--light reveal">
                <h3>Make a Donation</h3>
                <p>Support OAN&rsquo;s overall mission or give directly to the initiative that matters most to you.</p>
                <div class="btn-row btn-row--stack">
                    <a href="<?php echo esc_url(oan_page_url('donate')); ?>" class="btn btn--primary">Donate to OAN</a>
                    <a href="<?php echo esc_url(oan_link('adopt')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Support Adopt-A-Class</a>
                    <a href="<?php echo esc_url(oan_link('leaf')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Support LEAF</a>
                </div>
            </article>
            <article class="glass-card glass-card--light reveal">
                <h3>Become a Brand Sponsor</h3>
                <p>Connect your brand with student education, creative challenges, conservation initiatives, or community events. Opportunities include financial sponsorship, in-kind contributions, student prizes, mentorship, and event support.</p>
                <div class="btn-row btn-row--stack">
                    <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--primary">Become a Brand Sponsor</a>
                </div>
            </article>
        </div>
    </div>
</section>

<?php get_footer();
