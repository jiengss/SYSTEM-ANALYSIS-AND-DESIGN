<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Teacher';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Dashboard</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <div class="app-shell">

    <!-- TOP BAR -->
    <div class="top-bar">
      <div class="top-bar-inner">
        <div class="tabs">
          <button class="tab active"><span class="icon">📊</span> Dashboard</button>
          <button class="tab"><span class="icon">👧</span> Students</button>
          <button class="tab"><span class="icon">📅</span> Schedule</button>
          <button class="tab"><span class="icon">📝</span> Notes</button>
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

    <!-- HEADER -->
    <header class="page-header">
      <div class="page-header-title">
        <span class="sparkle">✨</span> Teacher Dashboard <span class="sparkle">✨</span>
      </div>
      <p class="page-header-subtitle">Manage class, lessons, and activities.</p>
    </header>

    <!-- MAIN DASHBOARD CONTENT -->
    <main class="main-card">
      <div class="dashboard-wrapper">

        <!-- QUICK OVERVIEW -->
        <div class="dashboard-card">
          <h3>Quick Overview</h3>
          <ul>
            <li>📚 Lessons created: 12</li>
            <li>👧 Students enrolled: 25</li>
            <li>📝 Notes this week: 4</li>
          </ul>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="dashboard-card">
          <h3>Quick Actions</h3>
          <button class="action-btn">➕ Add Student</button>
          <button class="action-btn">📘 Add Lesson</button>
          <button class="action-btn">📅 Add Activity</button>
        </div>

        <!-- TODAY ACTIVITIES -->
        <div class="dashboard-card">
          <h3>Today's Activities</h3>
          <ul>
            <li>🔤 Alphabet Practice – 9:00 AM</li>
            <li>🔢 Counting Game – 10:30 AM</li>
            <li>🎨 Art Time – 1:00 PM</li>
          </ul>
        </div>

        <!-- NOTES -->
        <div class="dashboard-card">
          <h3>Teacher Notes</h3>
          <textarea placeholder="Write your notes here..."></textarea>
          <button class="action-btn">Save Notes</button>
        </div>

      </div>
    </main>

  </div>
</body>
</html>
