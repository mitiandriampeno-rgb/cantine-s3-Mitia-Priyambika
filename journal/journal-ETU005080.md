# Journal de travail : ETU005080

- **Nom et prénom** : RAHELIMINO Mitia Héléna Andriampeno
- **Numéro d'étudiant** : ETU005080
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/mitiandriampeno-rgb/cantine-s3-Mitia-Priyambika.git
- **Binôme** : HANTARISOA Tolotra Julie Priyambika (ETU005062)

## Journal des tâches

Une ligne par tâche.

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route `POST /reserver` | 905f87c | N1-01 à N1-14 | Priyambika a vérifié la route et demandé d'utiliser les valeurs brutes de `couverts` avant conversion. |
| 2026-12-18 | T2 : validations R1 et R2 | b4f0c35 | N1-01 à N1-14 | Priyambika a vérifié les contrôles numériques et les dates réelles. |
| 2026-12-18 | T6 : route `POST /annuler/@id` et règle R8 | a62c92e | N2-10 à N2-19 | Priyambika a vérifié les requêtes préparées, les remboursements entiers et la conservation du montant d'origine. |
| 2026-12-18 | T7 : tests croisés et relecture de R8 | 21b0ac2 | N2-10 à N2-19 | Tests croisés avec Priyambika sur les annulations, statuts et remboursements. |
| 2026-12-18 | T8 : journaux, étiquette `niveau-2` et vérification du dépôt | À compléter après ce commit | Vérification des quatre journaux, des commits et du dépôt public. | Travail réalisé avec Priyambika. |

## Difficultés rencontrées

- La page affichait une 404 lors du test de T6 parce que la route d'annulation avait été placée après `Flight::start()`.
- La route a été déplacée avant `Flight::start()`, `Database::connexion()` a remplacé l'appel inexistant `Database::connect()` et le montant a été formaté avec `number_format`.

## Apprentissages

- Toutes les routes Flight doivent être enregistrées avant `Flight::start()`.
- R8 utilise l'écart entre la date du jour et `date_debut` : 7 jours ou plus donnent 100 %, 3 à 6 jours donnent 50 %, 0 à 2 jours donnent 0 %, et un écart négatif refuse l'annulation.
- Les montants financiers restent des entiers Ariary et les remboursements sont calculés avec `intdiv`.
