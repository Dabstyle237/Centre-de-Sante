# 🚀 Guide d'Hébergement - Centre de Santé

## 📋 Étapes de Déploiement

### 1. Préparation du Projet

```bash
# 1. Créer une archive ZIP du projet
# Exclure : node_modules, .git, storage/logs

# 2. Upload sur le serveur
# Via FTP, SFTP ou Git
```

### 2. Configuration Serveur

#### Requis techniques :
- ✅ PHP 8.2+
- ✅ MySQL 5.7+ / MariaDB 10.3+
- ✅ Composer
- ✅ Node.js & NPM
- ✅ Extension PHP : mbstring, openssl, pdo, tokenizer, xml

#### Configuration Apache :
```apache
# Activer mod_rewrite
a2enmod rewrite

# VirtualHost exemple :
<VirtualHost *:80>
    ServerName votredomaine.com
    DocumentRoot /var/www/centre-sante/public
    
    <Directory /var/www/centre-sante>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 3. Installation sur le Serveur

```bash
# 1. Décompresser l'archive
unzip centre-sante.zip
cd centre-sante

# 2. Installer les dépendances
composer install --optimize-autoloader --no-dev
npm install
npm run build

# 3. Configuration
cp env-production.example .env
php artisan key:generate

# 4. Modifier .env avec vos informations :
# - APP_URL (votre domaine)
# - DB_DATABASE, DB_USERNAME, DB_PASSWORD
# - MAIL_*

# 5. Optimisation
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# 7. Base de données
php artisan migrate --force
php artisan db:seed --force
```

## 🌐 Options d'Hébergement

### Option 1 : Hébergement Partagé (Recommandé pour débuter)

**Hostinger Premium Web Hosting**
- Prix : ~8€/mois
- PHP 8.2+ inclus
- MySQL inclus
- SSL gratuit
- Support 24/7

**Étapes Hostinger :**
1. Souscrire à l'offre Premium
2. Créer la base de données MySQL
3. Upload des fichiers via FTP
4. Configurer le domaine
5. Exécuter les commandes d'installation

### Option 2 : VPS Cloud (Plus performant)

**DigitalOcean Droplet**
- Prix : ~15€/mois
- Contrôle total
- Performances excellentes

**Configuration VPS :**
```bash
# Installation LEMP stack
sudo apt update
sudo apt install nginx mysql-server php8.2-fpm php8.2-mysql composer

# Configuration Nginx
server {
    listen 80;
    server_name votredomaine.com;
    root /var/www/centre-sante/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        include snippets/fastcgi-php.conf;
    }
}
```

### Option 3 : Laravel Forge (Le plus simple)

**Laravel Forge + DigitalOcean**
- Prix : ~25€/mois total
- Déploiement automatique
- Monitoring inclus
- SSL automatique

**Étapes Forge :**
1. Créer un compte Forge
2. Lier un serveur DigitalOcean
3. Connecter votre repository Git
4. Configurer le déploiement automatique
5. Déployer en 1 clic

## 🔧 Configuration Essentielle

### Sécurité
```bash
# 1. Cacher les fichiers sensibles
# .htaccess déjà configuré

# 2. HTTPS obligatoire
# Configurer SSL (Let's Encrypt gratuit)

# 3. Backup quotidien
php artisan db:backup
```

### Performance
```bash
# 1. Cache activé
php artisan config:cache
php artisan route:cache

# 2. Assets optimisés
npm run build

# 3. Base de données optimisée
# Index sur les colonnes fréquemment recherchées
```

## 📊 Monitoring

### À surveiller :
- ✅ Espace disque
- ✅ Utilisation mémoire
- ✅ Traffic
- ✅ Erreurs PHP
- ✅ Performance base de données

### Outils recommandés :
- **Uptime Robot** : Monitoring gratuit
- **Google Analytics** : Traffic
- **Sentry** : Erreurs (gratuit pour petit projet)

## 🚨 Dépannage Commun

### Erreur 500 :
```bash
# Vérifier les permissions
chmod -R 755 storage bootstrap/cache

# Vérifier .env
php artisan config:clear
```

### Page blanche :
```bash
# Activer debug temporairement
APP_DEBUG=true dans .env

# Vérifier les logs
tail -f storage/logs/laravel.log
```

### Base de données :
```bash
# Vérifier la connexion
php artisan tinker
>>> DB::connection()->getPdo()
```

## 🎯 Recommandation Finale

**Pour commencer : Hostinger Premium**
- Facile à configurer
- Support technique
- Bonnes performances

**Pour la croissance : Laravel Forge**
- Déploiement automatique
- Monitoring inclus
- Évolutif

## 📞 Support

En cas de problème :
1. Vérifier les logs : `storage/logs/laravel.log`
2. Vider les caches : `php artisan cache:clear`
3. Redémarrer les services
4. Contacter le support hébergeur

---

**Votre Centre de Santé sera en ligne rapidement !** 🏥✨
