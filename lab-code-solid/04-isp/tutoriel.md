# ISP — Ségrégation des interfaces

## Objectif

Séparer les contrats de lecture et d'écriture pour qu'un composant qui liste des sections n'ait pas besoin de la méthode de sauvegarde.

## Fichier et parcours

Dans `exemple.php` :

1. `Section` contient l'identifiant, le nom et la description.
2. `SectionReader` déclare uniquement `findAll()` ; `SectionWriter` déclare uniquement `save()`.
3. `SectionDAO` implémente les deux interfaces et conserve les sections de démonstration en mémoire.
4. `listSectionNames()` dépend seulement de `SectionReader` et rassemble les noms.
5. Le script ajoute deux sections puis vérifie et affiche leur liste.

Une `RuntimeException` signale une liste différente du résultat attendu.

## Exécution

Depuis `lab-code-solid` :

```powershell
php .\04-isp\exemple.php
```

Résultat attendu :

```text
Sections : Sport, Culture
Test ISP réussi.
```

## Lien avec l'architecture du projet

Un écran qui affiche les classes de classification a besoin de lire les sections, pas nécessairement de les sauvegarder ; cet exemple montre des interfaces séparées sans remplacer le DAO réel.

## Limite et exercice complémentaire

Le DAO conserve les données uniquement pendant l'exécution ; créer une classe qui implémente uniquement `SectionReader` pour représenter un accès en lecture seule.
