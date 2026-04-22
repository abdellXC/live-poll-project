# Live Poll Project

Bienvenue sur le projet Live Poll ! Ce répertoire contient le code source de notre application de sondage et de quiz interactif.

Le projet est entièrement "Dockerisé" pour que n'importe quel membre de l'équipe puisse le lancer en 2 minutes sans avoir à installer PHP ou PostgreSQL localement.

---

## 🚀 Démarrer le Projet

Assurez-vous d'avoir [Docker](https://docs.docker.com/get-docker/) et [Docker Compose](https://docs.docker.com/compose/install/) installés sur votre machine.

Pour tout lancer (Serveur Web, Application PHP, Base de données, WebSocket), ouvrez votre terminal dans ce dossier et tapez :

```bash
sudo docker-compose up -d
```

L'application sera alors accessible directement depuis votre navigateur :
👉 **http://localhost**

*(Pour couper toutes les instances, vous pourrez plus tard taper `sudo docker-compose down`).*

---

## 📖 Guide d'Utilisation

L'application offre un parcours très simple pour les participants :

1. **Inscription / Connexion :** Chaque joueur doit se créer un compte (ou se connecter) pour associer ses réponses à son profil.
2. **Le Tableau de Bord (Dashboard) :** Une fois connecté, l'utilisateur a une vue d'ensemble sur son profil.
3. **Menu des Catégories :** Le joueur se rend sur l'onglet *Catégories* pour sélectionner le thème du quiz auquel il veut participer.
4. **La Session de Jeu (Le Live Poll) :** 
   - Les questions s'enchaînent dynamiquement sans nécessiter de recharger toute la page.
   - À chaque choix, la réponse est envoyée en direct à la base de données.
   - Si la réponse est correcte, les points s'accumulent instantanément.
5. **Le Classement (Leaderboard) :** Accessible dans le menu principal, il affiche le "Top 20" de tous les utilisateurs (triés par score total cumulé). Parfait pour attiser la compétition !

---

## 🗄️ Base de Données & Identifiants

Pour visualiser le contenu de la base de données (pour voir les questions, les utilisateurs ou les réponses), vous n'avez besoin de rien installer, l'application est fournie avec **Adminer**.

Une fois que Docker est lancé, allez sur cette page :
👉 **http://localhost:8081**

Connectez-vous avec ces identifiants de développement :
- **Système :** `PostgreSQL`
- **Serveur :** `postgres`
- **Utilisateur :** `livepoll`
- **Mot de passe :** `livepoll_secret_2024`
- **Base de données :** `livepoll`

*(Si vous préférez utiliser votre propre logiciel comme DBeaver ou pgAdmin, le port `5432` est également ouvert en direct sur votre `localhost`).*

### Option 3 : En ligne de commande (Terminal)
Si vous aimez utiliser le terminal, voici deux méthodes rapides pour voir ou manipuler vos données sans interface.

**Méthode SQL (Via PostgreSQL) :**
```bash
# Voir toutes les parties jouées :
sudo docker-compose exec postgres psql -U livepoll -d livepoll -c "SELECT * FROM game_sessions;"

# Voir le détail de toutes les réponses :
sudo docker-compose exec postgres psql -U livepoll -d livepoll -c "SELECT * FROM answers;"
```

**Méthode PHP (Via Laravel Tinker) :**
Entrez dans la console interactive de l'application :
```bash
sudo docker-compose exec app1 php artisan tinker
```
Puis, parlez directement à la base de données en PHP :
```php
// Afficher toutes les parties :
App\Models\GameSession::all();

// En sortir :
exit
```

---

## 🛠️ Dépannage (Troubleshooting)

**Problème courant lors du premier lancement :**
Si l'application affiche une page d'erreur fatale ou qu'une erreur SQL indique que la table `users` n'existe pas, cela signifie qu'une micro-coupure réseau a empêché l'initialisation de se terminer (téléchargement corrompu).

**La solution "magique" :**
Tapez cette commande entière dans votre terminal. Elle forcera l'installation propre de tous les paquets et recréera la base de données de zéro :

```bash
sudo docker-compose exec app1 sh -c "composer clear-cache && composer install && php artisan migrate:fresh --seed"
```
