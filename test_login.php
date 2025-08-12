<?php
// Simple test script to verify login system
require_once __DIR__ . '/src/models/Database.php';
require_once __DIR__ . '/src/utils/Security.php';

echo "<h2>Login System Test</h2>";

try {
    // Test database connection
    $db = new DatabaseModel();
    echo "<p>✅ Database connection successful</p>";
    
    // Test Security class
    $security = new Security();
    echo "<p>✅ Security class loaded</p>";
    
    // Test PIN hashing
    $testPin = "123456";
    $hashedPin = $security->hashPassword($testPin);
    echo "<p>✅ PIN hashing works: " . substr($hashedPin, 0, 10) . "...</p>";
    
    // Test PIN verification
    if ($security->verifyHash($testPin, $hashedPin)) {
        echo "<p>✅ PIN verification works</p>";
    } else {
        echo "<p>❌ PIN verification failed</p>";
    }
    
    // Check for voters in database
    $stmt = $db->prepare('SELECT COUNT(*) as count FROM voters');
    $stmt->execute();
    $result = $stmt->fetch();
    echo "<p>📊 Total voters in database: " . $result['count'] . "</p>";
    
    // Show sample voter data (first 3)
    $stmt = $db->prepare('SELECT nic, full_name, email, is_registered, has_voted FROM voters LIMIT 3');
    $stmt->execute();
    $voters = $stmt->fetchAll();
    
    if (count($voters) > 0) {
        echo "<h3>Sample Voters:</h3>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>NIC</th><th>Name</th><th>Email</th><th>Registered</th><th>Voted</th></tr>";
        foreach ($voters as $voter) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($voter['nic']) . "</td>";
            echo "<td>" . htmlspecialchars($voter['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($voter['email']) . "</td>";
            echo "<td>" . ($voter['is_registered'] ? 'Yes' : 'No') . "</td>";
            echo "<td>" . ($voter['has_voted'] ? 'Yes' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>⚠️ No voters found in database. Please register a voter first.</p>";
    }
    
    // Test OTP generation
    $otp = $security->generateOTP('test123', 'voter_login');
    echo "<p>✅ OTP generation works: " . $otp . "</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<h3>Test Instructions:</h3>";
echo "<ol>";
echo "<li>If you see errors above, fix them first</li>";
echo "<li>Register a new voter at <a href='public/register.php'>Register Page</a></li>";
echo "<li>Check your email for the PIN</li>";
echo "<li>Try logging in at <a href='public/login.php'>Login Page</a></li>";
echo "<li>Check PHP error logs if login fails</li>";
echo "</ol>";

echo "<h3>Debug Information:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";
?> 