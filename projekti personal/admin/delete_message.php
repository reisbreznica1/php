<?php

session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

require_once '../config.php';

if (isset($_POST['delete']) && isset($_POST['id']) && is_numeric($_POST['id'])) {

    $id = (int) $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: messages.php?deleted=success");
    exit;

} else {

    header("Location: messages.php?deleted=error");
    exit;

}

?>