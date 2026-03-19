# Comprehensive Final Project

A consolidated PHP web application combining a **Secure Contact App** and a **User Portal Mini Project**. 

## Modules Included

### 1. Contact Application (Activity 5)
- Secure form submissions (Name, Email, Subject, Message).
- **CSRF protection** and **email validation**.
- Secure file uploads (JPG, PNG, PDF only, max 5MB).
- Prepared statements to prevent SQL injections.

### 2. Secure User Portal (Activity 7)
- Session-based authentication systems (`admin` and `user1`).
- User preferences saved securely via cookies.
- Protected file upload and download functionalities.
- Notes feature with safe display rendering.

## Server Requirements
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Local Web server (XAMPP/WAMP/Apache)

## Setup Instructions
1. Ensure that both `uploads/` and `data/` folders are created and fully writable in their respective directories.
2. Launch your local web server (e.g., XAMPP Apache module).
3. Navigate to `http://localhost/cute123/FinalProject/index.php` in your browser to view the main dashboard and access both modules securely.