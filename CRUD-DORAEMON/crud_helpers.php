<?php
function dora_allowed_tables() {
    return array('characters', 'gadgets', 'shows', 'movies');
}

function dora_table_from_request($key = 'table') {
    $allowed = dora_allowed_tables();
    return (isset($_GET[$key]) && in_array($_GET[$key], $allowed)) ? $_GET[$key] : 'characters';
}

function dora_icon($table) {
    $icons = array('characters'=>'🐱', 'gadgets'=>'🔮', 'shows'=>'📺', 'movies'=>'🎬');
    return isset($icons[$table]) ? $icons[$table] : '📁';
}

function dora_label($table) {
    $labels = array('characters'=>'Characters', 'gadgets'=>'Gadgets', 'shows'=>'Shows', 'movies'=>'Movies');
    return isset($labels[$table]) ? $labels[$table] : ucfirst($table);
}

function dora_singular($table) {
    $labels = array('characters'=>'Character', 'gadgets'=>'Gadget', 'shows'=>'Show', 'movies'=>'Movie');
    return isset($labels[$table]) ? $labels[$table] : rtrim(ucfirst($table), 's');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function dora_normalize_image_path($path) {
    $path = trim((string)$path);
    if ($path === '') return '';
    $path = str_replace('\\', '/', $path);
    $path = preg_replace('#^\.\./+#', '', $path);
    $path = preg_replace('#^/+#', '', $path);
    if (preg_match('#^https?://#i', $path)) return $path;
    if (strpos($path, 'img/') !== 0) {
        $path = 'img/' . basename($path);
    }
    return $path;
}

function dora_handle_upload($field, &$errors, $fallback = '') {
    $fallback = dora_normalize_image_path($fallback);
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return $fallback;
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload failed for ' . e($field) . '.';
        return $fallback;
    }

    $allowed_ext = array('jpg', 'jpeg', 'png', 'webp', 'gif', 'avif');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        $errors[] = 'Invalid image type. Allowed: JPG, PNG, WEBP, GIF, AVIF.';
        return $fallback;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        $errors[] = 'Image is too large. Maximum is 5MB.';
        return $fallback;
    }

    $upload_dir = realpath(__DIR__ . '/../img');
    if ($upload_dir === false) {
        $errors[] = 'Image folder was not found.';
        return $fallback;
    }

    $safe_name = uniqid('dora_', true) . '.' . $ext;
    $dest = $upload_dir . DIRECTORY_SEPARATOR . $safe_name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $errors[] = 'Cannot save uploaded image. Check folder permission.';
        return $fallback;
    }

    return 'img/' . $safe_name;
}

function dora_nav($active = '') {
    $user = isset($_SESSION['username']) ? e($_SESSION['username']) : 'Admin';
    echo '<nav><div class="nav-inner"><div class="nav-brand"><img src="../img/doraemon-logo-banner.png" alt="Doraemon"><div class="nav-title">DORAEMON DATABASE<span>ADMIN DASHBOARD</span></div></div><div class="nav-user"><span class="username-badge">👤 ' . $user . '</span><a href="../doraemon.html" class="btn-dora outline" style="padding:0.35rem 0.9rem;font-size:0.8rem;">🌐 WEBSITE</a><a href="logout.php" class="btn-dora danger" style="padding:0.35rem 0.9rem;font-size:0.8rem;">LOGOUT</a></div></div></nav>';
}

function dora_sidebar($active = '') {
    $items = array(
        'characters' => '🐱 Characters',
        'gadgets'    => '🔮 Gadgets',
        'shows'      => '📺 Shows',
        'movies'     => '🎬 Movies'
    );
    echo '<aside class="sidebar"><div class="sidebar-label">Navigation</div>';
    echo '<a href="index.php" class="sidebar-link ' . ($active === 'dashboard' ? 'active' : '') . '">🏠 Dashboard</a>';
    echo '<hr class="sidebar-divider"><div class="sidebar-label">Tables</div>';
    foreach ($items as $table => $label) {
        echo '<a href="manage.php?table=' . $table . '" class="sidebar-link ' . ($active === $table ? 'active' : '') . '">' . $label . '</a>';
    }
    echo '<hr class="sidebar-divider"><a href="../doraemon.html" class="sidebar-link">🌐 Website</a><a href="logout.php" class="sidebar-link logout">🚪 Logout</a></aside>';
}
?>
