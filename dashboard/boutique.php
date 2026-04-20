<?php
session_start();
require_once '../config/db.php';

$conn = connectDb();

if (!isset($_SESSION['boutique_id'])) {
    header('Location: login.php');
    exit;
}

$boutique_id = (int) $_SESSION['boutique_id'];

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int) $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 0;
    }
    $_SESSION['cart'][$product_id]++;
}

// Cart count
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Handle search
$search_term = '';
$where_clause = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = trim($_GET['search']);
    $where_clause = "AND nom LIKE ?";
}

$stmt = mysqli_prepare($conn, "SELECT * FROM boutiques WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $boutique_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$boutique = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Boutique | Chez <?= htmlspecialchars($boutique['nom_boutique']) ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background: linear-gradient(orange, white, green);
        }

        .navbar {
            box-shadow: 0 4px 10px rgba(0, 0, 0, .1);
        }

        .hero {
            background: linear-gradient(120deg, #28a745, #218838);
            color: white;
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 40px;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            height: 200px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
        }

        .price {
            font-weight: bold;
            color: #28a745;
            font-size: 18px;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto 30px auto;
        }

        .search-container .form-control {
            border: 2px solid #28a745;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 16px;
        }

        .search-container .form-control:focus {
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.2);
        }

        .search-container .btn {
            border-radius: 25px;
            padding: 10px 25px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <a class="navbar-brand font-weight-bold text-success" href="#">
            🛍 <?= htmlspecialchars($boutique['nom_boutique']) ?>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a href="#" class="nav-link"><i class="fas fa-store"></i> Boutique</a>
                </li>
                <div class="ml-auto">
                    <a href="../pages/panier.php" class="btn btn-outline-success">
                        <i class="fas fa-shopping-cart"></i> Panier (<?= $cart_count ?>)
                    </a>
                </div>
            </ul>
        </div>
    </nav>

    <!-- HERO -->
    <div class="container mt-4">
        <div class="hero text-center">
            <h1>Bienvenue chez <?= htmlspecialchars($boutique['nom_boutique']) ?></h1>
            <p>Découvrez nos meilleurs produits au meilleur prix</p>

            <p>Commandez facilement • Livraison rapide • Paiement via WhatsApp</p>

        </div>

        <!-- BARRE DE RECHERCHE -->
        <div class="search-container mb-4">
            <form method="GET" action="" class="search-form">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($search_term) ?>">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PRODUITS -->
        <div class="row">

            <?php
            if ($search_term) {
                $search_param = "%" . $search_term . "%";
                $stmt = mysqli_prepare($conn, "SELECT * FROM produits WHERE boutique_id=? AND nom LIKE ? ORDER BY id DESC");
                mysqli_stmt_bind_param($stmt, "is", $boutique_id, $search_param);
            } else {
                $stmt = mysqli_prepare($conn, "SELECT * FROM produits WHERE boutique_id=? ORDER BY id DESC");
                mysqli_stmt_bind_param($stmt, "i", $boutique_id);
            }
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $produits = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_stmt_close($stmt);

            if ($produits):
                foreach ($produits as $p):
            ?>

                    <div class="col-md-4 mb-4">
                        <div class="card product-card">
                            <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                            <div class="card-body text-center">
                                <h5><?= htmlspecialchars($p['nom']) ?></h5>
                                <p class="text-muted"><?= htmlspecialchars($p['description']) ?></p>
                                <div class="price mb-3">
                                    <?= number_format($p['prix'], 0, ',', ' ') ?> FCFA
                                </div>
                                <div class="d-flex justify-content-between">
                                    <form method="post" class="mr-2">
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-success">
                                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                                        </button>
                                    </form>
                                    <a href="../pages/product_detail.php?id=<?= $p['id'] ?>" class="btn btn-info">
                                        <i class="fas fa-info-circle"></i> Détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach;
            else: ?>
                <div class="col-12 text-center">
                    <p>Aucun produit disponible.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center p-3 mt-5">
        © <?= date('Y') ?> Chez Alioune • Boutique en ligne
    </footer>

</body>

</html>