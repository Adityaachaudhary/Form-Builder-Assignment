#!/bin/bash
set -e

echo ""
echo "  FormCraft — Form Builder Setup"
echo "  ================================"
echo ""

# 1. Install dependencies
echo "[1/4] Installing PHP dependencies..."
composer install --no-interaction --prefer-dist

# 2. Set up .env
if [ ! -f ".env" ]; then
    echo "[2/4] Copying .env.example -> .env..."
    cp .env.example .env
    php artisan key:generate
else
    echo "[2/4] .env already exists, skipping..."
fi

# 3. Create SQLite database
echo "[3/4] Creating SQLite database..."
touch database/database.sqlite
php artisan migrate --force 2>/dev/null || true

# 4. Done
echo ""
echo "[4/4] Setup complete!"
echo ""
echo "  Start the server:  php artisan serve"
echo "  Then open:         http://localhost:8000"
echo ""
