<?php
session_start();
require_once '../config/db.php';

$conn = connectDb();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM produits WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    header('Location: index.php');
    exit;
}

// Cart count
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails du produit - <?= htmlspecialchars($product['nom']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">MonSaaS</a>
        <div class="ml-auto">
            <a href="panier.php" class="btn btn-outline-primary">
                Panier (<?= $cart_count ?>)
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['nom']) ?>" class="img-fluid">
            </div>
            <div class="col-md-6">
                <h1><?= htmlspecialchars($product['nom']) ?></h1>
                <p class="text-muted"><?= htmlspecialchars($product['description']) ?></p>
                <h3 class="text-success"><?= number_format($product['prix'], 0, ',', ' ') ?> FCFA</h3>
                <form method="post" action="../dashboard/boutique.php">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" name="add_to_cart" class="btn btn-success btn-lg">
                        <i class="fas fa-cart-plus"></i> Ajouter au panier
                    </button>
                </form>
                <a href="../dashboard/boutique.php" class="btn btn-secondary mt-2">Retour à la boutique</a>
            </div>
        </div>
    </div>
</body>

</html>