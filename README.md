# 🚀 Symfony Starter Pack

Un environnement de développement Docker complet et optimisé pour les projets Symfony.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php)
![Symfony](https://img.shields.io/badge/Symfony-7.x-000000?style=flat-square&logo=symfony)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker)
![Apache](https://img.shields.io/badge/Apache-2.4-D22128?style=flat-square&logo=apache)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql)

## 📋 Table des matières

- [Prérequis](#prérequis)
- [Installation](#installation)
- [Utilisation](#utilisation)
- [Services inclus](#services-inclus)
- [Commandes Make](#commandes-make)
- [Configuration](#configuration)
- [Développement](#développement)
- [FAQ](#faq)

## 📦 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- [Docker](https://docs.docker.com/get-docker/) (version 20.10+)
- [Docker Compose](https://docs.docker.com/compose/install/) (version 2.0+)
- [Make](https://www.gnu.org/software/make/) (généralement préinstallé sur macOS/Linux)

### Vérification des prérequis

```bash
docker --version
docker-compose --version
make --version
```

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone <votre-repo>
cd starter-template
```

### 2. Configuration de l'environnement

```bash
# Copier le fichier de configuration d'exemple
cp .env.dist .env

# Éditer le fichier .env avec vos paramètres
nano .env  # ou votre éditeur préféré
```

**⚠️ Important** : Le fichier `.env` contient des informations sensibles et ne doit **jamais** être versionné !

### 3. Démarrer l'environnement

```bash
# Construire et démarrer tous les services
make build

# Ou simplement démarrer si déjà construit
make run
```

### 4. Installer les dépendances Symfony

```bash
# Installer les dépendances Composer
make install

# Ou initialiser un nouveau projet Symfony
make shell
symfony new . --webapp --version="7.1.*"
```

### 5. Vérifier l'installation

Ouvrez votre navigateur et accédez à :
- **Application Symfony** : [http://localhost:8000](http://localhost:8000)
- **HTTPS** : [https://localhost:8443](https://localhost:8443)
- **phpMyAdmin** : [http://localhost:8001](http://localhost:8001)
- **Mailpit** : [http://localhost:8025](http://localhost:8025)

## 🛠 Services inclus

| Service              | Description                    | Port      | URL                                     |
| -------------------- | ------------------------------ | --------- | --------------------------------------- |
| **Apache + PHP 8.3** | Serveur web principal          | 8000/8443 | [localhost:8000](http://localhost:8000) |
| **MySQL 8.0**        | Base de données                | 3306      | `localhost:3306`                        |
| **phpMyAdmin**       | Interface d'administration BDD | 8001      | [localhost:8001](http://localhost:8001) |
| **Mailpit**          | Serveur mail local             | 8025      | [localhost:8025](http://localhost:8025) |

### 🔧 Outils préinstallés

- **PHP 8.3** avec extensions : `gd`, `intl`, `pdo_mysql`, `opcache`, `zip`
- **Composer** (dernière version)
- **Symfony CLI 5.12+**
- **Apache** avec mod_rewrite et SSL
- **Git** pour la gestion de version

## 📝 Commandes Make

### Gestion Docker

```bash
make run        # Démarrer les containers
make build      # Construire et démarrer
make stop       # Arrêter les containers
make down       # Supprimer les containers
make restart    # Redémarrer les services
make ps         # Voir le statut des containers
```

### Développement

```bash
make shell      # Accéder au container Apache
make install    # Installer les dépendances Composer
make compile    # Compiler les assets Symfony
make help       # Afficher toutes les commandes
```

## ⚙️ Configuration

### Fichiers d'environnement

**🔒 Sécurité importante** : 

- **`.env.dist`** : Template de configuration (versionné)
- **`.env`** : Configuration locale (⚠️ **JAMAIS** versionné)

```bash
# Première installation
cp .env.dist .env

# Puis éditer .env avec vos valeurs
nano .env
```

**Variables importantes dans `.env` :**

```bash
# Environnement Symfony
APP_ENV=dev                    # dev/prod/test
APP_SECRET=your_secret_key     # Clé secrète unique

# Base de données
DATABASE_URL="mysql://root:root@mysql:3306/starter_pack"

# Mailer (Mailpit en développement)
MAILER_DSN=smtp://mailpit:1025

# CORS pour les APIs
CORS_ALLOW_ORIGIN='^https?://(localhost|127\.0\.0\.1)(:[0-9]+)?$'
```

### Autres configurations

Les configurations système se trouvent dans :

- `docker-compose.yml` : Configuration des services
- `docker/etc/php/php.ini` : Configuration PHP
- `docker/etc/apache/` : Configuration Apache
- `docker/etc/mysql/my.cnf` : Configuration MySQL

### Configuration MySQL

```yaml
Database: starter_pack
Username: root
Password: root
Host: mysql (depuis les containers) / localhost (depuis l'hôte)
Port: 3306
```

### Configuration Mailpit

```yaml
SMTP Host: mailpit
SMTP Port: 1025
Web Interface: http://localhost:8025
```

## 🔨 Développement

### Créer un nouveau projet Symfony

```bash
# Accéder au container
make shell

# Créer un nouveau projet
symfony new . --webapp --version="7.1.*"

# Ou avec Composer
composer create-project symfony/webapp .
```

### Commandes Symfony courantes

```bash
# Depuis l'hôte (avec make shell d'abord)
make shell

# Dans le container
symfony console cache:clear
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony console debug:router
```

### Gestion des assets

```bash
# Compiler les assets
make compile

# Ou manuellement dans le container
php bin/console asset-map:compile
```

## 🐛 FAQ

### Q: Les containers ne démarrent pas
**R:** Vérifiez que Docker est démarré et que les ports ne sont pas déjà utilisés :
```bash
docker ps
lsof -i :8000,8001,8025,3306
```

### Q: Permission denied sur les fichiers
**R:** Ajustez les permissions :
```bash
sudo chown -R $USER:$USER app/symfony
chmod -R 755 app/symfony
```

### Q: La base de données n'est pas accessible
**R:** Attendez que MySQL soit complètement démarré :
```bash
make ps  # Vérifier le statut
docker-compose logs mysql  # Voir les logs
```

### Q: Comment réinitialiser complètement l'environnement ?
**R:** 
```bash
make down
docker system prune -f
docker volume prune -f
make build
```

### Q: Comment mettre à jour les images Docker ?
**R:**
```bash
docker-compose pull
make build
```

### Q: Que faire si j'ai accidentellement commité mon fichier .env ?
**R:** 
```bash
# Supprimer le fichier du cache Git
git rm --cached .env

# Ajouter .env au .gitignore s'il n'y est pas déjà
echo ".env" >> .gitignore

# Committer la suppression
git commit -m "Remove .env from version control"

# Regénérer un nouveau .env depuis .env.dist
cp .env.dist .env
```

## 🔒 Sécurité & Bonnes pratiques

### Variables d'environnement
- ✅ **Toujours** utiliser `.env.dist` comme template
- ❌ **Jamais** commiter les fichiers `.env*` 
- 🔄 **Toujours** regénérer `APP_SECRET` en production
- 🔐 **Utiliser** des mots de passe forts en production

### Développement
- 🔧 Utiliser `APP_ENV=dev` en développement
- 🚀 Basculer vers `APP_ENV=prod` en production
- 📝 Tester régulièrement avec `APP_ENV=test`
- 🧹 Nettoyer le cache : `make shell` puis `symfony console cache:clear`

## 📁 Structure du projet

```
starter-template/
├── app/symfony/              # Code source Symfony
├── docker/
│   ├── build/apache/         # Dockerfile Apache
│   └── etc/                  # Configurations
│       ├── apache/           # Config Apache + SSL
│       ├── mysql/            # Config MySQL
│       └── php/              # Config PHP
├── docker-compose.yml        # Configuration Docker Compose
├── Makefile                  # Commandes de développement
└── README.md                 # Documentation
```

## 🤝 Contribution

1. Fork le projet
2. Créez votre branche : `git checkout -b feature/nouvelle-fonctionnalite`
3. Committez : `git commit -m 'Ajout nouvelle fonctionnalité'`
4. Push : `git push origin feature/nouvelle-fonctionnalite`
5. Ouvrez une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

**💡 Conseil** : Pour une expérience optimale, utilisez un IDE compatible avec Symfony comme PHPStorm ou VS Code avec les extensions Symfony.

