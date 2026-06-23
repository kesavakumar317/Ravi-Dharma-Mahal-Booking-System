# Ravi Dharma Mahal - Hall Booking System

A premium, web-based Online Hall Booking System designed for managing venue reservations for marriages, birthdays, corporate events, and other celebrations. 

![Ravi Dharma Mahal](ravidharma.jpg.jpeg)

## 🚀 Features

### **For Users**
- **Dynamic Hall Browsing:** Explore premium halls with detailed descriptions, capacity, and pricing.
- **Online Availability Check:** Real-time calendar to check hall availability for specific dates.
- **Instant Booking:** Seamless booking process with event details and customized requirements.
- **Add-on Services:** Option to select additional services like Catering, Decoration, Photography, Lighting, and Sound Systems.
- **Online Payments:** Integrated with **Razorpay** for secure and instant payment processing.
- **Personal Dashboard:** View booking history, status updates, and download invoices.
- **Multi-language Support:** Localized experience for better accessibility.

### **For Admins**
- **Management Dashboard:** Comprehensive overview of bookings, revenue analytics, and hall status.
- **Hall Management:** easily add, edit, or remove hall listings and images.
- **Gallery Management:** Dynamic gallery control to showcase the best moments of the venue.
- **Order Handling:** Manage booking requests (Confirm/Cancel/Reject) with ease.
- **Automated Notifications:** Integrated SMS and Email alerts for every booking stage.

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3 (Vanilla), JavaScript, FontAwesome, Google Fonts.
- **Backend:** PHP (Procedural).
- **Database:** MySQL.
- **Email:** PHPMailer integration.
- **Payments:** Razorpay API.
- **Notifications:** SMS Gateway integration.

## 📦 Installation & Setup

1. **Prerequisites:**
   - Install [XAMPP](https://www.apachefriends.org/index.html) or any PHP/MySQL environment.
   
2. **Setup Codebase:**
   - Download or clone this repository into your local server directory:
     ```bash
     C:\xampp\htdocs\hall_booking
     ```

3. **Database Configuration:**
   - Open **phpMyAdmin**.
   - Create a new database named `hall_booking`.
   - Import the `database.sql` file provided in the root folder.

4. **Connect Database:**
   - Edit `db.php` if you have custom database credentials:
     ```php
     $servername = "localhost";
     $username   = "root";
     $password   = "";
     $database   = "hall_booking";
     ```

5. **API Keys Configuration:**
   - Update `razorpay_keys.php` with your Razorpay API credentials.
   - Configure SMTP settings in `mailer.php` for email functionality.

6. **Launch:**
   - Open your browser and navigate to: `http://localhost/hall_booking`

## 🔐 Admin Credentials

- **URL:** `http://localhost/hall_booking/admin_login.php`
- **Email:** `admin@admin.com`
- **Password:** `admin123`

## 📁 Project Structure

```text
hall_booking/
├── admin/               # Admin management files
├── assets/              # CSS, JS, and Static Images
├── uploads/             # Dynamically uploaded images
├── db.php               # Database connection
├── database.sql         # Database schema
├── index.php            # Home page
├── hall.php             # Hall details page
├── book.php             # Booking logic
├── checkout.php         # Payment processing
└── mailer.php           # Email notification logic
```

## 📄 License
This project is for demonstration and commercial use for **Ravi Dharma Mahal**. All rights reserved.

---
*Developed with ❤️ for premium event management.*
