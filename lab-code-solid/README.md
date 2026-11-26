# Lab : Découvrir les cinq principes SOLID

Ce lab présente les principes **SRP, OCP, LSP, ISP et DIP** et les met en pratique dans cinq exemples PHP autonomes construits autour de la classe `Section` (`id`, `nom`, `description`), qui représente une classe de classification dans la News Application. Les exemples sont pédagogiques et ne sont pas intégrés à l'application technique ; la persistance est simulée ou conservée en mémoire.

Chaque principe possède un dossier avec un script exécutable `exemple.php` et un tutoriel `tutoriel.md`. Les scripts vérifient leur résultat attendu à l'exécution.

Prérequis : PHP 8.0 ou version ultérieure, disponible dans le terminal.

Depuis `lab-code-solid`, exécuter chaque démonstration :

```powershell
php .\01-srp\exemple.php
php .\02-ocp\exemple.php
php .\03-lsp\exemple.php
php .\04-isp\exemple.php
php .\05-dip\exemple.php
```

Chaque principe est expliqué dans son fichier `tutoriel.md` associé. La présentation se trouve dans [presentation.md](./presentation.md).
