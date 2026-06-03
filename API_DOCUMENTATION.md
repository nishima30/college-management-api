

# API Documentation

## Project Name

College Management API

## Base URL

```text
http://127.0.0.1:8000/api
````

---

## Authentication

This API uses Laravel Sanctum token-based authentication.

For protected APIs, pass the token in the request header:

```http
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
Content-Type: application/json
```

---

# 1. Authentication APIs

## 1.1 Register User

### Endpoint

```http
POST /register
```

### Full URL

```text
http://127.0.0.1:8000/api/register
```

### Request Body

```json
{
    "name": "jack",
    "email": "jack@yopmail.com",
    "password": "jack@123"
}
```

### Success Response

```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "jack",
            "email": "jack@yopmail.com"
        },
        "token": "TOKEN_HERE",
        "token_type": "Bearer"
    }
}
```

### Validation Error Response

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": [
            "The email has already been taken."
        ]
    }
}
```

---

## 1.2 Login User

### Endpoint

```http
POST /login
```

### Full URL

```text
http://127.0.0.1:8000/api/login
```

### Request Body

```json
{
    "email": "jack@yopmail.com",
    "password": "jack@123"
}
```

### Success Response

```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "jack",
            "email": "jack@yopmail.com"
        },
        "token": "TOKEN_HERE",
        "token_type": "Bearer"
    }
}
```

### Error Response

```json
{
    "success": false,
    "message": "Invalid email or password",
    "errors": null
}
```

---

## 1.3 Logout User

### Endpoint

```http
POST /logout
```

### Full URL

```text
http://127.0.0.1:8000/api/logout
```

### Required Header

```http
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
```

### Success Response

```json
{
    "success": true,
    "message": "Logout successful",
    "data": null
}
```

---

# 2. Student APIs

All student APIs are protected. User must be authenticated.

---

## 2.1 Create Student

### Endpoint

```http
POST /students
```

### Full URL

```text
http://127.0.0.1:8000/api/students
```

### Required Header

```http
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
Content-Type: application/json
```

### Request Body

```json
{
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "phone": "9876543210",
    "date_of_birth": "2000-05-15"
}
```

### Success Response

```json
{
    "success": true,
    "message": "Student created successfully",
    "data": {
        "id": 1,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john@example.com",
        "phone": "9876543210",
        "date_of_birth": "2000-05-15"
    }
}
```

---

## 2.2 Get All Students

### Endpoint

```http
GET /students
```

### Full URL

```text
http://127.0.0.1:8000/api/students
```

### Success Response

```json
{
    "success": true,
    "message": "Students fetched successfully",
    "data": {
        "current_page": 1,
        "total_records": 1,
        "total_pages": 1,
        "data": [
            {
                "id": 1,
                "first_name": "John",
                "last_name": "Doe",
                "email": "john@example.com",
                "phone": "9876543210",
                "date_of_birth": "2000-05-15"
            }
        ]
    }
}
```

---

## 2.3 Search Students

Search works on:

```text
first_name
last_name
email
phone
```

### Endpoint

```http
GET /students?search=john
```

### Example URLs

```text
http://127.0.0.1:8000/api/students?search=john
```

```text
http://127.0.0.1:8000/api/students?search=9876543210
```

---

## 2.4 Student Pagination

### Endpoint

```http
GET /students?page=1&limit=10
```

### Full URL

```text
http://127.0.0.1:8000/api/students?page=1&limit=10
```

### Response

```json
{
    "success": true,
    "message": "Students fetched successfully",
    "data": {
        "current_page": 1,
        "total_records": 10,
        "total_pages": 1,
        "data": []
    }
}
```

---

## 2.5 Get Student By ID

### Endpoint

```http
GET /students/{id}
```

### Example

```text
http://127.0.0.1:8000/api/students/1
```

### Success Response

```json
{
    "success": true,
    "message": "Student fetched successfully",
    "data": {
        "id": 1,
        "first_name": "John",
        "last_name": "Doe",
        "email": "john@example.com",
        "phone": "9876543210",
        "date_of_birth": "2000-05-15"
    }
}
```

