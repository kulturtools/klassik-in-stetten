<?php

/**
 * Run with wp eval-file in a fresh, disposable local WordPress database.
 * Leaves the synthetic draft and season in that database.
 */

if (!defined('WP_CLI') || !WP_CLI || wp_get_environment_type() !== 'local') {
    throw new RuntimeException('Use WP-CLI in a disposable local installation.');
}

$slug = 'demo-chamber-concert';
if (get_page_by_path($slug, OBJECT, 'kis_concert')) {
    WP_CLI::error('Use a fresh database without the demo concert.');
}
if (!post_type_exists('kis_concert') || !taxonomy_exists('kis_season')) {
    WP_CLI::error('Activate the portfolio plugin first.');
}

for ($attempt = 0; $attempt < 2; $attempt++) {
    $file = dirname(__DIR__) . '/fixtures/concerts.json';
    $result = WP_CLI::runcommand('concert-portfolio import ' . escapeshellarg($file), [
        'launch' => true,
        'exit_error' => false,
        'return' => 'all',
    ]);
    if ($result->return_code !== 0) {
        WP_CLI::error('Import command failed on attempt ' . ($attempt + 1));
    }
}

$draft = get_page_by_path($slug, OBJECT, 'kis_concert');
if (!$draft || $draft->post_status !== 'draft' ||
    !has_term('Demo Season', 'kis_season', $draft->ID) ||
    substr_count($draft->post_content, '<!-- wp:paragraph -->') !== 2) {
    WP_CLI::error('Draft, season or block content does not match the fixture.');
}

$drafts = get_posts([
    'post_type' => 'kis_concert',
    'post_status' => 'draft',
    'title' => 'Demo Chamber Concert',
    'numberposts' => 2,
    'fields' => 'ids',
]);
if (count($drafts) !== 1) {
    WP_CLI::error('Repeating the import did not leave exactly one demo draft.');
}

WP_CLI::success('WordPress smoke test passed.');
