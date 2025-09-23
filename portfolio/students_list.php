<?php
include("db.php");

// --- DELETE functionality ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM students WHERE id = $id";
    mysqli_query($conn, $sql);
    header("Location: students_list.php");
    exit();
}

// --- SEARCH functionality ---
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query = "SELECT * FROM students 
              WHERE name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR department LIKE '%$search%'";
} else {
    $query = "SELECT * FROM students";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registered Students - Jahanzeb College</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url("college.jpg") no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 20px;
    }
    .overlay {
      background: rgba(0,0,0,0.7);
      padding: 20px;
      border-radius: 10px;
    }
    h2 {
      color: #fff;
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background: #0066cc;
      color: white;
    }
    a {
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 5px;
      font-size: 14px;
    }
    .btn-update { background: #28a745; color: white; }
    .btn-delete { background: #dc3545; color: white; }
    .btn-back   { background: #ffc107; color: black; }
    .search-box {
      margin: 10px 0;
      text-align: center;
    }
    input[type="text"] {
      padding: 7px;
      width: 250px;
    }
    button {
      padding: 7px 15px;
      background: #17a2b8;
      color: #fff;
      border: none;
      cursor: pointer;
      border-radius: 5px;
    }
    button:hover {
      background: #117a8b;
    }
  </style>
</head>
<body>
<div class="overlay">
  <h2>Registered Students - Jahanzeb College</h2>

  <!-- Search -->
  <div class="search-box">
    <form method="GET" action="">
      <input type="text" name="search" placeholder="Search by name, email, or department" value="<?php echo $search; ?>">
      <button type="submit">Search</button>
    </form>
  </div>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Gender</th>
      <th>Department</th>
      <th>Session</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['gender']; ?></td>
        <td><?php echo $row['department']; ?></td>
        <td><?php echo $row['session']; ?></td>
        <td>
          <a class="btn-update" href="update_student.php?id=<?php echo $row['id']; ?>">Update</a>
          <a class="btn-delete" href="students_list.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <div style="margin-top:15px; text-align:center;">
    <a class="btn-back" href="index.php">Back to Registration</a>
  </div>
</div>
</body>
</html>
