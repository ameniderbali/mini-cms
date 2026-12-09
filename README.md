# api-location-materiel

## Description
API REST Laravel pour la gestion de location de matériel de camping et de sport. Elle permet de consulter les familles de matériel et les matériels disponibles, de filtrer les matériels par famille, et de gérer les matériels via des endpoints protégés par jeton Sanctum. Les utilisateurs authentifiés peuvent créer des matériels, tandis que la modification et la suppression sont réservées au propriétaire du matériel.

## Les quatre rôles
| Rôle | Modèle | Description |
| --- | --- | --- |
| Propriétaire (owner) | `User` | Utilisateur authentifié qui possède des matériels et peut créer/modifier/supprimer ses propres matériels. |
| Ressource principale | `Materiel` | Matériel louable (nom, description, prix par jour, quantité, date d'achat, disponibilité), rattaché à un utilisateur et à une famille. |
| Ressource parente | `Famille` | Catégorie de matériel (nom, slug). Lecture seule dans l'API. |
| Étiquette | `Activite` | Activité associée aux matériels (nom, slug), relation N:N avec `Materiel`. |

## Installation

### Bash
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell
```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

## Comptes de test
Comptes créés par `DatabaseSeeder` (mot de passe : `password`) :
- `test@example.com` / `password` (Test User)
- `second@example.com` / `password` (Second User)

## Endpoints
| Méthode | URI | Nom | Action | Auth |
| --- | --- | --- | --- | --- |
| GET | `/api/familles` | `api.familles.index` | Liste des familles | Non |
| GET | `/api/familles/{famille}` | `api.familles.show` | Détail d'une famille | Non |
| POST | `/api/login` | `api.login` | Connexion, émission d'un jeton | Non |
| POST | `/api/logout` | `api.logout` | Déconnexion, révocation du jeton courant | Oui (Sanctum) |
| GET | `/api/materiels` | `api.materiels.index` | Liste paginée des matériels (`?famille=<slug>`, `?per_page=`) | Non |
| POST | `/api/materiels` | `api.materiels.store` | Création d'un matériel | Oui (Sanctum) |
| GET | `/api/materiels/{materiel}` | `api.materiels.show` | Détail d'un matériel | Non |
| PUT/PATCH | `/api/materiels/{materiel}` | `api.materiels.update` | Modification d'un matériel (propriétaire) | Oui (Sanctum) |
| DELETE | `/api/materiels/{materiel}` | `api.materiels.destroy` | Suppression d'un matériel (propriétaire) | Oui (Sanctum) |
| GET | `/api/user` | — | Utilisateur authentifié courant | Oui (Sanctum) |

## Authentification par jeton
L'API utilise Laravel Sanctum avec des jetons personnels (Bearer token).
- `POST /api/login` avec `email` et `password` retourne un JSON contenant `token` (jeton en clair) et `token_type` (`Bearer`).
- Les routes protégées doivent envoyer l'en-tête `Authorization: Bearer <token>` et `Accept: application/json`.
- `POST /api/logout` révoque le jeton courant.

## Codes d'erreur
- `401` : non authentifié (jeton absent, invalide ou révoqué). Exemple : `{"message":"Unauthenticated."}`
- `403` : authentifié mais non autorisé (Policy). Exemple : `{"message":"This action is unauthorized."}`
- `404` : ressource introuvable. Exemple : `{"message":"No query results for model [App\\Models\\Materiel] 999999"}`
- `422` : validation échouée. Exemple : `{"message":"...","errors":{"champ":["..."]}}` (messages en français).

## Exemple curl.exe
```bash
curl.exe -X POST http://localhost:8000/api/materiels ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer VOTRE_JETON" ^
  -H "Content-Type: application/json" ^
  -d "{\"famille_id\":1,\"nom\":\"Tente 2 places\",\"description\":\"Tente légère\",\"prix_par_jour\":15,\"quantite\":3,\"date_achat\":\"2026-05-10\",\"disponible\":true,\"activites\":[1]}"
```

## Collection Postman
Une collection Postman (export v2.1) peut être placée dans `docs/postman/`. Elle utilise les variables `base_url` et `token` (la variable `token` doit rester vide avant export).
![alt text](<Capture d'écran 2026-12-09 082157.png>) ![alt text](<Capture d'écran 2026-12-09 083005.png>) ![alt text](<Capture d'écran 2026-12-09 083055.png>) ![alt text](<Capture d'écran 2026-12-09 083147.png>) ![alt text](<Capture d'écran 2026-12-09 083348.png>) ![alt text](<Capture d'écran 2026-12-09 083555.png>) ![alt text](<Capture d'écran 2026-12-09 083847.png>) ![alt text](<Capture d'écran 2026-12-09 084031.png>) ![alt text](<Capture d'écran 2026-12-09 084133.png>) ![alt text](<Capture d'écran 2026-12-09 084215.png>) ![alt text](<Capture d'écran 2026-12-09 084356.png>)

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Chaque <Main> est créée par un utilisateur et garde son user_id. Cela permet de savoir à qui appartient chaque enregistrement. À la création, l'API prend l'utilisateur du jeton et jamais un user_id envoyé par le client, donc personne ne peut créer au nom d'un autre. La <Main>Policy protège les écritures : seul le propriétaire peut modifier ou supprimer sa <Main>. Un autre utilisateur, même connecté avec un jeton valide, reçoit un 403. La règle est écrite une seule fois dans la Policy, et le contrôleur et la Form Request l'appellen
### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Une application cliente (site, application mobile) veut afficher seulement les articles d'un thème, par exemple tous les articles « Blade ». Sans filtre, elle devrait télécharger tous les articles puis trier de son côté, ce qui est lent et coûteux. Avec ?tag=blade, le serveur renvoie directement la bonne liste, paginée, et refuse avec un 422 un tag qui n'existe pas.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

GET /api/posts : pour chaque article, PostResource lit l'auteur, la catégorie et les tags. Sans with(), Laravel ferait 1 requête pour la liste, puis 3 requêtes de plus par article (1 + 3N). Je l'ai évité en chargeant les relations dans le contrôleur avec with('user', 'category', 'tags'), et la Resource les lit avec whenLoaded. preventLazyLoading lève une erreur si j'en oublie une. Pour les tags, withCount compte les articles en une seule requêtee.
withCount compte les articles en une seule requêtee.
