<?php 
$activePage = 'candidates'; 
include 'header.php'; 
require_once __DIR__ . '/../src/models/Database.php';
$db = new DatabaseModel();
$candidates = $db->query('SELECT * FROM candidates WHERE is_active = 1')->fetchAll();
?>
<main class="container">
    <div class="main-card" id="candidates">
        <h2 class="section-title">Candidates</h2>
        <?php if (empty($candidates)): ?>
            <div class="alert alert-info text-center">No candidates have been registered yet.</div>
        <?php else: ?>
        <div class="row">
            <?php foreach ($candidates as $candidate): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card candidate-card h-100 text-center p-2">
                        <?php if (!empty($candidate['party_logo'])): ?>
                            <img src="<?php echo '../assets/images/' . htmlspecialchars($candidate['party_logo']); ?>" alt="Party Logo" style="width:40px;height:40px;object-fit:contain;margin:10px auto 0 auto;display:block;">
                        <?php endif; ?>
                        <img src="<?php echo htmlspecialchars($candidate['photo_path'] ? '../assets/images/' . $candidate['photo_path'] : '../assets/images/sri-lanka-flag.png'); ?>" class="card-img-top candidate-img mx-auto mt-2" alt="Candidate Photo" style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:2px solid var(--sl-gold);">
                        <div class="card-body">
                            <h5 class="card-title mb-1" style="color:var(--sl-maroon);font-weight:600;">
                                <?php echo htmlspecialchars($candidate['full_name']); ?>
                            </h5>
                            <div class="mb-1" style="color:var(--sl-blue);font-size:1.05em;">
                                <strong>Party:</strong> <?php echo htmlspecialchars($candidate['party']); ?>
                            </div>
                            <?php if (!empty($candidate['party_symbol'])): ?>
                                <div class="mb-1"><strong>Symbol:</strong> <?php echo htmlspecialchars($candidate['party_symbol']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($candidate['candidate_number'])): ?>
                                <div class="mb-1"><strong>Number:</strong> <?php echo htmlspecialchars($candidate['candidate_number']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($candidate['province'])): ?>
                                <div class="mb-1"><strong>Province:</strong> <?php echo htmlspecialchars($candidate['province']); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>
<?php include 'footer.php'; ?> 