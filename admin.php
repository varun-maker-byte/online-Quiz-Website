<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: new1.php");
    exit();
}

$connection = new mysqli("localhost", "root", "", "kumar");

// fetch students
$students = $connection->query("SELECT * FROM register");

// fetch login accounts
$logins = $connection->query("SELECT * FROM login");

// fetch submissions
$results = $connection->query("SELECT * FROM submissions");

// fetch questions
$questions = $connection->query("SELECT * FROM questions ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body { font-family: Arial; background:#f5f5f5; padding:20px; }
h1 { text-align:center; }
section { background:white; padding:20px; border-radius:10px; margin-bottom:30px; }
table { width:100%; border-collapse: collapse; }
table, th, td { border:1px solid #999; }
th, td { padding:10px; text-align:center; }
th { background:#333; color:white; }
.logout { float:right; background:red; padding:10px; color:white; text-decoration:none; }
.add-btn { background:green; color:white; padding:8px 15px; border:none; cursor:pointer; border-radius:5px; }
.delete-btn { background:red; color:white; padding:5px 10px; cursor:pointer; border-radius:4px; }
.update-btn { background:#0A79DF; color:white; padding:5px 10px; cursor:pointer; border-radius:4px; }
</style>
</head>
<body>

<a class="logout" href="logout.php">Logout</a>
<h1>ADMIN DASHBOARD</h1>

<!-- STUDENTS -->
<section>
<h2>Registered Students</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>DOB</th><th>Gender</th></tr>
<?php while($row = $students->fetch_assoc()) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['user'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['dob'] ?></td>
<td><?= $row['gen'] ?></td>
</tr>
<?php } ?>
</table>
</section>

<!-- LOGIN ACCOUNTS -->
<section>
<h2>Login Accounts</h2>
<table>
<tr><th>Email</th><th>Password</th><th>Role</th></tr>
<?php while($row = $logins->fetch_assoc()) { ?>
<tr>
<td><?= $row['email'] ?></td>
<td><?= $row['pass'] ?></td>
<td><?= $row['role'] ?></td>
</tr>
<?php } ?>
</table>
</section>

<!-- QUIZ RESULTS -->
<section>
<h2>Quiz Submissions</h2>
<table>
<tr><th>ID</th><th>Student ID</th><th>Email</th><th>Score</th><th>Total</th><th>Attempt Time</th></tr>
<?php while($row = $results->fetch_assoc()) { ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['student_id'] ?></td>
<td><?= $row['student_email'] ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['total'] ?></td>
<td><?= $row['attempted_on'] ?></td>
</tr>
<?php } ?>
</table>
</section>

<!-- QUESTION MANAGER -->
<section>
<h2>Manage Questions</h2>

<!-- ADD QUESTION FORM -->
<h3>Add New Question</h3>
<form action="question_manager.php" method="post">
<input type="hidden" name="action" value="create">

<p><b>Question:</b><br>
<textarea name="question" rows="3" cols="80" required></textarea></p>

<p>
<b>Option 1:</b> <input type="text" name="opt1" required><br><br>
<b>Option 2:</b> <input type="text" name="opt2" required><br><br>
<b>Option 3:</b> <input type="text" name="opt3" required><br><br>
<b>Option 4:</b> <input type="text" name="opt4" required><br><br>
<b>Correct Option (1–4):</b>
<input type="number" name="correct" min="1" max="4" required>
</p>

<button class="add-btn" type="submit">Add Question</button>
</form>

<br><hr><br>

<!-- EXISTING QUESTIONS -->
<h3>Existing Questions</h3>
<?php while ($q = $questions->fetch_assoc()) { ?>
<form action="question_manager.php" method="post" style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
<input type="hidden" name="id" value="<?= $q['id'] ?>">

<b>Question:</b><br>
<textarea name="question" rows="2" cols="80"><?= $q['question'] ?></textarea><br><br>

<b>Option 1:</b> <input type="text" name="opt1" value="<?= $q['opt1'] ?>"><br><br>
<b>Option 2:</b> <input type="text" name="opt2" value="<?= $q['opt2'] ?>"><br><br>
<b>Option 3:</b> <input type="text" name="opt3" value="<?= $q['opt3'] ?>"><br><br>
<b>Option 4:</b> <input type="text" name="opt4" value="<?= $q['opt4'] ?>"><br><br>

<b>Correct Option:</b>
<input type="number" name="correct" value="<?= $q['correct'] ?>" min="1" max="4"><br><br>

<button class="update-btn" type="submit" name="action" value="update">Update</button>
<button class="delete-btn" type="submit" name="action" value="delete">Delete</button>
</form>
<?php } ?>

</section>

</body>
</html>
