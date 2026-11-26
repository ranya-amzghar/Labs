# OCP — Ouvert à l'extension, fermé à la modification

## Objectif

Ajouter un format d'affichage à une section sans modifier le composant qui l'affiche.

## Fichier et parcours

Dans `exemple.php` :

1. `Section` contient l'identifiant, le nom et la description.
2. `SectionFormatter` définit la méthode commune `format()`.
3. `TextFormatter` et `HtmlFormatter` fournissent deux formats différents.
4. `SectionDisplay` reçoit un formateur et lui délègue l'affichage.
5. Le script affiche la section « Sport » dans les deux formats et compare les résultats attendus.

Si un format obtenu est incorrect, une `RuntimeException` signale l'échec du test.

## Exécution

Depuis `lab-code-solid` :

```powershell
php .\02-ocp\exemple.php
```

Résultat attendu :

```text
Section : Sport
<h2>Sport</h2>
Test OCP réussi.
```

## Lien avec l'architecture du projet

Une section peut être affichée sous plusieurs formats ; l'exemple montre l'ajout d'un formateur sans modifier `SectionDisplay`, sans intégrer ce code à l'application réelle.

## Limite et exercice complémentaire

Les deux formats sont simplifiés ; ajouter un formateur JSON sans changer `SectionDisplay`.
