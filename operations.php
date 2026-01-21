<?php
require_once 'db.php';

if(isset($_POST['action'])) {
    $action = $_POST['addTask'];
    $title = $_POST['title'];
    $description = $_POST['description'];


    $stmt = $conn->prepare("INSERT INTO tasks (title, description) VALUES (?, ?)");

    $stmt->bind_param("ss", $title, $description);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();

}

?>