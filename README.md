# Laravel + Spring Boot Microservices – Employee File System

## Overview

This project implements a microservices-based architecture in which a Laravel application acts as an API Gateway and communicates with a Spring Boot microservice responsible for managing employee file records.

The objective is to demonstrate separation of concerns across independent services, communication via HTTP, data persistence, validation, and error handling in a distributed system.

---

## Architecture

### Laravel
- Acts as the central entry point for all client requests
- Handles existing application logic (e.g., user management)
- Delegates employee file operations to the microservice
- Uses Laravel HTTP client to communicate with external services

### Spring Boot
- Implements a RESTful microservice
- Manages employee file records
- Applies validation rules on incoming data
- Persists data using Spring Data JPA and H2 database

---

## Technologies

- Laravel (PHP)
- Spring Boot (Java)
- Spring Data JPA
- H2 Database (in-memory)
- Thunder Client (API testing)
- Git and GitHub

---

## API Endpoints

### Laravel (API Gateway)
```
GET  /api/users/{user}/employee-file
POST /api/users/{user}/employee-file
```

### Spring Boot Microservice
```
GET  /api/employee-file-records/user/{userId}
POST /api/employee-file-records
```

---

## Example Request

### Create Employee File Record

```json
{
  "eventType": "WRITE_UP",
  "title": "Written warning for repeated lateness",
  "description": "Employee received a warning due to repeated lateness.",
  "status": "OPEN"
}
```

## Persistence

* Uses an H2 in-memory database
* Data is stored during runtime
* ORM handled via Spring Data JPA

H2 Console:
```
http://localhost:8081/h2-console
```

Example connection settings:
```
JDBC URL: jdbc:h2:mem:employee_file_db
User: sa
Password: (empty)
```

## Features

* RESTful API implementation
* Microservices architecture with clear separation of concerns
* Laravel as API Gateway
* HTTP communication between services using JSON
* Data persistence with JPA and H2
* Input validation using annotations
* Structured API responses using a generic response wrapper

## Error Handling

The system handles different types of errors:

* 200 OK: Successful GET requests
* 201 Created: Successful POST requests
* 502 Bad Gateway: Invalid response from microservice (e.g., validation failure)
* 503 Service Unavailable: Microservice not reachable

## Testing

Tested using Thunder Client:

### GET
```
GET http://localhost:8000/api/users/3/employee-file
```

### POST
```
POST http://localhost:8000/api/users/3/employee-file
```
Body:
```json
{
  "eventType": "DISCIPLINARY_ACTION",
  "title": "Disciplinary action issued",
  "description": "Employee received a disciplinary action due to repeated violations.",
  "status": "OPEN"
}
```

## Running the Project 
### Laravel
```
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

### Spring Boot
```
cd employee-file-service
./mvnw spring-boot:run
```