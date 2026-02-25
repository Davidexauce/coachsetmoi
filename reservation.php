<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$userId = (int) $_SESSION['user_id'];
$successMessage = '';
$errorMessage = '';

// Traitement du formulaire de réservation (infos client + séance + calendrier)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');

    $sessionType = $_POST['session_type'] ?? '';
    $date        = $_POST['date'] ?? '';
    $time        = $_POST['time'] ?? '';
    $comment     = trim($_POST['comment'] ?? '');

    $sessions = [
        'decouverte'   => 'Séance Découverte – 1h30 – 80€',
        'individuelle' => 'Séance Individuelle – 32 min – 65€',
        'famille'      => 'Forfaits Famille – 32 min – 45€',
        'etudiants'    => 'Forfaits Étudiants – 32 min – 30€',
        'parent_solo'  => 'Forfaits Parent Solos – 32 min – 65€',
        'tdah'         => 'Forfaits TDAH – 32 min – 65€',
        'devis'        => 'Devis personnalisé – 32 min – 50€',
        'test_memoire' => 'Test mémoire',
        'test_humeur'  => 'Test d\'humeur',
    ];

    $sport = $sessionType && isset($sessions[$sessionType]) ? $sessions[$sessionType] : '';

    if ($firstName && $lastName && $email && $phone && $sport && $date && $time) {
        $details = sprintf(
            'Client: %s %s | Email: %s | Tel: %s | Séance: %s',
            $firstName,
            $lastName,
            $email,
            $phone,
            $sport
        );

        $fullComment = $details . ($comment ? ' | Notes: ' . $comment : '');

        $stmt = $pdo->prepare('INSERT INTO reservations (user_id, sport, date, time, comment) VALUES (?, ?, ?, ?, ?)');
        if ($stmt->execute([$userId, $sport, $date, $time, $fullComment])) {
            $successMessage = 'Votre réservation a bien été enregistrée.';

            // Envoi d'un e-mail de notification interne
            $to      = 'jereservemasession@coachsetmoi.fr';
            $subject = 'Nouvelle réservation sur COACHS & MOI';
            $body    = "Une nouvelle réservation vient d'être enregistrée.\n\n"
                     . "Client : {$firstName} {$lastName}\n"
                     . "Email : {$email}\n"
                     . "Téléphone : {$phone}\n"
                     . "Séance : {$sport}\n"
                     . "Date : {$date}\n"
                     . "Heure : {$time}\n";

            if ($comment) {
                $body .= "Notes : {$comment}\n";
            }

            $headers  = "From: no-reply@coachsetmoi.fr\r\n";
            $headers .= "Reply-To: {$email}\r\n";
            $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

            @mail($to, $subject, $body, $headers);
        } else {
            $errorMessage = 'Erreur lors de l\'enregistrement de la réservation.';
        }
    } else {
        $errorMessage = 'Merci de remplir tous les champs obligatoires.';
    }
}

// Récupération des réservations existantes de l'utilisateur
$stmt = $pdo->prepare('SELECT sport, date, time, comment, created_at FROM reservations WHERE user_id = ? ORDER BY date DESC, time DESC');
$stmt->execute([$userId]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - Coachs & Moi</title>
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
                <a class="nav-link active" href="reservation.php">RÉSERVATION</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php" title="Mon compte / Connexion">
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
            <div class="row">
                <!-- Formulaire client + choix de séance + calendrier -->
                <div class="col-lg-6 mb-4" data-aos="fade-right">
                    <h1 class="mb-4">Prendre une réservation</h1>
                    <?php if ($successMessage): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
                    <?php endif; ?>
                    <?php if ($errorMessage): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                    <?php endif; ?>
                    <form method="POST" class="card shadow-sm p-4">
                        <!-- Bloc informations client -->
                        <div class="mb-3">
                            <label for="first_name" class="form-label">Nom</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Prénom</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>

                        <!-- Bloc sélection de la séance avec tarifs / durée -->
                        <div class="mb-3">
                            <label for="session_type" class="form-label">Séance</label>
                            <select id="session_type" name="session_type" class="form-select" required>
                                <option value="">Choisissez une formule</option>
                                <option value="decouverte">Séance Découverte – 1h30 – 80€</option>
                                <option value="individuelle">Séance Individuelle – 32 min – 65€</option>
                                <option value="famille">Forfaits Famille – 32 min – 45€</option>
                                <option value="etudiants">Forfaits Étudiants – 32 min – 30€</option>
                                <option value="parent_solo">Forfaits Parent Solos – 32 min – 65€</option>
                                <option value="tdah">Forfaits TDAH – 32 min – 65€</option>
                                <option value="devis">Devis personnalisé – 32 min – 50€</option>
                                <option value="test_memoire">Test mémoire</option>
                                <option value="test_humeur">Test d'humeur</option>
                            </select>
                        </div>
                        <!-- Bloc calendrier (date) + heure -->
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" id="date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="time" class="form-label">Heure</label>
                            <input type="time" id="time" name="time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="comment" class="form-label">Message (optionnel)</label>
                            <textarea id="comment" name="comment" class="form-control" rows="3" placeholder="Précisez un besoin particulier, un niveau, etc."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Valider la réservation</button>
                    </form>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="mb-4">Mes réservations</h2>
                    <?php if (count($reservations) === 0): ?>
                        <p class="text-muted">Vous n'avez pas encore de réservation.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($reservations as $row): ?>
                                <li class="list-group-item">
                                    <strong><?php echo htmlspecialchars($row['sport']); ?></strong><br>
                                    Le <?php echo htmlspecialchars($row['date']); ?> à <?php echo htmlspecialchars($row['time']); ?><br>
                                    <?php if (!empty($row['comment'])): ?>
                                        <small class="text-muted">Commentaire : <?php echo htmlspecialchars($row['comment']); ?></small><br>
                                    <?php endif; ?>
                                    <?php if (!empty($row['created_at'])): ?>
                                        <small class="text-muted">Réservé le <?php echo htmlspecialchars($row['created_at']); ?></small>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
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
