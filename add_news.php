<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Trusted News | VeriTrust AI</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .form-container {
            width: 100%;
            max-width: 700px;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 2.5rem;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            margin-top: 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: rgba(0,0,0,0.2);
            color: #fff;
            font-size: 1rem;
            font-family: inherit;
            transition: 0.3s;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 10px rgba(88, 166, 255, 0.3);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(45deg, var(--success), #2ea043);
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(63, 185, 80, 0.4);
        }

        .sys-message {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 8px;
            display: none;
            font-weight: 600;
        }
        .sys-message.success {
            background: rgba(63, 185, 80, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }
        .sys-message.error {
            background: rgba(248, 81, 73, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">VeriTrust AI <span>PRO</span></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="add_news.php" class="active">Add Data</a></li>
            <li><a href="developer.php">API & Embeds</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><button class="logout-btn" onclick="localStorage.removeItem('veritrust_token'); window.location.href='login.php';">Logout</button></li>
        </ul>
    </nav>

    <header>
        <h1>Contribute to Knowledge Base</h1>
        <p class="subtitle">Add verified news artifacts to expand the RAG Engine's intelligence.</p>
    </header>

    <div class="form-container">
        <form id="addNewsForm">
            <div class="form-group">
                <label for="title">News Title / Headline (Required)</label>
                <input type="text" id="title" placeholder="e.g., NASA confirmed new exoplanet..." required>
            </div>
            
            <div class="form-group">
                <label for="url">Source URL (Optional)</label>
                <input type="url" id="url" placeholder="https://...">
            </div>

            <div class="form-group">
                <label for="content">Full Verified Content / Facts (Required)</label>
                <textarea id="content" placeholder="Paste the exact verified facts here. This is what the AI will use to verify against user claims..." required></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Add Verified Source</button>
        </form>

        <div id="sysMessage" class="sys-message"></div>
    </div>

    <script>
        const token = localStorage.getItem('veritrust_token');
        if (!token) window.location.href = 'login.php';

        const form = document.getElementById('addNewsForm');
        const sysMessage = document.getElementById('sysMessage');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            sysMessage.style.display = 'none';
            submitBtn.textContent = 'Uploading...';
            submitBtn.disabled = true;

            const payload = {
                title: document.getElementById('title').value,
                url: document.getElementById('url').value,
                content: document.getElementById('content').value
            };

            try {
                const response = await fetch('api/add_news.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token,
                        'X-Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                
                sysMessage.style.display = 'block';
                if (data.error) {
                    sysMessage.className = 'sys-message error';
                    sysMessage.textContent = data.error;
                } else {
                    sysMessage.className = 'sys-message success';
                    sysMessage.textContent = data.message;
                    form.reset();
                }
            } catch (err) {
                sysMessage.style.display = 'block';
                sysMessage.className = 'sys-message error';
                sysMessage.textContent = 'A network error occurred.';
            }

            submitBtn.textContent = 'Add Verified Source';
            submitBtn.disabled = false;
        });
    </script>
</body>
</html>
