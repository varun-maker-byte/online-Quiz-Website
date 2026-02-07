<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: new1.php");
    exit();
}

$connection = new mysqli("localhost", "root", "", "kumar");

// Handle CREATE
if ($_POST['action'] == "create") {
    $q = $connection->prepare("INSERT INTO questions (question,opt1,opt2,opt3,opt4,correct) VALUES (?, ?, ?, ?, ?, ?)");
    $q->bind_param("sssssi", $_POST['question'], $_POST['opt1'], $_POST['opt2'], $_POST['opt3'], $_POST['opt4'], $_POST['correct']);
    $q->execute();
}

// Handle UPDATE
if ($_POST['action'] == "update") {
    $q = $connection->prepare("UPDATE questions SET question=?, opt1=?, opt2=?, opt3=?, opt4=?, correct=? WHERE id=?");
    $q->bind_param("ssssssi", $_POST['question'], $_POST['opt1'], $_POST['opt2'], $_POST['opt3'], $_POST['opt4'], $_POST['correct'], $_POST['id']);
    $q->execute();
}

// Handle DELETE
if ($_POST['action'] == "delete") {
    $id = intval($_POST['id']);
    $connection->query("DELETE FROM questions WHERE id=$id");
}

header("Location: admin.php");
exit();
?>
