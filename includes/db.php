<?php
$connection = new mysqli("localhost","root","","kumar");
if ($connection->connect_error) {
    die("Database error: " . $connection->connect_error);
}
?>
