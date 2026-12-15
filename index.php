<?php
// index.php
require 'config/db.php';


$stmt = $pdo->query("SELECT * FROM memos ORDER BY date_uploaded DESC");
$memos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OREMO - Student Feed</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>" defer></script>
</head>
<body>
    <nav>
        <h1>OREMO</h1>
    </nav>

    <div class="container">
        
        <!-- FILTER SECTION -->
        <div class="filter-section">
            <h2>Find Your Memos</h2>
            <div class="selector-group">
                <select id="filter-college">
                    <option value="">-- Select College --</option>
                    <option value="All">All Colleges</option>
                    <option value="CEA">College of Engineering and Architecture (CEA)</option>
                    <option value="CITC">College of Information Technology and Computing (CITC)</option>
                    <option value="CSM">College of Science and Mathematics (CSM)</option>
                    <option value="CSTE">College of Science and Technology Education (CSTE)</option>
                    <option value="COT">College of Technology (COT)</option>
                    <option value="COM">College of Medicine (COM)</option>
                    <option value="IGIS">Institute of Governance, Innovations and Sustainability (IGIS)</option>
                    <option value="SHS">Senior High School (SHS)</option>
                </select>

                <select id="filter-year">
                    <option value="">-- Select Year --</option>
                    <option value="All">All Year Levels</option>
                    <option value="Grade 11">Grade 11</option>
                    <option value="Grade 12">Grade 12</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>

                </select>
            </div>
        </div>

        <h2>Latest Memos</h2>
        
        <div class="filter-section" style="margin-top: -10px;">
            <label>Search Memos</label>
            <input type="text" id="search-memos" placeholder="Type a keyword (e.g., 'Exam', 'Class')...">
        </div>

        <div id="memo-feed">
            <?php if (empty($memos)): ?>
                <p>No memos found.</p>
            <?php else: ?>
                <?php foreach ($memos as $memo): ?>
                    <?php
                    $attachmentPath = !empty($memo['file_path']) ? basename($memo['file_path']) : '';
                    $attachmentExtension = strtolower(pathinfo($attachmentPath, PATHINFO_EXTENSION));
                    $attachmentUrl = $attachmentPath !== '' ? 'uploads/' . rawurlencode($attachmentPath) : '';
                    ?>
                    <div class="memo-card" 
                         data-college="<?= htmlspecialchars($memo['target_college']) ?>" 
                         data-year="<?= htmlspecialchars($memo['target_year']) ?>"
                         data-effect-type="<?= htmlspecialchars($memo['effect_type'] ?? 'indefinite', ENT_QUOTES, 'UTF-8') ?>"
                         data-effect-start="<?= htmlspecialchars(!empty($memo['effect_start']) ? str_replace(' ', 'T', $memo['effect_start']) : '', ENT_QUOTES, 'UTF-8') ?>"
                         data-effect-end="<?= htmlspecialchars(!empty($memo['effect_end']) ? str_replace(' ', 'T', $memo['effect_end']) : '', ENT_QUOTES, 'UTF-8') ?>"
                         data-active="<?= (int) ($memo['is_active'] ?? 1) ?>">
                        
                        <h3><?= htmlspecialchars($memo['title']) ?></h3>
                        <div class="memo-meta">
                            Posted: <?= date('M d, Y h:i A', strtotime($memo['date_uploaded'])) ?>
                        </div>
                        <div class="memo-tags">
                            <span class="tag"><?= htmlspecialchars($memo['target_college']) ?></span>
                            <span class="tag"><?= htmlspecialchars($memo['target_year']) ?></span>
                        </div>

                        <?php if (!empty(trim($memo['description'] ?? ''))): ?>
                            <p class="memo-description"><?= htmlspecialchars($memo['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>

                        <?php if ($attachmentUrl !== '' && in_array($attachmentExtension, ['jpg', 'jpeg', 'png'], true)): ?>
                            <a class="memo-image-link" href="<?= htmlspecialchars($attachmentUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                                <img class="memo-image" src="<?= htmlspecialchars($attachmentUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Attached image for <?= htmlspecialchars($memo['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            </a>
                        <?php elseif ($attachmentUrl !== ''): ?>
                            <a class="memo-file-link" href="<?= htmlspecialchars($attachmentUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                                📄 View Attached File
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div style="position: fixed; bottom: 20px; left: 20px; z-index: 1000;">
        <a href="archive.php" style="background-color: #1a2a44; color: #facc15; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.5); border: 1px solid #facc15;">
            🔍 Search Archive
        </a>
    </div>
    
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <a href="login.php" style="background-color: #2a2a35; color: #ffffff; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.5); border: 1px solid #444;">
            🔒 Admin Login
        </a>
    </div>
</body>
</html>