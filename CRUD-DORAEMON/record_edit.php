<?php

$table = isset($_GET['table']) ? $_GET['table'] : 'characters';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
header('Location: edit.php?table=' . urlencode($table) . '&id=' . $id);
exit();
?>
