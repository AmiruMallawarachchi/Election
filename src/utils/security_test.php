<?php
require_once __DIR__ . '/Security.php';
$security = new Security();
$results = [];
// Brute force protection test
$results[] = 'Brute force protection: ' . ($security->isBruteForce('123456789V', '127.0.0.1') ? 'LOCKED' : 'OK');
// OTP generation/validation test (simulate)
$otp = $security->generateOTP('987654321V', 'voter_login');
$results[] = 'OTP generated: ' . htmlspecialchars($otp);
// CSRF token test
session_start();
require_once __DIR__ . '/../middleware/CSRF.php';
$csrf = new CSRF();
$token = $csrf->generateToken();
$results[] = 'CSRF token: ' . htmlspecialchars($token);
$results[] = 'CSRF validation: ' . ($csrf->validateToken($token) ? 'PASS' : 'FAIL');
// Password hashing test
$hash = $security->hashPassword('test123');
$results[] = 'Password hash: ' . htmlspecialchars($hash);
$results[] = 'Hash verify: ' . ($security->verifyHash('test123', $hash) ? 'PASS' : 'FAIL');
?><!DOCTYPE html>
<html><head><title>Security Test Results</title></head><body><h2>Security Test Results</h2><ul><?php foreach($results as $r) echo "<li>$r</li>"; ?></ul></body></html> 