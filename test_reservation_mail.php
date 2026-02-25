<?php
/**
 * Test d'envoi de l'e-mail de réservation (même logique que reservation.php).
 * À lancer en CLI : php test_reservation_mail.php
 */

$to      = 'jereservemasession@coachsetmoi.fr';
$subject = 'Nouvelle réservation sur COACHS & MOI';
$body    = "Une nouvelle réservation vient d'être enregistrée.\n\n"
         . "Client : Jean Dupont\n"
         . "Email : jean.dupont@exemple.fr\n"
         . "Téléphone : 06 12 34 56 78\n"
         . "Séance : Séance Découverte – 1h30 – 80€\n"
         . "Date : 2025-03-01\n"
         . "Heure : 14:00\n"
         . "Notes : (test d'envoi)\n";

$headers  = "From: no-reply@coachsetmoi.fr\r\n";
$headers .= "Reply-To: jean.dupont@exemple.fr\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

echo "Envoi du mail à {$to}...\n";

$sent = @mail($to, $subject, $body, $headers);

if ($sent) {
    echo "OK : mail() a retourné true.\n";
} else {
    echo "ATTENTION : mail() a retourné false (souvent normal en local sans SMTP).\n";
}

echo "\nContenu du message :\n---\n{$body}\n---\n";
