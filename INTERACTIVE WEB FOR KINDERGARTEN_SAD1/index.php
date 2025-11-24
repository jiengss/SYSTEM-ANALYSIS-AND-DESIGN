<?php
session_start();
require_once 'db.php'; // DB connection

// --- Handle logout ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
  session_unset();
  session_destroy();
  header('Location: login.php');
  exit;
}

// If not logged in, go to login page
if (empty($_SESSION['logged_in'])) {
  header('Location: login.php');
  exit;
}

$username   = $_SESSION['username'] ?? '';
$is_logged_in = true; // we know it is
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Interactive Kindergarten Web App</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Optional: Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- External CSS -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="app-shell">
    <!-- Top navigation -->
    <div class="top-bar">
      <div class="top-bar-inner">
        <div class="tabs">
          <button class="tab active" data-tab="home"><span class="icon">🏠</span> Home</button>
          <button class="tab protected" data-tab="abc"><span class="icon">🔤</span> ABC</button>
          <button class="tab protected" data-tab="numbers"><span class="icon">🔢</span> 123</button>
          <button class="tab protected" data-tab="shapes"><span class="icon">🔺</span> Shapes</button>
          <button class="tab protected" data-tab="game"><span class="icon">🎮</span> Game</button>
        </div>

        <div class="teacher-area">
          <button class="teacher-toggle">
            <span class="icon">👩‍🏫</span>
            <?php echo htmlspecialchars($username); ?>
          </button>
          <a class="logout-link" href="index.php?action=logout">Logout</a>
        </div>
      </div>
    </div>

    <!-- Header text -->
    <header class="page-header">
      <div class="page-header-title">
        <span class="sparkle">✨</span>
        Fun Learning Time!
        <span class="sparkle">✨</span>
      </div>
      <p class="page-header-subtitle">Click and explore to learn!</p>
    </header>

    <!-- Main content card -->
    <main class="main-card">
      <div id="tab-content">
        <!-- JS will load home / abc / numbers / shapes / game content here -->
      </div>
    </main>
  </div>

  <!-- Expose login state to JS -->
  <script>
    window.IS_LOGGED_IN = true;
  </script>

  <!-- JS file -->
  <script src="script.js"></script>
  <script src="abc.js"></script>
</body>
</html>
