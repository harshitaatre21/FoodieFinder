<?php
session_start();

// Hardcoded login credentials
$valid_username = 'user';
$valid_password = 'pass123';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Handle login form submission
$login_error = '';
if (!isset($_SESSION['loggedin']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
    } else {
        $login_error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>FoodieFinder</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #fff8f0; color: #333; }
    label, select, button, input { display: block; margin: 10px 0; }
    button, input[type="submit"] { padding: 8px 12px; background-color: #ff6f3c; color: white; border: none; cursor: pointer; }
    button:hover, input[type="submit"]:hover { background-color: #e65a1a; }
    .error { color: red; margin-top: 10px; }
    .logout-link { margin-top: 15px; display: inline-block; background: #ff6f3c; color: white; padding: 6px 10px; text-decoration: none; border-radius: 4px; }
    .logout-link:hover { background: #e65a1a; }
  </style>
</head>
<body>

<?php if (!isset($_SESSION['loggedin'])): ?>
  <!-- Login form -->
  <h1>Login to FoodieFinder</h1>
  <form method="POST" action="">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required autofocus />

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required />

    <input type="submit" value="Login" />
    <?php if ($login_error): ?>
      <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
    <?php endif; ?>
  </form>

<?php else: ?>
  <!-- Logged in content -->

  <div style="text-align: right;">
    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!
    <a href="?action=logout" class="logout-link">Logout</a>
  </div>

  <h1>Welcome to FoodieFinder</h1>
  <p>Select your dietary preference to find restaurants:</p>

  <form method="GET" action="">
    <label for="diet">Dietary Preference:</label>
    <select name="diet" id="diet" required>
      <option value="">--Choose an option--</option>
      <option value="vegan">Vegan</option>
      <option value="gluten-free">Gluten-Free</option>
      <option value="keto">Keto</option>
      <option value="vegetarian">Vegetarian</option>
      <option value="paleo">Paleo</option>
    </select>
    <button type="submit">Find Restaurants</button>
  </form>

  <?php
  // Existing restaurant finder code
  if (isset($_GET['diet']) && $_GET['diet'] != '') {
      $diet = $_GET['diet'];

      // Simple hardcoded restaurant data
      $restaurants = [
          'vegan' => ['Green Leaf Bistro', 'Plant Power Cafe'],
          'gluten-free' => ['GlutenFree Delight', 'Celiac Safe Eats'],
          'keto' => ['Keto Kitchen', 'FatFuel Diner'],
          'vegetarian' => ['Veggie Heaven', 'Herbivore Hub'],
          'paleo' => ['Paleo Plate', 'Primal Eats'],
      ];

      echo "<h2>Restaurants for " . htmlspecialchars(ucwords($diet)) . " diet:</h2>";

      if (array_key_exists($diet, $restaurants)) {
          echo "<ul>";
          foreach ($restaurants[$diet] as $restaurant) {
              echo "<li>" . htmlspecialchars($restaurant) . "</li>";
          }
          echo "</ul>";
      } else {
          echo "<p>No restaurants found for this diet.</p>";
      }
  }
  ?>

<?php endif; ?>

</body>
</html>