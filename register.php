<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric   = trim($_POST["matric"]);
    $name     = trim($_POST["name"]);
    $password = $_POST["password"];  
    $role     = $_POST["role"];

    
    if ($matric === "" || $name === "" || $password === "" || $role === "") {
        $message = "All fields are required.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $matric, $name, $password, $role);

        if ($stmt->execute()) {
            $message = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $message = "Error: " . $stmt->error; 
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Register</h2>
<p><?= $message ?></p>

<form method="post" action="register.php">
    <label>Matric: <input type="text" name="matric" maxlength="10" required></label><br><br>
    <label>Name: <input type="text" name="name" maxlength="100" required></label><br><br>
    <label>Password: <input type="password" name="password" required></label><br><br>
    <label>Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="lecturer">lecturer</option>
            <option value="student">student</option>
        </select>
    </label><br><br>
    <button type="submit">Submit</button>
</form>
</body>
</html>