# RDV École – Plateforme de gestion des rendez-vous scolaires

## Présentation du projet

**RDV École** est une application web développée avec Laravel, destinée à faciliter la gestion des rendez-vous au sein d'un établissement scolaire.

La plateforme permet aux étudiants de prendre rendez-vous avec les professeurs ou les services administratifs, aux professeurs de gérer leurs disponibilités et aux administrateurs de superviser les différentes activités.

L'objectif est de simplifier la communication, d'améliorer l'organisation et de centraliser la gestion des rendez-vous dans un espace numérique unique.

## Fonctionnalités principales

### Gestion des utilisateurs
- Création et gestion des comptes utilisateurs.
- Authentification et gestion des accès.
- Gestion des rôles et des permissions.

### Espace étudiant
- Consultation des professeurs.
- Consultation des services administratifs.
- Création de demandes de rendez-vous.
- Consultation et suivi des rendez-vous.
- Annulation des demandes selon leur statut.
- Consultation des notifications.

### Espace professeur
- Consultation des demandes de rendez-vous.
- Acceptation ou refus des demandes.
- Gestion des disponibilités.
- Consultation des rendez-vous personnels.
- Réception des notifications.

### Espace administrateur
- Gestion des étudiants.
- Gestion des professeurs.
- Gestion des salles.
- Gestion des services administratifs.
- Gestion des rendez-vous et des disponibilités.
- Consultation du calendrier.
- Consultation des statistiques.
- Génération de documents PDF.

### Espace Super Administrateur
- Gestion des utilisateurs.
- Supervision de la plateforme.
- Consultation de l'historique des activités.
- Accès aux fonctionnalités d'administration.

### Autres fonctionnalités
- Système de notifications.
- Tableau de bord personnalisé selon le rôle.
- Historique des activités.
- Calendrier de gestion des rendez-vous.
- Rapports et statistiques.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.2 | Langage backend |
| Laravel 12 | Framework PHP |
| MySQL | Base de données |
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| JavaScript | Interactivité |
| Blade | Moteur de templates |
| Git & GitLab | Gestion du code source |

## Installation du projet

### 1. Cloner le dépôt

```bash
git clone https://gitlab.com/ayajokh076/gestion-rendezvous.git
```

### 2. Accéder au dossier

```bash
cd gestion-rendezvous
```

### 3. Installer les dépendances PHP

```bash
composer install
```

### 4. Créer le fichier d'environnement

```bash
cp .env.example .env
```

Sous Windows PowerShell, tu peux également utiliser :

```powershell
Copy-Item .env.example .env
```

### 5. Générer la clé de l'application

```bash
php artisan key:generate
```

### 6. Configurer la base de données

Créer une base de données MySQL, puis modifier les paramètres suivants dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rdv_ecole
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les informations selon la configuration locale.

### 7. Exécuter les migrations

```bash
php artisan migrate
```

Si les Seeders du projet sont configurés, les données initiales peuvent être ajoutées avec :

```bash
php artisan db:seed
```

### 8. Installer les dépendances frontend

```bash
npm install
```

Puis compiler les ressources :

```bash
npm run build
```

### 9. Lancer le serveur

```bash
php artisan serve
```

Accéder à l'application depuis :

```text
http://127.0.0.1:8000
```

## Architecture des rôles

La plateforme comprend quatre rôles principaux :

- **Étudiant :** effectue et suit ses demandes de rendez-vous.
- **Professeur :** gère ses disponibilités et traite les demandes.
- **Admin :** gère les ressources et les activités administratives.
- **Super Admin :** supervise les utilisateurs et la plateforme.

## Objectifs pédagogiques

Ce projet a été réalisé dans le cadre d'un projet de fin d'études (PFE).

Il permet de mettre en pratique les compétences en développement web, notamment :

- Développement d'une application web avec Laravel.
- Conception et gestion d'une base de données MySQL.
- Gestion de l'authentification et des rôles.
- Création d'interfaces avec Blade, HTML et CSS.
- Organisation du code selon l'architecture MVC.
- Gestion des opérations CRUD.
- Utilisation de Git pour le suivi du projet.

## Auteur

**Aya Jokh**

Projet de fin d'études – Développement Digital, option Web Full Stack.

## Licence

Ce projet est développé dans un cadre pédagogique.