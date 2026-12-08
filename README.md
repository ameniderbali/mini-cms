## État actuel (tag lab-08)

- GET /api/categories et GET /api/categories/{category}, avec le nombre d'articles publiés de chaque catégorie.
- GET /api/posts?category=<slug>&tag=<slug> : filtres par catégorie et par tag, comparaison exacte, slug inconnu refusé (422).
- POST /api/login renvoie un jeton Sanctum ; POST /api/logout le révoque.
- POST, PUT/PATCH et DELETE /api/posts protégés par auth:sanctum, avec les mêmes Form Requests et la même PostPolicy que le site (401, 403 et 422 en JSON).
- Tests Pest ApiReadTest et ApiWriteTest.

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

## Session 13

![alt text](image-21.png)
![alt text](image-22.png)
![alt text](image-23.png)
![alt text](image-24.png)


### Session 14

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](![alt text](image-25.png)/![alt text](image-26.png))

![Postman : PUT sur l'article d'un autre auteur, réponse 403](![alt text](image-27.png))
