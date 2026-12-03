<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// 1. Get the matric to edit (from GET on first load, or from POST hidden field)
$matric = $_GET["matric"] ?? $_POST["old_matric"] ?? "";

if ($matric === "") {
    header("Location: display.php");
    exit;
}

// 2. If form submitted, perform the UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newName = trim($_POST["name"]);
    $newRole = $_POST["role"];

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $newName, $newRole, $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: display.php");
    exit;
}

// 3. Otherwise load current values for the form
$stmt = $conn->prepare("SELECT * FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<img src="uthm_logo.png" alt="UTHM" height="60"><br><br>
<h2>Update User</h2>

<form method="post" action="update.php">
    <input type="hidden" name="old_matric" value="<?= htmlspecialchars($user["matric"]) ?>">

    <label>Matric:
        <input type="text" value="<?= htmlspecialchars($user["matric"]) ?>" disabled>
    </label><br><br>

    <label>Name:
        <input type="text" name="name" value="<?= htmlspecialchars($user["name"]) ?>" required>
    </label><br><br>

    <label>Access Level:
        <input type="text" name="role" value="<?= htmlspecialchars($user["role"]) ?>" required>
    </label><br><br>

    <button type="submit">Update</button>
    <a href="display.php">Cancel</a>
</form>
</body>
</html>