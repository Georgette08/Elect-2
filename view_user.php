<?php
require_once 'db_connect.php';

    try {
        $sql = "SELECT * FROM user"; 
        $stmt = $pdo->query($sql);

        // Fetch the data into $users (plural)
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        echo "Error fetching users: " . $e->getMessage();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory</title>
    <link rel="stylesheet" href="style_view.css">
</head>
<body>
    <div class="display-container">
        <h2>Registered Users</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Number</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Actions</th> </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['user_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="button-group">
                        <a href="edit.php?id=<?php echo $row['user_id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="view_profile.php?id=<?php echo $row['user_id']; ?>" class="btn btn-view">View</a>
                        <a href="delete.php?id=<?php echo $row['user_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>