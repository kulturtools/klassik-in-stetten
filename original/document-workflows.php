<?php

// Original: wp-content/themes/klassik-in-stetten/inc/posters.php
function kis_poster_display_time_v156($time) {
    $time=trim((string)$time);
    if ($time==='') return '';
    return preg_replace('/\\b(\\d{1,2}):00\\s*(?:Uhr)?\\b/iu','$1 Uhr',$time);
}
// Original: wp-content/mu-plugins/kis-letter-mailing.php
function kis_letter_mailing_create_archive_table() {
    global $wpdb;
    $table = kis_letter_mailing_archive_table();
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        recipient_mode VARCHAR(20) NOT NULL DEFAULT 'contact',
        recipient_name LONGTEXT NOT NULL,
        recipient_street VARCHAR(255) NOT NULL DEFAULT '',
        recipient_postal_code VARCHAR(20) NOT NULL DEFAULT '',
        recipient_city VARCHAR(100) NOT NULL DEFAULT '',
        recipient_source VARCHAR(100) NOT NULL DEFAULT '',
        subject TEXT NOT NULL,
        body LONGTEXT NOT NULL,
        location VARCHAR(100) NOT NULL DEFAULT '',
        date VARCHAR(20) NOT NULL DEFAULT '',
        greeting TEXT NOT NULL,
        signer VARCHAR(10) NOT NULL DEFAULT '1',
        archived_at DATETIME NOT NULL,
        PRIMARY KEY  (id),
        KEY archived_at (archived_at)
    ) $charset;";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
