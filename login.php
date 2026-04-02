<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriTrust AI | Secure Login</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .login-box {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 3rem;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
            margin: auto;
            margin-top: 5rem;
            animation: fadeInUp 0.5s ease-out;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }
        .login-input {
            width: 100%;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            background: rgba(0,0,0,0.5);
            border: 1px solid var(--border-color);
            color: #fff;
            border-radius: 10px;
            font-size: 1.1rem;
            transition: 0.2s border;
        }
        .login-input:focus {
            outline: none;
            border-color: var(--accent);
        }
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--accent), #bf4bfe);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .login-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(191, 75, 254, 0.4);
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="margin-bottom: 5px; font-size:2.5rem; background: -webkit-linear-gradient(45deg, var(--accent), #bf4bfe); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">VeriTrust AI</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Middleware Authentication Gateway</p>
        
        <input type="text" id="username" class="login-input" placeholder="Username (admin)" autocomplete="off">
        <input type="password" id="password" class="login-input" placeholder="Password (password123)">
        
        <button id="loginBtn" class="login-btn">Authenticate Session</button>
        <div id="loginError" style="color: var(--danger); margin-top: 15px; display: none;"></div>
        
        <a href="register.php" style="display:block; margin-top: 20px; color: var(--text-muted); text-decoration: none; transition: 0.2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--text-muted)'">Don't have an account? Register here.</a>
    </div>

    <script>
        document.getElementById('loginBtn').addEventListener('click', async () => {
            const user = document.getElementById('username').value;
            const pass = document.getElementById('password').value;
            const errBox = document.getElementById('loginError');
            
            errBox.style.display = 'none';

            if(!user || !pass) {
                errBox.style.display = 'block';
                errBox.textContent = 'Both fields are strictly required.';
                return;
            }

            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username: user, password: pass })
                });

                const data = await response.json();
                
                if (data.error) {
                    errBox.style.display = 'block';
                    errBox.textContent = data.error;
                } else if (data.token) {
                    // Valid credentials, save JWT to browser storage
                    localStorage.setItem('veritrust_token', data.token);
                    // Redirect through the gateway to the main application
                    window.location.href = 'index.php';
                }
            } catch(e) {
                errBox.style.display = 'block';
                errBox.textContent = 'Network Authentication Error. Did you import database/schema_phase4.sql?';
            }
        });
    </script>
</body>
</html>
