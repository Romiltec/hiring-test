#!/bin/bash

set -e

echo "🚀 Setting up Dockerized Exam Management System..."

# Stop existing containers
echo "📦 Stopping existing containers..."
docker-compose down

# Copy environment file
echo "⚙️ Setting up environment..."
cp .env.docker .env

# Generate application key
echo "🔑 Generating application key..."
php artisan key:generate --force

# Update docker-compose with the generated key
APP_KEY=$(grep APP_KEY .env | cut -d '=' -f2)
sed -i.bak "s|APP_KEY: base64:YourAppKeyHere123456789012345678901234567890=|APP_KEY: $APP_KEY|g" docker-compose.yml

echo "🏗️ Building and starting containers..."
docker-compose up --build -d

echo "⏳ Waiting for database to be ready..."
sleep 30

echo "📊 Running database migrations..."
docker-compose exec backend php artisan migrate --force

echo "🌱 Seeding database..."
docker-compose exec backend php artisan db:seed --force

echo "📚 Generating API documentation..."
docker-compose exec backend php artisan scribe:generate --no-interaction

echo "✅ Setup complete!"
echo ""
echo "🌐 Application URLs:"
echo "   Frontend: http://localhost:3000"
echo "   Backend API: http://localhost:8080"
echo "   API Documentation: http://localhost:8080/docs"
echo ""
echo "👤 Test Users:"
echo "   Admin: admin@example.com / password"
echo "   Supervisor: supervisor@example.com / password" 
echo "   Student: student@example.com / password"
echo ""
echo "🔧 Useful commands:"
echo "   View logs: docker-compose logs -f"
echo "   Stop: docker-compose down"
echo "   Restart: docker-compose restart"