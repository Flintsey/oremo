document.addEventListener("DOMContentLoaded", function() {
    
    const studentCollege = document.getElementById("filter-college");
    const studentYear = document.getElementById("filter-year");
    const searchInput = document.getElementById("search-memos");
    const memoCards = document.querySelectorAll(".memo-card");
    const memoFeed = document.getElementById("memo-feed");

    // Create the Status Banner
    const statusBanner = document.createElement("div");
    statusBanner.id = "status-banner";
    statusBanner.className = "status-banner";
    statusBanner.style.display = "none";
    memoFeed.parentNode.insertBefore(statusBanner, memoFeed);

    let effectRefreshTimer;

    function memoIsInEffect(card, now) {
        if (card.dataset.active !== "1") {
            return false;
        }

        if (card.dataset.effectType === "indefinite") {
            return true;
        }

        if (card.dataset.effectType === "none") {
            return false;
        }

        if (card.dataset.effectType !== "dated") {
            return false;
        }

        const start = Date.parse(card.dataset.effectStart);
        const end = Date.parse(card.dataset.effectEnd);
        return Number.isFinite(start) && Number.isFinite(end) && now >= start && now <= end;
    }

    function scheduleEffectRefresh() {
        window.clearTimeout(effectRefreshTimer);

        const now = Date.now();
        let nextTransition = Infinity;

        memoCards.forEach(card => {
            if (card.dataset.active !== "1" || card.dataset.effectType !== "dated") {
                return;
            }

            const start = Date.parse(card.dataset.effectStart);
            const end = Date.parse(card.dataset.effectEnd);
            [start, end + 1].forEach(time => {
                if (Number.isFinite(time) && time > now) {
                    nextTransition = Math.min(nextTransition, time);
                }
            });
        });

        if (Number.isFinite(nextTransition)) {
            effectRefreshTimer = window.setTimeout(
                filterAndSearch,
                Math.min(nextTransition - now, 2147483647)
            );
        }
    }

    function filterAndSearch() {
        const college = studentCollege.value;
        const year = studentYear.value;
        const searchText = searchInput.value.toLowerCase().trim(); // .trim() removes extra spaces
        const now = Date.now();
        const profileSelected = college !== "" && college !== "All" && year !== "";
        let isAffected = false;

        memoCards.forEach(card => {
            const cardCollege = card.getAttribute("data-college");
            const cardYear = card.getAttribute("data-year");
            
            // Grab the title text, convert to lowercase, and clean it
            const cardTitleElement = card.querySelector("h3");
            const cardTitle = cardTitleElement.textContent.toLowerCase().trim();

            // 1. Check Profile Match
            const collegeMatch = (college === "" || college === "All" || cardCollege === "All" || cardCollege === college);
            const yearMatch = (year === "" || year === "All" || cardYear === "All" || cardYear === year);

            // 2. Check Search Match
            const searchMatch = cardTitle.includes(searchText);
            const profileMatch = collegeMatch && yearMatch;
            const inEffect = memoIsInEffect(card, now);
            const affected = profileSelected && profileMatch && inEffect;
            card.classList.toggle("is-affected", affected);

            if (affected) {
                isAffected = true;
            }

            // Show card ONLY if it matches both profile AND search
            if (profileMatch && searchMatch) {
                card.style.display = "block"; 
            } else {
                card.style.display = "none"; 
            }
        });

        // Update the Banner
        if (!profileSelected) {
            statusBanner.style.display = "none";
        } else {
            statusBanner.style.display = "block";
            if (isAffected) {
                statusBanner.className = "status-banner affected";
                statusBanner.innerHTML = "🚨 AFFECTED<br><span style='font-size: 0.85rem; font-weight: normal;'>You have memos that apply to your profile.</span>";
            } else {
                statusBanner.className = "status-banner not-affected";
                statusBanner.innerHTML = "✅ NOT AFFECTED<br><span style='font-size: 0.85rem; font-weight: normal;'>No current memos match your profile.</span>";
            }
        }

        scheduleEffectRefresh();
    }

    // Trigger the function on every keypress
    studentCollege.addEventListener("change", filterAndSearch);
    studentYear.addEventListener("change", filterAndSearch);
    searchInput.addEventListener("input", filterAndSearch); 
    document.addEventListener("visibilitychange", function() {
        if (!document.hidden) {
            filterAndSearch();
        }
    });

    // Run once on load
    filterAndSearch();
});