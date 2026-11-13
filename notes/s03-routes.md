# Session 03 - Routes, contrôleurs et layout

## Défi

URL produite par route('about') :
Réponse : http://localhost:8000/about (ou l'URL de base configurée selon l'environnement).

URL produite par route('posts.show', 'routes-et-controleurs') :
Réponse : http://localhost:8000/posts/routes-et-controleurs

URL produite par route('posts.archive', 2025) :
Réponse : http://localhost:8000/posts/archive/2025

Pourquoi /posts/archive/abc et /posts/article-inconnu répondent toutes deux 404, et quelle ligne de code en est responsable dans chaque cas ?
Réponse : 
- Pour `/posts/archive/abc`, la route exige un paramètre de type entier (`whereNumber('year')` ou contrainte similaire), donc "abc" ne correspond pas au pattern et déclenche une erreur 404.
- Pour `/posts/article-inconnu`, la route trouve la structure de l'URL mais la liaison implicite des modèles (Route Model Binding) cherche l'article dans la base de données SQLite, ne le trouve pas, et lance une exception `ModelNotFoundException` qui génère la page 404.

Que se passe-t-il si une vue appelle route('posts.show') sans paramètre ?
Réponse : Laravel lève une exception de type `UrlGenerationException` car il manque le paramètre obligatoire (le slug ou l'ID de l'article) pour construire l'URL complète de la route `posts.show`.