<?php
// Start the session so we can access the current user's session data
session_start();

// Clear all session variables
// This removes any stored login information from the session
session_unset();

// Destroy the session completely
// This logs the user out of the website
session_destroy();

// Send the user back to the homepage
// We add ?action=logout so we can show a logout message if needed
header('Location: ../../index.php?action=logout');
exit();