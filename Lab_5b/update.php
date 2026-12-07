<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$matric = $_GET["matric"];
$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $role = $_POST["role"];

    $updateSql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";
    mysqli_query($conn, $updateSql);

    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form method="post" action="">
        Matric: <input type="text" name="matric" value="<?php echo $row["matric"]; ?>" readonly><br><br>
        Name: <input type="text" name="name" value="<?php echo $row["name"]; ?>" required><br><br>
        Access Level: <input type="text" name="role" value="<?php echo $row["role"]; ?>" required><br><br>
        <input type="submit" name="update" value="Update">
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>