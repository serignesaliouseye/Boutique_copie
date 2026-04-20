<?php
session_start();
require_once '../config/db.php';

$connexion = connectDb();

/* =========================
   SÉCURITÉ
========================= */
if (!isset($_SESSION['boutique_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

$boutique_id = (int) $_SESSION['boutique_id'];

/* =========================
   NOMBRE DE PRODUITS
========================= */
$nbProduits = 0;
$resProduits = mysqli_query(
    $connexion,
    "SELECT COUNT(*) AS total FROM produits WHERE boutique_id = $boutique_id"
);
if ($resProduits) {
    $data = mysqli_fetch_assoc($resProduits);
    $nbProduits = $data['total'];
}

/* =========================
   NOMBRE DE COMMANDES
========================= */
$nbCommandes = 0;
$resCmd = mysqli_query(
    $connexion,
    "SELECT COUNT(*) AS total FROM commandes WHERE boutique_id = $boutique_id"
);
if ($resCmd) {
    $data = mysqli_fetch_assoc($resCmd);
    $nbCommandes = $data['total'];
}

/* =========================
   LIEN BOUTIQUE
========================= */
$lienBoutique = "http://localhost/boutique/public/boutique.php?id=" . $boutique_id;
