<?php
// Start session and destroy it to log out
session_start();
session_destroy();

// Redirect to index page
header("Location: ./index");
?>