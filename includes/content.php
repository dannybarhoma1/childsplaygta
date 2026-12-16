<?php
/**
 * Editable website text.
 *
 * Every piece of copy on the public site is registered here with a default.
 * The owner edits it in Admin → Website text; edits are stored in the
 * `site_content` table and override the default. "Reset" in the admin
 * deletes the saved version and restores the default.
 *
 * To add new editable text: add a key below, then print it with t('key')
 * (or tp('key') for multi-line paragraphs). It appears in the admin automatically.
 */
defined('CPG') or exit;

function content_registry(): array
{
    return [
        'global' => ['label' => 'Header, buttons & footer', 'fields' => [
            'nav.programs'      => ['Menu: Programs', 'text', 'Programs'],
            'nav.about'         => ['Menu: About', 'text', 'About'],
            'nav.faq'           => ['Menu: FAQ', 'text', 'FAQ'],
            'nav.contact'       => ['Menu: Contact', 'text', 'Contact'],
            'cta.primary'       => ['Main button text (used across the site)', 'text', 'Register Now'],
            'cta.secondary'     => ['Second button text', 'text', 'View Programs'],
            'cta_band.title'    => ['Orange banner (bottom of pages): heading', 'text', 'Ready to play?'],
            'cta_band.text'     => ['Orange banner: text', 'textarea', 'Spots in every group are limited. Pick a program and save your child’s spot today.'],
            'footer.about'      => ['Footer: short description', 'textarea', 'Intro to Basketball for kids aged 3–8 with Coach Fady Youwakim. Milton and the Greater Toronto Area.'],
            'footer.area'       => ['Footer: area served', 'text', 'Milton & the Greater Toronto Area'],
            'footer.copyright'  => ['Footer: copyright name', 'text', 'Child’s Play GTA'],
            'cookie.text'       => ['Cookie banner text', 'textarea', 'We use optional analytics cookies to understand how families find us. They only load if you accept.'],
        ]],
        'home' => ['label' => 'Home page', 'fields' => [
            'home.meta_description' => ['Google description', 'textarea', 'Child’s Play GTA runs Introduction to Basketball programs for kids aged 3 to 8 in Milton and the GTA with Coach Fady Youwakim. Fun, beginner-friendly, 8-week programs.'],
            'home.hero_badge'   => ['Hero: small badge above the headline', 'text', 'Fall registration now open'],
            'home.hero_title'   => ['Hero: headline', 'text', 'Little hoopers.'],
            'home.hero_accent'  => ['Hero: headline (orange part)', 'text', 'Big fun.'],
            'home.hero_text'    => ['Hero: paragraph', 'textarea', 'Intro to Basketball for kids aged 3–5 and 6–8 with Coach Fady. Dribbling, passing, shooting and plenty of play, in a fun, beginner-friendly program.'],
            'home.stat1_num'    => ['Stat 1: number', 'text', '3–8'],
            'home.stat1_label'  => ['Stat 1: label', 'text', 'Ages we serve'],
            'home.stat2_num'    => ['Stat 2: number', 'text', '8'],
            'home.stat2_label'  => ['Stat 2: label', 'text', 'Week program'],
            'home.stat3_num'    => ['Stat 3: number', 'text', '0'],
            'home.stat3_label'  => ['Stat 3: label', 'text', 'Experience needed'],
            'home.stat4_num'    => ['Stat 4: number', 'text', '100%'],
            'home.stat4_label'  => ['Stat 4: label', 'text', 'Fun'],
            'home.intro_eyebrow' => ['Intro: small label', 'text', 'About Child’s Play'],
            'home.intro_title'  => ['Intro: heading', 'text', 'Their first steps on the court.'],
            'home.intro_lead'   => ['Intro: large paragraph', 'textarea', 'Child’s Play GTA introduces young kids to basketball through games, movement and lots of encouragement.'],
            'home.intro_text'   => ['Intro: paragraph', 'textarea', 'Every session is planned for little ones: short activities, simple skills, and plenty of high-fives. No experience needed.'],
            'home.programs_eyebrow' => ['Programs section: small label', 'text', 'Programs'],
            'home.programs_title'   => ['Programs section: heading', 'text', 'Programs for little hoopers.'],
            'home.programs_text'    => ['Programs section: paragraph', 'textarea', 'Intro to Basketball, with separate groups for ages 3–5 and 6–8.'],
            'home.programs_link'    => ['Programs section: link text', 'text', 'See all programs and details →'],
            'home.why_eyebrow'  => ['Why us: small label', 'text', 'Why families choose us'],
            'home.why_title'    => ['Why us: heading', 'text', 'Built for little kids. Trusted by parents.'],
            'home.why1_title'   => ['Why us 1: title', 'text', 'Beginner-friendly'],
            'home.why1_text'    => ['Why us 1: text', 'textarea', 'No experience needed. Every child starts where they are and grows from there.'],
            'home.why2_title'   => ['Why us 2: title', 'text', 'Caring coaches'],
            'home.why2_text'    => ['Why us 2: text', 'textarea', 'Friendly coaches who know how to keep young kids engaged and having fun.'],
            'home.why3_title'   => ['Why us 3: title', 'text', 'Age-right activities'],
            'home.why3_text'    => ['Why us 3: text', 'textarea', 'Separate groups for ages 3–5 and 6–8, with skills broken into simple, playful steps.'],
            'home.why4_title'   => ['Why us 4: title', 'text', 'Confidence first'],
            'home.why4_text'    => ['Why us 4: text', 'textarea', 'We celebrate effort and progress, so kids keep coming back excited.'],
            'home.why5_title'   => ['Why us 5: title', 'text', 'Safe and inclusive'],
            'home.why5_text'    => ['Why us 5: text', 'textarea', 'Every child is welcome, whatever their experience or ability.'],
            'home.why6_title'   => ['Why us 6: title', 'text', 'Clear communication'],
            'home.why6_text'    => ['Why us 6: text', 'textarea', 'Schedules, changes and updates sent to parents clearly and on time.'],
            'home.steps_eyebrow' => ['How it works: small label', 'text', 'How it works'],
            'home.steps_title'  => ['How it works: heading', 'text', 'Getting started is easy.'],
            'home.step1_title'  => ['Step 1: title', 'text', 'Pick a program'],
            'home.step1_text'   => ['Step 1: text', 'textarea', 'Choose the program and session that fits your child.'],
            'home.step2_title'  => ['Step 2: title', 'text', 'Send your details'],
            'home.step2_text'   => ['Step 2: text', 'textarea', 'Fill out the registration form and the participation waiver.'],
            'home.step3_title'  => ['Step 3: title', 'text', 'We confirm your spot'],
            'home.step3_text'   => ['Step 3: text', 'textarea', 'We’ll send the full location details, schedule and what to bring.'],
            'home.step4_title'  => ['Step 4: title', 'text', 'Let’s play!'],
            'home.step4_text'   => ['Step 4: text', 'textarea', 'Your child joins their group and the fun begins.'],
            'home.faq_eyebrow'  => ['FAQ preview: small label', 'text', 'FAQ'],
            'home.faq_title'    => ['FAQ preview: heading', 'text', 'Questions parents ask.'],
            'home.faq_link'     => ['FAQ preview: link text', 'text', 'See all questions →'],
        ]],
        'programs' => ['label' => 'Programs page', 'fields' => [
            'programs.meta_description' => ['Google description', 'textarea', 'Introduction to Basketball and other kids’ programs from Child’s Play GTA in Milton, Ontario.'],
            'programs.eyebrow'  => ['Small label', 'text', 'Programs'],
            'programs.title'    => ['Heading', 'text', 'Our programs.'],
            'programs.text'     => ['Intro paragraph', 'textarea', 'Beginner-friendly programs that build skills, confidence and a love of the game.'],
            'programs.empty'    => ['Message when no programs are listed', 'textarea', 'New programs are coming soon. Get in touch and we’ll let you know first.'],
            'programs.future_eyebrow' => ['Coming soon section: small label', 'text', 'Coming soon'],
            'programs.future_title'   => ['Coming soon section: heading', 'text', 'What’s next.'],
            'programs.future_text'    => ['Coming soon section: paragraph', 'textarea', 'These programs aren’t running yet. Let us know you’re interested and we’ll tell you first.'],
            'programs.card_focus'     => ['Program card: list heading', 'text', 'What kids do'],
            'programs.card_button'    => ['Program card: button text', 'text', 'Register'],
            'programs.price_tba'      => ['Program card: when price is hidden', 'text', 'Contact us'],
            'programs.schedule_tba'   => ['Program card: when schedule is hidden', 'text', 'To be confirmed'],
        ]],
        'about' => ['label' => 'About page', 'fields' => [
            'about.meta_description' => ['Google description', 'textarea', 'About Child’s Play GTA: who we are, what we believe and how we run our kids’ programs.'],
            'about.eyebrow'     => ['Small label', 'text', 'About'],
            'about.title'       => ['Heading', 'text', 'Who we are.'],
            'about.text'        => ['Intro paragraph', 'textarea', 'Intro to Basketball for kids aged 3 to 8, with Coach Fady Youwakim.'],
            'about.s1_eyebrow'  => ['Section 1: small label', 'text', 'Meet the coach'],
            'about.s1_title'    => ['Section 1: heading', 'text', 'Coach Fady Youwakim.'],
            'about.s1_lead'     => ['Section 1: large paragraph', 'textarea', 'Child’s Play GTA is led by Coach Fady Youwakim, who runs Intro to Basketball programs for kids aged 3–5 and 6–8.'],
            'about.photo_tag'   => ['Coach photo: label on the photo', 'text', 'Head Coach'],
            'about.s1_text'     => ['Section 1: paragraph', 'textarea', 'Sessions are designed for young beginners: simple skills, lots of games and plenty of encouragement, so kids leave every class excited to come back.'],
            'about.values_eyebrow' => ['Values: small label', 'text', 'What we believe'],
            'about.values_title'   => ['Values: heading', 'text', 'What families can expect.'],
            'about.v1_title'    => ['Value 1: title', 'text', 'Fun first'],
            'about.v1_text'     => ['Value 1: text', 'textarea', 'Young kids learn best when they’re having fun, so every session is built around games.'],
            'about.v2_title'    => ['Value 2: title', 'text', 'Real skills'],
            'about.v2_text'     => ['Value 2: text', 'textarea', 'Dribbling, passing and shooting, built up week by week alongside coordination and teamwork.'],
            'about.v3_title'    => ['Value 3: title', 'text', 'Safety'],
            'about.v3_text'     => ['Value 3: text', 'textarea', 'A safe, supervised space, with a clear waiver and emergency plan for every child.'],
            'about.v4_title'    => ['Value 4: title', 'text', 'Community'],
            'about.v4_text'     => ['Value 4: text', 'textarea', 'Proudly local, starting in Milton and growing across the GTA.'],
            'about.quote'       => ['Quote (big text)', 'text', 'Let kids be kids.'],
            'about.quote_accent' => ['Quote (orange part)', 'text', 'And watch them grow.'],
            'about.quote_text'  => ['Text beside the quote', 'textarea', 'Our goal is simple: give every child a place to move, play and believe in themselves.'],
        ]],
        'faq' => ['label' => 'FAQ page', 'fields' => [
            'faq.meta_description' => ['Google description', 'textarea', 'Answers to common questions about Child’s Play GTA basketball programs: ages, location, schedule, refunds and registration.'],
            'faq.eyebrow'       => ['Small label', 'text', 'FAQ'],
            'faq.title'         => ['Heading', 'text', 'Questions & answers.'],
            'faq.text'          => ['Intro paragraph', 'textarea', 'Can’t find what you need? Send us a message.'],
        ]],
        'contact' => ['label' => 'Contact page', 'fields' => [
            'contact.meta_description' => ['Google description', 'textarea', 'Contact Child’s Play GTA in Milton with questions about our kids’ basketball programs.'],
            'contact.eyebrow'   => ['Small label', 'text', 'Contact'],
            'contact.title'     => ['Heading', 'text', 'Get in touch.'],
            'contact.text'      => ['Intro paragraph', 'textarea', 'Questions about our programs or anything else? Send us a message.'],
            'contact.success_title' => ['After sending: heading', 'text', 'Message sent.'],
            'contact.success_text'  => ['After sending: text', 'textarea', 'Thanks for reaching out. We’ll get back to you as soon as we can.'],
            'contact.privacy_note'  => ['Small print under the form', 'textarea', 'We’ll only use your details to reply to your message.'],
            'contact.side_title'    => ['Side box: heading', 'text', 'Ready to sign up?'],
            'contact.side_text'     => ['Side box: text', 'textarea', 'Pick a program and complete the registration form to save your child’s spot.'],
        ]],
        'join' => ['label' => 'Registration form page', 'fields' => [
            'join.meta_description' => ['Google description', 'textarea', 'Register your child for a Child’s Play GTA program.'],
            'join.eyebrow'      => ['Small label', 'text', 'Register'],
            'join.title'        => ['Heading', 'text', 'Save your spot.'],
            'join.text'         => ['Intro paragraph', 'textarea', 'Complete the form and participation waiver below. We’ll be in touch with full location details and next steps.'],
            'join.s1_title'     => ['Form section 1 heading', 'text', 'Parent or guardian'],
            'join.s2_title'     => ['Form section 2 heading', 'text', 'Your child'],
            'join.s2_note'      => ['Form section 2 note', 'text', 'Tell us about the child who will be taking part.'],
            'join.age_label'    => ['Age question', 'text', 'Child’s age group'],
            'join.exp_label'    => ['Experience question', 'text', 'Experience'],
            'join.program_label' => ['Program question', 'text', 'Program of interest'],
            'join.s3_title'     => ['Form section 3 heading', 'text', 'Emergency contact & health'],
            'join.health_label'  => ['Health question', 'text', 'Allergies, medical needs or anything coaches should know'],
            'join.s4_title'     => ['Form section 4 heading', 'text', 'Almost done'],
            'join.heard_label'  => ['“How did you hear about us” question', 'text', 'How did you hear about us?'],
            'join.comments_label' => ['Comments question', 'text', 'Anything else we should know?'],
            'join.consent_label' => ['Email opt-in checkbox', 'textarea', 'Yes, also send me occasional news and offers from Child’s Play GTA by email. I can unsubscribe at any time.'],
            'join.small_print'  => ['Small print above the button', 'textarea', 'By submitting this form, you agree that we may contact you about your registration and our programs.'],
            'join.button'       => ['Submit button', 'text', 'Submit Registration'],
            'join.side_eyebrow' => ['Side box: small label', 'text', 'Why sign up now'],
            'join.side_title'   => ['Side box: heading', 'text', 'Spots fill fast.'],
            'join.side_points'  => ['Side box: bullet points (one per line)', 'textarea', "Spots are limited in each group\nFull location details are sent after you register\nBeginners are welcome, no experience needed\nQuestions? We’re happy to help"],
            'join.success_title' => ['After submitting: heading', 'text', 'You’re registered! Thank you.'],
            'join.success_text' => ['After submitting: text', 'textarea', 'We’ve sent a confirmation to your email. We’ll be in touch with full location details and next steps.'],
        ]],
        'waiver' => ['label' => 'Participation waiver', 'fields' => [
            'waiver.title'      => ['Waiver heading on the form', 'text', 'Participation waiver'],
            'waiver.intro'      => ['Intro', 'textarea', 'Please read the following carefully. A parent or legal guardian must accept it to complete registration.'],
            'waiver.s1_title'   => ['Section 1: title', 'text', 'Assumption of risk'],
            'waiver.s1_text'    => ['Section 1: text', 'textarea', 'I understand that basketball and physical activity carry an inherent risk of injury, and I accept these risks on behalf of my child.'],
            'waiver.s2_title'   => ['Section 2: title', 'text', 'Health & fitness acknowledgment'],
            'waiver.s2_text'    => ['Section 2: text', 'textarea', 'I confirm my child is healthy enough to take part, and I agree to tell staff about any allergies or medical needs.'],
            'waiver.s3_title'   => ['Section 3: title', 'text', 'Release of liability'],
            'waiver.s3_text'    => ['Section 3: text', 'textarea', 'I release the program organizers, coaches, staff and facility owners from liability for injury, loss or damage connected with my child’s participation.'],
            'waiver.s4_title'   => ['Section 4: title', 'text', 'Emergency authorization'],
            'waiver.s4_text'    => ['Section 4: text', 'textarea', 'If I can’t be reached, I authorize staff to arrange medical treatment for my child, and I accept responsibility for any costs.'],
            'waiver.s5_title'   => ['Section 5: title', 'text', 'Behaviour & participation'],
            'waiver.s5_text'    => ['Section 5: text', 'textarea', 'I understand that a coach may remove a child from an activity if there is a safety concern.'],
            'waiver.s6_title'   => ['Section 6: title', 'text', 'Refund & cancellation policy'],
            'waiver.s6_text'    => ['Section 6: text', 'textarea', "Refunds are available only before the program starts. No refunds after it has begun.\nSessions missed for personal reasons are not refunded.\nSessions cancelled because of emergencies, weather or facility issues will be rescheduled when possible."],
            'waiver.s7_title'   => ['Section 7: title', 'text', 'Photos & social media'],
            'waiver.s7_text'    => ['Section 7: text', 'textarea', 'Photos and videos may be taken during sessions and shared on our website and social media.'],
            'waiver.consent_all' => ['Consent option 1', 'textarea', 'I have read and consent to this waiver.'],
            'waiver.consent_no_social' => ['Consent option 2', 'textarea', 'I consent to everything except the social media portion (please don’t post my child on social media).'],
        ]],
        'emails' => ['label' => 'Emails to parents', 'fields' => [
            'email.subject'     => ['Confirmation email: subject', 'text', 'Thanks for registering with Child’s Play GTA'],
            'email.body'        => ['Confirmation email: message (shown after “Hi [name],”)', 'textarea', "Thanks for registering with Child’s Play GTA! We received your registration and signed waiver, and we’ll be in touch with full location details and next steps.\n\nIf anything changes, just reply to this email."],
        ]],
        'legal' => ['label' => 'Privacy & terms', 'fields' => [
            'privacy.body'      => ['Privacy notice (blank lines separate paragraphs)', 'textarea', "When you register, we collect a parent or guardian’s name, email and phone number, your child’s first name and year of birth, an emergency contact, any health or allergy information you choose to share, your waiver choices, and anything else you tell us.\n\nWe use this information only to run your child’s program, keep them safe, and contact you. We send news and offers only if you opt in, and you can unsubscribe at any time.\n\nOptional analytics cookies load only if you accept them in the cookie banner.\n\nWe do not sell your information. You can ask us to see, correct or delete it at any time through our contact page."],
            'terms.body'        => ['Terms & conditions (blank lines separate paragraphs)', 'textarea', "Refunds are available only before a program starts. No refunds are given after the program has begun.\n\nSessions missed for personal reasons are not refunded. Sessions cancelled because of emergencies, weather or facility issues will be rescheduled when possible.\n\nEvery participant’s parent or guardian must accept the participation waiver as part of registration."],
        ]],
    ];
}

