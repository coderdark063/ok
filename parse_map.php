<?php
// parse_map.php
// Parse loader.map file to extract metadata

header('Content-Type: application/json');

$mapPath = __DIR__ . '/loader.map';

if (!file_exists($mapPath)) {
    http_response_code(404);
    echo json_encode(['error' => 'loader.map not found']);
    exit;
}

$mapContent = file_get_contents($mapPath);

// Simple parsing example: extract all symbol names and addresses
$lines = explode("\n", $mapContent);
$symbols = [];
foreach ($lines as $line) {
    // Example line format: 0001:00000000       _main
    if (preg_match('/^[0-9a-fA-F]+:[0-9a-fA-F]+\s+(_?\w+)/', $line, $matches)) {
        $symbols[] = $matches[1];
    }
}

echo json_encode(['symbols' => $symbols]);
?>
