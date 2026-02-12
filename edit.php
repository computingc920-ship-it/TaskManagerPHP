<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("config/db.php");

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("ID inválido.");
}

$id = (int)$_GET["id"];

// Traer tarea
$stmt = $conn->prepare("SELECT id, title, description, priority FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No se encontró la tarea.");
}

$task = $result->fetch_assoc();

// Si envía el formulario: actualizar
if (isset($_POST["update"])) {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $priority = $_POST["priority"];

    if ($title === "") {
        die("El título no puede estar vacío.");
    }

    $stmt2 = $conn->prepare("UPDATE tasks SET title = ?, description = ?, priority = ? WHERE id = ?");
    $stmt2->bind_param("sssi", $title, $description, $priority, $id);
    $stmt2->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Tarea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Editar Tarea</h3>

    <form method="POST">
        <label class="form-label">Título</label>
        <input type="text" name="title" class="form-control mb-2"
               value="<?= htmlspecialchars($task['title']) ?>" required>

        <label class="form-label">Descripción</label>
        <textarea name="description" class="form-control mb-2" rows="4"><?= htmlspecialchars($task['description']) ?></textarea>

        <label class="form-label">Prioridad</label>
        <select name="priority" class="form-control mb-3" required>
            <option value="Baja"  <?= $task['priority']=="Baja" ? "selected" : "" ?>>Baja</option>
            <option value="Media" <?= $task['priority']=="Media" ? "selected" : "" ?>>Media</option>
            <option value="Alta"  <?= $task['priority']=="Alta" ? "selected" : "" ?>>Alta</option>
        </select>

        <button name="update" class="btn btn-warning">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

</body>
</html>
