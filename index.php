<?php
session_start();

// Simple auth
$PASSWORD = 'changeme';
if (!isset($_SESSION['auth'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['pass'] ?? '') === $PASSWORD) {
        $_SESSION['auth'] = true;
    } else {
        echo '<form method="POST" style="max-width:300px;margin:auto;padding:2rem;background:#1a1a2e;border-radius:12px;box-shadow:0 0 15px #00ffff;color:#00ffff;font-family:Inter,sans-serif;text-align:center;">
        <h2>Login</h2>
        <input type="password" name="pass" placeholder="Password" style="width:100%;padding:0.75rem;margin:1rem 0;border-radius:8px;border:none;background:#16213e;color:#00ffff;font-size:1rem;" autofocus>
        <button type="submit" style="width:100%;padding:0.75rem;background:#00ffff;color:#0f0f1a;border:none;border-radius:8px;font-weight:700;cursor:pointer;transition:background 0.3s;">Login</button>
        </form>';
        exit;
    }
}

header('Content-Type: application/json');

// Example: Provide a simple API endpoint for connected bots
if (isset($_GET['api']) && $_GET['api'] === 'bots') {
    // This should be replaced with real data fetching logic
    $bots = [
        ['ip' => '192.168.1.100', 'hwid' => 'ABC123', 'lastSeen' => 'just now'],
        ['ip' => '192.168.1.101', 'hwid' => 'DEF456', 'lastSeen' => '5 minutes ago'],
    ];
    echo json_encode($bots);
    exit;
}

// Serve the main panel page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>C2 Panel</title>
  <link rel="stylesheet" href="server/public/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=JetBrains+Mono&display=swap" rel="stylesheet" />
</head>
<body>
  <header>
    <h1>C2 Command & Control Panel</h1>
  </header>

  <main>
    <p>Use the <a href="server/public/index.html">web interface</a> for full functionality.</p>
  </main>

  <footer>
    <p>© 2024 C2 Panel by Obsidian Labs</p>
  </footer>
</body>
</html>

