<?php
/**
 * Plugin Name: Concert Management Portfolio
 * Description: Concert content model and explicit JSON import for a local demonstration.
 */

namespace Unitutti\ConcertPortfolio;

if (!defined('ABSPATH')) {
    exit;
}

function register_content(): void {
    register_post_type('kis_concert', [
        'labels' => ['name' => 'Concerts', 'singular_name' => 'Concert'],
        'public' => true,
        'supports' => ['title', 'editor', 'excerpt'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'konzerte'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('kis_season', ['kis_concert'], [
        'labels' => ['name' => 'Seasons', 'singular_name' => 'Season'],
        'public' => true,
        'hierarchical' => false,
        'rewrite' => ['slug' => 'saison'],
        'show_in_rest' => true,
    ]);
}

add_action('init', __NAMESPACE__ . '\\register_content');

require_once __DIR__ . '/src/import.php';

if (defined('WP_CLI') && WP_CLI) {
    \WP_CLI::add_command('concert-portfolio import', function (array $args): void {
        if (wp_get_environment_type() !== 'local' || count($args) !== 1) {
            \WP_CLI::error('Set WP_ENVIRONMENT_TYPE to local and supply one JSON file.');
        }

        try {
            $rows = parse_concerts($args[0]);
            foreach ($rows as $row) {
                $existing = get_page_by_path($row['slug'], OBJECT, 'kis_concert');
                if ($existing) {
                    \WP_CLI::log('Skipped existing concert: ' . $row['slug']);
                    continue;
                }

                $term = term_exists($row['season'], 'kis_season');
                if (!$term) {
                    $term = wp_insert_term($row['season'], 'kis_season');
                }
                if (is_wp_error($term)) {
                    throw new \RuntimeException($term->get_error_message());
                }

                $id = wp_insert_post(wp_slash([
                    'post_type' => 'kis_concert',
                    'post_status' => 'draft',
                    'post_name' => $row['slug'],
                    'post_title' => $row['title'],
                    'post_content' => paragraph_blocks($row['body']),
                ]), true);
                if (is_wp_error($id) || !$id) {
                    throw new \RuntimeException('Could not create draft: ' . $row['slug']);
                }

                $assigned = wp_set_object_terms($id, (int) $term['term_id'], 'kis_season');
                if (is_wp_error($assigned)) {
                    wp_delete_post($id, true);
                    throw new \RuntimeException($assigned->get_error_message());
                }

                \WP_CLI::log('Created draft: ' . $row['slug']);
            }
        } catch (\RuntimeException | \JsonException $error) {
            \WP_CLI::error($error->getMessage());
        }
        \WP_CLI::success('Import finished.');
    });
}
