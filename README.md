## État actuel (tag lab-07)

- API JSON en lecture seule (pas d'authentification sur ces endpoints).
- Endpoints : `GET /api/posts` (liste paginée des articles publiés) et `GET /api/posts/{post}` (détail d'un article publié).
- Réponses formatées via API Resources (`PostResource`, `CategoryResource`) avec chargement anticipé (`user`, `category`, `tags`).
- Erreurs JSON cohérentes : 403 sur brouillon non autorisé, 404 sur article introuvable, 422 en français sur validation (`per_page`).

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

## Session 13

![alt text](image-21.png)
![alt text](image-22.png)
![alt text](image-23.png)
![alt text](image-24.png)