# Employee Management System

A web-based employee management system built with Core PHP and MySQL. An administrator logs in to add, view, edit, search, filter and delete employee records. The dashboard shows total employees that are calculated live from the database.

---

## 1. Features

| Area | What it does |
|---|---|
| Admin login | Database-backed login with hashed passwords, PHP sessions and logout |
| Access control | Every internal page sends visitors who are not logged in to the login page |
| Employee CRUD | Add, view, edit and delete employees |
| Search | Search by employee name or email |
| Filters | Filter by department and by status (Active / Inactive) |
| Dashboard | Total, active and inactive employees, total departments and the five most recent additions |
| Extras | Pagination (10 records per page) and sorting by name, salary or joining date |

## 2. Technology

- Core PHP 8 (no framework, no Composer packages, no Bootstrap)
- MySQL  with PDO prepared statements
- HTML5 (inside PHP templates), CSS3 in style.css, vanilla JavaScript in main.js
- Responsive layout that works on phones, tablets and desktops

## 3. Requirements

- XAMPP (Windows, macOS or Linux) or WAMP (Windows). Both include PHP and MySQL.
- PHP 8.0 or newer, with the `pdo_mysql` and `mbstring` extensions. Both are enabled by default in XAMPP and WAMP.
- MySQL 5.7 or newer.
- Any modern web browser.

No other installation is needed.

## 4. Project structure

```
employee-management-system/
├── index.php                      Entry point: sends visitors to login or dashboard
├── login.php                      Admin login page
├── logout.php                     Logout handler (POST only)
├── dashboard.php                  Dashboard with live totals and recent employees
├── employees/
│   ├── index.php                  Employee list: search, filters, sorting, pagination
│   ├── create.php                 Add employee
│   ├── edit.php                   Edit employee
│   ├── delete.php                 Delete employee (POST only)
│   └── form-fields.php            Form shared by the add and edit pages
├── includes/
│   ├── functions.php              Session start, escaping, redirects, flash messages, CSRF
│   ├── auth.php                   Login, logout and access control
│   ├── employee_functions.php     Employee validation and database queries
│   ├── header.php                 Page header and navigation
│   └── footer.php                 Page footer
├── config/
│   ├── app.php                    Application name, page size, debug mode
│   └── database.php               Database connection settings
├── assets/
│   ├── css/style.css              Stylesheet
│   └── js/main.js                 Menu toggle, delete confirmation, input hints
├── database/
│   └── employee_management.sql    Database, tables, constraints and sample data
└── README.md                      This file
```


## 5. Setup guide: XAMPP

1. **Install XAMPP** from https://www.apachefriends.org. Choose a version that includes PHP 8.x.
2. **Start the services.** Open the XAMPP Control Panel and click **Start** next to **Apache** and **MySQL**. Both rows turn green.
3. **Copy the project.** Copy the whole `employee-management-system` folder into the `htdocs` folder:
   - Windows: `C:\xampp\htdocs\`
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/`
   - Linux: `/opt/lampp/htdocs/`
4. **Create the database.**
   1. Open http://localhost/phpmyadmin in your browser.
   2. Click the **Import** tab, then **Choose File**, and select `database/employee_management.sql`.
   3. Click **Go**. The `employee_management` database appears on the left with three tables: `admins`, `departments` and `employees`.
5. **Check the connection settings.** Open `config/database.php`. The XAMPP defaults are `DB_USER = 'root'` and `DB_PASS = ''`. Change them only if you have set a MySQL password.
6. **Open the application** at http://localhost/employee-management-system/ and log in with the test account in section 7.

Optional command-line import (Windows):

```
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\employee-management-system\database\employee_management.sql
```

## 6. Setup guide: WAMP (Windows)

1. **Install WampServer** (64-bit) from https://www.wampserver.com. If the installer reports a missing Microsoft Visual C++ Redistributable, install that first.
2. **Start WAMP.** Wait until the tray icon turns green, which means Apache and MySQL are running. An orange icon means a service is still starting. A red icon means a service has failed; see section 13.
3. **Copy the project.** Copy the `employee-management-system` folder into `C:\wamp64\www\`.
4. **Create the database.**
   1. Open http://localhost/phpmyadmin. WAMP's default login is user `root` with no password.
   2. Click **Import**, choose `database/employee_management.sql`, and click **Go**.
5. **Check the connection settings.** Open `config/database.php`. The WAMP defaults are `DB_USER = 'root'` and `DB_PASS = ''`.
6. **Open the application** at http://localhost/employee-management-system/ and log in with the test account in section 7.

To check or change the PHP version in WAMP, click the tray icon, choose **PHP**, then **Version**, and select a PHP 8.x version.

## 7. Test administrator (local demo only)

| Field | Value |
|---|---|
| Login page | http://localhost/employee-management-system/login.php |
| Username | `admin` |
| Password | `Admin@123` |

To set a different password:

1. Generate a hash with the PHP bundled in XAMPP or WAMP. From a terminal, run:
   `php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT), PHP_EOL;"`
   On XAMPP you can also use the full path, for example `C:\xampp\php\php`.
