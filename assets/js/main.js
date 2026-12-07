document.addEventListener("DOMContentLoaded", function() {
    
    const studentCollege = document.getElementById("student-college");
    const studentYear = document.getElementById("student-year");
    const searchInput = document.getElementById("search-memos");
    const memoCards = document.querySelectorAll(".memo-card");
    const memoFeed = document.getElementById("memo-feed");

    // Create the Status Banner
    const statusBanner = document.createElement("div");
    statusBanner.id = "status-banner";
    statusBanner.className = "status-banner";
    statusBanner.style.display = "none";
    memoFeed.parentNode.insertBefore(statusBanner, memoFeed);

    function filterAndSearch() {
        const college = studentCollege.value;
        const year = studentYear.value;
        const searchText = searchInput.value.toLowerCase().trim(); // .trim() removes extra spaces
        
        let isAffected = false;

        memoCards.forEach(card => {
            const cardCollege = card.getAttribute("data-college");
            const cardYear = card.getAttribute("data-year");
            
            // Grab the title text, convert to lowercase, and clean it
            const cardTitleElement = card.querySelector("h3");
            const cardTitle = cardTitleElement.textContent.toLowerCase().trim();

            // 1. Check Profile Match
            const collegeMatch = (college === "" || cardCollege === "All" || cardCollege === college);
            const yearMatch = (year === "" || cardYear === "All" || cardYear === year);

            // 2. Check Search Match
            const searchMatch = cardTitle.includes(searchText);

            // Show card ONLY if it matches both profile AND search
            if (collegeMatch && yearMatch && searchMatch) {
                card.style.display = "block"; 
                if (college !== "" && year !== "") {
                    isAffected = true; 
                }
            } else {
                card.style.display = "none"; 
            }
        });

        // Update the Banner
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

    // Trigger the function on every keypress
    studentCollege.addEventListener("change", filterAndSearch);
    studentYear.addEventListener("change", filterAndSearch);
    searchInput.addEventListener("input", filterAndSearch); 

    // Load saved profile
    if (localStorage.getItem("oremo_college")) studentCollege.value = localStorage.getItem("oremo_college");
    if (localStorage.getItem("oremo_year")) studentYear.value = localStorage.getItem("oremo_year");

    studentCollege.addEventListener("change", () => localStorage.setItem("oremo_college", studentCollege.value));
    studentYear.addEventListener("change", () => localStorage.setItem("oremo_year", studentYear.value));

    // Run once on load
    filterAndSearch();
});