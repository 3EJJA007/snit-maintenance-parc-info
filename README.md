# SNIT — Gestion de Maintenance du Parc Informatique

Application web PHP/MySQL réalisée dans le cadre d'un stage à la **SNIT (Tunisie)** pour la gestion et la maintenance du parc informatique.

## Fonctionnalités principales
- **Authentification** des utilisateurs (Agents & Techniciens) via `connexion.php`
- **Gestion du matériel informatique** (ajout, modification, suppression, liste et filtrage par type / numéro d'inventaire)
- **Gestion des affectations** de matériel aux agents
- **Demandes de maintenance / réclamations** des agents avec suivi d'état, commentaires des techniciens et pièces jointes
- **Statistiques** par agent (`statistiques_agent.php`)

## Technologies
- **Backend :** PHP (MySQLi)
- **Base de données :** MySQL (`bd (13).sql`)
- **Frontend :** HTML, CSS (`style.css`)

## Installation locale (XAMPP)
1. Copier le dossier du projet dans `C:\xampp\htdocs\maintenance`.
2. Démarrer **Apache** et **MySQL** depuis XAMPP Control Panel.
3. Créer une base de données nommée `bd` dans phpMyAdmin et importer le fichier `bd (13).sql`.
4. Ouvrir `http://localhost/maintenance/connexion.php` dans le navigateur.
