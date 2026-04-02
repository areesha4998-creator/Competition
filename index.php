<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriTrust AI | Fake News Detection</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">VeriTrust AI <span>PRO</span></div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><button class="logout-btn" onclick="localStorage.removeItem('veritrust_token'); window.location.href='login.php';">Logout</button></li>
        </ul>
    </nav>

    <header>
        <h1>Fact Check Any Claim via AI</h1>
        <p class="subtitle">Powered by Gemini 2.0 & High-Speed Semantic Search Database</p>
    </header>

    <div class="search-container">
        <input type="text" id="searchInput" class="search-box" placeholder="Paste a claim or news headline to verify..." autocomplete="off">
        <button id="searchBtn" class="search-btn">Verify Now</button>
    </div>

    <!-- Loading Spinner -->
    <div class="loader" id="loader"></div>

    <!-- Results Dashboard -->
    <div class="results-container" id="resultsContainer">
        <div class="result-card">
            <div class="verdict-header">
                <div class="verdict-badge" id="verdictBadge">PENDING</div>
                <div class="score" id="scoreValue">0%</div>
            </div>
            
            <div class="explanation" id="explanationText">
                Generating analysis...
            </div>

            <div class="citations" id="citationsBox">
                <h3>Verified Sources:</h3>
                <ul id="citationsList">
                    <!-- Links will go here -->
                </ul>
            </div>
        </div>
    </div>

    <script>
        // PHASE 4: Local JWT Authentication Enforcement
        const token = localStorage.getItem('veritrust_token');
        if (!token) {
            window.location.href = 'login.php'; // Unauthorized user bounced entirely
        }

        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');
        const loader = document.getElementById('loader');
        const resultsContainer = document.getElementById('resultsContainer');
        
        // Output Elements
        const verdictBadge = document.getElementById('verdictBadge');
        const scoreValue = document.getElementById('scoreValue');
        const explanationText = document.getElementById('explanationText');
        const citationsList = document.getElementById('citationsList');

        async function verifyClaim() {
            const claim = searchInput.value.trim();
            if (!claim) return;

            // UI State change
            resultsContainer.style.display = 'none';
            loader.style.display = 'block';

            try {
                // Pointing to our PHP backend API, now passing the Auth Bearer token
                const response = await fetch('api/analyze.php', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'X-Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify({ claim: claim })
                });

                const data = await response.json();
                loader.style.display = 'none';

                if (data.error) {
                    alert(data.error);
                    return;
                }

                // Populate UI
                resultsContainer.style.display = 'block';
                
                // Set Badge Style
                const safeVerdict = data.verdict ? data.verdict : 'UNVERIFIABLE';
                verdictBadge.textContent = safeVerdict;
                verdictBadge.className = 'verdict-badge ' + safeVerdict.toLowerCase();
                
                // Set Score
                scoreValue.textContent = (data.confidence_score || 0) + '% Confidence';
                
                // Set Explanation
                explanationText.textContent = data.explanation || "No explanation provided.";

                // Set Citations
                citationsList.innerHTML = '';
                if (data.citations && Array.isArray(data.citations) && data.citations.length > 0) {
                    data.citations.forEach(url => {
                        const li = document.createElement('li');
                        li.innerHTML = `<a href="${url}" target="_blank">${url}</a>`;
                        citationsList.appendChild(li);
                    });
                } else {
                    citationsList.innerHTML = '<li>No specific external links cited.</li>';
                }

            } catch (error) {
                loader.style.display = 'none';
                alert("A system error occurred. Please ensure you have run the schema.sql and added your API key. " + error.message);
            }
        }

        searchBtn.addEventListener('click', verifyClaim);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') verifyClaim();
        });
    </script>
</body>
</html>
