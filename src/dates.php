<?php
// Petites fonctions sur les dates (format AAAA-MM-JJ)

// Vrai si le texte est une vraie date au format AAAA-MM-JJ
function dateValide(string $texte): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return $d !== false && $d->format('Y-m-d') === $texte;
}

// Nombre de jours entre deux dates (négatif si $b est avant $a)
function ecartJours(string $a, string $b): int
{
    $da = new DateTime($a);
    $db = new DateTime($b);
    return (int) $da->diff($db)->format('%r%a');
}