<?php
// if (!isset($_SESSION['userID'])) {
//     header("Location: /index.php");
// }

$homeDashboard = $homeDashboard ?? [
    'user_name' => 'Jamie Davis',
    'devices' => [
        ['name' => 'Thermostat', 'room' => 'Living room', 'icon' => 'temp', 'tone' => 'orange', 'online' => true, 'enabled' => true, 'reading' => '23.6°C', 'detail' => 'Auto mode'],
        ['name' => 'Smart light', 'room' => 'Bedroom', 'icon' => 'sun', 'tone' => 'yellow', 'online' => true, 'enabled' => true, 'reading' => 'Warm white', 'detail' => 'Brightness · 72%'],
        ['name' => 'Air quality', 'room' => 'Kitchen', 'icon' => 'wifi', 'tone' => 'blue', 'online' => true, 'enabled' => true, 'reading' => 'Good', 'detail' => 'CO₂ · 612 ppm'],
        ['name' => 'Smart lock', 'room' => 'Front door', 'icon' => 'shield', 'tone' => 'violet', 'online' => false, 'enabled' => false, 'reading' => 'Reconnect', 'detail' => 'Last seen · 2 hours ago'],
    ],
];
$devices = $homeDashboard['devices'];
$deviceCount = count($devices);
$onlineDeviceCount = count(array_filter($devices, static fn(array $device): bool => $device['online']));
$firstName = explode(' ', trim($homeDashboard['user_name']))[0] ?? '';
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f6f8">
    <title>Home | YouIOT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/images/youiot-favicon.png">
    <link rel="stylesheet" href="../assets/css/home.css">
    <?php if (is_file(__DIR__ . '/../assets/css/home.utilities.css')): ?>
        <link rel="stylesheet" href="../assets/css/home.utilities.css">
    <?php endif; ?>
    <link rel="stylesheet" href="../assets/css/typography.css">
