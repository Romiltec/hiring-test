# Romiltec Hiring Test - Exam Transcripts API

## Project Overview
Laravel API application for managing exam transcripts with role-based authentication and both public/private endpoints.

## Technical Requirements

### Core Technologies
- Laravel 12
- PHP 8.4
- MySQL/PostgreSQL database
- Laravel Sanctum for API authentication
- PHPUnit for testing
- Laravel Pint for code formatting

## Domain Model

### User
- Fields:
  - `id` (primary key)
  - `name`
  - `email` (unique)
  - `password` (hashed)
  - `role` (enum: admin, supervisor, user)
  - `created_at`
  - `updated_at`

### Exam
- Fields:
  - `id` (primary key)
  - `title` (string)
  - `date` (date)
  - `created_at`
  - `updated_at`

### UserExam (Pivot Table)
- Fields:
  - `id` (primary key)
  - `user_id` (foreign key)
  - `exam_id` (foreign key)
  - `vote` (nullable integer/decimal)
  - `created_at`
  - `updated_at`
- Constraints:
  - Unique composite index on `user_id` + `exam_id` (user cannot have the same exam multiple times)

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout (authenticated)

### Private Endpoints

#### Admin Only
- `POST /api/admin/exams` - Create new exam
  - Request body: `{ "title": "string", "date": "YYYY-MM-DD" }`
  - Response: Created exam object

#### Supervisor Only
- `POST /api/supervisor/users/{userId}/exams/{examId}/vote` - Assign vote to user's exam
  - Request body: `{ "vote": number }`
  - Response: Updated user-exam relationship

#### Authenticated Users
- `GET /api/user/exams` - View user's own exams
  - Response: List of user's exams with votes

### Public Endpoints
- `GET /api/exams` - List available exams
  - Query parameters:
    - `sort`: date_asc, date_desc (default: date_desc)
    - `filter[title]`: Filter by title (partial match)
    - `filter[date]`: Filter by exact date
    - `filter[date_from]`: Filter by date range start
    - `filter[date_to]`: Filter by date range end
  - Response: Paginated list of exams

## Authentication & Authorization

### Roles
1. **Admin**
   - Can create new exams
   - Can view all exams
   - Can view own exams

2. **Supervisor**
   - Can assign votes to user exams
   - Can view all exams
   - Can view own exams

3. **User** (default role)
   - Can view own exams
   - Can view list of available exams (public)

### Middleware
- `auth:sanctum` - Protect private endpoints
- `role:admin` - Admin-only endpoints
- `role:supervisor` - Supervisor-only endpoints

## Database Schema

```sql
-- users table
- id (bigint, primary key)
- name (string)
- email (string, unique)
- password (string)
- role (enum: 'admin', 'supervisor', 'user', default: 'user')
- email_verified_at (timestamp, nullable)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)

-- exams table
- id (bigint, primary key)
- title (string)
- date (date)
- created_at (timestamp)
- updated_at (timestamp)

-- user_exam table
- id (bigint, primary key)
- user_id (bigint, foreign key)
- exam_id (bigint, foreign key)
- vote (decimal(5,2), nullable)
- created_at (timestamp)
- updated_at (timestamp)
- unique index on (user_id, exam_id)
```

## Testing Requirements

### Unit Tests
- Model tests (User, Exam, UserExam relationships)
- Policy tests for authorization
- Service layer tests

### Feature Tests
- Authentication flow tests
- Admin exam creation tests
- Supervisor vote assignment tests
- User exam viewing tests
- Public exam listing with filters/sorting tests
- Authorization tests for each role
- Validation tests for all endpoints

### Test Coverage Goals
- Minimum 80% code coverage
- All endpoints must have tests
- All authorization rules must be tested
- All validation rules must be tested

## Code Quality

### Linting
- Use Laravel Pint with default configuration
- Run before committing: `vendor/bin/pint --dirty`

### Code Standards
- Follow PSR-12 coding standards
- Use Laravel conventions for naming and structure
- Implement repository pattern for data access (optional)
- Use Form Requests for validation
- Use Resources for API responses
- Use Policies for authorization

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── Admin/
│   │   │   │   └── ExamController.php
│   │   │   ├── Supervisor/
│   │   │   │   └── UserExamController.php
│   │   │   ├── User/
│   │   │   │   └── ExamController.php
│   │   │   └── Public/
│   │   │       └── ExamController.php
│   ├── Requests/
│   │   ├── CreateExamRequest.php
│   │   ├── AssignVoteRequest.php
│   │   └── LoginRequest.php
│   ├── Resources/
│   │   ├── ExamResource.php
│   │   └── UserExamResource.php
│   └── Middleware/
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Exam.php
│   └── UserExam.php
├── Policies/
│   └── ExamPolicy.php
└── Enums/
    └── UserRole.php
```

## Deliverables

1. Complete Laravel API application
2. Database migrations and seeders
3. Full test suite (unit + feature tests)
4. API documentation (Postman collection or similar)
5. README with setup instructions
6. GitHub repository with clean commit history

## Setup Instructions

1. Clone repository
2. Copy `.env.example` to `.env`
3. Run `composer install`
4. Run `php artisan key:generate`
5. Configure database in `.env`
6. Run `php artisan migrate`
7. Run `php artisan db:seed` (optional, for test data)
8. Run `php artisan test` to verify tests
9. Run `vendor/bin/pint` for code formatting

## Success Criteria

- All endpoints work as specified
- Authentication and authorization properly implemented
- Tests pass with good coverage
- Code is clean and follows Laravel conventions
- Linting passes without errors
- Repository is well-organized with clear documentation