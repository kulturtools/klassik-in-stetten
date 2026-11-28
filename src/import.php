<?php

namespace Unitutti\ConcertPortfolio;

function parse_concerts(string $path): array {
    if (!is_file($path) || !is_readable($path)) {
        throw new \RuntimeException('The JSON file is not readable.');
    }
    $json = file_get_contents($path, false, null, 0, 1048577);
    if ($json === false || strlen($json) > 1048576) {
        throw new \RuntimeException('The input must be a readable file of at most 1 MiB.');
    }
    $document = json_decode($json, false, 32, JSON_THROW_ON_ERROR);
    if (!is_object($document) || !isset($document->concerts) || !is_array($document->concerts)) {
        throw new \RuntimeException('Expected an object containing a concerts array.');
    }

    $rows = [];
    foreach ($document->concerts as $index => $row) {
        foreach (['slug', 'title', 'season', 'body'] as $field) {
            if (!is_object($row) || !isset($row->$field) || !is_string($row->$field) || trim($row->$field) === '') {
                throw new \RuntimeException("Concert $index requires a non-empty string for $field.");
            }
        }
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $row->slug) ||
            strlen($row->slug) > 150 || isset($rows[$row->slug])) {
            throw new \RuntimeException("Concert $index has an invalid or duplicate slug.");
        }
        $title = trim(strip_tags($row->title));
        $season = trim(strip_tags($row->season));
        if ($title === '' || $season === '' || strlen($season) > 150) {
            throw new \RuntimeException("Concert $index has an invalid title or season.");
        }
        $rows[$row->slug] = ['slug' => $row->slug, 'title' => $title, 'season' => $season, 'body' => $row->body];
    }
    return array_values($rows);
}

function paragraph_blocks(string $body): string {
    $paragraphs = preg_split('/\R(?:\h*\R)+/u', trim($body));
    $blocks = [];
    foreach ($paragraphs as $paragraph) {
        $escaped = htmlspecialchars($paragraph, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $blocks[] = '<!-- wp:paragraph --><p>' . nl2br($escaped, false) . '</p><!-- /wp:paragraph -->';
    }
    return implode("\n", $blocks);
}
