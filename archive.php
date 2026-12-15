<?php
require 'config/db.php'; 

// Fetch all memos
$stmt = $pdo->query("SELECT * FROM memos ORDER BY date_uploaded DESC");
$memos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OREMO - Memo Archive</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <style>
        .checkbox-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 1rem;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #e0e0e0;
            cursor: pointer;
        }
        .checkbox-group input[type="checkbox"] {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            accent-color: #facc15; 
        }
    </style>
</head>
<body>
    <nav>
        <h1>OREMO Archive</h1>
        <a href="index.php" class="login-btn">Back to Quick Check</a>
    </nav>

    <div class="container">
        
        <!-- SEARCH BAR & CHECKBOXES -->
        <div class="filter-section">
            <h2>Search Archives</h2>
            <input type="text" id="archive-search" placeholder="Search by keyword (e.g., 'Exam', 'Seminar')..." style="margin-bottom: 1.5rem;">
            
            <h3 style="font-size: 1rem; color: #facc15; margin-bottom: 10px;">Filter by College</h3>
            <div class="checkbox-group" id="college-filters">
                <label><input type="checkbox" value="CITC" class="college-checkbox"> CITC</label>
                <label><input type="checkbox" value="CEA" class="college-checkbox"> CEA</label>
                <label><input type="checkbox" value="CSM" class="college-checkbox"> CSM</label>
                <label><input type="checkbox" value="CSTE" class="college-checkbox"> CSTE</label>
                <label><input type="checkbox" value="COT" class="college-checkbox"> COT</label>
                <label><input type="checkbox" value="COM" class="college-checkbox"> COM</label>
                <label><input type="checkbox" value="IGIS" class="college-checkbox"> IGIS</label>
                <label><input type="checkbox" value="SHS" class="college-checkbox"> SHS</label>
            </div>
        </div>

        <h2>All Memos</h2>
        
        <div id="archive-feed">
            <?php if (empty($memos)): ?>
                <p>No memos found in the archive.</p>
            <?php else: ?>
                <?php foreach ($memos as $memo): ?>
                    <div class="memo-card archive-card" data-college="<?= htmlspecialchars($memo['target_college']) ?>">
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
                        
                        <?php if (!empty($memo['file_path'])): ?>
                            <a href="uploads/<?= htmlspecialchars($memo['file_path']) ?>" target="_blank" style="display: inline-block; margin-top: 10px; color: #facc15; font-weight: bold; text-decoration: none;">
                                📄 View Attached File
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- ARCHIVE JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("archive-search");
            const checkboxes = document.querySelectorAll(".college-checkbox");
            const cards = document.querySelectorAll(".archive-card");

            function filterArchive() {
                const searchText = searchInput.value.toLowerCase();
                
                // Get all checked colleges
                const checkedColleges = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .map(cb => cb.value);

                cards.forEach(card => {
                    const cardCollege = card.getAttribute("data-college");
                    const cardTitle = card.querySelector("h3").innerText.toLowerCase();

                    // 1. Search Logic
                    const searchMatch = cardTitle.includes(searchText);

                    // 2. Checkbox Logic
                    let collegeMatch = true;
                    if (checkedColleges.length > 0) {
                        collegeMatch = checkedColleges.includes(cardCollege);
                    }

                    if (searchMatch && collegeMatch) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            }

            // Trigger on typing OR checking a box
            searchInput.addEventListener("input", filterArchive);
            checkboxes.forEach(cb => cb.addEventListener("change", filterArchive));
        });
    </script>
</body>
</html>