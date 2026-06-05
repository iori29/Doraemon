<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");
include("crud_helpers.php");

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = array();

if ($q !== '') {
    $safe = '%' . $q . '%';
    $queries = array(
        'characters' => array('sql' => "SELECT id, name AS title, image, description FROM `characters` WHERE name LIKE ? OR description LIKE ? ORDER BY id ASC", 'fields' => 2),
        'gadgets'    => array('sql' => "SELECT id, name AS title, image, description FROM `gadgets` WHERE name LIKE ? OR description LIKE ? OR usage_note LIKE ? ORDER BY id ASC", 'fields' => 3),
        'shows'      => array('sql' => "SELECT id, title, image, description FROM `shows` WHERE title LIKE ? OR description LIKE ? OR network LIKE ? ORDER BY id ASC", 'fields' => 3),
        'movies'     => array('sql' => "SELECT id, title, portrait_img AS image, description FROM `movies` WHERE title LIKE ? OR description LIKE ? ORDER BY id ASC", 'fields' => 2),
    );
    foreach ($queries as $table => $cfg) {
        $stmt = mysqli_prepare($conn, $cfg['sql']);
        if ($cfg['fields'] === 2) mysqli_stmt_bind_param($stmt, 'ss', $safe, $safe);
        else mysqli_stmt_bind_param($stmt, 'sss', $safe, $safe, $safe);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $results[$table] = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search — Doraemon DB</title>
    <?php include("css.php"); ?>
</head>
<body>
<?php dora_nav(); ?>
<div class="dashboard-wrap">
    <?php dora_sidebar(''); ?>
    <div class="dash-main">
        <div class="page-header">
            <h1>🔍 Search Database</h1>
            <p class="sub">Search across Characters, Gadgets, Shows, and Movies.</p>
            <div class="divider"></div>
        </div>

        <div class="dash-panel">
            <form method="GET" action="search.php" style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Type keyword..." required style="flex:1;min-width:220px;padding:0.7rem 1rem;border:2px solid rgba(0,125,196,0.25);border-radius:10px;font-family:'Nunito',sans-serif;font-weight:700;background:#f4f8fb;outline:none;">
                <button type="submit" class="btn-dora">🔍 Search</button>
                <a href="index.php" class="btn-dora outline">Back</a>
            </form>
        </div>

        <?php if ($q !== ''): ?>
            <?php foreach (dora_allowed_tables() as $table): $rows = isset($results[$table]) ? $results[$table] : array(); ?>
                <div class="dash-panel">
                    <h2><?php echo dora_icon($table) . ' ' . dora_label($table); ?> <span style="font-family:'Nunito';font-size:0.8rem;color:var(--dora-muted);">(<?php echo count($rows); ?> result<?php echo count($rows)!=1?'s':''; ?>)</span></h2>
                    <?php if (empty($rows)): ?>
                        <div class="empty-state">No results found.</div>
                    <?php else: ?>
                        <div class="table-wrapper">
                            <table>
                                <thead><tr><th>Image</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
                                <tbody>
                                    <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <td><img src="../<?php echo e($row['image']); ?>" alt="" style="width:52px;height:52px;object-fit:cover;border-radius:8px;border:2px solid rgba(0,125,196,0.15);"></td>
                                        <td style="font-weight:800;color:var(--dora-blue);"><?php echo e($row['title']); ?></td>
                                        <td style="max-width:420px;color:#6b8fa8;font-size:0.82rem;"><?php $d=$row['description']; echo e(strlen($d)>120 ? substr($d,0,120).'…' : $d); ?></td>
                                        <td><div class="actions-cell"><a href="edit.php?table=<?php echo e($table); ?>&id=<?php echo (int)$row['id']; ?>" class="action-btn edit">✏️ Edit</a><a href="manage.php?table=<?php echo e($table); ?>" class="action-btn edit">View</a></div></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
