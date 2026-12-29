<?php
/**
 * Template Name: LEAF Rocks
 * The student challenges hub. Today it carries the first challenge,
 * I-SEA Oceans: the postcard front and back, the poster as text, how to
 * enter, the details from the flyer, a photo gallery, and the entry form.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();
$img = $uri . '/assets/img';

$entered = !empty($_GET['entered']);
$error   = isset($_GET['entry_error']) ? sanitize_key(wp_unslash($_GET['entry_error'])) : '';
$messages = array(
    'security'   => 'The form had expired. Please send it again.',
    'name'       => 'Please tell us your first and last name.',
    'email'      => 'Please enter a valid email address.',
    'about'      => 'Please tell us what your video is about.',
    'link'       => 'The link has to be a post on Instagram or TikTok. It should start with https://www.instagram.com or https://www.tiktok.com.',
    'permission' => 'Please confirm the video is yours and that OAN can share it.',
    'wait'       => 'We just received an entry from this connection. Please wait two minutes before the next one.',
    'save'       => 'Something went wrong saving your entry. Please try again, or email ana@oceanalliancenetwork.org.',
);

// Moments from OAN's work. Photos open in the lightbox.
$photos = array(
    array('gallery/student-certificates.webp', 'Students holding certificates at an OAN event'),
    array('gallery/roth-conference-2025.webp', 'Roth Capital Conference 2025'),
    array('gallery/awards-on-stage.webp',     'Awards on stage'),
    array('gallery/adopt-a-class-award.webp', 'Adopt-A-Class presentation'),
    array('oan-media-9.jpg',                  'Students at an OAN event'),
    array('oan-media-15.jpg',                 'Camera crew filming at a skate ramp'),
    array('oan-media-13.jpg',                 'Audience at an OAN event'),
    array('oan-media-4.jpg',                  'Award presentation at an OAN event'),
);
?>

<!-- PAGE HERO: the front of the postcard with a short intro beside it -->
<section class="page-hero page-hero--compact contest-hero">
    <div class="container">
        <div class="contest-hero-grid">
            <button class="event-gallery-item zoomable contest-art reveal" type="button"
                    data-full="<?php echo esc_url($img); ?>/programs/i-sea-oceans-poster.webp"
                    data-caption="I-SEA Oceans! Student Contest. The front of the postcard."
                    aria-label="Open the I-SEA Oceans postcard front, larger">
                <img src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-poster.webp" alt="I-SEA Oceans! Student Contest. Surf and social media challenge. Make Waves. Win Big. Create a fun 15 to 30 second video inspired by surf culture, ocean protection and why the ocean matters to you. Enter to win I-SEA sunglasses, YETI prizes, recognition and more." width="1103" height="1426" fetchpriority="high"/>
                <span class="zoom-hint" aria-hidden="true">Click to enlarge</span>
            </button>
            <div class="contest-hero-copy reveal">
                <span class="eyebrow">LEAF Rocks · Student Challenges</span>
                <h1>I-SEA Oceans! <em>Student Contest</em></h1>
                <p class="lead">Surf &amp; Social Media Challenge</p>
                <p class="contest-tagline">Make Waves. Win Big.</p>
                <div class="hero-cta">
                    <a href="#entry-form" class="btn btn--primary">Enter the challenge</a>
                    <a href="#how-to-enter" class="btn btn--ghost">How to enter</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- THE BACK OF THE POSTCARD: the flyer, and the same words as text -->
<section id="about" class="section white-section">
    <div class="container">
        <div class="postcard-split">
            <div class="reveal">
                <span class="postcard-side">The back of the postcard</span>
                <button class="event-gallery-item zoomable" type="button"
                        data-full="<?php echo esc_url($img); ?>/programs/i-sea-oceans-flyer.webp"
                        data-caption="I-SEA Oceans Student Video Challenge. The back of the postcard."
                        aria-label="Open the I-SEA Oceans postcard back, larger">
                    <img src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-flyer.webp" alt="I-SEA Oceans student video challenge flyer. Empower students 4 oceans, follow tag and share, purchase the I-SEA Oceans cap." loading="lazy" width="1200" height="1679"/>
                    <span class="zoom-hint" aria-hidden="true">Click to enlarge</span>
                </button>
            </div>
            <div class="center">
                <span class="eyebrow reveal">I-SEA Oceans! Student Contest</span>
                <h2 class="section-title reveal">Make Waves. <em>Win Big.</em></h2>
                <p class="lead reveal">Create a fun 15-30 second video inspired by surf culture, ocean protection and why the ocean matters to you.</p>
                <p class="lead reveal">Enter to win: I-SEA sunglasses, YETI prizes, recognition and more!</p>
                <ul class="tag-chips reveal">
                    <li>For students</li>
                    <li>Surf culture</li>
                    <li>Ocean protection</li>
                    <li>Creativity</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/promo-videos'); ?>

<!-- HOW TO ENTER: three steps -->
<section id="how-to-enter" class="section depth-sunlight">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">How to enter</span>
            <h2 class="section-title">Three steps and you are in.</h2>
        </div>
        <ol class="steps-grid">
            <li class="step-card reveal">
                <span class="step-num">1</span>
                <h3>Make your video</h3>
                <p>15 to 30 seconds. Inspired by surf culture, ocean protection and why the ocean matters to you.</p>
            </li>
            <li class="step-card reveal">
                <span class="step-num">2</span>
                <h3>Post it on your own Instagram or TikTok</h3>
                <p>Upload your video and tag <a href="https://www.instagram.com/iseasunglasses/" target="_blank" rel="noopener">@iseasunglasses</a> and <a href="https://www.instagram.com/oceanalliancenetwork/" target="_blank" rel="noopener">@oceanalliancenetwork</a>. Follow @oceanalliancenetwork and <a href="https://www.instagram.com/leafrocks/" target="_blank" rel="noopener">@leafrocks</a>.</p>
            </li>
            <li class="step-card reveal">
                <span class="step-num">3</span>
                <h3>Send us the link</h3>
                <p>Fill in the form below with the link to your post. That is your entry.</p>
                <a href="#entry-form" class="btn-mini">Go to the form</a>
            </li>
        </ol>
    </div>
</section>

<!-- THE DETAILS: from the challenge flyer -->
<section id="details" class="section depth-sunlight" style="padding-top:0">
    <div class="container">
        <div class="detail-grid">
            <article class="detail-card reveal">
                <span class="eyebrow">Who can enter</span>
                <h3>For students of any age</h3>
                <p>The challenge is not limited to high school age.</p>
            </article>
            <article class="detail-card reveal">
                <span class="eyebrow">Winners</span>
                <h3>Showcased at the Trestles Pro</h3>
                <p>Winners will be showcased at the 2027 I-SEA Trestles Pro WSL Community Event!</p>
            </article>
            <article class="detail-card detail-card--hat reveal">
                <img src="<?php echo esc_url($img); ?>/programs/i-sea-oceans-hat.webp" alt="I-SEA Oceans cap" loading="lazy" width="900" height="894"/>
                <div>
                    <span class="eyebrow">I-SEA Oceans Cap $50</span>
                    <p>100% supports the LEAF video challenge series.</p>
                    <a href="<?php echo esc_url(oan_link('isea')); ?>" target="_blank" rel="noopener" class="btn btn--ghost">To order visit iseasunglasses.com</a>
                </div>
            </article>
            <article class="detail-card reveal">
                <span class="eyebrow">Donate or Brand Sponsorship</span>
                <p>Make a donation, contribute in-kind student prizes, or become a brand sponsor. Help young storytellers turn creativity into ocean action.</p>
                <p class="detail-contact">Lily Konstanznig · OAN Sponsorship Director<br/><a href="<?php echo esc_url(oan_link('sponsor')); ?>">lily@oceanalliancenetwork.org</a></p>
                <div class="hero-cta">
                    <a href="<?php echo esc_url(oan_link('leaf')); ?>" target="_blank" rel="noopener" class="btn btn--primary">Support LEAF</a>
                    <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>" class="btn btn--ghost">Become a Brand Sponsor</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ============================================
     LEAF IMPACT STORYTELLING: students using film
     ============================================ -->
<section id="leaf-films" class="section leaf-film" aria-label="LEAF Impact Storytelling">
    <div class="leaf-film-bg" style="background-image:url('<?php echo esc_url($img); ?>/leaf-film/film-background.webp');" aria-hidden="true"></div>
    <div class="container">
        <div class="leaf-film-head reveal">
            <img class="leaf-film-logo" src="<?php echo esc_url($img); ?>/programs/leaf-logo.webp" alt="L.E.A.F.: Leaders of Environmental Action Films" loading="lazy" width="64" height="63"/>
            <span class="eyebrow">LEAF Impact Storytelling</span>
            <h2 class="section-title">Students using film to bring awareness</h2>
            <p class="lead">Leaders of Environmental Action Films (LEAF) empowers young people to inspire environmental action through film, art, music, fashion, sports, and technology.</p>
        </div>
        <div class="leaf-film-cta reveal">
            <a class="leaf-film-btn" href="https://youtu.be/lt-kQPcQzS0" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                What is LEAF &amp; Past Winners
            </a>
        </div>
        <div class="leaf-cards">
            <?php foreach (oan_leaf_references() as $tile) { ?>
                <a class="leaf-card reveal" href="<?php echo esc_url($tile['href']); ?>" style="--pos:<?php echo esc_attr($tile['pos']); ?>">
                    <img src="<?php echo esc_url($tile['img']); ?>" alt="" loading="lazy" width="800" height="533"/>
                    <span class="leaf-card-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                    <span class="leaf-card-body">
                        <span class="leaf-card-tag"><?php echo esc_html($tile['title']); ?></span>
                        <span class="leaf-card-title"><?php echo esc_html($tile['title']); ?></span>
                        <span class="leaf-card-text"><?php echo esc_html($tile['text']); ?></span>
                    </span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<!-- LEAF VOICES OF SUPPORTERS -->
<?php get_template_part('template-parts/testimonials'); ?>

<!-- GALLERY: moments from OAN's work. Photos open in the lightbox. -->
<section id="gallery" class="section white-section">
    <div class="container">
        <div class="section-head center reveal">
            <span class="eyebrow">Our work in action</span>
            <h2 class="section-title">The people. The partnerships. <em>The possibilities.</em></h2>
            <p class="lead">Explore moments from OAN&rsquo;s work and LEAF&rsquo;s history of student storytelling, from creative challenges and industry experiences to cultural celebrations and community gatherings.</p>
        </div>
        <div class="event-gallery-grid">
            <?php foreach ($photos as $photo) { ?>
                <button class="event-gallery-item" type="button" data-full="<?php echo esc_url($img . '/' . $photo[0]); ?>" data-caption="<?php echo esc_attr($photo[1]); ?>" aria-label="<?php echo esc_attr($photo[1]); ?> (opens larger)">
                    <img src="<?php echo esc_url($img . '/' . $photo[0]); ?>" alt="<?php echo esc_attr($photo[1]); ?>" loading="lazy"/>
                </button>
            <?php } ?>
        </div>
    </div>
</section>

<!-- ENTRY FORM: on plain white -->
<section id="entry-form" class="section white-section white-section--pure">
    <div class="container">
        <div class="entry-grid">
            <div class="entry-intro reveal">
                <span class="eyebrow">Enter now</span>
                <h2 class="section-title">Enter the I SEA Oceans challenge</h2>
                <ul class="check-list">
                    <li>15 to 30 seconds long</li>
                    <li>Posted on your own Instagram or TikTok</li>
                    <li>For students of any age</li>
                </ul>
            </div>

            <div class="contact-form-wrap reveal">
                <div id="entry-status" class="entry-status"<?php if ($entered || $error) echo ' data-shown="1"'; ?>>
                    <?php if ($entered) { ?>
                        <div class="contact-success">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
                            <h3>Thank you. Your entry is in.</h3>
                            <p>Tagged, posted and submitted. We will take it from here.</p>
                        </div>
                    <?php } elseif ($error !== '') { ?>
                        <div class="contact-error"><?php echo esc_html(isset($messages[$error]) ? $messages[$error] : $messages['save']); ?></div>
                    <?php } ?>
                </div>

                <?php if (!$entered) { ?>
                <form id="entry-form-tag" class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('oan_entry_form', 'oan_entry_nonce'); ?>
                    <input type="hidden" name="action" value="oan_entry" />
                    <!-- Honeypot: hidden off-screen, skipped by keyboards, filled in by bots -->
                    <div class="hp-wrap" aria-hidden="true">
                        <label for="oan_website">Website</label>
                        <input type="text" id="oan_website" name="oan_website" tabindex="-1" autocomplete="off" />
                    </div>
                    <div class="form-cols">
                        <div class="form-row">
                            <label for="entry-first">First name *</label>
                            <input type="text" id="entry-first" name="entry_first" required autocomplete="given-name" />
                        </div>
                        <div class="form-row">
                            <label for="entry-last">Last name *</label>
                            <input type="text" id="entry-last" name="entry_last" required autocomplete="family-name" />
                        </div>
                    </div>
                    <div class="form-row">
                        <label for="entry-email">Email *</label>
                        <input type="email" id="entry-email" name="entry_email" required autocomplete="email" />
                    </div>
                    <div class="form-row">
                        <label for="entry-about">What is your video about? *</label>
                        <textarea id="entry-about" name="entry_about" rows="4" required placeholder="Tell us in a line or two."></textarea>
                    </div>
                    <div class="form-row">
                        <label for="entry-link">Link to your post *</label>
                        <input type="url" id="entry-link" name="entry_link" required placeholder="https://www.instagram.com/reel/..." inputmode="url" />
                        <span class="form-hint">Paste the link to your Instagram or TikTok post.</span>
                    </div>
                    <div class="form-row form-row--check">
                        <label><input type="checkbox" id="entry-permission" name="entry_permission" value="1" required /> I made this video, and OAN can share it.</label>
                    </div>
                    <button type="submit" class="btn btn--primary">Submit your entry</button>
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
  var ok = q.get('entered'), err = q.get('entry_error');
  if (!ok && !err) return;
  var box = document.getElementById('entry-status');
  if (!box || box.getAttribute('data-shown')) return;
  var MSG = <?php echo wp_json_encode($messages); ?>;
  var form = document.getElementById('entry-form-tag');
  box.className = 'entry-status ' + (ok ? 'is-ok' : 'is-error');
  box.textContent = ok ? 'Thank you. Your entry is in.' : (MSG[err] || MSG.save);
  if (ok && form) form.hidden = true;
  box.setAttribute('data-shown', '1');
  box.scrollIntoView({ block: 'center' });
  if (window.history && history.replaceState) history.replaceState(null, '', window.location.pathname + '#entry-form');
})();
</script>

<?php get_footer();
