<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");
include("crud_helpers.php");

$table = dora_table_from_request();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { $_SESSION['status'] = '⚠️ Invalid record.'; header('Location: manage.php?table=' . $table); exit(); }

$stmt = mysqli_prepare($conn, "SELECT * FROM `$table` WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
if (!$row) { $_SESSION['status'] = '⚠️ Record not found.'; header('Location: manage.php?table=' . $table); exit(); }

$icon = dora_icon($table);
$label = dora_label($table);
$singular = dora_singular($table);
$errors = array();
$values = $row;

function edit_post($name, $default = '') { return isset($_POST[$name]) ? trim($_POST[$name]) : $default; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($table === 'characters') {
        $name = edit_post('name');
        $desc = edit_post('description');
        $manual = dora_normalize_image_path(edit_post('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, $row['image']);
        if ($name === '') $errors[] = 'Name is required.';
        if ($desc === '') $errors[] = 'Description is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "UPDATE `characters` SET name=?, image=?, description=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'sssi', $name, $image, $desc, $id);
            if (mysqli_stmt_execute($stmt)) { $_SESSION['status'] = "✅ Character updated successfully."; header("Location: manage.php?table=characters"); exit(); }
            else { $errors[] = mysqli_error($conn); }
        }
        $values = array_merge($row, array('name'=>$name, 'description'=>$desc, 'image'=>$manual !== '' ? $manual : $row['image']));
    }

    elseif ($table === 'gadgets') {
        $name = edit_post('name');
        $desc = edit_post('description');
        $usage = edit_post('usage_note');
        $manual = dora_normalize_image_path(edit_post('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, $row['image']);
        if ($name === '') $errors[] = 'Name is required.';
        if ($desc === '') $errors[] = 'Description is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "UPDATE `gadgets` SET name=?, image=?, description=?, usage_note=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssssi', $name, $image, $desc, $usage, $id);
            if (mysqli_stmt_execute($stmt)) { $_SESSION['status'] = "✅ Gadget updated successfully."; header("Location: manage.php?table=gadgets"); exit(); }
            else { $errors[] = mysqli_error($conn); }
        }
        $values = array_merge($row, array('name'=>$name, 'description'=>$desc, 'usage_note'=>$usage, 'image'=>$manual !== '' ? $manual : $row['image']));
    }

    elseif ($table === 'shows') {
        $title = edit_post('title');
        $run = edit_post('original_run');
        $network = edit_post('network');
        $eps = edit_post('episode_count');
        $status = edit_post('status', 'Ongoing');
        $desc = edit_post('description');
        $guide = edit_post('episode_guide');
        $manual = dora_normalize_image_path(edit_post('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, $row['image']);
        if ($title === '') $errors[] = 'Title is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "UPDATE `shows` SET title=?, image=?, original_run=?, network=?, episode_count=?, status=?, description=?, episode_guide=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'ssssssssi', $title, $image, $run, $network, $eps, $status, $desc, $guide, $id);
            if (mysqli_stmt_execute($stmt)) { $_SESSION['status'] = "✅ Show updated successfully."; header("Location: manage.php?table=shows"); exit(); }
            else { $errors[] = mysqli_error($conn); }
        }
        $values = array_merge($row, array('title'=>$title, 'original_run'=>$run, 'network'=>$network, 'episode_count'=>$eps, 'status'=>$status, 'description'=>$desc, 'episode_guide'=>$guide, 'image'=>$manual !== '' ? $manual : $row['image']));
    }

    elseif ($table === 'movies') {
        $title = edit_post('title');
        $desc = edit_post('description');
        $trailer = edit_post('trailer_url');
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $portrait_manual = dora_normalize_image_path(edit_post('portrait_path'));
        $landscape_manual = dora_normalize_image_path(edit_post('landscape_path'));
        $portrait = $portrait_manual !== '' ? $portrait_manual : dora_handle_upload('portrait_file', $errors, $row['portrait_img']);
        $landscape = $landscape_manual !== '' ? $landscape_manual : dora_handle_upload('landscape_file', $errors, $row['landscape_img']);
        if ($title === '') $errors[] = 'Title is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "UPDATE `movies` SET title=?, portrait_img=?, landscape_img=?, description=?, trailer_url=?, is_featured=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, 'sssssii', $title, $portrait, $landscape, $desc, $trailer, $featured, $id);
            if (mysqli_stmt_execute($stmt)) { $_SESSION['status'] = "✅ Movie updated successfully."; header("Location: manage.php?table=movies"); exit(); }
            else { $errors[] = mysqli_error($conn); }
        }
        $values = array_merge($row, array('title'=>$title, 'description'=>$desc, 'trailer_url'=>$trailer, 'is_featured'=>$featured, 'portrait_img'=>$portrait_manual !== '' ? $portrait_manual : $row['portrait_img'], 'landscape_img'=>$landscape_manual !== '' ? $landscape_manual : $row['landscape_img']));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?php echo e($singular); ?> — Doraemon DB</title>
    <?php include("css.php"); ?>
</head>
<body>
<?php dora_nav(); ?>
<div class="dashboard-wrap">
    <?php dora_sidebar($table); ?>
    <div class="dash-main">
        <div class="page-header">
            <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                <a href="manage.php?table=<?php echo e($table); ?>" class="btn-dora outline" style="padding:0.35rem 0.9rem;font-size:0.8rem;">← Back</a>
                <div>
                    <h1><?php echo $icon; ?> Edit <?php echo e($singular); ?></h1>
                    <p class="sub">Record #<?php echo e($id); ?></p>
                </div>
            </div>
            <div class="divider"></div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><?php foreach ($errors as $er) echo '⚠️ ' . e($er) . '<br>'; ?></div>
        <?php endif; ?>

        <form class="form-card" method="POST" enctype="multipart/form-data">
            <?php if ($table === 'characters'): ?>
                <div class="form-group"><label>Name *</label><input type="text" name="name" required value="<?php echo e($values['name']); ?>"></div>
                <div class="form-group"><label>Description *</label><textarea name="description" rows="5" required><?php echo e($values['description']); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='char'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=$values['image']; $pickerPlaceholder='img/doraemon.jpg'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'gadgets'): ?>
                <div class="form-group"><label>Name *</label><input type="text" name="name" required value="<?php echo e($values['name']); ?>"></div>
                <div class="form-group"><label>Description *</label><textarea name="description" rows="4" required><?php echo e($values['description']); ?></textarea></div>
                <div class="form-group"><label>Usage Note</label><textarea name="usage_note" rows="3"><?php echo e($values['usage_note']); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='gadget'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=$values['image']; $pickerPlaceholder='img/Anywhere Door.webp'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'shows'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?php echo e($values['title']); ?>"></div>
                <div class="form-row"><div class="form-group"><label>Network</label><input type="text" name="network" value="<?php echo e($values['network']); ?>"></div><div class="form-group"><label>Status</label><select name="status"><?php foreach(array('Ongoing','Completed','Cancelled / Lost Media') as $opt): ?><option value="<?php echo e($opt); ?>" <?php echo $values['status']===$opt?'selected':''; ?>><?php echo e($opt); ?></option><?php endforeach; ?></select></div></div>
                <div class="form-row"><div class="form-group"><label>Original Run</label><input type="text" name="original_run" value="<?php echo e($values['original_run']); ?>"></div><div class="form-group"><label>Episode Count</label><input type="text" name="episode_count" value="<?php echo e($values['episode_count']); ?>"></div></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?php echo e($values['description']); ?></textarea></div>
                <div class="form-group"><label>Episode Guide</label><textarea name="episode_guide" rows="3"><?php echo e($values['episode_guide']); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='show'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=$values['image']; $pickerPlaceholder='img/doraemon-show1.jpg'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'movies'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?php echo e($values['title']); ?>"></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="4"><?php echo e($values['description']); ?></textarea></div>
                <div class="form-group"><label>Trailer URL</label><input type="url" name="trailer_url" value="<?php echo e($values['trailer_url']); ?>"></div>
                <div class="form-row"><div class="form-group"><label>Portrait Poster</label><?php $pickerId='portrait'; $pickerFileName='portrait_file'; $pickerPathName='portrait_path'; $pickerValue=$values['portrait_img']; $pickerPlaceholder='img/movie-portrait.png'; include('image_picker.php'); ?></div><div class="form-group"><label>Landscape Poster</label><?php $pickerId='landscape'; $pickerFileName='landscape_file'; $pickerPathName='landscape_path'; $pickerValue=$values['landscape_img']; $pickerPlaceholder='img/movieone-landscape.png'; include('image_picker.php'); ?></div></div>
                <div class="form-group"><label style="display:flex;align-items:center;gap:0.6rem;text-transform:none;letter-spacing:0;"><input type="checkbox" name="is_featured" value="1" <?php echo !empty($values['is_featured'])?'checked':''; ?> style="width:18px;height:18px;accent-color:var(--dora-blue);"><span style="font-size:0.88rem;font-weight:700;">Mark as Featured Movie</span></label></div>
            <?php endif; ?>
            <div class="form-actions"><button type="submit" class="btn-dora success">💾 Update <?php echo e($singular); ?></button><a href="manage.php?table=<?php echo e($table); ?>" class="btn-dora outline">Cancel</a></div>
        </form>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
