<?php
/**
 * ATAKET WOOD - Logout Handler
 * This script destroys the current session and clears cookies to log out the user.
 */

include 'config.php';

// Start session to access and destroy it
session_start();

// 1. Clear all session variables
session_unset();

// 2. Destroy the session on the server
session_destroy();

// 3. Clear the user_id cookie by setting its expiration date to the past
if (isset($_COOKIE['user_id'])) {
    setcookie('user_id', '', time() - 3600, '/'); 
}

// 4. Redirect the user to index.php as a guest
header('location:index.php');
exit();
?>