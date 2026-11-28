<?php

// Selected original functions from wp-content/themes/klassik-in-stetten/inc/concerts.php.
// For source review. Load the portfolio entry point separately.

function kis_register_concert_type() {
    $labels = [
        'name' => __('Saisons bearbeiten', 'klassik-in-stetten'),
        'singular_name' => __('Konzert', 'klassik-in-stetten'),
        'add_new_item' => __('Konzert-Entwurf', 'klassik-in-stetten'),
        'edit_item' => __('Konzert bearbeiten', 'klassik-in-stetten'),
        'menu_name' => __('SAISON bearbeiten', 'klassik-in-stetten'),
    ];
    register_post_type('kis_concert', [
        'labels' => $labels,
        'public' => true,
        'show_in_menu' => false,
        'menu_icon' => 'dashicons-tickets-alt',
        'supports' => ['title', 'editor', 'excerpt'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'konzerte'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('kis_season', ['kis_concert'], [
        'labels' => [
            'name' => __('Saisons', 'klassik-in-stetten'),
            'singular_name' => __('Saison', 'klassik-in-stetten'),
            'menu_name' => __('Saisons', 'klassik-in-stetten'),
        ],
        'public' => true,
        'hierarchical' => false,
        'rewrite' => ['slug' => 'saison'],
        'show_in_rest' => true,
    ]);
}
