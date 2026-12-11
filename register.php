<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register · PrintTrack PH</title>
<link rel="icon" type="image/png" href="logo.png">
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
        height: 100vh; width: 100vw; overflow: hidden; 
        font-size:14px;
        -webkit-font-smoothing:antialiased;
    }
    
    .layout { 
        display:grid; 
        grid-template-columns: 1fr 1fr; 
        height: 100vh; 
    }

    /* LEFT PANEL - DARK THEME */
    .panel-left {
        padding: 40px 50px; 
        background: var(--ink); 
        color: var(--surface);
        display:flex; flex-direction:column; justify-content:space-between;
        position: relative;
        overflow: hidden;
    }
    
    .panel-left::after {
        content: ""; position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(14,165,233,0.15) 0%, transparent 70%);
        bottom: -100px; left: -100px;
        border-radius: 50%;
        z-index: 0;
    }

    .wordmark {
        font-family: var(--font-head); font-size:18px;
        letter-spacing:0.05em; text-transform:uppercase; font-weight:800;
        position: relative; z-index: 1;
    }
    .wordmark .dot { color:var(--cyan); }
    
    .hero { max-width:400px; position: relative; z-index: 1; }
    .hero .eyebrow {
        font-size:11px; letter-spacing:0.1em; font-weight:600;
        text-transform:uppercase; color:var(--cyan); margin-bottom:12px;
    }
    .hero h1 {
        font-family: var(--font-head); font-size:36px; line-height:1.1; 
        font-weight:800; letter-spacing:-0.03em; margin-bottom:16px;
    }
    .hero h1 em {
        font-style: italic; font-family: Georgia, serif; font-weight: 400; color: var(--cyan);
    }
    .hero p { font-size:14px; color:#9ca3af; line-height:1.6; max-width:320px; }
    
    .colorbar {
        display:flex; align-items:center; gap:12px;
        font-size:11px; font-weight:500; letter-spacing:0.05em; color:#9ca3af;
        position: relative; z-index: 1;
    }
    .swatches { display:inline-flex; gap:4px; }
    .swatch { width:10px; height:10px; border-radius:50%; }
    .swatch.c { background:var(--cyan); }
    .swatch.m { background:var(--magenta); }
    .swatch.y { background:var(--yellow); }
    .swatch.k { background:var(--surface); }

    /* RIGHT PANEL - FORM */
    .panel-right { 
        padding: 20px 40px; 
        display:flex; align-items:center; justify-content:center; 
        background:var(--surface);
        height: 100vh; 
        overflow-y: auto; 
    }
    .form-wrap { 
        width:100%; max-width:400px; 
    }

    /* BIG LOGO */
    .brand { display:block; text-align:center; text-decoration:none; margin-bottom:20px; }
    .brand img { height:120px; width:auto; display:inline-block; object-fit:contain; }

    .form-head { 
        margin-bottom:16px; padding-bottom:10px; 
        border-bottom:1px solid var(--rule); 
        display:flex; justify-content:space-between; align-items:baseline; 
    }
    .form-head h2 { font-family: var(--font-head); font-size:24px; font-weight:800; letter-spacing:-0.02em; }
    .form-head .step { font-family: 'Courier New', monospace; font-size:12px; font-weight:600; color:var(--muted); }
    
    form { display:flex; flex-direction:column; gap:12px; } 
    
    .field-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .field-row-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px; }
    .field { display:flex; flex-direction:column; gap:4px; }
    
    label { 
        font-size:11px; font-weight:600; letter-spacing:0.02em; 
        color:var(--ink-soft); 
    }
    
    .input-wrap { position:relative; display:flex; align-items:center; }
    
    input, select {
        font-family:var(--font-body); font-size:14px; padding:10px 12px;
        border:1px solid var(--rule); border-radius:6px;
        background:var(--paper); color:var(--ink);
        transition:all 0.2s ease; width:100%; outline:none;
    }
    select {
        cursor:pointer;
        -webkit-appearance:none; -moz-appearance:none; appearance:none;
        background-image:
            linear-gradient(45deg, transparent 50%, var(--ink-soft) 50%),
            linear-gradient(135deg, var(--ink-soft) 50%, transparent 50%);
        background-position: calc(100% - 14px) 50%, calc(100% - 9px) 50%;
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        padding-right:30px;
    }
    input::placeholder { color:var(--muted); }
    input:focus, select:focus { 
        border-color:var(--ink); background:var(--surface); 
        box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.05); 
    }
    input[type="password"] { padding-right:36px; }
    
    .eye-btn {
        position:absolute; right:10px; top:50%; transform:translateY(-50%);
        background:none; border:none; padding:2px; cursor:pointer;
        color:var(--muted); display:flex; align-items:center; justify-content:center;
    }
    .eye-btn:hover { color:var(--ink); }
    .eye-btn svg { width:16px; height:16px; stroke:currentColor; fill:none; stroke-width:2; }

    .strength { height:3px; background:var(--rule); border-radius:2px; margin-top:4px; overflow:hidden; }
    .strength-fill { height:100%; width:0%; background:var(--rule); transition:all 0.3s ease; }
    .strength-fill.weak { background: var(--magenta); }
    .strength-fill.fair { background: var(--yellow); }
    .strength-fill.good { background: var(--cyan); }
    .strength-fill.strong { background: var(--green); }
    .strength-label { font-size:10px; font-weight:600; text-transform:uppercase; color:var(--muted); margin-top:2px; height:12px; }

    .terms-box { display: flex; align-items: flex-start; gap: 8px; margin-top: 4px; margin-bottom: 4px;}
    .terms-box input[type="checkbox"] {
        width: 14px; height: 14px; margin-top: 2px; cursor: pointer;
        accent-color: var(--ink); border-radius: 4px; border: 1px solid var(--rule);
    }
    .terms-box label { font-size: 11px; color: var(--ink-soft); cursor: pointer; line-height: 1.3; }
    .terms-box a { color: var(--cyan); text-decoration: none; font-weight: 600; cursor: pointer; }
    .terms-box a:hover { text-decoration: underline; }

    .submit-btn {
        font-family:var(--font-head); font-size:15px; font-weight:700;
        padding:12px; background:var(--ink); color:var(--surface);
        border:none; border-radius:6px; cursor:pointer;
        margin-top:4px; transition:all 0.2s ease; width:100%;
        display: flex; justify-content: space-between; align-items: center;
    }
    .submit-btn span { flex-grow: 1; text-align: center; padding-left: 20px; }
    .submit-btn::after { content: "→"; font-size: 16px; transition: transform 0.2s; }
    .submit-btn:hover { background:#1f2937; }
    .submit-btn:hover::after { transform: translateX(4px); }

    .meta-row { 
        display:flex; justify-content:center; margin-top:16px; 
        font-family: 'Courier New', monospace; font-size:12px; font-weight:700; 
    }
    .meta-row a { color:var(--muted); text-decoration:none; }
    .meta-row a:hover { color:var(--ink); text-decoration:underline; }

    .alert { 
        font-family: 'Courier New', monospace; font-size:12px; font-weight:700; 
        padding:10px 12px; border-radius:6px; margin-bottom:12px; border-left:4px solid; 
    }
    .alert.error { background:#fef2f2; color:var(--magenta); border-color:var(--magenta); }
    .alert.success { background:#f0fdf4; color:var(--green); border-color:var(--green); }

    /* --- MODAL STYLES --- */
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(17, 24, 39, 0.6); 
        display: flex; align-items: center; justify-content: center;
        z-index: 9999; opacity: 0; pointer-events: none; transition: opacity 0.2s ease;
    }
    .modal-overlay.active { opacity: 1; pointer-events: auto; }
    
    .modal-content {
        background: var(--surface); border-radius: 12px;
        width: 90%; max-width: 500px; max-height: 80vh;
        display: flex; flex-direction: column;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transform: translateY(20px); transition: transform 0.2s ease;
    }
    .modal-overlay.active .modal-content { transform: translateY(0); }
    
    .modal-header {
        padding: 20px 24px; border-bottom: 1px solid var(--rule);
        display: flex; justify-content: space-between; align-items: center;
    }
    .modal-header h3 { font-family: var(--font-head); font-size: 20px; font-weight: 800; }
    .modal-close {
        background: none; border: none; font-size: 24px; color: var(--muted);
        cursor: pointer; transition: color 0.2s;
    }
    .modal-close:hover { color: var(--ink); }
    
    .modal-body {
        padding: 24px; overflow-y: auto; font-size: 14px; color: var(--ink-soft); line-height: 1.6;
    }
    .modal-body h4 { color: var(--ink); font-size: 15px; margin-top: 16px; margin-bottom: 8px; }
    .modal-body p { margin-bottom: 12px; }
    
    .modal-footer { padding: 16px 24px; border-top: 1px solid var(--rule); text-align: right; }
    .modal-btn {
        font-family: var(--font-body); font-size: 14px; font-weight: 600;
        background: var(--ink); color: var(--surface); padding: 8px 16px;
        border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s;
    }
    .modal-btn:hover { background: var(--cyan); }

    @media (max-width:900px) {
        html, body { height: auto; overflow: auto; } 
        .layout { grid-template-columns:1fr; height:auto; }
        .panel-left { padding:30px 24px; }
        .hero h1 { font-size:32px; }
        .panel-right { padding:30px 24px; height: auto; overflow: visible; }
        .field-row, .field-row-3 { grid-template-columns:1fr; }
        .brand img { height:80px; }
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
                <h2>Create account</h2>
                <span class="step">[ 01 / 02 ]</span>
            </div>

            <div id="message"></div>

            <form id="registerForm" onsubmit="return false;">

                <div class="field-row-3">
                    <div class="field">
                        <label for="firstname">First Name</label>
                        <input type="text" id="firstname" autofocus>
                    </div>
                    <div class="field">
                        <label for="middlename">Middle Name</label>
                        <input type="text" id="middlename">
                    </div>
                    <div class="field">
                        <label for="lastname">Last Name</label>
                        <input type="text" id="lastname">
                    </div>
                </div>

                <div class="field">
                    <label for="shopname">Shop name</label>
                    <input type="text" id="shopname" placeholder="e.g. QuickPrint Express">
                </div>
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username">
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email">
                </div>
                
                <div class="field-row">
                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" maxlength="11" placeholder="09XXXXXXXXX">
                    </div>
                    <div class="field">
                        <label for="role">Role</label>
                        <select id="role">
                            <option value="Owner">Owner</option>
                            <option value="Staff">Staff</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" placeholder="At least 6 characters">
                        <button type="button" class="eye-btn" data-target="password" aria-label="Show password">
                            <svg viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    <div class="strength"><div class="strength-fill" id="strengthFill"></div></div>
                    <div class="strength-label" id="strengthLabel"></div>
                </div>

                <div class="field">
                    <label for="confirm">Confirm password</label>
                    <div class="input-wrap">
                        <input type="password" id="confirm" placeholder="Re-enter password">
                        <button type="button" class="eye-btn" data-target="confirm" aria-label="Show password">
                            <svg viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="terms-box">
                    <input type="checkbox" id="termsCheck">
                    <label for="termsCheck">
                        I agree to the <a onclick="openModal('terms')">Terms and Conditions</a> 
                        and <a onclick="openModal('privacy')">Privacy Policy</a>.
                    </label>
                </div>

                <button type="button" id="submitBtn" class="submit-btn">
                    <span>Create account</span>
                </button>
            </form>

            <div class="meta-row">
                <a href="index.php">Already registered? Log in →</a>
            </div>
        </div>
    </section>
</div>

<!-- MODAL FOR TERMS AND PRIVACY -->
<div class="modal-overlay" id="policyModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Title</h3>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Content is injected by JS -->
        </div>
        <div class="modal-footer">
            <button class="modal-btn" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script>
(function () {
    "use strict";

    /* --- MODAL LOGIC --- */
    var modal = document.getElementById("policyModal");
    var modalTitle = document.getElementById("modalTitle");
    var modalBody = document.getElementById("modalBody");

    window.openModal = function(type) {
        if (type === "terms") {
            modalTitle.textContent = "Terms and Conditions";
            modalBody.innerHTML = `
                <p>Welcome to PrintTrack PH. By creating an account, you agree to the following terms:</p>
                <h4>1. Use of Service</h4>
                <p>PrintTrack PH is provided as an inventory and sales tracking tool for your printing business. You agree to use it only for its intended purpose.</p>
                <h4>2. Data Responsibility</h4>
                <p>Because this system stores data locally in your browser, you are responsible for backing up your data. Clearing your browser cache or cookies will result in data loss.</p>
                <h4>3. Account Security</h4>
                <p>You are responsible for keeping your username and password secure. Do not share your login credentials with unauthorized individuals.</p>
            `;
        } else if (type === "privacy") {
            modalTitle.textContent = "Privacy Policy";
            modalBody.innerHTML = `
                <p>Your privacy is important to us. Here is how PrintTrack PH handles your data:</p>
                <h4>1. Local Storage</h4>
                <p>All data you enter (shop name, inventory, sales, and personal details) is stored securely and exclusively in your browser's Local Storage. We do not transmit this data to any external servers.</p>
                <h4>2. No Tracking</h4>
                <p>We do not use cookies for tracking, nor do we share your business data with third-party advertisers.</p>
                <h4>3. Data Deletion</h4>
                <p>You have full control over your data. You can use the "Reset Data" button in the dashboard or clear your browser storage to completely erase all information.</p>
            `;
        }
        modal.classList.add("active");
    };

    window.closeModal = function() { modal.classList.remove("active"); };
    modal.addEventListener("click", function(e) { if (e.target === modal) closeModal(); });

    /* --- FORM LOGIC --- */
    function showMessage(text, type) {
        type = type || "error";
        var box = document.getElementById("message");
        box.innerHTML = '<div class="alert ' + type + '">' + text + '</div>';
        setTimeout(function () { box.innerHTML = ""; }, 4000);
    }

    document.getElementById("phone").addEventListener("input", function (e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 11) this.value = this.value.slice(0, 11);
    });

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

    function scorePassword(pw) {
        if (!pw) return { pct: 0, label: "", cls: "" };
        var score = 0;
        if (pw.length >= 6)  score += 1;
        if (pw.length >= 8)  score += 1;
        if (pw.length >= 10) score += 1;
        if (pw.length >= 12) score += 1;
        if (/[a-z]/.test(pw)) score += 1;
        if (/[A-Z]/.test(pw)) score += 1;
        if (/[0-9]/.test(pw)) score += 1;
        if (/[^A-Za-z0-9]/.test(pw)) score += 1;

        var level, cls;
        if (score <= 2)      { level = "Weak";   cls = "weak";   }
        else if (score <= 4) { level = "Fair";   cls = "fair";   }
        else if (score <= 6) { level = "Good";   cls = "good";   }
        else                 { level = "Strong"; cls = "strong"; }

        var pct = Math.min(100, Math.round((score / 8) * 100));
        return { pct: pct, label: level, cls: cls };
    }

    var pwInput = document.getElementById("password");
    var bar = document.getElementById("strengthFill");
    var lbl = document.getElementById("strengthLabel");
    if (pwInput && bar && lbl) {
        pwInput.addEventListener("input", function () {
            var result = scorePassword(this.value);
            bar.className   = "strength-fill " + (result.cls || "");
            bar.style.width = (result.pct || 0) + "%";
            lbl.className   = "strength-label " + (result.cls || "");
            lbl.textContent = result.label || "";
        });
    }

    // UPDATED TO SEND TO DATABASE
    async function handleRegister() {
        var firstname  = document.getElementById("firstname").value.trim();
        var middlename = document.getElementById("middlename").value.trim();
        var lastname   = document.getElementById("lastname").value.trim();
        var shopname   = document.getElementById("shopname").value.trim();
        var username   = document.getElementById("username").value.trim();
        var email      = document.getElementById("email").value.trim();
        var phone      = document.getElementById("phone").value.trim();
        var role       = document.getElementById("role").value;
        var pw         = document.getElementById("password").value;
        var cf         = document.getElementById("confirm").value;
        var termsCheck = document.getElementById("termsCheck").checked;

        if (!firstname || !middlename || !lastname || !shopname ||
            !username || !email || !phone || !pw || !cf) {
            showMessage("PLEASE COMPLETE ALL FIELDS"); return;
        }
        if (!termsCheck) { showMessage("PLEASE AGREE TO THE TERMS AND PRIVACY POLICY"); return; }
        if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) { showMessage("ENTER A VALID EMAIL"); return; }
        if (shopname.length < 3 || !/^[a-zA-Z0-9\s&'-]+$/.test(shopname)) { showMessage("SHOP NAME MUST BE 3+ CHARACTERS"); return; }
        if (!/^\d{11}$/.test(phone)) { showMessage("PHONE MUST BE 11 DIGITS"); return; }
        if (pw.length < 6) { showMessage("PASSWORD MUST BE 6+ CHARACTERS"); return; }
        if (pw !== cf) { showMessage("PASSWORDS DO NOT MATCH"); return; }

        var payload = {
            firstname: firstname, middlename: middlename, lastname: lastname,
            shopname: shopname, username: username, email: email, 
            phone: phone, role: role, password: pw
        };

        try {
            var response = await fetch('api_register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            var result = await response.json();

            if (result.success) {
                showMessage("ACCOUNT CREATED", "success");
                setTimeout(function () { window.location.href = "index.php?registered=1"; }, 900);
            } else {
                showMessage(result.message, "error");
            }
        } catch (err) {
            showMessage("SERVER ERROR. IS XAMPP RUNNING?", "error");
        }
    }

    document.getElementById("submitBtn").addEventListener("click", handleRegister);
    var inputs = document.querySelectorAll("#registerForm input");
    for (var k = 0; k < inputs.length; k++) {
        inputs[k].addEventListener("keydown", function (e) {
            if (e.key === "Enter") { e.preventDefault(); handleRegister(); }
        });
    }
})();
</script>
</body>
</html>