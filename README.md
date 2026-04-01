# BloodNet - Role-Based Blood Donor Finder System

## Project Structure

```
BloodNet/
├── admin/
│   └── dashboard.php          # Admin dashboard
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   ├── auth.css           # Authentication pages styles
│   │   └── dashboard.css      # Dashboard styles
│   └── js/
│       ├── main.js            # Main JavaScript
│       └── validation.js      # Form validation
├── database/
│   ├── bloodnet.sql           # Database schema
│   └── seed_data.sql          # Initial seed data
├── donor/
│   └── dashboard.php          # Donor dashboard
├── hospital/
│   └── dashboard.php          # Hospital dashboard
├── includes/
│   ├── auth.php               # Authentication helpers
│   ├── db.php                 # Database connection
│   ├── functions.php          # Common functions
│   └── validation.php         # Input validation
├── requester/
│   └── dashboard.php          # Requester dashboard
├── dashboard.php              # Dashboard router
├── index.php                  # Home page
├── login.php                  # Login page
├── logout.php                 # Logout handler
├── profile.php                # Profile management
└── register.php               # Registration page
```

## Technology Stack

- **Backend**: PHP 8+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5
- **Server**: XAMPP

## Features Implemented (Phase 1)

- User Registration (Donor, Requester, Hospital)
- Secure Login System
- Role-Based Access Control (RBAC)
- Profile Management
- Donor Availability Status
- Input Validation (Client & Server-side)
- Duplicate Prevention
- Secure Password Handling

## Setup Instructions

1. Place the BloodNet folder in your XAMPP htdocs directory
2. Import the database schema from `database/bloodnet.sql`
3. Import seed data from `database/seed_data.sql`
4. Update database credentials in `includes/db.php`
5. Access the application at `http://localhost/BloodNet`

## Default Admin Account

- Phone: 01700000000
- Password: admin123
- Role: Administrator
