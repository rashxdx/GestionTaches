Gestionnaire de tâches

Application web de gestion de tâches développée dans le cadre de mon stage afin de mettre en pratique les technologies du développement web.

Fonctionnalités

* Ajouter une tâche.
* Modifier une tâche.
* Supprimer une tâche.
* Marquer une tâche comme terminée.
* Consulter les tâches enregistrées.
* Rechercher et filtrer les tâches.
* Afficher des statistiques sur les tâches.
* Enregistrer les données dans une base de données MySQL.

Technologies utilisées

* HTML5
* CSS3
* JavaScript
* PHP
* MySQL
* PDO
* Fetch API
* XAMPP
* Git et GitHub

Structure du projet

GestionTaches/
├── css/
│   └── style.css
├── js/
│   └── script.js
├── index.html
├── addTask.php
├── updateTask.php
├── deleteTask.php
├── getTasks.php
├── database.sql
├── db.example.php
├── .gitignore
└── README.md

Installation et lancement

1. Installer XAMPP

Télécharger et installer XAMPP sur votre ordinateur.

2. Copier le projet

Placer le dossier GestionTaches dans le répertoire htdocs de XAMPP.

3. Démarrer les services

Ouvrir le panneau de contrôle XAMPP et démarrer Apache et MySQL.

4. Créer la base de données

* Ouvrir phpMyAdmin à l’adresse http://localhost/phpmyadmin.
* Aller dans l’onglet Importer.
* Sélectionner le fichier database.sql.
* Lancer l’importation.

Ce fichier crée automatiquement la base de données gestion_taches et la table taches.

5. Configurer la connexion

* Copier db.example.php et nommer la copie db.php.
* Ouvrir db.php.
* Configurer les paramètres de connexion à MySQL selon votre installation locale.

6. Lancer l’application

Ouvrir le navigateur et accéder à :

http://localhost/GestionTaches/

Fonctionnement technique

JavaScript utilise Fetch API pour communiquer avec les fichiers PHP.

PHP traite les requêtes et utilise PDO pour communiquer avec la base de données MySQL.

Les tâches sont enregistrées durablement dans la base de données.

Auteur

Projet réalisé dans le cadre d’un stage en développement web.