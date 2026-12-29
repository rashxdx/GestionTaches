Gestionnaire de tâches

Application web de gestion de tâches développée dans le cadre de mon stage afin de mettre en pratique les technologies du développement web.

Fonctionnalités

* Ajouter une tâche.
* Modifier une tâche.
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

Ce fichier crée la base de données gestion_taches et la table taches.

5. Configurer la connexion

* Copier le fichier api/db.example.php.
* Renommer la copie en db.php.
* Placer ce fichier dans le dossier api/.
* Adapter les paramètres de connexion à MySQL selon votre installation locale.

Important : le fichier api/db.php contient les paramètres locaux de connexion et n’est pas destiné à être publié sur GitHub.

6. Lancer l’application

Ouvrir le navigateur et accéder à :

http://localhost/GestionTaches/

Fonctionnement technique

JavaScript utilise Fetch API pour communiquer avec les fichiers PHP de l’API.

PHP traite les requêtes et utilise PDO pour communiquer avec la base de données MySQL.

Les opérations d’ajout, de modification, de suppression et de récupération des tâches sont effectuées à travers l’API.

Les données sont enregistrées durablement dans MySQL.

Auteur

Projet réalisé dans le cadre d’un stage en développement web.