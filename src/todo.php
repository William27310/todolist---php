<?php

require_once "classes/Tasks.php";
session_start();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

    <?php foreach ($_SESSION['touteslestaches'] as $index => $taches) { ?>
        <div class="d-flex justify-content-center mt-3">
            <a href="action.php?action=toggle&index=<?= $index ?>" class="btn btn-<?= $taches->getisDone()==false ? "" : "outline-" ?>dark w-25 text-start"><?= $taches->getisDone()==false ? "" : '<i class="bi bi-check2 me-5"></i>' ?> <?= $taches->getTitle() ?> </a>
            <a href="action.php?action=delete&index=<?= $index ?>" class="btn btn-danger ms-2">Supprimer</a>
        </div>
    <?php } ?>

    <div class="text-center mt-5">
        <a href="index.php">Retour</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>