# Lab — Débogage PHP avec l’extension PHP Debug

## 1. Besoin du projet technique

Lorsqu'une erreur se produisait dans le code PHP, il était difficile de savoir exactement sur quelle ligne elle se trouvait. Il fallait pouvoir identifier la ligne concernée et corriger le problème rapidement grâce au débogage.

Les notions à approfondir sont :

- L'affichage et la localisation des erreurs PHP.
- L’utilisation de l’extension VS Code **PHP Debug** (`xdebug.php-debug`) avec Xdebug.

La solution proposée consiste à utiliser l’extension VS Code **PHP Debug** pour piloter une session Xdebug, détecter les erreurs, identifier la ligne concernée et corriger le code étape par étape. PHP Debug est l’interface de débogage dans VS Code ; Xdebug est l’extension installée côté PHP qui communique avec elle.

## 2. Notions et techniques à apprendre

Dans ce lab, nous souhaitons apprendre les notions suivantes :

- **Diagnostic des erreurs PHP :** activer un rapport d'erreurs adapté et lire le type, le message, le fichier et la ligne concernés.
- **Extension PHP Debug :** configurer VS Code pour écouter Xdebug, utiliser des points d'arrêt, avancer dans l'exécution et inspecter les variables.
- **Correction d'un défaut logique :** comparer les valeurs observées au résultat attendu, trouver l'instruction fautive et la corriger.

L'objectif est de savoir localiser une erreur, comprendre son contexte d'exécution et vérifier une correction plutôt que de modifier le code au hasard.

## 3. Réalisation attendue

Réaliser une seule mini-application web autour du calcul de la valeur d'un stock. Elle comprend un formulaire HTML et un script PHP volontairement erroné à déboguer ; elle reste pédagogique et n'est pas intégrée à une application existante.

L’application doit :

- Permettre de saisir le prix unitaire et la quantité de deux articles dans `index.html`.
- Envoyer les données au script PHP `calcul.php`.
- Guider le diagnostic du défaut logique avec un point d'arrêt et l'inspection des variables dans VS Code.
- Présenter l’installation et la configuration de l’extension VS Code PHP Debug pour écouter Xdebug sur le port 9003.
- Relier cette mini-application au besoin de diagnostic sans prétendre qu'elle fait partie du projet technique.

Pour chaque notion, fournir :

- Une explication simple.
- Une démonstration reproductible dans la mini-application.
- Une démonstration de son utilisation et du résultat attendu.
- Une explication de son intérêt pour le diagnostic du code PHP.

**Améliorations :** l'inspection des variables et le pas à pas soutiennent directement l'objectif principal du lab.

## 4. Exécution des livrables

Prérequis :

- PHP CLI installé et disponible dans le terminal.
- Pour la partie pas à pas : Xdebug installé et activé pour le PHP CLI.
- VS Code avec l'extension **PHP Debug** (`xdebug.php-debug`), l’interface utilisée pour piloter le débogage.

Installer l’extension depuis un terminal où la commande `code` est disponible :

```powershell
code --install-extension xdebug.php-debug
```

Depuis la racine du dépôt, démarrer le serveur PHP intégré :

```powershell
php -S 127.0.0.1:8000 -t lab-debug-php/pratique/application
```

Ouvrir `http://127.0.0.1:8000/` et envoyer le formulaire. Le calcul PHP est volontairement erroné : avec les valeurs initiales, il affiche `205,00 €` au lieu de `480,00 €`. Placer un point d’arrêt sur la ligne qui calcule `$sousTotal`, puis inspecter les variables pour trouver le défaut.

Pour déboguer la requête web, démarrer d’abord **PHP Debug: Listen for Xdebug** dans VS Code, puis lancer le serveur avec Xdebug activé :

```powershell
php -dxdebug.mode=debug -dxdebug.start_with_request=yes -dxdebug.client_host=127.0.0.1 -dxdebug.client_port=9003 -S 127.0.0.1:8000 -t lab-debug-php/pratique/application
```

Une session pas à pas nécessite PHP Debug dans VS Code et Xdebug dans PHP ; la mini-application fonctionne aussi sans ces extensions.

Les deux fichiers de la mini-application se trouvent dans `pratique/application/` : `index.html` contient le formulaire et `calcul.php` traite ses données. Le plan de présentation se trouve dans `presentation.md`.
