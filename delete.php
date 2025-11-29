<?php
include "db.php";

$matric = $_GET['matric'];

$sql = "DELETE FROM users WHERE matric='$matric'";
mysqli_query($conn, $sql);

header("Location: home.php");
?>
