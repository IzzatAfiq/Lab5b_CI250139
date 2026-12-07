<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_GET["matric"])) {
    $matric = $_GET["matric"];
    $sql = "DELETE FROM users WHERE matric='$matric'";
    mysqli_query($conn, $sql);
}

header("Location: users.php");
exit();