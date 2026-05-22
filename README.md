# BriBooks CI3 Backend Assignment

Simple CodeIgniter 3 backend assignment with JWT authentication, book CRUD, jQuery AJAX forms, validation, DataTables search/pagination, cover image upload, and soft delete.

## Tech Stack

- PHP with CodeIgniter 3
- MySQL
- Bootstrap 5
- jQuery AJAX
- jQuery Validation
- SweetAlert2
- DataTables
- Custom JWT library, no third-party JWT package

## Installation Steps

1. Place the project inside XAMPP htdocs:

```text
\xampp\htdocs\bribooks
```

2. Start XAMPP services:

- Apache
- MySQL

3. Open the project:

```text
http://localhost/bribooks/
```

4. Register a new user from:

```text
http://localhost/bribooks/auth/register
```

5. Login from:

```text
http://localhost/bribooks/auth/login
```

## DB Setup

Import the database file:

```text
database.sql
```

Using phpMyAdmin:

1. Open `http://localhost/phpmyadmin`
2. Import `database.sql`
3. Database name will be `bribooks`

Using terminal:

```bash
\xampp\mysql\bin\mysql.exe -u root < D:\xampp\htdocs\bribooks\database.sql
```

Database config is available in:

```text
application/config/database.php
```

Current local DB settings:

```php
'hostname' => 'localhost',
'username' => 'root',
'password' => '',
'database' => 'bribooks',
'dbdriver' => 'mysqli',
```

## JWT Setup

JWT is handled by a custom library:

```text
application/libraries/Jwt_lib.php
```

We did not use any third-party JWT package.

The secret key is currently:

```php
private $secret = 'bribooks_ci3_jwt_secret_change_in_production';
```

JWT flow:

1. User logs in with email and password.
2. Password is verified using `password_verify()`.
3. JWT is generated with user ID, name, email, issued time, and expiry time.
4. Token is signed using HMAC SHA256.
5. Token is stored in session and sent in AJAX headers:

```http
Authorization: Bearer YOUR_TOKEN
```

6. Protected book APIs verify the token using `auth_user()` in:

```text
application/core/MY_Controller.php
```

## Features

- User registration
- User login
- JWT token generation
- JWT verification guard
- Book create, read, update
- Soft delete using `deleted_at`
- Cover image upload
- Server-side validation
- Client-side jQuery validation
- DataTables search
- DataTables pagination, 10 records per page
- SQL injection prevention using CI3 Query Builder

## API Documentation

Base URL:

```text
http://localhost/bribooks/
```

For protected APIs, pass:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

### Register

URL:

```http
POST /auth/sign_up
```

Body type:

```text
x-www-form-urlencoded
```

Fields:

| Field | Required | Example |
| --- | --- | --- |
| name | Yes | Admin |
| email | Yes | admin@example.com |
| password | Yes | 123456 |
| confirm_password | Yes | 123456 |

Success response:

```json
{
  "status": true,
  "message": "Registration successful. Please login."
}
```

### Login

URL:

```http
POST /auth/sign_in
```

Body type:

```text
x-www-form-urlencoded
```

Fields:

| Field | Required | Example |
| --- | --- | --- |
| email | Yes | admin@example.com |
| password | Yes | 123456 |

Success response:

```json
{
  "status": true,
  "message": "Login successful.",
  "token": "YOUR_JWT_TOKEN",
  "redirect": "http://localhost/bribooks/books"
}
```

### Book List

URL:

```http
GET /books/list
```

Headers:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

Success response:

```json
{
  "status": true,
  "data": []
}
```

### Book Detail

URL:

```http
GET /books/show/{id}
```

Headers:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

Example:

```http
GET /books/show/1
```

### Create Book

URL:

```http
POST /books/save
```

Headers:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

Body type:

```text
form-data
```

Fields:

| Field | Required | Type | Example |
| --- | --- | --- | --- |
| title | Yes | Text | The Simple Backend |
| author | Yes | Text | BriBooks Team |
| isbn | Yes | Text | BRI-1001 |
| price | Yes | Number | 299 |
| published_date | Yes | Date | 2026-05-21 |
| description | No | Text | Sample description |
| cover_image | No | File | cover.png |

Allowed cover image types:

```text
jpg, jpeg, png, webp
```

Max cover image size:

```text
2MB
```

### Update Book

URL:

```http
POST /books/save
```

Headers:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

Body type:

```text
form-data
```

Fields are same as create book, plus:

| Field | Required | Example |
| --- | --- | --- |
| id | Yes | 1 |

If `cover_image` is not selected during update, the old image remains unchanged.

### Soft Delete Book

URL:

```http
POST /books/remove/{id}
```

Headers:

```http
Authorization: Bearer YOUR_JWT_TOKEN
```

Example:

```http
POST /books/remove/1
```

This does not permanently delete the row. It updates:

```sql
deleted_at = NOW()
```

## Postman Collection

Postman collection file is included in the project root:

```text
BriBooks.postman_collection.json
```

How to use:

1. Open Postman.
2. Click Import.
3. Select `BriBooks.postman_collection.json`.
4. Run Register API.
5. Run Login API.
6. Copy JWT token if needed.
7. Set collection variable `token`.
8. Test book APIs.

