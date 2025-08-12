<?php 
$activePage = '';
include 'header.php';
require_once __DIR__ . '/../src/middleware/CSRF.php';
$csrf = new CSRF();
$token = $csrf->generateToken();
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['registered']) ? $tr['login_success_registered'] : (isset($_GET['success']) ? $_GET['success'] : '');
?>
<div class="container mt-5">
    <div class="secure-container">
        <div class="secure-header text-center mb-4">
            <img src="../assets/images/election-logo.jpg" alt="Sri Lanka Emblem" class="logo mt-3 mb-2">
            <h2><?= $tr['login_title'] ?></h2>
            <p><?= $tr['login_subtitle'] ?></p>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success text-center"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <form id="loginForm" method="POST" action="../src/controllers/AuthController.php" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
            <div class="mb-3">
                <label for="role" class="form-label"><?= $tr['login_as'] ?></label>
                <select class="form-select" id="role" name="role" required>
                    <option value="voter"><?= $tr['login_voter'] ?></option>
                    <option value="officer"><?= $tr['login_officer'] ?></option>
                    <option value="admin"><?= $tr['login_admin'] ?></option>
                </select>
            </div>
            <!-- Voter Login Fields -->
            <div id="voterFields">
                <div class="mb-3">
                    <label for="voter_nic" class="form-label"><?= $tr['nic_number'] ?></label>
                    <input type="text" class="form-control" id="voter_nic" name="nic_username" pattern="^([0-9]{9}[vVxX]|[0-9]{12})$" maxlength="12">
                    <div class="form-text">12 digits or 9 digits + V/X</div>
                </div>
                <div class="mb-3">
                    <label for="voter_pin" class="form-label"><?= $tr['pin'] ?></label>
                    <input type="password" class="form-control" id="voter_pin" name="pin_password" maxlength="6" pattern="[0-9]{6}">
                    <div class="form-text"><?= $tr['pin_help'] ?></div>
                </div>
            </div>
            <!-- Officer Login Fields -->
            <div id="officerFields" style="display:none;">
                <div class="mb-3">
                    <label for="officer_nic" class="form-label"><?= $tr['nic_number'] ?></label>
                    <input type="text" class="form-control" id="officer_nic" name="officer_nic" maxlength="12">
                </div>
                <div class="mb-3">
                    <label for="officer_password" class="form-label"><?= $tr['password'] ?></label>
                    <input type="password" class="form-control" id="officer_password" name="officer_password">
                </div>
            </div>
            <!-- Admin Login Fields -->
            <div id="adminFields" style="display:none;">
                <div class="mb-3">
                    <label for="admin_username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="admin_username" name="admin_username">
                </div>
                <div class="mb-3">
                    <label for="admin_password" class="form-label"><?= $tr['password'] ?></label>
                    <input type="password" class="form-control" id="admin_password" name="admin_password">
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="button" class="btn btn-primary" onclick="window.location.href='register.php'"><?= $tr['register_button'] ?></button>
                <button type="submit" class="btn btn-success" id="loginBtn"><?= $tr['login_button'] ?></button>
            </div>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Dynamic form fields by role
    const roleSelect = document.getElementById('role');
    const voterFields = document.getElementById('voterFields');
    const officerFields = document.getElementById('officerFields');
    const adminFields = document.getElementById('adminFields');
    
    function updateFields() {
        const selectedRole = roleSelect.value;
        
        // Show/hide fields
        voterFields.style.display = selectedRole === 'voter' ? '' : 'none';
        officerFields.style.display = selectedRole === 'officer' ? '' : 'none';
        adminFields.style.display = selectedRole === 'admin' ? '' : 'none';
        
        // Clear all fields when switching roles
        if (selectedRole !== 'voter') {
            document.getElementById('voter_nic').value = '';
            document.getElementById('voter_pin').value = '';
        }
        if (selectedRole !== 'officer') {
            document.getElementById('officer_nic').value = '';
            document.getElementById('officer_password').value = '';
        }
        if (selectedRole !== 'admin') {
            document.getElementById('admin_username').value = '';
            document.getElementById('admin_password').value = '';
        }
        
        // Set required attributes for visible fields only
        document.getElementById('voter_nic').required = selectedRole === 'voter';
        document.getElementById('voter_pin').required = selectedRole === 'voter';
        document.getElementById('officer_nic').required = selectedRole === 'officer';
        document.getElementById('officer_password').required = selectedRole === 'officer';
        document.getElementById('admin_username').required = selectedRole === 'admin';
        document.getElementById('admin_password').required = selectedRole === 'admin';
    }
    
    roleSelect.addEventListener('change', updateFields);
    updateFields(); // Set initial state
    
    // Form validation
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const selectedRole = roleSelect.value;
        let isValid = true;
        
        // Validate based on selected role
        if (selectedRole === 'voter') {
            const nic = document.getElementById('voter_nic').value.trim();
            const pin = document.getElementById('voter_pin').value.trim();
            if (!nic || !pin) {
                isValid = false;
            }
        } else if (selectedRole === 'officer') {
            const nic = document.getElementById('officer_nic').value.trim();
            const password = document.getElementById('officer_password').value.trim();
            if (!nic || !password) {
                isValid = false;
            }
        } else if (selectedRole === 'admin') {
            const username = document.getElementById('admin_username').value.trim();
            const password = document.getElementById('admin_password').value.trim();
            if (!username || !password) {
                isValid = false;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
            alert('<?= $tr['login_error_required'] ?>');
        }
        
        this.classList.add('was-validated');
    });
</script>
</body>
</html> 