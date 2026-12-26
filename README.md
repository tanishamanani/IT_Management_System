# IT Management System

A web-based organizational management application developed using Laravel to streamline IT support, human resources, and employee management operations.

## Overview

The IT Management System centralizes day-to-day organizational activities through modules for support ticket management, attendance tracking, leave requests, HR management, employee records, and recruitment.

It provides secure authentication, role-based access control, form validation, and database-driven CRUD operations to improve workflow efficiency, data management, and organizational productivity.

## Key Features

- **Support Ticket Management:** Create, manage, and track support tickets.
- **Attendance Management:** Maintain and monitor employee attendance records.
- **Leave Management:** Submit, review, and manage leave requests.
- **Employee Management:** Manage employee information and records.
- **HR Management:** Centralize human resource operations.
- **Recruitment Management:** Manage recruitment and employment-related processes.
- **Secure Authentication:** Restrict access to authenticated users.
- **Role-Based Access Control:** Control functionality based on assigned user roles.
- **Form Validation:** Validate user input before processing.
- **CRUD Operations:** Create, read, update, and delete records.

## Tech Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend framework |
| PHP | Server-side development |
| Blade | View templating |
| HTML | Web page structure |
| CSS | Styling |
| JavaScript | Client-side functionality |
| MySQL | Database management |
| Composer | Dependency management |
| Git & GitHub | Version control |

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd <project-folder>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Update the database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=it_management
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run database migrations

```bash
php artisan migrate
```

### 7. Start the application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Project Highlights

- Centralized organizational management
- Secure role-based access
- Structured database management
- Reusable Laravel MVC architecture
- Input validation and controlled data access
- Improved workflow management

## Future Enhancements

- Email notifications
- Advanced reporting and analytics
- Employee self-service portal
- Dashboard-based performance insights

## Developer

Developed by **Tanisha Manani**

GitHub: [Tanisha Manani](https://github.com/your-username)

## License

This project is developed for educational and portfolio purposes.