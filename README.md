# JWT Authentication System with PHP & SQLite

A secure authentication system using JSON Web Tokens (JWT) with PHP, SQLite database, and environment variables configuration.

## 🚀 Features

- **Secure JWT Authentication**: Token-based authentication with HttpOnly cookies
- **SQLite Database**: Lightweight database with password hashing
- **Role-Based Access Control**: Support for multiple user roles (admin, editor, viewer, etc.)
- **Session Verification**: Real-time token validation with automatic logout on expiration
- **Environment Variables**: Secure configuration using `.env` files
- **CORS Support**: Configured for cross-origin requests
- **Automatic Session Check**: Background verification every 5 minutes

##  Requirements

- PHP 7.4 or higher
- Composer
- Web server (Apache, Nginx, or PHP built-in server)

## 🛠️ Technologies Used

- **PHP** - Backend logic
- **Firebase/php-jwt** - JWT encoding/decoding
- **vlucas/phpdotenv** - Environment variables management
- **SQLite** - Database storage
- **HTML/CSS/JavaScript** - Frontend interface
