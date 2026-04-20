<?php
session_start();

/* 
   CONNEXION BDD
*/
$conn = mysqli_connect("localhost", "root", "", "boutique");
if (!$conn) {
    die("Erreur connexion BDD");
}

/* 
   SÉCURITÉ SESSION
*/
if (!isset($_SESSION['boutique_id'])) {
    header("Location: login.php");
    exit;
}
$boutique_id = (int) $_SESSION['boutique_id'];

/* 
   INITIALISATION FORMULAIRE
*/
$edit_mode = false;
$edit_product = [
    'id' => '',
    'nom' => '',
    'prix' => '',
    'description' => '',
    'image' => ''
];

/* 
   SI ON CLIQUE SUR MODIFIER
*/
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM produits WHERE id=? AND boutique_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $edit_id, $boutique_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $edit_mode = true;
        $edit_product = $row;
    }
    mysqli_stmt_close($stmt);
}

/* 
   AJOUT OU MODIFICATION
*/
if (isset($_POST['save'])) {
    $nom = mysqli_real_escape_string($conn, $_POST['nom_produit']);
    $prix = (int) $_POST['prix_produit'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $imagePath = $_POST['current_image'] ?? '';

    // Gérer la nouvelle image si uploadée
    if (!empty($_FILES['image']['name'])) {
        $dossier = "../uploads/";
        if (!is_dir($dossier)) mkdir($dossier, 0777, true);

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $dossier . $imageName);
        $imagePath = $imageName;
    }

    if (!empty($_POST['product_id'])) {
        // MODIFICATION
        $id = (int) $_POST['product_id'];
        $stmt = mysqli_prepare($conn, "UPDATE produits SET nom=?, prix=?, description=?, image=? WHERE id=? AND boutique_id=?");
        mysqli_stmt_bind_param($stmt, "sissii", $nom, $prix, $description, $imagePath, $id, $boutique_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } else {
        // AJOUT
        $stmt = mysqli_prepare($conn, "INSERT INTO produits (nom, prix, description, image, boutique_id) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sissi", $nom, $prix, $description, $imagePath, $boutique_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: produits.php");
    exit;
}

/* 
   SUPPRESSION PRODUIT
*/
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM produits WHERE id=? AND boutique_id=?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $boutique_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: produits.php");
    exit;
}

/* 
   LISTE PRODUITS
*/
$stmt = mysqli_prepare($conn, "SELECT * FROM produits WHERE boutique_id=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "i", $boutique_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produits = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

include '../pages/header_vendeur.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Boutique</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        img {
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <span class="navbar-brand">Dashboard Boutique</span>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- TABLE PRODUITS -->
            <div class="col-md-8 mb-4">
                <div class="card p-3">
                    <h4 class="mb-3">📦 Mes produits</h4>
                    <table class="table table-hover table-bordered bg-white">
                        <thead class="thead-dark">
                            <tr>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Prix</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($produits): foreach ($produits as $p): ?>
                                    <tr>
                                        <td>
                                            <?php if ($p['image']): ?>
                                                <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" width="60">
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($p['nom']) ?></td>
                                        <td><?= htmlspecialchars($p['description']) ?></td>
                                        <td><?= number_format($p['prix'], 0, ' ', ' ') ?> FCFA</td>
                                        <td>
                                            <a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                                            <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach;
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Aucun produit</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- FORMULAIRE AJOUT/MODIF -->
            <div class="col-md-4">
                <div class="card p-3">
                    <h4 class="mb-3"><?= $edit_mode ? "✏️ Modifier produit" : "➕ Ajouter produit" ?></h4>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($edit_product['id']) ?>">
                        <input type="hidden" name="current_image" value="<?= htmlspecialchars($edit_product['image']) ?>">

                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                            <?php if ($edit_product['image']): ?>
                                <img src="../uploads/<?= htmlspecialchars($edit_product['image']) ?>" width="80" class="mt-2">
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="nom_produit" class="form-control" value="<?= htmlspecialchars($edit_product['nom']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Prix</label>
                            <input type="number" name="prix_produit" class="form-control" value="<?= htmlspecialchars($edit_product['prix']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control"><?= htmlspecialchars($edit_product['description']) ?></textarea>
                        </div>

                        <button name="save" class="btn btn-success btn-block"><?= $edit_mode ? "Modifier" : "Ajouter" ?></button>
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>

</html>