<?php
/**
 * Template Name: Contact
 * A contact page with the ways to reach OAN and a working form
 * (wp_mail + nonce). The cards and the form sit on white.
 *
 * @package OceanAlliance
 */

get_header();
$uri = get_template_directory_uri();

// --- Handle form submission ---
$contact_sent = false;
$contact_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['oan_contact'])) {
    // Verify nonce
    if (!isset($_POST['oan_contact_nonce']) || !wp_verify_nonce($_POST['oan_contact_nonce'], 'oan_contact_form')) {
        $contact_error = 'Security check failed. Please refresh and try again.';
    } else {
        $name    = sanitize_text_field($_POST['contact_name'] ?? '');
        $email   = sanitize_email($_POST['contact_email'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? '');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            $contact_error = 'Please fill in your name, email, and message.';
        } elseif (!is_email($email)) {
            $contact_error = 'Please enter a valid email address.';
        } else {
            $to      = 'ana@oceanalliancenetwork.org';
            $subj    = '[OAN Contact] ' . $subject;
            $body    = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message\n";
            $headers = array(
                'Reply-To: ' . $name . ' <' . $email . '>',
                'Content-Type: text/plain; charset=UTF-8',
            );

            $sent = wp_mail($to, $subj, $body, $headers);
            if ($sent) {
                $contact_sent = true;
            } else {
                $contact_error = 'Something went wrong sending your message. Please email us directly at ana@oceanalliancenetwork.org';
            }
        }
    }
}
?>

<!-- PAGE HERO (compact, no video) -->
<section class="page-hero page-hero--compact">
    <div class="container narrow center">
        <span class="eyebrow reveal">Contact</span>
        <h1 class="reveal">Let's <em>connect.</em></h1>
        <p class="lead reveal">Questions about partnership, the ambassador program, media coverage, or just want to say hello? We'd love to hear from you.</p>
    </div>
</section>

<!-- CONTACT: ways to reach us, and the form. Both on white. -->
<section class="section white-section white-section--pure" style="padding-top:72px">
    <div class="container">
        <div class="contact-layout">
            <div class="reveal">
                <h2 class="section-title" style="font-size:clamp(1.7rem,3vw,2.4rem)">Reach out</h2>
                <p class="contact-desc">Ocean Alliance Network is a fiscally sponsored initiative of Sustain OC Foundation, a 501(c)(3) nonprofit.</p>

                <div class="contact-cards">
                    <a class="contact-card" href="mailto:ana@oceanalliancenetwork.org">
                        <span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span>
                        <div class="contact-card-body">
                            <h3>Email us</h3>
                            <p>ana@oceanalliancenetwork.org</p>
                        </div>
                    </a>

                    <a class="contact-card" href="<?php echo esc_url(oan_link('sponsor')); ?>">
                        <span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h18v10a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><path d="M8 8V6a2 2 0 012-2h4a2 2 0 012 2v2"/><path d="M3 12h18"/></svg></span>
                        <div class="contact-card-body">
                            <h3>Sponsorship</h3>
                            <p>Lily Konstanznig · OAN Sponsorship Director</p>
                            <p>lily@oceanalliancenetwork.org</p>
                        </div>
                    </a>

                    <a class="contact-card contact-card--ig" href="https://www.instagram.com/oceanalliancenetwork/" target="_blank" rel="noopener">
                        <span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></span>
                        <div class="contact-card-body">
                            <h3>Instagram</h3>
                            <p>@oceanalliancenetwork</p>
                        </div>
                    </a>

                    <a class="contact-card" href="<?php echo esc_url(oan_page_url('leaf-rocks')); ?>#entry-form">
                        <span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4h8v4a4 4 0 01-8 0z"/><path d="M8 6H5a3 3 0 003 3M16 6h3a3 3 0 01-3 3"/><path d="M12 12v4M9 20h6M10 16h4v4"/></svg></span>
                        <div class="contact-card-body">
                            <h3>Contest entries</h3>
                            <p>Enter the I SEA Oceans challenge with the form on the LEAF Rocks page.</p>
                        </div>
                    </a>

                    <div class="contact-card">
                        <span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/><path d="M9 14l2 2 4-4"/></svg></span>
                        <div class="contact-card-body">
                            <h3>Tax ID (EIN)</h3>
                            <p>27-4353381</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrap reveal">
                <?php if ($contact_sent) { ?>
                    <div class="contact-success">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-6"/></svg>
                        <h3>Message sent!</h3>
                        <p>Thanks for reaching out. We'll get back to you soon.</p>
                    </div>
                <?php } else { ?>
                    <h2 class="section-title" style="font-size:clamp(1.5rem,2.6vw,2rem);margin-bottom:24px">Send a message</h2>
                    <?php if ($contact_error) { ?>
                        <div class="contact-error"><?php echo esc_html($contact_error); ?></div>
                    <?php } ?>
                    <form method="post" class="contact-form">
                        <?php wp_nonce_field('oan_contact_form', 'oan_contact_nonce'); ?>
                        <input type="hidden" name="oan_contact" value="1" />
                        <div class="form-cols">
                            <div class="form-row">
                                <label for="contact-name">Name *</label>
                                <input type="text" id="contact-name" name="contact_name" required autocomplete="name" value="<?php echo esc_attr($_POST['contact_name'] ?? ''); ?>" />
                            </div>
                            <div class="form-row">
                                <label for="contact-email">Email *</label>
                                <input type="email" id="contact-email" name="contact_email" required autocomplete="email" value="<?php echo esc_attr($_POST['contact_email'] ?? ''); ?>" />
                            </div>
                        </div>
                        <div class="form-row">
                            <label for="contact-subject">Subject</label>
                            <input type="text" id="contact-subject" name="contact_subject" value="<?php echo esc_attr($_POST['contact_subject'] ?? ''); ?>" placeholder="Partnership, media, ambassador program..." />
                        </div>
                        <div class="form-row">
                            <label for="contact-message">Message *</label>
                            <textarea id="contact-message" name="contact_message" rows="6" required placeholder="Tell us how we can help..."><?php echo esc_textarea($_POST['contact_message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn--primary">Send message</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
