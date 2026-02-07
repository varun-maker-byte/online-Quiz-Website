 <?php
// new.php - registration (save as new.php in project root)
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $id = $connection->real_escape_string($_POST['id']);
    $user = $connection->real_escape_string($_POST['u']);
    $pass = $connection->real_escape_string($_POST['p']);
    $email = $connection->real_escape_string($_POST['e']);
    $dob = $connection->real_escape_string($_POST['d']);
    $gen = $connection->real_escape_string($_POST['g']);
    $role = 'student';

    // check if email or id already exists
    $chk = $connection->prepare("SELECT id FROM register WHERE id = ? OR email = ?");
    $chk->bind_param("ss", $id, $email);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) {
        echo "<script>alert('ID or Email already registered.');</script>";
    } else {
        $q = $connection->prepare("INSERT INTO register (id, user, pass, email, dob, gen) VALUES (?, ?, ?, ?, ?, ?)");
        $q->bind_param("ssssss", $id, $user, $pass, $email, $dob, $gen);
        $q->execute();

        $q1 = $connection->prepare("INSERT INTO login (email, pass, role) VALUES (?, ?, ?)");
        $q1->bind_param("sss", $email, $pass, $role);
        $q1->execute();

        echo "<script>alert('Registration successful! Please login.'); window.location='new1.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* keep your previous CSS or paste your existing style block here */
</style>
</head>
<body>
<form action="new.php" method="post">
  <!-- keep original form HTML (same fields) -->
  <!-- ... paste your existing registration form markup here (unchanged) ... -->
  <div class="container">
    <center><h1>GO QUIZ<br>Registration Form</h1>
    <hr>
    <b>ID Number:&nbsp;</b>
    <input type="text" placeholder="Enter your unique college ID" name="id" required>
    <br>
    <b>Username&nbsp;</b>
    <input type="text" placeholder="Enter username" name="u" required>
    <br>
    <b>Password&nbsp;</b>
    <input type="password" placeholder="Enter Password" name="p" required>
    <br>
    <b>Email:&emsp;&emsp;</b>
    <input type="email" placeholder="Enter Email" name="e" required>
    <br>
    <b>Date of Birth</b>
    <input type="date" placeholder="Enter Date of Birth" name="d" required><br>
    <br>
    <b>Gender</b>
    <input type="radio" name="g" value="female">Female
    <input type="radio" name="g" value="male">Male
    <br>
    <p>By creating an account you agree to our <a href="#">Terms & Privacy</a>.</p></center><br>
  <center><button type="submit" class="registerbtn" id ="d1" name="submit">Register</button>
    <button type="reset"  class="registerbtn" id="d1">Reset</button></center>
  </div>
  <div class="container signin">
    <h3>Already have an account? <a href="new1.php">Sign in</a></h3>
  </div>
</form>
</body>
</html>

