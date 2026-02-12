<?php
include("config/db.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    $conn->query("UPDATE tasks SET
                  title='$title',
                  description='$description',
                  priority='$priority'
                  WHERE id=$id");

    header("Location: index.php");
}
?>
