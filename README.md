# ClinicDesk - Clinic Management System

ClinicDesk is a PHP MVC clinic management system built with MySQL and AdminLTE.

## Features

### Authentication
- Secure login/logout
- Role-based access control
- Session protection
- CSRF protection

### Admin
- User management
- Create doctors and patients
- Dashboard statistics
- Appointment reports
- CSV export

### Doctor
- View schedule
- Filter appointments
- Confirm / complete / cancel appointments
- Add prescriptions
- Upload PDF prescriptions
- Add doctor notes

### Patient
- Book appointments
- Appointment conflict checking
- Cancel appointments
- Filter appointments
- Pagination
- View prescriptions
- Secure PDF download
- Dashboard stats

### Security
- Prepared statements
- CSRF tokens
- Session regeneration
- Ownership validation
- Secure file upload
- MIME validation
- CSV injection protection

---

## Installation

1. Copy project into:

C:\xampp\htdocs\clinicdesk

2. Start Apache and MySQL in XAMPP

3. Import database:

clinicdesk_db.sql

4. Configure:

config/database.php

Example:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'clinicdesk_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

5. Open:

http://localhost/clinicdesk

---

## Default Admin Login

Email:
admin@clinic.local

Password:
Admin@1234