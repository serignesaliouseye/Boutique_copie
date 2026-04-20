<?php
session_start();
require_once 'db.php'; // connexion mysqli via connectDb()

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/register.php');
    exit;
}

// Fonction pour nettoyer les données
function clean($data)
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Récupération des données
$nom        = clean($_POST['nom'] ?? '');
$prenom     = clean($_POST['prenom'] ?? '');
$email      = clean($_POST['email'] ?? '');
$telephone  = clean($_POST['telephone'] ?? '');
$password   = $_POST['password'] ?? '';
$confirm    = $_POST['password_confirm'] ?? '';
$nomBoutique = clean($_POST['boutique_nom'] ?? '');
$categorie   = clean($_POST['categorie'] ?? '');
$description = clean($_POST['description'] ?? '');
$pays        = clean($_POST['pays'] ?? '');
$ville       = clean($_POST['ville'] ?? '');
$adresse     = clean($_POST['adresse'] ?? '');

// Tableau pour stocker les erreurs
$errors = [];

// Validation des champs
if (empty($nom)) $errors['nom'] = "Le nom est obligatoire.";
if (empty($prenom)) $errors['prenom'] = "Le prénom est obligatoire.";
if (empty($email)) $errors['email'] = "L'email est obligatoire.";
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Adresse email invalide.";
if (empty($telephone)) $errors['telephone'] = "Le téléphone est obligatoire.";
if (empty($password)) $errors['password'] = "Le mot de passe est obligatoire.";
elseif (strlen($password) < 6) $errors['password'] = "Mot de passe trop court (min 6 caractères).";
if ($password !== $confirm) $errors['password_confirm'] = "Les mots de passe ne correspondent pas.";
if (empty($nomBoutique)) $errors['boutique_nom'] = "Le nom de la boutique est obligatoire.";

// Si erreurs, on stocke et on revient au formulaire
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST; // pour pré-remplir le formulaire
    header('Location: ../pages/register.php');
    exit;
}

// Fonction pour créer le slug
function createSlug($name)
{
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

$baseSlug = createSlug($nomBoutique);
$slug = $baseSlug;

// Connexion
$conn = connectDb();

// Vérification unicité du slug
$counter = 1;
while (true) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM boutiques WHERE slug = ?");
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        break;
    }
    mysqli_stmt_close($stmt);
    $slug = $baseSlug . '-' . $counter;
    $counter++;
}

// Vérification unicité email
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    $_SESSION['errors'] = ['email' => "Cet email est déjà utilisé."];
    $_SESSION['old'] = $_POST;
    header('Location: ../pages/register.php');
    exit;
}
mysqli_stmt_close($stmt);

// Hash du mot de passe
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Début transaction
mysqli_begin_transaction($conn);

// Insérer utilisateur
$stmt = mysqli_prepare($conn, "INSERT INTO users (nom, prenom, email, telephone, password) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nom, $prenom, $email, $telephone, $passwordHash);
mysqli_stmt_execute($stmt);
$user_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Insérer boutique
$stmt = mysqli_prepare($conn, "
    INSERT INTO boutiques (user_id, nom_boutique, slug, categorie, description, pays, ville, adresse)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
mysqli_stmt_bind_param($stmt, "isssssss", $user_id, $nomBoutique, $slug, $categorie, $description, $pays, $ville, $adresse);
mysqli_stmt_execute($stmt);
$boutique_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Commit
mysqli_commit($conn);

// Connexion automatique
$_SESSION['user_id'] = $user_id;
$_SESSION['prenom'] = $prenom;
$_SESSION['boutique_id'] = $boutique_id;
$_SESSION['slug'] = $slug;

header('Location: ../pages/dashboard.php');
exit;
