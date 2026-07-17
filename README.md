# PhysioCare - Home Exercise Program Manager

PhysioCare is a responsive PHP and MySQL web application designed for physiotherapists to manage and share patient home exercise programs.

The application allows therapists to create patient exercise plans, view and update programs, search patients, and generate shareable exercise links for patients.

---

## Features

### Authentication

- Admin Login
- Session Management
- Secure Logout

Default Login:

Username: admin

Password: admin123

---

### Patient Management

- Add Patient
- Update Patient
- Search Patient
- View Patient Program
- Mobile Responsive UI
- AJAX Operations

---

### Exercise Management

For each patient you can add:

- Exercise Name
- Sets
- Reps
- Notes

Features:

- Multiple Exercises per Patient
- Dynamic Add Exercise
- Remove Exercise
- Required Field Validation
- Popup-Based Form

---

### Sharing Features

- Copy Share Link
- WhatsApp Sharing
- Public Exercise Program View

Example:

http://localhost/physiocare/share.php?token=xxxxxxxx

---

### UI Features

- Modern Dashboard
- AJAX CRUD
- Toast Messages
- Modal Popups
- Search
- Pagination
- Mobile Friendly Design

---

## Technology Stack

### Frontend

- HTML5
- CSS3
- JavaScript
- jQuery
- Font Awesome

### Backend

- PHP 8+
- MySQL

---

## Folder Structure

physiocare/

├── index.php

├── dashboard.php

├── share.php

├── logout.php

│

├── ajax/

│ ├── login.php

│ ├── save_patient.php

│ ├── update_patient.php

│ ├── get_patient.php

│ ├── get_patients.php

│ └── delete_patient.php

│

├── config/

│ └── db.php

│

├── assets/

│ ├── css/

│ │ └── style.css

│ │

│ └── js/

│ └── app.js

│

└── README.md

---

## Installation

### 1. Copy Project

Place the project inside:

C:\xampp\htdocs\physiocare

---

### 2. Start Services

Start:

- Apache
- MySQL

from XAMPP Control Panel.

---

### 3. Open Application

Open:

http://localhost/physiocare

---

### 4. Login

Username:

admin

Password:

admin123

---

## Database

No manual SQL setup required.

The application automatically creates:

Database:

physiocare

Tables:

patients

exercises

when the application loads.

---

## Patients Table

| Column | Type |
|----------|----------|
| id | INT |
| full_name | VARCHAR |
| mobile | VARCHAR |
| created_date | DATE |
| share_token | VARCHAR |
| created_at | TIMESTAMP |

---

## Exercises Table

| Column | Type |
|----------|----------|
| id | INT |
| patient_id | INT |
| exercise_name | VARCHAR |
| sets_count | VARCHAR |
| reps_count | VARCHAR |
| notes | TEXT |

---

## Validation Rules

### Patient

Required:

- Full Name
- Mobile Number
- Created Date

Mobile:

- Exactly 10 digits

### Exercise

Required:

- Exercise Name
- Sets
- Reps

---

## Pagination

Default:

5 Records Per Page

Change value in:

ajax/get_patients.php

```php
$limit = 5;