2. In phpMyAdmin, select the `employee_management` database, open the **SQL** tab and run:
   `UPDATE admins SET password_hash = 'PASTE_THE_HASH_HERE' WHERE username = 'admin';`

## 8. Validation rules

| Field | Rule |
|---|---|
| Name | Required, up to 100 characters |
| Email | Required, valid email format, up to 150 characters, unique (not case-sensitive) |
| Mobile number | Required, exactly 10 digits |
| Department | Required, must be a department stored in the database |
| Designation | Required, up to 100 characters |
| Salary | Required, a positive number |
| Joining date | Required, a real calendar date |
| Status | Either `Active` or `Inactive` |


## 9. Security measures

- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Every database query that uses input is a PDO prepared statement. Sort columns come from a fixed list.
- Output is escaped with `htmlspecialchars()` through the `e()` helper.
- Every form that changes data (login, add, edit, delete and logout) carries a CSRF token, checked with `hash_equals()`.
- The session ID is regenerated at login, and the session cookie is HttpOnly with SameSite=Lax.
- Every internal page checks for a logged-in administrator before it shows anything.
- Database errors are written to the server log. Visitors see a short message instead. Set `APP_DEBUG` to `false` on a live server.

## 10. Database design

| Table | Purpose | Keys and constraints |
|---|---|---|
| `admins` | Administrator login accounts | Primary key `id`; unique `username`; password stored as a hash |
| `departments` | Department master data | Primary key `id`; unique `name` |
| `employees` | One row per employee | Primary key `id`; unique `email`; foreign key `department_id` to `departments.id` (cannot delete a department that still has employees) |

## 11. Project Setup – Items to Update

| File | Items to Update|
|---|---|
| `config/database.php` | `DB_USER`, `DB_PASS` and, if needed, `DB_PORT` |
| `config/app.php` | `APP_NAME`, and `APP_DEBUG` (set to `false` for a live server) |
| `database/employee_management.sql` | Administrator's full name, department names, sample employees, and the admin password hash |


## 13. Troubleshooting

- **"Could not connect to the database."** MySQL is not running, the database has not been imported, or `DB_USER` / `DB_PASS` in `config/database.php` are wrong.
- **Apache does not start (port 80 in use).** Programs such as Skype or IIS can use port 80. Stop them, or change Apache's port to 8080 in the Apache configuration and open http://localhost:8080/employee-management-system/.
- **MySQL does not start (port 3306 in use).** Another MySQL service is running. Stop it, or change the port in MySQL's configuration and set `DB_PORT` to match.
- **404 Not Found.** The project folder is not inside `htdocs` (XAMPP) or `www` (WAMP), or the folder name in the URL is different.
- **"Class PDO not found" or "Call to undefined function mb_strlen".** Enable the `pdo_mysql` and `mbstring` extensions in `php.ini` and restart Apache.
- **Old page still showing after an edit.** Refresh with Ctrl+F5 to clear the browser cache.

## 14. Application Screenshots

The following screenshots demonstrate the Employee Management System workflow, from administrator login to employee management operations.

### Step 1: Import the Database

1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin) in your browser.
![Step 1 - phpMyAdmin Home](screenshots/img3.png)

2. Select the **Import** tab from the top navigation bar.
![Step 1 - Import Tab](screenshots/img4.png)

3. Click **Choose File** and select the `database/employee_management.sql` file from the project folder.
![Step 1 - Choose File](screenshots/img5.png)

4. Click the **Import** or **Go** button to execute the SQL file.

5. Once imported successfully, the `employee_management` database will appear in phpMyAdmin with its tables.
![Step 1 - Database Imported](screenshots/img6.png)

### Step 2: Admin Login
![Step 2 - Admin Login](screenshots/img2.png)

### Step 3: Dashboard Overview
![Step 3 - Dashboard](screenshots/img7.png)

### Step 4: Employee List
![Step 4 - Employee List](screenshots/img9.png)

### Step 5: Add New Employee
![Step 5 - Add Employee](screenshots/img8.png)

### Step 6: Employee Details
![Step 6 - Employee Details](screenshots/img1.png)

### Step 7: Edit Employee
![Step 7 - Edit Employee](screenshots/img8.png)

### Step 8: Search Employees
![Step 8 - Search Employees](screenshots/img9.png)

### Step 9: Filter Employees
![Step 9 - Filter Employees](screenshots/img9.png)

### Step 10: Delete Employee
![Step 10 - Delete Employee](screenshots/img10.png)

### Step 11: Logout
![Step 11 - Logout](screenshots/img11.png)