/** Flat map key => [label, type, default, group]. */
function content_fields(): array
{
    static $flat = null;
    if ($flat !== null) {
        return $flat;
    }
    $flat = [];
    foreach (content_registry() as $group => $g) {
        foreach ($g['fields'] as $key => [$label, $type, $default]) {
            $flat[$key] = [$label, $type, $default, $group];
        }
    }
    return $flat;
}

/** Saved overrides from the database (cached per request). */
function content_overrides(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    if (db_available()) {
        try {
            foreach (q_all('SELECT content_key, content_value FROM site_content') as $r) {
                $cache[$r['content_key']] = $r['content_value'];
            }
        } catch (Throwable $e) {
            error_log('[cpg] site_content: ' . $e->getMessage());
        }
    }
    return $cache;
}

/**
 * Raw text for a key: the saved version, or the default.
 * A saved empty value is respected, so the owner can blank out an optional
 * item (e.g. a stat or a "why us" box) to hide it.
 */
function t_raw(string $key): string
{
    $o = content_overrides();
    if (array_key_exists($key, $o) && $o[$key] !== null) {
        return (string) $o[$key];
    }
    return content_fields()[$key][2] ?? '';
}

/** Escaped single-line text. */
function t(string $key): string
{
    return e(t_raw($key));
}

