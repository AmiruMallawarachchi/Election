<?php
require_once __DIR__ . '/../src/middleware/CSRF.php';
?>
<?php 
$activePage = ''; 
include 'header.php'; 
?>
<main>
    <section class="form-section">
        <?php $error = $_GET['error'] ?? ''; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form id="registerForm" method="POST" action="../src/controllers/VoterController.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((new CSRF())->generateToken()); ?>">
            <input type="hidden" name="step" value="register">
            <div class="mb-3">
                <label for="full_name" class="form-label"><?= $tr['full_name'] ?></label>
                <input type="text" class="form-control" id="full_name" name="full_name" required>
            </div>
            <div class="mb-3">
                <label for="nic" class="form-label"><?= $tr['nic_number'] ?></label>
                <input type="text" class="form-control" id="nic" name="nic" pattern="^([0-9]{9}[vVxX]|[0-9]{12})$" maxlength="12" required>
                <div class="form-text"><?= $tr['register_form_text_nic'] ?></div>
            </div>
            <div class="mb-3">
                <label for="dob" class="form-label"><?= $tr['dob'] ?></label>
                <input type="date" class="form-control" id="dob" name="dob" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label"><?= $tr['age'] ?></label>
                <input type="text" class="form-control" id="age" name="age" readonly>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label"><?= $tr['phone_number'] ?></label>
                <input type="text" class="form-control" id="phone" name="phone" pattern="^[0-9]{10}$" maxlength="10" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label"><?= $tr['email_address'] ?></label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="address" class="form-label"><?= $tr['address'] ?></label>
                <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label for="province" class="form-label"><?= $tr['province'] ?></label>
                <select class="form-control" id="province" name="province" required>
                    <option value="">Select Province</option>
                    <option value="Western">Western</option>
                    <option value="Central">Central</option>
                    <option value="Southern">Southern</option>
                    <option value="Northern">Northern</option>
                    <option value="Eastern">Eastern</option>
                    <option value="North Western">North Western</option>
                    <option value="North Central">North Central</option>
                    <option value="Uva">Uva</option>
                    <option value="Sabaragamuwa">Sabaragamuwa</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="district" class="form-label"><?= $tr['district'] ?></label>
                <select class="form-control" id="district" name="district" required>
                    <option value="">Select District</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="gn_division" class="form-label"><?= $tr['gn_division'] ?></label>
                <select class="form-control" id="gn_division" name="division" required>
                    <option value="">Select GN Division</option>
                </select>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="button" class="btn btn-primary" onclick="window.location.href='login.php'"> <?= $tr['already_have_account'] ?> </button>
                <button type="submit" class="btn btn-success" id="registerBtn" disabled><?= $tr['register_button'] ?></button>
            </div>
        </form>
    </section>
