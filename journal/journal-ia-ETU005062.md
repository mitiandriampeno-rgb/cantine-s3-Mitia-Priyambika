# Journal IA : ETU005062

- **Nom et prénom** : HANTARISOA Tolotra Julie Priyambika
- **Numéro d'étudiant** : ETU005062

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:35 | Antigravity (Gemini) | Implémenter T3 (règles R3 et R4 dans `src/Disponibilite.php`) et exécuter les jeux d'essai N1-15 à N1-24 | **Gardée.** La classe vérifie l'écart minimum de 2 jours avec `DateTimeImmutable` et additionne les couverts confirmés jour par jour avec `COALESCE(SUM(couverts), 0)` et une requête préparée. | Exécution d'un script PHP de test sur base SQLite en mémoire (`Database::creer(':memory:')`) : 10 / 10 cas réussis (N1-15 à N1-24). | c40817f |
| 2 | 2026-12-18 15:18 | Antigravity (Gemini) | Brancher R3/R4 dans `public/index.php`, tester N1-01 à N1-24 et compléter `NOTES.md` (Niveau 1 et 2) | **Gardée après vérification.** Vérification de l'ordre R1 → R2 → R3 → R4 dans `POST /reserver` et test réel en PHP de `0.1 + 0.2 == 0.3` (`false`). | 24 / 24 cas réussis sur `POST /reserver` (N1-01 à N1-24) et `var_dump(0.1 + 0.2 == 0.3)` exécuté en PHP. | 87fc49a |
| 3 | 2026-12-18 15:20 | Antigravity (Gemini) | Implémenter T5 (`src/Tarif.php` : R5, R6, R7) et l'intégrer dans `public/index.php` | **Gardée.** Calcul 100 % entier avec `intdiv`, sans flottant, et arrondi `intdiv($montant + 99, 100) * 100`. | 9 / 9 cas réussis sur `POST /reserver` (N2-01 à N2-09) + contrôle du montant enregistré dans SQLite + tests d'arrondi (`4950`, `5000`, `5001`). | 4fe559d |
| 4 | 2026-12-18 15:39 | Antigravity (Gemini) | Relire et exécuter les 10 jeux d'essai de T6 (`POST /annuler/@id`, R8) de Mitia | **Gardée.** Exécution automatisée des cas N2-10 à N2-19 sur la route `POST /annuler/@id` avec contrôle des statuts, dates et montants en SQLite. | 10 / 10 cas d'annulation réussis (N2-10 à N2-19). | a62c92e |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : lors de la relecture de T1, j'ai vérifié qu'un cast `(int)` trop tôt sur `couverts` accepterait `'12,5'` (cas N1-07) et qu'il faut bien intégrer `Disponibilite::verifierR3EtR4()` dans `public/index.php` une fois T2 terminé.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la méthode `couvertsReservesPourJour` et la boucle de `verifierDisponibilite` dans `src/Disponibilite.php`, qui parcourt chaque jour entre `date_debut` et `date_fin` inclus et vérifie `dejaReserves + couvertsDemandes <= 120` en excluant les réservations annulées.
- Autre partie maîtrisée sans l'IA : `Tarif::calculerMontant` et `Tarif::arrondirCentaineSuperieure` dans `src/Tarif.php` (`base` → majoration express `+10 %` si écart `2..4` jours → remise `-10 %` si `repas >= 100` → `intdiv($montant + 99, 100) * 100`).
