<?php

$host = "localhost";
$db = "gestion_users";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die($e->getMessage());
}

/*************************
AJOUT
 *************************/
if (isset($_POST['ajouter'])) {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $sql = $pdo->prepare("INSERT INTO utilisateurs(nom,email,telephone)
                          VALUES(?,?,?)");
    $sql->execute([$nom, $email, $telephone]);

    header("Location:index.php");
}

/*************************
SUPPRESSION
 *************************/
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    $sql = $pdo->prepare("DELETE FROM utilisateurs WHERE id=?");
    $sql->execute([$id]);

    header("Location:index.php");
}

/*************************
MODIFICATION
 *************************/
if (isset($_POST['modifier'])) {

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    $sql = $pdo->prepare("UPDATE utilisateurs
                          SET nom=?,email=?,telephone=?
                          WHERE id=?");

    $sql->execute([$nom, $email, $telephone, $id]);

    header("Location:index.php");
}

/*************************
AFFICHAGE DONNEES MODIFIER
 *************************/
$edit = false;

if (isset($_GET['edit'])) {

    $edit = true;

    $id = $_GET['edit'];

    $sql = $pdo->prepare("SELECT * FROM utilisateurs WHERE id=?");
    $sql->execute([$id]);

    $user = $sql->fetch();
}

/*************************
LISTE
 *************************/

$liste = $pdo->query("SELECT * FROM utilisateurs ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <title>Gestion des utilisateurs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h3>Gestion des utilisateurs</h3>
            </div>

            <div class="card-body">

                <form method="post">

                    <input type="hidden" name="id" value="<?= $edit ? $user['id'] : '' ?>">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label>Nom</label>
                            <input
                                type="text"
                                name="nom"
                                class="form-control"
                                required
                                value="<?= $edit ? $user['nom'] : '' ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required
                                value="<?= $edit ? $user['email'] : '' ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Téléphone</label>
                            <input
                                type="text"
                                name="telephone"
                                class="form-control"
                                required
                                value="<?= $edit ? $user['telephone'] : '' ?>">
                        </div>

                    </div>

                    <?php if ($edit) { ?>

                        <button class="btn btn-warning" name="modifier">
                            Modifier
                        </button>

                        <a href="index.php" class="btn btn-secondary">
                            Annuler
                        </a>

                    <?php } else { ?>

                        <button class="btn btn-success" name="ajouter">
                            Ajouter
                        </button>

                    <?php } ?>

                </form>

                <hr>

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th width="180">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($row = $liste->fetch()) { ?>

                            <tr>

                                <td><?= $row['id'] ?></td>

                                <td><?= $row['nom'] ?></td>

                                <td><?= $row['email'] ?></td>

                                <td><?= $row['telephone'] ?></td>

                                <td>

                                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                        Modifier
                                    </a>

                                    <a href="?delete=<?= $row['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Supprimer cet utilisateur ?')">
                                        Supprimer
                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>