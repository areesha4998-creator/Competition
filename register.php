<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeriTrust AI | Create Account</title>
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
            border-color: #3fb950;
        }
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, #3fb950, #2ea043);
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
            box-shadow: 0 0 15px rgba(63, 185, 80, 0.4);
        }
        .link-text {
            display: block;
            margin-top: 20px;
            color: var(--text-muted);
            text-decoration: none;
            transition: 0.2s;
        }
        .link-text:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="margin-bottom: 5px; font-size:2rem; color: #fff;">Join VeriTrust AI</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Create your secure account</p>
        
        <input type="text" id="username" class="login-input" placeholder="Choose a Username" autocomplete="off">
        <input type="password" id="password" class="login-input" placeholder="Create a Password (min 6 chars)">
        
        <button id="registerBtn" class="login-btn">Register Account</button>
        <div id="registerMsg" style="margin-top: 15px; display: none; font-weight: 600;"></div>
        
        <a href="login.php" class="link-text">Already have an account? Log in here.</a>
    </div>

    <script>
        document.getElementById('registerBtn').addEventListener('click', async () => {
            const user = document.getElementById('username').value;
            const pass = document.getElementById('password').value;
            const msgBox = document.getElementById('registerMsg');
            
            msgBox.style.display = 'none';

            if(!user || !pass) {
                msgBox.style.display = 'block';
                msgBox.style.color = 'var(--danger)';
                msgBox.textContent = 'Both fields are required.';
                return;
            }

            try {
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username: user, password: pass })
                });

                const data = await response.json();
                
                msgBox.style.display = 'block';
                if (data.error) {
                    msgBox.style.color = 'var(--danger)';
                    msgBox.textContent = data.error;
                } else if (data.status === 'success') {
                    msgBox.style.color = 'var(--success)';
                    msgBox.textContent = data.message + ' Redirecting to Login...';
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                }
            } catch(e) {
                msgBox.style.display = 'block';
                msgBox.style.color = 'var(--danger)';
                msgBox.textContent = 'Network Error. Have you imported the phase 4 SQL database?';
            }
        });
    </script>
</body>
</html>
