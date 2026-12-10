<?php
/*
 * Every editable block of page text on the public site.
 *
 * - 'fields'    : the page_sections columns the client can edit for this block.
 * - 'defaults'  : what the site shows (and what the admin form is pre-filled with)
 *                 until the client saves their own text. Keep these in sync with the
 *                 design - they ARE the site's default copy, there is no other copy
 *                 in the page templates.
 * - 'labels'    : optional per-field label overrides for the admin form.
 * - 'items'     : the block also has a repeatable list (stored in content_items,
 *                 group = the section key). 'fields' lists the item columns used.
 * - 'edit_url'  : the block's list is managed on its own dedicated admin page.
 *
 * Default images are paths relative to the site root (assets/...); uploaded images
 * are stored as uploads/... (relative to Admin/). media_url() resolves both.
 */
return [
    'home' => ['label' => 'Home', 'sections' => [
        'featured_plans' => ['label' => 'Explore Featured Plans (slider)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Latest Plans',
            'heading' => 'Explore Featured Plans',
        ]],
        'latest_plans' => ['label' => 'Latest Plans (feed)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Fresh Off The Press',
            'heading' => 'Latest Plans',
        ]],
        'plans_cta' => ['label' => 'Buy Ready House Plans Banner', 'fields' => ['subheading', 'heading', 'body', 'button_link'], 'defaults' => [
            'subheading' => 'Ready To Build',
            'heading' => 'Buy Ready House Plans',
            'body' => 'Curated, architect-approved designs available now',
            'button_link' => 'plans.php',
        ], 'labels' => ['button_link' => 'Banner Link']],
        'services' => ['label' => 'Our Services', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Services',
            'heading' => 'Take a stroll around surroundings.',
        ], 'edit_url' => 'service-cards.php', 'edit_url_label' => 'Manage service cards'],
        'portfolio' => ['label' => 'Our Portfolio (projects slider)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Portfolio',
            'heading' => 'From Blueprint To Reality',
        ], 'edit_url' => 'project-list.php', 'edit_url_label' => 'Manage projects'],
        'cta' => ['label' => 'Let\'s Talk Banner', 'fields' => ['heading', 'button_text', 'button_link'], 'defaults' => [
            'heading' => 'let\'s talk',
            'button_text' => 'Contact Us Now',
            'button_link' => 'contact.php',
        ]],
    ]],
    'about' => ['label' => 'About Us', 'sections' => [
        'story' => ['label' => 'Discover Our Story', 'fields' => ['heading', 'subheading', 'body', 'image', 'image2'], 'defaults' => [
            'subheading' => 'Discover Our Story',
            'heading' => 'Building Homes People Are Proud Of',
            'image' => 'assets/images/resource/story-4.jpg',
            'image2' => 'assets/images/resource/story-5.jpg',
        ]],
        'story_tabs' => ['label' => 'Story Tabs (Mission / Vision / Goal)', 'edit_url' => 'about-story-tabs-edit.php'],
        'services' => ['label' => 'Our Services', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Services',
            'heading' => 'Take a stroll around surroundings.',
        ], 'edit_url' => 'service-cards.php', 'edit_url_label' => 'Manage service cards'],
        'team' => ['label' => 'Meet Our Team', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our teams',
            'heading' => 'Meet our Real Estates Professional',
        ], 'edit_url' => 'team.php', 'edit_url_label' => 'Manage team members'],
        'video' => ['label' => 'Video Banner', 'fields' => ['heading', 'image', 'button_link'], 'defaults' => [
            'heading' => 'Take a stroll around surroundings.',
            'image' => 'assets/images/background/3.jpg',
            'button_link' => 'https://www.youtube.com/watch?v=YS3PwmOQ1Fc',
        ], 'labels' => ['image' => 'Background Photo', 'button_link' => 'Video Link (YouTube)']],
        'testimonials' => ['label' => 'Client Testimonials', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Explore Cities',
            'heading' => 'Client Testimonials',
        ], 'edit_url' => 'testimonials.php', 'edit_url_label' => 'Manage testimonials'],
        'client_logos' => ['label' => 'Trusted Client Logos', 'edit_url' => 'client-logos.php'],
    ]],
    'contact' => ['label' => 'Contact Us', 'sections' => [
        'intro' => ['label' => 'Page Intro', 'fields' => ['heading', 'subheading', 'body'], 'defaults' => [
            'subheading' => 'Contact Us',
            'heading' => 'Let\'s Talk About Your Project',
            'body' => 'Have a question about a plan, a build, or an existing property? Send us a message and our team will get back to you.',
        ]],
        'form' => ['label' => 'Quote Form', 'fields' => ['heading'], 'defaults' => [
            'heading' => 'Get a Free Quote',
        ]],
        'help' => ['label' => 'We\'re Here To Help', 'fields' => ['heading', 'subheading', 'body', 'image', 'button_text', 'button_link'], 'defaults' => [
            'subheading' => 'Got Questions?',
            'heading' => 'We\'re Here To Help',
            'body' => 'From choosing the right plan to scheduling a build, our team is on hand to walk you through every step. Reach out any time.',
            'image' => 'assets/images/resource/faq.jpg',
            'button_text' => 'Live Chat',
            'button_link' => '#',
        ]],
        'faqs' => ['label' => 'Common Questions (FAQ)', 'edit_url' => 'contact-faqs.php'],
    ]],
    'property-management' => ['label' => 'Property Management', 'sections' => [
        'intro' => ['label' => 'Service Overview', 'fields' => ['heading', 'subheading', 'body', 'image', 'image2', 'check1', 'check2', 'button_text', 'button_link'], 'defaults' => [
            'subheading' => 'Property Management',
            'heading' => 'Property Management',
            'body' => "Once your home is built, Mars Construction can stay on as your property manager. We handle the day-to-day upkeep, coordinate repairs, and keep your investment in top condition, whether it's your primary residence, a second home, or a rental property.\nOur team acts as a single point of contact for maintenance, vendor coordination, and inspections, so you're not chasing down contractors on your own.",
            'image' => 'assets/images/resource/property-1.jpg',
            'image2' => 'assets/images/resource/property-2.jpg',
            'check1' => 'One point of contact for maintenance and vendors',
            'check2' => 'Fast response on repairs and inspections',
            'button_text' => 'Get Started',
            'button_link' => 'contact.php',
        ], 'labels' => ['body' => 'Body Text <small class="text-muted">(each line becomes its own paragraph)</small>']],
        'handles' => ['label' => 'What We Handle', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Capabilities',
            'heading' => 'What We Handle',
        ], 'edit_url' => 'pm-handles.php', 'edit_url_label' => 'Manage items'],
        'stats' => ['label' => 'Why Owners Choose Us', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'By The Numbers',
            'heading' => 'Why Owners Choose Us',
        ], 'edit_url' => 'pm-stats.php', 'edit_url_label' => 'Manage numbers'],
        'faqs' => ['label' => 'Common Questions (FAQ)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'FAQ',
            'heading' => 'Common Questions',
        ], 'edit_url' => 'pm-faqs.php', 'edit_url_label' => 'Manage questions'],
        'inquiry' => ['label' => 'Inquiry Form', 'fields' => ['subheading', 'heading', 'body'], 'defaults' => [
            'subheading' => 'Get In Touch',
            'heading' => 'Inquire About Property Management',
            'body' => 'Tell us about your property - address, type, and what you need help with.',
        ], 'labels' => ['body' => 'Message Box Hint']],
    ]],
    'construction' => ['label' => 'General Construction', 'sections' => [
        'intro' => ['label' => 'Service Overview', 'fields' => ['heading', 'subheading', 'body', 'image', 'image2', 'check1', 'check2', 'button_text', 'button_link'], 'defaults' => [
            'subheading' => 'General Construction',
            'heading' => 'Construction',
            'body' => "Mars Construction handles every stage of the build, from breaking ground to handing over the keys. Our in-house teams manage site preparation, framing, structural work, and finishing so you deal with one accountable partner instead of a patchwork of subcontractors.\nWhether you're building from one of our house plans or bringing your own architectural drawings, we scope the project, hold to the schedule, and keep you informed at every milestone.",
            'image' => 'assets/images/resource/story-1.jpg',
            'image2' => 'assets/images/resource/services-2.jpg',
            'check1' => 'One accountable team from groundbreaking to handover',
            'check2' => 'Transparent scheduling and milestone updates',
            'button_text' => 'Request A Quote',
            'button_link' => 'contact.php',
        ], 'labels' => ['body' => 'Body Text <small class="text-muted">(each line becomes its own paragraph)</small>']],
        'handles' => ['label' => 'What We Handle', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Capabilities',
            'heading' => 'What We Handle',
        ], 'edit_url' => 'construction-handles.php', 'edit_url_label' => 'Manage items'],
        'stats' => ['label' => 'Project Track Record', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'By The Numbers',
            'heading' => 'Project Track Record',
        ], 'edit_url' => 'construction-stats.php', 'edit_url_label' => 'Manage numbers'],
        'projects' => ['label' => 'Projects We\'ve Handled', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'Our Portfolio',
            'heading' => 'Projects We\'ve Handled',
        ], 'edit_url' => 'project-list.php', 'edit_url_label' => 'Manage projects'],
        'faqs' => ['label' => 'Common Questions (FAQ)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'FAQ',
            'heading' => 'Common Questions',
        ], 'edit_url' => 'construction-faqs.php', 'edit_url_label' => 'Manage questions'],
    ]],
    'steel-fabrication' => ['label' => 'Steel Fabrication', 'sections' => [
        'seo' => ['label' => 'Page Title & Google Description', 'fields' => ['heading', 'body'], 'defaults' => [
            'heading' => 'Steel Fabrication in Kampala, Uganda',
            'body' => 'Steel fabrication in Kampala by Mars Construction: structural steel, roof trusses, gates, staircases, balustrades and security doors. Request a quote.',
        ], 'labels' => [
            'heading' => 'Page Title <small class="text-muted">(the big title at the top, and the browser tab / Google title)</small>',
            'body' => 'Google Description <small class="text-muted">(about 150 characters, shown under the title in Google results)</small>',
        ]],
        'intro' => ['label' => 'Introduction', 'fields' => ['subheading', 'heading', 'body', 'image', 'image2', 'check1', 'check2', 'button_text'], 'defaults' => [
            'subheading' => 'Steel Fabrication',
            'heading' => 'Steelwork made to measure for your building',
            'body' => "Mars Construction fabricates and installs steelwork for homes, businesses and institutions in Kampala and across Uganda, from a single compound gate to the roof structure of a warehouse.\nBecause we also build, your metalwork is planned together with the walls, roof and finishes around it. You deal with one team instead of chasing a separate welder when something doesn't fit.",
            'image' => 'assets/images/steel/welding-steel-sections.jpg',
            'image2' => 'assets/images/steel/welder-in-workshop.jpg',
            'check1' => 'Made to your measurements and drawings',
            'check2' => 'Fabrication and installation from one team',
            'button_text' => 'Get A Steel Quote',
        ], 'labels' => ['body' => 'Body Text <small class="text-muted">(each line becomes its own paragraph)</small>']],
        'services' => ['label' => 'What We Fabricate', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'What We Fabricate',
            'heading' => 'Our steel fabrication services',
        ], 'items' => ['label' => 'Service cards', 'fields' => ['title', 'body', 'image']]],
        'process' => ['label' => 'How It Works', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'How It Works',
            'heading' => 'From your sketch to installed steel',
        ], 'items' => ['label' => 'Steps', 'fields' => ['title', 'body']]],
        'guide' => ['label' => 'Choosing A Fabricator (guide)', 'fields' => ['heading', 'body', 'list1', 'button_text', 'button_link'], 'defaults' => [
            'heading' => 'Choosing a steel fabricator in Uganda',
            'body' => 'Two gates can look the same on the day they are fitted and behave very differently a few rainy seasons later. Before you accept any quote, ours included, check these four things.',
            'list1' => 'Planning a full build? See our',
            'button_text' => 'general construction services',
            'button_link' => 'construction.php',
        ], 'labels' => [
            'body' => 'Introduction',
            'list1' => 'Closing Line',
            'button_text' => 'Closing Link Text',
            'button_link' => 'Closing Link',
        ], 'items' => ['label' => 'Points to check', 'fields' => ['title', 'body']]],
        'faqs' => ['label' => 'Common Questions (FAQ)', 'fields' => ['subheading', 'heading'], 'defaults' => [
            'subheading' => 'FAQ',
            'heading' => 'Steel fabrication questions',
        ], 'items' => ['label' => 'Questions', 'fields' => ['title', 'body'], 'labels' => ['title' => 'Question', 'body' => 'Answer']]],
        'quote' => ['label' => 'Quote Form', 'fields' => ['subheading', 'heading', 'body'], 'defaults' => [
            'subheading' => 'Get In Touch',
            'heading' => 'Request a steel fabrication quote',
            'body' => 'What do you need made? Include rough measurements and the site location.*',
        ], 'labels' => ['body' => 'Message Box Hint']],
    ]],
    'faq' => ['label' => 'FAQ Page', 'sections' => [
        'intro' => ['label' => 'Page Intro', 'fields' => ['subheading', 'heading', 'body'], 'defaults' => [
            'subheading' => 'FAQ',
            'heading' => 'Explore Featured Questions',
            'body' => 'Answers to the questions we hear most about our house plans, construction and property management.',
        ]],
    ]],
];
