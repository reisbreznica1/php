<?php
require_once 'config.php';

// Check if message ID is provided
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = (int) $_GET['id'];

    try {

        // Delete message from database
        $sql = "DELETE FROM messages WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Redirect after successful deletion
        header("Location: messages.php?deleted=success");
        exit();

    } catch (PDOException $e) {

        die("Error deleting message: " . $e->getMessage());

    }

} else {

    // Invalid or missing ID
    header("Location: messages.php?deleted=error");
    exit();

}
?>