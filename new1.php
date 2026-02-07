<?php
require_once 'includes/db.php';
session_start();

if (isset($_POST['submit'])) {

    $email = $_POST['e'];
    $pass  = $_POST['p'];
    $role  = $_POST['type'];

    $stmt = $connection->prepare("SELECT * FROM login WHERE email=? AND pass=? AND role=?");
    $stmt->bind_param("sss", $email, $pass, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $_SESSION['email'] = $email;
        $_SESSION['role']  = $role;

        if ($role === 'student') {
            header("Location: index1.html");
            exit();
        } elseif ($role === 'admin') {
            header("Location: admin.php");
            exit();
        }
    } else {
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body { font-family: Arial; background-color: black; color:white; }
.container { padding:20px; }
input, select { width:300px; padding:10px; margin:10px;}
button { padding:10px 25px; background:#4A63A1; color:white; border:none; }
</style>
</head>
<body>

<form action="" method="post">
  <div class="container">

    <center><h1>GO QUIZ - Login Form</h1><hr></center>

    <b>Email:</b><br>
    <input type="email" name="e" required><br>

    <b>Password:</b><br>
    <input type="password" name="p" required><br>

    <b>Select Role:</b><br>
    <select name="type">
        <option value="student">student</option>
        <option value="admin">admin</option>
    </select><br><br>

    <center>
        <button type="submit" name="submit">Login</button><br><br>
        <button type="reset">Clear</button>
    </center>

  </div>
</form>

</body>
</html>
