# Session 13 - Défi

## Niveau 1 : tags dans l'API

- Ajout d'une clé `tags` dans `PostResource` avec `whenLoaded('tags', fn () => $this->tags->pluck('name')->values())`.
- Chargement anticipé de `tags` dans `Api\PostController@index()` (`->with('user', 'category', 'tags')`) et dans `show()` (`$post->load('user', 'category', 'tags')`) pour éviter le N+1 et les erreurs de lazy loading.

## Niveau 2 : `body` uniquement sur le détail

- Ajout de `body` dans `PostResource` avec `when($request->routeIs('api.posts.show'), $this->body)`.
- Résultat : `/api/posts` ne renvoie pas `body`, `/api/posts/{post}` le renvoie.
