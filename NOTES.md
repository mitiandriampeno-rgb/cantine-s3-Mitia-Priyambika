# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |RAHELIMINO Mitia Héléna Andriampeno | ETU005080 |mitiandriampeno-rgb | 
| Étudiant B |HANTARISOA Tolotra Julie Priyambika  | ETU005062 |ambikahantarisoa-ui!  |

Adresse du dépôt public : https://github.com/mitiandriampeno-rgb/cantine-s3-Mitia-Priyambika.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- **Séparation des fichiers** : pour limiter les conflits Git dans `public/index.php`, chaque règle est écrite dans un fichier dédié :
  - T1 et `POST /reserver` : `public/index.php` (Mitia, Étudiant A).
  - T2 (R1 et R2) : `src/validation.php` et `src/dates.php` (Mitia, Étudiant A).
  - T3 (R3 et R4) : `src/Disponibilite.php` (`App\Disponibilite`, Priyambika, Étudiant B).
  - T5 (R5, R6 et R7) : `src/Tarif.php` (`App\Tarif`, Priyambika, Étudiant B).
  - T6 (`POST /annuler/@id`, R8) : `public/index.php` (Mitia, Étudiant A).
- **Date du jour en paramètre** : la date du jour est toujours lue depuis le champ `date_jour` du formulaire (`2026-03-02` par défaut) et passée aux fonctions, sans jamais appeler `date()`, `time()` ou `new DateTime()` sans argument.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles HTML du navigateur (comme `type="number"` ou `type="date"`) peuvent être contournés facilement (requête HTTP directe, modification du DOM, outil de test) et varient selon le navigateur. Le serveur doit donc toujours valider toutes les saisies en PHP avant d'enregistrer en base.
2. Cette règle est appliquée dans `src/Disponibilite.php` (méthode `couvertsReservesPourJour`) via la clause SQL `WHERE statut = 'confirmee'`. Si on l'oubliait, les places des réservations annulées resteraient comptées dans les 120 couverts par jour et Mme Hanta refuserait à tort de nouvelles réservations (par exemple le cas `N1-22` serait refusé alors qu'il reste 40 places).
3. Vérifier dans un ordre fixe (R1 → R2 → R3 → R4) garantit un comportement prévisible et empêche d'exécuter des calculs de dates ou des requêtes SQL sur des données invalides. Par exemple, avec `client = ""` et `date_debut = "2026-03-02"` (date du jour `2026-03-02`), la saisie viole à la fois R1 (nom vide) et R3 (délai < 2 jours) ; c'est le message commençant par **R1** qui s'affiche seul.

### Niveau 2

1. Les nombres à virgule flottante (IEEE 754) ne représentent pas exactement certaines fractions décimales en binaire. En PHP, `0.1 + 0.2 == 0.3` vaut `false` car `0.1 + 0.2` vaut `0.30000000000000004`. Travailler uniquement avec des entiers en Ariary et `intdiv` évite toute erreur d'arrondi financier.
2. Conserver la ligne avec `statut = 'annulee'` garde l'historique comptable et juridique. En supprimant la ligne, on perdrait notamment le `montant` d'origine facturé, le `remboursement` versé et la `date_annulation` (ainsi que le client et la période réservée).
3. Passer la date du jour en paramètre permet de : (a) rejouer exactement les mêmes jeux d'essai à n'importe quelle date réelle (test déterministe et reproductible) ; (b) tester facilement différents scénarios temporels limites (écart de 2, 4, 5 ou 7 jours) sans modifier l'horloge du système.
