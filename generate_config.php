<?php
// generate_config.php
// Accepts JSON POST with defines, returns generated config.h content

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['define1']) || !isset($input['define2'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$define1 = htmlspecialchars($input['define1']);
$define2 = htmlspecialchars($input['define2']);

$config = "// Auto-generated config.h\n";
$config .= "$define1\n";
$config .= "$define2\n";

echo json_encode(['config' => $config]);

?>
