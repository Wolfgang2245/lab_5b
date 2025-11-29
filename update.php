<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $old_matric = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET matric=?, name=?, role=? WHERE matric=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $matric, $name, $role, $old_matric);

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>User updated successfully!</p>";
        echo "<a href='home.php'>Back to Home</a>";
        exit();
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}

// Get matric from URL
$matric = $_GET['matric'] ?? '';

if ($matric == '') {
    die("No matric provided.");
}

$sql = "SELECT * FROM users WHERE matric=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    <!-- Hidden field to store old matric -->
    <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($data['matric']); ?>">

    Matric:
    <input type="text" name="matric" value="<?php echo htmlspecialchars($data['matric']); ?>" required><br><br>

    Name:
    <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required><br><br>

    Role:
    <select name="role" required>
        <option value="Lecturer" <?php if($data['role']=="Lecturer") echo "selected"; ?>>Lecturer</option>
        <option value="Student" <?php if($data['role']=="Student") echo "selected"; ?>>Student</option>
    </select><br><br>

    <button type="submit">Update</button>

</form>

</body>
</html>
