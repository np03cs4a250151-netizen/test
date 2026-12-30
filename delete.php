<?php
require "connect.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM exam_students WHERE studentID = :id");
    $stmt->bindValue(':id', $id);
    $stmt->execute();
}

header("Location: index.php");
exit();
?>