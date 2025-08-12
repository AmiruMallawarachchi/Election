<?php 
$activePage = 'home'; 
include 'header.php'; 
?>
    <main class="container">
    <div class="main-card" id="home-links">
        <h2 class="section-title">Presidential Election of Sri Lanka</h2>
        <p><strong>Expected Date:</strong> October 2024</p>
        <hr>
        <!-- BEGIN: Election Info Quick Links -->
        <div class="election-links-grid" style="display: flex; flex-wrap: wrap; gap: 24px; justify-content: center; margin: 32px 0 40px 0;">
            <a href="why-vote.php" class="election-link-card" style="flex: 1 1 220px; max-width: 260px; min-width: 200px; background: var(--sl-cream); border-radius: 18px; box-shadow: var(--sl-shadow); text-decoration: none; color: var(--sl-maroon-dark); padding: 28px 18px 22px 18px; display: flex; flex-direction: column; align-items: center; transition: transform 0.18s, box-shadow 0.18s; border: 2.5px solid var(--sl-gold);">
                <span style="font-size: 2.2rem; margin-bottom: 10px;">🗳️</span>
                <span style="font-size: 1.2rem; font-weight: bold; margin-bottom: 6px;">Why Vote</span>
                <span style="font-size: 0.98rem; color: #444; text-align: center;">Discover why your vote matters and how it shapes Sri Lanka's future.</span>
            </a>
            <a href="how-election-works.php" class="election-link-card" style="flex: 1 1 220px; max-width: 260px; min-width: 200px; background: var(--sl-cream); border-radius: 18px; box-shadow: var(--sl-shadow); text-decoration: none; color: var(--sl-maroon-dark); padding: 28px 18px 22px 18px; display: flex; flex-direction: column; align-items: center; transition: transform 0.18s, box-shadow 0.18s; border: 2.5px solid var(--sl-gold);">
                <span style="font-size: 2.2rem; margin-bottom: 10px;">📜</span>
                <span style="font-size: 1.2rem; font-weight: bold; margin-bottom: 6px;">How Election Works</span>
                <span style="font-size: 0.98rem; color: #444; text-align: center;">Learn about the election process, voting system, and key steps.</span>
            </a>
            <a href="results.php" class="election-link-card" style="flex: 1 1 220px; max-width: 260px; min-width: 200px; background: var(--sl-cream); border-radius: 18px; box-shadow: var(--sl-shadow); text-decoration: none; color: var(--sl-maroon-dark); padding: 28px 18px 22px 18px; display: flex; flex-direction: column; align-items: center; transition: transform 0.18s, box-shadow 0.18s; border: 2.5px solid var(--sl-gold);">
                <span style="font-size: 2.2rem; margin-bottom: 10px;">🏆</span>
                <span style="font-size: 1.2rem; font-weight: bold; margin-bottom: 6px;">Election Results</span>
                <span style="font-size: 0.98rem; color: #444; text-align: center;">See the latest results and statistics from the Presidential Election.</span>
            </a>
            <a href="after-election.php" class="election-link-card" style="flex: 1 1 220px; max-width: 260px; min-width: 200px; background: var(--sl-cream); border-radius: 18px; box-shadow: var(--sl-shadow); text-decoration: none; color: var(--sl-maroon-dark); padding: 28px 18px 22px 18px; display: flex; flex-direction: column; align-items: center; transition: transform 0.18s, box-shadow 0.18s; border: 2.5px solid var(--sl-gold);">
                <span style="font-size: 2.2rem; margin-bottom: 10px;">🔎</span>
                <span style="font-size: 1.2rem; font-weight: bold; margin-bottom: 6px;">After the Election</span>
                <span style="font-size: 0.98rem; color: #444; text-align: center;">Find out what happens after the election and how the new government forms.</span>
            </a>
        </div>
        <!-- END: Election Info Quick Links -->
    </div>
    <div style="height: 36px;"></div>
    <div class="main-card" id="home-body">
        <section id="why-vote">
            <h3 class="section-title">Why Voting Matters</h3>
            <p>By voting in the Presidential Election, millions of Sri Lankans participate in shaping the future of the country’s democracy.</p>
            <p>This is a unique moment when citizens collectively decide on the future of Sri Lanka. Voting is always important, whether at local, provincial, or national levels. It is an excellent opportunity to have your say on issues that matter to you.</p>
        </section>
        <section>
            <h3 class="section-title">Use Your Vote to Help Change the World You Live In</h3>
            <p>The outcome of the Presidential Election impacts every citizen. The President of Sri Lanka plays a crucial role in governance, influencing policies that affect everyone: urban and rural communities, businesses, and individuals.</p>
            <p>National policies address key priorities such as the economy, education, healthcare, infrastructure, national security, social welfare, and environmental protection. Every major issue in Sri Lanka is shaped by the leadership chosen in this election.</p>
            <p>Your vote will determine who leads the country, implements policies, and represents Sri Lanka on the global stage. These decisions will shape your daily life and the future of the nation.</p>
        </section>
        <section>
            <h3 class="section-title">Use Your Vote to Tackle National Challenges</h3>
            <p>In a world of growing complexity, Sri Lanka faces challenges that require strong and visionary leadership. Voting is your way to influence the direction of the country and ensure that these challenges are addressed effectively.</p>
        </section>
        <section>
            <h3 class="section-title">Use Your Vote to Stand for Democracy</h3>
            <p>Democracy is a collective achievement and responsibility. It begins with the people—by voting, you help shape the future of Sri Lanka. If we don’t participate, we lose the chance to influence decisions that affect our lives.</p>
            <p>The more people vote, the stronger democracy becomes. Your participation ensures that Sri Lanka’s democratic values remain vibrant and meaningful.</p>
        </section>
    </div>
    </main>

    <!-- Reviews & Queries Section -->
    <div class="container mt-5 mb-5">
        <div class="main-card" id="reviews-queries" style="border:2px solid var(--sl-gold); box-shadow: var(--sl-shadow);">
            <h2 class="section-title mb-3">Reviews & Queries</h2>
            <form method="POST" action="reviews_handler.php" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-4">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="subject" placeholder="Subject (optional)">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <textarea class="form-control" name="message" rows="3" placeholder="Type your review or question here..." required></textarea>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success">Send</button>
                    </div>
                </div>
            </form>
            <hr>
            <h4 class="mb-3">Recent Reviews & Admin Replies</h4>
            <div id="reviews-list">
                <?php
                require_once __DIR__ . '/../src/models/Database.php';
                $db = new DatabaseModel();
                $reviews = $db->query("SELECT * FROM reviews_queries ORDER BY created_at DESC LIMIT 5")->fetchAll();
                if ($reviews && count($reviews) > 0) {
                    foreach ($reviews as $r) {
                        echo '<div class="mb-3 p-3" style="background:var(--sl-cream);border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">';
                        echo '<strong>' . htmlspecialchars($r['name']) . '</strong> <span class="text-muted" style="font-size:0.9em;">(' . htmlspecialchars($r['created_at']) . ')</span><br>';
                        echo '<span>' . nl2br(htmlspecialchars($r['message'])) . '</span>';
                        if (!empty($r['reply'])) {
                            echo '<div class="mt-2 p-2" style="background:#f6f6f6;border-left:4px solid var(--sl-maroon);"><strong>Admin Reply:</strong> ' . nl2br(htmlspecialchars($r['reply'])) . '</div>';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<div class="text-muted">No reviews or queries yet. Be the first to send one!</div>';
                }
                ?>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?> 