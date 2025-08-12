<?php
session_start();
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../middleware/CSRF.php';
require_once __DIR__ . '/../utils/Security.php';
require_once __DIR__ . '/../utils/Mailer.php';

$db = new DatabaseModel();
$csrf = new CSRF();
$security = new Security();

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Log the logout event
    if (isset($_SESSION['voter_id'])) {
        $security->logEvent('voter_logout', $_SESSION['voter_id'], $_SERVER['REMOTE_ADDR'], 'success', 'User logged out');
    } elseif (isset($_SESSION['officer_id'])) {
        $security->logEvent('officer_logout', $_SESSION['officer_id'], $_SERVER['REMOTE_ADDR'], 'success', 'User logged out');
    } elseif (isset($_SESSION['admin_id'])) {
        $security->logEvent('admin_logout', $_SESSION['admin_id'], $_SERVER['REMOTE_ADDR'], 'success', 'User logged out');
    }
    
    // Destroy session
    session_destroy();
    header('Location: ../../public/login.php?success=' . urlencode('You have been logged out successfully.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'];

    // CSRF check
    if (!$csrf->validateToken($csrf_token)) {
        http_response_code(403);
        die('Invalid CSRF token');
    }

    // Extract credentials based on role
    $nic_username = '';
    $pin_password = '';
    
    if ($role === 'voter') {
        $nic_username = trim($_POST['nic_username'] ?? '');
        $pin_password = $_POST['pin_password'] ?? '';
    } elseif ($role === 'officer') {
        $nic_username = trim($_POST['officer_nic'] ?? '');
        $pin_password = $_POST['officer_password'] ?? '';
    } elseif ($role === 'admin') {
        $nic_username = trim($_POST['admin_username'] ?? '');
        $pin_password = $_POST['admin_password'] ?? '';
    }

    // Validate that credentials are provided
    if (empty($nic_username) || empty($pin_password)) {
        header('Location: ../../public/login.php?error=' . urlencode('Please provide all required credentials.'));
        exit;
    }

    // Brute force protection
    if ($security->isBruteForce($nic_username, $ip)) {
        http_response_code(429);
        die('Account temporarily locked due to too many failed attempts.');
    }

    if ($role === 'voter') {
        // Voter login: NIC + PIN
        try {
            // First, check if voter exists and get their data
            $stmt = $db->prepare('SELECT voter_id, nic, pin_hash, email, is_registered, has_voted, full_name, is_approved FROM voters WHERE nic = ?');
            $stmt->execute([$nic_username]);
            $voter = $stmt->fetch();
            
            // Debug logging
            error_log('Login attempt - NIC: ' . $nic_username);
            error_log('Voter found: ' . ($voter ? 'YES' : 'NO'));
            if ($voter) {
                error_log('PIN hash in DB: ' . $voter['pin_hash']);
                error_log('Input PIN: ' . $pin_password);
                error_log('Hashed input PIN: ' . $security->hashPassword($pin_password));
            }
            
            if (!$voter) {
                $security->logFailedLogin($nic_username, $ip, 'voter');
                header('Location: ../../public/login.php?error=' . urlencode('Invalid NIC or PIN.'));
                exit;
            }
            
            // Verify PIN
            if (!$security->verifyHash($pin_password, $voter['pin_hash'])) {
                $security->logFailedLogin($nic_username, $ip, 'voter');
                header('Location: ../../public/login.php?error=' . urlencode('Invalid NIC or PIN.'));
                exit;
            }
            
            // Check registration status
            if (!$voter['is_registered']) {
                header('Location: ../../public/login.php?error=' . urlencode('Voter registration not complete.'));
                exit;
            }
            // Check approval status
            if (!isset($voter['is_approved']) || !$voter['is_approved']) {
                header('Location: ../../public/login.php?error=' . urlencode('Your registration is pending approval by the officer.'));
                exit;
            }
            // Check if already voted
            if ($voter['has_voted']) {
                header('Location: ../../public/login.php?error=' . urlencode('You have already voted.'));
                exit;
            }
            
            // Generate OTP and send to email
            $otp = $security->generateOTP($nic_username, 'voter_login', $voter['email']);
            
            // Store session data for OTP verification
            $_SESSION['pending_voter_id'] = $voter['voter_id'];
            $_SESSION['pending_nic'] = $nic_username;
            $_SESSION['pending_otp'] = $otp;
            $_SESSION['pending_voter_name'] = $voter['full_name'];
            
            // Log successful login attempt
            $security->logEvent('voter_login_attempt', $voter['voter_id'], $ip, 'success', 'PIN verified, OTP sent');
            
            // Redirect to OTP verification page
            header('Location: ../../public/voter/verify_otp.php');
            exit;
            
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            header('Location: ../../public/login.php?error=' . urlencode('System error. Please try again.'));
            exit;
        }
    } elseif ($role === 'officer') {
        // Officer login: NIC + password
        $stmt = $db->prepare('SELECT officer_id, password_hash, is_active FROM grama_niladhari WHERE nic = ?');
        $stmt->execute([$nic_username]);
        $officer = $stmt->fetch();
        if ($officer && $security->verifyHash($pin_password, $officer['password_hash'])) {
            if (!$officer['is_active']) {
                die('Officer account is inactive.');
            }
            $_SESSION['officer_id'] = $officer['officer_id'];
            header('Location: ../../public/officer/index.php');
            exit;
        } else {
            $security->logFailedLogin($nic_username, $ip, 'officer');
            header('Location: ../../public/login.php?error=' . urlencode('Invalid NIC or password.'));
            exit;
        }
    } elseif ($role === 'admin') {
        // Admin login: username + password
        $stmt = $db->prepare('SELECT admin_id, password_hash, account_locked FROM admins WHERE username = ?');
        $stmt->execute([$nic_username]);
        $admin = $stmt->fetch();
        error_log('Input username: ' . $nic_username);
        error_log('Input password: ' . $pin_password);
        error_log('Hash in DB: ' . ($admin['password_hash'] ?? 'NULL'));
        error_log('Hash of input (with salt): ' . $security->hashPassword($pin_password));
        if ($admin && $security->verifyHash($pin_password, $admin['password_hash'])) {
            if ($admin['account_locked']) {
                header('Location: ../../public/login.php?error=' . urlencode('Account is locked.'));
                exit;
            }
            $_SESSION['admin_id'] = $admin['admin_id'];
            header('Location: ../../public/admin/index.php');
            exit;
        } else {
            header('Location: ../../public/login.php?error=' . urlencode('Invalid username or password.'));
            exit;
        }
    } else {
        die('Invalid role selected.');
    }
} else {
    http_response_code(405);
    die('Method not allowed');
} 