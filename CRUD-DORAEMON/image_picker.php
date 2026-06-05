<?php
if (!function_exists('dora_normalize_image_path')) {
    function dora_normalize_image_path($path) {
        $path = trim((string)$path);
        if ($path === '') return '';
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#^\.\./+#', '', $path);
        $path = preg_replace('#^/+#', '', $path);
        if (preg_match('#^https?://#i', $path)) return $path;
        if (strpos($path, 'img/') !== 0) $path = 'img/' . basename($path);
        return $path;
    }
}
if (!function_exists('e')) {
    function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
}
$pickerId = isset($pickerId) ? $pickerId : 'image';
$pickerFileName = isset($pickerFileName) ? $pickerFileName : 'image_file';
$pickerPathName = isset($pickerPathName) ? $pickerPathName : 'image_path';
$pickerValue = isset($pickerValue) ? dora_normalize_image_path($pickerValue) : '';
$pickerButton = isset($pickerButton) ? $pickerButton : '📁 Upload Image';
$pickerPlaceholder = isset($pickerPlaceholder) ? $pickerPlaceholder : 'img/doraemon.jpg';
$pickerPreview = $pickerValue !== '' ? (preg_match('#^https?://#i', $pickerValue) ? $pickerValue : '../' . $pickerValue) : '';
?>
<div class="img-picker-box" id="picker_<?php echo e($pickerId); ?>">
    <div class="img-preview-wrap" id="preview_wrap_<?php echo e($pickerId); ?>">
        <?php if ($pickerPreview !== ''): ?>
            <img src="<?php echo e($pickerPreview); ?>" class="img-preview" alt="Preview">
        <?php else: ?>
            <div class="img-preview-placeholder"><span>🖼</span>No image</div>
        <?php endif; ?>
    </div>
    <div class="img-picker-controls">
        <p class="img-current-name" id="name_<?php echo e($pickerId); ?>"><?php echo $pickerValue !== '' ? e($pickerValue) : 'No file selected'; ?></p>
        <input type="file" name="<?php echo e($pickerFileName); ?>" id="file_<?php echo e($pickerId); ?>" accept="image/*" style="display:none;" onchange="previewDoraImage('<?php echo e($pickerId); ?>', this)">
        <button type="button" class="btn-dora outline img-upload-btn" onclick="document.getElementById('file_<?php echo e($pickerId); ?>').click();"><?php echo e($pickerButton); ?></button>
        <p style="font-size:0.72rem;color:var(--dora-muted);margin-top:0.3rem;">Or type an existing image path:</p>
        <input type="text" name="<?php echo e($pickerPathName); ?>" id="path_<?php echo e($pickerId); ?>" value="<?php echo e($pickerValue); ?>" placeholder="<?php echo e($pickerPlaceholder); ?>" style="font-size:0.82rem;padding:0.4rem 0.7rem;">
    </div>
</div>
<script>
function previewDoraImage(id, input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview_wrap_' + id).innerHTML = '<img src="' + e.target.result + '" class="img-preview" alt="Preview">';
            document.getElementById('name_' + id).textContent = input.files[0].name;
            document.getElementById('path_' + id).value = '';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php
unset($pickerId, $pickerFileName, $pickerPathName, $pickerValue, $pickerButton, $pickerPlaceholder, $pickerPreview);
?>
