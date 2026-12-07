<?php
/**
 * The footer for our theme.
 * "Bioluminescent Deep": glowing surface arc, floating bio-orbs,
 * bold CTA band, glass link columns, inline newsletter.
 * Brand line, fiscal sponsor and EIN follow the approved homepage doc.
 *
 * @package OceanAlliance
 */
?>
</main><!-- #main -->

<!-- ============================================
     FOOTER: Bioluminescent Deep
     ============================================ -->
<footer id="site-footer">
    <!-- glowing surface curve (looking up at the water from the deep) -->
    <div class="footer-surface" aria-hidden="true"></div>
    <!-- bio-luminescent floating orbs -->
    <span class="footer-orb footer-orb--1" aria-hidden="true"></span>
    <span class="footer-orb footer-orb--2" aria-hidden="true"></span>
    <span class="footer-orb footer-orb--3" aria-hidden="true"></span>
    <span class="footer-orb footer-orb--4" aria-hidden="true"></span>
    <span class="footer-orb footer-orb--5" aria-hidden="true"></span>

    <!-- Mailing list CTA: appears on every page right above the footer CTA -->
    <section id="mailing-cta" class="mailing-cta-section">
        <div class="mailing-cta-inner">
            <div class="mailing-cta-content reveal">
                <span class="mailing-eyebrow">Join the movement</span>
                <h2>Be part of the <em>next wave.</em></h2>
                <p>Ocean stories, campaign updates, and ways to help, delivered monthly.</p>
                <form class="mailing-form" onsubmit="return false;">
                    <input type="email" placeholder="Enter your email address" aria-label="Email address" required />
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <div class="footer-inner">
        <!-- CTA band: the hero moment -->
        <div class="footer-cta reveal">
            <h2>The ocean needs <em>all of us.</em></h2>
            <p>Become an ambassador, partner with us, or simply share the story. Every action protects our oceans.</p>
            <a href="<?php echo esc_url(oan_page_url('donate')); ?>" class="btn btn--primary">Dive in</a>
        </div>

        <!-- main grid -->
        <div class="footer-grid">
            <div class="footer-brand-col">
                <img class="brand-logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/Ocean-Alliance-Network-Logo-Wide-white.png" alt="<?php esc_attr_e('Ocean Alliance Network', 'ocean-alliance'); ?>" />
                <p class="footer-tag">Ocean Alliance Network</p>
                <p class="footer-tagline">Collaboration. Conservation. Culture. Future.</p>
                <p class="footer-mission">Ocean Alliance Network is a fiscally sponsored initiative of Sustain OC Foundation, a 501(c)(3) nonprofit.</p>
                <p class="footer-ein">Tax ID / EIN: 27-4353381</p>
                <div class="footer-social">
                    <a href="https://www.instagram.com/oceanalliancenetwork/" target="_blank" rel="noopener" aria-label="Instagram: @oceanalliancenetwork"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
                    <a class="footer-handle" href="https://www.instagram.com/oceanalliancenetwork/" target="_blank" rel="noopener">@oceanalliancenetwork</a>
                </div>
            </div>

            <div class="footer-col">
                <h6>Explore</h6>
                <a href="<?php echo esc_url(oan_page_url('about')); ?>">About OAN</a>
                <a href="<?php echo esc_url(oan_page_url('media')); ?>">Media Division</a>
                <a href="<?php echo esc_url(oan_page_url('community')); ?>">Community</a>
                <a href="<?php echo esc_url(oan_page_url('events')); ?>">Events</a>
                <a href="<?php echo esc_url(oan_page_url('leaf-rocks')); ?>">LEAF Rocks</a>
                <a href="<?php echo esc_url(oan_page_url('sponsors')); ?>">Partners &amp; Sponsors</a>
            </div>
            <div class="footer-col">
                <h6>Get Involved</h6>
                <a href="<?php echo esc_url(oan_anchor_url('community', 'ambassadors')); ?>">Become an Ambassador</a>
                <a href="<?php echo esc_url(oan_page_url('donate')); ?>">Donate</a>
                <a href="<?php echo esc_url(oan_page_url('contact')); ?>">Contact</a>
                <a href="<?php echo esc_url(oan_anchor_url('about', 'fiscal-sponsor')); ?>">Fiscal Sponsor &amp; Tax ID</a>
            </div>
            <div class="footer-col">
                <h6>Watch</h6>
                <a href="<?php echo esc_url(oan_anchor_url('media', 'local-legends')); ?>">Local Legends</a>
                <a href="<?php echo esc_url(oan_anchor_url('media', 'wavemaker')); ?>">Wave Maker</a>
                <a href="<?php echo esc_url(oan_anchor_url('media', 'students')); ?>">Student Films</a>
                <a href="<?php echo esc_url(oan_anchor_url('media', 'conferences')); ?>">Conferences</a>
            </div>
        </div>

        <!-- bottom row -->
        <div class="footer-bottom">
            <div>
                <p class="footer-copy">&copy; <?php echo esc_html(date_i18n('Y')); ?> Ocean Alliance Network</p>
                <div class="footer-legal-row">
                    <a href="<?php echo esc_url(oan_anchor_url('about', 'fiscal-sponsor')); ?>">Tax ID Info</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                </div>
            </div>
            <form class="footer-mini-form" onsubmit="return false;">
                <input type="email" placeholder="Join the newsletter" aria-label="Email address" required />
                <button type="submit">→</button>
            </form>
        </div>
    </div>
</footer>

<!-- Lightbox overlay (site-wide: any .event-gallery-item opens it) -->
<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Photo viewer">
    <button class="lightbox-close" id="lightbox-close" aria-label="Close">&times;</button>
    <button class="lightbox-prev" id="lightbox-prev" aria-label="Previous">&#8249;</button>
    <img class="lightbox-img" id="lightbox-img" src="" alt="" />
    <p class="lightbox-cap" id="lightbox-cap"></p>
    <button class="lightbox-next" id="lightbox-next" aria-label="Next">&#8250;</button>
</div>

<?php wp_footer(); ?>
</body>
</html>
