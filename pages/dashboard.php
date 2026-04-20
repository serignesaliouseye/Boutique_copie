<?php
session_start();
require_once '../config/db.php'; // connexion mysqli



if (!isset($_SESSION['boutique_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

$connexion = connectDb();
$boutique_id = (int) $_SESSION['boutique_id'];

/* 
   ENVOI SUGGESTION
 */
// if (isset($_POST['envoyer_suggestion'])) {
//     $message = trim($_POST['message'] ?? '');

//     if (!empty($message)) {
//         $to = "kanealiounebadara709@gmail.com";
//         $subject = "Suggestion vendeur - $nomBoutique";
//         $headers = "From: noreply@monsaas.com\r\n";
//         $headers .= "Content-Type: text/plain; charset=UTF-8";

//         $contenu = "Boutique : $nomBoutique\n";
//         $contenu .= "ID Boutique : $boutique_id\n\n";
//         $contenu .= "Message :\n$message";

//         mail($to, $subject, $contenu, $headers);

//         $successMessage = "Merci pour votre suggestion 🙏";
//     } else {
//         $errorMessage = "Le message ne peut pas être vide";
//     }
// }


/*
   STATISTIQUES
 */

/* Nombre de produits */
$nbProduits = 0;
$res = mysqli_query($connexion, "SELECT COUNT(*) AS total FROM produits WHERE boutique_id = $boutique_id");
if ($res) {
    $data = mysqli_fetch_assoc($res);
    $nbProduits = $data['total'];
}

/* Nombre de commandes */
$nbCommandes = 0;
$resCmd = mysqli_query($connexion, "SELECT COUNT(*) AS total FROM commandes WHERE boutique_id = $boutique_id");
if ($resCmd) {
    $data = mysqli_fetch_assoc($resCmd);
    $nbCommandes = $data['total'];
}

/* Récupérer le slug ou créer lien avec l'id */
$resSlug = mysqli_query($connexion, "SELECT slug, nom_boutique FROM boutiques WHERE id = $boutique_id");
$boutiqueData = mysqli_fetch_assoc($resSlug);
$slug = $boutiqueData['slug'] ?? $boutique_id;
$nomBoutique = $boutiqueData['nom_boutique'] ?? "Ma Boutique";
$lienBoutique = "http://localhost/boutique/dashboard/boutique.php?slug=$slug";
?>

<?php include 'header_vendeur.php' ?>
<style>
    body {
        background: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }

    .dashboard-title {
        font-weight: 600;
        color: #2c3e50;
    }

    .card-stat {
        border-radius: 15px;
        border: none;
        background: #fff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card-stat:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
    }

    .card-stat i {
        position: absolute;
        bottom: 15px;
        right: 15px;
        opacity: 0.15;
    }

    .card-stat h3 {
        font-size: 36px;
        margin: 10px 0;
        font-weight: 700;
    }

    .btn-copy {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: #fff;
        font-weight: 500;
    }

    .btn-copy:hover {
        opacity: 0.9;
    }

    .dashboard-actions a {
        min-width: 260px;
        margin: 10px;
    }

    textarea {
        resize: none;
    }
</style>


<div class="container mt-5">

    <h2 class="mb-4 dashboard-title">
        👋 Bienvenue, <?= htmlspecialchars($nomBoutique) ?>
    </h2>

    <div class="row text-center">

        <!-- Produits -->
        <div class="col-md-4 mb-4">
            <div class="card card-stat p-4">
                <strong>Produits</strong>
                <h3><?= $nbProduits ?></h3>
                <i class="fas fa-box fa-4x text-primary"></i>
            </div>
        </div>

        <!-- Commandes -->
        <div class="col-md-4 mb-4">
            <div class="card card-stat p-4">
                <strong>Commandes</strong>
                <h3><?= $nbCommandes ?></h3>
                <i class="fas fa-shopping-cart fa-4x text-warning"></i>
            </div>
        </div>

        <!-- Lien boutique -->
        <div class="col-md-4 mb-4">
            <div class="card card-stat p-4">
                <strong>Lien de votre boutique</strong>
                <input type="text" id="boutiqueLink"
                    class="form-control mt-3"
                    value="<?= $lienBoutique ?>" readonly>
                <button class="btn btn-copy btn-block mt-3" onclick="copierLien()">
                    <i class="fas fa-copy"></i> Copier le lien
                </button>
                <i class="fas fa-link fa-4x text-success"></i>
            </div>
        </div>

    </div>

    <!-- Actions -->
    <div class="dashboard-actions text-center mt-5">
        <a href="../dashboard/produits.php" class="btn btn-primary btn-lg">
            <i class="fas fa-boxes"></i> Gérer mes produits
        </a>

        <a href="../dashboard/affichage_commande.php" class="btn btn-dark btn-lg">
            <i class="fas fa-shopping-bag"></i> Gérer mes commandes
        </a>
    </div>

</div>
<!-- Suggestions -->


<script>
    function copierLien() {
        const texte = document.getElementById("boutiqueLink").value;

        if (navigator.clipboard) {
            navigator.clipboard.writeText(texte).then(() => {
                alert("Lien copié avec succès !");
            }).catch(() => {
                alert("Impossible de copier le lien");
            });
        } else {
            // Fallback anciens navigateurs
            const input = document.getElementById("boutiqueLink");
            input.select();
            document.execCommand("copy");
            alert("Lien copié !");
        }
    }
</script>