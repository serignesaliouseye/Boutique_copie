<?php
session_start();
require_once '../config/db.php';

$conn = connectDb();

// Vérifier que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $prix = (int)($_POST['prix'] ?? 0);
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));

    if (empty($nom) || $prix <= 0) {
        $_SESSION['error'] = "Veuillez remplir tous les champs correctement.";
        header('Location: ../pages/dashboard.php');
        exit;
    }

    // Vérifier la session utilisateur
    $boutique_id = $_SESSION['boutique_id'] ?? null;
    if (!$boutique_id) {
        $_SESSION['error'] = "Vous devez être connecté pour ajouter un produit.";
        header('Location: ../pages/login.php');
        exit;
    }

    // Gestion de l'image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = "Format d'image non autorisé. Utilisez JPG, PNG ou GIF.";
            header('Location: ../pages/dashboard.php');
            exit;
        }

        // Générer un nom unique pour l'image
        $filename = uniqid() . '.' . $ext;
        $destination = '../uploads/' . $filename; // Correct path from dashboard directory

        // Créer le dossier uploads si inexistant
        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0755, true);
        }

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $_SESSION['error'] = "Erreur lors de l'upload de l'image.";
            header('Location: ../pages/dashboard.php');
            exit;
        }
    } else {
        $_SESSION['error'] = "Veuillez sélectionner une image pour le produit.";
        header('Location: ../pages/dashboard.php');
        exit;
    }

    // Insertion dans la table produits
    $stmt = mysqli_prepare($conn, "INSERT INTO produits (boutique_id, nom, description, prix, image) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issis", $boutique_id, $nom, $description, $prix, $filename);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        $_SESSION['success'] = "Produit ajouté avec succès !";
        header('Location: ../pages/dashboard.php');
        exit;
    } else {
        $_SESSION['error'] = "Erreur lors de l'ajout du produit dans la base de données.";
        header('Location: ../pages/dashboard.php');
        exit;
    }

    mysqli_stmt_close($stmt);
} else {
    header('Location: ../pages/dashboard.php');
    exit;
}
