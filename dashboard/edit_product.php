<?php
session_start();
require_once '../config/db.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Vérifier ID produit
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Produit non spécifié.";
    header('Location: produits.php');
    exit;
}

$produit_id = (int) $_GET['id'];

/* 🔹 Récupérer le produit UNIQUEMENT
   s’il appartient à la boutique de l’utilisateur */
$conn = connectDb();
$stmt = mysqli_prepare($conn, "
    SELECT p.*
    FROM produits p
    JOIN boutiques b ON p.boutique_id = b.id
    WHERE p.id = ? AND b.user_id = ?
");
mysqli_stmt_bind_param($stmt, "ii", $produit_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produit = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);



/* 🔹 Traitement modification */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = (int) $_POST['prix'];

    if (empty($nom) || $prix <= 0) {
        $_SESSION['error'] = "Champs invalides.";
        header("Location: edit_product.php?id=$produit_id");
        exit;
    }

    // Image
    $image = $produit['image'];

    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = "Format image invalide.";
            header("Location: edit_product.php?id=$produit_id");
            exit;
        }

        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/$image");

        if ($produit['image'] && file_exists("../uploads/" . $produit['image'])) {
            unlink("../uploads/" . $produit['image']);
        }
    }

    // Update
    $stmt = mysqli_prepare($conn, "
        UPDATE produits
        SET nom=?, description=?, prix=?, image=?
        WHERE id=?
    ");
    mysqli_stmt_bind_param($stmt, "ssdsi", $nom, $description, $prix, $image, $produit_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['success'] = "Produit modifié avec succès.";
    header('Location: produits.php');
    exit;
}
