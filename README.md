# Royal Event Management System

A comprehensive web-based event and booking management system built with PHP, MySQL, and Bootstrap. This application enables users to browse and book event services while administrators can manage events, services, bookings, and user accounts.

## Features

### User Features
- **User Authentication**: Secure login and registration system with password encryption
- **Service Browsing**: Browse and view available services with detailed descriptions
- **Booking Management**: Create, view, and manage event bookings
- **Booking History**: Track all personal bookings with status updates
- **User Profile**: Manage personal profile information and change password
- **Service Details**: View comprehensive service information before booking

### Admin Features
- **Dashboard**: Administrative dashboard with key metrics and overview
- **Event Management**: Create, update, and manage event offerings
- **Service Management**: Manage services, pricing, and descriptions
- **Booking Management**: 
  - View all bookings
  - Approve or reject new bookings
  - Track approved and cancelled bookings
- **User Management**: 
  - View all registered users
  - Manage user permissions and access levels
  - Delete user accounts if needed
- **Reports & Analytics**:
  - Booking reports with date filtering
  - Event-wise booking reports
  - Timeline visualization
- **Billing**: Invoice generation for bookings
- **Company Profile**: Manage company information and branding

## System Requirements

- **PHP**: 7.2 or higher
- **MySQL**: 5.7 or higher
- **Web Server**: Apache (with mod_rewrite enabled)
- **Database**: MySQL/MariaDB

## Installation

### 1. Prerequisites
- XAMPP or similar local development environment
- MySQL server running
- PHP with PDO extension

### 2. Setup Steps

1. **Clone or download the project** to your web root:
   ```bash
   c:\xampp\htdocs\royal_event\
   ```

2. **Create the database**:
   - Open MySQL/phpMyAdmin
   - Create a new database named `royal_event`
   - Import the SQL file:
     ```
     Database/royal_event.sql
     ```

3. **Configure database connection** (if needed):
   - Edit `includes/dbconnection.php`
   - Update database credentials:
     ```php
     DB_HOST: localhost
     DB_USER: root
     DB_PASS: (leave empty or set your password)
     DB_NAME: royal_event
     ```

4. **Start your web server** and navigate to:
   ```
   http://localhost/royal_event
   ```

5. **Login with default credentials**:
   - Check `Database/royal_event.sql` for initial user accounts
   - Or register a new user account

## Technology Stack

- **Backend**: PHP 7.2+
- **Database**: MySQL/MariaDB with PDO
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 4
- **Libraries**: 
  - jQuery
  - DataTables
  - Chart.js
  - Select2
  - Bootstrap DatePicker
  - Bootstrap TouchSpin

## Key Features Details

### Authentication & Security
- Secure login system with session management
- Password encryption using bcrypt and MD5 (legacy support)
- Access control and permission-based routing
- Role-based access (Admin/User)

### Database
- Relational database design
- PDO prepared statements for SQL injection prevention
- UTF-8 character encoding support

### User Interface
- Responsive Bootstrap-based design
- Admin dashboard with analytics
- Data tables with sorting and filtering
- Form validation
- Interactive charts and reports

## Usage

### For Users
1. **Sign Up**: Create a new account via `signup.php`
2. **Browse Services**: Navigate to browse available services
3. **Create Booking**: Select a service and create a booking
4. **Track Bookings**: View and manage your bookings from the dashboard
5. **Manage Profile**: Update personal information and password

### For Administrators
1. **Login**: Use admin credentials to access the dashboard
2. **Manage Services**: Create, edit, and organize services
3. **Manage Events**: Create and manage event offerings
4. **Review Bookings**: Approve or reject user bookings
5. **Generate Reports**: Create booking and event reports
6. **User Management**: Manage user accounts and permissions
7. **Billing**: Generate invoices for bookings

## Database Connection

The application uses PDO (PHP Data Objects) for secure database operations. Connection details are configured in:
```
includes/dbconnection.php
```

Default configuration:
- **Host**: localhost
- **User**: root
- **Password**: (empty)
- **Database**: royal_event

## File Upload

The system supports file uploads for:
- User profile images: `assets/img/profileimages/`
- Company images: `assets/img/companyimages/`
- User avatars: `assets/img/avatars/`

Ensure these directories have write permissions.

## Troubleshooting

### Database Connection Issues
- Ensure MySQL is running
- Check database credentials in `dbconnection.php`
- Verify the `royal_event` database exists
- Check user permissions in MySQL

### Access Denied Errors
- Verify user permissions in the database
- Check `access_control.php` for permission logic
- Ensure user is properly logged in

### Missing Assets
- Clear browser cache
- Verify vendor files are properly loaded
- Check Bootstrap and jQuery paths in header files

## Future Enhancements

- Payment gateway integration
- Email notifications
- SMS alerts
- Mobile app
- Advanced analytics
- Multi-language support
- API integration

## Support

For issues or questions about the Royal Event Management System:
1. Check the troubleshooting section above
2. Review database structure in `Database/royal_event.sql`
3. Check error logs in `logs/` directory
4. Review access control rules in `includes/access_control.php`


## Version

Version 1.0.0

---

**Last Updated**: January 2026
