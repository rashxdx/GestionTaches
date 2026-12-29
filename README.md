Gestionnaire de tâches

Application web de gestion de tâches réalisée dans le cadre de mon stage en développement web. Ce projet permet de mettre en pratique les technologies HTML, CSS, JavaScript, PHP et MySQL.

Fonctionnalités

* Ajouter une tâche.
* Modifier le titre, la catégorie, la priorité et la date limite d’une tâche.
* Supprimer une tâche.
* Marquer une tâche comme terminée ou à refaire.
* Consulter les tâches enregistrées.
* Rechercher et filtrer les tâches.
* Afficher des statistiques sur les tâches.
* Enregistrer durablement les données dans une base de données MySQL.

Technologies utilisées

* HTML5
* CSS3
* JavaScript (Vanilla JS)
* PHP 8
* MySQL / MariaDB
* PDO
* Fetch API
* XAMPP
* Git et GitHub

Structure du projet

GestionTaches/
├── api/
│   ├── addTask.php
│   ├── updateTask.php
│   ├── deleteTask.php
│   ├── getTasks.php
│   ├── db.php
│   └── db.example.php
├── css/
│   └── style.css
├── images/
├── js/
│   └── script.js
├── index.html
├── database.sql
├── .gitignore
└── README.md

Installation et lancement

1. Installer XAMPP

Télécharger et installer XAMPP afin de disposer d’un serveur Apache et d’un serveur MySQL ou MariaDB.

2. Copier le projet

Placer le dossier GestionTaches dans le répertoire htdocs de XAMPP.

3. Démarrer les services

Ouvrir le panneau de contrôle XAMPP et démarrer les services Apache et MySQL.

4. Créer la base de données

* Ouvrir phpMyAdmin à l’adresse : http://localhost/phpmyadmin.
* Accéder à l’onglet Importer.
* Sélectionner le fichier database.sql.
* Lancer l’importation.

Le fichier crée la base de données gestion_taches ainsi que la table taches et ses colonnes.

5. Configurer la connexion à la base de données

* Copier le fichier api/db.example.php.
* Renommer la copie en db.php.
* Conserver ce fichier dans le dossier api/.
* Adapter les paramètres de connexion selon la configuration locale de MySQL.

Important : le fichier api/db.php contient les paramètres locaux de connexion. Il est exclu du dépôt GitHub pour protéger les informations de configuration.

6. Lancer l’application

Ouvrir un navigateur et accéder à l’adresse :

http://localhost/GestionTaches/

Fonctionnement technique

L’application utilise JavaScript et Fetch API pour communiquer avec une API développée en PHP.

PHP traite les requêtes reçues et utilise PDO pour accéder à la base de données MySQL.

L’API permet d’effectuer les opérations suivantes :

* Ajouter une tâche.
* Récupérer les tâches.
* Modifier une tâche.
* Supprimer une tâche.

Les données sont stockées durablement dans MySQL afin de rester disponibles après la fermeture du navigateur.

Auteur

Projet réalisé dans le cadre d’un stage en développement web.