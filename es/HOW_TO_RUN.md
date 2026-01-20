# How to Run This Project

This is a PHP-based Travel Booking Website that runs on XAMPP.

## Prerequisites

1. **XAMPP** must be installed on your system
2. The project is already located at: `C:\xampp\htdocs\es\`

## Step-by-Step Instructions

### 1. Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Start the following services:
   - **Apache** (for PHP web server)
   - **MySQL** (for database)

### 2. Create the Database

1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Click on **"New"** in the left sidebar to create a new database
3. Name the database: `travel`
4. Select **"utf8_general_ci"** as the collation
5. Click **"Create"**

### 3. Set Up Database Tables (if needed)

The project expects a database named `travel`. You may need to create the necessary tables. Check your PHP files to see what tables are required, or create them as you use the application.

Common tables you might need:
- User/Login tables (for registration and login)
- Booking tables
- Review tables
- etc.

### 4. Access the Website

Once XAMPP is running and the database is created:

1. Open your web browser
2. Navigate to: **`http://localhost/es/home.php`**

This will load the home page of your Travel Holidays website.

## Alternative Entry Points

- **Home Page**: `http://localhost/es/home.php`
- **Login Page**: `http://localhost/es/login.php`
- **Register Page**: `http://localhost/es/register.php`
- **About Us**: `http://localhost/es/AboutUs.PHP`
- **Booking**: `http://localhost/es/booking.php`

## Database Configuration

The database connection settings are in `connection.php`:
- **Server**: localhost
- **Username**: root
- **Password**: (empty)
- **Database**: travel

If you need to change these settings, edit the `connection.php` file.

## Troubleshooting

### If you see "Connection failed" errors:
- Make sure MySQL is running in XAMPP Control Panel
- Verify the database `travel` exists in phpMyAdmin
- Check that the database credentials in `connection.php` are correct

### If pages don't load:
- Ensure Apache is running in XAMPP Control Panel
- Check that you're using the correct URL format: `http://localhost/es/filename.php`
- Verify file paths in your PHP files (some use `\es\` which should work on Windows)

### If CSS/Images don't load:
- Check the file paths in your HTML/PHP files
- Some paths use `\es\` which should work, but if not, you may need to adjust them

## Notes

- The project uses absolute paths like `\es\styless\home.css` which should work on Windows
- Make sure all your images are in the `images` folder
- CSS files are in the `styless` folder
- JavaScript files are also in the `styless` folder

## Quick Start Checklist

- [ ] XAMPP is installed
- [ ] Apache is running in XAMPP
- [ ] MySQL is running in XAMPP
- [ ] Database `travel` is created in phpMyAdmin
- [ ] Access `http://localhost/es/home.php` in your browser

---

**Happy Coding!** 🚀
