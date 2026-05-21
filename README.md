# Patient Management REST API
**Task ID: 008 | Core PHP + MySQL**

---

## What This Project Does

A REST API built with Core PHP and MySQL that lets you Create, Read, Update,
and Delete (CRUD) patient records. There is no frontend — everything is 
tested using Postman.

---

## Tech Stack

- Language: Core PHP (no framework)
- Database: MySQL
- Server: Apache (WAMP)
- Testing: Postman
- Data Format: JSON

---


## How a Request Works

1. You send a request from Postman
         ↓
2. .htaccess rewrites the URL
   /api/patients → api/index.php?request=patients
         ↓
3. JsonMiddleware.php sets Content-Type: application/json
         ↓
4. index.php reads the URL and HTTP method
   Decides which controller function to call
         ↓
5. PatientController.php validates the input
   Calls the right function in Patient.php
         ↓
6. Patient.php runs the MySQL query using prepared statements
         ↓
7. Response.php sends back JSON with correct status code

---

## Security

All user inputs are handled using prepared statements with
mysqli_stmt_bind_param() to prevent SQL injection attacks.

---

## Dummy Data to Test

Patient 1: { "name": "Arun Kumar",  "age": 35, "gender": "Male",   "phone": "9876543210" }


---

## Author

Name: Niran
Task: 008 - Patient Management REST API
Tech: Core PHP + MySQL + Apache + Postman