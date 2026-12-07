<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>
    <p>Welcome, <?php echo $_SESSION["name"]; ?> | <a href="logout.php">Logout</a></p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["matric"]; ?></td>
            <td><?php echo $row["name"]; ?></td>
            <td><?php echo $row["role"]; ?></td>
            <td>
                <a href="update.php?matric=<?php echo $row["matric"]; ?>">Update</a>
                <a href="delete.php?matric=<?php echo $row["matric"]; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>