<?php
session_start();


$icons = [
  'A' => '🍎', 'B' => '🐝', 'C' => '🐱', 'D' => '🐶',
  'E' => '🐘', 'F' => '🐟', 'G' => '🍇', 'H' => '🎩',
  'I' => '🍦', 'J' => '🧃', 'K' => '🪁', 'L' => '🦁',
  'M' => '🐵', 'N' => '🪺', 'O' => '🍊', 'P' => '✏️',
  'Q' => '👑', 'R' => '🐰', 'S' => '☀️', 'T' => '🐯',
  'U' => '☂️', 'V' => '🎻', 'W' => '🐳', 'X' => '🎶',
  'Y' => '🧶', 'Z' => '🦓'
];

?>
<div class="content-card abc-upgraded" id="abc-card">
  <h2 class="abc-title">ABC Fun Zone 🔤</h2>
  <p class="content-text abc-subtitle">Tap an icon to learn a letter!</p>
  

  <div class="abc-grid upgraded-abc-grid">
    <?php foreach ($icons as $letter => $icon): ?>
      <button class="abc-box upgraded-abc-box" 
              data-letter="<?= $letter ?>" 
              data-icon="<?= $icon ?>">
        <div class="abc-icon-circle"><?= $icon ?></div>
        <span class="abc-letter-label"><?= $letter ?></span>
      </button>
    <?php endforeach; ?>
  </div>

  <!-- ⭐ Selected Icon Display Section -->
  <div id="abc-display" class="abc-display">
      <div id="abc-display-icon" class="abc-display-icon">❓</div>
      <div id="abc-display-text" class="abc-display-text">Tap a letter</div>
  </div>
  <script>"abc.js"</script>
</div>
