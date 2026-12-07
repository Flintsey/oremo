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
    <link rel="stylesheet" href="assets/css/style.css">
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
                    <div class="memo-card" 
                         data-college="<?= htmlspecialchars($memo['target_college']) ?>" 
                         data-year="<?= htmlspecialchars($memo['target_year']) ?>">
                        
                        <h3><?= htmlspecialchars($memo['title']) ?></h3>
                        <div class="memo-meta">
                            Posted: <?= date('M d, Y h:i A', strtotime($memo['date_uploaded'])) ?>
                        </div>
                        <div class="memo-tags">
                            <span class="tag"><?= htmlspecialchars($memo['target_college']) ?></span>
                            <span class="tag"><?= htmlspecialchars($memo['target_year']) ?></span>
                        </div>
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
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
            // 1. Get the elements
            const studentCollege = document.getElementById("filter-college");
            const studentYear = document.getElementById("filter-year");
            const searchInput = document.getElementById("search-memos");
            const memoCards = document.querySelectorAll(".memo-card");
            const memoFeed = document.getElementById("memo-feed");

            // 2. Create the Banner
            const statusBanner = document.createElement("div");
            statusBanner.id = "status-banner";
            statusBanner.className = "status-banner";
            statusBanner.style.display = "none";
            memoFeed.parentNode.insertBefore(statusBanner, memoFeed);

            // 3. The Filter Logic
            function filterAndSearch() {
                const college = studentCollege.value;
                const year = studentYear.value;
                const searchText = searchInput.value.toLowerCase();
                
                let isAffected = false;
                let visibleCount = 0;

                memoCards.forEach(card => {
                    const cardCollege = card.getAttribute("data-college");
                    const cardYear = card.getAttribute("data-year");
                    // Get the title text and convert to lowercase
                    const cardTitle = card.querySelector("h3").innerText.toLowerCase();

                    // Check conditions
                    const collegeMatch = (college === "" || cardCollege === "All" || cardCollege === college);
                    const yearMatch = (year === "" || cardYear === "All" || cardYear === year);
                    const searchMatch = cardTitle.includes(searchText);

                    if (collegeMatch && yearMatch && searchMatch) {
                        card.style.display = "block"; // Show
                        visibleCount++;
                        if (college !== "" && year !== "") {
                            isAffected = true; 
                        }
                    } else {
                        card.style.display = "none"; // Hide
                    }
                });

                // 4. Update Banner
                if (college === "" || year === "") {
                    statusBanner.style.display = "none";
                } else {
                    statusBanner.style.display = "block";
                    if (isAffected) {
                        statusBanner.className = "status-banner affected";
                        statusBanner.innerHTML = "🚨 AFFECTED<br><span style='font-size: 0.85rem; font-weight: normal;'>You have memos that apply to your profile.</span>";
                    } else {
                        statusBanner.className = "status-banner not-affected";
                        statusBanner.innerHTML = "✅ NOT AFFECTED<br><span style='font-size: 0.85rem; font-weight: normal;'>No memos match your profile and search.</span>";
                    }
                }
            }

            // 5. Listen for changes
            studentCollege.addEventListener("change", filterAndSearch);
            studentYear.addEventListener("change", filterAndSearch);
            searchInput.addEventListener("input", filterAndSearch); 

            // 6. Run on page load
            filterAndSearch();
        });
    </script>
</body>
</html>