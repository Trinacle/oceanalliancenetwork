<?php
/**
 * Template Name: About
 * The About page: mission and pillars, the five focus areas, the fiscal
 * sponsor, and the Strategic Advisors.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="page-hero-video" aria-hidden="true">
        <iframe src="https://www.youtube-nocookie.com/embed/tADnCEpbPI8?autoplay=1&mute=1&start=3860&loop=1&playlist=tADnCEpbPI8&controls=0&showinfo=0&modestbranding=1&rel=0&iv_load_policy=3&playsinline=1&disablekb=1" title="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
    <div class="page-hero-blocker" aria-hidden="true"></div>
    <div class="page-hero-overlay" aria-hidden="true"></div>
    <div class="container narrow center">
        <span class="eyebrow reveal">About us</span>
        <h1 class="reveal">We are <em>one ocean</em>, one people.</h1>
        <p class="lead reveal">Ocean Alliance Network brings people, ideas, and resources together to protect our waters, celebrate Indigenous cultures, and create opportunities for the next generation.</p>
    </div>
</section>

<!-- OUR MISSION and the three pillars (approved homepage copy) -->
<section id="mission" class="section depth-sunlight">
    <div class="container narrow">
        <span class="eyebrow reveal">Our mission</span>
        <h2 class="mission-statement reveal">To unite leaders to advance sustainable economic growth, protect water and oceans, honor Indigenous ancestors and living cultures, and empower future leaders through collaboration, education, innovation, and storytelling.</h2>
        <ul class="pillar-chips reveal">
            <li>Sustainable Development</li>
            <li>Career Pathways</li>
            <li>Community Impact</li>
        </ul>
    </div>
</section>

<!-- OUR FOCUS AREAS: the five rows Kevin approved earlier -->
<section id="focus" class="section depth-sunlight" style="padding-top:0">
    <div class="container">
        <span class="eyebrow reveal">Our focus areas</span>
    </div>

    <?php
    $focus = array(
        array(
            'img'    => 'focus-protect-oceans.jpg',
            'num'    => '01',
            'tag'    => 'Protect Oceans',
            'title'  => 'Protect Oceans. Empower Students. Create Lasting Impact.',
            'text'   => 'OAN supports partnerships and programs that protect local waterways and advance healthier coastal ecosystems.',
            'points' => array(
                'Protecting water quality in coastal and urban waterways',
                'Reducing TMDL pollutants, including copper-based boat paint contamination',
                'Reducing plastic pollution and marine debris',
                'Reducing impacts of DDT on Southern California coastline',
                'Supporting innovative technologies that improve ocean and watershed health',
            ),
        ),
        array(
            'img'    => 'focus-ocean-innovation.jpg',
            'num'    => '02',
            'tag'    => 'Ocean Innovation',
            'title'  => 'Advancing solutions for a sustainable Blue Economy',
            'text'   => 'OAN helps connect innovators, investors, researchers, and community leaders to advance practical solutions for ocean conservation.',
            'points' => array(
                'Advancing AI and emerging technologies to prevent whale strikes',
                'Supporting clean marine transportation and sustainable ocean industries',
                'Showcasing solutions that strengthen the Blue Economy',
            ),
        ),
        array(
            'img'    => 'focus-youth-leadership.jpg',
            'num'    => '03',
            'tag'    => 'Empower Students',
            'title'  => 'Youth Leadership & Workforce Development',
            'text'   => 'OAN empowers students through environmental education, storytelling, mentorship, and hands-on career experiences.',
            'points' => array(
                'Environmental leadership and storytelling programs',
                'Career pathways in sustainability, media, science, and technology',
                'Student access to industry leaders, mentors, and real-world opportunities',
            ),
        ),
        array(
            'img'    => 'focus-community.jpg',
            'num'    => '04',
            'tag'    => 'Community Engagement',
            'title'  => 'Curated events that inspire collaboration and action',
            'text'   => 'OAN produces and supports ocean conservation events that bring together stakeholders, students, media, businesses, and local communities.',
            'points' => array(
                'Curated events that inspire collaboration and action',
                'Educational experiences that connect communities to ocean solutions',
                'Partnerships that turn awareness into measurable impact',
            ),
        ),
        array(
            'img'    => 'focus-media-division.jpg',
            'num'    => '05',
            'tag'    => 'Storytelling',
            'title'  => 'Ocean Alliance Network Media Division',
            'text'   => 'The OAN Media Division creates opportunities for emerging storytellers and young talent to cover influential events, interview industry leaders, and produce content that inspires environmental awareness and action.',
            'points' => array(
                'Media training, mentorship, and hands-on experiences',
                'LEAF Student Impact Series: Leaders of Environmental Action Films',
                'Coverage of events like Roth Capital, Billabong XXL Awards, and pro surf contests',
            ),
        ),
    );
    foreach ($focus as $i => $row) {
        $reverse = ($i % 2 === 1) ? ' focus-row--reverse' : '';
        ?>
        <div class="focus-section reveal">
            <div class="container">
                <div class="focus-row<?php echo $reverse; ?>">
                    <div class="focus-img"><img src="<?php echo esc_url($uri . '/assets/img/' . $row['img']); ?>" alt="<?php echo esc_attr($row['tag']); ?>" loading="lazy"/></div>
                    <div class="focus-content">
                        <span class="focus-tag"><span class="focus-num"><?php echo esc_html($row['num']); ?></span><?php echo esc_html($row['tag']); ?></span>
                        <h3><?php echo esc_html($row['title']); ?></h3>
                        <p><?php echo esc_html($row['text']); ?></p>
                        <ul class="focus-bullets">
                            <?php foreach ($row['points'] as $point) { ?>
                                <li><?php echo esc_html($point); ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
</section>

<!-- FISCAL SPONSOR -->
<section id="fiscal-sponsor" class="section depth-twilight">
    <div class="container">
        <div class="info-card reveal">
            <div class="info-card-body">
                <span class="eyebrow">Fiscal Sponsor &amp; Tax Information</span>
                <h2 class="section-title">Donate with full confidence.</h2>
                <p class="lead">Ocean Alliance Network is a fiscally sponsored initiative of <strong>Sustain OC Foundation</strong>, a 501(c)(3) nonprofit. Every contribution is fully tax-deductible to the extent allowed by law.</p>

                <div class="tax-grid">
                    <div class="tax-item"><span class="tax-label">Fiscal Sponsor</span><span class="tax-value">Sustain OC Foundation</span></div>
                    <div class="tax-item"><span class="tax-label">Status</span><span class="tax-value">501(c)(3) nonprofit</span></div>
                    <div class="tax-item"><span class="tax-label">Tax ID / EIN</span><span class="tax-value">27-4353381</span></div>
                </div>
                <p class="tax-note">Tax ID documentation is provided to donors upon gift confirmation and is available to grant-makers and institutional partners on request. <a href="<?php echo esc_url(oan_page_url('donate')); ?>">Make a donation</a></p>
            </div>
            <div class="info-card-seal">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle cx="60" cy="60" r="56" fill="none" stroke="var(--accent)" stroke-width="1" opacity=".3"/>
                    <circle cx="60" cy="60" r="44" fill="none" stroke="var(--accent)" stroke-width="1" opacity=".5"/>
                    <path d="M28 66c8 0 8-8 16-8s8 8 16 8 8-8 16-8 8 8 16 8 8-8 16-8" fill="none" stroke="var(--accent)" stroke-width="2.5" stroke-linecap="round"/>
                    <text x="60" y="48" text-anchor="middle" font-size="9" fill="var(--accent)" font-family="Inter" letter-spacing="2">501(c)(3)</text>
                    <text x="60" y="92" text-anchor="middle" font-size="7" fill="var(--ink-faint)" font-family="Inter" letter-spacing="1.5">NONPROFIT</text>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- STRATEGIC ADVISORS (single section, sand bg) -->
<section id="strategic-advisors" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Leadership</span>
            <h2 class="section-title">Strategic Advisors</h2>
            <p class="lead">Our advisors share their expertise, creativity, and connections to strengthen OAN&rsquo;s programs, expand opportunities for students, and bring new collaborators into the work.</p>
        </div>
        <div class="people-grid">
            <?php
            // Titles come from the old flyer until Ana's Canva sheet arrives.
            $advisors = array(
                'jimmy-thomas'              => array('Jimmy Thomas', 'Media Producer'),
                'alex-avant'                => array('Alex Avant', 'Creative Artist Agency'),
                'david-chokachi'            => array('David Chokachi', 'Baywatch'),
                'david-electric'            => array('David Electric', 'Steel Pulse'),
                'metta-world-peace'         => array('Metta World Peace', 'Lakers NBA Champion'),
                'nathan-banda'              => array('Nathan Banda', 'Tribal Chairman, Juaneño Band of Mission Indians, Acjachemen Nation'),
                'kevin-legrett'             => array('Kevin Legrett', 'iHeart Media President'),
                'myguymars'                 => array('MyGuyMars', 'Grammy Producer, 1500 or Nothin’'),
                'ed-begley-jr'              => array('Ed Begley, Jr.', 'Founding Celebrity LEAF Partner'),
                'charles-hambleton'         => array('Charles Hambleton', 'Associate Producer of Oscar Best Documentary “The Cove”'),
                'pierre-andre-senizergues'  => array('Pierre-André Senizergues', 'Former World Champion Skateboarder and CEO/Owner of etnies'),
            );
            $advisor_uri = $uri . '/assets/img/advisors';
            foreach ($advisors as $slug => $advisor) { ?>
                <article class="person reveal">
                    <div class="person-photo"><img src="<?php echo esc_url($advisor_uri . '/' . $slug . '.webp'); ?>" alt="<?php echo esc_attr($advisor[0]); ?>" loading="lazy"/></div>
                    <h4><?php echo esc_html($advisor[0]); ?></h4>
                    <p class="person-title"><?php echo esc_html($advisor[1]); ?></p>
                </article>
            <?php } ?>
        </div>
    </div>
</section>

<!-- ADVISOR REELS: still frames that link to Instagram. No embeds, so like and view counts never show. -->
<section id="advisor-reels" class="section white-section" style="padding-top:0">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">From Instagram</span>
            <h2 class="section-title">Advisors in their <em>own words.</em></h2>
        </div>
        <div class="reels-grid">
            <?php
            // Name and note are the captions on the reels themselves.
            $reels = array(
                'DZVLvIzBXKI' => array('name' => 'David Chokachi', 'note' => 'Strategic Advisor'),
                'DXaGLv0SPm2' => array('name' => 'Chad Penry',    'note' => 'OAN Board of Directors, Altamont Family'),
                'DXXnyqVhHbm' => array('name' => 'Jimmy Thomas',   'note' => 'Streamer'),
            );
            foreach ($reels as $reel_id => $reel) { ?>
                <a class="reel-card reveal" href="https://www.instagram.com/oceanalliancenetwork/reel/<?php echo esc_attr($reel_id); ?>/" target="_blank" rel="noopener">
                    <div class="reel-thumb">
                        <img src="<?php echo esc_url($uri); ?>/assets/img/reels/<?php echo esc_attr($reel_id); ?>.webp" alt="<?php echo esc_attr($reel['name']); ?> in an Ocean Alliance Network reel" loading="lazy" width="540" height="960"/>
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
    </div>
</section>

<!-- CTA -->
<section class="section depth-abyss">
    <div class="container narrow center">
        <div class="reveal">
            <h2 class="section-title">Help Make the Next Chapter Possible.</h2>
            <p class="lead" style="margin-bottom:32px">Your support helps OAN develop educational experiences, amplify student voices, honor Indigenous culture, and build partnerships that advance conservation.</p>
            <a href="<?php echo esc_url(oan_page_url('donate')); ?>" class="btn btn--primary">Donate today</a>
        </div>
    </div>
</section>

<?php get_footer();
