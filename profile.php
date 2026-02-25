<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT username, email, first_name, last_name, address, created_at FROM site_users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_unset();
    session_destroy();
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Coachs & Moi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="assets/css/style.css"/>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 fixed-top">
        <div class="container">
        <img class="logo" src="assets/imgs/logo mon coach & moi.png"/>
        <h2 class="brand">COACHS & MOI</h2>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">           
            <li class="nav-item">
                <a class="nav-link" href="index.html">ACCUEIL</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="activite.html">NOS ACTIVITES</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="rejoindre.html">NOUS REJOINDRE</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="A propos.html">À PROPOS</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reservation.php">RÉSERVATION</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="profile.php" title="Mon compte">
                    <i class="fas fa-user"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">DÉCONNEXION</a>
            </li>
            </ul>             
        </div>
        </div>
    </nav>

    <main class="py-5 mt-5">
        <section class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-7" data-aos="zoom-in">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h1 class="card-title mb-4">Mon profil</h1>

                            <?php
                            $msg = '';
                            $isError = false;
                            if (isset($_GET['updated']) && (int)$_GET['updated'] === 1) $msg = 'Vos informations ont bien été enregistrées.';
                            if (isset($_GET['pwd_updated']) && (int)$_GET['pwd_updated'] === 1) $msg = 'Votre mot de passe a été modifié.';
                            if (isset($_GET['error'])) {
                                $isError = true;
                                $err = [
                                    'champs' => 'Merci de remplir au moins l\'email.',
                                    'email_pris' => 'Cet email est déjà utilisé par un autre compte.',
                                    'save' => 'Erreur lors de l\'enregistrement.',
                                    'pwd_champs' => 'Remplissez tous les champs du mot de passe.',
                                    'pwd_confirm' => 'Le nouveau mot de passe et la confirmation ne correspondent pas.',
                                    'pwd_length' => 'Le mot de passe doit contenir au moins 6 caractères.',
                                    'pwd_wrong' => 'Mot de passe actuel incorrect.',
                                ];
                                $msg = $err[$_GET['error']] ?? 'Une erreur s\'est produite.';
                            }
                            if ($msg): ?>
                                <div class="alert <?php echo $isError ? 'alert-danger' : 'alert-success'; ?> mb-3"><?php echo htmlspecialchars($msg); ?></div>
                            <?php endif; ?>

                            <form method="post" action="profile_update.php" class="mb-4">
                                <input type="hidden" name="action" value="profile">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Nom</label>
                                    <input type="text" id="last_name" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" placeholder="Votre nom">
                                </div>
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">Prénom</label>
                                    <input type="text" id="first_name" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" placeholder="Votre prénom">
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Adresse postale</label>
                                    <textarea id="address" name="address" class="form-control" rows="2" placeholder="Adresse complète"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Nom d'utilisateur</label>
                                    <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" placeholder="Identifiant de connexion">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Enregistrer les modifications</button>
                            </form>

                            <hr class="my-4">

                            <h2 class="h6 mb-3">Changer le mot de passe</h2>
                            <form method="post" action="profile_update.php">
                                <input type="hidden" name="action" value="password">
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Mot de passe actuel</label>
                                    <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password">
                                </div>
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" id="new_password" name="new_password" class="form-control" autocomplete="new-password" minlength="6">
                                </div>
                                <div class="mb-3">
                                    <label for="new_password_confirm" class="form-label">Confirmer le nouveau mot de passe</label>
                                    <input type="password" id="new_password_confirm" name="new_password_confirm" class="form-control" autocomplete="new-password">
                                </div>
                                <button type="submit" class="btn btn-outline-secondary w-100">Changer le mot de passe</button>
                            </form>

                            <?php if (!empty($user['created_at'])): ?>
                                <p class="mt-3 mb-0 small text-muted"><strong>Membre depuis :</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
                            <?php endif; ?>

                            <hr class="my-4">
                            <a href="reservation.php" class="btn btn-primary w-100 mb-2">Prendre une réservation</a>
                            <a href="logout.php" class="btn btn-outline-danger w-100">Se déconnecter</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-social">
                <h3>Suivez-nous !</h3>
                <div class="social-icons">
                    <a href="https://www.facebook.com/" target="_blank"><img src="assets/imgs/png-clipart-facebook-logo-social-media-facebook-computer-icons-linkedin-logo-facebook-icon-media-internet-thumbnail.png" alt="Facebook"></a>
                    <a href="https://www.instagram.com/" target="_blank"><img src="assets/imgs/instagram.jpg" alt="Instagram"></a>
                </div>
            </div>
            <div class="footer-logo">
                <img src="assets/imgs/logo mon coach & moi.png" alt="COACHS & MOI">
            </div>
            <div class="footer-navigation">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="index.html">ACCUEIL</a></li>
                    <li><a href="activite.html">NOS ACTIVITES</a></li>
                    <li><a href="rejoindre.html">NOUS REJOINDRE</a></li>
                    <li><a href="reservation.php">RÉSERVATION</a></li>
                    <li><a href="profile.php">MON COMPTE</a></li>
                    <li><a href="#">Mentions légales</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-contact">
            <p>Téléphone : <a href="tel:+330612345678">(+33) 06 12 34 56 78</a></p>
            <p>Email : <a href="mailto:info@coachsetmoi.fr">info@coachsetmoi.fr</a></p>
        </div>
        <div class="footer-bottom">
            <p>Copyright 2023 – Tous droits réservés – COACHS & MOI</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true, offset: 120 });</script>
</body>
</html>