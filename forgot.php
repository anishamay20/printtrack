<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot password · PrintTrack PH</title>
<link rel="icon" type="image/png" href="logo.png">
<style>
    :root {
        --paper:#faf9f6; --ink:#1c1c1c; --ink-soft:#4a4a4a;
        --muted:#8c8880; --rule:#e5e2d9; --cyan:#1f6f8b;
        --magenta:#a8344e; --yellow:#d9a72c; --green:#2d5d4f;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    html, body {
        font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
        background:var(--paper); color:var(--ink);
        min-height:100vh; font-size:15px; line-height:1.5;
        -webkit-font-smoothing:antialiased;
    }
    body::before {
        content:""; position:fixed; inset:0; pointer-events:none;
        opacity:0.25; z-index:0;
        background-image:
            radial-gradient(circle at 20% 30%, rgba(0,0,0,0.015) 0, transparent 40%),
            radial-gradient(circle at 80% 70%, rgba(0,0,0,0.01) 0, transparent 40%);
    }
    .layout {
        display:grid; grid-template-columns:1fr 1fr;
        min-height:100vh; position:relative; z-index:1;
    }
    .panel-left {
        padding:48px 56px; border-right:1px solid var(--rule);
        display:flex; flex-direction:column; justify-content:space-between;
        position:relative;
    }
    .panel-left::before {
        content:""; position:absolute; top:24px; left:24px;
        width:14px; height:14px; border:1px solid var(--ink);
        opacity:0.35; border-right:none; border-bottom:none;
    }
    .wordmark {
        font-family:'Courier New',monospace; font-size:14px;
        letter-spacing:0.15em; text-transform:uppercase; font-weight:700;
    }
    .wordmark .dot { color:var(--magenta); }
    .hero { max-width:380px; }
    .hero .eyebrow {
        font-family:'Courier New',monospace; font-size:12px;
        letter-spacing:0.2em; text-transform:uppercase;
        color:var(--muted); margin-bottom:20px;
    }
    .hero h1 {
        font-size:40px; line-height:1.05; font-weight:700;
        letter-spacing:-0.03em; margin-bottom:22px;
    }
    .hero h1 em {
        font-style:italic; font-family:Georgia,serif;
        font-weight:400; color:var(--cyan);
    }
    .hero p { font-size:15px; color:var(--ink-soft); line-height:1.65; max-width:320px; }
    .colorbar {
        display:flex; align-items:center; gap:8px;
        font-family:'Courier New',monospace; font-size:11px;
        letter-spacing:0.15em; color:var(--muted); text-transform:uppercase;
    }
    .swatches { display:inline-flex; gap:3px; margin-right:10px; }
    .swatch { width:10px; height:10px; border-radius:50%; }
    .swatch.c { background:var(--cyan); }
    .swatch.m { background:var(--magenta); }
    .swatch.y { background:var(--yellow); }
    .swatch.k { background:var(--ink); }

    .panel-right {
        padding:40px 56px; display:flex;
        align-items:center; justify-content:center;
    }
    .form-wrap { width:100%; max-width:380px; }

    .brand {
        display:block; text-align:center;
        text-decoration:none; cursor:pointer;
        margin-bottom:20px;
    }
    
    /* Logo size matched to register page */
    .brand img { height:200px; width:auto; display:inline-block; }

    .form-head {
        margin-bottom:28px; padding-bottom:16px;
        border-bottom:1px solid var(--rule);
        display:flex; justify-content:space-between; align-items:baseline;
    }
    .form-head h2 { font-size:24px; font-weight:700; letter-spacing:-0.02em; }
    .form-head .step {
        font-family:'Courier New',monospace; font-size:12px;
        color:var(--muted); letter-spacing:0.1em;
    }
    .hint {
        font-family:'Courier New',monospace; font-size:13px;
        color:var(--muted); letter-spacing:0.03em; line-height:1.6;
        margin-bottom:24px;
    }
    form { display:flex; flex-direction:column; gap:20px; }
    .field { display:flex; flex-direction:column; gap:8px; }
    label {
        font-family:'Courier New',monospace; font-size:12px;
        letter-spacing:0.12em; text-transform:uppercase;
        color:var(--muted); font-weight:700;
    }
    input {
        font-family:inherit; font-size:16px; padding:12px 0;
        border:none; border-bottom:1px solid var(--rule);
        background:transparent; color:var(--ink);
        transition:border-color 0.15s ease; width:100%;
    }
    input::placeholder { color:#b3ac9d; font-size:15px; }
    input:focus {
        outline:none; border-bottom-color:var(--ink);
        border-bottom-width:2px; padding-bottom:11px;
    }
    .submit-btn {
        font-family:'Courier New',monospace; font-size:14px; font-weight:700;
        letter-spacing:0.18em; text-transform:uppercase;
        padding:16px; background:var(--ink); color:var(--paper);
        border:1px solid var(--ink); cursor:pointer;
        margin-top:12px; transition:all 0.15s ease; position:relative;
        width:100%; text-align:center;
    }
    .submit-btn:hover { background:var(--cyan); border-color:var(--cyan); }
    .submit-btn::after {
        content:"→"; position:absolute; right:20px;
        transition:transform 0.15s ease;
    }
    .submit-btn:hover::after { transform:translateX(3px); }

    .meta-row {
        display:flex; justify-content:center; margin-top:24px;
        font-family:'Courier New',monospace; font-size:13px;
        letter-spacing:0.05em;
    }
    .meta-row a {
        color:var(--muted); text-decoration:none; cursor:pointer;
        border-bottom:1px solid transparent; font-weight:700;
    }
    .meta-row a:hover { color:var(--cyan); border-bottom-color:var(--cyan); }

    .alert {
        font-family:'Courier New',monospace; font-size:13px;
        letter-spacing:0.03em; padding:12px 16px;
        margin-bottom:24px; border-left:3px solid;
    }
    .alert.error { background:#f5e6e8; color:var(--magenta); border-color:var(--magenta); }
    .alert.success { background:#e4ede9; color:var(--green); border-color:var(--green); }

    @media (max-width:900px) {
        .layout { grid-template-columns:1fr; }
        .panel-left {
            border-right:none; border-bottom:1px solid var(--rule);
            padding:32px 28px; gap:32px;
        }
        .panel-left .hero h1 { font-size:30px; }
        .panel-right { padding:40px 28px; }
        .brand img { height:140px; }
    }
</style>
</head>
<body>
<div class="layout">

    <section class="panel-left">
        <div class="wordmark">PrintTrack<span class="dot">.</span>PH</div>
        <div class="hero">
            <div class="eyebrow">— Password recovery</div>
            <h1>Lost the key<br>to the <em>press room?</em></h1>
            <p>Enter the username or email you registered with. We'll take you to a page where you can set a new password.</p>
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
                <h2>Forgot password</h2>
                <span class="step">[ 01 / 02 ]</span>
            </div>

            <p class="hint">Enter your account identifier so we can locate your record.</p>

            <div id="message"></div>

            <form id="forgotForm" onsubmit="return false;">
                <div class="field">
                    <label for="identifier">Username or email</label>
                    <input type="text" id="identifier" autofocus>
                </div>
                <button type="button" id="submitBtn" class="submit-btn">Continue</button>
            </form>

            <div class="meta-row">
                <a href="index.php">← Back to log in</a>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    "use strict";

    /* 
     * FIXED: We changed the keys to _v2 so it matches your login & register pages.
     * If it was using the old keys, it would look in an empty database and fail.
     */
    var USERS_KEY   = "printtrack_users_v2";
    var SESSION_KEY = "printtrack_session_v2";
    var RESET_KEY   = "printtrack_reset_target_v2";

    function getAllUsers() {
        try { return JSON.parse(localStorage.getItem(USERS_KEY) || "[]"); }
        catch (e) { return []; }
    }
    function getCurrentUser() {
        try { return JSON.parse(localStorage.getItem(SESSION_KEY) || "null"); }
        catch (e) { return null; }
    }
    function showMessage(text, type) {
        type = type || "error";
        var box = document.getElementById("message");
        box.innerHTML = '<div class="alert ' + type + '">' + text + '</div>';
        setTimeout(function () { box.innerHTML = ""; }, 4000);
    }

    if (getCurrentUser()) {
        window.location.href = "dashboard.php";
        return;
    }

    function handleForgot() {
        var id = document.getElementById("identifier").value.trim().toLowerCase();
        if (!id) { showMessage("PLEASE ENTER YOUR USERNAME OR EMAIL"); return; }

        var users = getAllUsers();
        var user = null;
        for (var j = 0; j < users.length; j++) {
            if (users[j].username.toLowerCase() === id || users[j].email.toLowerCase() === id) {
                user = users[j]; break;
            }
        }
        if (!user) { showMessage("NO ACCOUNT MATCHES THAT USERNAME OR EMAIL"); return; }

        localStorage.setItem(RESET_KEY, JSON.stringify({
            userId: user.id,
            requestedAt: new Date().toISOString()
        }));

        showMessage("ACCOUNT FOUND — REDIRECTING", "success");
        setTimeout(function () { window.location.href = "reset.php"; }, 700);
    }

    document.getElementById("submitBtn").addEventListener("click", handleForgot);

    var input = document.getElementById("identifier");
    input.addEventListener("keydown", function (e) {
        if (e.key === "Enter") { e.preventDefault(); handleForgot(); }
    });
})();
</script>
</body>
</html>