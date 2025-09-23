<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jahanzeb College - Student Registration</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fa; margin: 0; padding: 0; }
        header { background: #003366; color: white; padding: 20px; text-align: center; }
        .container { width: 90%; max-width: 600px; margin: 30px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #003366; margin-bottom: 20px; text-align: center; }
        form label { display: block; margin-top: 10px; font-weight: bold; }
        form input, form select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; }
        button { margin-top: 20px; padding: 12px 20px; border: none; border-radius: 5px; background: #003366; color: white; font-size: 16px; cursor: pointer; }
        button:hover { background: #0055aa; }
        .nav-btn { background: #444; margin-top: 10px; }
        .nav-btn:hover { background: #222; }
        .logout { margin-top: 20px; padding: 12px 20px; border: none; border-radius: 5px; background: #003366; color: white; font-size: 16px; cursor: pointer; }

    </style>
</head>
<body>
    <header>
        <h1>Government Postgraduate Jahanzeb College, Saidu Sharif, Swat</h1>
        <p>Affiliated with University of Swat | Session 2022–26</p>
    </header>
    <div class="container">
        <h2>Student Registration Form</h2>
        <form action="register.php" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" name="name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="gender">Gender:</label>
            <select name="gender" required>
                <option value="">--Select Gender--</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="department">Department:</label>
            <input type="text" name="department" required>

            <label for="session">Session:</label>
            <input type="text" name="session" placeholder="e.g., 2022-2026" required>

            <button type="submit">Register Student</button>
        </form>
        <form action="students_list.php" method="get">
            <button type="submit" class="nav-btn">View Registered Students</button>
            <a href="logout.php" class="logout">Logout</a>

        </form>
    </div>
</body>
</html>
