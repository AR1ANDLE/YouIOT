<?php
if (isset($_SESSION['userID'])) {
    header("Location: /index.php");
    exit;
}

$registerError = isset($registerError) && is_string($registerError) ? $registerError : null;
$nameValue = isset($nameValue) && is_string($nameValue) ? $nameValue : '';
$emailValue = isset($emailValue) && is_string($emailValue) ? $emailValue : '';
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f6f8">
    <title>Create account | YouIOT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/images/youiot-favicon.png">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="stylesheet" href="../assets/css/register.css">
    <?php if (is_file(__DIR__ . '/../assets/css/home.utilities.css')): ?>
        <link rel="stylesheet" href="../assets/css/home.utilities.css">
    <?php endif; ?>
    <link rel="stylesheet" href="../assets/css/typography.css">
</head>
<body class="page-register">
    <main class="auth-page">
        <div class="auth-shell register-shell">
            <section class="auth-visual" aria-label="YouIOT smart home">
                <a class="auth-brand" href="/index.php" aria-label="YouIOT home">
                    <img src="../assets/images/youiot-logo.png" alt="YouIOT">
                </a>

                <div class="visual-orbit" aria-hidden="true">
                    <span class="visual-ring visual-ring--outer"></span>
                    <span class="visual-ring visual-ring--inner"></span>
                    <span class="visual-icon visual-icon--sensor">
                        <svg viewBox="0 0 24 24"><path d="M12 3.5S5.5 11 5.5 15a6.5 6.5 0 0 0 13 0c0-4-6.5-11.5-6.5-11.5Z"/><path d="M9 16a3 3 0 0 0 3 3"/></svg>
                    </span>
                    <span class="visual-icon visual-icon--wifi">
                        <svg viewBox="0 0 24 24"><path d="M5 9a11 11 0 0 1 14 0m-11 4a6 6 0 0 1 8 0m-5 4a1.5 1.5 0 0 1 2 0"/><circle cx="12" cy="19" r="1"/></svg>
                    </span>
                    <span class="visual-icon visual-icon--energy">
                        <svg viewBox="0 0 24 24"><path d="m13 2-3 8h7l-6 12 1-9H5z"/></svg>
                    </span>
                    <span class="visual-core"><img src="../assets/images/youiot-favicon.png" alt=""></span>
                    <span class="visual-spark visual-spark--one"></span>
                    <span class="visual-spark visual-spark--two"></span>
                </div>

                <div class="visual-copy">
                    <span class="visual-eyebrow"><i></i> A BETTER WAY TO CONNECT</span>
                    <h1>Make room for<br>a smarter routine.</h1>
                    <p>Bring your devices together and make everyday comfort feel effortless.</p>
                </div>

                <div class="visual-footer">
                    <span class="secure-mark">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <span><strong>Start with your home.</strong><small>Add devices and make it your own.</small></span>
                    <span class="footer-status"><i></i> YOU IOT</span>
                </div>
                <span class="auth-glow" aria-hidden="true"></span>
            </section>

            <section class="auth-panel register-panel" aria-labelledby="register-title">
                <div class="auth-content register-content">
                    <a class="mobile-brand" href="/index.php" aria-label="YouIOT home">
                        <img src="../assets/images/youiot-logo.png" alt="YouIOT">
                    </a>
                    <div class="form-intro">
                        <span class="form-eyebrow">GET STARTED</span>
                        <h2 id="register-title">Create your account</h2>
                        <p>Set up your YouIOT account and bring your home together.</p>
                    </div>

                    <?php if ($registerError !== null && $registerError !== ''): ?>
                        <div class="form-alert" role="alert">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
                            <span><?= $escape($registerError) ?></span>
                        </div>
                    <?php endif; ?>

                    <form class="login-form register-form" method="post" autocomplete="on">
                        <label class="field-label" for="full-name">Full name</label>
                        <div class="input-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
                            <input id="full-name" name="name" type="text" value="<?= $escape($nameValue) ?>" placeholder="Your name" autocomplete="name" maxlength="120" required>
                        </div>

                        <label class="field-label" for="email">Email address</label>
                        <div class="input-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input id="email" name="email" type="email" value="<?= $escape($emailValue) ?>" placeholder="you@example.com" autocomplete="email" required>
                        </div>

                        <label class="field-label" for="password">Password</label>
                        <div class="input-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="password" name="password" type="password" placeholder="Create a password" autocomplete="new-password" minlength="8" required>
                            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="password">
                                <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/></svg>
                            </button>
                        </div>
                        <p class="password-hint">Use at least 8 characters.</p>

                        <label class="field-label" for="confirm-password">Confirm password</label>
                        <div class="input-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="confirm-password" name="confirm_password" type="password" placeholder="Enter your password again" autocomplete="new-password" required>
                            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" aria-controls="confirm-password">
                                <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a14 14 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/></svg>
                            </button>
                        </div>

                        <label class="register-consent">
                            <input type="checkbox" name="home_authorized" value="1" required>
                            <span class="custom-check" aria-hidden="true"></span>
                            <span>I’m authorized to create an account for this home.</span>
                        </label>

                        <button class="submit-button" type="submit">
                            <span>Create account</span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </button>
                    </form>

                    <p class="register-login">Already have an account? <a href="login.php">Sign in</a></p>
                    <p class="privacy-note"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg> Your connection is protected and private.</p>
                </div>
            </section>
        </div>
    </main>
    <script src="../assets/js/register.js"></script>
</body>
</html>
