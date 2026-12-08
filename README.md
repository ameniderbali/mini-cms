# Mini-CMS

## Description
Mini-CMS Laravel permettant de gérer des articles (posts) avec catégories et tags, une interface web d'administration, et une API JSON publique/protégée par jeton Sanctum.

## Fonctionnalités
- Gestion des articles (création, édition, suppression, publication/brouillon) avec catégories et tags.
- Interface web admin (authentification, autorisations par Policy/Gate, rôles admin/auteur).
- API JSON en lecture : posts, catégories, tags (avec `posts_count` sur catégories/tags).
- Filtres API sur les posts : `?category=<slug>`, `?tag=<slug>`, `?per_page=`.
- Authentification API par jeton Sanctum (`/api/login`, `/api/logout`).
- Écritures API protégées (`POST/PUT/PATCH/DELETE /api/posts`) avec les mêmes Form Requests et `PostPolicy` que le site.
- Gestion d'erreurs JSON cohérente (401, 403, 404, 422).

## Installation

### Bash
```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

### PowerShell
```powershell
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

## Comptes de test
Comptes créés par le seeder (`DatabaseSeeder`) — mot de passe : `password` :
- Admin : `test@example.com` / `password` (nom : `Test User`, rôle admin)
- 2 utilisateurs auteurs générés par la factory (`User::factory(2)->create()`), mot de passe : `password` (emails générés aléatoirement).

## API

### Endpoints
Endpoints issus de `php artisan route:list --path=api` :
## Routes disponibles

- `GET /` : page d'accueil
- `GET /posts/{post:slug}` : détail d'un article
- `GET /admin/posts` : liste admin des articles
- `GET /admin/posts/create` : création d'article
- `POST /admin/posts` : enregistrement d'article
- `GET /admin/posts/{post}/edit` : édition d'article
- `PUT /admin/posts/{post}` : mise à jour d'article
- `DELETE /admin/posts/{post}` : suppression d'article
- `GET /api/posts` (`api.posts.index`, `Api\PostController@index`)
- `GET /api/posts/{post}` (`api.posts.show`, `Api\PostController@show`)
- `GET /api/categories` (`api.categories.index`, `Api\CategoryController@index`)
- `GET /api/categories/{category}` (`api.categories.show`, `Api\CategoryController@show`)
- `POST /api/login` (`api.login`, `Api\AuthController@login`)
- `POST /api/logout` (`api.logout`, `Api\AuthController@logout`)
- `POST /api/posts` (`api.posts.store`, `Api\PostController@store`)
- `PUT/PATCH /api/posts/{post}` (`api.posts.update`, `Api\PostController@update`)
- `DELETE /api/posts/{post}` (`api.posts.destroy`, `Api\PostController@destroy`)
- `GET /api/tags` (`api.tags.index`, `Api\\TagController@index`)
- `GET /api/tags/{tag}` (`api.tags.show`, `Api\\TagController@show`)

### Authentification par jeton
L'API utilise Laravel Sanctum en mode jeton personnel (Bearer token).
- `POST /api/login` avec `email` et `password` retourne un jeton (`token`, `token_type: Bearer`).
- Les routes protégées (`/api/logout`, écritures posts) exigent l'en-tête `Authorization: Bearer <token>`.
- `POST /api/logout` révoque le jeton courant.

### Codes d'erreur
- `401` : non authentifié (jeton absent/invalide/révoqué) — ex. `{"message":"Unauthenticated."}`
- `403` : authentifié mais non autorisé (Policy/Gate).
- `404` : ressource introuvable (JSON).
- `422` : validation échouée (messages en français, structure `message` + `errors`).

### Exemple curl.exe
```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Captures d'écran
### Session 13

![alt text](image-21.png)
![alt text](image-22.png)
![alt text](image-23.png)
![alt text](image-24.png)


### Session 14

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](image-25.png)

![Postman : session 14 capture complémentaire](image-26.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](image-27.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy
A rédiger par l'étudiant

### Pourquoi preventLazyLoading est activé
A rédiger par l'étudiant

### Pourquoi l'API utilise des jetons et non la session
A rédiger par l'étudiant
### session15:
. Pourquoi les écritures de l'API passent par PostPolicy

Une seule règle décide qui peut modifier ou supprimer un article, pour le site comme pour l'API. Si la règle change, les deux changent ensemble, et l'API ne peut pas devenir un raccourci qui contourne les droits du site.

2. Pourquoi preventLazyLoading est activé

Quand une relation est lue dans une boucle sans chargement anticipé (with()), Laravel fait une requête SQL par élément : c'est le problème N+1. En développement, cette option transforme ce problème silencieux en erreur visible. Elle est désactivée en production pour ne pas casser le site.

3. Pourquoi l'API utilise des jetons et non la session

Le groupe api n'a ni session ni cookie. Un client qui n'est pas un navigateur (application mobile, script, Postman) envoie donc un jeton à chaque requête, dans l'en-tête Authorization: Bearer. Chaque appareil a son jeton, et on peut en révoquer un sans toucher aux autres.
