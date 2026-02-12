<?php
include("config/db.php");

if(isset($_POST['save'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $priority = $_POST['priority'];

    $conn->query("INSERT INTO tasks (title, description, priority)
                  VALUES ('$title','$description','$priority')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nueva Tarea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Nueva Tarea</h3>

    <form method="POST">
        <input type="text" name="title" class="form-control mb-2" placeholder="Título" required>
        <textarea name="description" class="form-control mb-2" placeholder="Descripción"></textarea>

        <select name="priority" class="form-control mb-2" required>
            <option value="Baja">Baja</option>
            <option value="Media">Media</option>
            <option value="Alta">Alta</option>
        </select>

        <button name="save" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
