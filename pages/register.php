<?php
session_start();

// Récupération des anciennes valeurs et des erreurs
$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Créer votre boutique | MonSaaS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Style -->
    <style>
        body {
            background: #f4f6f9;
        }

        .register-box {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 10px;
            color: #333;
        }

        small.text-danger {
            display: block;
        }
    </style>
</head>

<body>

    <div class="container register-box">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-2">Créer votre boutique</h3>
                        <p class="text-center text-muted">
                            Lancez votre boutique en ligne et vendez via WhatsApp
                        </p>

                        <form action="../config/register.php" method="POST">

                            <!-- INFORMATIONS PERSONNELLES -->
                            <div class="section-title">Informations personnelles</div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Nom</label>
                                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($old['nom'] ?? '') ?>" required>
                                    <?php if (isset($errors['nom'])): ?>
                                        <small class="text-danger"><?= $errors['nom'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Prénom</label>
                                    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($old['prenom'] ?? '') ?>" required>
                                    <?php if (isset($errors['prenom'])): ?>
                                        <small class="text-danger"><?= $errors['prenom'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Téléphone (WhatsApp)</label>
                                    <input type="tel" name="telephone" class="form-control" placeholder="+221..." value="<?= htmlspecialchars($old['telephone'] ?? '') ?>" required>
                                    <?php if (isset($errors['telephone'])): ?>
                                        <small class="text-danger"><?= $errors['telephone'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                                    <?php if (isset($errors['email'])): ?>
                                        <small class="text-danger"><?= $errors['email'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- INFORMATIONS BOUTIQUE -->
                            <div class="section-title">Informations de la boutique</div>

                            <div class="form-group">
                                <label>Nom de la boutique</label>
                                <input type="text" name="boutique_nom" class="form-control" value="<?= htmlspecialchars($old['boutique_nom'] ?? '') ?>" required>
                                <?php if (isset($errors['boutique_nom'])): ?>
                                    <small class="text-danger"><?= $errors['boutique_nom'] ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label>URL personnalisée</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">monsaas.com/boutique/</span>
                                    </div>
                                    <input type="text" name="slug" class="form-control" placeholder="ma-boutique" value="<?= htmlspecialchars($old['slug'] ?? '') ?>" required>
                                </div>
                                <?php if (isset($errors['slug'])): ?>
                                    <small class="text-danger"><?= $errors['slug'] ?></small>
                                <?php endif; ?>
                                <small class="text-muted">
                                    Lettres minuscules, sans espace
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Catégorie</label>
                                <select name="categorie" class="form-control" required>
                                    <option value="">-- Sélectionner --</option>
                                    <option <?= (isset($old['categorie']) && $old['categorie'] == 'Alimentation') ? 'selected' : '' ?>>Alimentation</option>
                                    <option <?= (isset($old['categorie']) && $old['categorie'] == 'Mode') ? 'selected' : '' ?>>Mode</option>
                                    <option <?= (isset($old['categorie']) && $old['categorie'] == 'Électronique') ? 'selected' : '' ?>>Électronique</option>
                                    <option <?= (isset($old['categorie']) && $old['categorie'] == 'Cosmétique') ? 'selected' : '' ?>>Cosmétique</option>
                                    <option <?= (isset($old['categorie']) && $old['categorie'] == 'Autre') ? 'selected' : '' ?>>Autre</option>
                                </select>
                                <?php if (isset($errors['categorie'])): ?>
                                    <small class="text-danger"><?= $errors['categorie'] ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label>Description de la boutique</label>
                                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                            </div>

                            <!-- LOCALISATION -->
                            <div class="section-title">Localisation</div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label>Pays</label>
                                    <input type="text" name="pays" class="form-control" value="<?= htmlspecialchars($old['pays'] ?? 'Sénégal') ?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Ville</label>
                                    <input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($old['ville'] ?? '') ?>">
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Adresse</label>
                                    <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($old['adresse'] ?? '') ?>">
                                </div>
                            </div>

                            <!-- SÉCURITÉ -->
                            <div class="section-title">Sécurité</div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Mot de passe</label>
                                    <input type="password" name="password" class="form-control" required>
                                    <?php if (isset($errors['password'])): ?>
                                        <small class="text-danger"><?= $errors['password'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Confirmer mot de passe</label>
                                    <input type="password" name="password_confirm" class="form-control" required>
                                    <?php if (isset($errors['password_confirm'])): ?>
                                        <small class="text-danger"><?= $errors['password_confirm'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- CONDITIONS -->
                            <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" required>
                                <label class="form-check-label">
                                    J’accepte les conditions d’utilisation
                                </label>
                            </div>

                            <!-- ACTION -->
                            <button type="submit" class="btn btn-success btn-block btn-lg">
                                Créer ma boutique
                            </button>

                            <p class="text-center mt-3">
                                Déjà un compte ?
                                <a href="login.php">Se connecter</a>
                            </p>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>