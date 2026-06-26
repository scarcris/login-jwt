# JWT Authentication System with PHP & SQLite

A secure authentication system using JSON Web Tokens (JWT) with PHP, SQLite database, and environment variables configuration.
 ![image alt](https://github.com/scarcris/login-jwt/blob/af9d8d34c49cc7050a44a8be76bed10b1d6990a0/Captura%20de%20pantalla%202026-06-26%20110402.png)
 ![image alt](https://github.com/scarcris/login-jwt/blob/af9d8d34c49cc7050a44a8be76bed10b1d6990a0/Captura%20de%20pantalla%202026-06-26%20110449.png)
 ![image alt](https://github.com/scarcris/login-jwt/blob/af9d8d34c49cc7050a44a8be76bed10b1d6990a0/Captura%20de%20pantalla%202026-06-26%20110455.png)
 ![image alt](https://github.com/scarcris/login-jwt/blob/af9d8d34c49cc7050a44a8be76bed10b1d6990a0/Captura%20de%20pantalla%202026-06-26%20110527.png)
##  Features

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

##  Technologies Used

- **PHP** - Backend logic
- **Firebase/php-jwt** - JWT encoding/decoding
- **vlucas/phpdotenv** - Environment variables management
- **SQLite** - Database storage
- **HTML/CSS/JavaScript** - Frontend interface