### Not Found Response

```json
{
    "success": false,
    "message": "Student not found",
    "errors": null
}
```

---

## 2.6 Update Student

### Endpoint

```http
PUT /students/{id}
```

### Example

```text
http://127.0.0.1:8000/api/students/1
```

### Request Body

```json
{
    "first_name": "John",
    "last_name": "Smith",
    "email": "johnsmith@example.com",
    "phone": "9876543211",
    "date_of_birth": "2000-05-15"
}
```

### Success Response

```json
{
    "success": true,
    "message": "Student updated successfully",
    "data": {
        "id": 1,
        "first_name": "John",
        "last_name": "Smith",
        "email": "johnsmith@example.com",
        "phone": "9876543211",
        "date_of_birth": "2000-05-15"
    }
}
```

---

## 2.7 Delete Student

### Endpoint

```http
DELETE /students/{id}
```

### Example

```text
http://127.0.0.1:8000/api/students/1
```

### Success Response

```json
{
    "success": true,
    "message": "Student deleted successfully",
    "data": null
}
```

---

# 3. Course APIs

All course APIs are protected. User must be authenticated.

---

## 3.1 Create Course

### Endpoint

```http
POST /courses
```

### Full URL

```text
http://127.0.0.1:8000/api/courses
```

### Request Body

```json
{
    "course_name": "Bachelor of Computer Applications",
    "course_code": "BCA101",
    "description": "Computer applications course"
}
```

### Success Response

```json
{
    "success": true,
    "message": "Course created successfully",
    "data": {
        "id": 1,
        "course_name": "Bachelor of Computer Applications",
        "course_code": "BCA101",
        "description": "Computer applications course"
    }
}
```

---

## 3.2 Get All Courses

### Endpoint

```http
GET /courses
```

### Full URL

```text
http://127.0.0.1:8000/api/courses
```

### Success Response

```json
{
    "success": true,
    "message": "Courses fetched successfully",
    "data": [
        {
            "id": 1,
            "course_name": "Bachelor of Computer Applications",
            "course_code": "BCA101",
            "description": "Computer applications course"
        }
    ]
}
```

---

## 3.3 Get Course By ID

### Endpoint

```http
GET /courses/{id}
```

### Example

```text
http://127.0.0.1:8000/api/courses/1
```

### Success Response

```json
{
    "success": true,
    "message": "Course fetched successfully",
    "data": {
        "id": 1,
        "course_name": "Bachelor of Computer Applications",
        "course_code": "BCA101",
        "description": "Computer applications course"
    }
}
```

### Not Found Response

```json
{
    "success": false,
    "message": "Course not found",
    "errors": null
}
```

---

## 3.4 Update Course

### Endpoint

```http
PUT /courses/{id}
```

### Example

```text
http://127.0.0.1:8000/api/courses/1
```

### Request Body

```json
{
    "course_name": "Bachelor of Computer Applications",
    "course_code": "BCA102",
    "description": "Updated course description"
}
```

### Success Response

```json
{
    "success": true,
    "message": "Course updated successfully",
    "data": {
        "id": 1,
        "course_name": "Bachelor of Computer Applications",
        "course_code": "BCA102",
        "description": "Updated course description"
    }
}
```

---

## 3.5 Delete Course

### Endpoint

```http
DELETE /courses/{id}
```

### Example

```text
http://127.0.0.1:8000/api/courses/1
```

### Success Response

```json
{
    "success": true,
    "message": "Course deleted successfully",
    "data": null
}
```

---

# 4. Enrollment APIs

All enrollment APIs are protected. User must be authenticated.

---

## 4.1 Enroll Student In Course

### Endpoint

```http
POST /enrollments
```

### Full URL

```text
http://127.0.0.1:8000/api/enrollments
```

### Request Body

```json
{
    "student_id": 1,
    "course_id": 1
}
```

### Success Response

```json
{
    "success": true,
    "message": "Student enrolled successfully",
    "data": {
        "id": 1,
        "student_id": 1,
        "course_id": 1,
        "student": {
            "id": 1,
            "first_name": "John",
            "last_name": "Doe"
        },
        "course": {
            "id": 1,
            "course_name": "Bachelor of Computer Applications",
            "course_code": "BCA101"
        }
    }
}
```

