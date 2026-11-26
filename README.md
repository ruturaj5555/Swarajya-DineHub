<div align="center">

# 🍽️ Swarajya DineHub

**A restaurant & hotel website with online table reservations and a secure admin dashboard.**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_4-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

</div>

---

## 📖 Overview

**Swarajya DineHub** is a full-stack web application for *Hotel Swarajya*, a hotel and fine-dining restaurant in Maharashtra, India. Guests can browse the menu, learn about the hotel, find its location, and book a table online. Staff manage every booking from a password-protected admin panel.

The project demonstrates core web development fundamentals: server-side form handling with **PHP**, relational data storage with **MySQL**, session-based authentication, and a responsive front end built with **HTML, CSS and Bootstrap**.

## 🎬 Demo

![Demo](img/demo.gif)

## ✨ Features

### For guests
- **Home page** with a hero section, hotel introduction and image carousel
- **Menu** organised into Starters, Main Course and Desserts, with images, descriptions and prices (₹)
- **Online table reservation** — name, email, phone, party size (1–10), date, time, special requests and newsletter opt-in
- **Instant confirmation page** summarising the booking
- **Location page** with an embedded Google Map and nearby attractions
- **About page** covering the hotel's history, team and facilities

### For administrators
- **Secure login** using PHP sessions and `password_verify()` against bcrypt-hashed passwords
- **Protected dashboard** — unauthenticated visitors are redirected to the login page
- **Reservation management** — view all bookings (newest first) with a live total count
- **Delete bookings** with a confirmation prompt
- **Logout** that destroys the session

## 🛠️ Tech Stack

| Layer      | Technology                                  |
|------------|---------------------------------------------|
| Front end  | HTML5, CSS3, Bootstrap 4.3, Google Fonts    |
| Back end   | PHP (procedural, `mysqli`)                  |
| Database   | MySQL / MariaDB                             |
| Auth       | PHP sessions + bcrypt password hashing      |
| Hosting    | Any PHP host (originally deployed on InfinityFree) |

## 📁 Project Structure

```
Swarajya-DineHub/
├── index.html            # Home page
├── gmenu.html            # Menu
├── table.html            # Reservation form
├── reservation.php       # Saves booking & shows confirmation
├── location.html         # Map & nearby attractions
├── gabout.html           # About the hotel
├── login.html            # Admin login form
├── login.php             # Authenticates admin
├── logout.php            # Ends admin session
├── admin.php             # Admin dashboard (protected)
├── db.php                # Database connection
├── database_setup.sql    # Schema + default admin account
├── *.css                 # Page stylesheets
└── img/                  # Images and demo GIF
```

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL or MariaDB
- A local server stack such as [XAMPP](https://www.apachefriends.org/), WAMP or MAMP

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/ruturaj5555/Swarajya-DineHub.git
   ```

2. **Move it into your server's web root**
   - XAMPP: `C:\xampp\htdocs\Swarajya-DineHub`
   - MAMP/Linux: `htdocs` or `/var/www/html`

3. **Create the database**
   - Open phpMyAdmin (or the MySQL CLI) and run the contents of [`database_setup.sql`](database_setup.sql).
   - This creates the `hotel_swarajya` database with the `reservations` and `admin` tables.

4. **Configure the connection** — edit `db.php` with your own details:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = "";
   $database = "hotel_swarajya";
   ```

5. **Run the app**
   - Start Apache and MySQL, then visit `http://localhost/Swarajya-DineHub/`

### Admin access

Open `http://localhost/Swarajya-DineHub/login.html` (or use the **Admin** link in the navbar).

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

> ⚠️ **Change this default password immediately** on any non-local deployment.

## 🗄️ Database Schema

**`reservations`**

| Column       | Type          | Notes                |
|--------------|---------------|----------------------|
| `id`         | INT (PK, AI)  |                      |
| `name`       | VARCHAR(100)  | required             |
| `email`      | VARCHAR(100)  | required             |
| `phone`      | VARCHAR(15)   | required             |
| `num_people` | INT           | required             |
| `date`       | DATE          | required             |
| `time`       | TIME          | required             |
| `comments`   | TEXT          | optional             |
| `newsletter` | VARCHAR(5)    | `yes` / `no`         |
| `created_at` | TIMESTAMP     | defaults to now      |

**`admin`**

| Column     | Type         | Notes                    |
|------------|--------------|--------------------------|
| `id`       | INT (PK, AI) |                          |
| `username` | VARCHAR(50)  | unique                   |
| `password` | VARCHAR(255) | bcrypt hash              |

## 🔒 Security Notes

- Admin passwords are stored as **bcrypt hashes**, never plain text.
- Dashboard access is gated by a session check.
- Output on the dashboard is escaped with `htmlspecialchars()`.
- **Never commit real database credentials.** Keep production credentials out of version control (e.g. in an untracked config file or environment variables).

## 🗺️ Roadmap

- [ ] Switch queries to prepared statements (`mysqli_prepare`)
- [ ] Move database credentials to environment variables
- [ ] Add email confirmation for bookings
- [ ] Reservation status (pending / confirmed / cancelled) in the admin panel
- [ ] Search, filter and pagination for reservations
- [ ] Online food ordering and a menu managed from the admin panel
- [ ] Fully responsive redesign of the reservation and menu pages

## 🤝 Contributing

Contributions, issues and feature requests are welcome.

1. Fork the project
2. Create your branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m "Add your feature"`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a Pull Request

## 👤 Author

**Ruturaj** — [@ruturaj5555](https://github.com/ruturaj5555)

---

<div align="center">

⭐ If you found this project useful, consider giving it a star!

</div>
