<?php
// Debug script to test form submission
echo "<h2>Form Debug Information</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>POST Data Received:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    echo "<h3>Session Data:</h3>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
    echo "<h3>Server Variables:</h3>";
    echo "<p>REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD'] . "</p>";
    echo "<p>CONTENT_TYPE: " . ($_SERVER['CONTENT_TYPE'] ?? 'Not set') . "</p>";
    echo "<p>CONTENT_LENGTH: " . ($_SERVER['CONTENT_LENGTH'] ?? 'Not set') . "</p>";
    
} else {
    echo "<h3>GET Request - No POST Data</h3>";
    echo "<p>This page is designed to receive POST data from the login form.</p>";
    echo "<p>Current method: " . $_SERVER['REQUEST_METHOD'] . "</p>";
}

echo "<hr>";
echo "<h3>Test the Login Form:</h3>";
echo "<p><a href='public/login.php'>Go to Login Page</a></p>";
echo "<p><a href='test_login.php'>Run System Test</a></p>";
?> 