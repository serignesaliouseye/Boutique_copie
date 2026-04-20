<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - MonSaaS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Style personnalisé -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body.auth-page {
            background-color: #f4f6f9;
            height: 100vh;
        }

        .auth-card {
            padding: 30px;
            border-radius: 10px;
        }

        .auth-card h4 {
            margin-bottom: 20px;
        }

        .alert {
            font-size: 0.9rem;
        }
    </style>
</head>

<body class="auth-page">
    <div class="container h-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-md-4">
                <div class="card shadow auth-card">
                    <div class="card-body">
                        <h4 class="text-center">Connexion vendeur</h4>

                        <!-- Formulaire -->
                        <form action="../config/login.php" method="POST">

                            <!-- Affichage message d'erreur -->
                            <?php
                            session_start();
                            if (isset($_SESSION['error'])) {
                                echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                                unset($_SESSION['error']);
                            }
                            ?>

                            <div class="form-group">
                                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
                        </form>

                        <p class="text-center mt-3">
                            Pas encore de compte ? <a href="register.php">Créer un compte</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optionnel pour certains composants) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>