<?php
require_once __DIR__ . '/../../src/middleware/CSRF.php';
$csrf = new CSRF();
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['csrf_token'])) {
    $csrf_token = $csrf->generateToken();
} else {
    $csrf_token = $_SESSION['csrf_token'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Presidential Election</title>
    <link rel="icon" href="../../assets/images/sri-lanka-flag.jpg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/sri-lanka-theme.css">
    <style>
        .emblem { width: 80px; height: auto; margin-bottom: 8px; }
        .dashboard-section { background: var(--sl-card); border-radius: 18px; box-shadow: var(--sl-shadow); padding: 40px 32px 32px 32px; max-width: 1100px; margin: 40px auto; }
        .tab-content { margin-top: 32px; }
        .action-btn { min-width: 90px; }
    </style>
</head>
<body>
    <div class="flag-bar"></div>
    <header class="secure-header text-center py-4 mb-3">
        <img src="../../assets/images/election-logo.jpg" alt="Sri Lanka Emblem" class="emblem">
        <h1 class="mb-1">Democratic Socialist Republic of Sri Lanka</h1>
        <h2 class="mb-0">Presidential Election - Admin Dashboard</h2>
    </header>
    <main>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success text-center">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger text-center">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <section class="dashboard-section">
            <ul class="nav nav-tabs" id="adminTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="gn-tab" data-bs-toggle="tab" data-bs-target="#gn" type="button" role="tab">Manage GN Officers</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="candidates-tab" data-bs-toggle="tab" data-bs-target="#candidates" type="button" role="tab">Manage Candidates</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="launch-tab" data-bs-toggle="tab" data-bs-target="#launch" type="button" role="tab">Launch Elections</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">Reviews & Queries</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="results-tab" data-bs-toggle="tab" data-bs-target="#results" type="button" role="tab">Results</button>
                </li>
                <li class="nav-item ms-auto" role="presentation">
                    <a href="../../public/login.php" class="btn btn-danger">Logout</a>
                </li>
            </ul>
            <div class="tab-content" id="adminTabContent">
                <!-- Manage GN Officers Tab -->
                <div class="tab-pane fade show active" id="gn" role="tabpanel">
                    <h4 class="mb-3">Manage GN Officers</h4>
                    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addOfficerModal">Add Officer</button>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>NIC</th>
                                <th>Division</th>
                                <th>District</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once __DIR__ . '/../../src/models/Officer.php';
                            $officers = Officer::getAll();
                            foreach ($officers as $officer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($officer['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($officer['nic']); ?></td>
                                <td><?php echo htmlspecialchars($officer['division']); ?></td>
                                <td><?php echo htmlspecialchars($officer['district']); ?></td>
                                <td><?php echo htmlspecialchars($officer['email']); ?></td>
                                <td><?php echo htmlspecialchars($officer['phone']); ?></td>
                                <td><?php echo $officer['is_active'] ? 'Active' : 'Inactive'; ?></td>
                                <td>
                                    <a href="edit_officer.php?id=<?php echo $officer['officer_id']; ?>" class="btn btn-warning me-2">Edit</a>
                                    <form method="POST" action="../../src/controllers/AdminController.php" style="display:inline;" onsubmit="return confirm('Delete this officer? This cannot be undone.')">
                                        <input type="hidden" name="action" value="delete_officer">
                                        <input type="hidden" name="officer_id" value="<?php echo $officer['officer_id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <button type="submit" class="btn btn-danger btn-sm action-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Manage Candidates Tab -->
                <div class="tab-pane fade" id="candidates" role="tabpanel">
                    <h4 class="mb-3">Manage Candidates</h4>
                    <a href="add_candidate.php" class="btn btn-success mb-3">Add Candidate</a>
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>NIC</th>
                                <th>Party</th>
                                <th>Symbol</th>
                                <th>Number</th>
                                <th>Province</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once __DIR__ . '/../../src/models/Candidate.php';
                            $candidates = Candidate::getAll();
                            foreach ($candidates as $candidate): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($candidate['candidate_id']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['nic']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['party']); ?></td>
                                <td><?php echo htmlspecialchars($candidate['party_symbol'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($candidate['candidate_number'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($candidate['province']); ?></td>
                                <td><?php echo $candidate['is_active'] ? 'Active' : 'Inactive'; ?></td>
                                <td>
                                    <a href="edit_candidate.php?id=<?php echo $candidate['candidate_id']; ?>" class="btn btn-warning me-2">Edit</a>
                                    <form method="POST" action="../../src/controllers/CandidateController.php" style="display:inline;" onsubmit="return confirm('Delete this candidate? This cannot be undone.')">
                                        <input type="hidden" name="action" value="delete_candidate">
                                        <input type="hidden" name="candidate_id" value="<?php echo $candidate['candidate_id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <button type="submit" class="btn btn-danger btn-sm action-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- Launch Elections Tab -->
                <div class="tab-pane fade" id="launch" role="tabpanel">
                    <h4 class="mb-3">Launch Elections</h4>
                    <form class="row g-3 mb-4" method="POST" action="../../src/controllers/AdminController.php">
                        <input type="hidden" name="action" value="launch_election">
                        <input type="hidden" name="election_name" value="Presidential Election">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <div class="col-md-4">
                            <label for="votingStart" class="form-label">Voting Start</label>
                            <input type="datetime-local" class="form-control" id="votingStart" name="start_date" required>
                        </div>
                        <div class="col-md-4">
                            <label for="votingEnd" class="form-label">Voting End</label>
                            <input type="datetime-local" class="form-control" id="votingEnd" name="end_date" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-success action-btn">Launch Voting</button>
                        </div>
                    </form>
                    <h5 class="mt-4">Election History</h5>
                    <?php
                    require_once __DIR__ . '/../../src/models/Database.php';
                    $db = new DatabaseModel();
                    $history = $db->query("SELECT * FROM election_config ORDER BY start_date DESC")->fetchAll();
                    if ($history && count($history) > 0) {
                        echo '<table class="table table-bordered table-striped mt-3">';
                        echo '<thead class="table-dark"><tr>';
                        echo '<th>Name</th><th>Start</th><th>End</th><th>Status</th><th>Results</th><th>Actions</th>';
                        echo '</tr></thead><tbody>';
                        foreach ($history as $e) {
                            $now = new DateTime('now');
                            $start = new DateTime($e['start_date']);
                            $end = new DateTime($e['end_date']);
                            if ($now < $start) {
                                $status = 'Not Started';
                                $countdown = '<span class="badge bg-info">Starts in <span class="countdown" data-time="' . $start->format('Y-m-d H:i:s') . '"></span></span>';
                            } elseif ($now >= $start && $now <= $end) {
                                $status = 'Voting Open';
                                $countdown = '<span class="badge bg-success">Ends in <span class="countdown" data-time="' . $end->format('Y-m-d H:i:s') . '"></span></span>';
                            } else {
                                $status = 'Voting Closed';
                                $countdown = '<span class="badge bg-secondary">Voting Closed</span>';
                            }
                            $resultsStatus = $e['results_published'] ? 'Published' : 'Not Published';
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($e['election_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($e['start_date']) . '</td>';
                            echo '<td>' . htmlspecialchars($e['end_date']) . '</td>';
                            echo '<td>' . $status . '<br>' . $countdown . '</td>';
                            echo '<td>' . $resultsStatus . '</td>';
                            echo '<td>';
                            if ($now > $end) {
                                echo '<a href="../../public/results.php?election_id=' . $e['config_id'] . '" class="btn btn-primary btn-sm me-1">View Results</a>';
                            }
                            // Always show Delete button for any election
                            echo '<form method="POST" action="../../src/controllers/AdminController.php" style="display:inline;" onsubmit="return confirm(\'Delete this election? This cannot be undone.\')">';
                            echo '<input type="hidden" name="action" value="delete_election">';
                            echo '<input type="hidden" name="election_id" value="' . $e['config_id'] . '">';
                            echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrf_token) . '">';
                            echo '<button type="submit" class="btn btn-danger btn-sm">Delete</button>';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<div class="alert alert-secondary">No election history found.</div>';
                    }
                    ?>
                    <!-- Inserted Results Table for Most Recent Election -->
                    <?php
                    $latestElection = $db->query("SELECT * FROM election_config ORDER BY end_date DESC LIMIT 1")->fetch();
                    if ($latestElection && strtotime($latestElection['end_date']) < time()) {
                        require_once __DIR__ . '/../../src/models/Candidate.php';
                        $candidates = Candidate::getAll();
                        $votes = $db->query("SELECT * FROM votes WHERE is_valid = 1")->fetchAll();
                        $first = $second = $third = [];
                        foreach ($candidates as $c) {
                            $first[$c['candidate_id']] = 0;
                            $second[$c['candidate_id']] = 0;
                            $third[$c['candidate_id']] = 0;
                        }
                        foreach ($votes as $v) {
                            if (isset($first[$v['first_preference']])) $first[$v['first_preference']]++;
                            if (isset($second[$v['second_preference']])) $second[$v['second_preference']]++;
                            if (isset($third[$v['third_preference']])) $third[$v['third_preference']]++;
                        }
                        echo '<h4 class="mt-4">Live Vote Counts (Most Recent Election)</h4>';
                        echo '<table class="table table-bordered"><thead><tr><th>Candidate</th><th>1st Pref</th><th>2nd Pref</th><th>3rd Pref</th></tr></thead><tbody>';
                        foreach ($candidates as $c) {
                            echo '<tr><td>' . htmlspecialchars($c['full_name']) . '</td><td>' . $first[$c['candidate_id']] . '</td><td>' . $second[$c['candidate_id']] . '</td><td>' . $third[$c['candidate_id']] . '</td></tr>';
                        }
                        echo '</tbody></table>';
                    }
                    ?>
                </div>
                <!-- Reviews & Queries Tab -->
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <h4 class="mb-3">Reviews & Queries</h4>
                    <?php
                    require_once __DIR__ . '/../../src/models/Database.php';
                    $db = new DatabaseModel();
                    $reviews = $db->query("SELECT * FROM reviews_queries ORDER BY created_at DESC")->fetchAll();
                    if ($reviews && count($reviews) > 0) {
                        echo '<table class="table table-bordered table-striped">';
                        echo '<thead class="table-dark"><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Reply</th><th>Actions</th></tr></thead><tbody>';
                        foreach ($reviews as $r) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($r['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($r['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($r['subject']) . '</td>';
                            echo '<td>' . nl2br(htmlspecialchars($r['message'])) . '</td>';
                            echo '<td>';
                            if (!empty($r['reply'])) {
                                echo '<div class="p-2 bg-light">' . nl2br(htmlspecialchars($r['reply'])) . '<br><span class="text-muted" style="font-size:0.9em;">(' . htmlspecialchars($r['replied_at']) . ')</span></div>';
                            } else {
                                echo '<span class="text-muted">No reply yet</span>';
                            }
                            echo '</td>';
                            echo '<td>';
                            if (empty($r['reply'])) {
                                echo '<form method="POST" action="reply_review.php" style="min-width:180px;">';
                                echo '<input type="hidden" name="id" value="' . $r['id'] . '">';
                                echo '<textarea name="reply" class="form-control mb-2" rows="2" placeholder="Type reply..." required></textarea>';
                                echo '<button type="submit" class="btn btn-primary btn-sm">Send Reply</button>';
                                echo '</form>';
                            } else {
                                echo '<span class="badge bg-success">Replied</span>';
                            }
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<div class="alert alert-secondary">No reviews or queries found.</div>';
                    }
                    ?>
                </div>
                <!-- Results Tab -->
                <div class="tab-pane fade" id="results" role="tabpanel">
                    <h4 class="mb-3">Election Results</h4>
                    <div id="resultsSection">
                        <table class="table table-bordered table-striped mt-3">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Status</th>
                                    <th>Results</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            require_once __DIR__ . '/../../src/models/Database.php';
                            $db = new DatabaseModel();
                            $history = $db->query("SELECT * FROM election_config ORDER BY start_date DESC")->fetchAll();
                            $now = new DateTime('now');
                            if ($history && count($history) > 0) {
                                foreach ($history as $e) {
                                    $end = new DateTime($e['end_date']);
                                    if ($now > $end) {
                                        $status = 'Voting Closed';
                                        $resultsStatus = $e['results_published'] ? 'Published' : 'Not Published';
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($e['election_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($e['start_date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($e['end_date']) . '</td>';
                                        echo '<td>' . $status . '</td>';
                                        echo '<td>' . $resultsStatus . '</td>';
                                        echo '<td>';
                                        echo '<a href="../../public/results.php?election_id=' . $e['config_id'] . '" class="btn btn-primary btn-sm me-1">View Results</a>';
                                        if (!$e['results_published']) {
                                            echo '<form method="POST" action="../../src/controllers/AdminController.php" style="display:inline;" onsubmit="return confirm(\'Publish results to home page?\')">';
                                            echo '<input type="hidden" name="action" value="publish_results">';
                                            echo '<input type="hidden" name="election_id" value="' . $e['config_id'] . '">';
                                            echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($csrf_token) . '">';
                                            echo '<button type="submit" class="btn btn-warning btn-sm">Publish to Home Page</button>';
                                            echo '</form>';
                                        } else {
                                            echo '<span class="badge bg-success">Published</span>';
                                        }
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                }
                            } else {
                                echo '<tr><td colspan="6">No completed elections found.</td></tr>';
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="secure-footer mt-5 py-3">
        <img src="../../assets/images/election-logo.jpg" alt="Election Logo" class="logo mb-2">
        <div>© 2025 Democratic Socialist Republic of Sri Lanka - Presidential Election. All Rights Reserved.</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart.js Results Example
        const ctx = document.getElementById('resultsChart').getContext('2d');
        const resultsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Candidate 1', 'Candidate 2', 'Candidate 3'],
                datasets: [{
                    label: 'Votes',
                    data: [120, 90, 60],
                    backgroundColor: [
                        'rgba(141, 21, 58, 0.8)',
                        'rgba(0, 106, 78, 0.8)',
                        'rgba(255, 128, 0, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Election Results (Sample)' }
                }
            }
        });
    </script>
    <script>
        function updateCountdowns() {
            document.querySelectorAll('.countdown').forEach(function(el) {
                var target = new Date(el.getAttribute('data-time').replace(' ', 'T'));
                var now = new Date();
                var diff = Math.floor((target - now) / 1000);
                if (diff > 0) {
                    var d = Math.floor(diff / 86400);
                    var h = Math.floor((diff % 86400) / 3600);
                    var m = Math.floor((diff % 3600) / 60);
                    var s = diff % 60;
                    el.textContent = (d > 0 ? d + 'd ' : '') + (h > 0 ? h + 'h ' : '') + (m > 0 ? m + 'm ' : '') + s + 's';
                } else {
                    el.textContent = '0s';
                }
            });
        }
        setInterval(updateCountdowns, 1000);
        updateCountdowns();
    </script>
</body>
</html> 