<?php
include("db.php");

// Get student data by ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
    $student = mysqli_fetch_assoc($result);
}

// Update form submitted
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $session = $_POST['session'];

    $sql = "UPDATE students SET 
            name='$name', 
            email='$email', 
            gender='$gender', 
            department='$department', 
            session='$session' 
            WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: students_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Student</title>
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
      padding: 30px;
      border-radius: 10px;
      max-width: 500px;
      margin: auto;
      color: #fff;
    }
    label { display: block; margin: 10px 0 5px; }
    input, select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #218838; }
  </style>
</head>
<body>
<div class="overlay">
  <h2>Update Student Record</h2>
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $student['email']; ?>" required>

    <label>Gender</label>
    <select name="gender" required>
      <option value="Male" <?php if($student['gender']=="Male") echo "selected"; ?>>Male</option>
      <option value="Female" <?php if($student['gender']=="Female") echo "selected"; ?>>Female</option>
    </select>

    <label>Department</label>
    <input type="text" name="department" value="<?php echo $student['department']; ?>" required>

    <label>Session</label>
    <input type="text" name="session" value="<?php echo $student['session']; ?>" required>

    <button type="submit" name="update">Update</button>
  </form>
</div>
</body>
</html>
