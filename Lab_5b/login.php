<?php
session_start();
include "db.php";

$error = false;

if (isset($_POST["login"])) {
    $matric = $_POST["matric"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row["password"])) {
        $_SESSION["matric"] = $row["matric"];
        $_SESSION["name"] = $row["name"];
        header("Location: users.php");
        exit();
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <?php if ($error) { ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php } else { ?>
        <form method="post" action="">
            Matric: <input type="text" name="matric" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <input type="submit" name="login" value="Login">
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php } ?>
</body>
</html>