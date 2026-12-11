<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in · PrintTrack PH</title>
<link rel="icon" type="image/png" href="logo.png">
<!-- MODERN GOOGLE FONTS -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --paper:#f9fafb; --surface:#ffffff; --ink:#111827; --ink-soft:#4b5563;
        --muted:#9ca3af; --rule:#e5e7eb; --cyan:#0ea5e9;
        --magenta:#e11d48; --yellow:#f59e0b; --green:#10b981;
        --font-head: 'Outfit', sans-serif;
        --font-body: 'Inter', sans-serif;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    html, body {
        font-family:var(--font-body);
        background:var(--paper); color:var(--ink);
        min-height:100vh; font-size:15px; line-height:1.6;
        -webkit-font-smoothing:antialiased;
    }
    
    .layout { 
        display:grid; 
        grid-template-columns: 1.1fr 1fr; 
        min-height:100vh; 
    }

    /* LEFT PANEL - Hero */
    .panel-left {
        padding: 60px; 
        background: var(--ink); /* Dark theme for contrast */
        color: var(--surface);
        display:flex; flex-direction:column; justify-content:space-between;
        position: relative;
        overflow: hidden;
    }
    
    /* Decorative background shape */
    .panel-left::after {
        content: ""; position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(14,165,233,0.15) 0%, transparent 70%);
        bottom: -100px; left: -100px;
        border-radius: 50%;
        z-index: 0;
    }

    .wordmark {
        font-family: var(--font-head); font-size:20px;
        letter-spacing:0.05em; text-transform:uppercase; font-weight:800;
        position: relative; z-index: 1;
    }
    .wordmark .dot { color:var(--cyan); }
    
    .hero { max-width:420px; position: relative; z-index: 1; }
    .hero .eyebrow {
        font-size:13px; letter-spacing:0.1em; font-weight:600;
        text-transform:uppercase; color:var(--cyan); margin-bottom:20px;
    }
    .hero h1 {
        font-family: var(--font-head); font-size:52px; line-height:1.1;
        font-weight:800; letter-spacing:-0.03em; margin-bottom:24px;
    }
    .hero h1 em {
        font-style: italic; font-family: Georgia, serif; font-weight: 400; color: var(--cyan);
    }
    .hero p { font-size:16px; color:#9ca3af; line-height:1.7; max-width:340px; }
    
    .colorbar {
        display:flex; align-items:center; gap:12px;
        font-size:12px; font-weight:500; letter-spacing:0.05em; color:#9ca3af;
        position: relative; z-index: 1;
    }
    .swatches { display:inline-flex; gap:4px; }
    .swatch { width:12px; height:12px; border-radius:50%; }
    .swatch.c { background:var(--cyan); }
    .swatch.m { background:var(--magenta); }
    .swatch.y { background:var(--yellow); }
    .swatch.k { background:var(--surface); }

    /* RIGHT PANEL - Form */
    .panel-right { 
        padding:40px; 
        display:flex; align-items:center; justify-content:center; 
        background:var(--surface);
    }
    .form-wrap { width:100%; max-width:380px; }

    .brand { 
        display:block; text-align:center; text-decoration:none; margin-bottom:32px; 
    }
    /* Made logo smaller and cleaner */
    .brand img { 
        height:150px; width:auto; display:inline-block; object-fit:contain; 
    }

    .form-head { 
        margin-bottom:32px; padding-bottom:20px; 
        border-bottom:1px solid var(--rule); 
        display:flex; justify-content:space-between; align-items:baseline; 
    }
    .form-head h2 { font-family: var(--font-head); font-size:32px; font-weight:800; letter-spacing:-0.02em; }
    .form-head .step { 
        font-family: 'Courier New', monospace; font-size:13px; font-weight:600; color:var(--muted); 
    }
    
    form { display:flex; flex-direction:column; gap:24px; }
    .field { display:flex; flex-direction:column; gap:8px; }
    
    label { 
        font-family: 'Courier New', monospace;
        font-size:11px; font-weight:700; letter-spacing:0.1em; 
        text-transform:uppercase; color:var(--ink-soft); 
    }
    
    .input-wrap { position:relative; display:flex; align-items:center; }
    input {
        font-family:var(--font-body); font-size:16px; padding:14px 16px;
        border:1px solid var(--rule); border-radius:8px;
        background:var(--paper); color:var(--ink);
        transition:all 0.2s ease; width:100%; outline:none;
    }
    input::placeholder { color:var(--muted); }
    input:focus { 
        border-color:var(--ink); background:var(--surface); 
        box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.05); 
    }
    input[type="password"] { padding-right:44px; }
    
    .eye-btn {
        position:absolute; right:14px; top:50%; transform:translateY(-50%);
        background:none; border:none; padding:4px; cursor:pointer;
        color:var(--muted); display:flex; align-items:center; justify-content:center;
        transition: color 0.2s;
    }
    .eye-btn:hover { color:var(--ink); }
    .eye-btn svg { width:20px; height:20px; stroke:currentColor; fill:none; stroke-width:2; }

    .submit-btn {
        font-family:var(--font-head); font-size:16px; font-weight:700;
        padding:16px; background:var(--ink); color:var(--surface);
        border:none; border-radius:8px; cursor:pointer;
        margin-top:8px; transition:all 0.2s ease; width:100%;
        display: flex; justify-content: space-between; align-items: center;
    }
    .submit-btn span { flex-grow: 1; text-align: center; padding-left: 24px; }
    .submit-btn::after { content: "→"; font-size: 18px; transition: transform 0.2s; }
    .submit-btn:hover { background:#1f2937; }
    .submit-btn:hover::after { transform: translateX(4px); }
    .submit-btn:active { transform: translateY(1px); }

    .meta-row { 
        display:flex; justify-content:space-between; margin-top:24px; 
        font-family: 'Courier New', monospace; font-size:13px; font-weight:700; 
    }
    .meta-row a { color:var(--muted); text-decoration:none; }
    .meta-row a:hover { color:var(--ink); text-decoration:underline; }
    .meta-row .forgot { color:var(--magenta); }
    .meta-row .forgot:hover { color:var(--magenta); }

    .alert { 
        font-family: 'Courier New', monospace;
        font-size:13px; font-weight:700; padding:14px 16px; 
        border-radius:8px; margin-bottom:24px; border-left:4px solid; 
    }
    .alert.error { background:#fef2f2; color:var(--magenta); border-color:var(--magenta); }
    .alert.success { background:#f0fdf4; color:var(--green); border-color:var(--green); }

    @media (max-width:900px) {
        .layout { grid-template-columns:1fr; }
        .panel-left { padding:40px 24px; border-bottom:1px solid var(--rule); }
        .hero h1 { font-size:36px; }
        .panel-right { padding:40px 24px; }
        .brand img { height:70px; }
    }
</style>
</head>
<body>
<div class="layout">

    <section class="panel-left">
        <div class="wordmark">PrintTrack<span class="dot">.</span>PH</div>
        <div class="hero">
            <div class="eyebrow">— Est. 2026 · Small Press Inventory</div>
            <h1>Every ream<br>counted. <em>Every sale tracked.</em></h1>
            <p>An inventory and sales system built for the neighborhood print shop — paper stock, sales, and reports in one quiet ledger.</p>
        </div>
        <div class="colorbar">
            <span class="swatches">
                <span class="swatch c"></span>
                <span class="swatch m"></span>
                <span class="swatch y"></span>
                <span class="swatch k"></span>
            </span>
            CMYK · 70gsm · Short / Long / A4
        </div>
    </section>

    <section class="panel-right">
        <div class="form-wrap">
            <a class="brand" href="index.php">
                <img src="logo.png" alt="PrintTrack PH">
            </a>

            <div class="form-head">
                <h2>Log in</h2>
                <span class="step">[ 02 / 02 ]</span>
            </div>

            <div id="message"></div>

            <form id="loginForm" onsubmit="return false;">
                <div class="field">
                    <label for="username">Username or email</label>
                    <input type="text" id="username" autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password">
                        <button type="button" class="eye-btn" data-target="password" aria-label="Show password">
                            <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="button" id="submitBtn" class="submit-btn">
                    <span>Log in</span>
                </button>
            </form>

            <div class="meta-row">
                <a href="forgot.php" class="forgot">Forgot password?</a>
                <a href="register.php">Create an account →</a>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    "use strict";

    function showMessage(text, type) {
        type = type || "error";
        var box = document.getElementById("message");
        box.innerHTML = '<div class="alert ' + type + '">' + text + '</div>';
        setTimeout(function () { box.innerHTML = ""; }, 4000);
    }

    var eyeBtns = document.querySelectorAll(".eye-btn");
    for (var i = 0; i < eyeBtns.length; i++) {
        (function (btn) {
            btn.addEventListener("click", function () {
                var input = document.getElementById(btn.getAttribute("data-target"));
                var showing = input.type === "text";
                input.type = showing ? "password" : "text";
                btn.innerHTML = showing
                    ? '<svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>'
                    : '<svg viewBox="0 0 24 24"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
            });
        })(eyeBtns[i]);
    }

    // UPDATED TO CHECK DATABASE
    async function handleLogin() {
        var id = document.getElementById("username").value.trim().toLowerCase();
        var pw = document.getElementById("password").value;

        if (!id || !pw) { showMessage("PLEASE COMPLETE ALL FIELDS"); return; }

        var payload = { username: id, password: pw };

        try {
            var response = await fetch('api_login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            var result = await response.json();

            if (result.success) {
                showMessage("LOGGED IN", "success");
                setTimeout(function () { window.location.href = "dashboard.php"; }, 700);
            } else {
                showMessage(result.message, "error");
            }
        } catch (err) {
            showMessage("SERVER ERROR. IS XAMPP RUNNING?", "error");
        }
    }

    document.getElementById("submitBtn").addEventListener("click", handleLogin);
    var inputs = document.querySelectorAll("#loginForm input");
    for (var k = 0; k < inputs.length; k++) {
        inputs[k].addEventListener("keydown", function (e) {
            if (e.key === "Enter") { e.preventDefault(); handleLogin(); }
        });
    }

    var params = new URLSearchParams(window.location.search);
    if (params.get("logout"))     showMessage("LOGGED OUT", "success");
    if (params.get("registered")) showMessage("ACCOUNT CREATED — PLEASE LOG IN", "success");
})();
</script>
</body>
</html>