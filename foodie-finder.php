<?php
session_start();

$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db = "foodie";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Foodie Finder</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin-top: 50px;
    }

    input, select, button {
      padding: 8px;
      margin: 6px;
      border-radius: 4px;
    }

    form {
      display: inline-block;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 10px;
    }

    ul {
      list-style: none;
      padding: 0;
    }
  </style>
</head>
<body>

<?php
if (!isset($_SESSION['user'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $u = $_POST['username'];
        $p = $_POST['password'];

        if (isset($_POST['signup'])) {
            
            $hp = password_hash($p, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (username, password) VALUES ('$u', '$hp')");
            echo "<p>Signup successful. Please login.</p>";
        } else {
            
            $res = $conn->query("SELECT * FROM users WHERE username='$u'");
            $row = $res->fetch_assoc();
            if ($row && password_verify($p, $row['password'])) {
                $_SESSION['user'] = $u;
                header("Location: ".$_SERVER['PHP_SELF']);
                exit;
            } else echo "<p>Invalid login!</p>";
        }
    }
?>

<h2>🍽️ Foodie Finder</h2>
<form method="POST">
  <input name="username" placeholder="Username" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button name="login">Login</button>
  <button name="signup">Signup</button>
</form>

<?php } else { ?>
<h2>Welcome, <?= $_SESSION['user'] ?>!</h2>
<form method="GET">
  <label>Select Dietary Preference:</label><br>
  <select name="pref">
    <option value="vegan">Vegan</option>
    <option value="vegetarian">Vegetarian</option>
    <option value="gluten-free">Gluten-Free</option>
    <option value="keto">Keto</option>
  </select><br>
  <button type="submit">Find Restaurants</button>
</form>

<?php
if (isset($_GET['pref'])) {
    $p = $conn->real_escape_string($_GET['pref']);
    $res = $conn->query("SELECT * FROM restaurants WHERE preference='$p'");
    echo "<h3>Restaurants for '$p':</h3><ul>";
    while ($r = $res->fetch_assoc()) {
        echo "<li><strong>{$r['name']}</strong> - {$r['location']}</li>";
    }
    echo "</ul>";
}
?>

<form method="POST"><button name="logout">Logout</button></form>

<?php
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
}
} ?>

</body>
</html>
