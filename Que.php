<?php
// Que.php - Show quiz questions (students must be logged in)
require_once 'includes/db.php';
session_start();

// optional: require student logged in
// if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'student') {
//     header('Location: new1.php'); exit();
//}

// fetch questions
$res = $connection->query("SELECT * FROM questions ORDER BY id ASC");
$questions = [];
while ($r = $res->fetch_assoc()) {
    $questions[] = $r;
}
$total = count($questions);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quiz</title>
    <style>
    /* minimal styles — use your main.css if you want */
    </style>
</head>
<body>
<h2>Take Quiz</h2>
<form action="student.php" method="post">
    <label>College ID: <input type="text" name="id" required></label><br><br>
    <?php foreach ($questions as $index => $q): ?>
        <div style="margin-bottom:20px;">
            <p><b>Q<?= $index+1 ?>. <?= htmlentities($q['question']) ?></b></p>
            <input type="radio" name="ans[<?= $q['id'] ?>]" value="1" required> <?= htmlentities($q['opt1']) ?><br>
            <input type="radio" name="ans[<?= $q['id'] ?>]" value="2"> <?= htmlentities($q['opt2']) ?><br>
            <input type="radio" name="ans[<?= $q['id'] ?>]" value="3"> <?= htmlentities($q['opt3']) ?><br>
            <input type="radio" name="ans[<?= $q['id'] ?>]" value="4"> <?= htmlentities($q['opt4']) ?><br>
        </div>
    <?php endforeach; ?>
    <input type="hidden" name="total" value="<?= $total ?>">
    <input type="submit" name="submit" value="SUBMIT">
</form>
</body>
</html>
