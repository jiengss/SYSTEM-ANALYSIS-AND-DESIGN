<?php
session_start();
require_once 'db.php'; // DB connection

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
  $username         = trim($_POST['username'] ?? '');
  $password         = trim($_POST['password'] ?? '');
  $password_confirm = trim($_POST['password_confirm'] ?? '');
  $role             = trim($_POST['role'] ?? 'parent');

  $allowed_roles = ['teacher', 'parent', 'student'];

  // Basic validation
  if ($username === '' || $password === '' || $password_confirm === '' || $role === '') {
    $errors[] = 'Please fill in all fields.';
  } elseif (!in_array($role, $allowed_roles, true)) {
    $errors[] = 'Please choose a valid role.';
  } elseif (strlen($username) < 3 || strlen($username) > 50) {
    $errors[] = 'Username must be between 3 and 50 characters.';
  } elseif ($password !== $password_confirm) {
    $errors[] = 'Passwords do not match.';
  } elseif (strlen($password) < 6) {
    $errors[] = 'Password must be at least 6 characters long.';
  }

  if (empty($errors)) {
    // Check if username already exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
      $errors[] = 'That username is already taken.';
    } else {
      // Insert new user
      $password_hash = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
      if ($stmt->execute([$username, $password_hash, $role])) {
        $success = 'Account created successfully! You can now log in.';
      } else {
        $errors[] = 'Something went wrong while creating your account.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register | Interactive Kindergarten Web App</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="app-shell">
    <!-- Top bar with back button -->
    <div class="top-bar">
      <div class="top-bar-inner">
        <div class="tabs">
          <button class="tab" onclick="window.location.href='index.php'">
            <span class="icon">🏠</span> Back
          </button>
        </div>
      </div>
    </div>

    <!-- Header -->
    <header class="page-header">
      <div class="page-header-title">
        <span class="sparkle">✨</span>
        Teacher / Parent / Student Registration
        <span class="sparkle">✨</span>
      </div>
      <p class="page-header-subtitle">
        Create your account and choose your role.
      </p>
    </header>

    <!-- Main card -->
    <main class="main-card">
      <div id="tab-content">
        <div class="login-card">
          <h2>Create Account</h2>

          <?php if (!empty($errors)): ?>
            <div class="error">
              <?php foreach ($errors as $e): ?>
                <p><?php echo htmlspecialchars($e); ?></p>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if ($success): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
          <?php endif; ?>

          <form method="POST" action="register.php">
            <div class="form-group">
              <label for="username">Username</label>
              <input
                type="text"
                id="username"
                name="username"
                required
                autocomplete="username"
                value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
              />
            </div>

            <div class="form-group">
              <label for="role">Role</label>
              <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <option value="teacher" <?php echo (isset($role) && $role === 'teacher') ? 'selected' : ''; ?>>
                  Teacher
                </option>
                <option value="parent" <?php echo (isset($role) && $role === 'parent') ? 'selected' : ''; ?>>
                  Parent
                </option>
                <option value="student" <?php echo (isset($role) && $role === 'student') ? 'selected' : ''; ?>>
                  Student
                </option>
              </select>
            </div>

            <div class="form-group">
              <label for="password">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="new-password"
              />
            </div>

            <div class="form-group">
              <label for="password_confirm">Confirm Password</label>
              <input
                type="password"
                id="password_confirm"
                name="password_confirm"
                required
                autocomplete="new-password"
              />
            </div>

            <button type="submit" name="register" class="login-button">
              Register
            </button>
          </form>

          <p class="hint">
            Already have an account?
            <a href="index.php">Log in here</a>.
          </p>
        </div>
      </div>
    </main>

  
  </div>
</body>
</html>
