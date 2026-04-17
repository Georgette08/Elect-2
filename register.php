<?php
// Include the database connection
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from your HTML form
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password for security!

    try {
        // Prepare the SQL statement
        $sql = "INSERT INTO user (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // Execute the statement
        $stmt->execute([$user, $email, $pass]);

        echo "Registration successful!";
        header("Location: view_user.php"); // Redirect to the user directory after successful registration
        exit();
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>