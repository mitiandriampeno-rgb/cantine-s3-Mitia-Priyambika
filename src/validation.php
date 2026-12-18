<?php
// Chaque fonction renvoie null si tout va bien, sinon le message d'erreur.

// R1 : nom, couverts, menu
function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
{
    $client = trim($client);
    if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {
        return "R1 : le nom du client doit avoir entre 1 et 40 caractères.";
    }

    // que des chiffres (refuse "abc", "12,5", "")
    if (!preg_match('/^[0-9]+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        return "R1 : le nombre de couverts doit être un entier entre 1 et 50.";
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    if ((int) $stmt->fetchColumn() === 0) {
        return "R1 : ce menu n'existe pas.";
    }

    return null;
}

// R2 : dates correctes, fin pas avant début, 5 jours maximum
function verifierR2(string $debut, string $fin): ?string
{
    if (!dateValide($debut) || !dateValide($fin)) {
        return "R2 : les dates doivent exister et être au format AAAA-MM-JJ.";
    }
    if ($fin < $debut) {
        return "R2 : la date de fin ne peut pas être avant la date de début.";
    }
    if (ecartJours($debut, $fin) + 1 > 5) {
        return "R2 : la durée est de 5 jours au maximum.";
    }
    return null;
}