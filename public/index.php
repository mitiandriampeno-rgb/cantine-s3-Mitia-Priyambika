<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Tarif;

require __DIR__ . '/../src/dates.php';
require __DIR__ . '/../src/validation.php';

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Réaffiche la page avec un message
function afficherPage(string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// T1 : réserver
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = (string) ($donnees['couverts'] ?? '');
    $debut = (string) ($donnees['date_debut'] ?? '');
    $fin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    // Contrôles dans l'ordre : le premier refus s'affiche seul
    $erreur = verifierR1($pdo, $client, $couverts, $menu);
    if ($erreur === null) {
        $erreur = verifierR2($debut, $fin);
    }
    if ($erreur === null) {
        $erreur = Disponibilite::verifierR3EtR4($pdo, $dateJour, $debut, $fin, (int) $couverts);
    }

    if ($erreur !== null) {
        afficherPage($erreur, 'erreur', $donnees, $dateJour);
        return;
    }

    $montant = Tarif::calculerMontantPourMenu($pdo, $menu, (int) $couverts, $debut, $fin, $dateJour);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :date_jour)"
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':date_jour' => $dateJour,
    ]);

    $numero = $pdo->lastInsertId();
    $montantTexte = Tarif::formaterAriary($montant);
    afficherPage("Réservation n° $numero confirmée — montant : $montantTexte.", 'succes', [], $dateJour);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::route('POST /annuler/@id', function ($id) {
    $pdo = Database::connexion();

    $dateJour = Flight::request()->data->date_jour;

    // Chercher la réservation
    $stmt = $pdo->prepare(
        "SELECT * FROM reservations WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier si la réservation existe
    if (!$reservation) {
        afficherPage("R8 : réservation inconnue.", 'erreur', [], $dateJour);
        return;
    }

    // Vérifier si elle est déjà annulée
    if ($reservation['statut'] === 'annulee') {
        afficherPage("R8 : réservation déjà annulée.", 'erreur', [], $dateJour);
        return;
    }

    // Calculer le nombre de jours avant le début
    $dateActuelle = new DateTimeImmutable($dateJour);
    $dateDebut = new DateTimeImmutable($reservation['date_debut']);

    $ecart = (int) $dateActuelle->diff($dateDebut)->format('%r%a');

    // Refuser si la réservation a déjà commencé
    if ($ecart < 0) {
        afficherPage("R8 : la réservation a déjà commencé.", 'erreur', [], $dateJour);
        return;
    }

    // Déterminer le pourcentage de remboursement
    if ($ecart >= 7) {
        $pourcentage = 100;
    } elseif ($ecart >= 3) {
        $pourcentage = 50;
    } else {
        $pourcentage = 0;
    }

    // Calculer le remboursement
    $remboursement = intdiv(
        (int) $reservation['montant'] * $pourcentage,
        100
    );

    // Mettre à jour la réservation
    $stmt = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee',
             date_annulation = :date_annulation,
             remboursement = :remboursement
         WHERE id = :id"
    );

    $stmt->execute([
        ':date_annulation' => $dateJour,
        ':remboursement' => $remboursement,
        ':id' => $id
    ]);

    $montantTexte = number_format($remboursement, 0, '', ' ') . ' Ar';

    afficherPage(
        "Réservation n° $id annulée. Remboursement : $montantTexte.",
        'succes',
        [],
        $dateJour
    );
});

Flight::start();
