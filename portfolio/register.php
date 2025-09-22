<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $session = $_POST['session'];

    $sql = "INSERT INTO students (name, email, gender, department, session) 
            VALUES ('$name', '$email', '$gender', '$department', '$session')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Student registered successfully!');
                window.location.href='students_list.php';
              </script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
