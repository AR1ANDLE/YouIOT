<?php
// if (!isset($_SESSION['userID'])) {
//     header("Location: /index.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f6f8">
    <title>Devices | YouIOT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/images/youiot-favicon.png">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/typography.css">
</head>
<body class="page-dashboard">
    <svg class="dashboard-icons" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="d-overview" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></symbol>
        <symbol id="d-devices" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/></symbol>
        <symbol id="d-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 6-7"/></symbol>
        <symbol id="d-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.4-2.4L7.5 15a8 8 0 0 1 0-1.9L6.1 12l1.4-2.4 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 1.9Z"/></symbol>
        <symbol id="d-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></symbol>
        <symbol id="d-plus" viewBox="0 0 24 24"><path d="M12 5v14m-7-7h14"/></symbol>
        <symbol id="d-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="m16.5 3.5 4 4L9 19l-5 1 1-5z"/></symbol>
        <symbol id="d-delete" viewBox="0 0 24 24"><path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6"/></symbol>
        <symbol id="d-close" viewBox="0 0 24 24"><path d="m18 6-12 12M6 6l12 12"/></symbol>
        <symbol id="d-device" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 7h6m-6 10h6"/></symbol>
        <symbol id="d-filter" viewBox="0 0 24 24"><path d="M4 7h16M7 12h10m-7 5h4"/><circle cx="9" cy="7" r="1.5"/><circle cx="14" cy="12" r="1.5"/></symbol>
        <symbol id="d-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
    </svg>

    <div class="app-shell" id="top">
        <aside class="sidebar">
            <a class="brand" href="home.php" aria-label="YouIOT home">
                <img class="brand-wordmark" src="../assets/images/youiot-logo.png" alt="YouIOT">
                <img class="brand-mark" src="../assets/images/youiot-favicon.png" alt="">
            </a>
            <div class="sidebar-label">WORKSPACE</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a class="nav-link" href="home.php"><svg><use href="#d-overview"/></svg><span>Overview</span></a>
                <a class="nav-link is-active" href="dashboard.php" aria-current="page"><svg><use href="#d-devices"/></svg><span>My devices</span></a>
                <a class="nav-link" href="home.php#insights"><svg><use href="#d-chart"/></svg><span>Insights</span></a>
            </nav>
            <div class="sidebar-label sidebar-label--second">PREFERENCES</div>
            <nav class="side-nav" aria-label="Preferences">
                <a class="nav-link" href="home.php"><svg><use href="#d-settings"/></svg><span>Settings</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="help-card">
                    <span class="help-icon"><svg><use href="#d-devices"/></svg></span>
                    <strong>Your home, in sync.</strong>
                    <p>Keep an eye on every connected device.</p>
                    <a href="#device-table">View your devices <span>↗</span></a>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumbs"><span>Workspace</span><span class="crumb-slash">/</span><strong>My devices</strong></div>
                <div class="topbar-actions">
                    <a class="dashboard-home-link" href="home.php">Back to overview <svg><use href="#d-arrow"/></svg></a>
                    <div class="top-avatar" aria-hidden="true">Y</div>
                </div>
            </header>

            <div class="page-content dashboard-content">
                <section class="device-page-heading">
                    <div>
                        <div class="eyebrow"><span class="live-dot"></span> YOUR CONNECTED HOME</div>
                        <h1>My devices</h1>
                        <p class="welcome-copy">Manage, organize, and keep track of your smart devices.</p>
                    </div>
                    <button class="add-device-button" id="add-device" type="button">
                        <svg><use href="#d-plus"/></svg><span>Add device</span>
                    </button>
                </section>

                <section class="device-summary" aria-label="Device summary">
                    <article class="summary-card">
                        <span class="summary-icon summary-icon--orange"><svg><use href="#d-devices"/></svg></span>
                        <div><span class="summary-label">Total devices</span><strong id="total-count" aria-live="polite">0</strong></div>
                        <span class="summary-note">in your home</span>
                    </article>
                    <article class="summary-card">
                        <span class="summary-icon summary-icon--green"><i></i></span>
                        <div><span class="summary-label">Online</span><strong id="online-count" aria-live="polite">0</strong></div>
                        <span class="summary-note">ready to use</span>
                    </article>
                    <article class="summary-card">
                        <span class="summary-icon summary-icon--gray"><i></i></span>
                        <div><span class="summary-label">Needs attention</span><strong id="attention-count" aria-live="polite">0</strong></div>
                        <span class="summary-note">offline or paused</span>
                    </article>
                </section>

                <section class="panel device-manager-panel" aria-labelledby="device-list-title">
                    <div class="manager-heading">
                        <div>
                            <div class="manager-title-row"><h2 id="device-list-title">All devices</h2><span class="count-pill" id="filtered-count">0</span></div>
                            <p>Search your setup or narrow it down with filters.</p>
                        </div>
                        <span class="demo-badge"><i></i> UI prototype</span>
                    </div>

                    <div class="device-toolbar">
                        <label class="manager-search">
                            <svg><use href="#d-search"/></svg>
                            <input id="device-search" type="search" placeholder="Search name, room, or serial" aria-label="Search devices">
                        </label>
                        <label class="filter-field">
                            <span>Status</span>
                            <select id="status-filter" aria-label="Filter by status">
                                <option value="all">All statuses</option>
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </label>
                        <label class="filter-field">
                            <span>Type</span>
                            <select id="type-filter" aria-label="Filter by device type">
                                <option value="all">All types</option>
                                <option value="Climate">Climate</option>
                                <option value="Security">Security</option>
                                <option value="Lighting">Lighting</option>
                                <option value="Environment">Environment</option>
                                <option value="Power">Power</option>
                                <option value="Other">Other</option>
                            </select>
                        </label>
                        <label class="filter-field room-filter-field">
                            <span>Room</span>
                            <select id="room-filter" aria-label="Filter by room">
                                <option value="all">All rooms</option>
                            </select>
                        </label>
                        <button class="clear-filters" id="clear-filters" type="button">Clear</button>
                    </div>

                    <div class="table-wrap" id="device-table">
                        <table class="device-table">
                            <thead>
                                <tr>
                                    <th scope="col">Device</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Room</th>
                                    <th scope="col">Serial number</th>
                                    <th scope="col">Status</th>
                                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody id="device-rows"></tbody>
                        </table>
                        <div class="empty-devices" id="empty-devices" hidden>
                            <span class="empty-device-icon"><svg><use href="#d-filter"/></svg></span>
                            <strong id="empty-title">No devices found</strong>
                            <p id="empty-message">Try another search or clear your filters.</p>
                            <button id="empty-add-device" type="button">Add your first device</button>
                        </div>
                    </div>
                    <div class="table-footer"><span id="results-label" aria-live="polite">Showing 0 devices</span><span>Changes are temporary in this prototype.</span></div>
                </section>
                <p class="dashboard-toast" id="dashboard-toast" role="status" aria-live="polite"></p>
            </div>
        </main>
    </div>

    <dialog class="device-dialog" id="device-dialog" aria-labelledby="dialog-title">
        <form class="device-form" id="device-form" method="dialog">
            <div class="dialog-heading">
                <div><span class="dialog-eyebrow">DEVICE DETAILS</span><h2 id="dialog-title">Add a device</h2></div>
                <button class="dialog-close" id="close-dialog" type="button" aria-label="Close dialog"><svg><use href="#d-close"/></svg></button>
            </div>
            <input id="device-id" type="hidden">
            <label for="device-name">Device name</label>
            <input id="device-name" name="name" type="text" maxlength="80" placeholder="e.g. Living room thermostat" required>
            <div class="form-field-row">
                <div><label for="device-type">Type</label>
                    <select id="device-type" name="type" required>
                        <option value="Climate">Climate</option><option value="Security">Security</option><option value="Lighting">Lighting</option><option value="Environment">Environment</option><option value="Power">Power</option><option value="Other">Other</option>
                    </select>
                </div>
                <div><label for="device-status">Status</label>
                    <select id="device-status" name="status" required>
                        <option value="Online">Online</option><option value="Offline">Offline</option><option value="Maintenance">Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="form-field-row">
                <div><label for="device-room">Room</label><input id="device-room" name="room" type="text" maxlength="60" placeholder="e.g. Living room" required></div>
                <div><label for="device-serial">Serial number</label><input id="device-serial" name="serial" type="text" maxlength="40" placeholder="e.g. YI-2050" required></div>
            </div>
            <p class="form-error" id="form-error" role="alert" hidden></p>
            <div class="dialog-actions">
                <button class="cancel-button" id="cancel-dialog" type="button">Cancel</button>
                <button class="save-device-button" type="submit" id="save-device">Save device</button>
            </div>
        </form>
    </dialog>

    <script src="../assets/js/dashboard.js"></script>
</body>
</html>