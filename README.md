# Class Information Portal

A comprehensive PHP web application for managing and displaying class information including students, schedule, assignments, and announcements.

## Features

- 📚 Class Overview with detailed information
- 👥 Student roster with profiles
- 📅 Class schedule display
- 📝 Assignment tracking
- 📢 Class announcements
- 📱 Responsive design for all devices

## Project Structure

```
L5_project/
├── index.php          # Class overview/home
├── students.php       # Student roster
├── schedule.php       # Class schedule
├── assignments.php    # Assignment list
├── includes/
│   ├── header.php    # Reusable header
│   ├── footer.php    # Reusable footer
│   └── data.php      # Class data storage
├── assets/
│   └── styles.css    # Stylesheet
└── README.md         # This file
```

## Requirements

- PHP 7.4 or higher
- Web server (Apache, Nginx, or built-in PHP server)

## Installation

1. Clone or download this project to your web server directory
2. Ensure PHP is installed and configured
3. Access via web browser

## Running Locally

Using XAMPP:
```bash
# Place project in htdocs folder
# Access via: http://localhost/L5_project/
```

Using PHP built-in server:
```bash
php -S localhost:8000
```

Then open your browser to `http://localhost:8000`

## Class Information

**Course:** Web Development with PHP  
**Code:** CS-301  
**Instructor:** Dr. Sarah Johnson  
**Semester:** Spring 2024  
**Room:** Computer Lab 205

## Pages

- **Home** (`index.php`) - Class overview and announcements
- **Students** (`students.php`) - Complete student roster
- **Schedule** (`schedule.php`) - Weekly class schedule
- **Assignments** (`assignments.php`) - Upcoming and past assignments

## Customization

To customize for your class:

1. Edit `includes/data.php` to update class information, students, schedule, and assignments
2. Modify `assets/styles.css` to change the appearance
3. Update instructor and course details in relevant pages

## License

Free to use for educational purposes.
