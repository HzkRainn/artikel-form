<?php
require_once 'session_secure.php';
require_once 'security_headers.php';
require_once 'db.php';
require_once 'security_mode.php';
require_once 'validation.php';
require_once 'error_safe.php';

$username = $_SESSION['username'] ?? 'User';

// HANDLE CREATE & UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = strip_control_chars(trim($_POST['title'] ?? ''));
    $content = strip_control_chars(trim($_POST['content'] ?? ''));
    $user_id = $_SESSION['user_id'];

    if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $errors = [];
    validate_article_title($title, $errors);
    validate_article_content($content, $errors);

    if (!empty($errors)) {
        echo "<div class='alert'>" . htmlspecialchars(implode(' ', $errors)) . "</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO articles(title, content, author_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $content, $user_id);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}

    if (isset($_POST['action']) && $_POST['action'] === 'update') {

    // FIX: Ambil ID artikel yang ingin diupdate
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    $errors = [];
    validate_article_title($title, $errors);
    validate_article_content($content, $errors);

    if (!empty($errors)) {
        echo "<div class='alert'>" . htmlspecialchars(implode(' ', $errors)) . "</div>";
    } else {

        // FIXED: Update sekarang punya ID valid
        $stmt = $conn->prepare("
            UPDATE articles 
            SET title = ?, content = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->bind_param("ssi", $title, $content, $id);
        $stmt->execute();

        header("Location: index.php");
        exit;
    }
}
}

// HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php");
    exit;
}

// AMBIL DATA ARTIKEL
// HANDLE SEARCH
$q_raw = $_GET['q'] ?? '';
$q = trim($q_raw);

// Jika ada pencarian
if ($q !== '') {

    if ($SECURITY_MODE === 'secure') {

        // ================================
        // SEARCH MODE AMAN (prepared stmt)
        // ================================
        $like = "%" . $q . "%";

        $stmt = $conn->prepare(
            "SELECT a.*, u.username AS author 
             FROM articles a
             LEFT JOIN users u ON a.author_id = u.id
             WHERE a.title LIKE ? OR a.content LIKE ?
             ORDER BY a.created_at DESC"
        );
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $articles = $stmt->get_result();

    } else {

        // ==================================
        // SEARCH MODE TIDAK AMAN (vulnerable)
        // NO VALIDASI — RAW SQL CONCATENATION
        // ==================================
        $sql = "
            SELECT a.*, u.username AS author 
            FROM articles a
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.title LIKE '%$q%' OR a.content LIKE '%$q%'
            ORDER BY a.created_at DESC";

        // query raw → rentan SQL Injection
        $articles = $conn->query($sql);
    }

} else {
    // TANPA SEARCH → tampilkan semua artikel
    $articles = $conn->query(
        "SELECT a.*, u.username as author
         FROM articles a
         LEFT JOIN users u ON a.author_id = u.id
         ORDER BY a.created_at DESC"
    );
}

$editArticle = null;

if (isset($_GET['edit'])) {
    $id  = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editArticle = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Artikel</title>
    <link rel="stylesheet" href="styles.css">
    <script src="tab_session.js"></script>
</head>
<body class="main-body">
<header class="top-bar">
    <div class="brand">Artikel Form</div>
    <div class="top-right">
        <button id="themeToggle" class="mode-btn">Dark / Light</button>
        <span class="user-badge">Hi, <?php echo htmlspecialchars($username); ?></span>
        <a href="logout.php" class="btn-secondary">Logout</a>
    </div>
</header>

<main class="main-wrapper">
    <section class="card article-form">
        <h2><?php echo $editArticle ? 'Edit Artikel' : 'Tambah Artikel'; ?></h2>
        <form method="POST">
            <div class="input-group">
                <label>Judul Artikel</label>
                <input type="text" name="title" required
                       value="<?php echo $editArticle ? htmlspecialchars($editArticle['title']) : ''; ?>">
            </div>
            <div class="input-group">
                <label>Isi Singkat</label>
                <textarea name="content" rows="4" required><?php
                    echo $editArticle ? htmlspecialchars($editArticle['content']) : '';
                ?></textarea>
            </div>
            <?php if ($editArticle): ?>
                <input type="hidden" name="id" value="<?php echo (int)$editArticle['id']; ?>">
                <button type="submit" name="action" value="update" class="btn-primary">Update</button>
                <a href="index.php" class="btn-secondary">Batal</a>
            <?php else: ?>
                <button type="submit" name="action" value="add" class="btn-primary">Tambah</button>
            <?php endif; ?>
        </form>
    </section>

    <section class="card article-list">
    <h2>Artikel Terbaru</h2>

    <!-- SEARCH FORM -->
    <form method="GET" class="search-form" style="margin-bottom: 16px;">
        <input 
            type="text" 
            name="q" 
            placeholder="Cari artikel..." 
            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" 
            class="search-input"
        >
        <button type="submit" class="btn-primary" style="padding: 8px 20px;">Cari</button>
    </form>

        <?php while ($row = $articles->fetch_assoc()): ?>
            <article class="article-item">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                <div class="article-meta">
                    <span>Oleh: <?php echo htmlspecialchars($row['author'] ?? 'Anonim'); ?></span>
                    <span><?php echo $row['created_at']; ?></span>
                </div>
                <div class="article-actions">
                    <a href="index.php?edit=<?php echo $row['id']; ?>" class="btn-small">Edit</a>
                    <a href="index.php?delete=<?php echo $row['id']; ?>"
                       onclick="return confirm('Hapus artikel ini?');"
                       class="btn-small danger">Delete</a>
                </div>
            </article>
        <?php endwhile; ?>
    </section>
</main>

<script src="script.js"></script>
</body>
</html>