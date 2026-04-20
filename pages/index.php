<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MonSaaS – Vendez via WhatsApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(120deg, #1d2671, #c33764);
            color: white;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* FEATURES */
        .feature-card {
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            transition: transform .3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-icon {
            font-size: 40px;
            color: #c33764;
        }

        /* CTA */
        .cta {
            background: #1d2671;
            color: white;
        }

        footer {
            background: #111;
            color: #bbb;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="#">MonSaaS</a>

            <div class="ml-auto">
                <a href="login.php" class="btn btn-outline-light mr-2">Connexion</a>
                <a href="register.php" class="btn btn-primary">Créer ma boutique</a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero text-center">
        <div class="container">
            <h1>Créez votre boutique et vendez via WhatsApp</h1>
            <h2>Fini les statuts produits à répétition</h2>
            <p class="mt-3">
                Une solution simple pour les vendeurs africains.<br>
                Pas de site compliqué. Pas de frais cachés.
            </p>
            <div class="mt-4">
                <a href="register.php" class="btn btn-success btn-lg mr-2">
                    <i class="fas fa-store"></i> Créer ma boutique
                </a>
                <a href="#features" class="btn btn-outline-light btn-lg">
                    Découvrir
                </a>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="container py-5 text-center">
        <h2 class="mb-5 font-weight-bold">Pourquoi choisir MonSaaS ?</h2>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 h-100">
                    <i class="fas fa-store feature-icon mb-3"></i>
                    <h5>Boutique personnalisée</h5>
                    <p>
                        Chaque vendeur dispose de sa propre boutique avec lien unique.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 h-100">
                    <i class="fas fa-link feature-icon mb-3"></i>
                    <h5>Lien partageable</h5>
                    <p>
                        Partagez votre boutique sur WhatsApp, Facebook et Instagram.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 h-100">
                    <i class="fab fa-whatsapp feature-icon mb-3"></i>
                    <h5>Commandes via WhatsApp</h5>
                    <p>
                        Les clients commandent et discutent directement avec vous.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta py-5 text-center">
        <div class="container">
            <h2 class="font-weight-bold">Prêt à vendre en ligne ?</h2>
            <p class="mt-2">
                Créez votre boutique en moins de 2 minutes.
            </p>
            <a href="register.php" class="btn btn-light btn-lg mt-3">
                Commencer maintenant
            </a>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="card shadow-lg border-0">
                <div class="row no-gutters align-items-center">

                    <!-- Image -->
                    <div class="col-md-6">
                        <img src="../assets/images/a_propos.png"
                            class="img-fluid h-100"
                            alt="MonSaaS plateforme">
                    </div>

                    <!-- Texte -->
                    <div class="col-md-6">
                        <div class="card-body p-5">
                            <h2 class="card-title">À propos de nous</h2>

                            <p class="card-text mt-4">
                                <strong>MonSaaS</strong> est une plateforme conçue pour aider
                                les vendeurs à créer facilement leur boutique en ligne
                                et vendre leurs produits sans site compliqué.
                            </p>

                            <p class="card-text">
                                Publier les mêmes produits plusieurs fois sur WhatsApp
                                ou les réseaux sociaux prend du temps.
                                Nous avons donc créé une solution simple :
                                <strong>une boutique, un lien, des commandes directes sur WhatsApp.</strong>
                            </p>

                            <p class="card-text">
                                Notre mission est de simplifier la vente en ligne,
                                surtout pour les entrepreneurs, commerçants
                                et petites entreprises en Afrique.
                            </p>

                            <a href="register.php" class="btn btn-success mt-3">
                                Créer ma boutique
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- CONTACT -->
    <section class="bg-light py-5 text-center">
        <div class="container">
            <h2>Contact</h2>
            <p class="mt-3">
                <strong>Email :</strong> contact@monsaas.com<br>
                <strong>WhatsApp :</strong> +221 78 370 76 64
            </p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center p-3">
        © 2025 MonSaaS – Tous droits réservés
    </footer>

</body>

</html>