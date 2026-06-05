<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include("conn.php");

$allowed = ['characters', 'gadgets', 'shows', 'movies'];
$table   = isset($_GET['table']) && in_array($_GET['table'], $allowed) ? $_GET['table'] : 'characters';

$icons  = ['characters' => '🐱', 'gadgets' => '🔮', 'shows' => '📺', 'movies' => '🎬'];
$icon   = $icons[$table];
$label  = ucfirst($table);

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where  = '';
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE name LIKE '%$s%' OR description LIKE '%$s%'";
    if ($table === 'shows' || $table === 'movies') {
        $where = "WHERE title LIKE '%$s%' OR description LIKE '%$s%'";
    }
}

$result = mysqli_query($conn, "SELECT * FROM `$table` $where ORDER BY id ASC");
$rows   = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM `$table`"));

// Column config per table
$cols = [
    'characters' => [
        ['key'=>'id',          'label'=>'#',           'type'=>'id'],
        ['key'=>'image',       'label'=>'Image',        'type'=>'img'],
        ['key'=>'name',        'label'=>'Name',         'type'=>'text'],
        ['key'=>'description', 'label'=>'Description',  'type'=>'truncate'],
        ['key'=>'created_at',  'label'=>'Added',        'type'=>'date'],
    ],
    'gadgets' => [
        ['key'=>'id',          'label'=>'#',           'type'=>'id'],
        ['key'=>'image',       'label'=>'Image',        'type'=>'img'],
        ['key'=>'name',        'label'=>'Name',         'type'=>'text'],
        ['key'=>'description', 'label'=>'Description',  'type'=>'truncate'],
        ['key'=>'usage_note',  'label'=>'Usage',        'type'=>'truncate'],
        ['key'=>'created_at',  'label'=>'Added',        'type'=>'date'],
    ],
    'shows' => [
        ['key'=>'id',            'label'=>'#',           'type'=>'id'],
        ['key'=>'image',         'label'=>'Image',        'type'=>'img'],
        ['key'=>'title',         'label'=>'Title',        'type'=>'text'],
        ['key'=>'network',       'label'=>'Network',      'type'=>'text'],
        ['key'=>'original_run',  'label'=>'Run',          'type'=>'text'],
        ['key'=>'status',        'label'=>'Status',       'type'=>'badge'],
        ['key'=>'created_at',    'label'=>'Added',        'type'=>'date'],
    ],
    'movies' => [
        ['key'=>'id',            'label'=>'#',           'type'=>'id'],
        ['key'=>'portrait_img',  'label'=>'Poster',       'type'=>'img'],
        ['key'=>'title',         'label'=>'Title',        'type'=>'text'],
        ['key'=>'description',   'label'=>'Description',  'type'=>'truncate'],
        ['key'=>'is_featured',   'label'=>'Featured',     'type'=>'yesno'],
        ['key'=>'created_at',    'label'=>'Added',        'type'=>'date'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $label; ?> — Doraemon DB</title>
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
        <a href="index.php" class="sidebar-link">🏠 Dashboard</a>
        <hr class="sidebar-divider">
        <div class="sidebar-label">Tables</div>
        <a href="manage.php?table=characters" class="sidebar-link <?php echo $table==='characters'?'active':''; ?>">🐱 Characters</a>
        <a href="manage.php?table=gadgets"    class="sidebar-link <?php echo $table==='gadgets'   ?'active':''; ?>">🔮 Gadgets</a>
        <a href="manage.php?table=shows"      class="sidebar-link <?php echo $table==='shows'     ?'active':''; ?>">📺 Shows</a>
        <a href="manage.php?table=movies"     class="sidebar-link <?php echo $table==='movies'    ?'active':''; ?>">🎬 Movies</a>
        <hr class="sidebar-divider">
        <a href="../doraemon.html" class="sidebar-link">🌐 Website</a>
        <a href="logout.php" class="sidebar-link logout">🚪 Logout</a>
    </aside>

    <!-- MAIN -->
    <div class="dash-main">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <h1><?php echo $icon . ' ' . $label; ?></h1>
                    <p class="sub"><?php echo $total; ?> record<?php echo $total!=1?'s':''; ?> total</p>
                </div>
                <a href="add.php?table=<?php echo $table; ?>" class="btn-dora success">＋ Add <?php echo rtrim($label,'s'); ?></a>
            </div>
            <div class="divider"></div>
        </div>

        <!-- SEARCH + TABLE -->
        <div class="dash-panel" style="padding:1.2rem 1.5rem;">

            <!-- Search bar -->
            <form method="GET" action="manage.php" style="display:flex;gap:0.6rem;margin-bottom:1.2rem;flex-wrap:wrap;">
                <input type="hidden" name="table" value="<?php echo $table; ?>">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Search <?php echo strtolower($label); ?>..."
                    style="flex:1;min-width:200px;padding:0.55rem 1rem;border:2px solid rgba(0,125,196,0.25);border-radius:10px;font-family:'Nunito',sans-serif;font-weight:600;font-size:0.9rem;background:#f4f8fb;outline:none;">
                <button type="submit" class="btn-dora" style="padding:0.55rem 1.2rem;">🔍 Search</button>
                <?php if ($search !== ''): ?>
                    <a href="manage.php?table=<?php echo $table; ?>" class="btn-dora outline" style="padding:0.55rem 1rem;">✕ Clear</a>
                <?php endif; ?>
            </form>

            <?php if (empty($rows)): ?>
                <div class="empty-state">
                    <div style="font-size:3rem;margin-bottom:0.5rem;"><?php echo $icon; ?></div>
                    <p><?php echo $search ? 'No results found.' : 'No records yet. Add one!'; ?></p>
                </div>
            <?php else: ?>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($cols[$table] as $col): ?>
                                <th><?php echo $col['label']; ?></th>
                            <?php endforeach; ?>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($cols[$table] as $col):
                                $val = $row[$col['key']] ?? '';
                                switch ($col['type']) {
                                    case 'id':
                                        echo "<td class='id-col'>#$val</td>";
                                        break;
                                    case 'img':
                                        $src = htmlspecialchars($val);
                                        echo "<td><img src='../$src' alt='' style='width:52px;height:52px;object-fit:cover;border-radius:8px;border:2px solid rgba(0,125,196,0.15);' onerror=\"this.src=''\"></td>";
                                        break;
                                    case 'truncate':
                                        $short = strlen($val) > 80 ? substr($val,0,80).'…' : $val;
                                        echo "<td title='" . htmlspecialchars($val) . "' style='max-width:220px;color:#6b8fa8;font-size:0.82rem;'>" . htmlspecialchars($short) . "</td>";
                                        break;
                                    case 'date':
                                        echo "<td><span class='badge-year'>" . date('M d, Y', strtotime($val)) . "</span></td>";
                                        break;
                                    case 'badge':
                                        $color = ($val === 'Ongoing') ? '#22bb66' : (($val === 'Completed') ? '#007dc4' : '#e8192c');
                                        echo "<td><span style='background:rgba(0,0,0,0.06);border:1.5px solid $color;color:$color;padding:0.15rem 0.6rem;border-radius:20px;font-weight:800;font-size:0.75rem;'>$val</span></td>";
                                        break;
                                    case 'yesno':
                                        echo $val ? "<td><span style='color:#22bb66;font-weight:800;'>★ Yes</span></td>" : "<td><span style='color:#aaa;font-weight:700;'>No</span></td>";
                                        break;
                                    default:
                                        echo "<td>" . htmlspecialchars($val) . "</td>";
                                }
                            endforeach; ?>
                            <td>
                                <div class="actions-cell">
                                    <a href="edit.php?table=<?php echo $table; ?>&id=<?php echo $row['id']; ?>" class="action-btn edit">✏️ Edit</a>
                                    <a href="delete.php?table=<?php echo $table; ?>&id=<?php echo $row['id']; ?>"
                                       class="action-btn del"
                                       onclick="return confirm('Delete this record? This cannot be undone.');">🗑 Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($search !== ''): ?>
                <p style="margin-top:0.8rem;font-size:0.82rem;color:var(--dora-muted);font-weight:700;">
                    Showing <?php echo count($rows); ?> result<?php echo count($rows)!=1?'s':''; ?> for "<strong><?php echo htmlspecialchars($search); ?></strong>"
                </p>
            <?php endif; ?>

            <?php endif; ?>
        </div>

    </div>
</div>

<?php include("js.php"); ?>
</body>
</html>