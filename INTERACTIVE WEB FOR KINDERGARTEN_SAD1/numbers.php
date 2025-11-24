<?php
session_start();
?>
<div class="content-card" id="numbers-card">
  <h2>Counting Practice 🔢</h2>
  <p class="content-text">Count out loud as you tap each number!</p>
  <div class="numbers-grid">
    <?php
    for ($i = 1; $i <= 20; $i++) {
      echo '
        <button class="number-box" data-number="' . $i . '">
          <span class="number-text">' . $i . '</span>
        </button>
      ';
    }
    ?>
  </div>
</div>
