<?php
session_start();
$username = $_SESSION['username'] ?? 'Teacher';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home | Fun Learning</title>

  <link rel="stylesheet" href="styles.css">

  <!-- Home-specific JS -->
  <script src="home.js" defer></script>
</head>
<body>

<div class="content-card" id="home-card">
  <h2>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h2>

  <p class="content-text">
    Choose an activity tab above to help your students learn their ABCs, numbers, shapes, and more!
  </p>

  <div class="content-grid">
  <button class="content-pill" data-tab-target="abc">🔤 Learn the alphabet</button>
  <button class="content-pill" data-tab-target="numbers">🔢 Practice counting</button>
  <button class="content-pill" data-tab-target="shapes">🔺 Explore shapes</button>
  <button class="content-pill" data-tab-target="game">🎮 Play a quick game</button>
</div>

</div>

</body>
</html>
