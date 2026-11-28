<?php

require __DIR__ . '/../src/import.php';

use function Unitutti\ConcertPortfolio\parse_concerts;
use function Unitutti\ConcertPortfolio\paragraph_blocks;

function expect(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$fixture = __DIR__ . '/../fixtures/concerts.json';
$rows = parse_concerts($fixture);
expect(count($rows) === 1 && $rows[0]['slug'] === 'demo-chamber-concert', 'Fixture parsing failed.');
$html = paragraph_blocks("<b>Demo</b>\n\nSecond paragraph");
expect(strpos($html, '&lt;b&gt;Demo&lt;/b&gt;') !== false, 'HTML was not escaped.');
expect(substr_count($html, '<!-- wp:paragraph -->') === 2, 'Paragraph boundaries were lost.');

$file = tempnam(sys_get_temp_dir(), 'concert-test');
try {
    foreach (['{', '{"concerts":{}}', '{"concerts":[{}]}',
        json_encode(['concerts' => [$rows[0], $rows[0]]])] as $invalid) {
        file_put_contents($file, $invalid);
        $rejected = false;
        try {
            parse_concerts($file);
        } catch (RuntimeException | JsonException $error) {
            $rejected = true;
        }
        expect($rejected, 'Invalid input was accepted.');
    }
} finally {
    unlink($file);
}

echo "Import tests passed.\n";
