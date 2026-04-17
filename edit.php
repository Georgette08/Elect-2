<?php
require_once 'db_connect.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM user WHERE user_id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_user = $_POST['username'];
    $new_email = $_POST['email'];

    $update = $pdo->prepare("UPDATE user SET username = ?, email = ? WHERE user_id = ?");
    $update->execute([$new_user, $new_email, $id]);

    header("Location: view_user.php?msg=Updated Successfully");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="style_view.css">
</head>
<body>
    <div class="display-container">
    <form method="POST">
        <h2>Edit Account</h2>
        
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-edit">Save Changes</button>
            <a href="view_user.php" class="btn" style="background: #333; color: white;">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>