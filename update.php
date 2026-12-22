<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $email, $course, $id]);

    header("Location: index.php");
    exit;
} else {
    echo "Invalid request.";
    exit;
}

?>