### Validation Error Response

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "course_id": [
            "This student is already enrolled in this course."
        ]
    }
}
```

---

## 4.2 List Enrollments

### Endpoint

```http
GET /enrollments
```

### Full URL

```text
http://127.0.0.1:8000/api/enrollments
```

### Success Response

```json
{
    "success": true,
    "message": "Enrollments fetched successfully",
    "data": [
        {
            "id": 1,
            "student_id": 1,
            "course_id": 1,
            "student": {
                "id": 1,
                "first_name": "John",
                "last_name": "Doe"
            },
            "course": {
                "id": 1,
                "course_name": "Bachelor of Computer Applications",
                "course_code": "BCA101"
            }
        }
    ]
}
```

---

## 4.3 Remove Enrollment

### Endpoint

```http
DELETE /enrollments/{id}
```

### Example

```text
http://127.0.0.1:8000/api/enrollments/1
```

### Success Response

```json
{
    "success": true,
    "message": "Enrollment removed successfully",
    "data": null
}
```

### Not Found Response

```json
{
    "success": false,
    "message": "Enrollment not found",
    "errors": null
}
```

---

# 5. Error Response Format

## 401 Unauthorized

This error occurs when token is missing, invalid, or deleted.

```json
{
    "success": false,
    "message": "Unauthorized",
    "errors": null
}
```

---

## 404 Not Found

```json
{
    "success": false,
    "message": "Resource not found",
    "errors": null
}
```

---

## 422 Validation Error

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "field_name": [
            "Validation error message"
        ]
    }
}
```

---

# 6. API Endpoint Summary

## Public APIs

| Method | Endpoint        | Description   |
| ------ | --------------- | ------------- |
| POST   | `/api/register` | Register user |
| POST   | `/api/login`    | Login user    |

## Protected APIs

| Method | Endpoint                | Description       |
| ------ | ----------------------- | ----------------- |
| POST   | `/api/logout`           | Logout user       |
| POST   | `/api/students`         | Create student    |
| GET    | `/api/students`         | Get students      |
| GET    | `/api/students/{id}`    | Get student by ID |
| PUT    | `/api/students/{id}`    | Update student    |
| DELETE | `/api/students/{id}`    | Delete student    |
| POST   | `/api/courses`          | Create course     |
| GET    | `/api/courses`          | Get courses       |
| GET    | `/api/courses/{id}`     | Get course by ID  |
| PUT    | `/api/courses/{id}`     | Update course     |
| DELETE | `/api/courses/{id}`     | Delete course     |
| POST   | `/api/enrollments`      | Enroll student    |
| GET    | `/api/enrollments`      | List enrollments  |
| DELETE | `/api/enrollments/{id}` | Remove enrollment |

---

# 7. Testing Instructions

1. Start Laravel server:

```bash
php artisan serve
```

2. Register user using:

```http
POST http://127.0.0.1:8000/api/register
```

3. Login user using:

```http
POST http://127.0.0.1:8000/api/login
```

4. Copy the token from login response.

5. For protected APIs, add this header:

```http
Authorization: Bearer YOUR_TOKEN_HERE
Accept: application/json
Content-Type: application/json
```

6. Test students, courses, and enrollment APIs in Postman.

````

After saving this file, push it to GitHub:

```bash
git add API_DOCUMENTATION.md
git commit -m "Add API documentation"
git push
```` 





# Role Based Access Control

The API implements Role Based Access Control using two roles:

- admin
- user

## Admin Permissions

Admin can:

- View students, courses, enrollments
- Create students, courses, enrollments
- Update students and courses
- Delete students, courses, enrollments

## Normal User Permissions

Normal user can only:

- View students
- View courses
- View enrollments

Normal user cannot:

- Create records
- Update records
- Delete records

If a normal user tries to create, update, or delete, the API returns:

```json
{
    "success": false,
    "message": "Forbidden. Admin access required.",
    "errors": null
}
