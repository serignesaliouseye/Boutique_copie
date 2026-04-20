<?php
session_start();
require_once 'db.php'; // connexion PDO

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 1️⃣ Nettoyage données
function clean($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$email = clean($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// 2️⃣ Validation
if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Veuillez remplir tous les champs.";
    header('Location: login.html');
    exit;
}

// Email valide
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Adresse email invalide.";
    header('Location: login.php');
    exit;
}

// 3️⃣ Vérifier l'utilisateur
$conn = connectDb();
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    $_SESSION['error'] = "Email ou mot de passe incorrect.";
    header('Location: login.html');
    exit;
}

// 4️⃣ Vérifier le mot de passe
if (!password_verify($password, $user['password'])) {
    $_SESSION['error'] = "Email ou mot de passe incorrect.";
    header('Location: login.html');
    exit;
}

// 5️⃣ Vérifier si le compte est actif
if ($user['status'] !== 'actif') {
    $_SESSION['error'] = "Votre compte est suspendu.";
    header('Location: login.html');
    exit;
}

// 6️⃣ Récupérer la boutique du vendeur
$stmt = mysqli_prepare($conn, "SELECT * FROM boutiques WHERE user_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$boutique = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 7️⃣ Créer session
$_SESSION['user_id'] = $user['id'];
$_SESSION['prenom'] = $user['prenom'];
$_SESSION['boutique_id'] = $boutique['id'] ?? null;
$_SESSION['slug'] = $boutique['slug'] ?? null;

// 8️⃣ Redirection vers le dashboard
header('Location: ../pages/dashboard.php');
exit;
