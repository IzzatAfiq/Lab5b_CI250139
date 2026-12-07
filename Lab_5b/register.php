<?php
include "db.php";

$msg = "";

if (isset($_POST["submit"])) {
    $matric = $_POST["matric"];
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        $msg = "User registered successfully. <a href='login.php'>Login here</a>";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <?php if ($msg != "") echo "<p>$msg</p>"; ?>

    <form method="post" action="">
        Matric: <input type="text" name="matric" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select><br><br>
        <input type="submit" name="submit" value="Submit">
    </form>
</body>
</html>