<?php
// compile_loader.php
// Endpoint to compile loader.exe using generated config.h

header('Content-Type: application/json');

// Basic validation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Read config content from POST
$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['config'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing config content']);
    exit;
}

$configContent = $input['config'];

// Save config.h to loader directory
$configPath = __DIR__ . '/loader/config.h';
file_put_contents($configPath, $configContent);

// Run compilation command (example using gcc, adjust as needed)
// Assuming loader/main.c is the main source
$cmd = "gcc loader/main.c loader/crypto.c loader/net.c loader/user.c loader/proxy.c loader/MemoryModule.c loader/parson.c loader/anti.c -o loader.exe -O2 -Wall";

exec($cmd . ' 2>&1', $output, $return_var);

if ($return_var !== 0) {
    http_response_code(500);
    echo json_encode(['error' => 'Compilation failed', 'output' => $output]);
    exit;
}

// Return success
echo json_encode(['success' => true, 'message' => 'loader.exe compiled successfully']);
?>
