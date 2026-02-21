<?php
require_once 'session_secure.php';
require_once 'security_headers.php';
require_once 'db.php';
require_once 'security_mode.php';
require_once 'validation.php';
require_once 'csrf.php'; // ← Tambahan penting

$error = "";
$success = "";

// Generate token
$csrf_token = get_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF validasi (secure mode)
    if ($SECURITY_MODE === 'secure') {
        $token = $_POST['csrf_token'] ?? null;
        if (!validate_csrf_token($token)) {
            $error = "Sesi tidak valid. Silakan muat ulang halaman.";
        }
    }

    if (!$error) {
        $full_name = sanitize_trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '', 100);
        $email     = sanitize_trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '', 100);
        $phone     = sanitize_trim(filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW) ?? '', 20);
        $username  = sanitize_trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '', 32);
        $password  = sanitize_trim(filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW) ?? '', 72);
        $confirm   = sanitize_trim(filter_input(INPUT_POST, 'confirm_password', FILTER_UNSAFE_RAW) ?? '', 72);

        if ($password !== $confirm) {
            $error = "Konfirmasi password tidak cocok.";
        } else {
            if ($SECURITY_MODE === 'secure') {

                // ========================
                // REGISTER MODE AMAN
                // ========================
                $errors = [];
                validate_full_name($full_name, $errors);
                validate_email_address($email, $errors);
                validate_phone($phone, $errors);
                validate_username($username, $errors);
                validate_password($password, $errors);

                if (!empty($errors)) {
                    $error = implode(' ', $errors);
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare(
                        "INSERT INTO users(full_name, email, phone, username, password)
                         VALUES (?, ?, ?, ?, ?)"
                    );
                    $stmt->bind_param("sssss", $full_name, $email, $phone, $username, $hash);

                    if ($stmt->execute()) {
                        $success = "Registrasi berhasil (secure). Silakan login.";
                        $error   = "";
                    } else {
                        $error = "Gagal registrasi (secure): " . $stmt->error;
                    }
                }

            } else {

                // ========================
                // REGISTER MODE RENTAN
                // ========================
                $sql = "INSERT INTO users(full_name, email, phone, username, password)
                        VALUES ('$full_name', '$email', '$phone', '$username', '$password')";

                if ($conn->query($sql) === TRUE) {
                    $success = "Registrasi berhasil (vulnerable). Silakan login.";
                } else {
                    $error = "Gagal registrasi (vulnerable): " . $conn->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Artikel Form</title>
    <link rel="stylesheet" href="styles.css">
    <script src="tab_session.js"></script>
</head>

<body class="auth-body">

<div class="mode-toggle-wrapper">
    <span>Security Mode:</span>
    <a href="?mode=secure" class="mode-btn <?php echo $SECURITY_MODE === 'secure' ? 'active' : ''; ?>">Secure</a>
    <a href="?mode=vulnerable" class="mode-btn <?php echo $SECURITY_MODE === 'vulnerable' ? 'active' : ''; ?>">Vulnerable</a>
</div>

<div class="card auth-card <?php echo $SECURITY_MODE === 'secure' ? '' : 'card-dark'; ?>">

    <h2 class="card-title">Register</h2>

    <!-- ERROR -->
    <?php if ($error): ?>
        <?php if ($SECURITY_MODE === 'vulnerable'): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php else: ?>
            <div class="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- SUCCESS -->
    <?php if ($success): ?>
        <div class="alert success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <!-- CSRF TOKEN -->
        <?php if ($SECURITY_MODE === 'secure'): ?>
            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endif; ?>

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required maxlength="100" placeholder="Full Name">
        </div>

        <div class="input-group">
            <label>E-mail</label>
            <input type="email" name="email" required maxlength="100" placeholder="E-mail">
        </div>

        <div class="input-group">
            <label>Phone</label>
            <input type="text" name="phone" maxlength="20" placeholder="Phone">
        </div>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required maxlength="32" placeholder="Username">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required maxlength="72" placeholder="Password">
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required maxlength="72" placeholder="Confirm Password">
        </div>

        <button type="submit" class="btn-primary full">Register</button>
    </form>

    <p class="auth-switch">
        Sudah punya akun?
        <a href="login.php<?php echo $SECURITY_MODE ? '?mode='.$SECURITY_MODE : ''; ?>">Login</a>
    </p>

</div>

<script src="script.js"></script>
</body>
</html>