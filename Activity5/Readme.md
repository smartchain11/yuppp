# Contact App

A **secure PHP contact form application** with file uploads, CSRF protection, and prepared statements for database insertion. Users can submit **Name, Email, Subject, Message**, and an optional file attachment.

## Features

- Submit **Name, Email, Subject, Message**, and optional file uploads.
- **CSRF protection** for safe form submission.
- **Email validation** to ensure proper formatting.
- Secure **file upload handling** (JPG, PNG, PDF only, max 5MB).
- Database storage using **prepared statements** to prevent SQL injection.
- Responsive design with CSS gradient and shadows.

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache, Nginx, XAMPP, WAMP)
- `uploads/` folder with write permissions

## Installation

1. Clone or download the project:

```bash
git clone <your-repo-url>