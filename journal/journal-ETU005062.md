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

## Difficultés rencontrées

- **Éviter les conflits Git** : écriture de R3 et R4 dans un fichier séparé `src/Disponibilite.php` pendant que l'étudiant A travaille sur T1/T2 dans `public/index.php`.
- **Rebase lors du `git pull`** : récupération du commit T1 (`905f87c`) de Mitia avant de pousser T3 (`c40817f`).

## Apprentissages

- Utiliser `COALESCE(SUM(couverts), 0)` avec `statut = 'confirmee'` permet d'additionner les couverts déjà pris pour chaque date sans compter les réservations annulées.
- Comparer les dates `AAAA-MM-JJ` avec `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` évite de lire l'horloge du serveur et rejette les dates inexistantes.
