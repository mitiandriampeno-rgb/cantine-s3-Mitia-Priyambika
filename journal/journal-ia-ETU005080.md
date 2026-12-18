# Journal IA : ETU005080

- **Nom et prénom** : RAHELIMINO Mitia Héléna Andriampeno
- **Numéro d'étudiant** : ETU005080

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot Chat | Diagnostiquer le 404 de la route T6 `POST /annuler/@id` et corriger l'implémentation de R8. | **Gardée après vérification.** La route était déclarée après `Flight::start()`. Elle a été déplacée avant le démarrage; les appels à `Database::connect()` et `Tarif::formaterAriary()` ont aussi été remplacés par des méthodes disponibles. | `php -l public/index.php` sans erreur; accueil HTTP 200; tests POST pour réservation inconnue et déjà commencée; annulation réussie confirmée dans le navigateur. | a62c92e |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le premier diagnostic s'est concentré sur l'URL de l'accueil; le 404 persistait. En précisant que je travaillais sur T6, nous avons identifié que la route d'annulation était enregistrée après `Flight::start()`.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : dans Flight, les routes doivent être déclarées avant `Flight::start()` pour que le routeur puisse les traiter. La règle R8 calcule ensuite l'écart jusqu'au premier jour de la réservation pour déterminer le remboursement.
