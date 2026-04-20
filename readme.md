# Online Appointment Reminder System 🕒

A lightweight, full-stack web application designed to handle service scheduling and automated time-based notifications. Built as a laboratory project to demonstrate client-server architecture and time-dependent database queries.

## 🎯 Project Focus Areas

* **Primary Focus: Time-Based Logic & Notifications**
  The core engine queries the MySQL database to identify appointments occurring within a rolling 24-hour window that have not yet been flagged, triggering an alert and updating the state schema to prevent duplicate notifications.

* **Secondary Focus: Client-Server Interaction**
  A responsive frontend interface communicating asynchronously (via Fetch API) with a PHP backend to process form data, validate inputs, and execute secure parameterized SQL insertions.

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3, Vanilla JavaScript
* **Backend:** PHP 8+
* **Database:** MySQL
* **Environment:** XAMPP (Apache Server)

## 📁 Project Structure

* `index.html` - Main UI (Booking Form & Notification Dashboard)
* `db.php` - Database connection configuration
* `book.php` - Backend logic for processing new appointments
* `notify.php` - The time-based notification engine logic
* `README.md` - Project documentation

## 🚀 Installation & Setup Guide

To run this project locally on your machine, follow these steps:

### 1. Prerequisites
* Install XAMPP (Ensure Apache and MySQL are running).

### 2. Database Configuration
1. Open your browser and navigate to `http://localhost/phpmyadmin`.
2. Create a new database named exactly `appointment_sys`.
3. Open the **SQL** tab and run the following schema creation query:

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    contact_email VARCHAR(100) NOT NULL,
    appointment_time DATETIME NOT NULL,
    is_notified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

### 3. Running the Application
1. Place all project files into your XAMPP `htdocs` directory (e.g., inside a folder named `appointment-system`).
2. Open your web browser and go to: `http://localhost/appointment-system/index.html`.

## 🧪 How to Test the Logic

1. **Book an Appointment:** Use the UI form to schedule an appointment for **tomorrow's date**.
2. **Book a Control Test:** Schedule a second appointment for **next week**.
3. **Execute Engine:** Click the "Execute 24-Hour Scan" button.
4. **Result:** The system will successfully trigger an alert for tomorrow's appointment and update the database, while ignoring the appointment scheduled for next week. Clicking the scan button again will show an idle state, proving the schema state update was successful.