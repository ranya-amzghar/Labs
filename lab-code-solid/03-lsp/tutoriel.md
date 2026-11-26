# LSP — Substitution de Liskov

## Objectif

Utiliser une section spécialisée partout où une section standard est attendue.

## Fichier et parcours

Dans `exemple.php` :

1. `Section` contient un identifiant, un nom et une description, puis expose `getDisplayName()`.
2. `FeaturedSection` hérite de `Section` et adapte le nom affiché en ajoutant « À la une : ».
3. `showSection()` accepte une `Section` et retourne son nom d'affichage.
4. Le script appelle la même fonction avec une section standard et une section mise en avant, puis vérifie les deux résultats.

Une `RuntimeException` est levée si les noms retournés ne sont pas ceux attendus.

## Exécution

Depuis `lab-code-solid` :

```powershell
php .\03-lsp\exemple.php
```

Résultat attendu :

```text
Sport
À la une : Culture
Test LSP réussi.
```

## Lien avec l'architecture du projet

Les sections classent les contenus de la News Application ; l'exemple montre une variante de section qui reste utilisable comme une section ordinaire.

## Limite et exercice complémentaire

La spécialisation change uniquement le libellé affiché ; ajouter une autre variante qui conserve le comportement attendu par `showSection()`.