/** Escaped multi-line text with line breaks kept. */
function tp(string $key): string
{
    return nl2br(e(t_raw($key)), false);
}

/** Paragraphs split on blank lines, each wrapped in <p>. */
function t_paragraphs(string $key): string
{
    $out = '';
    foreach (preg_split('/\R\s*\R/', trim(t_raw($key))) as $para) {
        if (trim($para) !== '') {
            $out .= '<p>' . nl2br(e(trim($para)), false) . "</p>\n";
        }
    }
    return $out;
}

/** Non-empty lines of a key, unescaped. */
function t_lines(string $key): array
{
    return lines(t_raw($key));
}

/** Plain-text copy of the waiver exactly as the parent saw it, stored with each registration. */
function waiver_snapshot(string $choice): string
{
    $out = t_raw('waiver.title') . "\n" . t_raw('waiver.intro') . "\n\n";
    for ($i = 1; $i <= 7; $i++) {
        if (t_raw("waiver.s{$i}_title") === '' && t_raw("waiver.s{$i}_text") === '') {
            continue;
        }
        $out .= $i . '. ' . t_raw("waiver.s{$i}_title") . ': ' . t_raw("waiver.s{$i}_text") . "\n";
    }
    $out .= "\nChosen: " . t_raw($choice === 'all' ? 'waiver.consent_all' : 'waiver.consent_no_social');
    return $out;
}