</head>
<body class="page-home">
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></symbol>
        <symbol id="i-cpu" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4M10 10h4v4h-4z"/></symbol>
        <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 6-7"/></symbol>
        <symbol id="i-map" viewBox="0 0 24 24"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15m6-12v15"/></symbol>
        <symbol id="i-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.4-2.4L7.5 15a8 8 0 0 1 0-1.9L6.1 12l1.4-2.4 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 1.9Z"/></symbol>
        <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></symbol>
        <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></symbol>
        <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="m7 17 10-10M7 7h10v10"/></symbol>
        <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
        <symbol id="i-temp" viewBox="0 0 24 24"><path d="M14 14.8V5a3 3 0 0 0-6 0v9.8a5 5 0 1 0 6 0Z"/><path d="M11 11v6"/></symbol>
        <symbol id="i-drop" viewBox="0 0 24 24"><path d="M12 3.5S5.5 11 5.5 15a6.5 6.5 0 0 0 13 0c0-4-6.5-11.5-6.5-11.5Z"/><path d="M9 16a3 3 0 0 0 3 3"/></symbol>
        <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-3 8h7l-6 12 1-9H5z"/></symbol>
        <symbol id="i-wifi" viewBox="0 0 24 24"><path d="M5 9a11 11 0 0 1 14 0m-11 4a6 6 0 0 1 8 0m-5 4a1.5 1.5 0 0 1 2 0"/><circle cx="12" cy="19" r="1"/></symbol>
        <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></symbol>
        <symbol id="i-moon" viewBox="0 0 24 24"><path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></symbol>
        <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    </svg>

    <div class="app-shell" id="overview">
        <aside class="sidebar">
            <a class="brand" href="#overview" aria-label="YouIOT home">
                <img class="brand-wordmark" src="../assets/images/youiot-logo.png" alt="YouIOT">
                <img class="brand-mark" src="../assets/images/youiot-favicon.png" alt="">
            </a>
            <div class="sidebar-label">WORKSPACE</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a class="nav-link is-active" href="#overview"><svg><use href="#i-grid"/></svg><span>Overview</span></a>
                <a class="nav-link" href="dashboard.php"><svg><use href="#i-cpu"/></svg><span>My devices</span><span class="nav-count"><?= $deviceCount ?></span></a>
                <a class="nav-link" href="#insights"><svg><use href="#i-chart"/></svg><span>Insights</span></a>
                <a class="nav-link" href="#rooms"><svg><use href="#i-map"/></svg><span>Rooms</span></a>
            </nav>
            <div class="sidebar-label sidebar-label--second">PREFERENCES</div>
            <nav class="side-nav" aria-label="Preferences">
                <a class="nav-link" href="#settings"><svg><use href="#i-settings"/></svg><span>Settings</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="help-card">
                    <span class="help-icon"><svg><use href="#i-shield"/></svg></span>
                    <strong>Your home, in sync.</strong>
                    <p>All systems are looking good.</p>
                    <a href="#devices">View device health <span>↗</span></a>
                </div>
                <div class="profile">
                    <div class="avatar">JD</div>
                    <a class="profile-copy" href="profile.html"><strong><?= $escape($homeDashboard['user_name']) ?></strong><span>Home owner</span></a>
                    <button class="more-button" type="button" aria-label="Profile options">···</button>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumbs"><span>Workspace</span><span class="crumb-slash">/</span><strong>Overview</strong></div>
                <div class="topbar-actions">
                    <label class="search-box">
                        <svg><use href="#i-search"/></svg>
                        <input id="device-search" type="search" placeholder="Search devices" aria-label="Search devices">
                        <kbd>⌘ K</kbd>
                    </label>
                    <button class="icon-button notification-button" type="button" aria-label="Notifications">
                        <svg><use href="#i-bell"/></svg><span class="notification-dot"></span>
                    </button>
                    <div class="top-avatar" aria-label="Jamie Davis">JD</div>
                </div>
            </header>

            <div class="page-content">
                <section class="welcome-row">
                    <div>
                        <div class="eyebrow"><span class="live-dot"></span> YOUR HOME IS RUNNING SMOOTHLY</div>
                        <h1>Good morning, <?= $escape($firstName) ?> <span class="wave">✳</span></h1>
                        <p class="welcome-copy">Here’s what’s happening around your home today.</p>
                    </div>
                    <div class="today-chip"><svg><use href="#i-sun"/></svg><span>Tuesday, May 27</span><span class="chip-divider"></span><strong>Sunny, 24°</strong></div>
                </section>

                <section class="hero-card" aria-label="Home status">
                    <div class="hero-copy">
                        <span class="hero-kicker">YOUR SPACE, AT A GLANCE</span>
                        <h2>A little more comfort.<br> A lot more <span>control.</span></h2>
                        <p>Your home is just the way you like it.</p>
                        <a href="#devices" class="hero-link">Explore your devices <svg><use href="#i-arrow-right"/></svg></a>
                    </div>
                    <div class="hero-art" aria-hidden="true">
                        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                        <div class="hero-center"><img src="../assets/images/youiot-favicon.png" alt=""></div>
                        <span class="orbit-node node-one"><svg><use href="#i-temp"/></svg></span>
                        <span class="orbit-node node-two"><svg><use href="#i-bolt"/></svg></span>
                        <span class="orbit-node node-three"><svg><use href="#i-wifi"/></svg></span>
                        <span class="hero-spark spark-one"></span><span class="hero-spark spark-two"></span>
                    </div>
                    <div class="hero-glow"></div>
                </section>

                <section class="stats-grid" aria-label="Home summary">
                    <article class="stat-card tw-card-shadow">
                        <div class="stat-top"><span class="stat-icon icon-orange"><svg><use href="#i-cpu"/></svg></span><span class="stat-tag"><i></i> <?= $onlineDeviceCount ?> online</span></div>
                        <p class="stat-label">Devices online</p>
                        <div class="stat-value"><?= sprintf('%02d', $onlineDeviceCount) ?> <span class="stat-unit">of <?= sprintf('%02d', $deviceCount) ?></span></div>
                        <div class="stat-foot"><span class="mini-bars bars-orange"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span><?= $deviceCount - $onlineDeviceCount ?> device<?= $deviceCount - $onlineDeviceCount === 1 ? '' : 's' ?> need<?= $deviceCount - $onlineDeviceCount === 1 ? 's' : '' ?> attention</span></div>
                    </article>
                    <article class="stat-card tw-card-shadow">
                        <div class="stat-top"><span class="stat-icon icon-blue"><svg><use href="#i-temp"/></svg></span><span class="stat-trend"><svg><use href="#i-arrow-up"/></svg> 1.2°</span></div>
                        <p class="stat-label">Living room</p>
                        <div class="stat-value">23.6<span class="stat-unit">°C</span></div>
                        <div class="stat-foot"><span class="mini-bars bars-blue"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span>Comfort range · 20–25°</span></div>
                    </article>
                    <article class="stat-card tw-card-shadow">
                        <div class="stat-top"><span class="stat-icon icon-cyan"><svg><use href="#i-drop"/></svg></span><span class="stat-trend trend-down">Optimal</span></div>
                        <p class="stat-label">Humidity</p>
                        <div class="stat-value">48<span class="stat-unit">%</span></div>
                        <div class="stat-foot"><span class="mini-bars bars-cyan"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span>Healthy indoor air</span></div>
                    </article>
                    <article class="stat-card tw-card-shadow">
                        <div class="stat-top"><span class="stat-icon icon-violet"><svg><use href="#i-bolt"/></svg></span><span class="stat-trend"><svg><use href="#i-arrow-up"/></svg> 8%</span></div>
                        <p class="stat-label">Energy today</p>
                        <div class="stat-value">12.4<span class="stat-unit"> kWh</span></div>
                        <div class="stat-foot"><span class="mini-bars bars-violet"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span><span>Less than yesterday</span></div>
                    </article>
                </section>

                <section class="dashboard-grid" id="insights">
                    <article class="panel energy-panel tw-card-shadow">
                        <div class="panel-heading">
                            <div><h2>Energy usage</h2><p>Your home’s consumption over time</p></div>
                            <button class="select-button" type="button">Today <span>⌄</span></button>
                        </div>
                        <div class="chart-summary"><strong>12.4 <small>kWh</small></strong><span class="chart-compare"><span class="compare-dot"></span> 8% less than yesterday</span></div>
                        <div class="chart-wrap">
                            <div class="y-axis"><span>1.5</span><span>1.0</span><span>0.5</span><span>0</span></div>
                            <svg class="usage-chart" viewBox="0 0 680 168" preserveAspectRatio="none" role="img" aria-label="Energy usage chart from midnight to 8 PM">
                                <defs><linearGradient id="chart-fill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#ff671f" stop-opacity=".2"/><stop offset="1" stop-color="#ff671f" stop-opacity="0"/></linearGradient></defs>
                                <path class="grid-line" d="M0 16H680M0 58H680M0 100H680M0 142H680"/>
                                <path class="chart-area" d="M0 126 C25 125 35 113 55 116 S90 134 112 112 S145 93 170 104 S202 117 228 86 S266 84 288 98 S318 118 342 91 S380 70 402 79 S433 96 455 68 S491 55 514 71 S550 101 572 69 S611 50 630 61 S661 77 680 38 L680 155 L0 155Z"/>
                                <path class="chart-line" d="M0 126 C25 125 35 113 55 116 S90 134 112 112 S145 93 170 104 S202 117 228 86 S266 84 288 98 S318 118 342 91 S380 70 402 79 S433 96 455 68 S491 55 514 71 S550 101 572 69 S611 50 630 61 S661 77 680 38"/>
                                <circle class="chart-point" cx="455" cy="68" r="4"/>
                            </svg>
                        </div>
                        <div class="x-axis"><span>12 AM</span><span>4 AM</span><span>8 AM</span><span>12 PM</span><span>4 PM</span><span>8 PM</span></div>
                        <div class="chart-legend"><span><i class="legend-line"></i> Energy used</span><span><i class="legend-dash"></i> Daily average</span></div>
                    </article>

                    <article class="panel comfort-panel tw-card-shadow">
                        <div class="panel-heading"><div><h2>Home comfort</h2><p>Indoor conditions</p></div><button class="round-more" type="button" aria-label="More comfort options">···</button></div>
                        <div class="comfort-score">
                            <svg viewBox="0 0 120 120" role="img" aria-label="Comfort score 86 out of 100">
                                <circle class="score-track" cx="60" cy="60" r="48"/>
                                <circle class="score-value" cx="60" cy="60" r="48"/>
                            </svg>
                            <div class="score-copy"><strong>86</strong><span>Excellent</span></div>
                        </div>
                        <p class="comfort-note">Your indoor air feels just right. Keep it up!</p>
                        <div class="comfort-details">
                            <div><span class="condition-label"><i class="condition-temp"></i>Temperature</span><strong>23.6°</strong></div>
                            <div><span class="condition-label"><i class="condition-humidity"></i>Humidity</span><strong>48%</strong></div>
                        </div>
                    </article>
                </section>

                <section class="panel devices-panel tw-card-shadow" id="devices">
                    <div class="panel-heading devices-heading">
                        <div>
                            <div class="heading-with-count"><h2>Your devices</h2><span class="count-pill"><?= $deviceCount ?></span></div>
                            <p>Quickly check in on your connected home</p>
                        </div>
                        <a class="text-link" href="#devices">View all devices <svg><use href="#i-arrow-right"/></svg></a>
                    </div>
                    <div class="device-grid">
                        <?php foreach ($devices as $device): ?>
                            <?php $deviceIsOnline = (bool) $device['online']; ?>
                            <article class="device-card tw-card-shadow<?= $deviceIsOnline ? '' : ' device-card--offline' ?>" data-device-name="<?= $escape(strtolower($device['room'] . ' ' . $device['name'])) ?>">
                                <div class="device-card-top">
                                    <span class="device-symbol device-symbol--<?= $escape($device['tone']) ?>"><svg><use href="#i-<?= $escape($device['icon']) ?>"/></svg></span>
                                    <span class="device-state<?= $deviceIsOnline ? '' : ' state-offline' ?>"><i></i> <?= $deviceIsOnline ? 'Online' : 'Offline' ?></span>
                                </div>
                                <div class="device-name-row">
                                    <div><h3><?= $escape($device['name']) ?></h3><span><?= $escape($device['room']) ?></span></div>
                                    <button class="toggle<?= $device['enabled'] ? ' is-on' : '' ?>" type="button" role="switch" aria-checked="<?= $device['enabled'] ? 'true' : 'false' ?>" aria-label="<?= $device['enabled'] ? 'Turn off ' : 'Turn on ' ?><?= $escape($device['name']) ?>"><span></span></button>
                                </div>
                                <div class="device-reading"><?= $escape($device['reading']) ?><small><?= $escape($device['detail']) ?></small></div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="empty-search" hidden>No devices match your search.</p>
                </section>

                <footer class="page-footer"><span><span class="footer-pulse"></span> Everything is up to date</span><span>Last synced just now</span></footer>
            </div>
        </main>
    </div>
    <script src="../assets/js/home.js"></script>
</body>
</html>
