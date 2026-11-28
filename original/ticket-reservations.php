<?php

// Selected original functions from wp-content/mu-plugins/kis-ticket-reservations.php.
// For source review. Load the portfolio entry point separately.

function kis_register_reservation_post_type() {
    register_post_type('kis_reservation', [
        'labels' => [
            'name'          => 'Kartenreservierungen',
            'singular_name' => 'Kartenreservierung',
        ],
        'public'              => false,
        'show_ui'             => false,
        'show_in_menu'        => false,
        'exclude_from_search' => true,
        'supports'            => ['title'],
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
    ]);
}
function kis_reservation_status_labels() {
    return [
        'unconfirmed'         => 'Nicht bestätigt',
        'confirmed'           => 'Bestätigt',
        'no_show'             => 'Nicht erschienen',
        'partially_cancelled' => 'Teilweise storniert',
        'cancelled'           => 'Storniert',
    ];
}
