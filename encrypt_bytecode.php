<?php
// encrypt_bytecode.php
// Simple example to encrypt bytecode sections of loader.exe

header('Content-Type: application/json');

$loaderPath = __DIR__ . '/loader.exe';
$packedPath = __DIR__ . '/loader_packed.exe';

if (!file_exists($loaderPath)) {
    http_response_code(404);
    echo json_encode(['error' => 'loader.exe not found']);
    exit;
}

// Read the loader.exe binary
$binary = file_get_contents($loaderPath);

// For demonstration, we will XOR encrypt the entire file with a simple key
$key = 0xAA;
$binaryData = unpack('C*', $binary);

foreach ($binaryData as $i => $byte) {
    $binaryData[$i] = $byte ^ $key;
}

// Pack back to binary string
$encrypted = '';
foreach ($binaryData as $byte) {
    $encrypted .= chr($byte);
}

// Save encrypted binary as loader_packed.exe
file_put_contents($packedPath, $encrypted);

echo json_encode(['success' => true, 'message' => 'loader.exe encrypted and saved as loader_packed.exe']);
?>
