<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f6f8">
    <title>Profile | YouIOT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/images/youiot-favicon.png">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/profile.css">
    <link rel="stylesheet" href="../assets/css/typography.css">
</head>
<body class="page-profile">
    <svg class="profile-icons" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="p-overview" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></symbol>
        <symbol id="p-devices" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/></symbol>
        <symbol id="p-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></symbol>
        <symbol id="p-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="m16.5 3.5 4 4L9 19l-5 1 1-5z"/></symbol>
        <symbol id="p-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></symbol>
        <symbol id="p-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
    </svg>

    <div class="app-shell" id="top">
        <aside class="sidebar">
            <a class="brand" href="home.php" aria-label="YouIOT home">
                <img class="brand-wordmark" src="../assets/images/youiot-logo.png" alt="YouIOT">
                <img class="brand-mark" src="../assets/images/youiot-favicon.png" alt="">
            </a>
            <div class="sidebar-label">WORKSPACE</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a class="nav-link" href="home.php"><svg><use href="#p-overview"/></svg><span>Overview</span></a>
                <a class="nav-link" href="dashboard.php"><svg><use href="#p-devices"/></svg><span>My devices</span></a>
                <a class="nav-link is-active" href="profile.html" aria-current="page"><svg><use href="#p-user"/></svg><span>Profile</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="help-card">
                    <span class="help-icon"><svg><use href="#p-bell"/></svg></span>
                    <strong>Stay in the loop.</strong>
                    <p>Choose how your home keeps you updated.</p>
                    <a href="#preferences">Manage alerts <span>↗</span></a>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumbs"><span>Workspace</span><span class="crumb-slash">/</span><strong>Profile</strong></div>
                <div class="topbar-actions">
                    <a class="profile-back-link" href="home.php">Back to overview <svg><use href="#p-arrow"/></svg></a>
                    <div class="top-avatar" id="profile-top-avatar" aria-hidden="true">JD</div>
                </div>
            </header>

            <div class="page-content profile-content">
                <section class="profile-page-heading">
                    <div class="eyebrow"><span class="live-dot"></span> YOUR ACCOUNT</div>
                    <h1>Profile</h1>
                    <p class="welcome-copy">A few details to make your YouIOT experience yours.</p>
                </section>

                <div class="profile-layout">
                    <section class="panel profile-card" aria-labelledby="profile-details-title">
                        <div class="profile-card-heading">
                            <div class="profile-identity">
                                <div class="profile-large-avatar" id="profile-large-avatar">JD</div>
                                <div>
                                    <h2 id="profile-display-name">Jamie Davis</h2>
                                    <p>Home owner</p>
                                </div>
                            </div>
                            <span class="preview-tag">PROFILE</span>
                        </div>

                        <div class="profile-section-heading">
                            <div><h3 id="profile-details-title">Personal details</h3><p>Update your basic account information.</p></div>
                            <button class="edit-profile-button" id="edit-profile" type="button"><svg><use href="#p-edit"/></svg><span>Edit details</span></button>
                        </div>

                        <form id="profile-form" class="profile-form">
                            <label>
                                <span>Full name</span>
                                <input id="profile-name" name="name" type="text" value="Jamie Davis" autocomplete="name" maxlength="120" disabled required>
                            </label>
                            <label>
                                <span>Email address</span>
                                <input id="profile-email" name="email" type="email" value="jamie@example.com" autocomplete="email" disabled required>
                            </label>
                            <p class="profile-form-note" id="profile-form-note" role="status" hidden></p>
                            <div class="profile-form-actions" id="profile-form-actions" hidden>
                                <button class="profile-cancel-button" id="cancel-profile-edit" type="button">Cancel</button>
                                <button class="profile-save-button" type="submit">Save changes</button>
                            </div>
                        </form>
                    </section>

                    <section class="panel preference-card" id="preferences" aria-labelledby="preferences-title">
                        <div class="preference-heading">
                            <span class="preference-icon"><svg><use href="#p-bell"/></svg></span>
                            <span class="preview-tag">PREFERENCE</span>
                        </div>
                        <h2 id="preferences-title">Device alerts</h2>
                        <p>Get a heads-up when a connected device needs your attention.</p>
                        <div class="preference-row">
                            <span><strong>Email notifications</strong><small>Device status and important alerts</small></span>
                            <button class="preference-toggle is-enabled" id="email-alerts" type="button" role="switch" aria-checked="true" aria-label="Turn email notifications off"><span></span></button>
                        </div>
                        <p class="preference-feedback" id="preference-feedback" aria-live="polite">Notifications are on.</p>
                    </section>
                </div>

                <p class="profile-disclaimer">Profile edits and preferences are a page preview and aren’t saved yet.</p>
            </div>
        </main>
    </div>
    <script src="../assets/js/profile.js"></script>
</body>
</html>