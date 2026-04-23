# Préparation Soutenance - Live Poll Project

Ce document est votre "antisèche" pour la soutenance. Il contient toutes les réponses techniques pour expliquer vos choix à votre professeur.

---

## Partie 1 : Rôle de Lead Data & Persistance (Abdellah Ajebli)

En tant que responsable des données, votre rôle est l'épine dorsale de l'application. Voici les justifications à donner au professeur pour chaque tâche de votre roadmap :

### Modélisation (UML/Merise) & Content Management
* **Pourquoi l'avoir fait ?** Avant de coder, il faut s'assurer que les données soient cohérentes. La modélisation conceptuelle permet de garantir l'intégrité (ex: qu'est-ce qu'il se passe si une catégorie est supprimée ?). Rédiger le contenu (les questions) permet de s'assurer que notre modèle supporte de véritables données (notamment la gestion des caractères spéciaux ou de la longueur du texte).

### 1. Migrations (Générer le schéma)
* **Question probable du prof :** *C'est quoi une migration et pourquoi ne pas avoir importé un fichier SQL classique via phpMyAdmin ?*
* **Votre Réponse :** C'est un système de "contrôle de version" (comme Git) mais pour la structure de la base de données. Au lieu de s'envoyer des scripts `.sql` par mail, on écrit la structure via des classes en PHP. Lors de la "Dockerisation", notre script de démarrage peut recréer l'ensemble des tables (`users`, `categories`, `questions`...) de manière 100% automatisée chez n'importe quel développeur avec une seule commande. C'est la méthode de travail professionnelle DevOps.

### 2. L'ORM Eloquent (Relations des Modèles)
* **Question probable du prof :** *Pourquoi utiliser l'ORM Eloquent plutôt que de faire des requêtes PDO en SQL brut (SELECT * FROM...) ?*
* **Votre Réponse :** L'ORM (Object-Relational Mapping) transforme nos données en vrais "Objets" orientés objet. 
  1. Il **sécurise** automatiquement l'application contre les attaques destructrices d'injection SQL.
  2. Il simplifie les jointures (Relations). Coder `$category->questions()` est bien plus clair et plus facile à manipuler qu'une jointure SQL gauche ou droite. Tout est inter-lié logiquement au lieu d'être abstrait.

### 3. Seeders (Injecter les questions au test)
* **Question probable du prof :** *C'est quoi le rôle de vos "Seeders" ?*
* **Votre Réponse :** Ils peuplent (ensemencent) la base de données vide avec des fausses données ou un catalogue de base après la création des tables. C'est indispensable pour que les autres membres de l'équipe puissent tester le design ou le Live Poll de l'application dès la première seconde d'ouverture, sans avoir besoin d'insérer 20 questions à la main dans un formulaire d'administration caché.

### 4. Docker Volumes (Persistance avec PostgreSQL)
* **Question probable du prof :** *Puisque Docker, par nature, détruit complètement l'environnement quand on l'éteint, comment avez-vous conservé la base de données ?*
* **Votre Réponse :** Dans notre fichier `docker-compose.yml`, j'ai déclaré un Volume Nommé (`postgres_data`). Cela créé un pont : les données du moteur PostgreSQL tournent *dans* le conteneur virtuel, mais les *fichiers matériels* sur lesquels la base s'écrit sont extraits et enregistrés sur le disque dur physique de l'ordinateur hôte. Si on détruit le conteneur, les données, elles, survivent !

---

## Partie 2 : L'Infrastructure Docker et Pédagogie de la Syntaxe

Voici l'explication ligne-par-ligne pour comprendre "où s'exécute le code".

### Le fichier `docker-compose.yml` (L'orchestrateur)
* **`services:`** : La liste de toutes les "machines" virtuelles qui vont bosser ensemble sur leur propre réseau.
* **`nginx:`** : Le garde à la porte (Serveur Web).
  * `ports: "80:80"` : (Syntaxe `Ordinateur:Conteneur`). Tout ce qui tape sur le port 80 de mon PC rentre sur le port 80 du système virtuel.
  * `volumes: - .:/var/www/html` : (**Très important**). Le `.` (point) c'est *mon ordinateur* là où je me trouve. `/var/www/html` c'est le *chemin Linux standard* du conteneur pour le dossier des sites web. Cela synchronise les deux dossiers : si je sauvegarde une ligne de code, elle s'actualise dans le conteneur car c'est un point de "montage/liaison".
