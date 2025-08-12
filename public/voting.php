<?php 
session_start();
require_once __DIR__ . '/../src/middleware/CSRF.php';
$csrf = new CSRF();
$token = $csrf->generateToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote - Sri Lankan Election System</title>
    <link rel="icon" href="assets/images/sri-lanka-flag.jpg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/sri-lanka-theme.css">
</head>
<body>
    <div class="flag-bar">
        <div class="maroon"></div>
        <div class="gold"></div>
        <div class="green"></div>
        <div class="orange"></div>
    </div>
    <div class="container mt-5">
        <div class="voting-container">
            <div class="voting-header text-center mb-4">
                <img src="assets/images/sri-lanka-flag.jpg" alt="Sri Lanka Flag" class="logo mb-2">
                <h2>Presidential Election Voting</h2>
                <div class="voting-timer">
                    <span id="timeRemaining">05:00</span>
                    <button id="extendTimeBtn" class="btn btn-sm btn-warning d-none">Request More Time</button>
                </div>
            </div>
            <div class="voting-alert alert alert-info">
                <strong>Instructions:</strong> Select your 1st, 2nd, and 3rd preferences for candidates. You must select at least a 1st preference. You have 5 minutes to complete your vote.
            </div>
            <form id="votingForm" method="POST" action="../src/controllers/VoteController.php">
                <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
                <div class="candidates-list row">
                    <?php
                    require_once __DIR__ . '/../src/models/Candidate.php';
                    $candidates = Candidate::getAll();
                    foreach ($candidates as $candidate):
                        $img = !empty($candidate['photo_path']) ? '../assets/images/' . $candidate['photo_path'] : '../assets/images/election-logo.png';
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="card candidate-card" data-candidate-id="<?php echo $candidate['candidate_id']; ?>">
                            <img src="<?php echo htmlspecialchars($img); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($candidate['full_name']); ?>" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:2px solid var(--sl-gold);margin:0 auto;">
                            <?php if (!empty($candidate['party_logo'])): ?>
                                <img src="<?php echo '../assets/images/' . htmlspecialchars($candidate['party_logo']); ?>" alt="Party Logo" style="width:40px;height:40px;object-fit:contain;margin:8px auto 0 auto;display:block;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($candidate['full_name']); ?></h5>
                                <p class="card-text">Party: <?php echo htmlspecialchars($candidate['party']); ?><br>Symbol: <?php echo htmlspecialchars($candidate['party_symbol']); ?><br>Province: <?php echo htmlspecialchars($candidate['province']); ?></p>
                                <div class="btn-group w-100" role="group">
                                    <button type="button" class="btn btn-outline-primary preference-btn" data-pref="1">1st</button>
                                    <button type="button" class="btn btn-outline-secondary preference-btn" data-pref="2">2nd</button>
                                    <button type="button" class="btn btn-outline-success preference-btn" data-pref="3">3rd</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="firstPref" name="firstPref" required>
                <input type="hidden" id="secondPref" name="secondPref">
                <input type="hidden" id="thirdPref" name="thirdPref">
                <div class="selected-preferences mt-4">
                    <h4>Your Selected Preferences:</h4>
                    <div id="selectedPrefsDisplay"></div>
                </div>
                <div class="voting-actions mt-4 d-flex justify-content-between">
                    <button type="button" id="clearVotesBtn" class="btn btn-danger">Clear All Selections</button>
                    <button type="submit" id="submitVoteBtn" class="btn btn-success">Submit Vote</button>
                </div>
            </form>
            <footer class="voting-footer mt-5">
                <hr>
                <p>&copy; <?php echo date('Y'); ?> Sri Lankan Election Commission. All Rights Reserved.</p>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/security.js"></script>
    <script src="../assets/js/voting.js"></script>
</body>
</html> 