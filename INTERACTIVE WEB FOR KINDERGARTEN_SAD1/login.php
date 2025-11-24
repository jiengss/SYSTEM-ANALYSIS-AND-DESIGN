<?php
session_start();
require_once 'db.php'; // DB connection

// If already logged in, go straight to home
if (!empty($_SESSION['logged_in'])) {
  header('Location: index.php');
  exit;
}

// --- Handle login form submit ---
$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if ($username === '' || $password === '') {
    $login_error = 'Please enter both username and password.';
  } else {
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
      $_SESSION['logged_in'] = true;
      $_SESSION['user_id']   = $user['id'];
      $_SESSION['username']  = $user['username'];

      header('Location: index.php');
      exit;
    } else {
      $login_error = 'Incorrect username or password.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Teacher Login | Interactive Kindergarten Web App</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="app-shell">
    <div class="top-bar">
      <div class="top-bar-inner">
        <div class="tabs">
         
        </div>
      </div>
    </div>

    <header class="page-header">
      <div class="page-header-title">
        <span class="sparkle"></span>
       WELCOME TO PLAY AND LEARN
        <span class="sparkle"></span>
      </div>
      <p class="page-header-subtitle">Log in to manage fun learning activities.</p>
    </header>

    <main class="main-card">
      <div id="tab-content">
        <div class="login-card">
          <h2>Login your account</h2>
          <?php if ($login_error): ?>
            <p class="error"><?php echo htmlspecialchars($login_error); ?></p>
          <?php endif; ?>

          <form method="POST" action="login.php">
            <div class="form-group">
              <label for="username">Username</label>
              <input
                type="text"
                id="username"
                name="username"
                required
                autocomplete="username"
              />
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
              />
            </div>
            <button type="submit" name="login" class="login-button">Log In</button>
          </form>

          <p class="hint">
            No account yet?
            <a href="register.php">Register here</a>.
          </p>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
