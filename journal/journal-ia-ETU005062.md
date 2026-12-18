# Journal IA : ETU005062

- **Nom et prénom** : HANTARISOA Tolotra Julie Priyambika
- **Numéro d'étudiant** : ETU005062

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:35 | Antigravity (Gemini) | Implémenter T3 (règles R3 et R4 dans `src/Disponibilite.php`) et exécuter les jeux d'essai N1-15 à N1-24 | **Gardée.** La classe vérifie l'écart minimum de 2 jours avec `DateTimeImmutable` et additionne les couverts confirmés jour par jour avec `COALESCE(SUM(couverts), 0)` et une requête préparée. | Exécution d'un script PHP de test sur base SQLite en mémoire (`Database::creer(':memory:')`) : 10 / 10 cas réussis (N1-15 à N1-24). | c40817f |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : lors de la relecture de T1, j'ai vérifié qu'un cast `(int)` trop tôt sur `couverts` accepterait `'12,5'` (cas N1-07) et qu'il faut bien intégrer `Disponibilite::verifierR3EtR4()` dans `public/index.php` une fois T2 terminé.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la méthode `couvertsReservesPourJour` et la boucle de `verifierDisponibilite` dans `src/Disponibilite.php`, qui parcourt chaque jour entre `date_debut` et `date_fin` inclus et vérifie `dejaReserves + couvertsDemandes <= 120` en excluant les réservations annulées.
