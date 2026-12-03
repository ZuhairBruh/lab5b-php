<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$result = $conn->query("SELECT matric, name, role AS accessLevel FROM users ORDER BY matric");
?>
<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>User List</h2>
<p>Logged in as: <?= htmlspecialchars($_SESSION["matric"]) ?> |
   <a href="logout.php">Logout</a></p>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>   
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row["matric"]) ?></td>
        <td><?= htmlspecialchars($row["name"]) ?></td>
        <td><?= htmlspecialchars($row["accessLevel"]) ?></td>
        <td>
            <a href="update.php?matric=<?= urlencode($row["matric"]) ?>">Update</a>
            <a href="delete.php?matric=<?= urlencode($row["matric"]) ?>"
               onclick="return confirm('Delete this user?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html> 