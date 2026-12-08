# Session 14 - Défi

- [x] Niveau 1 : collection Postman "Mini-CMS API" créée (variables `base_url`/`token`, 4 requêtes, script Post-response sur Connexion).
- [x] Niveau 2 : collection exportée en v2.1 dans `docs/postman/mini-cms.postman_collection.json` sans jeton.
- [x] Vérification : relance Connexion puis Créer un article (slug changé) -> 201 sans copier-coller de token.

## a) Risque si un jeton est commité dans un dépôt public, et comment l'annuler

Le dépôt étant public, toute personne qui trouve le jeton exporté peut l'utiliser pour agir en mon nom via l'API (créer/modifier/supprimer des contenus, accéder aux routes protégées), comme si elle était authentifiée avec mon compte. Le risque est d'autant plus important que les jetons Sanctum n'expirent pas par défaut.

Pour annuler ce jeton compromis, il faut le révoquer immédiatement : soit appeler `POST /api/logout` en l'utilisant (ce qui supprime le jeton courant), soit supprimer sa ligne correspondante dans la table `personal_access_tokens` (par exemple via tinker / base de données). Il faut ensuite régénérer un nouveau jeton propre et s'assurer que le fichier exporté ne contient plus aucune valeur de token avant de le republier.

## b) Pourquoi utiliser les Form Requests et la PostPolicy pour les écritures API

Les écritures API réutilisent les mêmes Form Requests (`StorePostRequest`, `UpdatePostRequest`) et la même `PostPolicy` que le site pour garder une seule source de vérité des règles métier et d'autorisation. Ainsi, les validations (champs obligatoires, formats, unicité du slug, etc.) et les contrôles d'accès (qui peut créer/modifier/supprimer) sont identiques des deux côtés.

Le principe est « une règle pour deux portes » : si on modifie une règle de validation ou une autorisation dans la Policy/Form Request, le changement s'applique automatiquement au site web et à l'API. Cela évite les divergences, les oublis de sécurité et les bugs où l'API accepterait quelque chose que le site refuse (ou l'inverse).
