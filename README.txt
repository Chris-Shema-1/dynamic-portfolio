PORTFOLIO SYSTEM - SETUP INSTRUCTIONS
=====================================

REQUIREMENTS:
- XAMPP (PHP 7.4+, MySQL 5.7+)
- Modern web browser

INSTALLATION STEPS:

1. Extract Files:
   - Extract this folder to: C:/xampp/htdocs/portfolio-system/

2. Start XAMPP:
   - Open XAMPP Control Panel
   - Start Apache and MySQL

3. Import Database:
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - The database will be created automatically on first access
   - To add sample data, run: database/setup.sql

4. Access the Application:
   - Frontend: http://localhost/portfolio-system/
   - Admin Login: http://localhost/portfolio-system/admin/login.php
   
5. Default Admin Credentials:
   - Username: admin
   - Password: admin123

IMPORTANT NOTES:
- Make sure assets/uploads/ folders have write permissions
- The profile name is set to "Shema Christian" in the default profile data
- All file paths are configured for XAMPP default setup

FOLDER STRUCTURE:
portfolio-system/
├── admin/           (Admin dashboard pages)
├── api/             (API endpoints)
├── assets/          (CSS, JS, uploads)
├── config/          (Database configuration)
├── database/        (SQL setup script)
├── includes/        (Reusable PHP components)
└── public/          (Frontend pages)

TROUBLESHOOTING:
- If images don't upload, check folder permissions on assets/uploads/
- If database connection fails, verify MySQL is running in XAMPP
- For any errors, check Apache error logs in xampp/apache/logs/

SECURITY NOTES:
- Change default admin password after first login
- All queries use prepared statements
- CSRF protection is implemented
- File uploads are validated

For support or questions, check the code comments in each file.
