<?php include("config/db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Gestor de Tareas</h2>

    <a href="create.php" class="btn btn-primary mb-3">Nueva Tarea</a>

    <table class="table table-bordered">
        <tr class="table-dark">
            <th>Título</th>
            <th>Descripción</th>
            <th>Prioridad</th>
            <th>Acciones</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
        while($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['title'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>
                <span class="badge 
                    <?= $row['priority']=='Alta' ? 'bg-danger' : 
                        ($row['priority']=='Media' ? 'bg-warning text-dark' : 'bg-success') ?>">
                    <?= $row['priority'] ?>
                </span>
            </td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
