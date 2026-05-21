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

## Folder Structure

patient-api/
├── .htaccess
├── api/
│   ├── index.php                   ← Main router
│   ├── config/
│   │   └── database.php            ← DB connection
│   ├── controllers/
│   │   └── PatientController.php   ← Handles request logic
│   ├── models/
│   │   └── Patient.php             ← Runs SQL queries
│   ├── middlewares/
│   │   └── JsonMiddleware.php      ← Sets JSON headers
│   └── helpers/
│       └── Response.php            ← Formats JSON output
└── README.md

---

## Database Setup

Run this in phpMyAdmin:

CREATE DATABASE hospital_db;
USE hospital_db;

CREATE TABLE patients (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100),
    age        INT,
    gender     VARCHAR(10),
    phone      VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

---

## API Endpoints

| Method | Endpoint              | What It Does         |
|--------|-----------------------|----------------------|
| GET    | /api/patients         | Get all patients     |
| GET    | /api/patients/{id}    | Get patient by ID    |
| POST   | /api/patients         | Add new patient      |
| PUT    | /api/patients/{id}    | Update patient       |
| DELETE | /api/patients/{id}    | Delete patient       |

---

## JSON Response Format

Success:

{
  "status": true,
  "message": "Patient created successfully",
  "data": {
    "id": 1,
    "name": "Arun Kumar",
    "age": 35,
    "gender": "Male",
    "phone": "9876543210",
    "created_at": "2025-01-15 10:30:00"
  }
}

Error:

{
  "status": false,
  "message": "Patient not found",
  "data": []
}

---

## HTTP Status Codes

| Code | Meaning             | When You See It                |
|------|---------------------|--------------------------------|
| 200  | OK                  | Successful GET, PUT, DELETE    |
| 201  | Created             | Successful POST                |
| 400  | Bad Request         | Missing fields in body         |
| 404  | Not Found           | Patient ID does not exist      |
| 405  | Method Not Allowed  | Wrong HTTP method used         |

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

## Setup Steps

**Step 1 - Place the project folder**
Put the patient-api folder inside C:\wamp64\www\

**Step 2 - Start WAMP**
Wait for the taskbar icon to turn green.
If it stays orange, check that port 80 is free.

**Step 3 - Enable mod_rewrite**
Left click WAMP icon → Apache → Apache Modules → click rewrite_module.
WAMP will restart automatically.

**Step 4 - Create the database**
Open http://localhost/phpmyadmin
Click New → type hospital_db → Create
Go to SQL tab → paste the CREATE TABLE query → click Go

**Step 5 - Add the project files**
Create all folders and files as shown in the folder structure.
Copy each file's code into the correct location.

**Step 6 - Test with Postman**
Open Postman
Select method: GET / POST / PUT / DELETE
URL: http://localhost/patient-api/api/patients
For POST and PUT: Body → raw → JSON → paste request body
Click Send and check the response

---

## Sample POST Request Body

{
  "name": "Arun Kumar",
  "age": 35,
  "gender": "Male",
  "phone": "9876543210"
}

---

## Security

All user inputs are handled using prepared statements with
mysqli_stmt_bind_param() to prevent SQL injection attacks.

---

## Dummy Data to Test

Patient 1: { "name": "Arun Kumar",  "age": 35, "gender": "Male",   "phone": "9876543210" }
Patient 2: { "name": "Priya Sharma","age": 28, "gender": "Female", "phone": "9845012345" }
Patient 3: { "name": "Ravi Patel",  "age": 52, "gender": "Male",   "phone": "9712345678" }
Patient 4: { "name": "Meena Raj",   "age": 44, "gender": "Female", "phone": "9600123456" }
Patient 5: { "name": "Suresh Babu", "age": 61, "gender": "Male",   "phone": "9500987654" }

---

## Author

Name: Niran
Task: 008 - Patient Management REST API
Tech: Core PHP + MySQL + Apache + Postman