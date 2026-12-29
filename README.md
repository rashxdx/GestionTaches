# Gestionnaire de tâches

Application web de gestion de tâches développée dans le cadre de mon stage afin de mettre en pratique les technologies du développement web.

## Fonctionnalités

- Ajouter une tâche.
- Modifier une tâche.
- Supprimer une tâche.
- Marquer une tâche comme terminée.
- Consulter les tâches enregistrées.
- Rechercher et filtrer les tâches.
- Afficher des statistiques sur les tâches.

## Technologies utilisées

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- XAMPP

## Structure du projet

```text
GestionTaches/
├── css/
│   └── style.css
├── js/
│   └── script.js
├── index.html
├── db.php
├── addTask.php
├── updateTask.php
├── deleteTask.php
├── getTasks.php
├── README.md
└── .gitignore
```

## Installation et lancement

1. Installer XAMPP.
2. Placer le dossier `GestionTaches` dans le répertoire `htdocs`.
3. Démarrer Apache et MySQL depuis le panneau XAMPP.
4. Créer une base de données nommée `gestion_taches` dans phpMyAdmin.
5. Créer la table `taches` avec les champs utilisés par l'application.
6. Configurer les paramètres de connexion dans `db.php`.
7. Ouvrir l'application dans le navigateur :

   http://localhost/GestionTaches/

## À propos

Ce projet utilise PHP pour communiquer avec MySQL et JavaScript pour échanger avec les fichiers PHP à l'aide de requêtes Fetch API.