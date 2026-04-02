// VeriTrust AI Third-Party Embeddable Widget (Phase 5)
const VeriTrust = (function() {
    let config = { theme: 'dark', apiUrl: '/api/v1/verify.php', apiKey: 'TEST_KEY_123' };

    function init(userConfig) {
        if(userConfig) Object.assign(config, userConfig);
        injectStyles();
        createWidget();
    }

    function injectStyles() {
        const style = document.createElement('style');
        style.innerHTML = `
            .vt-widget-btn {
                position: fixed;
                bottom: 30px;
                right: 30px;
                background: linear-gradient(45deg, #58a6ff, #bf4bfe);
                color: white;
                border: none;
                border-radius: 50%;
                width: 60px;
                height: 60px;
                font-size: 24px;
                cursor: pointer;
                box-shadow: 0 5px 20px rgba(88, 166, 255, 0.5);
                z-index: 999999;
                transition: transform 0.3s;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .vt-widget-btn:hover { transform: scale(1.1); }
            
            .vt-widget-panel {
                position: fixed;
                bottom: 100px;
                right: 30px;
                width: 350px;
                background: ${config.theme === 'dark' ? 'rgba(22, 27, 34, 0.95)' : '#ffffff'};
                backdrop-filter: blur(10px);
                border: 1px solid ${config.theme === 'dark' ? '#30363d' : '#e1e4e8'};
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.5);
                z-index: 999999;
                display: none;
                flex-direction: column;
                font-family: system-ui, -apple-system, sans-serif;
                overflow: hidden;
            }

            .vt-header {
                background: rgba(0,0,0,0.2);
                padding: 15px;
                font-weight: bold;
                color: ${config.theme === 'dark' ? '#fff' : '#000'};
                font-size: 16px;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .vt-body { padding: 15px; }

            .vt-input {
                width: 100%;
                padding: 10px;
                border: 1px solid #30363d;
                border-radius: 8px;
                background: ${config.theme === 'dark' ? '#0d1117' : '#f6f8fa'};
                color: ${config.theme === 'dark' ? '#fff' : '#000'};
                margin-bottom: 10px;
                box-sizing: border-box;
            }

            .vt-submit {
                width: 100%;
                padding: 10px;
                background: #58a6ff;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: bold;
            }

            .vt-result {
                margin-top: 15px;
                font-size: 14px;
                color: ${config.theme === 'dark' ? '#c9d1d9' : '#24292e'};
            }

            .vt-badge { display: inline-block; padding: 4px 8px; border-radius: 12px; font-weight: bold; font-size: 12px; margin-bottom: 5px; }
            .vt-badge.FAKE { background: #f85149; color: white; }
            .vt-badge.TRUE { background: #3fb950; color: white; }
            .vt-badge.UNVERIFIABLE { background: #d29922; color: white; }
        `;
        document.head.appendChild(style);
    }

    function createWidget() {
        const btn = document.createElement('button');
        btn.className = 'vt-widget-btn';
        btn.innerHTML = '🛡️';
        
        const panel = document.createElement('div');
        panel.className = 'vt-widget-panel';
        panel.innerHTML = `
            <div class="vt-header">VeriTrust Fact Check</div>
            <div class="vt-body">
                <textarea class="vt-input" id="vt-claim" rows="3" placeholder="Paste a claim to check..."></textarea>
                <button class="vt-submit" id="vt-submit-btn">Verify</button>
                <div class="vt-result" id="vt-result"></div>
            </div>
        `;

        document.body.appendChild(btn);
        document.body.appendChild(panel);

        btn.onclick = () => {
            panel.style.display = panel.style.display === 'flex' ? 'none' : 'flex';
        };

        const submitBtn = document.getElementById('vt-submit-btn');
        const claimInput = document.getElementById('vt-claim');
        const resultDiv = document.getElementById('vt-result');

        submitBtn.onclick = async () => {
            const claim = claimInput.value.trim();
            if(!claim) return;
            
            submitBtn.innerText = 'Checking...';
            resultDiv.innerHTML = '';
            
            try {
                // Pointing relatively based on host execution or absolute if configured
                const url = new URL(config.apiUrl, window.location.origin).href; 
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-API-Key': config.apiKey },
                    body: JSON.stringify({ claim })
                });
                
                const json = await res.json();
                
                if(json.error) {
                    resultDiv.innerHTML = `<span style="color:red">\${json.error}</span>`;
                } else {
                    const data = json.data;
                    resultDiv.innerHTML = `
                        <div class="vt-badge \${data.verdict}">\${data.verdict}</div>
                        <div>\${data.explanation}</div>
                    `;
                }
            } catch(e) {
                resultDiv.innerHTML = `<span style="color:red">API Error.</span>`;
            }
            
            submitBtn.innerText = 'Verify';
        };
    }

    return { init };
})();
