#!/bin/bash

# Script de déploiement pour le Centre de Santé
echo "🚀 Déploiement du Centre de Santé..."

# 1. Installation des dépendances
echo "📦 Installation des dépendances PHP..."
composer install --optimize-autoloader --no-dev

# 2. Compilation des assets
echo "🎨 Compilation des assets..."
npm install
npm run build

# 3. Configuration de l'environnement
echo "⚙️ Configuration de l'environnement..."
cp .env.example .env
php artisan key:generate

# 4. Optimisation Laravel
echo "⚡ Optimisation de Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Permissions
echo "🔐 Configuration des permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# 6. Migration de la base de données
echo "🗄️ Migration de la base de données..."
php artisan migrate --force

# 7. Seed des données
echo "🌱 Seed des données..."
php artisan db:seed --force

echo "✅ Déploiement terminé avec succès !"
echo "🌐 Votre site est maintenant en ligne !"
