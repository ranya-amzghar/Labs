# DIP — Inversion des dépendances

## Objectif

Faire dépendre le service de gestion des sections d'une interface de dépôt, pas directement d'un DAO concret.

## Fichier et parcours

Dans `exemple.php` :

1. `Section` contient l'identifiant, le nom et la description.
2. `SectionRepository` définit les méthodes `save()` et `findByName()`.
3. `SectionDAO` implémente ce contrat au moyen d'un tableau en mémoire.
4. `SectionService` reçoit `SectionRepository` dans son constructeur, puis utilise cette interface pour créer ou rechercher une section.
5. Le script injecte `SectionDAO`, crée la section « Sport », la recherche et vérifie sa description.

Une `RuntimeException` signale l'échec si la section ou sa description ne correspond pas au résultat attendu.

## Exécution

Depuis `lab-code-solid` :

```powershell
php .\05-dip\exemple.php
```

Résultat attendu :

```text
Section trouvée : Sport
Test DIP réussi.
```

## Lien avec l'architecture du projet

Le projet technique comporte un `SectionService` et un `SectionDAO` ; cet exemple simplifié montre le service dépendant d'un contrat, sans modifier ces classes réelles.

## Limite et exercice complémentaire

Le DAO conserve les données en mémoire ; remplacer l'implémentation par un stockage persistant sans changer `SectionService`.
