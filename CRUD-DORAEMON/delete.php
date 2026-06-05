<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");
include("crud_helpers.php");

$table = dora_table_from_request();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['status'] = '⚠️ Invalid record selected.';
    header('Location: manage.php?table=' . $table);
    exit();
}

$stmt = mysqli_prepare($conn, "DELETE FROM `$table` WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['status'] = '🗑️ Record #' . $id . ' deleted successfully.';
} else {
    $_SESSION['status'] = '⚠️ Delete failed: ' . mysqli_error($conn);
}
header('Location: manage.php?table=' . $table);
exit();
?>
