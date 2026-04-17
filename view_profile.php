<?php
require_once 'db_connect.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE user_id = ?");
    $stmt->execute([$_GET['id']]);
    $user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link rel="stylesheet" href="style_view.css">
</head>
<body>
    <div class="display-container">
        <h2>User Profile</h2>
        <div class="profile-info">
            <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
        </div> 
        <div class="profile-info">   
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        </div>
        <a href="view_user.php" class="btn btn-view">Back to List</a>
    </div>
</body>
</html>