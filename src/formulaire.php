<?php
var_dump($_POST);

$regName = "/^[a-zA-Zàèé\-]+$/";
$regEmail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $errors = [];

    if (isset($_POST['prenom'])) {
        if (empty($_POST['prenom'])) {
            $errors['prenom'] = 'Prénom Obligatoire !';
        } else if (!preg_match($regName, $_POST['prenom'])) {
            $errors['prenom'] = 'Caractère non autorisé';
        }
    }

    if (isset($_POST['nom'])) {
        if (empty($_POST['nom'])) {
            $errors['nom'] = 'Nom Obligatoire !';
        } else if (!preg_match($regName, $_POST['nom'])) {
            $errors['nom'] = 'Caractère non autorisé';
        }
    }

    if (isset($_POST['email'])) {
        if (empty($_POST['email'])) {
            $errors['email'] = 'E-mail Obligatoire !';
        } else if (!preg_match($regEmail, $_POST['nom'])) {
            $errors['email'] = 'Caractère non autorisé';
        }
    }

    if (empty($_POST['genre'])) {
        $errors['genre'] = 'Veuillez choisir un genre !';
    }

    if (!isset($_POST['pays'])) {
        $errors['pays'] = 'Veuillez choisir votre pays !';
    }

    if (!isset($_POST["cgu"])) {
        $errors['cgu'] = 'Veuillez valider les CGU !';
    }

    var_dump($errors);
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>$_POST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="container-fluid mt-5">

    <div class="row justify-content-around">
        <div class="col-10">
            <h1>Votre formulaire de contact préférée !</h1>
            <h6>oui oui..</h6>
        </div>
    </div>

    <form action="" method="post" novalidate>
        <div class="row justify-content-around mt-4">
            <div class="col-sm-4">
                <div><label for="basic-url" class="fw-bold">Prénom</label></div>
                <div class="mb-2"><span class="text-danger fw-bold"><?= $errors["prenom"] ?? '' ?></span></div>
                <input type="text" class="form-control" placeholder="Prénom" aria-label="Prénom" name="prenom" value="<?= $_POST["prenom"] ?? "" ?>">
            </div>
            <div class="col-sm-4">
                <div><label for="basic-url" class="fw-bold">Nom</label></div>
                <div class="mb-2"><span class="text-danger fw-bold"><?= $errors["nom"] ?? '' ?></span></div>
                <input type="text" name="nom" class="form-control" placeholder="Nom" aria-label="Nom" value="<?= $_POST["nom"] ?? "" ?>">
            </div>
        </div>

        <div class="row justify-content-around mt-4">
            <div class="col-10">
                <div><label for="basic-url" class="fw-bold">E-mail</label></div>
                <div class="mb-2"><span class="text-danger fw-bold"><?= $errors["email"] ?? '' ?></span></div>
                <input type="email" class="form-control" id="inputEmail4" placeholder="E-mail" aria-label="E-mail" name="email" value="<?= $_POST["email"] ?? "" ?>">
            </div>
        </div>

        <div class="row justify-content-around mt-4">
            <div class="col-10">
                <label for="basic-url" class="fw-bold">Genre :</label>
                <div class="mb-3">
                    <span class="text-danger fw-bold"><?= $errors["genre"] ?? '' ?></span>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="genre" id="radioDefault1" value="homme">
                    <label class="form-check-label" for="radioDefault1">
                        Homme
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="genre" id="radioDefault2" value="femme">
                    <label class="form-check-label" for="radioDefault2">
                        Femme
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="genre" id="radioDefault2" value="autre">
                    <label class="form-check-label" for="radioDefault2">
                        Autre
                    </label>
                </div>
            </div>
        </div>

        <div class="row justify-content-around mt-4">
            <div class="col-10">
                <label for="basic-url" class="fw-bold">Pays :</label><div class="mb-3"><span class="text-danger fw-bold"><?= $errors["pays"] ?? '' ?></span></div>
                <select name="pays" class="form-select" aria-label="Default select example">
                    <option selected disabled>Veuillez sélectionner un pays</option>
                    <option value="1">france</option>
                    <option value="2">espagne</option>
                    <option value="3">portugal</option>
                </select>
            </div>
        </div>

        <div class="row justify-content-around mt-4">
            <div class="col-10">
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 200px"></textarea>
                    <label for="floatingTextarea2">Message</label>
                </div>
            </div>
        </div>

        <div class="row justify-content-around mt-4">
            <div class="col-10">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="" id="checkDefault" name="cgu">
                    <div><label class="form-check-label fw-bold" for="checkDefault" onclick="changeMessage()">
                            T'acceptes la CGU parce que ta pas le choix !
                        </label></div><span class="text-danger fw-bold"><?= $errors["cgu"] ?? '' ?></span>
                </div>
                <button type="submit" class="btn btn-outline-primary mt-2">Entrer</button>
            </div>
        </div>
    </form>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</html>