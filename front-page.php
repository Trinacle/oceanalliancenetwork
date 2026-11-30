<?php
/**
 * The homepage, built from the approved homepage doc.
 * Order: hero, promo videos, Our Mission, Our Priorities, Our Initiatives
 * (Road Map to 2028), Honor the Wisdom, Our Work in Action, Our Partners,
 * Our Advisors, the donate block. The footer follows.
 *
 * @package OceanAlliance
 */

get_header();

$uri = get_template_directory_uri();
$img = $uri . '/assets/img';
$challenge = oan_page_url('leaf-rocks') . '#entry-form';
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
        <span class="eyebrow">Collaboration. Conservation. Culture. Future.</span>
        <h1 class="hero-title">Protect our oceans.<br/>Empower our <em>future leaders.</em></h1>
        <p class="hero-sub">Ocean Alliance Network brings people, ideas, and resources together to protect our waters, celebrate Indigenous cultures, and create opportunities for the next generation.</p>
        <div class="hero-cta">
            <a href="<?php echo esc_url($challenge); ?>" class="btn btn--primary">Enter the I SEA Oceans challenge</a>
            <a href="<?php echo esc_url(oan_page_url('donate')); ?>" class="btn btn--ghost">Donate to OAN</a>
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
     OUR MISSION and the three pillars
     ============================================ -->
<section id="mission" class="section white-section">
    <div class="container">
        <div class="container narrow center" style="padding:0;margin-bottom:64px">
            <span class="eyebrow reveal">Our mission</span>
            <h2 class="mission-statement reveal">To unite leaders to advance sustainable economic growth, protect water and oceans, honor Indigenous ancestors and living cultures, and empower future leaders through collaboration, education, innovation, and storytelling.</h2>
        </div>
        <div class="card-grid card-grid--3">
            <article class="sand-card reveal">
                <span class="card-num">01</span>
                <h3>Sustainable Development</h3>
            </article>
            <article class="sand-card reveal">
                <span class="card-num">02</span>
                <h3>Career Pathways</h3>
            </article>
            <article class="sand-card reveal">
                <span class="card-num">03</span>
                <h3>Community Impact</h3>
            </article>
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
        <article class="initiative reveal">
            <div class="initiative-media">
                <img src="<?php echo esc_url($img); ?>/programs/adopt-a-class-banner.webp" alt="Adopt a Class: Waterways to Ocean program" loading="lazy" width="1600" height="534"/>
            </div>
            <div class="initiative-body">
                <span class="eyebrow">Adopt-A-Class</span>
                <h3>Adopt-A-Class: Waterways to Ocean</h3>
                <h4>Connect the classroom to the coast.</h4>
                <p>Help students understand how Indigenous history, clean drinking water, local waterways, and ocean health are connected.</p>
                <p>Developed with the Juaneño Band of Mission Indians, Acjachemen Nation, the Metropolitan Water District of Southern California, and support from USC Sea Grant, the program brings classroom learning and hands-on experiences to students in grades 3–5.</p>
                <p>Beginning in early 2027, students will explore how caring for water in their own communities helps protect our shared ocean.</p>
                <p>Your support helps bring these learning experiences to life.</p>
                <!-- Nathan K. Banda's video goes beside this description when its link arrives. -->
                <a href="<?php echo esc_url(oan_link('adopt')); ?>" target="_blank" rel="noopener" class="btn btn--primary">Support Adopt-A-Class</a>
            </div>
        </article>

        <!-- LEAF -->
        <article class="initiative initiative--reverse reveal">
            <div class="initiative-media initiative-media--video">
                <iframe src="https://www.youtube-nocookie.com/embed/lt-kQPcQzS0?rel=0" title="What Is LEAF?" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="initiative-body">
                <span class="eyebrow">LEAF</span>
                <h3>LEAF: Impact Storytelling</h3>
                <h4>Give future leaders a voice, and opportunities to use it.</h4>
                <p>Leaders of Environmental Action Films (LEAF) empowers young people to inspire environmental action through film, art, music, fashion, sports, and technology.</p>
                <p>Through creative challenges, mentorship, screenings, and recognition, students develop their talents, share their perspectives, and connect with opportunities in creative industries.</p>
                <p>Our developing challenge series includes:</p>
                <ul class="dot-list">
                    <li><strong>I-SEA Oceans:</strong> Student videos celebrating surf culture, ocean protection, and our connection to the sea.</li>
                    <li><strong>I-SEA Skate</strong> (Indigenous Student Creative Challenge): Celebrating Indigenous students&rsquo; original artwork, cultural storytelling, and creative expression through skateboarding, film, and design.</li>
                </ul>
                <p>Your support helps students create, connect, and be seen.</p>
                <div class="btn-row">
                    <a href="<?php echo esc_url($challenge); ?>" class="btn btn--primary">Enter the I SEA Oceans challenge</a>
                    <a href="<?php echo esc_url(oan_link('leaf')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">Support LEAF</a>
                    <a href="<?php echo esc_url(oan_link('leaf_video')); ?>" target="_blank" rel="noopener" class="btn-mini">Watch: What Is LEAF?</a>
                </div>
            </div>
        </article>

        <!-- COMMUNITY EVENTS -->
        <article class="initiative reveal">
            <div class="initiative-media initiative-media--logos">
                <img src="<?php echo esc_url($img); ?>/programs/local-legends-luau-logo.webp" alt="Local Legends Luau" loading="lazy" width="700" height="700"/>
                <img src="<?php echo esc_url($img); ?>/programs/ocean-vibes-luau-logo.webp" alt="Ocean Vibes Luau" loading="lazy" width="700" height="700"/>
            </div>
            <div class="initiative-body">
                <span class="eyebrow">Community Events</span>
                <h3>Community Events: Road Map to 2028</h3>
                <h4>Bring people together. Turn connections into action.</h4>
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

<!-- Lightbox overlay -->
<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Photo viewer">
    <button class="lightbox-close" id="lightbox-close" aria-label="Close">&times;</button>
    <button class="lightbox-prev" id="lightbox-prev" aria-label="Previous">&#8249;</button>
    <img class="lightbox-img" id="lightbox-img" src="" alt="" />
    <button class="lightbox-next" id="lightbox-next" aria-label="Next">&#8250;</button>
</div>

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
     OUR ADVISORS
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
    </div>
</section>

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
