<?php
require_once 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Use user_id to match your database structure
        $sql = "DELETE FROM user WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: view_user.php?msg=Deleted Successfully");
        exit();
    } catch(PDOException $e) {
        die("Error deleting: " . $e->getMessage());
    }
}
?>