</main>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Age auto-calc
    document.getElementById('dob').addEventListener('change', function() {
        const dob = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        document.getElementById('age').value = isNaN(age) ? '' : age;
    });
    // Enable register button only if form is valid
    const form = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    form.addEventListener('input', function() {
        registerBtn.disabled = !form.checkValidity();
    });
    // Province-District-GN Division mapping
    const locationData = {
        "Western": {
            "Colombo": ["Bambalapitiya", "Kirulapone", "Narahenpita", "Borella", "Wellawatte"],
            "Gampaha": ["Negombo", "Kelaniya", "Kadawatha", "Minuwangoda", "Kiribathgoda"],
            "Kalutara": ["Panadura", "Horana", "Kalutara North", "Bandaragama", "Matugama"]
        },
        "Central": {
            "Kandy": ["Katugastota", "Peradeniya", "Gampola", "Kundasale", "Akurana"],
            "Matale": ["Dambulla", "Matale Town", "Galewela", "Rattota", "Naula"],
            "Nuwara Eliya": ["Nuwara Eliya Town", "Hatton", "Talawakele", "Ginigathena", "Kotmale"]
        },
        "Southern": {
            "Galle": ["Galle Town", "Ambalangoda", "Hikkaduwa", "Baddegama", "Elpitiya"],
            "Matara": ["Matara Town", "Weligama", "Dikwella", "Akuressa", "Hakmana"],
            "Hambantota": ["Hambantota Town", "Tangalle", "Beliatta", "Tissamaharama", "Ambalantota"]
        },
        "Northern": {
            "Jaffna": ["Jaffna Town", "Chavakachcheri", "Nallur", "Point Pedro", "Kopay"],
            "Kilinochchi": ["Kilinochchi Town", "Pallai", "Kandavalai", "Karachchi", "Poonakary"],
            "Mannar": ["Mannar Town", "Nanaddan", "Madhu", "Musali", "Erukkalampiddy"],
            "Mullaitivu": ["Mullaitivu Town", "Oddusuddan", "Puthukudiyiruppu", "Maritimepattu", "Thunukkai"],
            "Vavuniya": ["Vavuniya Town", "Cheddikulam", "Vengalacheddikulam", "Poovarasankulam", "Omanthai"]
        },
        "Eastern": {
            "Batticaloa": ["Batticaloa Town", "Kalkudah", "Eravur", "Valaichchenai", "Kattankudy"],
            "Ampara": ["Ampara Town", "Kalmunai", "Akkaraipattu", "Pottuvil", "Uhana"],
            "Trincomalee": ["Trincomalee Town", "Kinniya", "Kantalai", "Muttur", "Seruwila"]
        },
        "North Western": {
            "Kurunegala": ["Kurunegala Town", "Kuliyapitiya", "Polgahawela", "Narammala", "Panduwasnuwara"],
            "Puttalam": ["Puttalam Town", "Chilaw", "Dankotuwa", "Wennappuwa", "Anamaduwa"]
        },
        "North Central": {
            "Anuradhapura": ["Anuradhapura Town", "Medawachchiya", "Mihintale", "Kekirawa", "Nochchiyagama"],
            "Polonnaruwa": ["Polonnaruwa Town", "Hingurakgoda", "Kaduruwela", "Medirigiriya", "Dimbulagala"]
        },
        "Uva": {
            "Badulla": ["Badulla Town", "Bandarawela", "Hali-Ela", "Passara", "Mahiyanganaya"],
            "Monaragala": ["Monaragala Town", "Wellawaya", "Bibile", "Buttala", "Katharagama"]
        },
        "Sabaragamuwa": {
            "Ratnapura": ["Ratnapura Town", "Balangoda", "Eheliyagoda", "Kuruwita", "Pelmadulla"],
            "Kegalle": ["Kegalle Town", "Mawanella", "Rambukkana", "Warakapola", "Ruwanwella"]
        }
    };

    const provinceSelect = document.getElementById('province');
    const districtSelect = document.getElementById('district');
    const gnDivisionSelect = document.getElementById('gn_division');

    provinceSelect.addEventListener('change', function() {
        const province = this.value;
        districtSelect.innerHTML = '<option value="">Select District</option>';
        gnDivisionSelect.innerHTML = '<option value="">Select GN Division</option>';
        if (province && locationData[province]) {
            Object.keys(locationData[province]).forEach(function(district) {
                const opt = document.createElement('option');
                opt.value = district;
                opt.textContent = district;
                districtSelect.appendChild(opt);
            });
        }
    });

    districtSelect.addEventListener('change', function() {
        const province = provinceSelect.value;
        const district = this.value;
        gnDivisionSelect.innerHTML = '<option value="">Select GN Division</option>';
        if (province && district && locationData[province] && locationData[province][district]) {
            locationData[province][district].forEach(function(gn) {
                const opt = document.createElement('option');
                opt.value = gn;
                opt.textContent = gn;
                gnDivisionSelect.appendChild(opt);
            });
        }
    });
</script>
</body>
</html> 