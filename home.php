<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<h2>Welcome, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)</h2>
<a href="logout.php">Logout</a>

<h3>User List</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Matric</th>
    <th>Name</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['matric']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['role']; ?></td>
    <td>
        <a href="update.php?matric=<?php echo $row['matric']; ?>">Update</a> |
        <a href="delete.php?matric=<?php echo $row['matric']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>
