<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Restaurant Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>

  <div class="header">
      <div class="d-flex gap-1 header-left">
        <button class="burger" id="burger-menu">&#9776;</button>
      <a href="dashboard.php" class="logo">RestaurantApp</a>
    </div>
    <div class="header-right">
      <span id="clock"></span>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <div class="main-body">
    <div class="sidebar" id="sidebar">
      <a href="#" onclick="loadContent('home.php')">Home</a>
      <a href="#" onclick="loadContent('orders.php')">Orders</a>
      <a href="#" onclick="loadContent('menu.php')">Menu</a>
      <a href="#" onclick="loadContent('settings.php')">Settings</a>
    </div>

    <div class="content" id="main-content">
      <!-- Default content -->
      <h2>Welcome to the Restaurant Dashboard</h2>
      <p>Select a menu item to begin.</p>
    </div>
  </div>

  <script>
    // Clock updater
    function updateClock() {
      const clock = document.getElementById('clock');
      const now = new Date();
      clock.textContent = now.toLocaleTimeString();
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Sidebar burger toggle
    document.getElementById('burger-menu').addEventListener('click', function () {
      document.getElementById('sidebar').classList.toggle('hidden');
    });

    // Content loader
    function loadContent(page) {
      const xhr = new XMLHttpRequest();
      xhr.open('GET', page, true);
      xhr.onload = function () {
        if (xhr.status === 200) {
          document.getElementById('main-content').innerHTML = xhr.responseText;
        } else {
          document.getElementById('main-content').innerHTML = '<p>Error loading page.</p>';
        }
      };
      xhr.send();
    }
  </script>

</body>
</html>
