# Romiltec Hiring Test - Exam Transcripts API

Laravel API application for managing exam transcripts with role-based authentication and comprehensive exam management.

## Features

- **User Authentication** with Laravel Sanctum
- **Role-based Access Control** (Admin, Supervisor, User)
- **Exam Management** - Create and manage exams
- **Vote Assignment** - Supervisors can assign votes to user exams
- **Public API** - Browse available exams with filtering and sorting
- **Comprehensive Testing** - Full test suite with 35 tests
- **API Documentation** - Generated with Scribe

## Tech Stack

- **Laravel 12** with PHP 8.4
- **MySQL 8.0** database (Docker) / **SQLite** (local development)
- **Laravel Sanctum** for API authentication
- **PHPUnit** for testing
- **Scribe** for API documentation
- **Laravel Pint** for code formatting
- **Docker & Docker Compose** for containerized deployment
- **Nginx** web server (Docker deployment)

## Installation

### Option 1: Docker Deployment (Recommended)

1. Clone the repository:
```bash
git clone <repository-url>
cd hiring-test
```

2. Run the automated Docker setup:
```bash
./docker-setup.sh
```

This will:
- Set up the complete environment with MySQL database
- Build and start all containers (backend, frontend, database)
- Run migrations and seed the database
- Generate API documentation
- Configure all services automatically

**Docker Services:**
- **Backend API**: http://localhost:8080
- **Frontend**: http://localhost:3000  
- **API Documentation**: http://localhost:8080/docs
- **Database**: MySQL on port 3306

**Docker Management:**
```bash
# View logs
docker-compose logs -f

# Stop all services
docker-compose down

# Restart services
docker-compose restart

# Rebuild containers
docker-compose up --build -d
```

### Option 2: Local Development

1. Clone the repository:
```bash
git clone <repository-url>
cd hiring-test
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file and configure:
```bash
cp .env.example .env
php artisan key:generate
```

4. Run migrations and seed the database:
```bash
php artisan migrate
php artisan db:seed
```

## API Documentation

Visit the interactive API documentation at:
```
http://localhost:8000/docs
```

The documentation includes:
- Complete endpoint descriptions
- Request/response examples
- Authentication requirements
- Parameter specifications
- Postman collection export
- OpenAPI specification

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout
- `GET /api/user` - Get user profile

### Public Endpoints
- `GET /api/exams` - List available exams (with filtering & sorting)

### User Endpoints
- `GET /api/user/exams` - View my exams and votes

### Admin Endpoints (Admin role required)
- `POST /api/admin/exams` - Create new exam

### Supervisor Endpoints (Supervisor role required)
- `POST /api/supervisor/users/{user}/exams/{exam}/vote` - Assign/update vote

## User Roles

### Admin
- Can create new exams
- Full system access

### Supervisor  
- Can assign votes to user exams
- Can view all exams

### User (default)
- Can view assigned exams and votes
- Can browse public exam listings

## Testing

Run the test suite:
```bash
php artisan test
```

**Test Coverage:**
- 35 tests with 130+ assertions
- Authentication & authorization tests
- Feature tests for all endpoints
- Input validation tests
- Role-based access tests

## Development

### Code Formatting
```bash
vendor/bin/pint
```

### Test Users (Available after seeding)
- **Admin**: admin@example.com (password: password)
- **Supervisor**: supervisor@example.com (password: password)  
- **User**: user@example.com (password: password)

## Example Usage

### 1. Register a new user
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com", 
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### 2. Login and get token
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

### 3. Create exam (Admin only)
```bash
curl -X POST http://localhost:8000/api/admin/exams \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Mathematics Final Exam",
    "date": "2024-06-15"
  }'
```

### 4. Browse public exams
```bash
curl "http://localhost:8000/api/exams?filter[title]=Math&sort=date_asc"
```

## Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── AuthController.php
│   ├── Admin/ExamController.php
│   ├── Supervisor/UserExamController.php  
│   ├── User/ExamController.php
│   └── Public/ExamController.php
├── Models/
│   ├── User.php
│   ├── Exam.php
│   └── UserExam.php
├── Enums/UserRole.php
└── Http/Middleware/CheckRole.php

tests/Feature/
├── AuthenticationTest.php
├── AdminExamTest.php
├── SupervisorVoteTest.php
├── UserExamTest.php  
└── PublicExamTest.php
```

## License

This project is licensed under the [MIT License](https://opensource.org/licenses/MIT).