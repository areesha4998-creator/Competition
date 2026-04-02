<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer API & Widgets | Phase 5</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .dev-container {
            width: 100%;
            max-width: 900px;
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .dev-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 2.5rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            margin-bottom: 2rem;
            text-align: left;
        }

        .dev-card h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #fff;
        }

        .dev-card p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            color: var(--text-main);
        }

        .code-block {
            background: rgba(0,0,0,0.4);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            font-family: monospace;
            color: #a5d6ff;
            overflow-x: auto;
            margin-bottom: 1.5rem;
        }

        .badge {
            background: rgba(88, 166, 255, 0.2);
            color: var(--accent);
            padding: 0.2rem 0.5rem;
            border-radius: 5px;
            font-weight: 800;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">VeriTrust AI <span>PRO</span></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="developer.php" class="active">API & Embeds</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><button class="logout-btn" onclick="localStorage.removeItem('veritrust_token'); window.location.href='login.php';">Logout</button></li>
        </ul>
    </nav>

    <header>
        <h1>Third-Party Ecosystem</h1>
        <p class="subtitle">Integrate VeriTrust Fact Checking into your apps and websites (Phase 5)</p>
    </header>

    <div class="dev-container">
        
        <!-- API Section -->
        <div class="dev-card">
            <span class="badge">REST API (v1)</span>
            <h2>Developer API</h2>
            <p>Integrate our high-speed RAG-powered Fake News Detection directly into your backend workflow. Perfect for social media plugins, content moderation, or automated publishing networks.</p>
            
            <p><strong>Endpoint:</strong> <code>POST /api/v1/verify.php</code></p>
            <div class="code-block">
fetch('https://yourdomain.com/api/v1/verify.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-API-Key': 'YOUR_DEVELOPER_KEY'
    },
    body: JSON.stringify({ claim: "The moon is made of cheese" })
})
.then(res => res.json())
.then(data => console.log(data));
            </div>
            <p><em>*Note: For testing locally, X-API-Key is currently set to 'TEST_KEY_123'.</em></p>
        </div>

        <!-- Widget Section -->
        <div class="dev-card">
            <span class="badge">JS WIDGET</span>
            <h2>Embeddable Trust Checker</h2>
            <p>Add a floating fact-checking button to your WordPress blog, news site, or forum using our simple JavaScript snippet. No backend coding required.</p>
            
            <p><strong>Copy & Paste this tag before your closing <code>&lt;/body&gt;</code>:</strong></p>
            <div class="code-block">
&lt;script src="https://yourdomain.com/public/widget.js"&gt;&lt;/script&gt;
&lt;script&gt;
    VeriTrust.init({ theme: 'dark' });
&lt;/script&gt;
            </div>
            <p>Try it out! The widget is actually active on this very page (check the bottom right corner).</p>
        </div>

    </div>

    <!-- Initialize Widget for Demo -->
    <script src="public/widget.js"></script>
    <script>
        VeriTrust.init({ theme: 'dark' });
    </script>
</body>
</html>
