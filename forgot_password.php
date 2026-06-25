<?php
session_start();
require_once 'includes/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $token   = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $upd = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE email = ?");
            $upd->bind_param("sss", $token, $expires, $email);
            $upd->execute();

            // In a real app, email the link: reset_password.php?token=$token
            // For now, display it as a demo
            $reset_link = "http://localhost/pawvita/reset_password.php?token=" . $token;
            $success = "Reset link generated! In production, this would be emailed to you.<br>
                        <small>Demo link: <a href='$reset_link' style='color:#166534;'>$reset_link</a></small>";
        } else {
            // Generic message to prevent email enumeration
            $success = 'If that email exists in our system, a reset link has been sent.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawvita - Forgot Password</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">PAW<span>VITA</span></a>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
    <a href="login.php" class="nav-btn">Log In</a>
</nav>

<div class="hero" style="justify-content:center; text-align:center; padding: 40px 60px;">
    <div class="hero-text">
        <h1>Forgot your <span>password?</span></h1>
        <p>No worries! Enter your email and we'll send you a reset link.</p>
    </div>
</div>

<div class="page-body" style="justify-content:center; align-items:center; padding: 60px 20px;">
    <div class="form-panel" style="width:420px; border:1px solid #bbf7d0; border-radius:16px;">
        <h2>Reset Password</h2>
        <p class="subtitle">Enter the email linked to your account</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">&#9888; <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">&#128231; <?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="forgot_password.php">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       placeholder="you@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       required>
            </div>

            <button type="submit" class="btn-submit">SEND RESET LINK</button>
        </form>

        <p class="switch-link" style="margin-top:16px;">Remembered it? <a href="login.php">Back to Login</a></p>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2026 Pawvita &nbsp;|&nbsp; Privacy Policy &nbsp;|&nbsp; Terms of Service &nbsp;|&nbsp; pawvita.com</p>
</footer>
</body>
</html>
