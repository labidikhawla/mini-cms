# Session 02 - Git et GitHub

Réponses rédigées avec mes propres mots, puis comparées au corrigé de la page.

## 1. Index et commit

Réponse : L'index (ou staging area) est une zone intermédiaire qui permet de sélectionner et préparer précisément les fichiers modifiés avec `git add`. Le commit (`git commit`) enregistre ensuite définitivement cet instantané dans l'historique local du dépôt avec un message descriptif.

## 2. Branche et tag

Réponse :Une branche est une ligne de développement parallèle et évolutive (comme `main`) qui permet de travailler sur de nouvelles fonctionnalités sans toucher au code stable. Un tag est un marqueur fixe pointant vers un commit précis pour figer et identifier une version spécifique du projet (par exemple `lab-02`).

## 3. Le fichier .env

Réponse : Le fichier `.env` contient des configurations sensibles et propres à chaque environnement local (mots de passe de base de données, clés API). On ne le versionne jamais sur GitHub (il est ignoré via `.gitignore`) pour des raisons de sécurité et pour éviter les conflits entre développeurs.

## 4. Le dossier vendor/

Réponse : Le dossier `vendor/` regroupe toutes les bibliothèques et dépendances externes installées par Composer. Il est très lourd et inutile à versionner car les fichiers `composer.json` et `composer.lock` suffisent pour le régénérer à l'identique sur n'importe quelle machine via `composer install`.

## 5. Git Credential Manager

Réponse : Git Credential Manager (GCM) est un utilitaire qui stocke et gère de manière sécurisée les identifiants (tokens d'accès) dans le système d'exploitation. Il évite d'avoir à ressaisir son mot de passe à chaque interaction (`git push`, `git pull`) avec un dépôt distant comme GitHub.