<?php
require_once 'session_secure.php';
require_once 'security_headers.php';
require_once 'db.php';
require_once 'security_mode.php';
require_once 'validation.php';
require_once 'rate_limit.php';
require_once 'csrf.php'; // ← Tambahan penting

$error = "";

// Generate CSRF token — digunakan di form
$csrf_token = get_csrf_token();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CEK CSRF TOKEN (secure mode saja)
    if ($SECURITY_MODE === 'secure') {
        $token = $_POST['csrf_token'] ?? null;
        if (!validate_csrf_token($token)) {
            $error = "Sesi tidak valid. Silakan muat ulang halaman.";
        }
    }

    // gunakan filter_input + sanitasi
    if (!$error) {
        $rawUsername = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $rawPassword = filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        $username = sanitize_trim($rawUsername ?? '', 32);
        $password = sanitize_trim($rawPassword ?? '', 72);

        if ($SECURITY_MODE === 'secure') {

            // ========================
            // LOGIN AMAN + VALIDASI
            // ========================
            check_rate_limit(); 
            $errors = [];
            validate_username($username, $errors);
            validate_password($password, $errors);

            if (!empty($errors)) {
                $error = implode(' ', $errors);
            } else {
                $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                $user   = $result->fetch_assoc();

                reset_rate_limit();
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['username']  = $user['username'];
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Username atau password salah (secure mode).";
                    record_failed_attempt();
                }
            }

        } else {

            // ========================
            // LOGIN TIDAK AMAN (VULN)
            // ========================
            $sql    = "SELECT id, username, password FROM users 
                       WHERE username = '$username' AND password = '$password'";
            $result = $conn->query($sql);
            $user   = $result ? $result->fetch_assoc() : null;

            if ($user) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username']  = $user['username'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Login gagal (vulnerable mode). Query: $sql";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Artikel Form</title>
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

    <h2 class="card-title">Login</h2>

    <?php if ($error): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        
        <!-- CSRF TOKEN -->
        <?php if ($SECURITY_MODE === 'secure'): ?>
            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
        <?php endif; ?>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Username" maxlength="32">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Password" maxlength="72">
        </div>

        <button type="submit" class="btn-primary full">LOGIN</button>
    </form>

    <p class="auth-switch">
        Belum punya akun?
        <a href="register.php<?php echo $SECURITY_MODE ? '?mode='.$SECURITY_MODE : ''; ?>">Register</a>
    </p>

</div>

<script src="script.js"></script>
</body>
</html>