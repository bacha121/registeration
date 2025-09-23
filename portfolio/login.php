<?php
session_start();

// Hardcoded credentials (you can change these later)
$admin_username = "admin";
$admin_password = "12345";

// Logout action
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit();
}

// If already logged in
if (isset($_SESSION['admin'])) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
      <meta charset='UTF-8'>
      <title>Welcome - Jahanzeb College</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          background: url('college.jpg') no-repeat center center fixed;
          background-size: cover;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
          color: #fff;
        }
        .box {
          background: rgba(0,0,0,0.75);
          padding: 30px;
          border-radius: 10px;
          text-align: center;
          width: 400px;
        }
        a {
          display: inline-block;
          margin: 10px;
          padding: 10px 20px;
          background: #0066cc;
          color: white;
          text-decoration: none;
          border-radius: 5px;
        }
        a:hover {
          background: #004d99;
        }
      </style>
    </head>
    <body>
      <div class='box'>
        <h2>Welcome, ".$_SESSION['admin']." 👋</h2>
        <p>You are logged in as administrator of Jahanzeb College system.</p>
        <a href='students_list.php'>View Students</a>
        <a href='login.php?action=logout'>Logout</a>
      </div>
    </body>
    </html>";
    exit();
}

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin'] = $username;
        header("Location: login.php"); // reload page as logged in
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Jahanzeb College</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: url("college.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: rgba(0,0,0,0.75);
      padding: 30px;
      border-radius: 10px;
      color: #fff;
      width: 350px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    label { display: block; margin: 10px 0 5px; }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 5px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #0066cc;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: #004d99;
    }
    .error {
      background: #dc3545;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Admin Login</h2>
    <?php if (!empty($error)) { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
