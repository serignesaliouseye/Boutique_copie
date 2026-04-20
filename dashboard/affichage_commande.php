<?php
session_start();
require_once '../config/db.php';

$conn = connectDb();

/* 
   SÉCURITÉ
 */
if (!isset($_SESSION['boutique_id'])) {
    header("Location: login.php");
    exit;
}

$boutique_id = (int) $_SESSION['boutique_id'];

/* 
   CHANGER STATUT
 */
if (isset($_GET['livrer'])) {
    $commande_id = (int) $_GET['livrer'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE commandes SET statut='livrée' WHERE id=? AND boutique_id=?"
    );
    mysqli_stmt_bind_param($stmt, "ii", $commande_id, $boutique_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: affichage_commande.php");
    exit;
}

/* 
   RÉCUPÉRER COMMANDES
 */
$commandes = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM commandes WHERE boutique_id=? ORDER BY date_commande DESC"
);
mysqli_stmt_bind_param($stmt, "i", $boutique_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($cmd = mysqli_fetch_assoc($result)) {

    /* Produits de la commande */
    $produits = [];

    $stmtP = mysqli_prepare(
        $conn,
        "SELECT p.nom, cp.quantite, cp.prix
         FROM commande_produits cp
         JOIN produits p ON p.id = cp.produit_id
         WHERE cp.commande_id = ?"
    );
    mysqli_stmt_bind_param($stmtP, "i", $cmd['id']);
    mysqli_stmt_execute($stmtP);
    $resP = mysqli_stmt_get_result($stmtP);

    while ($p = mysqli_fetch_assoc($resP)) {
        $produits[] = $p;
    }
    mysqli_stmt_close($stmtP);

    $cmd['produits'] = $produits;
    $commandes[] = $cmd;
}

mysqli_stmt_close($stmt);

include '../pages/header_vendeur.php';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Commandes - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .badge-livree {
            background: #28a745;
        }

        .badge-nouvelle {
            background: #ffc107;
        }
    </style>
</head>

<body>

    <div class="container mt-4">

        <h3 class="mb-4">📦 Commandes clients</h3>

        <table class="table table-bordered table-hover bg-white">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($commandes as $cmd): ?>
                    <tr>
                        <td><?= $cmd['id'] ?></td>
                        <td><?= htmlspecialchars($cmd['client_nom']) ?></td>
                        <td><?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA</td>
                        <td>
                            <?php if ($cmd['statut'] === 'livrée'): ?>
                                <span class="badge badge-livree">Livrée</span>
                            <?php else: ?>
                                <span class="badge badge-nouvelle">Non livrée</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                        <td>
                            <!-- Voir détails -->
                            <button class="btn btn-info btn-sm"
                                data-toggle="modal"
                                data-target="#modal<?= $cmd['id'] ?>">
                                Détails
                            </button>

                            <!-- Livrer -->
                            <?php if ($cmd['statut'] !== 'livrée'): ?>
                                <a href="?livrer=<?= $cmd['id'] ?>"
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Marquer comme livrée ?')">
                                    Livrée
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- MODAL DÉTAIL -->
                    <div class="modal fade" id="modal<?= $cmd['id'] ?>">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        Commande #<?= $cmd['id'] ?>
                                    </h5>
                                    <button class="close" data-dismiss="modal">&times;</button>
                                </div>

                                <div class="modal-body">
                                    <p><strong>Client :</strong> <?= htmlspecialchars($cmd['client_nom']) ?></p>
                                    <p><strong>Téléphone :</strong> <?= htmlspecialchars($cmd['client_telephone']) ?></p>
                                    <p><strong>Adresse :</strong> <?= htmlspecialchars($cmd['client_adresse']) ?></p>

                                    <hr>

                                    <h6>Produits commandés :</h6>

                                    <ul>
                                        <?php foreach ($cmd['produits'] as $p): ?>
                                            <li>
                                                <?= htmlspecialchars($p['nom']) ?>
                                                (x<?= $p['quantite'] ?>) —
                                                <?= number_format($p['prix'], 0, ',', ' ') ?> FCFA
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>

                                    <hr>
                                    <strong>Total :</strong>
                                    <?= number_format($cmd['total'], 0, ',', ' ') ?> FCFA
                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>