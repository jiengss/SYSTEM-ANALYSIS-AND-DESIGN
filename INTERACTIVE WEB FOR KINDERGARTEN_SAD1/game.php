<?php
session_start();
$target = random_int(1, 5);
?>
<div class="content-card" id="game-card" data-target="<?php echo $target; ?>">
  <h2>Number Match Game 🎮</h2>
  <p class="content-text" id="game-question">
    Can you find the number <strong><?php echo $target; ?></strong>?
  </p>
  <div class="numbers-grid numbers-grid-game">
    <?php for ($i = 1; $i <= 5; $i++): ?>
      <button class="number-box game-choice" data-value="<?php echo $i; ?>">
        <span class="number-text"><?php echo $i; ?></span>
      </button>
    <?php endfor; ?>
  </div>
  <p class="content-text" id="game-result"></p>
  <button class="action-btn" id="game-restart">Play Again</button>
</div>
