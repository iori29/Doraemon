<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");
include("crud_helpers.php");

$table = dora_table_from_request();
$icon = dora_icon($table);
$label = dora_label($table);
$singular = dora_singular($table);
$errors = array();
$values = array();

function post_value($name, $default = '') {
    return isset($_POST[$name]) ? trim($_POST[$name]) : $default;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($table === 'characters') {
        $name = post_value('name');
        $desc = post_value('description');
        $manual = dora_normalize_image_path(post_value('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, '');
        if ($name === '') $errors[] = 'Name is required.';
        if ($desc === '') $errors[] = 'Description is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "INSERT INTO `characters` (name, image, description) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sss', $name, $image, $desc);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status'] = "✅ Character <strong>" . e($name) . "</strong> added successfully.";
                header("Location: manage.php?table=characters"); exit();
            } else { $errors[] = mysqli_error($conn); }
        }
        $values = array('name'=>$name, 'description'=>$desc, 'image'=>$manual);
    }

    elseif ($table === 'gadgets') {
        $name = post_value('name');
        $desc = post_value('description');
        $usage = post_value('usage_note');
        $manual = dora_normalize_image_path(post_value('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, '');
        if ($name === '') $errors[] = 'Name is required.';
        if ($desc === '') $errors[] = 'Description is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "INSERT INTO `gadgets` (name, image, description, usage_note) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $name, $image, $desc, $usage);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status'] = "✅ Gadget <strong>" . e($name) . "</strong> added successfully.";
                header("Location: manage.php?table=gadgets"); exit();
            } else { $errors[] = mysqli_error($conn); }
        }
        $values = array('name'=>$name, 'description'=>$desc, 'usage_note'=>$usage, 'image'=>$manual);
    }

    elseif ($table === 'shows') {
        $title = post_value('title');
        $run = post_value('original_run');
        $network = post_value('network');
        $eps = post_value('episode_count');
        $status = post_value('status', 'Ongoing');
        $desc = post_value('description');
        $guide = post_value('episode_guide');
        $manual = dora_normalize_image_path(post_value('image_path'));
        $image = $manual !== '' ? $manual : dora_handle_upload('image_file', $errors, '');
        if ($title === '') $errors[] = 'Title is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "INSERT INTO `shows` (title, image, original_run, network, episode_count, status, description, episode_guide) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssssssss', $title, $image, $run, $network, $eps, $status, $desc, $guide);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status'] = "✅ Show <strong>" . e($title) . "</strong> added successfully.";
                header("Location: manage.php?table=shows"); exit();
            } else { $errors[] = mysqli_error($conn); }
        }
        $values = array('title'=>$title, 'original_run'=>$run, 'network'=>$network, 'episode_count'=>$eps, 'status'=>$status, 'description'=>$desc, 'episode_guide'=>$guide, 'image'=>$manual);
    }

    elseif ($table === 'movies') {
        $title = post_value('title');
        $desc = post_value('description');
        $trailer = post_value('trailer_url');
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $portrait_manual = dora_normalize_image_path(post_value('portrait_path'));
        $landscape_manual = dora_normalize_image_path(post_value('landscape_path'));
        $portrait = $portrait_manual !== '' ? $portrait_manual : dora_handle_upload('portrait_file', $errors, '');
        $landscape = $landscape_manual !== '' ? $landscape_manual : dora_handle_upload('landscape_file', $errors, '');
        if ($title === '') $errors[] = 'Title is required.';
        if (empty($errors)) {
            $stmt = mysqli_prepare($conn, "INSERT INTO `movies` (title, portrait_img, landscape_img, description, trailer_url, is_featured) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'sssssi', $title, $portrait, $landscape, $desc, $trailer, $featured);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['status'] = "✅ Movie <strong>" . e($title) . "</strong> added successfully.";
                header("Location: manage.php?table=movies"); exit();
            } else { $errors[] = mysqli_error($conn); }
        }
        $values = array('title'=>$title, 'description'=>$desc, 'trailer_url'=>$trailer, 'is_featured'=>$featured, 'portrait_img'=>$portrait_manual, 'landscape_img'=>$landscape_manual);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add <?php echo e($singular); ?> — Doraemon DB</title>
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
                    <h1><?php echo $icon; ?> Add <?php echo e($singular); ?></h1>
                    <p class="sub">Complete the form, then click save.</p>
                </div>
            </div>
            <div class="divider"></div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><?php foreach ($errors as $er) echo '⚠️ ' . e($er) . '<br>'; ?></div>
        <?php endif; ?>

        <form class="form-card" method="POST" enctype="multipart/form-data">
            <?php if ($table === 'characters'): ?>
                <div class="form-group"><label>Name *</label><input type="text" name="name" required value="<?php echo e(isset($values['name']) ? $values['name'] : ''); ?>" placeholder="e.g. Doraemon"></div>
                <div class="form-group"><label>Description *</label><textarea name="description" rows="5" required placeholder="Describe the character..."><?php echo e(isset($values['description']) ? $values['description'] : ''); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='char'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=isset($values['image'])?$values['image']:''; $pickerPlaceholder='img/doraemon.jpg'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'gadgets'): ?>
                <div class="form-group"><label>Name *</label><input type="text" name="name" required value="<?php echo e(isset($values['name']) ? $values['name'] : ''); ?>" placeholder="e.g. Anywhere Door"></div>
                <div class="form-group"><label>Description *</label><textarea name="description" rows="4" required placeholder="What is this gadget?"><?php echo e(isset($values['description']) ? $values['description'] : ''); ?></textarea></div>
                <div class="form-group"><label>Usage Note</label><textarea name="usage_note" rows="3" placeholder="How is it used?"><?php echo e(isset($values['usage_note']) ? $values['usage_note'] : ''); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='gadget'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=isset($values['image'])?$values['image']:''; $pickerPlaceholder='img/Anywhere Door.webp'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'shows'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?php echo e(isset($values['title']) ? $values['title'] : ''); ?>" placeholder="e.g. Doraemon (1979 anime series)"></div>
                <div class="form-row">
                    <div class="form-group"><label>Network</label><input type="text" name="network" value="<?php echo e(isset($values['network']) ? $values['network'] : ''); ?>" placeholder="e.g. TV Asahi"></div>
                    <div class="form-group"><label>Status</label><select name="status">
                        <?php $selected = isset($values['status']) ? $values['status'] : 'Ongoing'; foreach(array('Ongoing','Completed','Cancelled / Lost Media') as $opt): ?>
                            <option value="<?php echo e($opt); ?>" <?php echo $selected===$opt?'selected':''; ?>><?php echo e($opt); ?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>
                <div class="form-row"><div class="form-group"><label>Original Run</label><input type="text" name="original_run" value="<?php echo e(isset($values['original_run']) ? $values['original_run'] : ''); ?>"></div><div class="form-group"><label>Episode Count</label><input type="text" name="episode_count" value="<?php echo e(isset($values['episode_count']) ? $values['episode_count'] : ''); ?>"></div></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?php echo e(isset($values['description']) ? $values['description'] : ''); ?></textarea></div>
                <div class="form-group"><label>Episode Guide</label><textarea name="episode_guide" rows="3"><?php echo e(isset($values['episode_guide']) ? $values['episode_guide'] : ''); ?></textarea></div>
                <div class="form-group"><label>Image</label><?php $pickerId='show'; $pickerFileName='image_file'; $pickerPathName='image_path'; $pickerValue=isset($values['image'])?$values['image']:''; $pickerPlaceholder='img/doraemon-show1.jpg'; include('image_picker.php'); ?></div>

            <?php elseif ($table === 'movies'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?php echo e(isset($values['title']) ? $values['title'] : ''); ?>" placeholder="e.g. Doraemon: Nobita's Dinosaur"></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="4"><?php echo e(isset($values['description']) ? $values['description'] : ''); ?></textarea></div>
                <div class="form-group"><label>Trailer URL</label><input type="url" name="trailer_url" value="<?php echo e(isset($values['trailer_url']) ? $values['trailer_url'] : ''); ?>" placeholder="https://..."></div>
                <div class="form-row">
                    <div class="form-group"><label>Portrait Poster</label><?php $pickerId='portrait'; $pickerFileName='portrait_file'; $pickerPathName='portrait_path'; $pickerValue=isset($values['portrait_img'])?$values['portrait_img']:''; $pickerPlaceholder='img/movie-portrait.png'; include('image_picker.php'); ?></div>
                    <div class="form-group"><label>Landscape Poster</label><?php $pickerId='landscape'; $pickerFileName='landscape_file'; $pickerPathName='landscape_path'; $pickerValue=isset($values['landscape_img'])?$values['landscape_img']:''; $pickerPlaceholder='img/movieone-landscape.png'; include('image_picker.php'); ?></div>
                </div>
                <div class="form-group"><label style="display:flex;align-items:center;gap:0.6rem;text-transform:none;letter-spacing:0;"><input type="checkbox" name="is_featured" value="1" <?php echo (!empty($values['is_featured']) ? 'checked' : ''); ?> style="width:18px;height:18px;accent-color:var(--dora-blue);"><span style="font-size:0.88rem;font-weight:700;">Mark as Featured Movie</span></label></div>
            <?php endif; ?>
            <div class="form-actions"><button type="submit" class="btn-dora success">💾 Save <?php echo e($singular); ?></button><a href="manage.php?table=<?php echo e($table); ?>" class="btn-dora outline">Cancel</a></div>
        </form>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
