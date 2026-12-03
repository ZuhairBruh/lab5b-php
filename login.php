<?php
session_start();
require 'db.php';

$error = "";

// If already logged in, go to display page
if (isset($_SESSION["matric"])) {
    header("Location: display.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE matric = ? AND password = ?");
    $stmt->bind_param("ss", $matric, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION["matric"] = $matric;
        header("Location: display.php");
        exit;
    } else {
        $error = "Invalid username or password, try login again.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<img src="uthm_logo.png" alt="UTHM" height="60"><br><br>

<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="login.php">
    <label>Matric: <input type="text" name="matric" required></label><br><br>
    <label>Password: <input type="password" name="password" required></label><br><br>
    <button type="submit">Login</button>
</form>

<p><a href="register.php">Register</a> here if you have not.</p>
</body>
</html> 