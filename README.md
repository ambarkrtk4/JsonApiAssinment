# Laravel JSON:API Backend Assignment

##  Overview

This project is a backend API built using **Laravel 12** and the **Laravel JSON:API package**.

It follows the **JSON:API specification** for all resource APIs and uses **Laravel Sanctum** for authentication.

---

##  Tech Stack

* Laravel 12
* Laravel JSON:API
* Laravel Sanctum
* MySQL

---

##  Setup Instructions

### 1. Clone Repository

```bash
git clone <your-repo-url>
cd <project-folder>
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials.

---

### 4. Run Migrations

```bash
php artisan migrate
```

---

### 5. Seed Database (Optional but recommended)

```bash
php artisan db:seed
```

---

### 6. Start Server

```bash
php artisan serve
```

---

##  Authentication APIs (Non JSON:API)

### Register

POST `/api/register`

```json
{
  "name": "Test User",
  "email": "test@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

---

### Login

POST `/api/login`

```json
{
  "email": "test@example.com",
  "password": "password"
}
```

---

### Logout

POST `/api/logout`

Headers:

```
Authorization: Bearer {token}
```

---

##  JSON:API Resources

Base URL:

```
/api/v1
```

Resources:

* `/countries`
* `/states`
* `/cities`

---

##  Required Headers

All JSON:API requests must include:

```
Accept: application/vnd.api+json
Content-Type: application/vnd.api+json
Authorization: Bearer {token}
```

---

##  Sample Requests

### Create Country

POST `/api/v1/countries`

```json
{
  "data": {
    "type": "countries",
    "attributes": {
      "name": "India"
    }
  }
}
```

---

### Create State

POST `/api/v1/states`

```json
{
  "data": {
    "type": "states",
    "attributes": {
      "name": "Maharashtra"
    },
    "relationships": {
      "country": {
        "data": {
          "type": "countries",
          "id": "1"
        }
      }
    }
  }
}
```

---

### Create City

POST `/api/v1/cities`

```json
{
  "data": {
    "type": "cities",
    "attributes": {
      "name": "Pune"
    },
    "relationships": {
      "state": {
        "data": {
          "type": "states",
          "id": "1"
        }
      }
    }
  }
}
```

---

##  Relationship Queries

### Get States of a Country

GET `/api/v1/countries/1/states`

### Get Cities of a State

GET `/api/v1/states/1/cities`

---

##  Advanced Features

### Include Relationships

```
GET /api/v1/countries?include=states.cities
```

---

### Filtering

```
GET /api/v1/countries?filter[name]=India
```

---

### Sorting

```
GET /api/v1/countries?sort=name
```

---

### Pagination

```
GET /api/v1/countries?page[number]=1&page[size]=10
```

---

##  Features Implemented

* JSON:API compliant resource APIs
* Laravel Sanctum authentication
* Schema-based API structure
* Validation using JSON:API Requests
* Authorization using Policies
* Relationships (Country → State → City)
* Filtering, Sorting, Pagination
* Soft Deletes
* Database Seeders

---

##  Project Structure Highlights

```
app/
 └── JsonApi/V1/
     ├── Countries/
     ├── States/
     ├── Cities/
```

---

##  Notes

* No custom CRUD controllers were created
* Used built-in JsonApiController as required
* Authentication APIs are separate from JSON:API resources

---


