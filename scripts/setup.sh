#!/bin/bash

# VOYA Voice Setup Script
echo "Setting up VOYA Voice development environment..."

# Create environment files
echo "Creating environment files..."
if [ ! -f .env ]; then
    cp .env.example .env
    echo "Created .env from .env.example"
fi

if [ ! -f frontend/.env.local ]; then
    cp frontend/.env.local.example frontend/.env.local
    echo "Created frontend/.env.local from example"
fi

if [ ! -f backend/.env ]; then
    cp backend/.env.example backend/.env
    echo "Created backend/.env from example"
fi

# Generate application key for Laravel
echo "Generating Laravel application key..."
docker-compose exec backend php artisan key:generate

# Generate JWT secret
echo "Generating JWT secret..."
docker-compose exec backend php artisan jwt:secret

# Create necessary directories
echo "Creating directories..."
mkdir -p storage/logs
mkdir -p storage/app
mkdir -p database/backups
mkdir -p asterisk/sounds/custom

# Set permissions
echo "Setting permissions..."
chmod -R 755 storage
chmod -R 755 database/backups
chmod +x scripts/*.sh

# Install dependencies
echo "Installing backend dependencies..."
docker-compose exec backend composer install

echo "Installing frontend dependencies..."
docker-compose exec frontend npm install

# Run database migrations
echo "Running database migrations..."
docker-compose exec backend php artisan migrate --seed

# Create default organization and admin user
echo "Creating default admin user..."
docker-compose exec backend php artisan db:seed --class=DefaultUserSeeder

echo "Setup completed successfully!"
echo ""
echo "Access your application at:"
echo "- Frontend: http://localhost:3000"
echo "- Backend API: http://localhost:8000"
echo "- Grafana: http://localhost:3001 (admin/admin)"
echo "- Kibana: http://localhost:5601"
echo ""
echo "Default admin credentials:"
echo "- Email: admin@voyavoice.com"
echo "- Password: password123"