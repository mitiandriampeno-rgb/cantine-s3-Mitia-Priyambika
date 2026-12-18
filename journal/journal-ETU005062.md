# Journal de travail : ETU005062

- **Nom et prénom** : HANTARISOA Tolotra Julie Priyambika
- **Numéro d'étudiant** : ETU005062
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/mitiandriampeno-rgb/cantine-s3-Mitia-Priyambika.git
- **Binôme** : RAHELIMINO Mitia Héléna Andriampeno (ETU005080)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:28 | Clone du dépôt, `composer install`, `php bin/init-db.php`, `composer start` | 2170d8c | Page d'accueil affichée sur localhost:8000 | Dépôt cloné et vérifié |
| 2026-12-18 14:35 | T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour) dans `src/Disponibilite.php` | c40817f | N1-15 à N1-24 | À intégrer dans `public/index.php` après T2 |
| 2026-12-18 14:38 | Relecture de T1 de Mitia (`POST /reserver`) | 905f87c | Lecture du code | Route `POST /reserver` OK, utilise bien `date_jour` du formulaire et des requêtes préparées. Remarque pour T2 : attention à `(int) $donnees['couverts']` qui transforme `'12,5'` en `12`, il faudra valider la chaîne brute avant le cast. |
| 2026-12-18 15:07 | Relecture de T2 de Mitia (`src/validation.php`, `src/dates.php`) | b4f0c35 | N1-01 à N1-14 | Relu par Priyambika : la validation brute de `couverts` avec `preg_match('/^[0-9]+$/', ...)` et `DateTime::createFromFormat('!Y-m-d', ...)` rejette bien `'12,5'`, `'abc'` et `'2026-02-30'`. |
| 2026-12-18 15:18 | T4 : intégration R3/R4 dans `public/index.php`, tests Niveau 1 et réponses Niveau 1 dans `NOTES.md`, tag `niveau-1` | 87fc49a | N1-01 à N1-24 (24/24) | Tous les cas du niveau 1 vérifiés sur la route `POST /reserver`. |
| 2026-12-18 15:20 | T5 : calcul du montant R5, R6, R7 (`src/Tarif.php`), intégration dans `public/index.php` et `NOTES.md` Niveau 2 | 4fe559d | N2-01 à N2-09 (9/9) + N1-01 à N1-24 | Calcul uniquement en entiers (`intdiv`), arrondi à la centaine supérieure vérifié sur `4950`, `5000`, `5001`. À relire par Mitia. |
| 2026-12-18 15:39 | T7 : relecture et tests de T6 de Mitia (`POST /annuler/@id` et règle R8) | a62c92e | N2-10 à N2-19 (10/10) | Relu par Priyambika : requêtes préparées, calcul entier avec `intdiv` et conservation du montant d'origine conformes. Tous les 10 cas d'annulation réussis. Remarque mineure : sécuriser `$dateJour` avec `?? '2026-03-02'` si absent. |

## Difficultés rencontrées

- **Éviter les conflits Git** : écriture de R3 et R4 dans un fichier séparé `src/Disponibilite.php` pendant que l'étudiant A travaille sur T1/T2 dans `public/index.php`.
- **Rebase lors du `git pull`** : récupération du commit T1 (`905f87c`) de Mitia avant de pousser T3 (`c40817f`).
- **Compte GitHub Windows** : `git push` refusé (403) à cause de l'ancien compte en cache ; résolu en supprimant l'entrée dans le Gestionnaire d'informations d'identification Windows (`cmdkey /delete:git:https://github.com`) puis connexion avec `ambikahantarisoa-ui`.
- **Ordre des opérations de prix** : vérification de l'ordre `base -> majoration (+10 % si écart 2..4 j) -> remise (-10 % si repas >= 100) -> arrondi centaine supérieure` avec `intdiv($montant + 99, 100) * 100`.

## Apprentissages

- Utiliser `COALESCE(SUM(couverts), 0)` avec `statut = 'confirmee'` permet d'additionner les couverts déjà pris pour chaque date sans compter les réservations annulées.
- Comparer les dates `AAAA-MM-JJ` avec `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` évite de lire l'horloge du serveur et rejette les dates inexistantes.
- En PHP, `0.1 + 0.2 == 0.3` vaut `false` (`0.30000000000000004`) : garder les prix en entiers Ariary et utiliser `intdiv` évite toute erreur d'arrondi financier.
