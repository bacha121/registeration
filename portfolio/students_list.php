<?php
include 'db.php';
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Students</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fa; padding: 20px; }
        h2 { text-align: center; color: #003366; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #003366; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .nav-btn { background: #444; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; }
        .nav-btn:hover { background: #222; }
    </style>
</head>
<body>
    <h2>Registered Students List</h2>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Gender</th><th>Department</th><th>Session</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['gender']; ?></td>
            <td><?= $row['department']; ?></td>
            <td><?= $row['session']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <form action="index.php" method="get">
        <button type="submit" class="nav-btn">← Back to Registration</button>
    </form>
</body>
</html>
