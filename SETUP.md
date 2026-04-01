# BloodNet Setup Instructions

## System Requirements

- **PHP**: 8.0 or higher
- **MySQL**: 5.7 or higher / MariaDB 10.2 or higher
- **Web Server**: Apache (recommended) or Nginx
- **XAMPP**: Latest version for local development

## Installation Steps

### 1. Download and Setup

1. Download the BloodNet files
2. Extract the `BloodNet` folder to your XAMPP `htdocs` directory
   ```
   C:\xampp\htdocs\BloodNet\
   ```

### 2. Database Setup

1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Create a new database named `bloodnet`
5. Import the database schema:
   - Click on the `bloodnet` database
   - Click "Import" tab
   - Choose `database/bloodnet.sql` file
   - Click "Go" to import

6. Import seed data (optional but recommended):
   - Click on the `bloodnet` database
   - Click "Import" tab
   - Choose `database/seed_data.sql` file
   - Click "Go" to import

### 3. Configure Database Connection

1. Open `includes/db.php` in a text editor
2. Update the database credentials if needed:
   ```php
   private $host = "localhost";
   private $username = "root";
   private $password = "";
   private $database = "bloodnet";
   ```

### 4. Verify File Permissions

Ensure the following folders have write permissions (for file uploads if enabled):
- `assets/uploads/` (create if not exists)

### 5. Test the Application

1. Open your web browser
2. Navigate to: `http://localhost/BloodNet`
3. You should see the BloodNet home page

## Default Login Credentials

After importing seed data, you can use these default accounts:

### Administrator Account
- **Phone**: 01700000000
- **Password**: admin123
- **Role**: Administrator

### Sample Donor Accounts
- **Phone**: 01810000001
- **Password**: password123
- **Role**: Donor

### Sample Requester Accounts
- **Phone**: 01620000001
- **Password**: password123
- **Role**: Requester

### Sample Hospital Accounts
- **Phone**: 01130000001
- **Password**: password123
- **Role**: Hospital

## Features Implemented (Phase 1)

### Authentication System
- ✅ User Registration (Donor, Requester, Hospital)
- ✅ Secure Login with phone/email
- ✅ Password hashing with PHP's `password_hash()`
- ✅ Session management
- ✅ Logout functionality
- ✅ CSRF protection

### Role-Based Access Control (RBAC)
- ✅ Four user roles: Admin, Donor, Requester, Hospital
- ✅ Role-specific dashboards
- ✅ Access control middleware
- ✅ Route protection

### Profile Management
- ✅ Profile creation and editing
- ✅ Donor availability status management
- ✅ Extended profiles for donors and hospitals
- ✅ Form validation (client and server-side)

### Database Schema
- ✅ Normalized database structure
- ✅ User management tables
- ✅ Role-based permissions
- ✅ Audit logging
- ✅ Session management

### Security Features
- ✅ SQL injection protection (prepared statements)
- ✅ XSS protection
- ✅ CSRF protection
- ✅ Input validation and sanitization
- ✅ Secure password handling

### User Interface
- ✅ Responsive Bootstrap 5 design
- ✅ Modern, clean interface
- ✅ Role-specific dashboards
- ✅ Form validation feedback
- ✅ Mobile-friendly design

## Project Structure

```
BloodNet/
├── admin/
│   └── dashboard.php          # Admin dashboard
├── assets/
│   ├── css/
│   │   ├── style.css          # Main stylesheet
│   │   ├── auth.css           # Authentication styles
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
├── register.php               # Registration page
├── README.md                  # Project documentation
└── SETUP.md                   # Setup instructions
```

## Configuration Options

### Database Configuration
Edit `includes/db.php` to configure:
- Database host
- Username and password
- Database name

### Security Settings
The application includes:
- Session security
- CSRF tokens
- Input validation
- SQL injection prevention
- XSS protection

## Common Issues and Solutions

### 1. Database Connection Error
**Problem**: "Database connection failed"
**Solution**: 
- Verify MySQL is running in XAMPP
- Check database credentials in `includes/db.php`
- Ensure database `bloodnet` exists

### 2. Permission Denied
**Problem**: File upload or write permission errors
**Solution**:
- Ensure `assets/uploads/` folder exists
- Set appropriate folder permissions (755)

### 3. Session Issues
**Problem**: Login doesn't persist
**Solution**:
- Check PHP session settings
- Ensure `session_start()` is called before any output

### 4. CSS/JS Not Loading
**Problem**: Styles not applied correctly
**Solution**:
- Verify file paths in HTML
- Check Apache mod_rewrite is enabled
- Ensure .htaccess allows access to assets folder

## Development Notes

### Code Standards
- PHP 8+ compatible
- PSR-4 autoloading structure
- Object-oriented programming
- Prepared statements for database queries

### Security Best Practices
- Never trust user input
- Always validate and sanitize
- Use prepared statements
- Implement CSRF protection
- Hash passwords properly

### Browser Compatibility
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Next Phase Features

The following features are planned for future releases:
- Blood request posting system
- Advanced donor search and filtering
- Real-time notifications
- Blood bank inventory management
- Donation scheduling
- SMS/email notifications
- Mobile app integration
- Advanced reporting and analytics

## Support

For technical support or questions:
1. Check the error logs in XAMPP
2. Verify all setup steps are completed
3. Ensure file permissions are correct
4. Test with default credentials

## License

This project is for educational and demonstration purposes. Please ensure compliance with local regulations for blood donation management systems.

---

**Note**: This is Phase 1 of the BloodNet system. Advanced features like blood request posting, donor search, and notifications will be implemented in subsequent phases.