* **`app1:` et `app2:`** : L'intelligence de l'application Laravel (PHP). 
  * *Pourquoi 2 fois la même application ?* Pour gérer un pic de charge (scalabilité). Si 6 000 étudiants font un sondage en même temps, 2 applications valent mieux qu'une !
  * `build: context: .` : On dit à Docker : "pour fabriquer cette app, lis le fichier Dockerfile qui est situé dans mon dossier racine(`.`)".
  * `depends_on: postgres` : Assure par sécurité que l'application PHP ne démarre qu'au moment précis où la base de données signale qu'elle est prête à l'emploi.
* **`postgres:`** : L'ordinateur dédié au moteur relationnel Base de Données. (Image Alpine 16).
* **`restart: unless-stopped`** : Règle défensive : si le conteneur plante brutalement, Docker le ressuscite tout seul.

### Le fichier `Dockerfile` (La recette de fabrication du cœur PHP)
Ce fichier fabrique nos "app1" et "app2", sur-mesure.
* **`FROM php:8.3-fpm-alpine`** : La base. On démarre d'un tout petit noyau Linux qui pèse 5 Mégaoctets seulement ("Alpine"), sur lequel il n'y a que PHP d'installé en mode serveur (FPM).
* **`RUN apk add ...`** : On installe les logiciels purs (ZIP, manipulation d'image, Git, librairies C système).
* **`RUN docker-php-ext-install pdo_pgsql ...`** : On active et on compile les ponts ("Drivers") de PHP pour qu'il trouve comment discuter avec PostgreSQL. Sans ça, PDO de PHP ne sait pas quel langage la BDD parle.
* **`COPY --from=composer:2 ...`** : Magnifique astuce ! Plutôt que d'écrire un énorme bloc de code pour installer Composer, on vole le logiciel Composer directement aux créateurs via une de leur image Docker existante.
* **`ENTRYPOINT ["entrypoint.sh"]`** : A l'allumage final du conteneur, avant même d'avaler du trafic, il lance ce script Bash qui va (comme par magie) télécharger nos dépendances manquantes (`composer install`) de manière invisible s'il détecte que notre répertoire /vendor est vide.

### Le fichier `docker/nginx/default.conf` (Le Répartiteur)
Nginx écoute, mais il ne sait pas calculer. Il redirige.
* **`upstream php-fpm { least_conn; server app1... server app2... }`** : C'est le Graal de l'architecture ! C'est ce qu'on appelle un `Load Balancer` (répartiteur de charge). Si Nginx reçoit une grosse demande, il l'envoie à *app1* ou *app2*, en choisissant toujours celui qui a la charge d'activité la plus faible (`least_conn`).
* **`listen 80; ... root /var/www/html/public;`** : Nginx écoute dans la rue (le port public). Son "hall d'entrée principal" et sécurisé pour l'extérieur est le répertoire du code Laravel nommé "public".
* **`location /app` (Les WebSockets)** : Cette zone (Live Poll Temps Réel) ordonne via les mots-clés (`Upgrade $http_upgrade`) que l'utilisateur abandonne le protocole web classique au profit d'un tunnel de discussion TCP permanent (WebSocket) pour ne jamais ralentir à chaque sondage.
* **`location ~ \.php$ { fastcgi_pass php-fpm; }`** : Quand un utilisateur demande une page qui requiert des calculs logiques (.php), Nginx l'encapsule respectueusement dans un protocole super-rapide ("FastCGI") et le jette dans le LoadBalancer "php-fpm" (donc vers *app1* ou *app2*). Ensuite, Nginx attend et affichera le résultat quand l'application PHP aura terminé.
