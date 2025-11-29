<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES ('$matric', '$name', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>Registration successful!</p>";
        echo "<a href='login.php'>Click here to login</a>";
        exit();
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">

    Matric:
    <input type="text" name="matric" required><br><br>

    Name:
    <input type="text" name="name" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    Role:
    <select name="role" required>
        <option value="">-- Please Choose --</option>
        <option value="Lecturer">Lecturer</option>
        <option value="Student">Student</option>
    </select><br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>
