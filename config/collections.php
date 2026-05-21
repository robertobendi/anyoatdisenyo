<?php

/**
 * Collections define your content shape. Add, remove, or rename them — the
 * admin UI updates automatically. Field types: text, textarea, markdown,
 * slug, boolean, number, select, datetime, url.
 *
 * Anyo at Disenyo — an architecture practice is portfolio-led, so `projects`
 * and `services` are typed collections. The static section pages (Work,
 * Services, About, Contact) render through each collection's list_template,
 * which carries the page content even before the firm fills the admin in.
 */

return [

    'pages' => [
        'label'          => 'Pages',
        'label_singular' => 'Page',
        'icon'           => 'file',
        'route'          => '/{slug}',
        'template'       => 'page.twig',
        'order_by'       => 'updated_at DESC',
        'fields' => [
            'title'            => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'             => ['type' => 'slug', 'required' => true, 'label' => 'Slug', 'help' => 'URL path, lowercase letters, numbers, dashes.'],
            'body'             => ['type' => 'markdown', 'label' => 'Body', 'help' => 'Markdown supported.'],
            'meta_description' => ['type' => 'textarea', 'label' => 'Meta description', 'help' => 'Used in <meta name="description">. ~160 chars.'],
        ],
    ],

    // Portfolio — the work is the pitch for an architecture firm.
    'projects' => [
        'label'          => 'Projects',
        'label_singular' => 'Project',
        'icon'           => 'image',
        'route'          => '/work/{slug}',
        'template'       => 'project.twig',
        'list_template'  => 'work.twig',
        'order_by'       => 'created_at DESC',
        'list_limit'     => 60,
        'fields' => [
            'title'        => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'         => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'location'     => ['type' => 'text', 'label' => 'Location', 'help' => 'e.g. Batangas City, Batangas'],
            'year'         => ['type' => 'number', 'label' => 'Year'],
            'project_type' => ['type' => 'select', 'label' => 'Type', 'options' => ['Residential', 'Commercial', 'Renovation']],
            'code'         => ['type' => 'text', 'label' => 'Project code', 'help' => 'e.g. 014 — shown as PROJ. 014'],
            'summary'      => ['type' => 'textarea', 'label' => 'Summary'],
            'body'         => ['type' => 'markdown', 'label' => 'Body'],
            'cover_image'  => ['type' => 'url', 'label' => 'Cover image', 'help' => 'URL from /admin/media'],
            'published'    => ['type' => 'boolean', 'label' => 'Published'],
        ],
    ],

    // Services — typed rows keep the Services page and Home teaser in sync.
    'services' => [
        'label'          => 'Services',
        'label_singular' => 'Service',
        'icon'           => 'layers',
        'route'          => '/services/{slug}',
        'template'       => 'service.twig',
        'list_template'  => 'services.twig',
        'order_by'       => 'created_at ASC',
        'fields' => [
            'name'  => ['type' => 'text', 'required' => true, 'label' => 'Name'],
            'slug'  => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'blurb' => ['type' => 'textarea', 'label' => 'Blurb'],
            'scope' => ['type' => 'markdown', 'label' => 'Scope'],
            'icon'  => ['type' => 'text', 'label' => 'Icon key'],
            'order' => ['type' => 'number', 'label' => 'Order'],
        ],
    ],

    // Standalone section pages rendered via their list_template (content lives
    // in the template; entries are optional). Keeps /about and /contact live
    // on the static export without a seeded database.
    'about' => [
        'label'          => 'About page',
        'label_singular' => 'About block',
        'icon'           => 'user',
        'route'          => '/about/{slug}',
        'list_template'  => 'about.twig',
        'template'       => 'page.twig',
        'order_by'       => 'created_at DESC',
        'fields' => [
            'title' => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'  => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'body'  => ['type' => 'markdown', 'label' => 'Body'],
        ],
    ],

    'contact_page' => [
        'label'          => 'Contact page',
        'label_singular' => 'Contact block',
        'icon'           => 'mail',
        'route'          => '/contact/{slug}',
        'list_template'  => 'contact.twig',
        'template'       => 'page.twig',
        'order_by'       => 'created_at DESC',
        'fields' => [
            'title' => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'  => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'body'  => ['type' => 'markdown', 'label' => 'Body'],
        ],
    ],

    // Inquiry submissions (kept for the record; the public form posts to a
    // Formspree endpoint on the static export — see contact.twig).
    'contact' => [
        'label'          => 'Inquiries',
        'label_singular' => 'Inquiry',
        'is_form'        => true,
        'fields' => [
            'name'         => ['type' => 'text', 'required' => true, 'label' => 'Name'],
            'email'        => ['type' => 'text', 'required' => true, 'label' => 'Email'],
            'phone'        => ['type' => 'text', 'label' => 'Phone'],
            'project_type' => ['type' => 'select', 'label' => 'Project type', 'options' => ['New house', 'Renovation', 'Commercial', 'Other']],
            'message'      => ['type' => 'textarea', 'required' => true, 'label' => 'Message'],
        ],
    ],

    'posts' => [
        'label'          => 'Field notes',
        'label_singular' => 'Field note',
        'icon'           => 'edit',
        'route'          => '/blog/{slug}',
        'template'       => 'post.twig',
        'list_template'  => 'post-list.twig',
        'order_by'       => 'publish_at DESC',
        'fields' => [
            'title'   => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'    => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'excerpt' => ['type' => 'textarea', 'label' => 'Excerpt'],
            'body'    => ['type' => 'markdown', 'required' => true, 'label' => 'Body'],
            'author'  => ['type' => 'text', 'label' => 'Author'],
        ],
    ],

];
