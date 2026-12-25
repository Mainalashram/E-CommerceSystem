<?php
/**
 * ATAKET WOOD - Logout Handler
 * This script destroys the current session to log out the user.
 */

include_once 'functions.php';

// 1. Clear all session variables
session_unset();

// 2. Destroy the session on the server
session_destroy();

// 3. Redirect the user to index.php as a guest
header('location:index.php');
exit();
?>