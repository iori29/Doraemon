<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include("conn.php");

$cnt_characters = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM `characters`"));
$cnt_gadgets    = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM `gadgets`"));
$cnt_shows      = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM `shows`"));
$cnt_movies     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM `movies`"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doraemon DB — Admin Dashboard</title>
    <?php include("css.php"); ?>
</head>
<body>
<nav>
    <div class="nav-inner">
        <div class="nav-brand">
            <img src="../img/doraemon-logo-banner.png" alt="Doraemon">
            <div class="nav-title">DORAEMON DATABASE<span>ADMIN DASHBOARD</span></div>
        </div>
        <div class="nav-user">
            <span class="username-badge">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="../doraemon.html" class="btn-dora outline" style="padding:0.35rem 0.9rem;font-size:0.8rem;">🌐 WEBSITE</a>
            <a href="logout.php" class="btn-dora danger" style="padding:0.35rem 0.9rem;font-size:0.8rem;">LOGOUT</a>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['status'])): ?>
    <div style="max-width:1200px;margin:1rem auto;padding:0 2rem;">
        <div class="alert alert-success"><?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
    </div>
<?php endif; ?>

<div class="dashboard-wrap">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-label">Navigation</div>
        <a href="index.php" class="sidebar-link active">🏠 Dashboard</a>
        <hr class="sidebar-divider">
        <div class="sidebar-label">Tables</div>
        <a href="manage.php?table=characters" class="sidebar-link">🐱 Characters</a>
        <a href="manage.php?table=gadgets"    class="sidebar-link">🔮 Gadgets</a>
        <a href="manage.php?table=shows"      class="sidebar-link">📺 Shows</a>
        <a href="manage.php?table=movies"     class="sidebar-link">🎬 Movies</a>
        <hr class="sidebar-divider">
        <a href="../doraemon.html" class="sidebar-link">🌐 Website</a>
        <a href="logout.php" class="sidebar-link logout">🚪 Logout</a>
    </aside>

    <!-- MAIN -->
    <div class="dash-main">

        <!-- STAT TABS -->
        <div class="top-tabs">
            <a href="manage.php?table=characters" class="top-tab">
                <div class="tab-icon">🐱</div>
                <div class="tab-count"><?php echo $cnt_characters; ?></div>
                <div class="tab-name">Characters</div>
            </a>
            <a href="manage.php?table=gadgets" class="top-tab">
                <div class="tab-icon">🔮</div>
                <div class="tab-count"><?php echo $cnt_gadgets; ?></div>
                <div class="tab-name">Gadgets</div>
            </a>
            <a href="manage.php?table=shows" class="top-tab">
                <div class="tab-icon">📺</div>
                <div class="tab-count"><?php echo $cnt_shows; ?></div>
                <div class="tab-name">Shows</div>
            </a>
            <a href="manage.php?table=movies" class="top-tab">
                <div class="tab-icon">🎬</div>
                <div class="tab-count"><?php echo $cnt_movies; ?></div>
                <div class="tab-name">Movies</div>
            </a>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="dash-panel">
            <h2>⚡ Quick Actions</h2>
            <div class="quick-actions">
                <div class="qa-row">
                    <span class="qa-label">🐱 Characters</span>
                    <div class="qa-btns">
                        <a href="manage.php?table=characters"       class="qa-btn view">View All</a>
                        <a href="add.php?table=characters"   class="qa-btn add">+ Add</a>
                    </div>
                </div>
                <div class="qa-row">
                    <span class="qa-label">🔮 Gadgets</span>
                    <div class="qa-btns">
                        <a href="manage.php?table=gadgets"          class="qa-btn view">View All</a>
                        <a href="add.php?table=gadgets"      class="qa-btn add">+ Add</a>
                    </div>
                </div>
                <div class="qa-row">
                    <span class="qa-label">📺 Shows</span>
                    <div class="qa-btns">
                        <a href="manage.php?table=shows"            class="qa-btn view">View All</a>
                        <a href="add.php?table=shows"        class="qa-btn add">+ Add</a>
                    </div>
                </div>
                <div class="qa-row">
                    <span class="qa-label">🎬 Movies</span>
                    <div class="qa-btns">
                        <a href="manage.php?table=movies"           class="qa-btn view">View All</a>
                        <a href="add.php?table=movies"       class="qa-btn add">+ Add</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <div class="dash-panel">
            <h2>🎉 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p class="welcome-text">
                You are logged in to the <strong>Doraemon Database Admin Panel</strong>.<br>
                Use the <strong>sidebar</strong> or the <strong>quick actions</strong> above to manage any of the 4 tables.<br>
                Click <strong>View All</strong> to browse records, or <strong>+ Add</strong> to insert a new entry.
            </p>
        </div>

    </div><!-- end dash-main -->
</div><!-- end dashboard-wrap -->

<?php include("js.php"); ?>
</body>
</html>