<?php
/**
 * Configuration for Aion Website
 */

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_LOGIN', 'au_server_ls'); // Login database
define('DB_GAME', 'au_server_gs');  // Game database

// Site Configuration
define('SITE_NAME', 'Aion Ultra');
define('SERVER_NAME', 'Aion Ultra 4.7');

// Mock Mode for testing without a real database
define('MOCK_MODE', true); // Set to false for production

/**
 * Aion Password Hashing
 * Standard Aion emulators use base64(sha1(password, true))
 */
function hash_password($password) {
    return base64_encode(sha1($password, true));
}
?>
