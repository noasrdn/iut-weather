# Lancer iut-weather

L'appli tourne entièrement dans Docker. PHP, Composer et Bun sont dans le conteneur, pas sur le Mac : `php: command not found` sur le Mac est normal.

## À chaque session

1. Ouvrir **Docker Desktop** et attendre « Engine running ».
2. Dans le terminal du Mac, démarrer les conteneurs :
   ```sh
   cd ~/Desktop/Dev/Laravel/iut-weather
   task up
   ```
3. Ouvrir un terminal dans le conteneur, lancer Vite (CSS/JS + rechargement auto) et **laisser ce terminal ouvert** :
   ```sh
   task term
   bun dev
   ```
4. Ouvrir http://localhost:8081
5. Pour les commandes Laravel (`php artisan ...`, `composer ...`), ouvrir un **deuxième** terminal avec `task term`.

En fin de session : `Ctrl + C` dans le terminal de `bun dev`, puis `task down` sur le Mac (optionnel).

## Se connecter

Compte de test (créé par `php artisan db:seed`) :

- Email : `test@example.com`
- Mot de passe : `password`

Si le compte n'existe plus (après un `migrate:fresh` par exemple), dans `task term` :

```sh
php artisan db:seed
```

Tu peux aussi créer ton propre compte via http://localhost:8081/register

## Adresses utiles

| Adresse | Service |
| --- | --- |
| http://localhost:8081 | L'appli |
| http://localhost:8081/weather | Page météo OpenWeather (champ ville, ex. `/weather?city=Dijon`) |
| http://localhost:8025 | Mailpit (e-mails envoyés par l'appli) |
| `localhost:5434` | PostgreSQL depuis le Mac (base, user, mot de passe : `iutweather`) |

## Première installation (après un nouveau `git clone` uniquement)

Dans `task term` :

```sh
composer install
bun install
cp .env.example .env   # si .env n'existe pas
php artisan key:generate
php artisan migrate --seed
```

## Problèmes fréquents

| Symptôme | Solution |
| --- | --- |
| Page sans style / « Vite manifest not found » | `bun dev` n'est pas lancé : `task term` puis `bun dev` |
| Page sans style après avoir arrêté Vite | Relancer `bun dev`, ou supprimer `public/hot` |
| `public/hot` contient `http://[::]:5173` | Vérifier que `vite.config.js` a bien `server.hmr.host: 'localhost'`, puis relancer `bun dev` |
| `php: command not found` | Taper la commande dans le conteneur (`task term`) |
| `Cannot connect to the Docker daemon` | Lancer Docker Desktop, puis `task up` |
| `port is already allocated` | Un autre projet utilise 8081, 5173 ou 5434 : `docker ps` puis `docker stop <nom>` |
| Erreur de connexion à la base | `task up` ; dans `.env`, `DB_HOST` doit rester `postgresql` |
