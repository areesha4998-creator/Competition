<?php
// basic session check just in case, but rely on JS locally
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | VeriTrust AI</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .about-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 3rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            max-width: 800px;
            text-align: left;
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }
        .about-card h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            color: #fff;
            text-align: center;
        }
        .about-card p {
            font-size: 1.2rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            color: var(--text-main);
        }
        .about-card .highlight {
            color: var(--accent);
            font-weight: 600;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">VeriTrust AI <span>PRO</span></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php" class="active">About Us</a></li>
            <li><button class="logout-btn" onclick="localStorage.removeItem('veritrust_token'); window.location.href='login.php';">Logout</button></li>
        </ul>
    </nav>

    <header>
        <h1>About VeriTrust AI</h1>
        <p class="subtitle">Ensuring truth in the age of misinformation</p>
    </header>

    <div class="about-card">
        <h2>Our Mission</h2>
        <p>In today's fast-paced digital world, separating fact from fiction is harder than ever. <span class="highlight">VeriTrust AI</span> was built to tackle the spread of fake news using cutting-edge Generative AI and advanced semantic search technologies.</p>
        <p>We leverage <span class="highlight">Google's Gemini AI API</span> alongside a localized Retrieval-Augmented Generation (RAG) engine. This means our verdicts are strictly based on our internal, rigorously vetted database of trusted facts—ensuring you don't get AI hallucinations, but hard, verifiable truth.</p>
        <p>Whether you're cross-referencing news headlines, checking viral social media claims, or researching political statements, VeriTrust AI delivers high-confidence credibility scores and verifiable citations at lightning speed.</p>
    </div>

    <script>
        const token = localStorage.getItem('veritrust_token');
        if (!token) {
            window.location.href = 'login.php';
        }
    </script>
</body>
</html>
