# PowerGym - Gym Management System (GMS)

A complete, scalable, and responsive Gym Management System built with PHP (MVC), MySQL, and Tailwind CSS.

## Features
- **Public Landing Page**: Professional showcase of gym features, plans, and trainers.
- **Admin Dashboard**: Real-time statistics and recent activity tracking.
- **Members Management**: Full CRUD for member profiles and health notes.
- **Trainer Management**: Manage professional trainer profiles.
- **Membership Plans**: Flexible plan management (Monthly, Quarterly, Yearly).
- **Attendance System**: Manual and QR-ready attendance tracking with duplicate prevention.
- **Class Scheduling**: Organize gym sessions with assigned trainers and capacity limits.

## Tech Stack
- **Backend**: PHP 8.x (Custom MVC Framework)
- **Database**: MySQL (PDO for security)
- **Frontend**: Tailwind CSS (CDN), Font Awesome 6, Vanilla JavaScript
- **Server**: Apache (with `mod_rewrite` enabled)

## Installation & Setup

### 1. Database Setup
1. Open your MySQL manager (e.g., phpMyAdmin).
2. Create a new database named `gms_db`.
3. Import the SQL file located at `/sql/schema.sql`.

### 2. Configuration
1. Open `app/config/config.php`.
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'gms_db');
   ```
3. The `URLROOT` is automatically detected, but you can manually set it if needed.

### 3. Server Configuration
- Ensure **Apache Mod_Rewrite** is enabled.
- The project is designed to be served from `localhost/gms/`.
- The root `.htaccess` handles redirection to the `/public` folder automatically.

### 4. Admin Credentials
- **Email**: `admin@gms.com`
- **Password**: `password`

## Scalability Note
This system uses a strict MVC separation, making it easy to add new modules like:
- Payment Gateway Integration (Stripe/PayPal)
- Member Portal & Profile
- Mobile App API endpoints
- Automated Email/SMS alerts for expired memberships

## License
MIT License
# Gym_Management_System
