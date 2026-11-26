# SRP — Responsabilité unique

## Objectif

Donner une seule responsabilité à chaque classe : les données de la section, sa validation ou sa sauvegarde.

## Fichier et parcours

Dans `exemple.php` :

1. `Section` contient l'identifiant, le nom et la description.
2. `SectionValidator::validate()` vérifie que le nom contient au moins quatre caractères.
3. `SectionDAO::save()` représente la sauvegarde et retourne un message de confirmation.
4. Le script valide une section « Sport », vérifie le message obtenu, puis l'affiche.

Si une vérification échoue, une `RuntimeException` indique le problème.

## Exécution

Depuis `lab-code-solid` :

```powershell
php .\01-srp\exemple.php
```

Résultat attendu :

```text
Section saved in database: Sport
Test SRP réussi.
```

## Lien avec l'architecture du projet

La News Application représente une classe de classification par une section ; cet exemple simplifié sépare le modèle, la validation et la persistance simulée, sans modifier le modèle réel.

## Limite et exercice complémentaire

Le DAO n'utilise pas de vraie base de données ; essayer une validation supplémentaire sans ajouter cette règle au DAO.
