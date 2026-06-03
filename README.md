# College Management API

College Management API is a Laravel 10 REST API project used to manage students, courses, and enrollments.

Only authenticated users can access student, course, and enrollment APIs.

The project includes:

- User registration
- User login
- User logout
- Token-based authentication using Laravel Sanctum
- Student CRUD APIs
- Course CRUD APIs
- Enrollment APIs
- Student search functionality
- Student pagination
- Server-side validation
- Proper API response format
- Error handling for unauthorized, not found, and validation errors

---

## Technologies Used

- PHP
- Laravel 10
- MySQL
- Laravel Sanctum
- Postman

---

# Installation Steps

## 1. Clone the Repository

```bash
git clone https://github.com/nishima30/college-management-api.git 



Go inside the project folder:

```bash
cd college-management-api  



2. Install Composer Dependencies

```bash
composer install



3. Copy Environment File

```bash
copy .env.example .env
```` 


Environment Setup

Create a MySQL database with this name:

CREATE DATABASE college; 

Open .env file and update database details if you ve different user other than root or have password



Database Migration Steps

Run the migration command:

php artisan migrate 


Running the Project

Start the Laravel development server:

php artisan serve

The project will run at:

http://127.0.0.1:8000

Base API URL:

http://127.0.0.1:8000/api 







API Usage Instructions

First register or login to get an API token.

After getting the token, pass it in the Authorization header for protected APIs.

Required headers:

Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
Content-Type: application/json 







API List

Public:

POST /api/register
POST /api/login

Protected:

POST   /api/logout
POST   /api/refresh-token

POST   /api/students
GET    /api/students
GET    /api/students/{id}
PUT    /api/students/{id}
DELETE /api/students/{id}

POST   /api/courses
GET    /api/courses
GET    /api/courses/{id}
PUT    /api/courses/{id}
DELETE /api/courses/{id}

POST   /api/enrollments
GET    /api/enrollments

DELETE /api/enrollments/{id}

GET http://127.0.0.1:8000/api/courses?search=Master

GET http://127.0.0.1:8000/api/courses?page=1&limit=10

GET http://127.0.0.1:8000/api/enrollments?page=1&limit=10

GET http://127.0.0.1:8000/api/enrollments?search=MCA




