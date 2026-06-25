<?php
session_start();
require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header("Location: pages/dashboard.php");
                exit;
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawvita - Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">PAW<span>VITA</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
    <a href="register.php" class="nav-btn">Sign Up Free</a>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <h1>Your pup deserves<br>the <span>healthiest life.</span></h1>
        <p>Premium vitamins and nutrition for your beloved dogs.<br>Sign in to manage your pet's health plan.</p>
    </div>
    <div class="hero-img">
        <svg width="280" height="160" viewBox="0 0 280 160" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Owner -->
            <rect x="145" y="18" width="22" height="54" rx="11" fill="#fde68a"/>
            <ellipse cx="156" cy="14" rx="16" ry="16" fill="#fcd34d"/>
            <circle cx="150" cy="8" rx="4" ry="4" fill="#fbbf24"/>
            <circle cx="162" cy="8" rx="4" ry="4" fill="#fbbf24"/>
            <ellipse cx="149" cy="7" rx="2" ry="2" fill="#92400e"/>
            <ellipse cx="161" cy="7" rx="2" ry="2" fill="#92400e"/>
            <ellipse cx="156" cy="15" rx="5" ry="3" fill="#f97316" opacity="0.4"/>
            <path d="M144 21 Q140 28 145 31" stroke="#f97316" stroke-width="2" fill="none"/>
            <rect x="167" y="36" width="7" height="26" rx="3.5" fill="#fde68a"/>
            <rect x="142" y="70" width="9" height="26" rx="4.5" fill="#fcd34d"/>
            <rect x="156" y="70" width="9" height="26" rx="4.5" fill="#fcd34d"/>
            <rect x="142" y="56" width="12" height="4" rx="2" fill="#f59e0b"/>
            <!-- Dog 1 - big -->
            <ellipse cx="72" cy="122" rx="40" ry="20" fill="#4ade80"/>
            <ellipse cx="60" cy="100" rx="13" ry="10" fill="#22c55e"/>
            <ellipse cx="84" cy="97" rx="13" ry="10" fill="#22c55e"/>
            <ellipse cx="72" cy="94" rx="17" ry="14" fill="#16a34a"/>
            <circle cx="66" cy="88" rx="4" ry="4" fill="#fff"/>
            <circle cx="78" cy="88" rx="4" ry="4" fill="#fff"/>
            <circle cx="67" cy="88.5" rx="2" ry="2" fill="#1e293b"/>
            <circle cx="79" cy="88.5" rx="2" ry="2" fill="#1e293b"/>
            <ellipse cx="72" cy="96" rx="5" ry="3.5" fill="#1e293b"/>
            <ellipse cx="72" cy="102" rx="4" ry="4.5" fill="#f87171"/>
            <rect x="67" y="118" width="10" height="18" rx="5" fill="#fbbf24"/>
            <ellipse cx="55" cy="119" rx="9" ry="6" fill="#22c55e" transform="rotate(-20 55 119)"/>
            <ellipse cx="91" cy="119" rx="9" ry="6" fill="#22c55e" transform="rotate(20 91 119)"/>
            <!-- Dog 2 - small beside owner -->
            <ellipse cx="196" cy="126" rx="32" ry="16" fill="#4ade80"/>
            <ellipse cx="187" cy="111" rx="11" ry="8" fill="#22c55e"/>
            <ellipse cx="205" cy="109" rx="11" ry="8" fill="#22c55e"/>
            <ellipse cx="196" cy="106" rx="14" ry="12" fill="#16a34a"/>
            <circle cx="191" cy="101" rx="3.5" ry="3.5" fill="#fff"/>
            <circle cx="201" cy="101" rx="3.5" ry="3.5" fill="#fff"/>
            <circle cx="191.8" cy="101.4" rx="1.8" ry="1.8" fill="#1e293b"/>
            <circle cx="201.8" cy="101.4" rx="1.8" ry="1.8" fill="#1e293b"/>
            <ellipse cx="196" cy="108" rx="4" ry="3" fill="#1e293b"/>
            <ellipse cx="196" cy="113" rx="3" ry="4" fill="#f87171"/>
            <rect x="191" y="122" width="9" height="16" rx="4.5" fill="#fbbf24"/>
            <ellipse cx="183" cy="123" rx="7" ry="5" fill="#22c55e" transform="rotate(-20 183 123)"/>
            <ellipse cx="211" cy="123" rx="7" ry="5" fill="#22c55e" transform="rotate(20 211 123)"/>
            <!-- Leash from owner to dog 2 -->
            <path d="M152 68 Q168 90 182 108" stroke="#86efac" stroke-width="2.5" stroke-dasharray="5 3" fill="none"/>
            <circle cx="182" cy="108" rx="4" ry="4" fill="#22c55e"/>
        </svg>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="page-body">
    <!-- Left info panel -->
    <div class="left-info">
        <h3>&#128054; Why choose Pawvita?</h3>
        <ul class="feature-list">
            <li>
                <div class="icon">&#10003;</div>
                Vet-approved vitamin formulas for all dog breeds
            </li>
            <li>
                <div class="icon">&#9733;</div>
                Personalized nutrition plans per dog
            </li>
            <li>
                <div class="icon">&#128666;</div>
                Fast delivery across the Philippines
            </li>
            <li>
                <div class="icon">&#128200;</div>
                Track your pup's health progress online
            </li>
        </ul>
        <div class="promo-box">
            <p>&#127881; New members get 20% off!</p>
            <span>Use code <strong>PAWVITA20</strong> on your first order.</span>
        </div>
    </div>

    <!-- Login form panel -->
    <div class="form-panel">
        <h2>Welcome back!</h2>
        <p class="subtitle">Sign in to your Pawvita account</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">&#9888; <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       placeholder="you@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                    <button type="button" class="toggle-pw" onclick="togglePw('password', this)">&#128065;</button>
                </div>
            </div>

            <div class="forgot-row">
                <a href="forgot_password.php">Forgot your password?</a>
            </div>

            <button type="submit" class="btn-submit">LOG IN</button>
        </form>

        <div class="or-divider">
            <div class="line"></div>
            <span>or sign in with</span>
            <div class="line"></div>
        </div>

        <div class="social-row">
            <a href="#" class="social-btn">
                <svg width="16" height="16" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Google
            </a>
            <a href="#" class="social-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                Facebook
            </a>
        </div>

        <p class="switch-link">Don't have an account? <a href="register.php">Create one free</a></p>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p>&copy; 2026 Pawvita &nbsp;|&nbsp; Privacy Policy &nbsp;|&nbsp; Terms of Service &nbsp;|&nbsp; pawvita.com</p>
</footer>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '&#128683;';
    } else {
        input.type = 'password';
        btn.innerHTML = '&#128065;';
    }
}
</script>
</body>
</html>
