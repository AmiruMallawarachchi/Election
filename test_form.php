<?php
session_start();
require_once __DIR__ . '/src/middleware/CSRF.php';
$csrf = new CSRF();
$token = $csrf->generateToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h3>Test Voter Login</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="src/controllers/AuthController.php">
                            <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
                            <input type="hidden" name="role" value="voter">
                            
                            <div class="mb-3">
                                <label for="nic_username" class="form-label">NIC Number</label>
                                <input type="text" class="form-control" id="nic_username" name="nic_username" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="pin_password" class="form-label">PIN</label>
                                <input type="password" class="form-control" id="pin_password" name="pin_password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Test Login</button>
                        </form>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h4>Debug Links:</h4>
                    <ul>
                        <li><a href="debug_form.php">Debug Form Submission</a></li>
                        <li><a href="test_login.php">System Test</a></li>
                        <li><a href="public/login.php">Full Login Page</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 