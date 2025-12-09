# LuxeStay Hotel Reservation System

![Project Banner](https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80)

A comprehensive, web-based hotel reservation system built with PHP and MySQL. This project features a modern, responsive user interface, a complete booking flow, user management, and an admin dashboard for managing rooms and reservations.

## 🚀 Features

### User Features
- **Modern UI**: Responsive design with smooth animations and a premium feel.
- **Room Browsing**: View available rooms with details (price, capacity, amenities).
- **Booking System**: Check availability and book rooms seamlessly.
- **User Dashboard**: View and manage personal reservations.
- **Contact Form**: Send inquiries directly to the administration.
- **Authentication**: Secure login and registration system.

### Admin Features
- **Dashboard**: Overview of total rooms, reservations, and pending bookings.
- **Room Management**: Add, edit, and delete rooms. Upload room images.
- **Reservation Management**: View all reservations and manage their status.

## 🛠️ Tech Stack
- **Frontend**: HTML5, CSS3 (Custom, Responsive), JavaScript.
- **Backend**: PHP (PDO for database interactions).
- **Database**: MySQL.

## 📦 Installation

### Prerequisites
- A local server environment like **XAMPP**, **WAMP**, or **MAMP**.

### Steps
1. **Clone the Repository**
   Extract the project files to your server's root directory (e.g., `htdocs` in XAMPP).
   Ensure the folder name is `hotel reservation`.

2. **Database Setup**
   - Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`).
   - Create a new database named `hotel_reservation`.
   - Import the `database.sql` file located in the project root.

3. **Configuration**
   - The default database credentials are set to `root` with no password.
   - If your setup differs, edit `includes/config.php` to match your credentials.

4. **Run the Project**
   - Open your browser and navigate to: `http://localhost/hotel reservation/`

## 🔑 Default Credentials

### Admin Account
- **Email**: `admin@hotel.com`
- **Password**: `password123`

> **Note**: If login fails, register a new user and manually update their role to 'admin' in the `users` table.

## 📂 Project Structure
```
hotel reservation/
├── actions/           # PHP scripts for form processing
├── assets/            # CSS, JS, and Images
├── includes/          # Reusable components (header, db config)
├── pages/             # View files (Home, Rooms, Dashboard)
├── scripts/           # Utility scripts
├── database.sql       # Database schema and seed data
├── index.php          # Entry point
└── setup_database.php # Optional setup script
```

---
*Ready for deployment.*
