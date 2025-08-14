<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'blog');
define('DB_USER', 'root');
define('DB_PASS', ''); // Add your MySQL password here

// Application configuration
define('SITE_NAME', 'Blog CRUD Application');
define('SITE_URL', 'http://localhost/task2'); // Update this to your local URL

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
