<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$shopname = $_SESSION['shopname'];
$role = $_SESSION['role'];
$firstname = $_SESSION['firstname'];
$lastname = $_SESSION['lastname'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard · PrintTrack PH</title>
<link rel="icon" type="image/png" href="logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --paper:#f9fafb; --surface:#ffffff;
        --ink:#111827; --ink-soft:#4b5563;
        --muted:#9ca3af; --rule:#e5e7eb;
        --cyan:#0ea5e9; --magenta:#e11d48; --yellow:#f59e0b; --green:#10b981;
        --font-head: 'Outfit', sans-serif;
        --font-body: 'Inter', sans-serif;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    
    html, body {
        font-family:var(--font-body);
        background:var(--paper); color:var(--ink);
        min-height:100vh; font-size:15px; line-height:1.6;
        -webkit-font-smoothing:antialiased;
    }

    .app {
        display:grid;
        grid-template-columns:280px 1fr;
        grid-template-rows:auto 1fr;
        grid-template-areas:
            "sidebar topbar"
            "sidebar main";
        min-height:100vh;
    }

    /* TOP BAR */
    .topbar {
        grid-area:topbar;
        background:var(--surface);
        border-bottom:1px solid var(--rule);
        padding:16px 40px;
        display:flex; align-items:center; justify-content:space-between;
        position:sticky; top:0; z-index:999;
    }
    .topbar-title {
        font-family:var(--font-head); font-size:18px;
        font-weight:700; color:var(--ink);
    }
    .topbar-title span { color:var(--cyan); font-size:14px; font-weight:600; margin-left:8px; }
    .topbar-right { display:flex; align-items:center; gap:24px; }
    
    .user-chip {
        display:flex; align-items:center; gap:12px;
        font-size:14px; font-weight:600; color:var(--ink-soft);
    }
    .user-chip .dot-avatar {
        width:40px; height:40px; border-radius:50%;
        background:var(--cyan); color:var(--surface);
        display:flex; align-items:center; justify-content:center;
        font-size:15px; font-weight:700;
    }

    /* SIDEBAR */
    .sidebar {
        grid-area:sidebar;
        background:var(--ink); 
        color:var(--surface);
        padding:24px 16px;
        display:flex; flex-direction:column;
        position:sticky; top:0; height:100vh;
        overflow-y:auto;
    }
    .sidebar-brand {
        display:block; text-align:center; margin-bottom:32px;
        text-decoration:none;
    }
    .sidebar-brand img { height:110px; width:auto; object-fit:contain; filter: brightness(0) invert(1); }

    .nav-label {
        font-size:11px; font-weight:700; letter-spacing:0.1em;
        text-transform:uppercase; color:#9ca3af;
        padding:0 12px 8px;
    }
    .nav-item {
        display:flex; align-items:center; gap:12px;
        padding:12px 16px; margin-bottom:4px;
        font-size:15px; font-weight:500;
        color:#9ca3af; text-decoration:none;
        border-radius:8px; cursor:pointer;
        transition:all 0.2s ease;
    }
    .nav-item:hover { background:rgba(255,255,255,0.05); color:var(--surface); }
    .nav-item.active {
        background:var(--cyan); color:var(--surface);
        font-weight:600; box-shadow:var(--shadow-sm);
    }
    .nav-item .ico {
        width:20px; height:20px;
        stroke:currentColor; fill:none;
        stroke-width:2; stroke-linecap:round; stroke-linejoin:round;
        flex-shrink:0;
    }

    .sidebar-foot {
        margin-top:auto; padding-top:24px;
        border-top:1px solid rgba(255,255,255,0.1);
    }
    .logout-btn {
        display:flex; align-items:center; gap:12px;
        font-size:14px; font-weight:600;
        color:#f43f5e; background:none;
        border:none; cursor:pointer; padding:12px 16px;
        width: 100%; text-align: left; border-radius:8px;
        transition:background 0.2s;
    }
    .logout-btn:hover { background:rgba(244,63,94,0.1); }

    /* MAIN */
    .main {
        grid-area:main;
        padding:40px;
        max-width:1600px; width:100%;
    }
    
    .page-head {
        display:flex; justify-content:space-between; align-items:baseline;
        margin-bottom:32px;
    }
    .page-head h1 { font-family:var(--font-head); font-size:36px; font-weight:800; letter-spacing:-0.02em; }
    .page-head .meta {
        font-size:14px; font-weight:600; color:var(--muted);
    }

    .view { display:none; }
    .view.active { display:block; }

    .flash {
        font-size:14px; font-weight:600; padding:16px 20px;
        margin-bottom:24px; border-radius:8px; border-left:4px solid;
    }
    .flash.error { background:#fef2f2; color:var(--magenta); border-color:var(--magenta); }
    .flash.success { background:#f0fdf4; color:var(--green); border-color:var(--green); }

    .stats {
        display:grid; grid-template-columns:repeat(4, 1fr);
        gap:24px; margin-bottom:40px;
    }
    .stat {
        background:var(--surface); border:1px solid var(--rule);
        border-radius:12px; padding:24px;
        box-shadow:var(--shadow-sm);
    }
    .stat .label {
        font-size:13px; font-weight:600; letter-spacing:0.05em;
        text-transform:uppercase; color:var(--muted); margin-bottom:12px;
    }
    .stat .value {
        font-family:var(--font-head); font-size:42px; font-weight:800;
        letter-spacing:-0.03em; line-height:1;
    }
    .stat .sub { font-size:13px; font-weight:500; color:var(--muted); margin-top:8px; }
    .stat.warn .value { color:var(--magenta); }
    .stat.good .value { color:var(--green); }
    .stat.accent .value { color:var(--cyan); }

    .grid-2 { display:grid; grid-template-columns:1.4fr 1fr; gap:24px; margin-bottom:32px; }

    .panel {
        background:var(--surface); border:1px solid var(--rule);
        border-radius:12px; overflow:hidden; margin-bottom:32px;
        box-shadow:var(--shadow-sm);
    }
    .panel-head {
        padding:20px 24px; border-bottom:1px solid var(--rule);
        display:flex; justify-content:space-between; align-items:center;
        background:var(--surface);
    }
    .panel-head h3 {
        font-family:var(--font-head); font-size:20px; font-weight:700;
    }
    .panel-head .hint { font-size:13px; font-weight:500; color:var(--muted); }
    .panel-body { padding:24px; }

    .bar-row { display:flex; align-items:center; gap:16px; margin-bottom:20px; }
    .bar-row:last-child { margin-bottom:0; }
    .bar-label {
        font-size:14px; font-weight:600; color:var(--ink-soft);
        width:80px; flex-shrink:0;
    }
    .bar-track {
        flex:1; height:28px; background:var(--paper);
        border-radius:6px; overflow:hidden;
    }
    .bar-fill { height:100%; background:var(--cyan); border-radius:6px; transition:width 0.6s ease; }
    .bar-fill.mag { background:var(--magenta); }
    .bar-fill.grn { background:var(--green); }
    .bar-fill.ylw { background:var(--yellow); }
    .bar-value {
        font-size:14px; font-weight:600; color:var(--ink);
        width:100px; text-align:right; flex-shrink:0;
    }

    .stock-row {
        display:flex; justify-content:space-between; align-items:center;
        padding:16px 0; border-bottom:1px solid var(--rule);
    }
    .stock-row:last-child { border-bottom:none; padding-bottom:0; }
    .stock-row:first-child { padding-top:0; }
    .stock-name { font-size:15px; font-weight:600; color:var(--ink); }
    .stock-name small { display:block; font-size:12px; font-weight:500; color:var(--muted); margin-top:4px; }
    .stock-qty { text-align:right; }
    .stock-qty .num { font-family:var(--font-head); font-weight:800; font-size:20px; }
    .stock-qty.low .num { color:var(--magenta); }
    .stock-qty.warn .num { color:var(--yellow); }
    .stock-qty.ok .num { color:var(--green); }

    .data-table { width:100%; border-collapse:collapse; }
    .data-table th, .data-table td {
        text-align:left; padding:16px 24px;
        border-bottom:1px solid var(--rule);
        font-size:14px;
    }
    .data-table th {
        font-size:12px; font-weight:700; letter-spacing:0.05em;
        text-transform:uppercase; color:var(--muted);
        background:var(--paper);
    }
    .data-table td { color:var(--ink-soft); font-weight:500; }
    .data-table tr:last-child td { border-bottom:none; }
    .data-table td.amt { text-align:right; color:var(--ink); font-weight:700; }
    .data-table th.amt { text-align:right; }

    .empty {
        text-align:center; padding:48px 16px;
        font-size:15px; font-weight:500; color:var(--muted);
    }

    .form-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:28px; }
    .form-grid.wide { grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); }
    .field { display:flex; flex-direction:column; gap:8px; }
    .field label { font-size:13px; font-weight:600; color:var(--ink-soft); }
    
    .field input, .field select {
        font-family:var(--font-body); font-size:15px; padding:12px 16px;
        border:1px solid var(--rule); border-radius:8px;
        background:var(--surface); color:var(--ink);
        transition:all 0.2s ease; width:100%; outline:none;
    }
    .field select {
        cursor:pointer;
        -webkit-appearance:none; -moz-appearance:none; appearance:none;
        background-image:
            linear-gradient(45deg, transparent 50%, var(--ink-soft) 50%),
            linear-gradient(135deg, var(--ink-soft) 50%, transparent 50%);
        background-position: calc(100% - 18px) 50%, calc(100% - 13px) 50%;
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
        padding-right:36px;
    }
    .field input:focus, .field select:focus {
        border-color:var(--cyan); box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }
    .field input::placeholder { color:var(--muted); }

    .btn-row { display:flex; gap:16px; align-items:center; flex-wrap:wrap; }
    .btn {
        font-family:var(--font-body); font-size:14px; font-weight:600;
        padding:12px 24px; border-radius:8px; border:none; cursor:pointer;
        transition:all 0.2s ease;
    }
    .btn { background:var(--ink); color:var(--surface); }
    .btn:hover { background:var(--cyan); transform:translateY(-1px); }
    .btn.secondary { background:var(--surface); color:var(--ink); border:1px solid var(--rule); }
    .btn.secondary:hover { background:var(--paper); border-color:var(--ink); }
    .btn.danger { background:var(--magenta); color:var(--surface); }
    .btn.danger:hover { background:#be123c; }
    .btn.small { font-size:13px; padding:8px 16px; }

    .sale-row {
        background:var(--surface); border:1px solid var(--rule);
        border-radius:8px; padding:20px; margin-bottom:16px;
        display:grid; grid-template-columns:2fr 1fr 1fr 1fr auto;
        gap:16px; align-items:end;
    }
    .sale-row .remove {
        background:none; border:none; color:var(--muted);
        cursor:pointer; padding:12px 8px; font-size:20px;
        transition:color 0.2s;
    }
    .sale-row .remove:hover { color:var(--magenta); }
    .sale-row .subtotal {
        font-family:var(--font-head); font-size:20px; font-weight:800;
        color:var(--ink); padding-bottom:12px; text-align:right;
    }

    .sale-total {
        display:flex; justify-content:space-between; align-items:baseline;
        padding:24px 0; border-top:2px dashed var(--rule);
        border-bottom:2px dashed var(--rule); margin-bottom:28px;
    }
    .sale-total .lbl { font-size:16px; font-weight:700; color:var(--ink-soft); text-transform:uppercase; }
    .sale-total .val { font-family:var(--font-head); font-size:36px; font-weight:800; color:var(--ink); }

    .tbl-btn {
        font-size:13px; font-weight:600; background:none;
        border:1px solid var(--rule); color:var(--ink-soft);
        padding:6px 12px; cursor:pointer; border-radius:6px;
        transition:all 0.2s ease; margin-right:8px;
    }
    .tbl-btn:hover { border-color:var(--ink); color:var(--ink); }
    .tbl-btn.danger:hover { border-color:var(--magenta); color:var(--magenta); }

    @media (max-width: 1200px) {
        .stats { grid-template-columns:repeat(2, 1fr); }
        .grid-2 { grid-template-columns:1fr; }
        .sale-row { grid-template-columns:1fr 1fr; }
    }
    @media (max-width: 800px) {
        .app { grid-template-columns:1fr; grid-template-areas: "topbar" "main" "sidebar"; }
        .sidebar { position:static; height:auto; border-right:none; }
        .main { padding:24px; }
        .topbar { padding:16px 24px; }
        .stats { grid-template-columns:1fr; }
        .sale-row { grid-template-columns:1fr; }
    }
    /* --- MODERN REPORT FILTER STYLES --- */
    .report-filter-panel {
        background: var(--surface);
        border: 1px solid var(--rule);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }
    .rf-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--rule);
    }
    .rf-header h3 {
        font-family: var(--font-head);
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--ink);
    }
    .rf-live {
        background: #ecfdf5;
        color: var(--green);
        font-size: 11px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 6px;
        letter-spacing: 0.05em;
    }
    .rf-live::before {
        content: "";
        width: 6px; height: 6px;
        background: var(--green);
        border-radius: 50%;
        display: inline-block;
    }
    .rf-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .rf-field label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink-soft);
        margin-bottom: 8px;
    }
    .rf-field select, .rf-field input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--rule);
        border-radius: 8px;
        font-size: 14px;
        background: var(--surface);
        color: var(--ink);
        outline: none;
        font-family: var(--font-body);
    }
    .rf-field select:focus, .rf-field input:focus {
        border-color: var(--cyan);
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }
    .rf-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 16px;
        border-top: 1px dashed var(--rule);
    }
    .rf-info {
        font-size: 13px;
        color: var(--muted);
        font-style: italic;
    }
    .rf-actions {
        display: flex;
        gap: 12px;
    }
    .btn-excel {
        background: #107c41 !important; 
        color: white !important;
    }
    .btn-excel:hover {
        background: #0c5e31 !important;
    }
    @media (max-width: 1100px) {
        .rf-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 800px) {
        .rf-grid { grid-template-columns: 1fr; }
        .rf-footer { flex-direction: column; align-items: flex-start; gap: 16px; }
    }

    /* --- HIDDEN PRINT STYLES --- */
    #printTemplate { display: none; }
    
    @media print {
        body { background: #fff !important; font-family: 'Courier New', Courier, monospace !important; font-size: 12px !important; color: #000 !important; }
        
        /* Hide everything */
        body * { visibility: hidden; }
        
        /* Show ONLY the print template */
        #printTemplate, #printTemplate * { visibility: visible; }
        #printTemplate {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            display: block !important;
            padding: 20px;
        }

        /* Report Styles */
        .pt-header { text-align: center; margin-bottom: 20px; }
        .pt-title { font-size: 20px; font-weight: bold; letter-spacing: 2px; margin-bottom: 5px; }
        .pt-subtitle { font-size: 12px; margin-bottom: 5px; }
        .pt-meta { font-size: 11px; color: #333; margin-bottom: 15px; }
        .pt-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .pt-table th, .pt-table td { padding: 8px; text-align: left; }
        .pt-table th { border-top: 2px solid #000; border-bottom: 2px solid #000; font-weight: bold; }
        .pt-table td { border-bottom: 1px dashed #ccc; }
        .pt-footer { text-align: center; margin-top: 30px; font-size: 12px; }
        .pt-thanks { font-weight: bold; margin-top: 10px; }
    }
</style>
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <a class="sidebar-brand" href="dashboard.php">
            <img src="logo.png" alt="PrintTrack PH">
        </a>

        <div class="nav-section">
            <div class="nav-label">Main Menu</div>

            <a class="nav-item active" data-view="dashboard">
                <svg class="ico" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>

            <a class="nav-item" data-view="sales">
                <svg class="ico" viewBox="0 0 24 24"><path d="M20 7L9 18l-5-5"/></svg>
                Sales
            </a>

            <a class="nav-item admin-only" data-view="products" id="navProducts">
                <svg class="ico" viewBox="0 0 24 24"><path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                Products
            </a>

            <a class="nav-item" data-view="inventory">
                <svg class="ico" viewBox="0 0 24 24"><path d="M3 3h18v18H3z"/><path d="M8 12h8"/><path d="M8 16h5"/></svg>
                Inventory
            </a>

            <a class="nav-item admin-only" data-view="reports" id="navReports">
                <svg class="ico" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-7"/></svg>
                Reports
            </a>
        </div>

        <div class="sidebar-foot">
            <button type="button" class="logout-btn" id="logoutBtn">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Log out
            </button>
            <button type="button" class="logout-btn" id="resetDataBtn" style="color: var(--cyan);">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                Reset Data
            </button>
        </div>
    </aside>

    <header class="topbar">
        <div class="topbar-title">
            <strong id="shopNameTop">Dashboard</strong> <span id="userRoleTop"></span>
        </div>
        <div class="topbar-right">
            <div class="user-chip">
                <span id="topName">—</span>
                <span class="dot-avatar" id="topInitials">?</span>
            </div>
        </div>
    </header>

    <main class="main">

        <section class="view active" id="view-dashboard">
            <div class="page-head">
                <h1>Overview</h1>
                <div class="meta" id="pageDate">—</div>
            </div>

            <div class="stats">
                <div class="stat accent">
                    <div class="label">Today's Sales</div>
                    <div class="value" id="statSales">0</div>
                    <div class="sub">Transactions</div>
                </div>
                <div class="stat good">
                    <div class="label">Today's Revenue</div>
                    <div class="value" id="statRevenue">₱0</div>
                    <div class="sub">Total collected</div>
                </div>
                <div class="stat">
                    <div class="label">Products in Stock</div>
                    <div class="value" id="statProducts">0</div>
                    <div class="sub">Active items</div>
                </div>
                <div class="stat warn">
                    <div class="label">Low Stock Alerts</div>
                    <div class="value" id="statLow">0</div>
                    <div class="sub">Reorder soon</div>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-head">
                        <h3>Top-Selling Paper Sizes</h3>
                        <span class="hint">All time</span>
                    </div>
                    <div class="panel-body" id="topSizesBox"></div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <h3>Stock Snapshot</h3>
                        <span class="hint">Live</span>
                    </div>
                    <div class="panel-body" id="stockBox"></div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Recent Sales</h3>
                    <span class="hint">Last 5</span>
                </div>
                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Customer</th>
                                <th class="amt">Total</th>
                            </tr>
                        </thead>
                        <tbody id="recentSalesBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="view" id="view-sales">
            <div class="page-head">
                <h1>Record Sale</h1>
                <div class="meta">New transaction</div>
            </div>

            <div id="salesFlash"></div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Cart</h3>
                    <span class="hint">Add items below</span>
                </div>
                <div class="panel-body">
                    <div id="cartItems"></div>

                    <button type="button" class="btn secondary small" id="addItemBtn" style="margin-bottom:24px;">
                        + Add Item
                    </button>

                    <div class="form-grid">
                        <div class="field">
                            <label>Customer Type</label>
                            <select id="saleCustomer">
                                <option>Walk-in</option>
                                <option>Online</option>
                                <option>Regular</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Payment</label>
                            <select id="salePayment">
                                <option>Cash</option>
                                <option>GCash</option>
                                <option>Bank Transfer</option>
                            </select>
                        </div>
                    </div>

                    <div class="sale-total">
                        <span class="lbl">Total</span>
                        <span class="val">₱<span id="saleTotal">0.00</span></span>
                    </div>

                    <div class="btn-row">
                        <button type="button" class="btn" id="saveSaleBtn">Save Sale</button>
                        <button type="button" class="btn secondary" id="clearSaleBtn">Clear</button>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Sales History</h3>
                    <div style="display:flex; gap:16px; align-items:center;">
                        <span class="hint" id="salesCountHint">0 records</span>
                        <button type="button" class="btn secondary small" onclick="window.print()">🖨️ Print</button>
                    </div>
                </div>
                
                <div class="panel-body" style="padding:16px 24px; border-bottom:1px solid var(--rule);">
                    <div class="form-grid" style="margin-bottom:0;">
                        <div class="field">
                            <label>Search Product</label>
                            <input type="text" id="searchSales" placeholder="Search...">
                        </div>
                        <div class="field">
                            <label>From Date</label>
                            <input type="date" id="filterFrom">
                        </div>
                        <div class="field">
                            <label>To Date</label>
                            <input type="date" id="filterTo">
                        </div>
                    </div>
                </div>

                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Qty</th>
                                <th>Customer</th>
                                <th class="amt">Total</th>
                            </tr>
                        </thead>
                        <tbody id="salesHistoryBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="view" id="view-products">
            <div class="page-head">
                <h1>Products</h1>
                <div class="meta">Manage catalog</div>
            </div>

            <div id="productsFlash"></div>

            <div class="panel">
                <div class="panel-head">
                    <h3 id="productFormTitle">Add Product</h3>
                    <span class="hint">Catalog</span>
                </div>
                <div class="panel-body">
                    <form id="productForm" onsubmit="return false;">
                        <input type="hidden" id="productId">

                        <div class="form-grid wide">
                            <div class="field">
                                <label>Name</label>
                                <input type="text" id="prodName" placeholder="Bond Paper / Ink">
                            </div>
                            <div class="field">
                                <label>Size</label>
                                <select id="prodSize">
                                    <option value="Short">Short</option>
                                    <option value="Long">Long</option>
                                    <option value="A4">A4</option>
                                    <option value="A3">A3</option>
                                    <option value="4x6">4×6</option>
                                    <option value="5x7">5×7</option>
                                    <option value="—">—</option>
                                </select>
                            </div>
                            <div class="field">
                             <label>Details (Optional)</label>
                            <input type="text" id="prodGsm" placeholder="e.g. 70gsm, Black, Blue">
                            </div>
                            <div class="field">
                                <label>Unit</label>
                                <select id="prodUnit">
                                    <option value="ream">ream</option>
                                    <option value="pack">pack</option>
                                    <option value="piece">piece</option>
                                    <option value="bottle">bottle</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Cost Price</label>
                                <input type="number" id="prodCost" step="0.01" placeholder="180">
                            </div>
                            <div class="field">
                                <label>Sell Price</label>
                                <input type="number" id="prodPrice" step="0.01" placeholder="250">
                            </div>
                            <div class="field">
                                <label>Stock</label>
                                <input type="number" id="prodStock" placeholder="50">
                            </div>
                            <div class="field">
                                <label>Reorder Level</label>
                                <input type="number" id="prodReorder" placeholder="10">
                            </div>
                        </div>

                        <div class="btn-row">
                            <button type="button" class="btn" id="saveProductBtn">Save Product</button>
                            <button type="button" class="btn secondary" id="cancelProductBtn" style="display:none;">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Product List</h3>
                    <span class="hint" id="productCountHint">0 items</span>
                </div>
                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Size</th>
                                <th>Spec</th>
                                <th>Unit</th>
                                <th>Cost</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productTableBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="view" id="view-inventory">
            <div class="page-head">
                <h1>Inventory</h1>
                <div class="meta">Stock movements</div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Stock In / Out</h3>
                    <span class="hint">Manual adjustment</span>
                </div>
                <div class="panel-body">
                    <form id="stockForm" onsubmit="return false;">
                        <div class="form-grid wide">
                            <div class="field">
                                <label>Product</label>
                                <select id="stockProduct"></select>
                            </div>
                            <div class="field">
                                <label>Movement</label>
                                <select id="stockType">
                                    <option value="IN">Stock In (+)</option>
                                    <option value="OUT">Stock Out (−)</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Quantity</label>
                                <input type="number" id="stockQty" placeholder="10">
                            </div>
                            <div class="field">
                                <label>Reason</label>
                                <input type="text" id="stockReason" placeholder="Restock / Damage / Return">
                            </div>
                        </div>
                        <div class="btn-row">
                            <button type="button" class="btn" id="saveStockBtn">Apply Movement</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Stock Levels & Movement Log</h3>
                    <button type="button" class="btn secondary small" onclick="window.print()">🖨️ Print Inventory</button>
                </div>
                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Current Stock</th>
                                <th>Reorder At</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="stockTableBody"></tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>Movement Log</h3>
                    <span class="hint">Recent 10</span>
                </div>
                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody id="movementLogBody"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="view" id="view-reports">
            <div class="page-head">
                <h1>Reports</h1>
            </div>

            <!-- REFERENCE FILTER PANEL -->
            <div class="report-filter-panel">
                <div class="rf-header">
                    <h3>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                        Report Filters
                    </h3>
                    <span class="rf-live">LIVE</span>
                </div>
                
                <div class="rf-grid">
                    <div class="rf-field">
                        <label>📋 Report Type</label>
                        <select id="reportTypeSelect" onchange="renderReportsView()">
                            <option value="summary">Summary by Product</option>
                            <option value="customer">Summary by Customer</option>
                            <option value="detailed">Detailed Transactions</option>
                        </select>
                    </div>
                    <div class="rf-field">
                        <label>📅 Date Range</label>
                        <select id="reportDatePreset" onchange="handleDatePreset(this.value)">
                            <option value="all">All Time</option>
                            <option value="today">Today</option>
                            <option value="this_week">This Week</option>
                            <option value="this_month">This Month</option>
                            <option value="custom">Custom Range...</option>
                        </select>
                    </div>
                    <div class="rf-field">
                        <label>👥 Customer Type</label>
                        <select id="reportCustomerFilter">
                            <option value="">All Customers</option>
                            <option value="Walk-in">Walk-in</option>
                            <option value="Online">Online</option>
                            <option value="Regular">Regular</option>
                        </select>
                    </div>
                    <div class="rf-field">
                        <label>📦 Product</label>
                        <select id="reportProductFilter">
                            <option value="">All Products</option>
                        </select>
                    </div>
                </div>

                <div class="rf-grid" id="customDateRow" style="display: none; margin-top: -10px;">
                    <div class="rf-field">
                        <label>From Date</label>
                        <input type="date" id="reportFrom">
                    </div>
                    <div class="rf-field">
                        <label>To Date</label>
                        <input type="date" id="reportTo">
                    </div>
                </div>

                <div class="rf-footer">
                    <div class="rf-info">No filters applied — showing all data</div>
                    <div class="rf-actions">
                        <button type="button" class="btn secondary" onclick="clearReportFilters()">
                            ↺ Reset All
                        </button>
                        <button type="button" class="btn" onclick="window.print()">
                            🖨️ Print Report
                        </button>
                        <button type="button" class="btn" style="background:#059669; color:white;" onclick="exportReportCSV()">
                            📄 Export CSV
                        </button>
                    </div>
                </div>
            </div>

            <!-- SUMMARY PANEL -->
            <div class="panel">
                <div class="panel-head">
                    <h3 id="summaryTitle">Summary by Product</h3>
                    <span class="hint">Filtered totals</span>
                </div>
                <div class="panel-body" style="padding:0;">
                    <table class="data-table">
                        <thead id="summaryHead">
                            <tr>
                                <th>Product Name</th>
                                <th>Qty Sold</th>
                                <th class="amt">Revenue</th>
                            </tr>
                        </thead>
                        <tbody id="summaryBody">
                            <!-- Injected by JS -->
                        </tbody>
                        <tfoot id="summaryFoot">
                            <tr style="border-top: 2px solid var(--rule);">
                                <td style="font-weight:800; color:var(--ink); font-size:16px;">Total Overall</td>
                                <td style="font-weight:800; color:var(--ink); font-size:16px;" id="sumItems">0</td>
                                <td class="amt" style="font-weight:800; color:var(--green); font-size:16px;" id="sumRevenue">₱0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>

        <!-- HIDDEN PRINT TEMPLATE -->
        <div id="printTemplate">
            <div class="pt-header">
                <div class="pt-title">PRINTTRACK PH</div>
                <div class="pt-subtitle" id="ptReportTitle">System Report</div>
                <div class="pt-meta" id="ptMeta">
                    Generated: <span id="ptDate"></span> | Date Range: <span id="ptRange">All Time</span>
                </div>
            </div>

            <table class="pt-table">
                <thead id="ptHead">
                    <!-- Injected by JS -->
                </thead>
                <tbody id="ptBody">
                    <!-- Rows injected by JavaScript -->
                </tbody>
                <tfoot id="ptFoot" style="display: none;">
                    <tr>
                        <!-- Dynamically populated -->
                    </tr>
                </tfoot>
            </table>

            <div class="pt-footer">
                <div>*** End of Report ***</div>
                <div class="pt-thanks">Thank you for using PrintTrack.</div>
            </div>
        </div>

    </main>
</div>

<script>
(function () {
    "use strict";

    // --- PHP VARIABLES INJECTED ---
    var currentShop = "<?php echo $shopname; ?>";
    var isAdmin = ("<?php echo $role; ?>" === "Owner");
    var firstName = "<?php echo $firstname; ?>";
    var lastName = "<?php echo $lastname; ?>";
    var userRole = "<?php echo $role; ?>";

    // --- STATE ---
    var localProducts = [];
    var localSales = [];
    var localMovements = [];
    var cartItems = [];

    if (!isAdmin) {
        document.querySelectorAll(".admin-only").forEach(function(el) { el.style.display = "none"; });
    }

    document.getElementById("shopNameTop").textContent = currentShop;
    document.getElementById("userRoleTop").textContent = "(" + userRole + ")";
    document.getElementById("topName").textContent = firstName + " " + lastName;
    document.getElementById("topInitials").textContent = (firstName.charAt(0) + lastName.charAt(0)).toUpperCase();

    var now = new Date();
    var months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
    var days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
    document.getElementById("pageDate").textContent = days[now.getDay()] + " · " + months[now.getMonth()] + " " + now.getDate() + ", " + now.getFullYear();

    function peso(n) {
        return "₱" + (Number(n) || 0).toLocaleString("en-PH", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function todayStr() {
        var d = new Date();
        return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0");
    }
    function fmtDate(iso) {
        try {
            var d = new Date(iso.replace(" ", "T"));
            return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-" + String(d.getDate()).padStart(2, "0") + " " + String(d.getHours()).padStart(2, "0") + ":" + String(d.getMinutes()).padStart(2, "0");
        } catch (e) { return iso; }
    }
    function flash(id, msg, type) {
        var box = document.getElementById(id);
        if (!box) return;
        box.innerHTML = '<div class="flash ' + (type || "success") + '">' + msg + '</div>';
        setTimeout(function () { box.innerHTML = ""; }, 3000);
    }
    function escHtml(s) {
        return String(s == null ? "" : s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
    }

    // --- API FETCHING ---
    async function fetchData() {
        try {
            let [pRes, sRes, mRes] = await Promise.all([
                fetch('api_data.php?action=get_products'),
                fetch('api_data.php?action=get_sales'),
                fetch('api_data.php?action=get_movements')
            ]);
            localProducts = await pRes.json();
            localSales = await sRes.json();
            localMovements = await mRes.json();
            
            renderDashboard();
            renderProductsTable();
            renderInventoryView();
            renderReportsView();
            renderSalesHistory();
        } catch (err) {
            console.error("Failed to load data", err);
        }
    }

    var navItems = document.querySelectorAll(".nav-item[data-view]");
    var views = document.querySelectorAll(".view");

    function switchView(name) {
        navItems.forEach(function (el) { el.classList.toggle("active", el.dataset.view === name); });
        views.forEach(function (v) { v.classList.toggle("active", v.id === "view-" + name); });
        if (name === "sales") renderCart();
    }
    navItems.forEach(function (el) { el.addEventListener("click", function () { switchView(el.dataset.view); }); });

    document.getElementById("logoutBtn").addEventListener("click", function () {
        window.location.href = "api_logout.php";
    });

    document.getElementById("resetDataBtn").addEventListener("click", async function () {
        if (confirm("WARNING: This will delete ALL products and sales for " + currentShop + " permanently. Are you sure?")) {
            await fetch('api_data.php?action=reset_data', { method: 'GET' });
            window.location.reload();
        }
    });

    // --- RENDER FUNCTIONS ---
    function renderDashboard() {
        var today = todayStr();
        var todaySales = localSales.filter(function (s) { return s.date.slice(0, 10) === today; });
        var revenue = todaySales.reduce(function (a, s) { return a + Number(s.total || 0); }, 0);
        var low = localProducts.filter(function (p) { return p.reorder > 0 && p.stock <= p.reorder; });

        document.getElementById("statSales").textContent = todaySales.length;
        document.getElementById("statRevenue").textContent = peso(revenue);
        document.getElementById("statProducts").textContent = localProducts.length;
        document.getElementById("statLow").textContent = low.length;

        var bySize = {};
        localSales.forEach(function (s) { bySize[s.size || "—"] = (bySize[s.size || "—"] || 0) + Number(s.qty || 0); });
        var sizeArr = Object.keys(bySize).map(function (k) { return { size: k, qty: bySize[k] }; }).sort(function (a, b) { return b.qty - a.qty; });

        var maxQty = sizeArr.length ? sizeArr[0].qty : 0;
        var topBox = document.getElementById("topSizesBox");
        if (sizeArr.length === 0) {
            topBox.innerHTML = '<div class="empty" style="padding:12px 0;">No sales recorded yet</div>';
        } else {
            var colors = ["", "mag", "grn", "ylw"];
            topBox.innerHTML = sizeArr.slice(0, 6).map(function (r, i) {
                var pct = maxQty ? Math.round((r.qty / maxQty) * 100) : 0;
                return '<div class="bar-row"><span class="bar-label">' + escHtml(r.size) + '</span><div class="bar-track"><div class="bar-fill ' + colors[i % 4] + '" style="width:' + pct + '%"></div></div><span class="bar-value">' + r.qty + ' sold</span></div>';
            }).join("");
        }

        var stockBox = document.getElementById("stockBox");
        if (localProducts.length === 0) {
            stockBox.innerHTML = '<div class="empty" style="padding:12px 0;">No products yet</div>';
        } else {
            stockBox.innerHTML = localProducts.slice(0, 6).map(function (p) {
                var cls = "ok";
                if (p.reorder > 0 && p.stock <= p.reorder) cls = "low";
                else if (p.reorder > 0 && p.stock <= p.reorder * 1.5) cls = "warn";
                return '<div class="stock-row"><div class="stock-name">' + escHtml(p.name) + ' · ' + escHtml(p.size) + ' ' + escHtml(p.gsm || "") + '<small>' + escHtml(p.unit) + '</small></div><div class="stock-qty ' + cls + '"><span class="num">' + p.stock + '</span></div></div>';
            }).join("");
        }

        var recent = localSales.slice(0, 5);
        var body = document.getElementById("recentSalesBody");
        if (recent.length === 0) {
            body.innerHTML = '<tr><td colspan="5" class="empty" style="padding:28px 16px;">No sales yet</td></tr>';
        } else {
            body.innerHTML = recent.map(function (s) {
                return '<tr><td>' + escHtml(fmtDate(s.date)) + '</td><td>' + escHtml(s.productName) + '</td><td>' + escHtml(s.size) + '</td><td>' + escHtml(s.customer) + '</td><td class="amt">' + peso(s.total) + '</td></tr>';
            }).join("");
        }
    }

    function renderCart() {
        var box = document.getElementById("cartItems");
        if (cartItems.length === 0) {
            cartItems.push({ productId: localProducts[0] ? localProducts[0].id : null, qty: 1, price: localProducts[0] ? localProducts[0].price : 0 });
        }
        box.innerHTML = cartItems.map(function (row, idx) {
            var opts = localProducts.map(function (p) {
                return '<option value="' + p.id + '"' + (p.id == row.productId ? " selected" : "") + '>' + escHtml(p.name) + ' · ' + escHtml(p.size) + ' ' + escHtml(p.gsm || "") + ' [' + p.stock + ' ' + escHtml(p.unit) + ']</option>';
            }).join("");
            return '<div class="sale-row" data-idx="' + idx + '"><div class="field"><label>Product</label><select class="item-product">' + opts + '</select></div><div class="field"><label>Qty</label><input type="number" min="1" class="item-qty" value="' + row.qty + '"></div><div class="field"><label>Price</label><input type="number" class="item-price" step="0.01" value="' + row.price + '" readonly></div><div class="subtotal">' + peso(row.qty * row.price) + '</div><button type="button" class="remove" title="Remove">✕</button></div>';
        }).join("");
        recalcCart();
    }

    function recalcCart() {
        var rows = document.querySelectorAll("#cartItems .sale-row");
        var total = 0;
        rows.forEach(function (row, idx) {
            var pid = parseInt(row.querySelector(".item-product").value, 10);
            var product = localProducts.find(function (p) { return p.id == pid; });
            var price = product ? Number(product.price) : 0;
            row.querySelector(".item-price").value = price.toFixed(2);
            var qty = parseInt(row.querySelector(".item-qty").value, 10) || 0;
            var st = qty * price;
            row.querySelector(".subtotal").textContent = peso(st);
            total += st;
            cartItems[idx] = { productId: pid, qty: qty, price: price };
        });
        document.getElementById("saleTotal").textContent = total.toFixed(2);
    }

    document.getElementById("addItemBtn").addEventListener("click", function () {
        if (!localProducts.length) { flash("salesFlash", "ADD A PRODUCT FIRST", "error"); return; }
        cartItems.push({ productId: localProducts[0].id, qty: 1, price: localProducts[0].price });
        renderCart();
    });
    document.getElementById("cartItems").addEventListener("input", function (e) { if (e.target.classList.contains("item-qty") || e.target.classList.contains("item-product")) recalcCart(); });
    document.getElementById("cartItems").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove")) {
            if (cartItems.length <= 1) return;
            cartItems.splice(parseInt(e.target.closest(".sale-row").dataset.idx, 10), 1);
            renderCart();
        }
    });
    document.getElementById("clearSaleBtn").addEventListener("click", function () { cartItems = []; renderCart(); });

    document.getElementById("saveSaleBtn").addEventListener("click", async function () {
        if (!cartItems.length) { flash("salesFlash", "CART IS EMPTY", "error"); return; }
        
        var payload = { cart: cartItems, customer: document.getElementById("saleCustomer").value };
        try {
            var res = await fetch('api_data.php?action=save_sale', { method: 'POST', body: JSON.stringify(payload) });
            var result = await res.json();
            if (result.success) {
                cartItems = [];
                renderCart();
                flash("salesFlash", "SALE SAVED — " + result.count + " ITEM(S)", "success");
                fetchData();
            } else {
                flash("salesFlash", result.message, "error");
            }
        } catch (err) { flash("salesFlash", "SERVER ERROR", "error"); }
    });

    document.getElementById("searchSales").addEventListener("input", renderSalesHistory);
    document.getElementById("filterFrom").addEventListener("change", renderSalesHistory);
    document.getElementById("filterTo").addEventListener("change", renderSalesHistory);

    function renderSalesHistory() {
        var query = document.getElementById("searchSales").value.toLowerCase();
        var fromDate = document.getElementById("filterFrom").value;
        var toDate = document.getElementById("filterTo").value;

        var filtered = localSales.filter(function(s) {
            var matchQuery = s.productName.toLowerCase().includes(query);
            var sDate = s.date.slice(0, 10);
            var matchFrom = fromDate ? sDate >= fromDate : true;
            var matchTo = toDate ? sDate <= toDate : true;
            return matchQuery && matchFrom && matchTo;
        });

        document.getElementById("salesCountHint").textContent = filtered.length + " records";
        var body = document.getElementById("salesHistoryBody");
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="6" class="empty" style="padding:28px 16px;">No matching sales found</td></tr>';
        } else {
            body.innerHTML = filtered.map(function (s) {
                return '<tr><td>' + escHtml(fmtDate(s.date)) + '</td><td>' + escHtml(s.productName) + '</td><td>' + escHtml(s.size) + '</td><td>' + s.qty + '</td><td>' + escHtml(s.customer) + '</td><td class="amt">' + peso(s.total) + '</td></tr>';
            }).join("");
        }
    }

    function renderProductsTable() {
        if (!isAdmin) return;
        document.getElementById("productCountHint").textContent = localProducts.length + " items";
        var body = document.getElementById("productTableBody");
        if (!localProducts.length) {
            body.innerHTML = '<tr><td colspan="8" class="empty" style="padding:28px 16px;">No products yet</td></tr>';
            return;
        }
        body.innerHTML = localProducts.map(function (p) {
            return '<tr><td>' + escHtml(p.name) + '</td><td>' + escHtml(p.size) + '</td><td>' + escHtml(p.gsm || "—") + '</td><td>' + escHtml(p.unit) + '</td><td>' + peso(p.cost) + '</td><td>' + peso(p.price) + '</td><td>' + p.stock + '</td><td><button class="tbl-btn" data-edit="' + p.id + '">Edit</button><button class="tbl-btn danger" data-del="' + p.id + '">Delete</button></td></tr>';
        }).join("");

        body.querySelectorAll("[data-edit]").forEach(function (btn) {
            btn.addEventListener("click", function () {
                var p = localProducts.find(function (x) { return x.id == btn.dataset.edit; });
                if (!p) return;
                document.getElementById("productId").value = p.id;
                document.getElementById("prodName").value = p.name;
                document.getElementById("prodSize").value = p.size;
                document.getElementById("prodGsm").value = p.gsm || "";
                document.getElementById("prodUnit").value = p.unit;
                document.getElementById("prodCost").value = p.cost;
                document.getElementById("prodPrice").value = p.price;
                document.getElementById("prodStock").value = p.stock;
                document.getElementById("prodReorder").value = p.reorder;
                document.getElementById("productFormTitle").textContent = "Edit Product";
                document.getElementById("cancelProductBtn").style.display = "inline-block";
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
        });

        body.querySelectorAll("[data-del]").forEach(function (btn) {
            btn.addEventListener("click", async function () {
                if (!confirm("Delete this product?")) return;
                await fetch('api_data.php?action=delete_product', { method: 'POST', body: JSON.stringify({ id: btn.dataset.del }) });
                fetchData();
            });
        });
    }

    document.getElementById("saveProductBtn").addEventListener("click", async function () {
        if (!isAdmin) return;
        var payload = {
            id: document.getElementById("productId").value || null,
            name: document.getElementById("prodName").value.trim(),
            size: document.getElementById("prodSize").value,
            gsm: document.getElementById("prodGsm").value.trim(),
            unit: document.getElementById("prodUnit").value,
            cost: parseFloat(document.getElementById("prodCost").value) || 0,
            price: parseFloat(document.getElementById("prodPrice").value) || 0,
            stock: parseInt(document.getElementById("prodStock").value, 10) || 0,
            reorder: parseInt(document.getElementById("prodReorder").value, 10) || 0
        };
        if (!payload.name) { flash("productsFlash", "NAME IS REQUIRED", "error"); return; }

        var res = await fetch('api_data.php?action=save_product', { method: 'POST', body: JSON.stringify(payload) });
        var result = await res.json();
        flash("productsFlash", result.message, "success");
        resetProductForm();
        fetchData();
    });

    function resetProductForm() {
        document.getElementById("productId").value = "";
        document.getElementById("prodName").value = "";
        document.getElementById("prodSize").value = "Short";
        document.getElementById("prodGsm").value = "";
        document.getElementById("prodUnit").value = "ream";
        document.getElementById("prodCost").value = "";
        document.getElementById("prodPrice").value = "";
        document.getElementById("prodStock").value = "";
        document.getElementById("prodReorder").value = "";
        document.getElementById("productFormTitle").textContent = "Add Product";
        document.getElementById("cancelProductBtn").style.display = "none";
    }
    document.getElementById("cancelProductBtn").addEventListener("click", resetProductForm);

    function renderInventoryView() {
        var select = document.getElementById("stockProduct");
        select.innerHTML = localProducts.map(function (p) {
            return '<option value="' + p.id + '">' + escHtml(p.name) + ' · ' + escHtml(p.size) + ' ' + escHtml(p.gsm || "") + ' [' + p.stock + ']</option>';
        }).join("");
        
        var body = document.getElementById("stockTableBody");
        if (!localProducts.length) {
            body.innerHTML = '<tr><td colspan="5" class="empty" style="padding:28px 16px;">No products yet</td></tr>';
        } else {
            body.innerHTML = localProducts.map(function (p) {
                var cls = "", label = "OK", color = "var(--green)";
                if (p.reorder > 0 && p.stock <= p.reorder) { cls = "low"; label = "REORDER"; color = "var(--magenta)"; }
                else if (p.reorder > 0 && p.stock <= p.reorder * 1.5) { cls = "warn"; label = "LOW"; color = "var(--yellow)"; }
                return '<tr><td>' + escHtml(p.name) + '</td><td>' + escHtml(p.size) + '</td><td><span class="stock-qty ' + cls + '" style="display:inline;"><span class="num">' + p.stock + '</span></span></td><td>' + p.reorder + '</td><td style="color:' + color + ';font-weight:700;">' + label + '</td></tr>';
            }).join("");
        }

        var logBody = document.getElementById("movementLogBody");
        if (!localMovements.length) {
            logBody.innerHTML = '<tr><td colspan="5" class="empty" style="padding:28px 16px;">No movements yet</td></tr>';
        } else {
            logBody.innerHTML = localMovements.map(function (m) {
                return '<tr><td>' + escHtml(fmtDate(m.date)) + '</td><td>' + escHtml(m.productName) + ' · ' + escHtml(m.size) + '</td><td style="color:' + (m.type === "IN" ? "var(--green)" : "var(--magenta)") + ';font-weight:700;">' + m.type + '</td><td>' + m.qty + '</td><td>' + escHtml(m.reason || "—") + '</td></tr>';
            }).join("");
        }
    }

    document.getElementById("saveStockBtn").addEventListener("click", async function () {
        var payload = {
            productId: parseInt(document.getElementById("stockProduct").value, 10),
            type: document.getElementById("stockType").value,
            qty: parseInt(document.getElementById("stockQty").value, 10),
            reason: document.getElementById("stockReason").value.trim()
        };
        if (!payload.productId || !payload.qty || payload.qty <= 0) { alert("Enter a valid quantity."); return; }

        var res = await fetch('api_data.php?action=save_movement', { method: 'POST', body: JSON.stringify(payload) });
        var result = await res.json();
        if (result.success) {
            document.getElementById("stockQty").value = "";
            document.getElementById("stockReason").value = "";
            alert("Stock updated successfully.");
            fetchData();
        } else {
            alert(result.message);
        }
    });

    // --- REPORTS ---
    function renderReportsView() {
        if (!isAdmin) return;

        var fromDate = document.getElementById("reportFrom").value;
        var toDate   = document.getElementById("reportTo").value;
        var prodFilter = (document.getElementById("reportProductFilter") || {}).value || "";
        var custFilter = (document.getElementById("reportCustomerFilter") || {}).value || "";
        var reportType = (document.getElementById("reportTypeSelect") || {}).value || "summary";

        // Populate Product Dropdown (only if empty)
        var prodSelect = document.getElementById("reportProductFilter");
        if (prodSelect && prodSelect.options.length <= 1) {
            localProducts.forEach(function(p) {
                var opt = document.createElement("option");
                opt.value = p.id;
                opt.text = p.name + " (" + p.size + ")";
                prodSelect.add(opt);
            });
        }

        // Filter Sales
        var filteredSales = localSales.filter(function(s) {
            var sDate = s.date.slice(0, 10);
            if (fromDate && sDate < fromDate) return false;
            if (toDate && sDate > toDate) return false;
            if (prodFilter && s.product_id != prodFilter) return false;
            if (custFilter && (s.customer || "") !== custFilter) return false;
            return true;
        });

        var totalItems = 0, totalRevenue = 0;
        var summaryHead = document.getElementById("summaryHead");
        var summaryBody = document.getElementById("summaryBody");
        var summaryFoot = document.getElementById("summaryFoot");
        var summaryTitle = document.getElementById("summaryTitle");

        // Print Template Variables
        var ptHead = document.getElementById("ptHead");
        var ptBody = document.getElementById("ptBody");
        var ptFoot = document.getElementById("ptFoot");
        var ptReportTitle = document.getElementById("ptReportTitle");

        // --- HANDLE DIFFERENT REPORT TYPES ---
        if (reportType === "detailed") {
            // --- DETAILED TRANSACTIONS ---
            summaryTitle.textContent = "Detailed Transactions";
            summaryHead.innerHTML = `<tr><th>Date</th><th>Product</th><th>Customer</th><th>Qty</th><th class="amt">Total</th></tr>`;
            summaryFoot.style.display = "none";

            ptReportTitle.textContent = "Detailed Transaction Report";
            ptHead.innerHTML = `<tr><th>Date</th><th>Product</th><th>Customer</th><th>Qty</th><th style="text-align:right;">Total</th></tr>`;
            ptFoot.style.display = "none";
            
            if (filteredSales.length === 0) {
                summaryBody.innerHTML = '<tr><td colspan="5" class="empty">No sales found</td></tr>';
                ptBody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No records found</td></tr>';
            } else {
                summaryBody.innerHTML = filteredSales.map(function(s) {
                    totalRevenue += Number(s.total);
                    return '<tr>' +
                        '<td>' + escHtml(s.date.slice(0,10)) + '</td>' +
                        '<td>' + escHtml(s.productName) + ' (' + escHtml(s.size) + ')</td>' +
                        '<td>' + escHtml(s.customer) + '</td>' +
                        '<td>' + s.qty + '</td>' +
                        '<td class="amt">' + peso(s.total) + '</td>' +
                    '</tr>';
                }).join("");

                ptBody.innerHTML = filteredSales.map(function(s) {
                    return '<tr>' +
                        '<td>' + escHtml(s.date.slice(0,10)) + '</td>' +
                        '<td>' + escHtml(s.productName) + ' (' + escHtml(s.size) + ')</td>' +
                        '<td>' + escHtml(s.customer) + '</td>' +
                        '<td>' + s.qty + '</td>' +
                        '<td style="text-align:right;">' + peso(s.total) + '</td>' +
                    '</tr>';
                }).join("");
            }
        } 
        else if (reportType === "customer") {
            // --- SUMMARY BY CUSTOMER ---
            summaryTitle.textContent = "Summary by Customer";
            summaryHead.innerHTML = `<tr><th>Customer Type</th><th>Transactions</th><th class="amt">Revenue</th></tr>`;
            summaryFoot.style.display = "table-footer-group";

            ptReportTitle.textContent = "Summary Report by Customer";
            ptHead.innerHTML = `<tr><th>Customer Type</th><th>Transactions</th><th style="text-align:right;">Revenue</th></tr>`;
            ptFoot.style.display = "table-footer-group";
            ptFoot.innerHTML = `<tr><td colspan="2" style="text-align:right; font-weight:bold; padding-top:15px;">TOTAL REVENUE:</td><td style="text-align:right; font-weight:bold; padding-top:15px;" id="ptTotalAmount">₱0.00</td></tr>`;

            var byCust = {};
            filteredSales.forEach(function(s) {
                var c = s.customer || "Unknown";
                if (!byCust[c]) byCust[c] = { count: 0, revenue: 0 };
                byCust[c].count++;
                byCust[c].revenue += Number(s.total);
                totalItems += Number(s.qty);
                totalRevenue += Number(s.total);
            });

            var cArr = Object.keys(byCust).map(function(k) { return { name: k, count: byCust[k].count, revenue: byCust[k].revenue }; });
            
            if (cArr.length === 0) {
                summaryBody.innerHTML = '<tr><td colspan="3" class="empty">No sales found</td></tr>';
                ptBody.innerHTML = '<tr><td colspan="3" style="text-align:center;">No records found</td></tr>';
            } else {
                summaryBody.innerHTML = cArr.map(function(r) {
                    return '<tr><td>' + escHtml(r.name) + '</td><td>' + r.count + '</td><td class="amt">' + peso(r.revenue) + '</td></tr>';
                }).join("");

                ptBody.innerHTML = cArr.map(function(r) {
                    return '<tr><td>' + escHtml(r.name) + '</td><td>' + r.count + '</td><td style="text-align:right;">' + peso(r.revenue) + '</td></tr>';
                }).join("");
            }
            if (document.getElementById("ptTotalAmount")) document.getElementById("ptTotalAmount").textContent = peso(totalRevenue);
        } 
        else {
            // --- SUMMARY BY PRODUCT (Default) ---
            summaryTitle.textContent = "Summary by Product";
            summaryHead.innerHTML = `<tr><th>Product Name</th><th>Qty Sold</th><th class="amt">Revenue</th></tr>`;
            summaryFoot.style.display = "table-footer-group";

            ptReportTitle.textContent = "Summary Report by Product";
            ptHead.innerHTML = `<tr><th>Product Name</th><th>Qty Sold</th><th style="text-align:right;">Revenue</th></tr>`;
            ptFoot.style.display = "table-footer-group";
            ptFoot.innerHTML = `<tr><td colspan="2" style="text-align:right; font-weight:bold; padding-top:15px;">TOTAL REVENUE:</td><td style="text-align:right; font-weight:bold; padding-top:15px;" id="ptTotalAmount">₱0.00</td></tr>`;

            var byProd = {};
            filteredSales.forEach(function (s) {
                totalItems += Number(s.qty);
                totalRevenue += Number(s.total);
                var pk = s.product_id;
                if (!byProd[pk]) byProd[pk] = { name: s.productName, qty: 0, revenue: 0 };
                byProd[pk].qty += Number(s.qty);
                byProd[pk].revenue += Number(s.total);
            });

            var prodArr = Object.keys(byProd).map(function (k) { return byProd[k]; }).sort(function (a, b) { return b.revenue - a.revenue; });
            
            if (!prodArr.length) {
                summaryBody.innerHTML = '<tr><td colspan="3" class="empty">No sales found</td></tr>';
                ptBody.innerHTML = '<tr><td colspan="3" style="text-align:center;">No records found</td></tr>';
            } else {
                summaryBody.innerHTML = prodArr.map(function (r) {
                    return '<tr>' +
                        '<td>' + escHtml(r.name) + '</td>' +
                        '<td>' + r.qty + '</td>' +
                        '<td class="amt">' + peso(r.revenue) + '</td>' +
                    '</tr>';
                }).join("");

                ptBody.innerHTML = prodArr.map(function (r) {
                    return '<tr>' +
                        '<td>' + escHtml(r.name) + '</td>' +
                        '<td>' + r.qty + '</td>' +
                        '<td style="text-align:right;">' + peso(r.revenue) + '</td>' +
                    '</tr>';
                }).join("");
            }
            if (document.getElementById("ptTotalAmount")) document.getElementById("ptTotalAmount").textContent = peso(totalRevenue);
        }

        // Update On-Screen Footers
        document.getElementById("sumItems").textContent = totalItems;
        document.getElementById("sumRevenue").textContent = peso(totalRevenue);

        // Update Print Meta
        if (document.getElementById("ptDate")) {
            document.getElementById("ptDate").textContent = new Date().toLocaleString();
        }
        if (document.getElementById("ptRange")) {
            if (fromDate || toDate) {
                document.getElementById("ptRange").textContent = (fromDate || "Start") + ' to ' + (toDate || "Present");
            } else {
                document.getElementById("ptRange").textContent = "All Time";
            }
        }
    }

    window.clearReportFilters = function() {
        var el1 = document.getElementById("reportFrom"); if (el1) el1.value = "";
        var el2 = document.getElementById("reportTo"); if (el2) el2.value = "";
        var p = document.getElementById("reportProductFilter"); if (p) p.value = "";
        var c = document.getElementById("reportCustomerFilter"); if (c) c.value = "";
        var preset = document.getElementById("reportDatePreset"); if (preset) preset.value = "all";
        var customRow = document.getElementById("customDateRow"); if (customRow) customRow.style.display = "none";
        var rType = document.getElementById("reportTypeSelect"); if (rType) rType.value = "summary";
        renderReportsView();
    };

    window.exportReportCSV = function() {
        var fromDate = document.getElementById("reportFrom").value;
        var toDate   = document.getElementById("reportTo").value;
        var prodFilter = (document.getElementById("reportProductFilter") || {}).value || "";
        var custFilter = (document.getElementById("reportCustomerFilter") || {}).value || "";

        var filteredSales = localSales.filter(function(s) {
            var sDate = s.date.slice(0, 10);
            if (fromDate && sDate < fromDate) return false;
            if (toDate && sDate > toDate) return false;
            if (prodFilter && s.product_id != prodFilter) return false;
            if (custFilter && (s.customer || "") !== custFilter) return false;
            return true;
        });

        if (filteredSales.length === 0) {
            alert("No data to export for the selected filters.");
            return;
        }

        var csvContent = "Date,Product,Size,Customer,Qty,Price,Total\n";

        filteredSales.forEach(function(s) {
            var safeProduct = '"' + String(s.productName).replace(/"/g, '""') + '"';
            var safeSize = '"' + String(s.size).replace(/"/g, '""') + '"';
            var safeCustomer = '"' + String(s.customer).replace(/"/g, '""') + '"';
            var rowDate = s.date.slice(0, 10);
            var row = rowDate + "," + safeProduct + "," + safeSize + "," + safeCustomer + "," + s.qty + "," + s.price + "," + s.total;
            csvContent += row + "\n";
        });

        var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var link = document.createElement("a");
        link.setAttribute("href", url);
        link.setAttribute("download", "PrintTrack_Report_" + new Date().toISOString().split('T')[0] + ".csv");
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    ["reportFrom", "reportTo", "reportProductFilter", "reportCustomerFilter"].forEach(function(id){
        var el = document.getElementById(id);
        if (el) { el.addEventListener("input", renderReportsView); el.addEventListener("change", renderReportsView); }
    });

    window.handleDatePreset = function(val) {
        var customRow = document.getElementById("customDateRow");
        var fromInput = document.getElementById("reportFrom");
        var toInput = document.getElementById("reportTo");
        
        if (val === "custom") {
            customRow.style.display = "grid";
            return;
        }
        customRow.style.display = "none";
        
        if (val === "all") {
            fromInput.value = ""; toInput.value = "";
        } else if (val === "today") {
            var d = new Date().toISOString().split('T')[0];
            fromInput.value = d; toInput.value = d;
        } else if (val === "this_week") {
            var d = new Date(); var day = d.getDay() || 7; d.setDate(d.getDate() - day + 1); 
            fromInput.value = d.toISOString().split('T')[0]; toInput.value = new Date().toISOString().split('T')[0];
        } else if (val === "this_month") {
            var d = new Date();
            fromInput.value = new Date(d.getFullYear(), d.getMonth(), 1).toISOString().split('T')[0];
            toInput.value = new Date(d.getFullYear(), d.getMonth() + 1, 0).toISOString().split('T')[0];
        }
        renderReportsView();
    };

    // --- INITIALIZE ---
    fetchData();

})();
</script>
</body>
</html>