<?php

require_once '../config/db.php';

$conn = connectDb();

if (!isset($_SESSION['boutique_id'])) {
    header('Location: login.php');
    exit;
}

$boutique_id = (int) $_SESSION['boutique_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM boutiques WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $boutique_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$boutique = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?= htmlspecialchars($boutique['nom_boutique']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- CSS personnalisé -->
    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .card-stat {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
            transition: transform 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-5px);
        }

        .card-stat h3 {
            font-size: 2.2rem;
            margin: 0;
        }

        .card-stat strong {
            font-size: 1.1rem;
            color: #555;
        }

        .btn-copy {
            background-color: #28a745;
            color: #fff;
        }

        .btn-copy:hover {
            background-color: #218838;
            color: #fff;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <a class="navbar-brand" href="#">MonSaaS</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active"><a class="nav-link" href="../pages/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="../dashboard/produits.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="../dashboard/boutique.php">Boutique</a></li>
                <li class="nav-item"><a class="nav-link" href="../pages/login.php">Logout</a></li>
            </ul>
        </div>
    </nav>