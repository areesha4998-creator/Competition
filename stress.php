<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriTrust AI | Stress Testing Module</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <header>
        <h1>Phase 3: Validation & Stress ⚡</h1>
        <p class="subtitle">Bulk Database Loader & API Throughput Testing Dashboard</p>
    </header>

    <div class="search-container" style="text-align: center; display: flex; gap: 20px; justify-content: center; box-shadow: none; background: transparent; padding: 0;">
        <button id="dbTestBtn" class="search-btn" style="position: relative; top: auto; right: auto; transform: none; padding: 1.5rem 3rem;">
            Inject 100,000 DB Records
        </button>
        <button id="apiTestBtn" class="search-btn" style="position: relative; top: auto; right: auto; transform: none; background: linear-gradient(45deg, #bf4bfe, #58a6ff); padding: 1.5rem 3rem;">
            Live API Latency Test
        </button>
    </div>

    <!-- Loading Spinner -->
    <div class="loader" id="loader"></div>

    <!-- Results Dashboard -->
    <div class="results-container" id="resultsContainer" style="display: block; margin-top: 4rem;">
        <div class="result-card" style="text-align: center;">
            <div class="verdict-header" style="justify-content: center; border: none; padding-bottom: 0;">
                <div class="verdict-badge" id="stressBadge">SYSTEM IDLE</div>
            </div>
            <div class="score" style="margin: 20px 0;" id="statsData">Ready for execution.</div>
            <div class="explanation" id="explanationText">Click a button above to begin the stress test module. Both modules are designed to run safely within your local XAMPP limits and Gemini Free API limits.<br><br><b>Important Note:</b> The new Edge-Case detection for <b>SATIRE</b> & <b>AMBIGUOUS</b> news is already live on the main Engine (`index.php`)!</div>
        </div>
    </div>

    <script>
        const dbTestBtn = document.getElementById('dbTestBtn');
        const apiTestBtn = document.getElementById('apiTestBtn');
        const loader = document.getElementById('loader');
        const resultsContainer = document.getElementById('resultsContainer');
        const stressBadge = document.getElementById('stressBadge');
        const statsData = document.getElementById('statsData');
        const explanationText = document.getElementById('explanationText');

        // Database Stress Test
        async function runDbTest() {
            resultsContainer.style.display = 'none';
            loader.style.display = 'block';

            try {
                const response = await fetch('api/stress_db.php', { method: 'POST' });
                const data = await response.json();
                
                loader.style.display = 'none';
                resultsContainer.style.display = 'block';
                
                if (data.error) {
                    throw new Error(data.error);
                }

                stressBadge.textContent = 'DATABASE STRESS COMPLETE';
                stressBadge.className = 'verdict-badge true';
                statsData.textContent = data.time_taken_seconds + ' Seconds Latency';
                explanationText.innerHTML = `Successfully injected <b>${data.count.toLocaleString()}</b> synthetic test records into the MySQL search history table using high-speed PDO Transactions.<br>Throughput: <b>${data.records_per_second.toLocaleString()}</b> records/sec.`;
            } catch (e) {
                loader.style.display = 'none';
                resultsContainer.style.display = 'block';
                stressBadge.textContent = 'DATABASE ERROR';
                stressBadge.className = 'verdict-badge fake';
                statsData.textContent = 'Exception Thrown';
                explanationText.innerHTML = "Check XAMPP MySQL state: " + e.message;
            }
        }

        // Live API Latency Test
        async function runApiTest() {
            resultsContainer.style.display = 'none';
            loader.style.display = 'block';

            try {
                // To avoid 15 RPM ban, doing 5 concurrent small pings
                const start = performance.now();
                const promises = [];
                for(let i=0; i<5; i++) {
                    promises.push(fetch('api/analyze.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ claim: "Global warming is accelerating" })
                    }));
                }
                
                const responses = await Promise.all(promises);
                
                // Ensure none failed
                for(let r of responses) {
                    if(!r.ok) throw new Error("One or more API latency pings failed.");
                }

                const end = performance.now();
                const latency = Math.round((end - start) / 5); // Average per ping
                
                loader.style.display = 'none';
                resultsContainer.style.display = 'block';
                
                stressBadge.textContent = 'API LATENCY COMPLETE';
                stressBadge.className = 'verdict-badge true';
                statsData.textContent = latency + 'ms Avg Latency';
                explanationText.innerHTML = `Successfully completed 5 concurrent queries to the live Google Gemini 2.5 Flash API via cURL in parallel. Handled safely without hitting Free Tier limitations.`;
            } catch (e) {
                loader.style.display = 'none';
                resultsContainer.style.display = 'block';
                stressBadge.textContent = 'API ERROR';
                stressBadge.className = 'verdict-badge fake';
                statsData.textContent = 'Rate Limit or Network Failure';
                explanationText.innerHTML = e.message;
            }
        }

        dbTestBtn.addEventListener('click', runDbTest);
        apiTestBtn.addEventListener('click', runApiTest);
    </script>
</body>
</html>
