<?php
session_start();
require_once '../config/db.php'; // Fonction connectDb()

$conn = connectDb();

// Vérifier si le vendeur est connecté
if (!isset($_SESSION['boutique_id'])) {
    header("Location: login.php");
    exit;
}

$boutique_id = (int) $_SESSION['boutique_id'];

// Gérer la commande
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['commander'])) {
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    if (empty($nom) || empty($telephone) || empty($adresse)) {
        $error = "Veuillez remplir tous les champs.";
    } elseif (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        $error = "Votre panier est vide.";
    } else {
        // Calcul du total et préparation du message WhatsApp
        $total = 0;
        $message = "Nouvelle commande :\n";
        $message .= "Nom: $nom\nTéléphone: $telephone\nAdresse: $adresse\n\nProduits:\n";

        // Parcourir le panier pour calculer total et message
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = mysqli_prepare($conn, "SELECT nom, prix FROM produits WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $product_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $produit = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($produit) {
                $subtotal = $produit['prix'] * $quantity;
                $total += $subtotal;
                $message .= "- {$produit['nom']} (x$quantity) : " . number_format($subtotal, 0, ',', ' ') . " FCFA\n";
            }
        }

        // 1️⃣ Enregistrer la commande dans la table commandes
        $stmt = mysqli_prepare($conn, "INSERT INTO commandes (boutique_id, client_nom, client_telephone, client_adresse, total) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isssi", $boutique_id, $nom, $telephone, $adresse, $total);
        mysqli_stmt_execute($stmt);
        $commande_id = mysqli_insert_id($conn); // Récupère l'ID de la commande
        mysqli_stmt_close($stmt);

        // 2️⃣ Enregistrer les produits de la commande
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $stmt = mysqli_prepare($conn, "SELECT prix FROM produits WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $product_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $produit = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($produit) {
                $prix = $produit['prix'];
                $stmt = mysqli_prepare($conn, "INSERT INTO commande_produits (commande_id, produit_id, quantite, prix) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iiii", $commande_id, $product_id, $quantity, $prix);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        // 3️⃣ Récupérer le numéro WhatsApp du vendeur
        $stmt = mysqli_prepare($conn, "SELECT users.telephone FROM users JOIN boutiques ON users.id = boutiques.user_id WHERE boutiques.id = ?");
        mysqli_stmt_bind_param($stmt, "i", $boutique_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $vendeur = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$vendeur) {
            $error = "Impossible de récupérer le vendeur.";
        } else {
            $message .= "\nTotal: " . number_format($total, 0, ',', ' ') . " FCFA";
            $numero = preg_replace('/\D/', '', $vendeur['telephone']); // Nettoyer numéro
            $whatsapp_url = "https://wa.me/$numero?text=" . urlencode($message);

            // Vider le panier
            unset($_SESSION['cart']);

            // Rediriger vers WhatsApp
            header("Location: $whatsapp_url");
            exit;
        }
    }
}

// Récupérer les produits du panier
$cart_items = [];
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = mysqli_prepare($conn, "SELECT id, nom, prix, image FROM produits WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $product_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $produit = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($produit) {
            $subtotal = $produit['prix'] * $quantity;
            $total += $subtotal;
            $cart_items[] = [
                'id' => $produit['id'],
                'nom' => $produit['nom'],
                'prix' => $produit['prix'],
                'image' => $produit['image'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Nombre total de produits dans le panier
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Panier - MonSaaS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
        <h3>Votre panier</h3>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <p>Votre panier est vide.</p>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="../uploads/<?= htmlspecialchars($item['image']) ?>"
                                            alt="<?= htmlspecialchars($item['nom']) ?>"
                                            style="width:50px;height:50px;object-fit:cover;">
                                        <?= htmlspecialchars($item['nom']) ?>
                                    </td>
                                    <td><?= number_format($item['prix'], 0, ',', ' ') ?> FCFA</td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= number_format($item['subtotal'], 0, ',', ' ') ?> FCFA</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <h4>Total: <?= number_format($total, 0, ',', ' ') ?> FCFA</h4>
                </div>

                <div class="col-md-4">
                    <h4>Informations de livraison</h4>
                    <form method="post">
                        <div class="form-group">
                            <label for="nom">Nom complet</label>
                            <input type="text" name="nom" id="nom" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" name="telephone" id="telephone" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="adresse">Adresse</label>
                            <textarea name="adresse" id="adresse" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" name="commander" class="btn btn-success btn-block">
                            Commander via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>