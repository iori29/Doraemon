<?php

$table = isset($_GET['table']) ? $_GET['table'] : 'characters';
header('Location: add.php?table=' . urlencode($table));
exit();
?>
