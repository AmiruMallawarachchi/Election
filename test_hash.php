<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
echo "Hello World\n";
require_once __DIR__ . '/src/utils/Security.php';
$security = new Security();
echo "Salt used: " . (property_exists($security, 'salt') ? $security->salt : 'not set') . "\n";
echo "Hash for 'admin': " . $security->hashPassword('admin') . "\n";
echo "Script ran\n"; 