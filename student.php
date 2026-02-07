<?php
// student.php - handle quiz submission
require_once 'includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $id = $connection->real_escape_string($_POST['id']);
    $ans = $_POST['ans'] ?? [];
    $total = intval($_POST['total'] ?? 0);
    $score = 0;

    // fetch correct answers for the ids submitted
    $ids = array_map('intval', array_keys($ans));
    if (count($ids) > 0) {
        $in = implode(',', $ids);
        $q = "SELECT id, correct FROM questions WHERE id IN ($in)";
        $r = $connection->query($q);
        $correctMap = [];
        while ($row = $r->fetch_assoc()) {
            $correctMap[$row['id']] = intval($row['correct']);
        }

        foreach ($ans as $qid => $choice) {
            $qid = intval($qid);
            $choice = intval($choice);
            if (isset($correctMap[$qid]) && $choice === $correctMap[$qid]) {
                $score++;
            }
        }
    }

    // record submission
    $stmt = $connection->prepare("INSERT INTO submissions (student_id, student_email, score, total) VALUES (?, ?, ?, ?)");
    // try to get email from session or register table if possible
    $student_email = $_SESSION['email'] ?? '';
    $stmt->bind_param("ssii", $id, $student_email, $score, $total);
    $stmt->execute();

    // Show result (you can redirect to a separate result page if preferred)
    $grade = 'F';
    if ($score > ($total * 0.7)) $grade = 'A';
    else if ($score >= ($total * 0.5)) $grade = 'B';
    else if ($score >= ($total * 0.3)) $grade = 'C';
    echo "<h1>Result</h1>";
    echo "<p>Score: $score / $total</p>";
    echo "<p>Grade: $grade</p>";
    echo "<p><a href='logout.php'>Logout</a></p>";
    exit();
} else {
    header("Location: Que.php"); exit();
}
?>
